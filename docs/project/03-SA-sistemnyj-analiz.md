# Системный анализ — сайт ПКБ БЛИК+

| | |
|---|---|
| Документ | Системный анализ (СА) корпоративного сайта ПКБ БЛИК+ с админкой на WordPress |
| Версия | 1.0 от 13.12.2026 |
| Разработал | Аристарх |
| Статус | черновик для согласования |
| Связанные документы | [00-reestr.md](00-reestr.md) — функции `F-xx`, роли, глоссарий; [api/openapi.yaml](api/openapi.yaml) — спецификация API; `wordpress/ARCHITECTURE.md` — контракт темы и плагина; `wordpress/README.md` — эксплуатация |

## 1. Назначение документа и границы системы

### 1.1 Назначение

Документ описывает, как устроен сайт ПКБ БЛИК+ на уровне системы: из каких частей он состоит, какие данные хранит, кто и что может делать, как проходят основные сценарии, какой у сайта внешний API и как он развёртывается. Все сведения взяты из кода репозитория на дату документа. Документ служит основой для ТЗ (02), программы испытаний (04) и аудита; функции везде называются по номерам `F-xx` из реестра, варианты использования — `UC-xx`, пользовательские истории — `US-xx`.

### 1.2 Границы системы

В систему входят:

- публичный сайт — тема WordPress `pkb-blikplus`, сгенерированная из статического прототипа `site/` (F-01…F-16);
- админка — mu‑плагин `pkb-blikplus` поверх стандартной админки WordPress (F-20…F-33);
- инфраструктура — Docker‑образ `wp`, Docker Compose со службами `db`, `caddy`, `mailpit` (только для разработки), скрипты `init.sh`, `backup.sh`, `restore.sh` (F-40…F-43);
- генератор темы `wordpress/tools/build-theme.mjs` (F-44) — инструмент разработчика, на сервере не работает.

Вне системы (внешние системы и среда):

- почтовый сервер SMTP (например, Яндекс 360) и почтовые ящики получателей;
- Telegram Bot API и чат менеджеров;
- CRM заказчика, принимающая заявки по webhook;
- Яндекс Метрика (счётчик загружается в браузер посетителя напрямую с `mc.yandex.ru`);
- центр сертификации Let's Encrypt (сертификат получает и продлевает Caddy);
- DNS домена, сервер (VPS) с Linux и Docker, внешнее хранилище копий.

### 1.3 Источники

| Часть | Файлы |
|---|---|
| Прототип и фронтенд | `site/*.html`, `site/partials/*.html`, `site/assets/js/blik.js`, `site/assets/js/pages/*.js` |
| Генератор | `wordpress/tools/build-theme.mjs` |
| Тема | `wordpress/wp-content/themes/pkb-blikplus/` (`functions.php`, `inc/core.php`, `inc/render.php`, `inc/assets.php`, `views/`, `fields/`, `parts/`, `parts/dyn/`, `setup/`) |
| Плагин | `wordpress/wp-content/mu-plugins/pkb-blikplus.php` и `pkb-blikplus/*.php`, `pkb-blikplus/assets/` |
| Развёртывание | `wordpress/docker-compose.yml`, `wordpress/Dockerfile`, `wordpress/docker/*`, `wordpress/scripts/*.sh`, `wordpress/.env.example` |

## 2. Архитектура

### 2.1 Контекст системы (C4, уровень 1)

```mermaid
flowchart LR
  visitor["Посетитель<br/>заказчик, партнёр, соискатель"]
  editor["Редактор<br/>маркетинг, HR"]
  admin["Администратор сайта"]
  manager["Менеджер по заявкам"]
  sysadm["Системный администратор"]
  site["Сайт ПКБ БЛИК+<br/>WordPress, тема pkb-blikplus,<br/>mu-плагин pkb-blikplus"]
  smtp["Почтовый сервер SMTP"]
  tg["Telegram Bot API"]
  crm["CRM заказчика<br/>(webhook)"]
  ym["Яндекс Метрика"]
  le["Let's Encrypt"]

  visitor -->|"HTTPS: страницы, заявка, отклик"| site
  visitor -.->|"tag.js из браузера, цель lead"| ym
  editor -->|"HTTPS /wp-admin: тексты, проекты, вакансии, заявки"| site
  admin -->|"HTTPS /wp-admin: настройки, пользователи"| site
  sysadm -->|"SSH: docker compose, backup.sh, restore.sh"| site
  site -->|"SMTP: письмо о заявке"| smtp
  smtp -->|"письмо, Reply-To клиента"| manager
  site -->|"HTTPS: sendMessage"| tg
  tg -->|"сообщение в чат"| manager
  site -->|"HTTPS POST JSON"| crm
  site <-->|"ACME: выпуск и продление сертификата"| le
  manager -->|"HTTPS /wp-admin: статусы, комментарии"| site

  classDef ext fill:#eef1ec,stroke:#8c948e,color:#1b201d
  classDef sys fill:#b4f06a,stroke:#3d7a1f,color:#090b0a
  class smtp,tg,crm,ym,le ext
  class site sys
```

Менеджер по заявкам в WordPress работает под ролью «Редактор» (или «Администратор»): отдельной роли в коде нет. Системный администратор работает с сервером, а не с ролью WordPress.

### 2.2 Контейнеры (C4, уровень 2)

```mermaid
flowchart TB
  browser["Браузер посетителя или сотрудника"]
  subgraph host["Сервер: Docker Compose, проект pkb-blikplus"]
    caddy["caddy (caddy:2-alpine)<br/>TLS, http→https, www→без www,<br/>сжатие zstd/gzip, заголовки безопасности"]
    subgraph wpbox["wp (образ из wordpress/Dockerfile)"]
      apache["Apache 2 + mod_php 8.3<br/>apache-blik.conf, mod_remoteip"]
      core["Ядро WordPress 7.1.5<br/>/var/www/blik (в образе)"]
      theme["Тема pkb-blikplus"]
      mu["mu-плагин pkb-blikplus"]
      cli["wp-cli (обёртка wp, от www-data)"]
    end
    db[("db (mariadb:11.4)<br/>база, таблицы blik_*")]
    mailpit["mailpit (профиль dev)<br/>перехват писем, :8025"]
    vdb[("том db_data")]
    vwp[("том wp_content")]
    vcd[("тома caddy_data, caddy_config")]
  end
  ext["SMTP, Telegram, CRM, Let's Encrypt"]

  browser -->|"443 TCP/UDP, 80 → 301"| caddy
  caddy -->|"HTTP wp:80, X-Forwarded-For, X-Forwarded-Proto"| apache
  apache --> core
  core --> theme
  core --> mu
  cli --> core
  core -->|"mysqli db:3306"| db
  db --- vdb
  core ---|"/var/www/blik/wp-content"| vwp
  caddy --- vcd
  mu -.->|"SMTP mailpit:1025, только dev"| mailpit
  mu -->|"исходящие HTTPS и SMTP"| ext
  caddy -->|"ACME"| ext
```

| Контейнер | Образ | Порты | Тома | Проверка здоровья |
|---|---|---|---|---|
| `caddy` | `caddy:2-alpine` | `HTTP_PORT:80`, `HTTPS_PORT:443` (TCP и UDP) | `caddy_data`, `caddy_config`, `Caddyfile` (только чтение) | нет; зависит от `wp` |
| `wp` | сборка `wordpress/Dockerfile` (`FROM wordpress:7.1.5-php8.3-apache`) | наружу не публикуется | `wp_content` → `/var/www/blik/wp-content` | `curl http://localhost/wp-login.php` с `User-Agent: blik-healthcheck`, каждые 30 с, 3 попытки, старт 180 с |
| `db` | `mariadb:11.4` (utf8mb4, `max-allowed-packet=64M`) | наружу не публикуется | `db_data` → `/var/lib/mysql` | `healthcheck.sh --connect --innodb_initialized`, каждые 10 с |
| `mailpit` | `axllent/mailpit`, профиль `dev` | `127.0.0.1:MAILPIT_PORT:8025` | — | — |

Ядро WordPress лежит в образе и принадлежит `root`; в томе `wp_content` — загрузки, сторонние плагины, переводы и ключи `blik-secrets.php`. Тема и плагин при каждом старте копируются из `/opt/blik/wp-content` образа в том. У Caddy в Docker‑сети есть псевдоним, равный `DOMAIN`, поэтому запросы WordPress к самому себе (WP‑Cron, «Здоровье сайта») идут через Caddy. Журналы всех служб — драйвер `json-file`, 3 файла по 10 МБ.

### 2.3 Развёртывание

```mermaid
flowchart LR
  dns["DNS: A-записи домена и www.домена → IP сервера"]
  subgraph vps["VPS: Linux, Docker 24+, от 1 ГБ памяти, от 10 ГБ диска"]
    subgraph dir["/opt/pkb-blikplus/wordpress"]
      env[".env (из init.sh, права 600)"]
      compose["docker-compose.yml, Dockerfile, docker/"]
      backups["backups/ГГГГ-ММ-ДД_ЧЧММ/<br/>db.sql.gz, wp-content.tar.gz"]
    end
    cron["cron 03:15: scripts/backup.sh"]
    stack["стек: caddy, wp, db"]
  end
  le["Let's Encrypt"]
  pc["Компьютер администратора"]

  dns --> stack
  env --> stack
  compose --> stack
  cron --> backups
  stack -->|"ACME HTTP-01 / TLS-ALPN"| le
  pc -->|"ssh: git pull, docker compose up -d --build"| vps
  backups -->|"scp -r backups ./"| pc
```

Порядок первого развёртывания — в UC-10, обновления — в UC-12, копий — в UC-11.

### 2.4 Конвейер «site/ → build-theme.mjs → тема»

```mermaid
flowchart LR
  site["site/<br/>*.html, directions/*.html,<br/>cases/*.html, partials/*.html,<br/>assets/"]
  gen["wordpress/tools/build-theme.mjs<br/>Node 20+, parse5"]
  subgraph gened["Сгенерировано (не править руками)"]
    views["views/&lt;вид&gt;.php"]
    fields["fields/&lt;вид&gt;.php<br/>схема текстовых полей"]
    parts["parts/head, header, footer, cta"]
    setup["setup/pages.php, samples.php,<br/>vacancies.php, assets.php"]
    assets["assets/ (копия site/assets)"]
  end
  hand["Руками: functions.php, inc/*.php,<br/>parts/dyn/*.php, шаблоны WordPress"]
  repo["Тема pkb-blikplus в git"]
  image["docker compose build:<br/>/opt/blik/wp-content в образе"]
  vol["entrypoint.sh: копия в том wp_content"]
  wpsetup["wp blik setup:<br/>страницы по setup/pages.php"]

  site --> gen
  gen --> views
  gen --> fields
  gen --> parts
  gen --> setup
  gen --> assets
  gened --> repo
  hand --> repo
  repo --> image --> vol --> wpsetup
```

Генератор находит в вёрстке тексты и заменяет их вызовами `blik_t('<секция>.<тег>-<хеш>')`, исходный текст становится умолчанием в `fields/<вид>.php`; ссылки на страницы — `blik_url()`, файлы — `blik_asset()` с версией из `setup/assets.php` (хеш содержимого). Метки `<!-- wp:part NAME -->` заменяются на `blik_part('NAME')` (динамические блоки `parts/dyn/cases-list.php`, `vacancies.php`, `vacancies-count.php`), элементы с `data-proto` в тему не попадают. Режим `node build-theme.mjs --check` проверяет, что тема совпадает с `site/`. Сейчас генератор даёт 20 страниц в `setup/pages.php`, 8 примеров проектов и 3 черновика вакансий; всего видов со схемой полей — 23 (20 страниц + `case`, `404`, `_global`).

