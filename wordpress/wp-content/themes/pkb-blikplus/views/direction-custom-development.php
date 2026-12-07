<?php /* Вид «direction-custom-development» — из site/directions/custom-development.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/direction.css' ) ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/directions/custom-development.css' ) ); ?>">
</head>
<body data-page="directions" class="dir" style="--beam: var(--c2)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">

<!-- ============ Первый экран: каркас браузера и телефона рисуется линиями ============ -->
<section class="phero dhero">
  <div class="phero__grid">
    <div class="phero__text">
      <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's1.a-01dd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-5889' ); ?></span></nav>
      <a class="dhero__grp" href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's2.a-76d8' ); ?></a>
      <h1 class="h1" data-split><?php blik_t( 's2.h1-5889' ); ?></h1>
      <p class="lead" data-in><?php blik_t( 's2.p-2049' ); ?></p>
      <div class="btns" data-in><button class="btn" type="button" data-modal-open="contact" data-topic="task" data-message="Заказная разработка ПО: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.button-0407' ); ?></button><a class="btn btn--glass" href="#services"><?php blik_t( 's2.a-81a5' ); ?></a></div>
    </div>
    <div class="phero__art" data-reveal>
      <svg class="cdw" viewBox="0 0 540 540" aria-hidden="true">
        <defs>
          <linearGradient id="cd-area" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#b4f06a" stop-opacity=".3"/><stop offset="1" stop-color="#b4f06a" stop-opacity="0"/></linearGradient>
        </defs>
        <!-- браузер: личный кабинет -->
        <g class="cd-web">
          <rect class="cd-frame draw" pathLength="1" x="10" y="60" width="400" height="300" rx="16"/>
          <path class="cd-line" d="M10 96H410"/>
          <g class="cd-dots"><circle cx="30" cy="78" r="4"/><circle cx="46" cy="78" r="4"/><circle cx="62" cy="78" r="4"/></g>
          <rect class="cd-url" x="86" y="68" width="190" height="20" rx="10"/>
          <text class="svg-t" x="100" y="82">кабинет · заказы</text>
          <g class="cd-in" style="--i:0"><rect class="cd-wire" x="26" y="112" width="70" height="232" rx="8"/><path class="cd-ink" d="M40 136h42M40 184h38M40 208h28M40 232h34"/><path class="cd-acc" d="M40 160h32"/></g>
          <g class="cd-in" style="--i:1"><rect class="cd-wire" x="108" y="112" width="286" height="28" rx="8"/><path class="cd-ink" d="M120 126h76"/><path class="cd-caret" d="M204 119v14"/><rect class="cd-btn" x="318" y="118" width="64" height="16" rx="8"/></g>
          <g class="cd-in" style="--i:2"><rect class="cd-wire" x="108" y="152" width="88" height="54" rx="8"/><path class="cd-ink" d="M120 168h40"/><path class="cd-acc" d="M120 188h52"/></g>
          <g class="cd-in" style="--i:3"><rect class="cd-wire" x="207" y="152" width="88" height="54" rx="8"/><path class="cd-ink" d="M219 168h34"/><path class="cd-acc" d="M219 188h40"/></g>
          <g class="cd-in" style="--i:4"><rect class="cd-wire" x="306" y="152" width="88" height="54" rx="8"/><path class="cd-ink" d="M318 168h44"/><path class="cd-acc" d="M318 188h30"/></g>
          <g class="cd-in" style="--i:5"><rect class="cd-wire" x="108" y="218" width="188" height="126" rx="8"/><path class="cd-grid" d="M120 250h164M120 280h164M120 310h164"/><path class="cd-area" d="M120 330L148 300L176 310L204 270L232 284L260 246L284 256V334H120Z"/><path class="cd-chart" pathLength="1" d="M120 330L148 300L176 310L204 270L232 284L260 246L284 256"/></g>
          <g class="cd-in" style="--i:6"><rect class="cd-wire" x="306" y="218" width="88" height="126" rx="8"/><path class="cd-ink" d="M318 240h56M318 262h44M318 284h52M318 306h36M318 328h48"/></g>
        </g>
        <!-- API и база между экранами -->
        <g class="cd-api">
          <path class="cd-link" d="M180 360V420M240 433H350M240 447H350M100 440H120"/>
          <path class="pulse cd-p" pathLength="100" d="M180 420V360" style="--d:-.6s"/>
          <path class="pulse cd-p" pathLength="100" d="M240 433H350" style="--d:-2.4s"/>
          <path class="pulse pulse--w cd-p" pathLength="100" d="M240 447H350" style="--d:-1.2s"/>
          <rect class="cd-chip" x="120" y="420" width="120" height="40" rx="20"/>
          <text class="svg-t svg-t--b" x="180" y="444" text-anchor="middle">API</text>
          <rect class="cd-chip cd-chip--db" x="20" y="420" width="80" height="40" rx="12"/>
          <text class="svg-t" x="60" y="444" text-anchor="middle">БАЗА</text>
          <text class="svg-t cd-cap" x="20" y="504">&lt;/&gt; ВЕБ · МОБИЛЬНОЕ · API</text>
        </g>
        <!-- телефон: то же приложение -->
        <g class="cd-mob">
          <rect class="cd-frame cd-phone draw" pathLength="1" x="350" y="180" width="170" height="330" rx="28" style="--i:2"/>
          <rect class="cd-notch" x="410" y="192" width="50" height="8" rx="4"/>
          <g class="cd-in" style="--i:7"><path class="cd-ink cd-ink--b" d="M368 224h60"/><circle class="cd-ava" cx="496" cy="222" r="8"/></g>
          <g class="cd-in" style="--i:8"><rect class="cd-wire" x="364" y="240" width="142" height="70" rx="12"/><path class="cd-ink" d="M376 258h40"/><path class="cd-acc" d="M376 282h50"/><path class="cd-spark" d="M440 296l12-8 10 4 12-12 12 6"/></g>
          <g class="cd-in" style="--i:9"><rect class="cd-wire" x="364" y="320" width="142" height="30" rx="8"/><circle class="cd-dotc" cx="380" cy="335" r="5"/><path class="cd-ink cd-ink--s" d="M394 331h56M394 340h34"/></g>
          <g class="cd-in" style="--i:10"><rect class="cd-wire" x="364" y="358" width="142" height="30" rx="8"/><circle class="cd-dotc" cx="380" cy="373" r="5"/><path class="cd-ink cd-ink--s" d="M394 369h48M394 378h40"/></g>
          <g class="cd-in" style="--i:11"><rect class="cd-wire" x="364" y="396" width="142" height="30" rx="8"/><circle class="cd-dotc" cx="380" cy="411" r="5"/><path class="cd-ink cd-ink--s" d="M394 407h60M394 416h28"/></g>
          <g class="cd-in" style="--i:12"><rect class="cd-cta" x="364" y="440" width="142" height="32" rx="16"/><circle class="cd-tap" cx="435" cy="456" r="14"/></g>
          <path class="cd-tabs" d="M386 492h0M416 492h0M446 492h0M476 492h0"/>
        </g>
      </svg>
    </div>
  </div>
  <div class="phero__foot" data-in>
    <div><?php blik_t( 's2.div-c158' ); ?></div>
    <div><?php blik_t( 's2.div-54a4' ); ?></div>
    <div><?php blik_t( 's2.div-74ab' ); ?></div>
    <div><?php blik_t( 's2.div-b913' ); ?></div>
  </div>
</section>

<!-- ============ Фирменная сцена: сборка приложения ============ -->
<section class="sec wrap dscene beam-top" id="build" data-toc-title="Сборка приложения">
  <div class="shead">
    <div><p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'build.p-5b4f' ); ?></p><h2 class="h2" data-split><?php blik_t( 'build.h2-6dff' ); ?></h2></div>
    <p class="lead" data-in><?php blik_t( 'build.p-cea4' ); ?></p>
  </div>
  <div class="build" data-build data-type="web" data-k="4">
    <div class="build__bar" data-in>
      <div class="build__seg" role="group" aria-label="Тип приложения">
        <i class="build__ind" aria-hidden="true"></i>
        <button type="button" data-type="web" aria-pressed="true"><?php blik_t( 'build.button-1bc1' ); ?></button>
        <button type="button" data-type="mob" aria-pressed="false"><?php blik_t( 'build.button-d14a' ); ?></button>
        <button type="button" data-type="mod" aria-pressed="false"><?php blik_t( 'build.button-7c55' ); ?></button>
      </div>
      <div class="build__meta"><p class="build__state"><i aria-hidden="true"></i><span data-build-state><?php blik_t( 'build.span-5fa8' ); ?></span></p><p class="build__tag"><?php blik_t( 'build.p-2afb' ); ?></p></div>
    </div>

    <div class="build__main" data-reveal>
      <svg class="build__wires" aria-hidden="true"></svg>
      <ul class="build__mods build__mods--l">
        <li class="mod" data-m="ui" data-s="3"><span class="mod__ico" aria-hidden="true"><svg class="ico" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 9v11"/></svg></span><span class="mod__t"><?php blik_t( 'build.span-8d70' ); ?><small><span data-for="web"><?php blik_t( 'build.span-0793' ); ?></span><span data-for="mob"><?php blik_t( 'build.span-b15e' ); ?></span><span data-for="mod"><?php blik_t( 'build.span-54cd' ); ?></span></small></span><span class="mod__s"><span class="mod__plan"><?php blik_t( 'build.span-a3d7' ); ?></span><span class="mod__ok"><?php blik_t( 'build.span-1546' ); ?></span></span></li>
        <li class="mod" data-m="db" data-s="2"><span class="mod__ico" aria-hidden="true"><svg class="ico" viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v12c0 1.7 3.1 3 7 3s7-1.3 7-3V6M5 12c0 1.7 3.1 3 7 3s7-1.3 7-3"/></svg></span><span class="mod__t"><?php blik_t( 'build.span-5307' ); ?><small><span data-for="web"><?php blik_t( 'build.span-3a10' ); ?></span><span data-for="mob"><?php blik_t( 'build.span-e895' ); ?></span><span data-for="mod"><?php blik_t( 'build.span-d35b' ); ?></span></small></span><span class="mod__s"><span class="mod__plan"><?php blik_t( 'build.span-cf7c' ); ?></span><span class="mod__ok"><?php blik_t( 'build.span-1546-2' ); ?></span></span></li>
      </ul>

      <div class="build__stage" aria-hidden="true">
        <!-- веб -->
        <div class="dev dev--web" data-dev="web">
          <div class="dev__bar"><i></i><i></i><i></i><span>кабинет · заказы</span></div>
          <div class="dev__screen">
            <div class="blk blk--side" data-t="ui"><b class="t"><img class="t__full" src="<?php echo esc_url( blik_asset( 'img/logo-ondark.svg' ) ); ?>" alt="" width="90" height="24"><img class="t__mark" src="<?php echo esc_url( blik_asset( 'img/logo-mark-ondark.svg' ) ); ?>" alt="" width="20" height="21"></b><i></i><i class="on"></i><i></i><i></i></div>
            <div class="blk blk--head" data-t="ui"><b class="t">Заказы</b><span class="blk__btn">Новый заказ</span></div>
            <div class="blk blk--kpi" data-t="api"><small>В&nbsp;работе</small><strong>24</strong><i></i></div>
            <div class="blk blk--kpi" data-t="api"><small>Готово</small><strong>118</strong><i></i></div>
            <div class="blk blk--kpi" data-t="api"><small>Ждут оплаты</small><strong>7</strong><i></i></div>
            <div class="blk blk--chart" data-t="db"><small>Заказы по&nbsp;дням</small><svg viewBox="0 0 200 80" preserveAspectRatio="none"><path class="ch-a" d="M0 70L25 52L50 58L75 34L100 42L125 20L150 28L175 14L200 18V80H0Z"/><path class="ch-l" pathLength="1" d="M0 70L25 52L50 58L75 34L100 42L125 20L150 28L175 14L200 18"/></svg></div>
            <div class="blk blk--table" data-t="db"><span><i></i><b></b></span><span><i></i><b></b></span><span><i></i><b></b></span><span><i></i><b></b></span></div>
          </div>
          <p class="dev__toast" data-t="int"><i></i>Заказ получен из&nbsp;1С</p>
        </div>
        <!-- мобильное -->
        <div class="dev dev--mob" data-dev="mob">
          <div class="dev__notch"></div>
          <div class="dev__screen">
            <div class="blk blk--mhead" data-t="ui"><b class="t">Мои заказы</b><i class="ava"></i></div>
            <div class="blk blk--card" data-t="api"><small>В&nbsp;работе</small><strong>3</strong><svg viewBox="0 0 100 30" preserveAspectRatio="none"><path class="ch-l" pathLength="1" d="M0 26L20 18L40 22L60 8L80 12L100 2"/></svg></div>
            <div class="blk blk--row" data-t="db"><i class="d"></i><span><i></i><i></i></span></div>
            <div class="blk blk--row" data-t="db"><i class="d"></i><span><i></i><i></i></span></div>
            <div class="blk blk--row" data-t="db"><i class="d"></i><span><i></i><i></i></span></div>
            <div class="blk blk--cta" data-t="ui">Новый заказ</div>
            <div class="blk blk--tabs" data-t="ui"><i class="on"></i><i></i><i></i><i></i></div>
          </div>
          <p class="dev__toast" data-t="int"><i></i>Статус обновлён</p>
        </div>
        <!-- модуль к платформе -->
        <div class="dev dev--mod" data-dev="mod">
          <div class="dev__bar dev__bar--mod"><span>Учётная система</span><em>Продажи</em><em>Склад</em><em class="on">Доставка</em></div>
          <div class="dev__screen">
            <div class="blk blk--form" data-t="api"><small>Типовая форма</small><span><i></i><b></b></span><span><i></i><b></b></span><span><i></i><b></b></span><span><i></i><b></b></span></div>
            <div class="blk blk--plug" data-t="ui"><small>Наш модуль</small><b class="t">График доставки</b><div class="gantt" data-t="db"><span style="--a:4%;--b:38%"><i></i></span><span style="--a:28%;--b:72%"><i></i></span><span style="--a:14%;--b:52%"><i></i></span><span style="--a:48%;--b:94%"><i></i></span></div></div>
          </div>
          <p class="dev__toast" data-t="int"><i></i>Маршрут передан водителю</p>
        </div>
      </div>

      <ul class="build__mods build__mods--r">
        <li class="mod" data-m="api" data-s="1"><span class="mod__ico" aria-hidden="true"><svg class="ico" viewBox="0 0 24 24"><path d="M8 7l-5 5 5 5M16 7l5 5-5 5M14 4l-4 16"/></svg></span><span class="mod__t"><?php blik_t( 'build.span-d93d' ); ?><small><span data-for="web"><?php blik_t( 'build.span-13d5' ); ?></span><span data-for="mob"><?php blik_t( 'build.span-2436' ); ?></span><span data-for="mod"><?php blik_t( 'build.span-14d4' ); ?></span></small></span><span class="mod__s"><span class="mod__plan"><?php blik_t( 'build.span-baa8' ); ?></span><span class="mod__ok"><?php blik_t( 'build.span-1546-3' ); ?></span></span></li>
        <li class="mod" data-m="int" data-s="4"><span class="mod__ico" aria-hidden="true"><svg class="ico" viewBox="0 0 24 24"><circle cx="6" cy="12" r="3"/><circle cx="18" cy="6" r="3"/><circle cx="18" cy="18" r="3"/><path d="M8.7 10.7l6.6-3.4M8.7 13.3l6.6 3.4"/></svg></span><span class="mod__t"><?php blik_t( 'build.span-55ca' ); ?><small><span data-for="web"><?php blik_t( 'build.span-4697' ); ?></span><span data-for="mob"><?php blik_t( 'build.span-090a' ); ?></span><span data-for="mod"><?php blik_t( 'build.span-7ea6' ); ?></span></small></span><span class="mod__s"><span class="mod__plan"><?php blik_t( 'build.span-d30c' ); ?></span><span class="mod__ok"><?php blik_t( 'build.span-1546-4' ); ?></span></span></li>
      </ul>
    </div>

    <ol class="build__sprints" style="--k:1">
      <li><button type="button" data-sprint="1" aria-pressed="false"><small><?php blik_t( 'build.small-baa8' ); ?></small><b><?php blik_t( 'build.b-30c9' ); ?></b><span><?php blik_t( 'build.span-81e2' ); ?></span></button></li>
      <li><button type="button" data-sprint="2" aria-pressed="false"><small><?php blik_t( 'build.small-cf7c' ); ?></small><b><?php blik_t( 'build.b-d8e5' ); ?></b><span><?php blik_t( 'build.span-8762' ); ?></span></button></li>
      <li><button type="button" data-sprint="3" aria-pressed="false"><small><?php blik_t( 'build.small-a3d7' ); ?></small><b><?php blik_t( 'build.b-8d70' ); ?></b><span><?php blik_t( 'build.span-2b34' ); ?></span></button></li>
      <li><button type="button" data-sprint="4" aria-pressed="true"><small><?php blik_t( 'build.small-d30c' ); ?></small><b><?php blik_t( 'build.b-8708' ); ?></b><span><?php blik_t( 'build.span-5fd9' ); ?></span></button></li>
    </ol>
    <p class="sr-only" aria-live="polite" data-build-live></p>
  </div>
  <div class="dscene__legend" data-in><span><?php blik_t( 'build.span-ca41' ); ?></span><span><?php blik_t( 'build.span-d5e3' ); ?></span></div>
</section>

<!-- ============ Содержание ============ -->
<div class="wrap dinner">
  <div class="inner">
    <div>

      <section class="dblock dsvc" id="services" data-toc-title="Что делаем">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'services.p-81a5' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'services.h2-cdac' ); ?></h2>
          <p data-in><?php blik_t( 'services.p-94b0' ); ?></p>
        </div>
        <div class="dsvc__bar" data-in>
          <div class="chips" role="group" aria-label="Тип работ">
            <button class="chip" type="button" data-f="" aria-pressed="true"><?php blik_t( 'services.button-fd08' ); ?></button>
            <button class="chip" type="button" data-f="web" aria-pressed="false"><?php blik_t( 'services.button-1bc1' ); ?></button>
            <button class="chip" type="button" data-f="mob" aria-pressed="false"><?php blik_t( 'services.button-e79d' ); ?></button>
            <button class="chip" type="button" data-f="int" aria-pressed="false"><?php blik_t( 'services.button-d5e1' ); ?></button>
            <button class="chip" type="button" data-f="sup" aria-pressed="false"><?php blik_t( 'services.button-9df6' ); ?></button>
          </div>
          <p class="sr-only" aria-live="polite" data-live></p>
        </div>
        <div class="dsvc__grid" data-stagger>
          <article class="glass dsvc__i" data-spot data-in data-cat="web"><div class="dsvc__top"><span class="num-label">01</span><span class="dsvc__tag"><?php blik_t( 's3.span-1bc1' ); ?></span></div><h3><?php blik_t( 's3.h3-c34b' ); ?></h3><p><?php blik_t( 's3.p-1b8a' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="web"><div class="dsvc__top"><span class="num-label">02</span><span class="dsvc__tag"><?php blik_t( 's4.span-1bc1' ); ?></span></div><h3><?php blik_t( 's4.h3-3e80' ); ?></h3><p><?php blik_t( 's4.p-f061' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="web"><div class="dsvc__top"><span class="num-label">03</span><span class="dsvc__tag"><?php blik_t( 's5.span-1bc1' ); ?></span></div><h3><?php blik_t( 's5.h3-9003' ); ?></h3><p><?php blik_t( 's5.p-5bac' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="mob"><div class="dsvc__top"><span class="num-label">04</span><span class="dsvc__tag"><?php blik_t( 's6.span-e79d' ); ?></span></div><h3><?php blik_t( 's6.h3-c7c7' ); ?></h3><p><?php blik_t( 's6.p-825b' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="mob"><div class="dsvc__top"><span class="num-label">05</span><span class="dsvc__tag"><?php blik_t( 's7.span-e79d' ); ?></span></div><h3><?php blik_t( 's7.h3-3184' ); ?></h3><p><?php blik_t( 's7.p-ef5f' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="int"><div class="dsvc__top"><span class="num-label">06</span><span class="dsvc__tag"><?php blik_t( 's8.span-0901' ); ?></span></div><h3><?php blik_t( 's8.h3-f48d' ); ?></h3><p><?php blik_t( 's8.p-75db' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="int"><div class="dsvc__top"><span class="num-label">07</span><span class="dsvc__tag"><?php blik_t( 's9.span-55ca' ); ?></span></div><h3><?php blik_t( 's9.h3-15fd' ); ?></h3><p><?php blik_t( 's9.p-2ec8' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="sup"><div class="dsvc__top"><span class="num-label">08</span><span class="dsvc__tag"><?php blik_t( 's10.span-6ae5' ); ?></span></div><h3><?php blik_t( 's10.h3-9df6' ); ?></h3><p><?php blik_t( 's10.p-8bba' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="sup"><div class="dsvc__top"><span class="num-label">09</span><span class="dsvc__tag"><?php blik_t( 's11.span-9c14' ); ?></span></div><h3><?php blik_t( 's11.h3-326c' ); ?></h3><p><?php blik_t( 's11.p-c110' ); ?></p></article>
        </div>
      </section>

      <section class="dblock" id="process" data-toc-title="Как идёт проект">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'process.p-5133' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'process.h2-c558' ); ?></h2>
          <p data-in><?php blik_t( 'process.p-eee2' ); ?></p>
        </div>
        <ol class="dsteps" data-reveal>
          <li style="--i:0"><small>01</small><h3><?php blik_t( 'process.h3-d499' ); ?></h3><p><?php blik_t( 'process.p-9cbe' ); ?></p><span class="res"><?php blik_t( 'process.span-ea5b' ); ?></span></li>
          <li style="--i:1"><small>02</small><h3><?php blik_t( 'process.h3-48b4' ); ?></h3><p><?php blik_t( 'process.p-cfac' ); ?></p><span class="res"><?php blik_t( 'process.span-1640' ); ?></span></li>
          <li style="--i:2"><small>03</small><h3><?php blik_t( 'process.h3-5eca' ); ?></h3><p><?php blik_t( 'process.p-2cc0' ); ?></p><span class="res"><?php blik_t( 'process.span-5aec' ); ?></span></li>
          <li style="--i:3"><small>04</small><h3><?php blik_t( 'process.h3-c001' ); ?></h3><p><?php blik_t( 'process.p-a632' ); ?></p><span class="res"><?php blik_t( 'process.span-18fd' ); ?></span></li>
          <li style="--i:4"><small>05</small><h3><?php blik_t( 'process.h3-56cb' ); ?></h3><p><?php blik_t( 'process.p-0896' ); ?></p><span class="res"><?php blik_t( 'process.span-5463' ); ?></span></li>
        </ol>
      </section>

      <section class="dblock" id="why" data-toc-title="Почему ПКБ&nbsp;БЛИК+">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'why.p-da23' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'why.h2-44a4' ); ?></h2>
        </div>
        <div class="dwhy">
          <div class="dwhy__nums" data-stagger>
            <div data-in><b><span class="ph" title="Заглушка: число проектов заказной разработки у инженеров команды"><?php blik_t( 'why.span-2002' ); ?></span></b><p><?php blik_t( 'why.p-1ecd' ); ?></p></div>
            <div data-in><b><span class="ph" title="Заглушка: средний опыт разработчиков, лет"><?php blik_t( 'why.span-2002-2' ); ?></span></b><p><?php blik_t( 'why.p-82bd' ); ?></p></div>
          </div>
          <ul class="dwhy__list" data-stagger>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-9717' ); ?></h3><p><?php blik_t( 'why.p-587b' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-ecc6' ); ?></h3><p><?php blik_t( 'why.p-2a9f' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-4b6b' ); ?></h3><p><?php blik_t( 'why.p-972b' ); ?></p></div></li>
          </ul>
        </div>
      </section>

      <section class="dblock" id="related" data-toc-title="Смежные направления">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'related.p-e924' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'related.h2-dc40' ); ?></h2>
        </div>
        <div class="drel" data-stagger>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-business-apps' ) ); ?>" data-spot data-in style="--beam: var(--c2)"><span class="drel__g"><?php blik_t( 'related.span-2644' ); ?></span><h3><?php blik_t( 'related.h3-9256' ); ?></h3><p><?php blik_t( 'related.p-e739' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-consulting' ) ); ?>" data-spot data-in style="--beam: var(--c2)"><span class="drel__g"><?php blik_t( 'related.span-2644-2' ); ?></span><h3><?php blik_t( 'related.h3-f555' ); ?></h3><p><?php blik_t( 'related.p-77b5' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-ai' ) ); ?>" data-spot data-in style="--beam: var(--c3)"><span class="drel__g"><?php blik_t( 'related.span-44e3' ); ?></span><h3><?php blik_t( 'related.h3-1aa5' ); ?></h3><p><?php blik_t( 'related.p-ef7a' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-security' ) ); ?>" data-spot data-in style="--beam: var(--c4)"><span class="drel__g"><?php blik_t( 'related.span-4790' ); ?></span><h3><?php blik_t( 'related.h3-34b5' ); ?></h3><p><?php blik_t( 'related.p-6df1' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
        </div>
      </section>

      <section class="dblock" id="faq" data-toc-title="Частые вопросы">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'faq.p-6cf6' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'faq.h2-45c3' ); ?></h2>
        </div>
        <div class="acc" data-acc="single">
          <div class="acc__item is-open"><button class="acc__q" type="button"><?php blik_t( 'faq.button-4c46' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-af60' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-6e9e' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-2f42' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-86a2' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-59e0' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-3b64' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-03bb' ); ?></p></div></div></div>
        </div>
      </section>

    </div>
    <aside class="toc" data-toc aria-label="Содержание страницы">
      <h4><?php blik_t( 's12.h4-5f2f' ); ?></h4>
      <div data-toc-links></div>
      <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-message="Заказная разработка ПО: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's12.button-7e37' ); ?></button>
    </aside>
  </div>
</div>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/direction.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/directions/custom-development.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
