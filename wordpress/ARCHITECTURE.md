# Сайт ПКБ БЛИК+ на WordPress — устройство

Документ — договорённость между частями системы: Docker, тема, плагин. Кто меняет имя функции, ключ, путь или формат, правит этот файл в том же коммите.

Источник дизайна — статический сайт `site/`. Тема WordPress **генерируется** из него скриптом `wordpress/tools/build-theme.mjs`: вёрстка, стили, скрипты и анимации не переписываются руками. Руками пишутся только PHP-логика темы (`inc/`, `parts/dyn/`), плагин и Docker.

## 1. Папки

```
wordpress/
  docker-compose.yml        db (MariaDB 11.4) + wp (наш образ) + caddy (HTTPS); профиль dev — mailpit
  .env.example              все настройки запуска
  Dockerfile                FROM wordpress:7.1.5-php8.3-apache, ядро в /var/www/blik, wp-cli
  docker/                   entrypoint.sh, wp-config.php, php.ini, apache-blik.conf, Caddyfile, wp-cli.sh (обёртка wp)
  vendor/wp-ru_RU-7.1.5.zip русский языковой пакет ядра (распаковывается при сборке образа)
  scripts/                  init.sh (создать .env), backup.sh, restore.sh
  tools/                    build-theme.mjs (+ package.json; node_modules не коммитим)
  wp-content/
    themes/pkb-blikplus/    тема (см. §3)
    mu-plugins/pkb-blikplus.php   загрузчик плагина
    mu-plugins/pkb-blikplus/      плагин (см. §4)
```

## 2. Docker и запуск

- Образ `wp`: ядро WordPress лежит в образе в `/var/www/blik` (не в томе). Наш `wp-content` из репозитория кладётся в образ в `/opt/blik/wp-content`.
- Том `wp_content` монтируется в `/var/www/blik/wp-content`: загрузки, сторонние плагины, их переводы. При **каждом** старте `entrypoint.sh` копирует из `/opt/blik/wp-content` в том: тему `themes/pkb-blikplus` (с удалением лишних файлов), `mu-plugins/pkb-blikplus*`, `languages/` (без удаления). Поэтому обновление сайта = пересобрать образ.
- Том `db_data` — база (префикс таблиц `blik_`). Тома `caddy_data` и `caddy_config` — сертификаты и состояние Caddy: не удаляйте их, иначе Let's Encrypt будет выпускать сертификат заново (у него есть лимиты).
- Первый запуск (WordPress ещё не установлен): `wp core install` с данными из `.env`, язык `ru_RU`, тема `pkb-blikplus`, постоянные ссылки `/%postname%/`, затем `wp blik setup`. Каждый следующий старт: `wp core update-db`, `wp blik setup` (идемпотентно: создаёт недостающие страницы, ничего не перезаписывает), сброс правил ссылок.
- Ключи и соли WordPress генерируются при первом запуске и хранятся в томе: `wp-content/blik-secrets.php` (доступ из веба закрыт).
- Обновления ядра из админки выключены (ядро — в образе). Плагины из каталога ставить можно: они в томе.
- Caddy получает сертификат Let's Encrypt для `DOMAIN` и проксирует на `wp:80`. Для `DOMAIN=localhost` — локальный сертификат.

Что важно знать теме и плагину:

- Переменные `.env` попадают в PHP как переменные процесса: читать через `getenv('SMTP_HOST')`, а не `$_ENV` (в `variables_order` нет `E`). Работает и в Apache (mod_php), и в wp-cli. `DB_ROOT_PASSWORD` в контейнер `wp` не передаётся.
- `wp` в контейнере — обёртка: wp-cli всегда работает от `www-data` с тем же окружением, путь к сайту задан в `/etc/wp-cli/config.yml`. entrypoint вызывает просто `wp blik setup` — только если `wp cli has-command 'blik setup'` успешна; ошибка команды пишется в журнал, но сайт всё равно запускается.
- Установка и служебные шаги (`core install`, опции, `theme activate`, `core update-db`) идут без темы и mu-плагинов, поэтому ошибка PHP в них не мешает установке. `wp blik setup` и `wp rewrite flush` — с темой и плагином, и только если WordPress с ними загружается.
- Служебная опция `blik_docker_theme_activated`: тема `pkb-blikplus` включается один раз; если администратор выберет другую, entrypoint её не трогает.
- Apache не читает `.htaccess` (правила — `docker/apache-blik.conf`). Закрыты: `xmlrpc.php`, `wp-admin/install.php`, любой PHP в `uploads/`, `*.log`, `*.sql`, `*.mo`/`*.po`, скрытые файлы. `REMOTE_ADDR` — настоящий IP посетителя (mod_remoteip берёт его из `X-Forwarded-For`, который ставит Caddy), `is_ssl()` — `true`. PHP: загрузка до 32 МБ, `max_input_vars = 5000`.
- Кеш в браузере: файлы с `?v=`/`?ver=` в адресе и шрифты — год (`immutable`), прочие файлы темы — неделя, загрузки — 30 дней. Поэтому все ссылки на `assets/` — через `blik_asset()`.
- Проверка здоровья контейнера — `GET /wp-login.php` с `127.0.0.1` (User-Agent `blik-healthcheck`): не закрывайте эту страницу для локальных запросов.