## 3. Компоненты

### 3.1 Тема `pkb-blikplus`

| Модуль | Ответственность | Основные функции и хуки |
|---|---|---|
| `functions.php` | подключает `inc/core.php`, `inc/render.php`, `inc/assets.php` | константа `BLIK_THEME_DIR` |
| `front-page.php`, `page.php`, `single-blik_case.php`, `404.php`, `index.php` | выбор вида для запроса | `blik_render('index' \| вид страницы \| 'case' \| '404' \| '_plain')` |
| `inc/core.php` | виды, схемы полей, значения полей, адреса | `blik_manifest()`, `blik_views()`, `blik_schema()`, `blik_view_of_post()`, `blik_current_view()`, `blik_fields_store()`, `blik_overrides()`, `blik_field()`, `blik_t()`, `blik_contact()`, `blik_view_pages()` (кеш `view_pages`), `blik_url()`; `save_post` → сброс кеша |
| `inc/render.php` | вывод вида и частей, настройки формы для `blik.js` | `blik_render()` (неизвестный вид → `404`), `blik_part()`, `blik_front_config()` (печатает `window.BLIK_WP`), `blik_fallback_title()` |
| `inc/assets.php` | версии файлов и чистка `<head>` | `blik_asset()`; снятие стилей блоков и `global-styles`; сдвиг шапки под панель администратора; стили для обычных страниц (`_plain`) |
| `views/*.php`, `parts/*.php` | сгенерированная вёрстка страниц и общих блоков | `parts/head.php` вызывает `blik_seo_head()`, `parts/footer.php` — `blik_front_config()` |
| `parts/dyn/*.php` | динамические блоки | `cases-list.php` (опубликованные `blik_case`), `vacancies.php` (опубликованные `blik_vacancy` или пустое состояние «Сейчас открытых вакансий нет»), `vacancies-count.php` |
| `fields/*.php`, `setup/*.php` | схемы полей, список страниц, примеры, версии файлов | читаются `blik_schema()`, `blik_setup_read()`, `blik_asset()` |

### 3.2 Плагин `pkb-blikplus` (mu‑plugin)

Загрузчик `mu-plugins/pkb-blikplus.php` определяет `BLIK_PLUGIN_VERSION`, `BLIK_PLUGIN_DIR`, `BLIK_PLUGIN_URL` и подключает файлы в указанном порядке.

| Файл | Ответственность | Основные функции и хуки | F |
|---|---|---|---|
| `helpers.php` | настройки, телефон, справочники, очистка HTML, IP | `blik_settings_defaults()`, `blik_settings()`, `blik_opt()`, `blik_settings_update()`, `blik_env()`, `blik_phone_normalize()`, `blik_phone_format()`, `blik_phone_href()`, `blik_groups()`, `blik_cover_types()`, `blik_kses()`, `blik_typograph()`, `blik_has_placeholder()`, `blik_client_ip()`, `blik_ip_is_shared()`, `blik_ip_hash()`, `blik_flash()` | — |
| `settings.php` | меню «ПКБ БЛИК+», страница «Настройки» (4 вкладки) | `admin_menu`, `blik_settings_page()`, `admin_post_blik_save_settings` → `blik_settings_save()` (nonce `blik_settings`, `manage_options`), тесты Telegram, webhook, почты | F-27 |
| `tracking.php` | Яндекс Метрика и свой код | `wp_head` (tag.js, `reachGoal('lead')` по событию `blik:lead`, `head_code`), `wp_body_open` (`noscript`, `body_code`) | F-15 |
| `mail.php` | SMTP, отправитель, ошибки почты | `blik_mail_env()`, `blik_mail_config()`, `phpmailer_init`, `wp_mail_from`, `wp_mail_from_name`, `wp_mail_failed`, `blik_mail_send()`, `blik_mail_test()`, `blik_mail_layout()`; предупреждение «Почта не настроена» | F-26, F-27 |
| `leads.php` | тип записи `blik_lead`, приём заявок | `blik_lead_topics()`, `blik_lead_statuses()`, `blik_lead_forms()`, `blik_lead_meta_keys()`, `rest_api_init` → `POST blik/v1/lead`, `blik_lead_rest_submit()`, `blik_lead_sanitize()`, `blik_lead_rate_limited()`, `blik_lead_store()`, `blik_lead_get()`, `blik_lead_set_status()`, `blik_lead_counts()` | F-13, F-25 |
| `leads-notify.php` | уведомления о заявке | `blik_lead_notify()`, `blik_notify_email()`, `blik_notify_telegram()`, `blik_tg_send()`, `blik_notify_webhook()`, `blik_webhook_post()`, `blik_lead_payload()`, `blik_notify_log()` | F-26 |
| `leads-admin.php` | список, карточка, статусы, CSV, виджет | колонки `manage_blik_lead_posts_columns`, `post_row_actions`, `admin_post_blik_lead_status`, `pre_get_posts`, `posts_search`, `views_edit-blik_lead`, массовые действия, `admin_post_blik_leads_csv`, метабоксы «Заявка», «Статус и комментарий», «Уведомления», `save_post_blik_lead`, `admin_post_blik_lead_resend`, виджет «Новые заявки» | F-25 |
| `leads-privacy.php` | срок хранения и ПДн | WP‑Cron `blik_leads_retention` (раз в сутки) → `blik_leads_retention_run()`; `wp_privacy_personal_data_exporters`, `wp_privacy_personal_data_erasers` (по e‑mail) | F-28 |
| `content.php` | проекты и вакансии | типы `blik_case`, `blik_vacancy`; метабоксы «Карточка проекта», «Вакансия»; `save_post_blik_case`, `save_post_blik_vacancy`; колонки; порядок `menu_order`, затем дата | F-23, F-24 |
| `journal.php` | журнал | тип `blik_journal` (адрес `/journal/<адрес>/`); метабокс «Оформление записи» (`_blik_kicker`, `_blik_scene`), колонки «Рубрика» и «Картинка»; вывод — `single-blik_journal.php`, части `journal-*` и функции `inc/journal.php` темы | F-33, F-16 |
| `comments.php` | без блога и комментариев | `comments_open` = false, скрытие меню «Записи» и «Комментарии», удаление REST `/wp/v2/comments`, без Gravatar | F-32 |
| `fields-admin.php` | «Тексты страницы», «Общие блоки» | `blik_fe_post_view()`, `blik_fe_collect()`, `blik_fe_clean_value()`, `blik_fe_clean()`, `blik_fe_editor()`; `use_block_editor_for_post` = false для страниц с видом и проектов; `save_post` (nonce `blik_fields_{ID}`); `admin_post_blik_save_globals` (nonce `blik_globals`, `edit_pages`); пункт «Редактировать тексты» в панели на сайте | F-20, F-21 |
| `fields-report.php` | «Что заполнить», счётчики заглушек | `blik_todo_collect()`, `blik_todo_total()` (transient `blik_todo_total`, 12 ч), колонка «Заглушек» у страниц и решений, число в меню | F-22 |
| `seo.php` | SEO и карта сайта | `blik_seo_meta()`, `blik_seo_defaults()`, `blik_seo_data()`, `blik_seo_head()`; метабокс «Поиск и соцсети» (nonce `blik_seo_{ID}`); `wp_sitemaps_*` (только страницы и проекты, без `_blik_noindex`); `robots_txt` | F-14, F-30 |
| `security.php` | защита и вход | XML‑RPC выключен, без версии WordPress, закрыт перебор авторов, REST `/wp/v2/users` → 401 для гостей, без паролей приложений, лимит входа (`authenticate`, `wp_login_failed`), `map_meta_cap` → `do_not_allow` для `update_core`, `edit_themes`, `edit_plugins`, `edit_files`; фирменный экран входа | F-32 |
| `dashboard.php` | консоль и меню | виджет «С чего начать», порядок меню, без лишних виджетов и логотипа WordPress | F-31 |
| `setup.php` | команда `wp blik setup` | `blik_setup_run()`, `blik_setup_view_posts()`, класс `Blik_CLI_Command` | F-40, F-24 |
| `assets/admin.js`, `admin.css`, `login.css` | интерфейс полей: «Акцент», «Жирный», «Перенос», «Вернуть исходный», предпросмотр, фильтры «Изменённые» и «Заглушки», поиск; показ секретов | — | F-20 |

### 3.3 Фронтенд `blik.js`

Если тема напечатала `window.BLIK_WP = { lead, base, done: { title, text }, fail }`, то `blik.js` после проверки формы в браузере отправляет JSON на `BLIK_WP.lead`, показывает «спасибо» из `done` и генерирует событие `blik:lead`; без `BLIK_WP` работает как прототип (данные никуда не отправляются). Скрипт добавляет в каждую форму скрытое поле‑ловушку `website`, ставит маску телефона `+7 (XXX) XXX‑XX‑XX`, считает время с открытия формы (`t`) и подсвечивает поля из ответа `422`.

## 4. Модель данных

### 4.1 Физическая модель

Своих таблиц у сайта нет: всё хранится в стандартных таблицах WordPress. Префикс таблиц в `docker/wp-config.php` — `blik_`, поэтому вместо `wp_posts`, `wp_postmeta`, `wp_options` в базе таблицы `blik_posts`, `blik_postmeta`, `blik_options` (ниже используются фактические имена). Кодировка — `utf8mb4`.

```mermaid
erDiagram
  blik_users ||--o{ blik_posts : "post_author"
  blik_posts ||--o{ blik_postmeta : "post_id"
  blik_posts |o--o{ blik_posts : "post_parent"
  blik_options }o--o{ blik_posts : "page_on_front, wp_page_for_privacy_policy"

  blik_posts {
    bigint ID PK
    varchar post_type "page, blik_case, blik_vacancy, blik_lead, attachment"
    varchar post_status "publish, draft, pending, private, future, trash"
    text post_title "название; у заявки - имя, телефон, тема"
    varchar post_name "адрес (slug)"
    bigint post_parent FK "родитель страницы направления"
    int menu_order "порядок вывода"
    datetime post_date_gmt "дата создания, по ней срок хранения"
    bigint post_author FK "у заявки 0"
  }
  blik_postmeta {
    bigint meta_id PK
    bigint post_id FK
    varchar meta_key "_blik_view, _blik_fields, name, status..."
    longtext meta_value "строка или сериализованный массив PHP"
  }
  blik_options {
    bigint option_id PK
    varchar option_name UK "blik_settings, blik_fields__global..."
    longtext option_value "строка или сериализованный массив"
    varchar autoload
  }
  blik_users {
    bigint ID PK
    varchar user_login
    varchar user_email
  }
```

### 4.2 Логическая модель

Логические сущности — записи разных `post_type` и их мета‑поля; полный состав полей — в 4.4–4.6.

```mermaid
erDiagram
  PAGE ||--o| PAGE_FIELDS : "_blik_fields"
  PAGE ||--o| SEO : "_blik_seo"
  PAGE |o--o{ PAGE : "post_parent"
  CASE ||--|| CASE_CARD : "_blik_case"
  CASE ||--o| PAGE_FIELDS : "_blik_fields, схема case"
  CASE ||--o| SEO : "_blik_seo"
  VACANCY ||--|| VACANCY_CARD : "_blik_vacancy"
  LEAD ||--o{ NOTIFY_LOG_ENTRY : "notify_log, до 30"
  SEO }o--o| ATTACHMENT : "image"
  SETTINGS ||--o{ LEAD : "каналы уведомлений"
  GLOBAL_FIELDS }o--|| SETTINGS : "подстановки phone и email"

  PAGE {
    string blik_view "мета _blik_view"
    array blik_seo_default "мета _blik_seo_default"
  }
  CASE_CARD {
    string group "g1..g4"
    string cover "тип обложки"
    bool featured
  }
  VACANCY_CARD {
    string group "g1..g4 или all"
    string duties "по пункту в строке"
  }
  LEAD {
    string phone "+7XXXXXXXXXX"
    string topic "task, complex, partner, other, career"
    string status "new, work, done, spam"
    string ip_hash "хеш IP с солью"
  }
  NOTIFY_LOG_ENTRY {
    int t "unix-время"
    string channel "email, telegram, webhook"
    bool ok
  }
  GLOBAL_FIELDS {
    array blik_fields__global "опция"
    array blik_fields_404 "опция"
  }
  SETTINGS {
    array blik_settings "опция"
  }
```

