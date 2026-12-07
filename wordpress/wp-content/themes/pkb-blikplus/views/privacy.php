<?php /* Вид «privacy» — из site/privacy.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/privacy.css' ) ); ?>">
</head>
<body data-page="privacy">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">
  <!-- Первый экран: световая печать -->
  <section class="phero pv-hero" aria-labelledby="pv-t">
    <div class="phero__grid">
      <div class="phero__text">
        <nav class="crumbs" aria-label="Хлебные крошки" data-in="fade"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-7e56' ); ?></span></nav>
        <h1 class="h1" id="pv-t" data-split><?php blik_t( 'pv-t.h1-5b18' ); ?></h1>
        <p class="lead" data-in style="--i:4"><?php blik_t( 'pv-t.p-e9ef' ); ?></p>
        <div class="pv-draft" role="note" data-in style="--i:6">
          <svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg>
          <p><?php blik_t( 'pv-t.p-09fb' ); ?></p>
        </div>
      </div>
      <div class="phero__art pv-hero__art">
        <svg class="pv-seal" viewBox="0 0 400 400" aria-hidden="true" data-reveal>
          <defs>
            <path id="pvRing" d="M200 200m-163 0a163 163 0 1 1 326 0a163 163 0 1 1-326 0"/>
            <clipPath id="pvShieldClip"><path d="M200 108L268 132V202C268 246 240 276 200 292C160 276 132 246 132 202V132Z"/></clipPath>
            <radialGradient id="pvGlow"><stop offset="0" stop-color="#61b239" stop-opacity=".35"/><stop offset="1" stop-color="#61b239" stop-opacity="0"/></radialGradient>
            <linearGradient id="pvGlint" x1="0" x2="1"><stop offset=".3" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".45"/><stop offset=".7" stop-color="#fff" stop-opacity="0"/></linearGradient>
          </defs>
          <circle cx="200" cy="200" r="150" fill="url(#pvGlow)"/>
          <circle class="pv-seal__c" cx="200" cy="200" r="186"/>
          <circle class="pv-seal__ticks" cx="200" cy="200" r="146"/>
          <circle class="pv-seal__c pv-seal__c--in" cx="200" cy="200" r="138"/>
          <g class="pv-seal__spin">
            <text class="pv-seal__txt"><textPath href="#pvRing" textLength="1015" lengthAdjust="spacing">ПКБ&nbsp;БЛИК+ ✦ ПЕРСОНАЛЬНЫЕ ДАННЫЕ ✦ ЧЕРНОВИК ПОЛИТИКИ ✦</textPath></text>
          </g>
          <path class="pulse" pathLength="100" d="M200 14a186 186 0 1 1-.1 0"/>
          <path class="pv-shield draw" pathLength="1" d="M200 108L268 132V202C268 246 240 276 200 292C160 276 132 246 132 202V132Z"/>
          <g class="pv-fieldlines">
            <path style="--k:0" d="M165 158H235"/>
            <path style="--k:1" d="M165 180H220"/>
            <path style="--k:2" d="M165 202H230"/>
            <path style="--k:3" d="M165 224H212"/>
            <path style="--k:4" d="M165 246H226"/>
          </g>
          <g clip-path="url(#pvShieldClip)"><rect class="pv-glint" x="40" y="100" width="120" height="200" fill="url(#pvGlint)"/></g>
          <path class="pv-star" d="M200 92C200.9 102.6 205.4 107.1 216 108 205.4 108.9 200.9 113.4 200 124 199.1 113.4 194.6 108.9 184 108 194.6 107.1 199.1 102.6 200 92Z"/>
        </svg>
        <p class="pv-seal__cap" aria-hidden="true">5 полей формы · один адрес для вопросов</p>
      </div>
    </div>
    <div class="phero__foot" data-in="fade">
      <div><b><?php blik_t( 'pv-t.b-b4ae' ); ?></b><span class="ph" title="Заглушка: дата редакции политики"><?php blik_t( 'pv-t.span-666a' ); ?></span></div>
      <div><b><?php blik_t( 'pv-t.b-839e' ); ?></b><span class="ph" title="Заглушка: полное наименование оператора персональных данных"><?php blik_t( 'pv-t.span-203e' ); ?></span></div>
      <div><b><?php blik_t( 'pv-t.b-c599' ); ?></b><a href="mailto:<?php echo esc_attr( blik_opt( 'email' ) ); ?>"><?php echo esc_html( blik_opt( 'email' ) ); ?></a></div>
    </div>
  </section>

  <!-- Документ + содержание -->
  <section class="sec wrap pv-body" aria-label="Текст политики">
    <div class="inner">
      <div class="pv-doc">
        <nav class="pv-mtoc" aria-label="Разделы политики">
          <p class="pv-mtoc__h"><?php blik_t( 's2.p-946e' ); ?></p>
          <ol>
            <li><a href="#general"><?php blik_t( 's2.a-4350' ); ?></a></li>
            <li><a href="#data"><?php blik_t( 's2.a-165e' ); ?></a></li>
            <li><a href="#purposes"><?php blik_t( 's2.a-5ae2' ); ?></a></li>
            <li><a href="#basis"><?php blik_t( 's2.a-ce6d' ); ?></a></li>
            <li><a href="#storage"><?php blik_t( 's2.a-6d51' ); ?></a></li>
            <li><a href="#transfer"><?php blik_t( 's2.a-6966' ); ?></a></li>
            <li><a href="#rights"><?php blik_t( 's2.a-3225' ); ?></a></li>
            <li><a href="#cookies"><?php blik_t( 's2.a-ec9f' ); ?></a></li>
            <li><a href="#contacts"><?php blik_t( 's2.a-3984' ); ?></a></li>
            <li><a href="#revision"><?php blik_t( 's2.a-5965' ); ?></a></li>
          </ol>
        </nav>

        <section class="pv-sec" id="general" data-toc-title="Общие положения" aria-labelledby="general-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">01</span><h2 id="general-t"><?php blik_t( 's3.h2-6d01' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'general.p-b3dc' ); ?></p>
            <dl class="pv-facts">
              <div><dt><?php blik_t( 'general.dt-839e' ); ?></dt><dd><span class="ph" title="Заглушка: полное наименование юрлица"><?php blik_t( 'general.span-23f9' ); ?></span></dd></div>
              <div><dt><?php blik_t( 'general.dt-6e89' ); ?></dt><dd><span class="ph" title="Заглушка: ИНН оператора"><?php blik_t( 'general.span-1c17' ); ?></span></dd></div>
              <div><dt><?php blik_t( 'general.dt-dffe' ); ?></dt><dd><span class="ph" title="Заглушка: ОГРН оператора"><?php blik_t( 'general.span-1734' ); ?></span></dd></div>
              <div><dt><?php blik_t( 'general.dt-8db4' ); ?></dt><dd><span class="ph" title="Заглушка: юридический адрес оператора"><?php blik_t( 'general.span-63e2' ); ?></span></dd></div>
            </dl>
            <p><?php blik_t( 'general.p-f219' ); ?></p>
          </div>
        </section>

        <section class="pv-sec" id="data" data-toc-title="Какие данные собираем" aria-labelledby="data-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">02</span><h2 id="data-t"><?php blik_t( 's4.h2-c324' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'data.p-ff06' ); ?></p>
            <p><?php blik_t( 'data.p-2c83' ); ?> <a href="<?php echo esc_url( blik_url( 'contacts#form' ) ); ?>"><?php blik_t( 'data.a-8c08' ); ?></a> <?php blik_t( 'data.p-3058' ); ?></p>
            <ul class="pv-fields" aria-label="Поля формы заявки">
              <li><span class="pv-fields__k"><?php blik_t( 'data.span-aee7' ); ?></span><span class="pv-fields__v is-req"><?php blik_t( 'data.span-999b' ); ?></span></li>
              <li><span class="pv-fields__k"><?php blik_t( 'data.span-d8f9' ); ?></span><span class="pv-fields__v"><?php blik_t( 'data.span-6a6d' ); ?></span></li>
              <li><span class="pv-fields__k"><?php blik_t( 'data.span-87ec' ); ?></span><span class="pv-fields__v is-req"><?php blik_t( 'data.span-999b-2' ); ?></span></li>
              <li><span class="pv-fields__k"><?php blik_t( 'data.span-d6e2' ); ?></span><span class="pv-fields__v"><?php blik_t( 'data.span-6a6d-2' ); ?></span></li>
              <li><span class="pv-fields__k"><?php blik_t( 'data.span-1ba3' ); ?></span><span class="pv-fields__v"><?php blik_t( 'data.span-6a6d-3' ); ?></span></li>
              <li><span class="pv-fields__k"><?php blik_t( 'data.span-5547' ); ?></span><span class="pv-fields__v"><?php blik_t( 'data.span-a02d' ); ?></span></li>
              <li><span class="pv-fields__k"><?php blik_t( 'data.span-325f' ); ?></span><span class="pv-fields__v is-req"><?php blik_t( 'data.span-5ff7' ); ?></span></li>
            </ul>
            <p><?php blik_t( 'data.p-b463' ); ?></p>
          </div>
        </section>

        <section class="pv-sec" id="purposes" data-toc-title="Цели обработки" aria-labelledby="purposes-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">03</span><h2 id="purposes-t"><?php blik_t( 's5.h2-0b01' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'purposes.p-c3a6' ); ?></p>
            <p><?php blik_t( 'purposes.p-6660' ); ?></p>
            <p><?php blik_t( 'purposes.p-acf0' ); ?></p>
          </div>
        </section>

        <section class="pv-sec" id="basis" data-toc-title="Правовые основания" aria-labelledby="basis-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">04</span><h2 id="basis-t"><?php blik_t( 's6.h2-c773' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'basis.p-8f44' ); ?></p>
            <p><?php blik_t( 'basis.p-536c' ); ?></p>
          </div>
        </section>

        <section class="pv-sec" id="storage" data-toc-title="Сроки хранения" aria-labelledby="storage-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">05</span><h2 id="storage-t"><?php blik_t( 's7.h2-9102' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'storage.p-214c' ); ?></p>
            <dl class="pv-facts">
              <div><dt><?php blik_t( 'storage.dt-c844' ); ?></dt><dd><span class="ph" title="Заглушка: срок хранения данных заявки"><?php blik_t( 'storage.span-8550' ); ?></span></dd></div>
              <div><dt><?php blik_t( 'storage.dt-a73f' ); ?></dt><dd><span class="ph" title="Заглушка: удаление или обезличивание, порядок"><?php blik_t( 'storage.span-513c' ); ?></span></dd></div>
              <div><dt><?php blik_t( 'storage.dt-e8aa' ); ?></dt><dd><span class="ph" title="Заглушка: почтовый ящик, CRM, сервер — уточнить"><?php blik_t( 'storage.span-535e' ); ?></span></dd></div>
            </dl>
          </div>
        </section>

        <section class="pv-sec" id="transfer" data-toc-title="Передача третьим лицам" aria-labelledby="transfer-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">06</span><h2 id="transfer-t"><?php blik_t( 's8.h2-4aec' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'transfer.p-8195' ); ?></p>
            <dl class="pv-facts">
              <div><dt><?php blik_t( 'transfer.dt-4a0e' ); ?></dt><dd><span class="ph" title="Заглушка: список сервисов и организаций, которым передаются данные"><?php blik_t( 'transfer.span-0753' ); ?></span></dd></div>
              <div><dt><?php blik_t( 'transfer.dt-6599' ); ?></dt><dd><span class="ph" title="Заглушка: есть ли трансграничная передача данных"><?php blik_t( 'transfer.span-535e' ); ?></span></dd></div>
            </dl>
          </div>
        </section>

        <section class="pv-sec" id="rights" data-toc-title="Права пользователя" aria-labelledby="rights-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">07</span><h2 id="rights-t"><?php blik_t( 's9.h2-a6ab' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'rights.p-9b7e' ); ?></p>
            <ul>
              <li><?php blik_t( 'rights.li-3798' ); ?></li>
              <li><?php blik_t( 'rights.li-1f78' ); ?></li>
              <li><?php blik_t( 'rights.li-9dc1' ); ?></li>
              <li><?php blik_t( 'rights.li-dee0' ); ?></li>
            </ul>
            <p><?php blik_t( 'rights.p-3ac4' ); ?><a href="#contacts"><?php blik_t( 'rights.a-fdf6' ); ?></a>.</p>
          </div>
        </section>

        <section class="pv-sec" id="cookies" data-toc-title="Cookies и аналитика" aria-labelledby="cookies-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">08</span><h2 id="cookies-t"><?php blik_t( 's10.h2-63f6' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'cookies.p-8538' ); ?></p>
            <p><?php blik_t( 'cookies.p-885d' ); ?></p>
            <ul class="pv-status" aria-label="Что использует сайт сейчас">
              <li><i aria-hidden="true"></i><span><?php blik_t( 'cookies.span-524c' ); ?></span><b><?php blik_t( 'cookies.b-211a' ); ?></b></li>
              <li><i aria-hidden="true"></i><span><?php blik_t( 'cookies.span-5518' ); ?></span><b><?php blik_t( 'cookies.b-1531' ); ?></b></li>
              <li><i aria-hidden="true"></i><span><?php blik_t( 'cookies.span-b2ff' ); ?></span><b><?php blik_t( 'cookies.b-b491' ); ?></b></li>
            </ul>
            <p><?php blik_t( 'cookies.p-0917' ); ?></p>
          </div>
        </section>

        <section class="pv-sec" id="contacts" data-toc-title="Контакты для обращений" aria-labelledby="contacts-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">09</span><h2 id="contacts-t"><?php blik_t( 's11.h2-020d' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'contacts.p-990d' ); ?></p>
            <a class="pv-mail" href="mailto:<?php echo esc_attr( blik_opt( 'email' ) ); ?>"><svg class="ico" aria-hidden="true"><use href="#i-mail"/></svg><span><?php echo esc_html( blik_opt( 'email' ) ); ?></span></a>
            <dl class="pv-facts">
              <div><dt><?php blik_t( 'contacts.dt-b947' ); ?></dt><dd><span class="ph" title="Заглушка: ФИО и должность ответственного за обработку персональных данных"><?php blik_t( 'contacts.span-472d' ); ?></span></dd></div>
              <div><dt><?php blik_t( 'contacts.dt-62c7' ); ?></dt><dd><span class="ph" title="Заглушка: почтовый адрес для письменных запросов"><?php blik_t( 'contacts.span-63e2' ); ?></span></dd></div>
            </dl>
          </div>
        </section>

        <section class="pv-sec" id="revision" data-toc-title="Дата редакции" aria-labelledby="revision-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">10</span><h2 id="revision-t"><?php blik_t( 's12.h2-1b58' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'revision.p-5375' ); ?></p>
            <dl class="pv-facts">
              <div><dt><?php blik_t( 'revision.dt-9a5d' ); ?></dt><dd><span class="ph" title="Заглушка: дата редакции политики"><?php blik_t( 'revision.span-666a' ); ?></span></dd></div>
              <div><dt><?php blik_t( 'revision.dt-6263' ); ?></dt><dd><span class="ph" title="Заглушка: ссылки на предыдущие редакции, если они будут"><?php blik_t( 'revision.span-ced0' ); ?></span></dd></div>
            </dl>
          </div>
        </section>
      </div>
      <aside class="toc pv-toc" data-toc aria-label="Содержание">
        <p class="pv-toc__h"><?php blik_t( 's13.p-5f2f' ); ?></p>
        <div class="pv-toc__nav"><span class="pv-toc__rail" aria-hidden="true"><i></i></span><div data-toc-links></div></div>
        <p class="pv-toc__pct" aria-hidden="true"><b data-pv-pct>0</b>% прочитано</p>
      </aside>
    </div>
  </section>

  <button class="pv-top" type="button" data-pv-top aria-label="Наверх">
    <svg class="pv-top__ring" viewBox="0 0 56 56" aria-hidden="true"><circle cx="28" cy="28" r="26"/><circle class="pv-top__fg" cx="28" cy="28" r="26" pathLength="1"/></svg>
    <svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg>
  </button>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/privacy.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