Переменные `.env` (имена фиксированы, их читают `docker-compose.yml`, `wp-config.php`, `entrypoint.sh`, плагин):

| Переменная | Смысл |
|---|---|
| `DOMAIN` | домен сайта, например `pkb-blik.ru` |
| `SITE_URL` | необязательно; по умолчанию `https://$DOMAIN` (с `:$HTTPS_PORT`, если он не 443) |
| `HTTP_PORT`, `HTTPS_PORT` | порты Caddy на сервере, по умолчанию 80 и 443 |
| `ACME_EMAIL` | почта для Let's Encrypt; пусто — `WP_ADMIN_EMAIL` |
| `WP_ADMIN_USER`, `WP_ADMIN_PASSWORD`, `WP_ADMIN_EMAIL` | первый администратор (пустой пароль — сгенерируется и напечатается в лог один раз) |
| `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `DB_ROOT_PASSWORD` | база |
| `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASSWORD`, `SMTP_SECURE` (`ssl`/`tls`/пусто), `MAIL_FROM`, `MAIL_FROM_NAME` | почта; если `SMTP_HOST` задан, он важнее настроек в админке |
| `LEADS_EMAIL` | куда слать заявки при первом запуске (дальше — в админке) |
| `WP_DEBUG` | `1` — режим отладки |

## 3. Тема `pkb-blikplus`

```
style.css, functions.php, front-page.php, page.php, single-blik_case.php, 404.php, index.php   — руками
inc/*.php                       — руками: рендер, поля, ссылки, подключение ресурсов, решения (cases.php)
parts/dyn/*.php                 — руками: динамические блоки (список проектов, вакансии)
views/<view>.php                — СГЕНЕРИРОВАНО: страница целиком, <!DOCTYPE> … </html>
parts/{head,header,footer,cta}.php — СГЕНЕРИРОВАНО из site/partials
fields/<view>.php               — СГЕНЕРИРОВАНО: схема текстовых полей страницы
setup/pages.php                 — СГЕНЕРИРОВАНО: список страниц для wp blik setup
setup/samples.php               — СГЕНЕРИРОВАНО: примеры проектов (из карточек cases.html)
setup/vacancies.php             — СГЕНЕРИРОВАНО: примеры вакансий (из careers.html, метка wp:part vacancies)
assets/                         — СКОПИРОВАНО из site/assets; шрифты из css/fonts.css вынесены в assets/fonts/*.woff2 (имя с хешем), первые экранные — в <link rel="preload"> в parts/head.php
```

### 3.1 Вид (view)

Каждая статическая страница — вид с ключом:

| Файл в `site/` | view | Адрес на WordPress |
|---|---|---|
| `index.html` | `index` | `/` (страница-главная) |
| `about.html` и другие в корне | имя файла: `about`, `approach`, `partnership`, `cases`, `careers`, `contacts`, `privacy`, `industries`, `directions` | `/about/` … |
| `directions/<x>.html` | `direction-<x>` | `/directions/<x>/` (дочерняя страница `directions`) |
| `cases/plan-fact-shift.html` | `case` | шаблон записи «Решение»: `/cases/<slug>/` |
| остальные `cases/*.html` | — | тексты решений: генератор сопоставляет их с шаблоном по секциям и кладёт в `setup/samples.php` как `_blik_fields` |
| `404.html` | `404` | страница 404 |
| `partials/*.html` | `_global` | общие блоки: шапка, подвал, заявка, окно заявки |

Страница WordPress знает свой вид из мета-поля `_blik_view` (строка). Его ставит `wp blik setup`; редактор его не меняет.

### 3.2 Текстовые поля

Генератор находит в вёрстке тексты (заголовки, абзацы, пункты, кнопки, подписи) и заменяет каждый на вызов `<?php blik_t('<key>'); ?>`. Исходный текст становится значением по умолчанию в схеме `fields/<view>.php`:

```php
<?php return [
  'view'     => 'about',
  'title'    => 'О компании',            // название страницы
  'sections' => [
    [
      'id'     => 'hero',                 // id секции в вёрстке или s<N>
      'label'  => 'Инженеры, которые доводят до запуска',  // заголовок секции, по нему редактор узнаёт блок
      'fields' => [
        [
          'key'       => 'hero.h1-7f3a',  // уникален в пределах вида
          'label'     => 'Заголовок',     // что это: Заголовок / Текст / Пункт / Кнопка / Подпись / Цифра / Ссылка
          'multiline' => false,           // true — показывать многострочное поле
          'default'   => 'Инженеры, которые доводят <em>до&nbsp;запуска</em>',  // HTML
        ],
      ],
    ],
  ],
];
```

- Ключ = `<секция>.<тег>-<4 знака хеша исходного текста>` (+ `-2`, `-3` для одинаковых текстов). Если в `site/` поменяют исходный текст, ключ изменится, и старая правка редактора просто перестанет показываться — текст не уедет в чужое место.
- Значения хранятся **только правки**, не копия умолчаний:
  - страницы и записи «Решение» — мета-поле `_blik_fields` (массив `key => html`);
  - `_global` — опция `blik_fields__global`;
  - `404` — опция `blik_fields_404`.
- Пустая строка или отсутствие ключа = показывается текст по умолчанию.
- Разрешённый HTML в значениях: `em` (зелёный акцент), `b`, `strong`, `i[class]`, `s`, `br`, `wbr`, `small`, `sup`, `sub`, `span[class|title]`, `a[href|class|target|rel]`. Сущности (`&nbsp;`) сохраняются. Сохранение проходит через `wp_kses` с этим списком и через типограф `blik_typograph()`.
- Подстановки в текстах: `{phone}`, `{email}` → значения из настроек.
- Заглушки в вёрстке — `<span class="ph" title="Заглушка: …">…</span>`. Пока в значении поля есть `class="ph"`, поле считается незаполненным (отчёт «Что заполнить»).

Функции темы (плагин может их вызывать):

| Функция | Что делает |
|---|---|
| `blik_schema(string $view): ?array` | схема вида из `fields/<view>.php` (кешируется) |
| `blik_views(): array` | список всех видов из `setup/pages.php` + `case`, `404`, `_global` |
| `blik_field(string $key, ?string $view = null, ?int $post_id = null): string` | значение поля (правка или умолчание), с подстановками |
| `blik_t(string $key): void` | `echo blik_field($key)` для текущего вида и записи |
| `blik_url(string $target): string` | адрес по виду: `blik_url('about')`, `blik_url('direction-mes')`, `blik_url('index')`; с якорем: `blik_url('index#formats')` |
| `blik_asset(string $path): string` | URL файла темы с версией: `blik_asset('css/blik.css')` |
| `blik_part(string $name, array $args = []): void` | подключает `parts/<name>.php` или `parts/dyn/<name>.php` |
| `blik_current_view(): string` | вид текущего запроса |

### 3.3 Метки в статическом сайте

В `site/` можно ставить метки, которые браузер не видит, а генератор понимает:

- `<!-- wp:part NAME -->…<!-- /wp:part -->` — содержимое заменяется на `<?php blik_part('NAME'); ?>` (файл `parts/dyn/NAME.php`). Внутри — статический пример для прототипа.
- `data-proto` у элемента — элемент есть только в прототипе, в тему не попадает.
- `data-wp-bind="title"` — в шаблоне записи текст элемента берётся из заголовка записи.
- `data-wp-skip` — не делать тексты внутри элемента редактируемыми.

Ссылки `tel:`/`mailto:` и атрибуты `data-copy` с телефоном и почтой генератор подставляет из настроек.

## 4. Плагин `pkb-blikplus` (mu-plugin)

Файлы в `mu-plugins/pkb-blikplus/`, загрузчик `mu-plugins/pkb-blikplus.php` подключает их по порядку. Префикс функций `blik_`, текстовый домен не нужен (интерфейс только на русском).

### 4.1 Настройки — опция `blik_settings` (массив)

| Ключ | Что |
|---|---|
| `phone` | телефон для показа: `+7 (962) 760‑01‑76` |
| `email` | `pkb.blik@yandex.ru` |
| `leads_emails` | адреса для заявок через запятую |
| `tg_token`, `tg_chat` | Telegram-бот для уведомлений о заявках |
| `webhook` | URL, куда POST-ом уходит заявка в JSON (CRM) |
| `smtp_host`, `smtp_port`, `smtp_user`, `smtp_pass`, `smtp_secure`, `mail_from`, `mail_from_name` | почта (переменные окружения важнее) |
| `metrika` | номер счётчика Яндекс Метрики |
| `head_code`, `body_code` | свой код в `<head>` и в начало `<body>` (только для администратора) |
| `retention_months` | через сколько месяцев удалять заявки (0 — не удалять) |

Функции плагина (тема может их вызывать; mu-plugin загружается раньше темы):

| Функция | Что делает |
|---|---|
| `blik_opt(string $key, $default = '')` | значение настройки |
| `blik_phone_href(): string` | `tel:+79627600176` из `phone` |
| `blik_kses(string $html): string` | чистит HTML поля по списку §3.2 |
| `blik_typograph(string $html): string` | неразрывные пробелы после коротких слов и перед тире; теги и атрибуты не трогает |
| `blik_groups(): array` | `['g1' => 'Устройства и производство', 'g2' => 'Бизнес и разработка', 'g3' => 'Данные и ИИ', 'g4' => 'Инфраструктура и защита']`; цвет группы в вёрстке — `var(--c1)`…`var(--c4)` |
| `blik_seo_head(): void` | см. §4.5 |

### 4.2 Заявки

- Тип записи `blik_lead` (не публичный). Мета: `name`, `company`, `phone`, `email`, `message`, `topic`, `form`, `page`, `vacancy`, `status` (`new`/`work`/`done`/`spam`), `ua`, `ip_hash`; из админки — `note` (заметка менеджера) и `notify_log` (журнал отправки уведомлений: почта, Telegram, webhook).
- `POST /wp-json/blik/v1/lead`, тело JSON:
  `{ "form": "modal|contacts|careers|page", "topic": "task|complex|partner|other|career", "name", "company", "phone", "email", "message", "vacancy", "consent": true, "page": "/about/", "hp": "", "t": 5230 }`
  - `hp` — ловушка для ботов, должна быть пустой; `t` — сколько миллисекунд форма была открыта (меньше 2500 или нет поля — бот).
  - `form` вне списка превращается в `page`, `topic` вне списка — в `career` (если есть `vacancy`) или `other`; `page` — только путь на этом сайте.
  - Ответ `200 {"ok":true}`; `422 {"ok":false,"code":"invalid","fields":{"phone":"…"}}`; `429 {"ok":false,"code":"rate"}`; `500 {"ok":false,"code":"error"}` — не удалось сохранить. Тело больше 64 КБ Caddy отклоняет с `413`.
  - Подозрение на бота — тихо `200 {"ok":true}`, уведомления не уходят. Если поля верные, заявка сохраняется со статусом `spam`; если поля пустые или неверные — не сохраняется.
  - Обязательные: `name`, `phone`, `consent`. Телефон: 11 цифр с `7` или `8` в начале либо 10 цифр с `9` в начале; хранится как `+7XXXXXXXXXX`.
  - Ограничение: 5 заявок за 10 минут с одного IP; с частного адреса (шлюз Docker — так выглядят посетители по IPv6) — 30.
- Уведомления: письмо на `leads_emails` (Reply-To — почта клиента), Telegram, webhook. Ошибка уведомления не теряет заявку.
- В админке: меню «Заявки» с числом новых, колонки, фильтр по статусу, смена статуса, выгрузка CSV.

### 4.3 Решения, вакансии, журнал

- `blik_case` — «Решения», адрес `/cases/<slug>/`, архива нет (список — на странице `cases`). Мета `_blik_case`: `group` (`g1`…`g4`), `summary` (HTML), `tags` (массив строк), `cover` (тип обложки из `cases.js`), `seed`, `client` (HTML), `featured` (bool), `badge` (строка над обложкой, например «Внедрено в 2027»; пусто — без значка, на странице решения подпись «Типовое решение»). Тексты страницы решения — `_blik_fields` по схеме `case`. Вывод — `inc/cases.php` (карточка, ссылки на направления, цвет луча группы) и части `parts/dyn/cases-list.php`, `case-cover.php`, `case-dirs.php`, `cases-related.php`. Схема «было / стало» (`parts/case-scheme.php`, генерируется) показывается только у решения `plan-fact-shift`.
- `blik_vacancy` — «Вакансии», без своих страниц (показываются на `careers`). Мета `_blik_vacancy`: `group` (`g1`…`g4`/`all`), `format`, `employment`, `salary`, `summary`, `duties`, `requirements`, `conditions` (многострочные — по пункту в строке).
- Порядок вывода — `menu_order`, затем дата.
- `blik_journal` — «Журнал», адрес `/journal/<slug>/`, список — на странице `journal`, сортировка по дате (новые первыми). Заголовок, текст (`post_content`, HTML), анонс (`post_excerpt`), мета `_blik_kicker` (рубрика) и `_blik_scene` (`cosmos`, `plan`, `newyear` или пусто — сцена первого экрана и обложка). Вид записи — `journal-entry`, шаблон генерируется из `site/journal/ai-meetings.html`; части `parts/dyn/journal-*.php`, сцены `parts/scene-cosmos.php`, `parts/scene-plan.php`, `parts/scene-newyear.php`, функции `inc/journal.php`. В тексте подставляются `{email}`, `{phone}`, `{phone_href}`, `{url-<вид>}` (двоеточие пишется как `~`: `{url-case~release-1c}`) и `{asset-<путь>}` — файл темы из `assets/` с версией (картинки и PDF, на которые ссылается текст записи в `site/`). Стартовые записи — `setup/journal.php` (генерируется из `site/journal/*.html` в порядке ленты `site/journal.html`); `wp blik setup` создаёт каждую один раз (опция `blik_setup_journal_done`), а при обновлении темы заменяет текст стартовой записи новым, только если её никто не правил: отпечаток `_blik_seed_hash` совпадает, у записи без отпечатка нет ревизий.

### 4.4 Редактирование текстов

- На экране страницы с `_blik_view` блочный редактор выключен, вместо него — блок «Тексты страницы»: секции из схемы, у каждого поля подпись, исходный текст, кнопки «Акцент», «Жирный», «Перенос», «Вернуть исходный».
- «ПКБ БЛИК+ → Общие блоки» — поля `_global` и `404`.
- «ПКБ БЛИК+ → Что заполнить» — все поля, где осталась заглушка, со ссылкой на редактирование.

### 4.5 SEO

- Мета `_blik_seo` у страниц и решений: `title`, `description`, `image` (ID вложения), `noindex`. Служебные: `_blik_seo_default` (заголовок и описание из макета, обновляет `wp blik setup`), `_blik_noindex` (копия флага для исключения из карты сайта одним запросом).
- Умолчания — из `<title>` и `<meta name="description">` статической страницы (в `setup/pages.php`).
- `blik_seo_head()` печатает `<title>`, description, canonical, robots, Open Graph, JSON-LD организации. Тема вызывает её в `<head>` вместо своего `<title>`.
- Карта сайта — встроенная `wp-sitemap.xml` (только страницы и решения), `robots.txt` со ссылкой на неё.

### 4.6 Команда `wp blik setup`

Читает `setup/pages.php` темы и создаёт недостающие страницы (по `_blik_view`), назначает главную, создаёт типовые решения из `setup/samples.php` (с текстами страниц и описанием для поисковиков) и черновики вакансий из `setup/vacancies.php` (только при первом запуске; сейчас список вакансий пуст), при первом запуске берёт из окружения только `LEADS_EMAIL` (адреса для заявок). SMTP в настройки не копируется: `SMTP_*` читаются из окружения при каждой отправке письма. Повторный запуск ничего не перезаписывает.

Отметки выполненных шагов — опции `blik_setup_done` (время первого запуска), `blik_setup_samples_done`, `blik_setup_vacancies_done`: удалённые администратором решения и вакансии не создаются снова.

Обновление содержимого уже работающего сайта — опция `blik_content_version`. Версия 2: записи с заголовком «Пример: …» переписываются в типовые решения, у остальных убираются значок «Пример формата» и заказчик-заглушка; черновики вакансий с зарплатой «XXX» уходят в корзину; страница «Проекты» переименовывается в «Решения»; срок хранения заявок 0 → 12 месяцев. Запускается один раз, при первом `wp blik setup` после обновления.

## 5. Форма на сайте

Тема печатает перед `blik.js`:

```html
<script>window.BLIK_WP = { base: "https://…/", lead: "https://…/wp-json/blik/v1/lead", done: { title: "…", text: "…" }, fail: "…" };</script>
```

`base` — адрес главной (для ссылок, которые скрипты строят сами). `blik.js`: если `window.BLIK_WP` есть, после проверки отправляет JSON (§4.2) и показывает «спасибо» из `done`; если нет — работает как прототип.