### 4.3 Записи (`blik_posts`) по типам

| `post_type` | Что это | Публичность | Мета‑поля |
|---|---|---|---|
| `page` с `_blik_view` | страница из прототипа (20 шт.) | публичная, адрес по `post_name`, направления — дочерние у `directions` | `_blik_view`, `_blik_fields`, `_blik_seo`, `_blik_seo_default`, `_blik_noindex` |
| `page` без `_blik_view` | обычная страница, созданная в админке | публичная, вид `_plain` (содержимое из редактора) | стандартные |
| `blik_case` | проект | публичная, `/cases/<slug>/`, архива нет, `show_in_rest = false` | `_blik_case`, `_blik_fields` (схема `case`), `_blik_seo`, `_blik_noindex` |
| `blik_vacancy` | вакансия | не публичная (`public = false`), выводится в блоке на странице `careers` при `post_status = publish` | `_blik_vacancy` |
| `blik_lead` | заявка | не публичная, `show_in_rest = false`, создать из админки нельзя (`create_posts = do_not_allow`) | см. 4.4 |
| `attachment` | загруженная картинка | стандартно | стандартные |

### 4.4 Заявка `blik_lead`

`post_title` — «Имя — +7 (XXX) XXX-XX-XX — Тема» (пустые части пропускаются, без имени — «Без имени»), `post_status = publish` (или `trash` в корзине), `post_author = 0`, `post_date_gmt` — время приёма.

| Мета‑ключ | Тип | Источник | Ограничения и значения |
|---|---|---|---|
| `name` | строка | форма | `sanitize_text_field`, до 100 символов |
| `company` | строка | форма | до 150 |
| `phone` | строка | форма | нормализуется в `+7XXXXXXXXXX` |
| `email` | строка | форма | до 150, `is_email`; может быть пустым |
| `message` | строка | форма | `sanitize_textarea_field`, до 2000 |
| `topic` | строка | форма | `task`, `complex`, `partner`, `other`, `career` |
| `form` | строка | форма | `sanitize_key`, до 30; ожидаются `modal`, `contacts`, `careers`, `page` |
| `page` | строка | форма | только путь, до 200 |
| `vacancy` | строка | форма | до 150 |
| `status` | строка | сервер | `new`, `work`, `done`, `spam` |
| `ua` | строка | заголовок `User-Agent` | до 255 |
| `ip_hash` | строка | сервер | первые 32 hex‑символа `sha256(IP + wp_salt('nonce'))`; сам IP не хранится |
| `note` | строка | админка | комментарий менеджера, до 5000; пустой — мета удаляется |
| `notify_log` | массив | сервер | последние 30 записей `{t, channel, ok, message}` |

### 4.5 Мета страниц и проектов

| Ключ | Где | Структура |
|---|---|---|
| `_blik_view` | `page` | строка — вид (`index`, `about`, `direction-mes`…); ставит `wp blik setup`, в админке не меняется |
| `_blik_fields` | `page` с видом, `blik_case` | массив `ключ поля => HTML`; только отличия от умолчания; нет правок — мета удаляется |
| `_blik_seo` | `page`, `blik_case` | `{title (до 200), description (до 400), image (ID вложения или 0), noindex (bool)}`; всё пусто — мета удаляется |
| `_blik_seo_default` | `page` с видом | `{title, description}` из `<title>` и `<meta name="description">` прототипа; обновляется при каждом `wp blik setup` |
| `_blik_noindex` | `page`, `blik_case` | `1`, если включено «Скрыть от поисковиков» — для исключения из карты сайта |
| `_blik_case` | `blik_case` | `{group: g1…g4, summary: HTML, tags: string[], cover: тип обложки, seed: строка, client: HTML, featured: bool, badge: строка}` |
| `_blik_vacancy` | `blik_vacancy` | `{group: g1…g4 \| all, format, employment, salary, summary, duties, requirements, conditions}`; три последних — по пункту в строке |

Типы обложек (`cover`): `electronics`, `industrial-automation`, `mes`, `consulting`, `business-apps`, `custom-development`, `analytics`, `ai`, `infrastructure`, `security`. Группы: `g1` «Устройства и производство», `g2` «Бизнес и разработка», `g3` «Данные и ИИ», `g4` «Инфраструктура и защита», для вакансий ещё `all` «Через весь спектр».

### 4.6 Опции (`blik_options`)

| Опция | Структура | Кто пишет |
|---|---|---|
| `blik_settings` | массив, ключи ниже | «Настройки», `wp blik setup` (только недостающие ключи) |
| `blik_fields__global` | `ключ => HTML` — правки общих блоков (шапка, меню, подвал, блок и окно заявки, тексты «спасибо» и ошибки формы) | «Общие блоки», вкладка «Шапка, подвал и заявка»; `autoload = yes` |
| `blik_fields_404` | `ключ => HTML` — правки страницы 404 | «Общие блоки», вкладка «Страница 404»; `autoload = no` |
| `blik_setup_done` | unix‑время первого `wp blik setup` | `wp blik setup` |
| `blik_setup_samples_done`, `blik_setup_vacancies_done` | `1` — решения и вакансии уже создавались | `wp blik setup` |
| `blik_content_version` | номер выполненного обновления содержимого (`2` — примеры переписаны в решения, черновики вакансий «XXX» в корзине, страница «Решения», срок хранения 12 мес.) | `wp blik setup` |
| `blik_docker_theme_activated` | `1` — тема уже включалась при старте контейнера | `entrypoint.sh` |
| `_transient_blik_rl_<ip_hash>` | массив unix‑времён принятых заявок, TTL 10 мин | `blik_lead_rate_limited()` |
| `_transient_blik_login_<ip_hash>` | `{n, t}` — неудачные входы, окно 15 мин | `security.php` |
| `_transient_blik_flash_<user_id>` | очередь сообщений админки, 1 мин | `blik_flash()` |
| `_transient_blik_todo_total` | число заглушек, 12 ч | `fields-report.php` |
| `cron` | событие `blik_leads_retention` (daily) | `leads-privacy.php` |

Ключи `blik_settings` (умолчания — `blik_settings_defaults()`):

| Ключ | Тип | Умолчание | Назначение |
|---|---|---|---|
| `phone` | строка | номер из макета (с неразрывными дефисами) | телефон на сайте, `{phone}` в текстах |
| `email` | строка | адрес из макета | почта на сайте, `{email}` в текстах |
| `leads_emails` | строка | при `wp blik setup` — `LEADS_EMAIL`, иначе `admin_email` | получатели писем о заявках через запятую |
| `tg_token`, `tg_chat` | строка | пусто | бот и чат Telegram; ID чата — число (у групп с минусом) или `@имя` |
| `webhook` | строка (URL http/https) | пусто | адрес CRM |
| `smtp_host`, `smtp_port`, `smtp_user`, `smtp_pass`, `smtp_secure` | строка | пусто | SMTP из админки (если `SMTP_HOST` в окружении пуст) |
| `mail_from`, `mail_from_name` | строка | пусто | отправитель (переменные `MAIL_FROM`, `MAIL_FROM_NAME` важнее) |
| `metrika` | строка цифр | пусто | номер счётчика Метрики |
| `head_code`, `body_code` | строка | пусто | свой код, только при праве `unfiltered_html` |
| `retention_months` | целое 0…120 | 0 | срок хранения заявок, 0 — не удалять |

## 5. Роли и права

Используются стандартные роли WordPress; своих ролей и capabilities плагин не создаёт, а назначает существующие права экранам и типам записей.

| Действие | Право (capability) | Посетитель | Редактор | Администратор |
|---|---|:-:|:-:|:-:|
| Читать сайт, оставить заявку или отклик (`POST /wp-json/blik/v1/lead`) | нет (`permission_callback = __return_true`) | да | да | да |
| Список пользователей REST `/wp/v2/users` | вход в систему | нет (401) | да | да |
| Тексты страницы, SEO страницы | `edit_post` для `page` | нет | да | да |
| «Общие блоки», «Что заполнить» | `edit_pages` | нет | да | да |
| Решения, вакансии: создать, изменить, опубликовать | `edit_posts`, `publish_posts` (тип `post`) | нет | да | да |
| Заявки: список, карточка, статусы, комментарий, CSV, повтор уведомлений | `edit_others_posts` | нет | да | да |
| Заявки: в корзину и удалить | `delete_others_posts` | нет | да | да |
| Создать заявку в админке | `do_not_allow` | нет | нет | нет |
| «ПКБ БЛИК+ → Настройки» (контакты, уведомления, почта, Метрика) | `manage_options` | нет | нет (403) | да |
| Свой код в `<head>` и `<body>` | `manage_options` + `unfiltered_html` | нет | нет | да |
| Экспорт и удаление персональных данных (инструменты WordPress) | `manage_options` (через `map_meta_cap` ядра) | нет | нет | да |
| Пользователи, сторонние плагины | права ядра (`list_users`, `install_plugins`…) | нет | нет | да |
| Обновить ядро, править файлы темы и плагинов | `do_not_allow` + `DISALLOW_FILE_EDIT` | нет | нет | нет |

Проверки в коде: каждый обработчик `admin-post` и `save_post` сначала проверяет nonce (`check_admin_referer` или `wp_verify_nonce`), затем право (`current_user_can`); без права — `wp_die('Недостаточно прав.', 403)`. Виджеты консоли и пункты меню показываются по тем же правам.

## 6. Варианты использования

Сводка: UC-01…UC-14. Связь UC с требованиями ТЗ (`ФТ-xx`) — в матрице трассировки (`docs/project/README.md`).

| UC | Название | F | Основной актёр |
|---|---|---|---|
| UC-01 | Оставить заявку из окна | F-13, F-12, F-26, F-15 | Посетитель |
| UC-02 | Откликнуться на вакансию | F-08, F-13 | Посетитель (соискатель) |
| UC-03 | Оставить заявку на странице «Контакты» | F-09, F-13 | Посетитель |
| UC-04 | Обработать заявку | F-25, F-26 | Менеджер по заявкам (Редактор) |
| UC-05 | Изменить тексты страницы | F-20, F-21 | Редактор |
| UC-06 | Заполнить заглушки | F-22, F-20 | Редактор |
| UC-07 | Добавить решение | F-23, F-30, F-06 | Редактор |
| UC-08 | Опубликовать вакансию | F-24, F-08 | Редактор |
| UC-09 | Настроить уведомления | F-27, F-26 | Администратор |
| UC-10 | Развернуть сайт на сервере | F-40, F-41 | Системный администратор |
| UC-11 | Сделать копию и восстановить | F-42 | Системный администратор |
| UC-12 | Обновить сайт | F-43, F-44 | Системный администратор |
| UC-13 | Удалить персональные данные по запросу | F-28 | Администратор |
| UC-14 | Просмотр страниц сайта | F-01, F-02, F-03, F-04, F-05, F-07, F-10, F-11, F-12, F-14 | Посетитель |

### UC-01. Оставить заявку из окна

**F:** F-13, F-12, F-26, F-15. **Актёры:** посетитель; менеджер по заявкам; SMTP, Telegram Bot API, CRM.
**Предусловия:** страница сайта открыта с включённым JavaScript; тема напечатала `window.BLIK_WP`.

Основной поток:

1. Посетитель нажимает кнопку с `data-modal-open` (например, «Обсудить задачу»); открывается окно заявки, запоминается время открытия.
2. Посетитель выбирает формат (чип «Отдельная задача», «Комплексный проект», «Инженерное партнёрство», «Другое»), вводит имя, телефон (маска `+7 (XXX) XXX‑XX‑XX`), при желании компанию, почту, сообщение, отмечает согласие на обработку ПДн и нажимает «Отправить».
3. `blik.js` проверяет обязательные поля, формат почты и 11 цифр телефона и отправляет `POST /wp-json/blik/v1/lead` с `form = modal` (раздел 10).
4. Сервер проверяет лимит, поля, ловушку, сохраняет заявку со статусом `new` и отправляет уведомления (раздел 8.1).
5. Браузер получает `200 {"ok":true}`, показывает текст «спасибо» из общих блоков и генерирует событие `blik:lead`; при подключённой Метрике засчитывается цель `lead`.

Альтернативные потоки:

- 3а. Поле не заполнено или неверно — поле подсвечивается, запрос не отправляется.
- 4а. Сервер вернул `422` — подсвечиваются поля из `fields`, тост «Проверьте отмеченные поля».
- 4б. Сервер вернул `429` — тост «Слишком много заявок подряд. Попробуйте через несколько минут».
- 4в. Ошибка сети или `500` — тост с текстом ошибки формы из общих блоков (`BLIK_WP.fail`).
- 4г. Ловушка сработала (бот) — ответ `200`, заявка сохраняется со статусом `spam` без уведомлений.
- 4д. Уведомление не ушло — заявка сохранена, ошибка записана в журнал уведомлений заявки и в журнал PHP.

**Постусловия:** в базе есть запись `blik_lead` со статусом `new`; счётчик новых заявок в меню и виджете увеличился; менеджер получил письмо и (если настроено) сообщение в Telegram; CRM получила JSON.

### UC-02. Откликнуться на вакансию

**F:** F-08, F-13. **Актёры:** соискатель; HR (редактор).
**Предусловия:** на странице «Карьера» есть опубликованная вакансия или показано пустое состояние с кнопкой «Отправить резюме».

Основной поток:

1. Соискатель раскрывает «Задачи и условия» и нажимает «Откликнуться» (`data-topic="career"`, `data-vacancy="<название>"`).
2. Открывается окно заявки в режиме отклика: свой заголовок и подписи, без форматов и компании; в сообщение подставлено «Отклик на вакансию: <название>».
3. Соискатель заполняет имя, телефон, почту, согласие и отправляет; дальше — как UC-01, шаги 3–5, с `topic = career` и `vacancy = <название>`.

Альтернативные потоки:

- 1а. Вакансий нет — кнопка «Отправить резюме» открывает окно с `topic = career` без `vacancy`.
- 3а. Клиент прислал неизвестную тему, но заполнил `vacancy` — сервер ставит `topic = career`.

**Постусловия:** заявка с темой «Отклик на вакансию «<название>»» в заголовке и теме письма; в списке заявок под темой виден текст вакансии.

### UC-03. Оставить заявку на странице «Контакты»

**F:** F-09, F-13. **Актёры:** посетитель.
**Предусловия:** открыта страница `/contacts/`.

Основной поток:

1. Посетитель выбирает тему чипом или на схеме маршрута; скрипт `contacts.js` записывает её в скрытое поле `topic` и показывает, кто получит заявку.
2. Посетитель заполняет форму и отправляет; `blik.js` шлёт заявку с `form = contacts` (атрибут `data-form-name`), `topic` из скрытого поля.
3. Дальше — как UC-01, шаги 4–5; «спасибо» показывается на месте формы.

Альтернативы — как в UC-01. **Постусловия:** заявка с формой «Страница «Контакты»» в карточке и письме.

### UC-04. Обработать заявку

**F:** F-25, F-26. **Актёры:** менеджер по заявкам (роль «Редактор» или «Администратор»).
**Предусловия:** пользователь вошёл в админку; есть заявки.

Основной поток:

1. Менеджер открывает «Заявки» (в меню — число новых) или виджет «Новые заявки» в консоли.
2. Список показывает дату, имя с компанией и началом сообщения, телефон, почту, тему, страницу и форму, статус с комментарием; по умолчанию — все, кроме спама, свежие сверху. Фильтры: «Все», «Новые», «В работе», «Готово», «Спам», «Корзина»; поиск по имени, компании, почте, тексту, вакансии, комментарию и цифрам телефона (от 4 цифр).
3. Менеджер открывает карточку: контакты (ссылки `tel:` и `mailto:`), сообщение, тема, вакансия, время, страница, форма, браузер.
4. Менеджер выбирает статус («Новая», «В работе», «Готово», «Спам»), пишет комментарий и нажимает «Сохранить» (nonce `blik_lead_save_{ID}`). Открытие карточки статус не меняет.
5. Для выгрузки менеджер нажимает «Скачать CSV»: файл `zayavki-[статус-]ГГГГ-ММ-ДД.csv` с текущими фильтром и поиском.

Альтернативные потоки:

- 4а. Статус меняется из строки списка («В работу», «Готово», «Новая», «Спам»; у спама — только «Не спам») или массовым действием «Отметить: …».
- 4б. «Отправить уведомления ещё раз» в блоке «Уведомления» повторяет все каналы; результат добавляется в журнал.
- 4в. «В корзину» — запись уходит в корзину WordPress; оттуда — «Восстановить» или «Удалить навсегда».
- 4г. Нет права — `403 «Недостаточно прав.»`.

**Постусловия:** у заявки новый `status` и `note`; счётчики пересчитаны (кеш `lead_counts` сброшен).

### UC-05. Изменить тексты страницы

**F:** F-20, F-21. **Актёры:** редактор.
**Предусловия:** страница создана `wp blik setup` (есть `_blik_view`) или это проект.

Основной поток:

1. Редактор открывает «Страницы» → нужную страницу (или «Редактировать тексты» в панели на сайте). Блочного редактора нет — вместо него блок «Тексты страницы»: секции по схеме `fields/<вид>.php`, у каждого поля подпись и исходный текст.
2. Редактор меняет текст; кнопки «Акцент» (`<em>`), «Жирный», «Перенос» (`<br>`), «Вернуть исходный»; предпросмотр; поиск, фильтры «Изменённые» и «Заглушки».
3. Редактор нажимает «Сохранить»; данные уходят формой экрана записи WordPress.
4. Сервер для каждого поля схемы: пустое или равное умолчанию значение удаляет правку; иначе чистит HTML (`blik_kses`), пробелы, ставит неразрывные пробелы (`blik_typograph`), снимает заглушку, если текст в ней изменён; сохраняет `_blik_fields` (раздел 8.2).
5. На сайте `blik_field()` показывает правку вместо умолчания, подставляя `{phone}` и `{email}` из настроек.

Альтернативные потоки:

- 1а. Общие тексты (шапка, меню, подвал, блок и окно заявки, «спасибо») — «ПКБ БЛИК+ → Общие блоки», вкладка «Шапка, подвал и заявка» (опция `blik_fields__global`); страница 404 — вкладка «Страница 404» (`blik_fields_404`). После сохранения — сообщение «Сохранено. Изменено полей: N.».
- 4а. Недопустимые теги (`script`, `iframe` и др.) вырезаются вместе с содержимым.

**Постусловия:** в базе хранятся только отличия от текстов прототипа; счётчик «Что заполнить» сброшен.

### UC-06. Заполнить заглушки

**F:** F-22, F-20. **Актёры:** редактор.
**Предусловия:** в текстах есть `<span class="ph" title="Заглушка: …">`.

Основной поток:

1. Редактор видит число заглушек у пункта «ПКБ БЛИК+ → Что заполнить», в колонке «Заглушек» у страниц и решений, в плитке консоли.
2. На экране «Что заполнить» — все поля с заглушками по страницам, решениям и общим блокам, с подсказкой из `title` и ссылкой на поле.
3. Редактор переходит по ссылке (открывается страница с фильтром «Заглушки»), вписывает настоящие данные и сохраняет (как UC-05).

**Постусловия:** поле без `class="ph"` не считается заглушкой; число в меню уменьшилось.

### UC-07. Добавить решение

**F:** F-23, F-30, F-06. **Актёры:** редактор.

Основной поток:

1. «Решения» → «Добавить решение»; редактор вводит название.
2. Заполняет «Карточку решения»: «Коротко о решении», «Заказчик», «Метки» (через запятую), «Группа направлений», «Обложка», «Вариант рисунка», «Значок на обложке», флажок «Главное решение»; при необходимости «Порядок».
3. Правит тексты страницы решения в «Тексты страницы» (схема `case`) и SEO в «Поиск и соцсети».
4. Нажимает «Опубликовать».

Альтернативы: 4а. «Сохранить черновик» — на сайте не виден. 4б. «Скрыть от поисковиков» — `noindex` и нет в карте сайта.
**Постусловия:** решение в списке на `/cases/` (фильтр по группе, главный — большой карточкой первым) и на своей странице `/cases/<slug>/`.

### UC-08. Опубликовать вакансию

**F:** F-24, F-08. **Актёры:** редактор (HR).
**Предусловия:** при первом запуске вакансий нет; на «Карьере» — «Сейчас открытых вакансий нет».

Основной поток:

1. «Вакансии» → «Добавить вакансию» (или ранее сохранённый черновик).
2. Заполняет «Группа направлений», «Город и формат», «Занятость», «Зарплата» (можно пусто), «Коротко о роли», «Что делать», «Что важно», «Условия» (по пункту в строке; маркеры «-», «•» в начале строки убираются).
3. Нажимает «Опубликовать».

Альтернативы: 3а. Снять с публикации или удалить — вакансия пропадает со страницы; если опубликованных нет — пустое состояние «Сейчас открытых вакансий нет».
**Постусловия:** вакансия на странице «Карьера» в порядке `menu_order`, затем по дате, с кнопкой «Откликнуться».

### UC-09. Настроить уведомления

**F:** F-27, F-26. **Актёры:** администратор; SMTP, Telegram Bot API, CRM.
**Предусловия:** пользователь с правом `manage_options`.

Основной поток:

1. «ПКБ БЛИК+ → Настройки → Заявки и уведомления»: адреса для писем через запятую, токен бота и ID чата Telegram, адрес webhook, срок хранения заявок.
2. Кнопка «Сохранить и отправить тест в Telegram» сохраняет и отправляет «Проверка связи»; «Сохранить и отправить тестовую заявку» шлёт на webhook JSON с `event = test`.
3. Вкладка «Почта»: SMTP (сервер, порт, шифрование, логин, пароль), отправитель; «Сохранить и отправить тестовое письмо».
4. Результат каждого действия — сообщение вверху страницы.

Альтернативные потоки:

- 1а. Неверные адреса отбрасываются (предупреждение со списком); ID чата не число и не `@имя` или webhook не `http(s)://` — значение не сохраняется, поле становится пустым (сообщение об ошибке); токен необычного вида сохраняется с предупреждением.
- 3а. В `.env` задан `SMTP_HOST` — поля SMTP только для просмотра, действуют переменные окружения; `MAIL_FROM`, `MAIL_FROM_NAME` в окружении закрывают соответствующие поля.
- 2а. Тест не прошёл — «Сохранено, но … ответил ошибкой: <текст>».

**Постусловия:** `blik_settings` обновлена; новые заявки уходят по настроенным каналам.

### UC-10. Развернуть сайт на сервере

**F:** F-40, F-41. **Актёры:** системный администратор; Let's Encrypt.
**Предусловия:** VPS с Docker 24+, открыты порты 80 и 443, A‑записи домена и `www` указывают на сервер.

Основной поток:

1. Скопировать `wordpress/` на сервер (например, `/opt/pkb-blikplus/wordpress`).
2. `./scripts/init.sh <домен> <почта администратора>` — создаёт `.env` с доменом, почтой и случайными паролями базы (32 символа); при необходимости дописать `SMTP_*`, `LEADS_EMAIL`, `WP_ADMIN_*`.
3. `docker compose up -d --build`.
4. Контейнер `wp` устанавливает WordPress, включает русский язык и тему, создаёт страницы (раздел 8.3); Caddy получает сертификат.
5. Администратор находит в `docker compose logs wp` строку «Готово. Запускаю Apache» и (если пароль не задан) пароль в рамке «WordPress установлен», открывает `https://<домен>/wp-admin/`.

Альтернативные потоки:

- 2а. `.env` уже есть — `init.sh` отказывается его перезаписывать.
- 3а. Не задана обязательная переменная — `docker compose` сразу сообщает, какой.
- 4а. База отклонила пароль (изменили `DB_PASSWORD` после первого запуска) — `[blik] ОШИБКА` с подсказкой, контейнер перезапускается.
- 4б. Ошибка PHP в теме или плагине — `wp blik setup` пропускается, Apache всё равно запускается, в журнале — суть ошибки.
- 1а. Локальный запуск: `init.sh localhost …`, `docker compose --profile dev up -d --build`, письма — в Mailpit `http://localhost:8025`.

**Постусловия:** сайт доступен по HTTPS; 21 страница, 8 типовых решений, вакансий нет; `blik_settings` с умолчаниями (срок хранения заявок 12 месяцев).

### UC-11. Сделать копию и восстановить

**F:** F-42. **Актёры:** системный администратор.

Основной поток (копия):

1. `./scripts/backup.sh` (или cron в 03:15).
2. Скрипт делает `mariadb-dump --single-transaction` в `db.sql.gz` и проверяет строку «Dump completed»; архивирует том `wp_content` без темы, плагина `pkb-blikplus*`, `upgrade`, `cache`, `debug.log` в `wp-content.tar.gz` и проверяет архив; пишет `README.txt`.
3. Оставляет последние 14 копий (`BACKUP_KEEP`).

Основной поток (восстановление):

1. `./scripts/restore.sh backups/<папка>`; скрипт проверяет архивы и просит ввести «да» (или `--yes`).
2. Останавливает `wp`, пересоздаёт базу, загружает дамп, заменяет содержимое тома `wp_content`, запускает стек.

Альтернативы: 2а. Ошибка на любом шаге копии — папка неполной копии удаляется. 1а. Переезд: скопировать `wordpress/` с `.env` и папкой копии на новый сервер и выполнить восстановление.
**Постусловия:** сайт в состоянии на момент копии; ключи `blik-secrets.php` восстановлены из архива.

### UC-12. Обновить сайт

**F:** F-43, F-44. **Актёры:** системный администратор; разработчик.

Основной поток:

1. Разработчик меняет `site/`, выполняет `node build-theme.mjs` (проверка — `--check`) и коммитит тему.
2. Администратор делает копию (UC-11), затем `git pull` и `docker compose up -d --build`.
3. При старте `entrypoint.sh` заменяет тему и плагин в томе, выполняет `wp core update-db`, `wp blik setup` (создаёт только недостающие страницы, правки не перезаписывает; один раз выполняет обновление содержимого по `blik_content_version`), `wp rewrite flush`.

Альтернативы: 3а. Тексты прототипа изменились — у изменённых текстов новые ключи, старые правки редактора перестают показываться (не попадают в чужие места). 3б. Ошибка PHP — см. UC-10, 4б.
**Постусловия:** новая версия темы и плагина; база, загрузки и правки сохранены.

### UC-13. Удалить персональные данные по запросу

**F:** F-28. **Актёры:** администратор.

Основной поток:

1. «Инструменты → Экспорт персональных данных» или «Удаление персональных данных» → почта клиента → подтверждение запроса по стандартной процедуре WordPress.
2. Экспортёр «Заявки с сайта» выгружает заявки с этой почтой (дата, имя, компания, телефон, почта, тема, вакансия, сообщение, страница); ластик удаляет их безвозвратно.

Альтернатива: автоматическое удаление — раз в сутки (WP‑Cron) безвозвратно удаляются заявки старше `retention_months` месяцев; заявки в корзине не затрагиваются (их удаляет ядро через 30 дней).
**Постусловия:** заявок с этим адресом в базе нет.

### UC-14. Просмотр страниц сайта (F-01, F-02, F-03, F-04, F-05, F-07, F-10, F-11, F-12, F-14)

**F:** F-01, F-02, F-03, F-04, F-05, F-07, F-10, F-11, F-12, F-14. **Актёры:** посетитель; поисковые системы и соцсети (читают разметку).
**Предусловия:** сайт развёрнут, страницы созданы `wp blik setup` (у каждой есть `_blik_view`).

Основной поток:

1. Посетитель открывает главную `/` (F-01): `front-page.php` → `blik_render('index')`; тексты — правки из `_blik_fields` или умолчания из прототипа.
2. Переходит по шапке: мега‑меню «Направления» с группами, на узком экране — мобильное меню; подвал и блок заявки — общие для всех страниц (F-12). Переходы между страницами плавные, есть индикатор прокрутки; при `prefers-reduced-motion: reduce` анимации отключаются.
3. Открывает «Направления» `/directions/` и одну из 10 страниц `/directions/<направление>/` с интерактивной сценой (F-02), «Отрасли» `/industries/` (F-03), «Как работаем» `/approach/` (F-04), «Инженерное партнёрство» `/partnership/` (F-05), «О компании» `/about/` (F-07), «Политику обработки ПДн» `/privacy/` (F-10). Адреса строит `blik_url()` по виду страницы.
4. В `<head>` каждой страницы `blik_seo_head()` отдаёт `<title>`, `description`, `robots`, `canonical`, Open Graph, `twitter:card` и JSON‑LD организации (F-14); карта сайта — `/wp-sitemap.xml` (страницы и проекты), `robots.txt` со ссылкой на неё.

Альтернативные потоки:

- 1а. Адрес не существует — вид `404` «Сигнал потерян» с кодом ответа 404 и `robots: noindex, follow` (F-11); тексты — из «Общие блоки → Страница 404».
- 4а. У страницы отмечено «Скрыть от поисковиков» или она не опубликована — `noindex`, без `canonical`, нет в карте сайта.
- 3а. Обычная страница, созданная в админке без `_blik_view`, — вид `_plain` с содержимым из редактора WordPress.

**Постусловия:** данные не изменяются; при подключённой Метрике визит учитывается счётчиком (F-15).

## 7. Пользовательские истории

**US-01** (F-13). Как посетитель, я хочу оставить заявку в окне на любой странице, чтобы со мной связались.

```gherkin
Сценарий: заявка принята
  Дано открыта страница "/about/" и окно заявки
  Когда я ввожу имя "Иван", телефон "9001234567", отмечаю согласие
  И через 5 секунд после открытия окна нажимаю "Отправить"
  Тогда POST /wp-json/blik/v1/lead возвращает 200 и {"ok":true}
  И на месте формы показан текст "спасибо" из общих блоков
  И в админке есть заявка со статусом "Новая", телефоном "+79001234567" и страницей "/about/"
```

**US-02** (F-13). Как посетитель, я хочу видеть, какое поле заполнено неверно, чтобы исправить его.

```gherkin
Сценарий: ошибка в полях
  Дано запрос без поля "name", с телефоном "123" и "t" = 5000
  Когда запрос отправлен на /wp-json/blik/v1/lead
  Тогда ответ 422 с "code" = "invalid"
  И "fields" содержит "name" и "phone" с текстами ошибок
  И заявка не сохранена и не уменьшает лимит заявок с IP
```

**US-03** (F-08, F-13). Как соискатель, я хочу откликнуться на конкретную вакансию, чтобы HR видел, куда я откликаюсь.

```gherkin
Сценарий: отклик на опубликованную вакансию
  Дано опубликована вакансия "Инженер АСУ ТП"
  Когда я нажимаю "Откликнуться" у этой вакансии и отправляю имя, телефон и согласие
  Тогда сохранена заявка с "topic" = "career" и "vacancy" = "Инженер АСУ ТП"
  И её заголовок и тема письма содержат "Отклик на вакансию «Инженер АСУ ТП»"
```

**US-04** (F-09, F-13). Как посетитель, я хочу отправить заявку со страницы «Контакты» с выбранной темой.

```gherkin
Сценарий: тема из чипа
  Дано открыта страница "/contacts/"
  Когда я выбираю чип "Комплексный проект" и отправляю корректную форму
  Тогда сохранена заявка с "form" = "contacts" и "topic" = "complex"
```

**US-05** (F-13). Как владелец сайта, я хочу, чтобы спам не отвлекал менеджеров.

```gherkin
Сценарий: ловушка для ботов
  Дано запрос с непустым "hp" или с "t" меньше 2500
  Когда запрос отправлен
  Тогда ответ 200 {"ok":true}
  И заявка сохранена со статусом "Спам" и не видна в фильтре "Все"
  И уведомления не отправлялись

Сценарий: лимит по IP
  Дано с публичного IP за 10 минут принято 5 заявок
  Когда отправлена шестая
  Тогда ответ 429 {"ok":false,"code":"rate"} и тост "Слишком много заявок подряд…"
```

**US-06** (F-26). Как менеджер, я хочу сразу получать письмо и сообщение в Telegram о новой заявке.

```gherkin
Сценарий: уведомления по всем каналам
  Дано заданы получатели писем, токен бота, ID чата и адрес webhook
  Когда принята заявка с почтой клиента
  Тогда на каждый адрес пришло письмо "Заявка с сайта: <имя> — <тема>" с Reply-To клиента
  И в чат пришло сообщение "Новая заявка" со ссылкой "открыть в админке"
  И CRM получила POST JSON с "event" = "lead"
  И в карточке заявки журнал "Уведомления" содержит три строки "Отправлено"
```

**US-07** (F-25). Как менеджер, я хочу вести заявку по статусам, чтобы видеть, что не разобрано.

```gherkin
Сценарий: смена статуса
  Дано новая заявка, в меню "Заявки" счётчик 1
  Когда я в строке списка нажимаю "В работу"
  Тогда статус заявки "В работе", счётчик в меню исчез
  И появилось сообщение "Статус заявки: В работе."
```

**US-08** (F-25). Как менеджер, я хочу выгрузить заявки в Excel.

```gherkin
Сценарий: CSV по фильтру
  Дано в списке выбран фильтр "Готово"
  Когда я нажимаю "Скачать CSV"
  Тогда скачивается файл "zayavki-done-<дата>.csv" в UTF-8 с BOM и разделителем ";"
  И в нём только заявки со статусом "Готово" и колонка "Комментарий менеджера"
  И значения, начинающиеся с "=", "+", "-", "@", начинаются с апострофа
```

**US-09** (F-20). Как редактор, я хочу менять тексты страницы без HTML‑редактора.

```gherkin
Сценарий: правка и возврат исходного текста
  Дано страница "О компании" без правок
  Когда я меняю заголовок первой секции и нажимаю "Сохранить"
  Тогда на сайте показан новый заголовок, а в мета "_blik_fields" одна запись
  Когда я нажимаю "Вернуть исходный" и сохраняю
  Тогда на сайте снова исходный текст, мета "_blik_fields" удалена
```

**US-10** (F-22). Как редактор, я хочу видеть, какие данные ещё не вписаны.

```gherkin
Сценарий: заглушка заполнена
  Дано в поле срока ответа на странице "Контакты" стоит заглушка "XX"
  Когда я вписываю в поле "1" вместо заглушки и сохраняю
  Тогда поле исчезает из "Что заполнить", число у пункта меню уменьшается на 1
```

**US-11** (F-23, F-06, F-30). Как редактор, я хочу добавить решение, чтобы оно появилось на сайте.

```gherkin
Сценарий: публикация решения
  Дано заполнены название, группа "Данные и ИИ", обложка "Искусственный интеллект"
  Когда я нажимаю "Опубликовать"
  Тогда карточка видна на "/cases/" в фильтре группы "Данные и ИИ"
  И открывается страница "/cases/<slug>/" с title "<название> — ПКБ БЛИК+"
  И адрес решения есть в "/wp-sitemap.xml", если не отмечено "Скрыть от поисковиков"
```

**US-12** (F-24, F-08). Как HR, я хочу публиковать вакансии без помощи разработчика.

```gherkin
Сценарий: черновик и публикация
  Дано вакансия в статусе "Черновик"
  Тогда её нет на странице "Карьера"
  Когда я её публикую
  Тогда она видна на странице "Карьера" с кнопкой "Откликнуться"
  Когда опубликованных вакансий нет
  Тогда показано "Сейчас открытых вакансий нет" и кнопка отправки резюме
```

**US-13** (F-27, F-26). Как администратор, я хочу проверить каналы уведомлений до запуска.

```gherkin
Сценарий: тест webhook
  Дано указан адрес webhook, который отвечает 200
  Когда я нажимаю "Сохранить и отправить тестовую заявку"
  Тогда CRM получает JSON с "event" = "test" и "id" = 0
  И показано "Сохранено. Тестовая заявка отправлена: ответ HTTP 200."
```

**US-14** (F-29). Как администратор, я хочу, чтобы редактор не мог менять настройки сайта.

```gherkin
Сценарий: редактор без доступа к настройкам
  Дано пользователь с ролью "Редактор"
  Тогда в меню "ПКБ БЛИК+" нет пункта "Настройки"
  Когда он открывает /wp-admin/admin.php?page=blik-settings
  Тогда доступ запрещён
  И разделы "Заявки", "Решения", "Вакансии", "Общие блоки", "Что заполнить" ему доступны
```

**US-15** (F-40, F-42). Как системный администратор, я хочу развернуть сайт одной командой и иметь копии.

```gherkin
Сценарий: первый запуск и копия
  Дано чистый сервер с Docker и .env из init.sh
  Когда я выполняю "docker compose up -d --build"
  Тогда в журнале wp есть "Готово. Запускаю Apache", сайт открывается по HTTPS
  И "wp blik setup" создал 21 страницу
  Когда я выполняю "./scripts/backup.sh"
  Тогда в backups/<дата>/ есть db.sql.gz и wp-content.tar.gz, а restore.sh восстанавливает из них сайт
```

**US-16** (F-31). Как редактор, я хочу сразу после входа видеть, с чего начать и есть ли новые заявки.

```gherkin
Сценарий: консоль «С чего начать» и виджет новых заявок
  Дано есть 2 заявки со статусом "Новая", я вошёл как "Редактор"
  Когда я открываю консоль /wp-admin/
  Тогда первым идёт виджет "С чего начать" с плитками "Тексты страниц", "Заявки" (число 2), "Решения", "Вакансии", "Общие блоки", "Что заполнить"
  И плитки "Настройки" нет (она только для администратора)
  И виджет "Новые заявки" показывает эти 2 заявки (не больше 5 последних) и ссылку "Все новые (2) →"
  Когда обе заявки переведены в "В работе"
  Тогда виджет пишет "Новых заявок нет — все разобраны."
```

**US-17** (F-32). Как администратор, я хочу, чтобы сайт был закрыт от подбора паролей и сбора логинов.

```gherkin
Сценарий: ограничение попыток входа
  Дано с публичного IP за 15 минут было 5 неудачных попыток входа
  Когда с этого IP вводят логин и пароль ещё раз
  Тогда ответ 429 "Слишком много попыток входа" с числом минут до следующей попытки
  И при неверном логине и при неверном пароле текст ошибки одинаковый: "неверный логин или пароль"

Сценарий: закрытые адреса
  Когда гость запрашивает /xmlrpc.php
  Тогда ответ 403
  Когда гость запрашивает /wp-json/wp/v2/users
  Тогда ответ 401 с кодом "rest_forbidden"
  Когда гость открывает /?author=1
  Тогда перенаправление 301 на главную без логина в адресе
```

## 8. Диаграммы последовательности

### 8.1 Отправка заявки

```mermaid
sequenceDiagram
  autonumber
  actor V as Посетитель
  participant B as Браузер (blik.js)
  participant C as Caddy
  participant W as WordPress REST (leads.php)
  participant T as Transient в blik_options
  participant D as MariaDB
  participant N as leads-notify.php
  participant S as SMTP
  participant TG as Telegram Bot API
  participant CRM as CRM (webhook)

  V->>B: заполняет форму, «Отправить»
  B->>B: проверка обязательных полей, почты, 11 цифр телефона
  B->>C: POST /wp-json/blik/v1/lead (JSON, hp, t)
  C->>W: HTTP wp:80, X-Forwarded-For, X-Forwarded-Proto
  W->>T: get_transient(blik_rl_{ip_hash})
  alt за 10 минут принято не меньше лимита (5, частный IP 30)
    W-->>B: 429 {"ok":false,"code":"rate"}
    B-->>V: тост «Слишком много заявок подряд…»
  else лимит не превышен
    W->>W: blik_lead_sanitize() — очистка и ошибки полей
    W->>W: бот, если hp не пусто или t меньше 2500
    alt есть ошибки и это не бот
      W-->>B: 422 {"ok":false,"code":"invalid","fields":{...}}
      B-->>V: подсветка полей, «Проверьте отмеченные поля»
    else данные верны или это бот
      W->>T: set_transient(+ отметка времени, 10 мин)
      W->>D: wp_insert_post(blik_lead, status new или spam)
      alt запись не сохранена
        W-->>B: 500 {"ok":false,"code":"error"}
        B-->>V: тост с текстом ошибки формы
      else запись сохранена
        opt не бот
          W->>N: blik_lead_notify(id)
          N->>S: wp_mail(получатели, Reply-To клиента)
          N->>TG: sendMessage (если заданы tg_token и tg_chat)
          N->>CRM: POST JSON (если задан webhook)
          N->>D: notify_log — результат каждого канала
        end
        W-->>B: 200 {"ok":true}
        B-->>V: «спасибо», событие blik:lead (цель lead в Метрике)
      end
    end
  end
```

### 8.2 Сохранение текстов страницы в админке

```mermaid
sequenceDiagram
  autonumber
  actor E as Редактор
  participant A as Экран записи (admin.js)
  participant P as wp-admin/post.php
  participant F as fields-admin.php
  participant SEO as seo.php
  participant R as fields-report.php и тема
  participant D as MariaDB

  E->>A: правит поля, «Акцент», «Жирный», «Перенос», предпросмотр
  E->>A: «Сохранить»
  A->>P: POST action=editpost, _wpnonce, blik_fields[ключ], blik_fields_nonce, blik_seo[...]
  P->>P: check_admin_referer, current_user_can(edit_post)
  P->>D: wp_update_post (название, статус)
  P->>F: save_post
  F->>F: wp_verify_nonce(blik_fields_{ID}), право edit_post, не автосохранение
  loop каждое поле схемы fields/{вид}.php из запроса
    alt пусто или равно умолчанию
      F->>F: убрать ключ из правок
    else изменено
      F->>F: blik_kses, схлопнуть пробелы, blik_typograph, снять изменённую заглушку
    end
  end
  alt остались правки
    F->>D: update_post_meta(_blik_fields)
  else правок нет
    F->>D: delete_post_meta(_blik_fields)
  end
  P->>SEO: save_post — _blik_seo, _blik_noindex (nonce blik_seo_{ID})
  P->>R: save_post — сброс blik_todo_total и кеша view_pages
  P-->>A: 302 на экран записи с сообщением
  A-->>E: «Страница обновлена», в полях — сохранённые значения
```

### 8.3 Первый запуск контейнера `wp`

```mermaid
sequenceDiagram
  autonumber
  participant DC as docker compose
  participant DB as db (MariaDB)
  participant EP as entrypoint.sh
  participant V as том wp_content
  participant CLI as wp-cli от www-data
  participant AP as Apache

  DC->>DB: запуск, healthcheck --connect --innodb_initialized
  DB-->>DC: healthy
  DC->>EP: запуск wp (depends_on service_healthy)
  EP->>EP: check_env — DOMAIN, DB_PASSWORD, нет CHANGE_ME
  EP->>V: sync_content — тема (точная копия), mu-plugins/pkb-blikplus*, languages
  EP->>V: ensure_secrets — blik-secrets.php один раз, 0640 root:www-data
  EP->>V: fix_owner — www-data
  loop до 90 с, раз в 2 с
    EP->>DB: db_ping (mysqli)
  end
  EP->>CLI: wpc core is-installed (без темы и плагинов)
  alt код 1 — не установлен
    EP->>CLI: wpc core install --locale=ru_RU --skip-email
    EP->>CLI: язык ru_RU, часовой пояс Москва, формат даты, без комментариев
    EP->>CLI: удалить демо-содержимое, постоянные ссылки по имени записи
    EP->>EP: вывести логин и пароль (сгенерированный — один раз)
  else код 0 — установлен
    EP->>EP: «WordPress уже установлен»
  else другой код
    EP->>AP: exec apache2-foreground без настройки
  end
  EP->>CLI: wpc core update-db
  EP->>CLI: sync_site_url — home и siteurl из WP_HOME
  EP->>CLI: activate_theme_once — флаг blik_docker_theme_activated
  EP->>CLI: wp eval — тема и плагин загружаются?
  alt да
    EP->>CLI: wp blik setup — страницы, главная, примеры, настройки
    EP->>CLI: wp rewrite flush
  else ошибка PHP
    EP->>EP: предупреждение в журнал, шаги пропущены
  end
  EP->>V: fix_owner
  EP->>AP: exec apache2-foreground
```

Каждый шаг после установки выполняется через `try`: ошибка шага пишется в журнал, но Apache всё равно запускается. Повторные запуски идут по ветке «установлен» и ничего не перезаписывают.

## 9. Состояния заявки

```mermaid
stateDiagram-v2
  [*] --> Listed: POST /wp-json/blik/v1/lead
  state "В списке заявок (post_status publish)" as Listed {
    [*] --> new: проверка пройдена
    [*] --> spam: ловушка hp или t меньше 2500
    new --> work: В работу
    new --> done: Готово
    work --> done: Готово
    work --> new: Новая
    done --> work: В работу
    done --> new: Новая
    new --> spam: Спам
    work --> spam: Спам
    done --> spam: Спам
    spam --> new: Не спам
  }
  state "Корзина (post_status trash)" as Trash
  Listed --> Trash: В корзину
  Trash --> Listed: Восстановить
  Trash --> [*]: Удалить навсегда
  Listed --> [*]: срок хранения истёк или удаление ПДн
```

| Статус (`status`) | Подпись | Как попадает | Видимость |
|---|---|---|---|
| `new` | Новая | заявка прошла проверку; «Новая», «Не спам» | фильтры «Все», «Новые»; счётчик в меню и виджет |
| `work` | В работе | «В работу», карточка, массовое действие | «Все», «В работе» |
| `done` | Готово | «Готово», карточка, массовое действие | «Все», «Готово» |
| `spam` | Спам | ловушка при приёме; «Спам» | только фильтр «Спам»; уведомлений нет |
| корзина | — | «В корзину» (`post_status = trash`, мета `status` сохраняется) | только «Корзина» |

Строка списка предлагает переходы, показанные на схеме; карточка и массовые действия позволяют поставить любой из четырёх статусов из любого. Удаление навсегда — из корзины вручную, автоматически по сроку хранения и через удаление ПДн по почте. Автоудаление и удаление ПДн выбирают записи с `post_status = any`, а он в WordPress не включает корзину; заявки в корзине ядро WordPress удаляет само через 30 дней (`EMPTY_TRASH_DAYS` по умолчанию).

## 10. API

### 10.1 Эндпоинт приёма заявок

| Свойство | Значение |
|---|---|
| Адрес | `POST https://<домен>/wp-json/blik/v1/lead` (также `?rest_route=/blik/v1/lead`) |
| Регистрация | `register_rest_route('blik/v1', '/lead', methods POST, permission_callback __return_true)` в `leads.php` |
| Тело | JSON (`Content-Type: application/json`); если JSON пуст — поля формы (`application/x-www-form-urlencoded`) |
| Авторизация | нет; nonce не передаётся и не проверяется (`blik.js` шлёт `credentials: same-origin` без `X-WP-Nonce`, ядро обрабатывает такой запрос как анонимный) |
| CORS | плагин не настраивает; действует поведение ядра WordPress (`rest_send_cors_headers`: `Access-Control-Allow-Origin` повторяет `Origin` запроса) |
| Идемпотентность | нет: каждый принятый запрос — новая заявка |
| Спецификация | [api/openapi.yaml](api/openapi.yaml) (OpenAPI 3.1) |

### 10.2 Поля запроса

| Поле | Тип | Обяз. | Обработка и ограничения |
|---|---|:-:|---|
| `form` | строка | нет | `sanitize_key`, обрезка до 30; `blik.js`: `modal`, `contacts`, иначе `page` |
| `topic` | строка | нет | `task`, `complex`, `partner`, `other`, `career`; иное → `career`, если есть `vacancy`, иначе `other` |
| `name` | строка | да | `sanitize_text_field`, обрезка до 100; пусто → ошибка «Как к вам обращаться?» |
| `company` | строка | нет | обрезка до 150 |
| `phone` | строка | да | обрезка до 40; из цифр: 10 цифр с первой 9 → `7…`, 11 цифр с первой 8 → `7…`; нужно 11 цифр с первой 7; ошибки «Нужен номер, чтобы перезвонить» (пусто), «Проверьте номер: нужно 11 цифр, например +7 900 123-45-67» |
| `email` | строка | нет | если не пусто: до 150 символов и `is_email`, иначе «Проверьте адрес почты» |
| `message` | строка | нет | `sanitize_textarea_field`, обрезка до 2000 (в вёрстке `maxlength="1000"`) |
| `vacancy` | строка | нет | обрезка до 150 |
| `consent` | bool или строка | да | `true` или `1`, `true`, `on`, `yes`; иначе «Нужно согласие на обработку персональных данных» |
| `page` | строка | нет | только путь из URL, разрешены буквы, цифры, `/ _ - . % ~`; начинается с `/`; обрезка до 200 |
| `hp` | строка | нет | ловушка: должно быть пусто |
| `t` | число или числовая строка | нет* | миллисекунды с открытия формы; меньше 2500 или нет поля — бот |

\* Без `t` заявка считается спамом, поэтому клиент обязан его передавать. Лишние длинные значения обрезаются без ошибки.

### 10.3 Ответы

| Код | Тело | Когда |
|---|---|---|
| 200 | `{"ok":true}` | заявка сохранена со статусом `new`, или это бот (статус `spam`) |
| 400 | `{"code":"rest_invalid_json","message":"…","data":{"status":400}}` | битый JSON — ответ ядра WordPress до обработчика |
| 422 | `{"ok":false,"code":"invalid","fields":{"name":"Как к вам обращаться?","phone":"Нужен номер, чтобы перезвонить"}}` | ошибки полей у запроса, не похожего на бота |
| 429 | `{"ok":false,"code":"rate"}` | превышен лимит по IP |
| 500 | `{"ok":false,"code":"error"}` | `wp_insert_post` вернул ошибку |

Пример запроса:

```json
{ "form": "modal", "topic": "complex", "name": "Иван Петров", "company": "ООО «Пример»",
  "phone": "+7 (900) 123‑45‑67", "email": "ivan@example.com", "message": "Нужна MES для цеха",
  "vacancy": "", "consent": true, "page": "/directions/mes/", "hp": "", "t": 5230 }
```

### 10.4 Антиспам и лимиты

- Порядок проверок: лимит → очистка и проверка полей → ловушка. Лимит проверяется первым, поэтому при превышении `429` приходит даже на неверную форму.
- Ловушка: `hp` — скрытое поле `website`, которое `blik.js` добавляет в каждую форму вне экрана; `t` — время от открытия формы (или окна) до отправки. Бот получает тот же ответ `200`, ошибки полей ему не возвращаются, заявка сохраняется со статусом `spam` (видна менеджеру в фильтре «Спам»), уведомления не отправляются.
- Лимит: transient `blik_rl_<ip_hash>` хранит времена принятых заявок за последние 10 минут. Лимит 5 для публичного IP и 30 для частного или служебного (`FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE`) — так бывает, когда посетитель приходит по IPv6, а сеть Docker только IPv4 и все такие посетители видны как адрес шлюза. В лимит засчитываются принятые и спам‑заявки, `422` — нет.
- IP: Apache `mod_remoteip` берёт адрес из `X-Forwarded-For`, доверяя только внутренним сетям Docker (`10/8`, `172.16/12`, `192.168/16`, `fc00::/7`); Caddy заменяет присланные посетителем заголовки своими.

### 10.5 Webhook в CRM

| Свойство | Значение |
|---|---|
| Когда | после сохранения заявки не со статусом `spam`; по кнопке «Отправить уведомления ещё раз»; тест из настроек (`event = test`) |
| Запрос | `POST <webhook>`, `Content-Type: application/json; charset=utf-8`, тело — `wp_json_encode` без экранирования Unicode и `/` |
| Таймаут | 5 с; перенаправления не выполняются; повторов нет; подписи и авторизации нет |
| Успех | код 200–299; иначе — ошибка в `notify_log` («ответ HTTP <код>» или текст ошибки соединения) |

```json
{ "event": "lead", "id": 154, "date": "2026-12-13T14:05:12+03:00",
  "name": "Иван Петров", "company": "ООО «Пример»", "phone": "+79001234567",
  "phone_formatted": "+7 (900) 123-45-67", "email": "ivan@example.com", "message": "Нужна MES для цеха",
  "topic": "complex", "topic_label": "Комплексный проект", "form": "modal",
  "page": "/directions/mes/", "page_url": "https://pkb-blik.ru/directions/mes/", "vacancy": "",
  "admin_url": "https://pkb-blik.ru/wp-admin/post.php?post=154&action=edit", "site": "https://pkb-blik.ru/" }
```

### 10.6 Сообщение в Telegram

`POST https://api.telegram.org/bot<tg_token>/sendMessage` (поля формы: `chat_id`, `text` до 4000 символов, `parse_mode=HTML`, `disable_web_page_preview=true`), таймаут 8 с. Токен проверяется по шаблону `^\d+:[A-Za-z0-9_-]+$`. Успех — HTTP 200 и `ok: true` в ответе, иначе в журнал пишется «Telegram не принял сообщение (HTTP <код>): <description>». Канал пропускается (без записи в журнал), если не задан токен или чат. Текст (значения экранируются `htmlspecialchars`):

```text
✦ <b>Новая заявка</b> · <тема, у отклика — с вакансией>
<b><имя или «Без имени»></b>, <компания>
[значок телефона U+1F4DE] +7 (900) 123-45-67
[значок конверта U+2709] ivan@example.com
[значок портфеля U+1F4BC] <вакансия — если есть и тема не career>

<сообщение, до 2500 символов>

со страницы /directions/mes/ · <a href="<ссылка на заявку в админке>">открыть в админке</a>
```

Строки с пустыми значениями не выводятся. Тест из настроек отправляет «✦ Проверка связи».

### 10.7 Письмо о заявке

| Свойство | Значение |
|---|---|
| Кому | адреса из `leads_emails`; если ни одного верного — `admin_email` |
| Тема | `Заявка с сайта: <имя или «без имени»> — <тема>` (переводы строк удаляются) |
| Заголовки | `Content-Type: text/html; charset=UTF-8`; `Reply-To: <имя> <почта клиента>`, если почта указана и верна (из имени удаляются переводы строк и символы `, ; : " < > \`) |
| От кого | `MAIL_FROM` или `mail_from`; иначе логин SMTP, если это адрес; иначе `wordpress@<домен>`. Имя — `MAIL_FROM_NAME`, `mail_from_name` или «ПКБ БЛИК+». В режиме SMTP envelope sender = From |
| Тело | HTML‑карточка «Новая заявка с сайта»: строки «Имя», «Компания», «Телефон» (`tel:`), «Почта» (`mailto:`), «Тема», «Вакансия» (кроме темы `career`), «Сообщение», «Страница», «Форма», «Время»; кнопка «Открыть заявку»; подсказка «Чтобы ответить клиенту, просто нажмите «Ответить».» или «Клиент не оставил почту — перезвоните по телефону.» |
| Таймаут | 15 с (`PHPMailer::Timeout`) |

## 11. Интеграции и конфигурация

### 11.1 Внешние интеграции

| Система | Направление | Протокол | Где настраивается | Таймаут | Поведение при ошибке |
|---|---|---|---|---|---|
| SMTP | сайт → сервер | SMTP, SSL 465 / STARTTLS 587 / без шифрования 25 | `.env` `SMTP_*` или «Настройки → Почта» | 15 с | `notify_log`, журнал PHP «[ПКБ БЛИК+] Письмо не отправлено» |
| Telegram Bot API | сайт → `api.telegram.org` | HTTPS POST | «Настройки → Заявки и уведомления» | 8 с | `notify_log` |
| CRM | сайт → URL webhook | HTTP(S) POST JSON | там же | 5 с | `notify_log` |
| Яндекс Метрика | браузер → `mc.yandex.ru` | tag.js | «Настройки → Аналитика и код» | — | не влияет на сайт; на сервере только номер счётчика |
| Let's Encrypt | Caddy ↔ ACME | HTTPS | `DOMAIN`, `ACME_EMAIL` | — | журнал `caddy`; для `localhost` — локальный сертификат |

### 11.2 Переменные окружения

| Переменная | Кто читает | Что меняет |
|---|---|---|
| `DOMAIN` | compose (обязательна), `wp-config.php`, `entrypoint.sh`, Caddy | домен сертификата и сайта; адрес `https://DOMAIN`; псевдоним Caddy в сети Docker; при смене `entrypoint.sh` обновит `home` и `siteurl` |
| `SITE_URL` | `wp-config.php`, `entrypoint.sh` | полный адрес сайта вместо `https://DOMAIN[:HTTPS_PORT]` |
| `HTTP_PORT`, `HTTPS_PORT` | compose, `wp-config.php` | порты Caddy на сервере (80, 443); не 443 — порт попадает в адрес сайта |
| `ACME_EMAIL` | compose → Caddy | почта Let's Encrypt; пусто — `WP_ADMIN_EMAIL` |
| `WP_ADMIN_USER`, `WP_ADMIN_PASSWORD`, `WP_ADMIN_EMAIL` | `entrypoint.sh` (первая установка), compose (`WP_ADMIN_EMAIL` обязательна) | первый администратор; пустой пароль — генерируется и печатается один раз |
| `DB_NAME`, `DB_USER`, `DB_PASSWORD` | compose (MariaDB), `wp-config.php`, `entrypoint.sh` | база и пользователь; менять после первого запуска нельзя |
| `DB_ROOT_PASSWORD` | compose (только `db`, обязательна) | пароль root MariaDB; в `wp` передаётся пустым; нужен `restore.sh` |
| `DB_HOST` | задаёт compose (`db`) | адрес базы для `wp-config.php` и `entrypoint.sh` |
| `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASSWORD`, `SMTP_SECURE` | `mail.php` | SMTP; если `SMTP_HOST` не пуст, все SMTP‑параметры берутся из окружения, поля админки только для просмотра |
| `MAIL_FROM`, `MAIL_FROM_NAME` | `mail.php` | отправитель; важнее настроек админки независимо от источника SMTP |
| `LEADS_EMAIL` | `setup.php` | получатели заявок при первом заполнении `blik_settings`; дальше — в админке |
| `WP_DEBUG` | `wp-config.php` | `1` — `WP_DEBUG`, журнал в `wp-content/debug.log` (на страницах ошибки не показываются) |
| `DB_WAIT_TIMEOUT` | `entrypoint.sh` (нет в `.env.example`) | сколько секунд ждать базу, по умолчанию 90 |
| `MAILPIT_PORT` | compose (нет в `.env.example`) | порт веб‑интерфейса Mailpit, по умолчанию 8025 |
| `BACKUP_KEEP` | `backup.sh` (переменная запуска) | сколько копий хранить, по умолчанию 14 |

Переменные попадают в PHP как переменные процесса и читаются `getenv()` (в `variables_order` нет `E`); обёртка `wp` сохраняет окружение при запуске от `www-data`.

### 11.3 Приоритет настроек почты

1. `SMTP_HOST` в окружении не пуст → хост, порт, логин, пароль, шифрование — из окружения (`source = env`).
2. Иначе, если в «Настройках» задан `smtp_host` → всё из `blik_settings` (`source = settings`).
3. Иначе SMTP не используется: письмо уходит функцией PHP `mail()` контейнера; в консоли, списке заявок и «Общих блоках» администратор видит предупреждение «Почта не настроена».

Порт по умолчанию: `ssl` — 465, `tls` — 587, без шифрования — 25. Без шифрования и без логина автоматический STARTTLS выключается (Mailpit). Адрес и имя отправителя: окружение важнее админки даже при SMTP из админки. В `.env.example` `SMTP_PORT=465` и `SMTP_SECURE=ssl` заполнены заранее, но не действуют, пока пуст `SMTP_HOST`.

## 12. Нефункциональные аспекты

### 12.1 Безопасность

- **Тексты полей:** при сохранении — `blik_kses` (только `em`, `b`, `strong`, `i[class]`, `s`, `wbr`, `br`, `small`, `sup`, `sub`, `span[class|title]`, `a[href|class|target|rel]`; содержимое `script`, `style`, `iframe`, `object`, `embed`, `noscript`, `template`, `textarea`, `svg`, `math` удаляется целиком) и `blik_typograph`; при выводе правка ещё раз проходит `blik_kses`. Поля вакансий — `sanitize_text_field` / `sanitize_textarea_field` и типограф; выводятся через `blik_kses`.
- **Админка:** все формы плагина с nonce (`blik_settings`, `blik_globals`, `blik_fields_{ID}`, `blik_seo_{ID}`, `blik_case_{ID}`, `blik_vacancy_{ID}`, `blik_lead_save_{ID}`, `blik_lead_status_{ID}`, `blik_lead_resend_{ID}`, `blik_leads_csv`) и проверкой права; перенаправления — `wp_safe_redirect`.
- **Вход:** не больше 5 неудачных попыток за 15 минут с IP (20 — с частного адреса), дальше `429` «Слишком много попыток входа»; одинаковый текст ошибки для неверного логина и пароля; пароли приложений выключены.
- **Закрытые адреса:** Apache запрещает `xmlrpc.php`, `wp-config.php`, `blik-secrets.php`, `readme.html`, `license.txt`, `/wp-admin/install.php`, `/wp-admin/setup-config.php`, файлы `*.log`, `*.sql`, `*.sql.gz`, `*.bak`, `*.ini`, `*.sh`, `*.yml`, `*.po`, `*.mo`, `*.env` и др., скрытые файлы (кроме `.well-known`), исполнение PHP и скриптов в `uploads/`. Плагин дополнительно: XML‑RPC → 403, `?author=N` → 301 на главную, архив автора → 404, `/wp/v2/users` для гостей → 401, ленты → 301, REST комментариев удалён.
- **Заголовки Caddy:** `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `X-Frame-Options: SAMEORIGIN`, `Permissions-Policy: camera=(), microphone=(), geolocation=()`, `Strict-Transport-Security: max-age=31536000` (кроме `localhost`); удаляются `Server`, `X-Powered-By`, `Via`. Тело запроса — до 40 МБ.
- **Файлы и обновления:** `DISALLOW_FILE_EDIT`, `map_meta_cap` → `do_not_allow` для правки файлов и обновления ядра; ядро в образе принадлежит `root`; ключи и соли — `blik-secrets.php` (`0640 root:www-data`), префикс таблиц `blik_`.
- **Персональные данные:** IP хранится только как хеш с солью; CSV защищён от формул; срок хранения и инструменты экспорта/удаления (F-28); письма и сообщения экранируются (`esc_html`, `htmlspecialchars`), заголовки писем очищаются от переводов строк.
- **PHP:** `display_errors = Off`, `expose_php = Off`, сессии `secure`, `httponly`, `SameSite=Lax`.

### 12.2 Производительность

- Сжатие `zstd`/`gzip` в Caddy (в Apache `deflate` выключен), HTTP/3 (порт 443/UDP).
- Кеш в браузере: файлы с `?v=`/`?ver=` и шрифты — год, `immutable`; прочие файлы темы — 7 дней; загрузки — 30 дней. Версии `?v=` — хеши содержимого из `setup/assets.php`, поэтому после обновления браузер получает новые файлы.
- OPcache (128 МБ, проверка изменений раз в 60 с), `realpath_cache`; `memory_limit` 256 МБ; Apache prefork до 24 процессов (рассчитано на VPS с 1 ГБ).
- Кеши: схемы полей и правки — на время запроса; `view_pages` и `lead_counts` — объектный кеш WordPress (без внешнего кеша живёт в пределах запроса); `blik_todo_total` — transient на 12 ч, сбрасывается при сохранениях.
- На сайте не подключаются стили блоков, `global-styles`, эмодзи, oEmbed; `?ver=<версия WordPress>` убирается.

### 12.3 Надёжность

- Проверки здоровья `db` и `wp`, `restart: unless-stopped`, `wp` стартует только после здоровой базы.
- `entrypoint.sh` идемпотентен: шаги после установки — через `try`; установка и служебные шаги идут без темы и плагинов (ошибка PHP в них не мешает); `wp blik setup` создаёт только недостающее (флаги `blik_setup_*`, поиск страниц по `_blik_view`, восстановление из корзины).
- Заявка сохраняется до уведомлений; каждый канал в своём `try/catch`; ручной повтор из карточки.
- Копии: проверка дампа и архива, удаление неполной копии, ротация 14 копий; восстановление с подтверждением.

### 12.4 Журналирование

| Источник | Где | Что |
|---|---|---|
| `entrypoint.sh` | `docker compose logs wp`, префикс `[blik]` | шаги запуска, предупреждения, пароль администратора (один раз) |
| PHP (`error_log`) | `/dev/stderr` → журнал `wp` | «[ПКБ БЛИК+] Заявка не сохранена…», «Уведомление о заявке #N (канал) не отправлено…», «Письмо не отправлено…» |
| Apache | журнал `wp` | формат `%a … %Dus` (реальный IP, время ответа); запросы `blik-healthcheck` не пишутся |
| WordPress | `wp-content/debug.log` при `WP_DEBUG=1` | ошибки PHP |
| Заявка | мета `notify_log` | последние 30 результатов уведомлений |
| Docker | `json-file` | ротация 3 × 10 МБ для каждой службы |
| Копии | `backups/backup.log` (из cron) | результат `backup.sh` |

### 12.5 Обработка ошибок

REST отвечает кодами 422, 429, 500 с машинным `code`; браузер показывает тосты и подсветку полей, а при сбое сети — текст ошибки формы из общих блоков. В админке ошибки и результаты действий — сообщения `blik_flash` после перенаправления; отсутствие права — `wp_die(…, 403)`, неизвестная вкладка общих блоков — 400. Ошибка `wp-config.php` без ключей — `503` с `Retry-After: 30` и текстом «Сайт запускается, попробуйте через минуту.».

## 13. Ограничения и известные допущения

1. Уведомления отправляются синхронно в запросе посетителя: при недоступных SMTP, Telegram и CRM ответ может задержаться до ~28 с (15 + 8 + 5). Очереди и автоматических повторов нет — только ручной повтор.
2. Защита формы — ловушка, время и лимит по IP; капчи нет. CORS не ограничен плагином. Лимит хранится в transient в базе; посетители за одним NAT или шлюзом Docker делят лимит (для частных адресов он 30).
3. Webhook без подписи и авторизации, без следования перенаправлениям; токен Telegram и пароль SMTP из админки хранятся в `blik_settings` открытым текстом.
4. Значение `form` не сверяется со списком; `careers` есть в справочнике, но `blik.js` его не отправляет. Сервер принимает `message` до 2000 символов, вёрстка — до 1000.
5. Автоудаление по сроку и удаление ПДн по почте не находят заявки в корзине (`post_status = any` её не включает): до автоматической очистки корзины ядром (30 дней) такие данные остаются в базе.
6. Восстановленная из корзины заявка по правилам ядра WordPress (с версии 5.6) получает `post_status = draft`: в счётчиках (только `publish`) её не видно, пока карточку не сохранят (форма карточки передаёт `post_status = publish`).
7. Без SMTP письма уходят через `mail()` контейнера; почтовый агент в образе не настраивается, поэтому доставка не гарантирована — допущение, что на рабочем сервере SMTP задан.
8. Один сервер, база в том же стеке; копии лежат на том же сервере, вынос — вручную (`scp`). Заголовок `Content-Security-Policy` не задаётся.
9. Ключи полей зависят от хеша исходного текста: при изменении текста в `site/` правка редактора перестаёт показываться (по замыслу — не попадает в чужое место), её нужно перенести вручную.
10. Исправлено: плитка «Вакансии» в консоли без вакансий пишет «Пока нет — на сайте: «Сейчас открытых вакансий нет»», как и сайт.
11. Расхождения кода и `wordpress/ARCHITECTURE.md` на дату документа (документ описывает код):
    - лимит заявок для частных адресов — 30 (в §4.2 только 5 за 10 минут);
    - мета заявки `note` и `notify_log`, мета `_blik_seo_default` и `_blik_noindex`, опции `blik_setup_done`, `blik_setup_samples_done`, `blik_setup_vacancies_done` в документе не перечислены;
    - ответ `500 {"ok":false,"code":"error"}` и правило «нет `t` — бот» не описаны; `form` бывает также `page` (и `careers` в справочнике);
    - §4.6: `wp blik setup` берёт из окружения только `LEADS_EMAIL`, остальные ключи `blik_settings` заполняет встроенными умолчаниями; SMTP из окружения не копируется, а читается при каждой отправке;
    - §3.2: в разрешённом HTML не указаны `i[class]`, `s`, `wbr`, которые `blik_kses` пропускает;
    - §5: у `window.BLIK_WP` есть ещё ключ `base`;
    - §4.2: телефон принимается и из 10 цифр (с первой 9), и с первой 8 — нормализуется в `+7…`;
    - §2: тома `caddy_data`, `caddy_config` и префикс таблиц `blik_` не упомянуты.
