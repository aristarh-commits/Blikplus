<?php /* Вид «direction-consulting» — из site/directions/consulting.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/direction.css' ) ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/directions/consulting.css' ) ); ?>">
</head>
<body data-page="directions" class="dir" style="--beam: var(--c2)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">

<!-- ============ Первый экран: созвездие систем под обзором ============ -->
<section class="phero dhero">
  <div class="phero__grid">
    <div class="phero__text">
      <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's1.a-01dd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-f555' ); ?></span></nav>
      <a class="dhero__grp" href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's2.a-76d8' ); ?></a>
      <h1 class="h1" data-split><?php blik_t( 's2.h1-f555' ); ?></h1>
      <p class="lead" data-in><?php blik_t( 's2.p-3f5d' ); ?></p>
      <div class="btns" data-in><button class="btn" type="button" data-modal-open="contact" data-topic="task" data-message="ИТ‑консалтинг и стратегия: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.button-0407' ); ?></button><a class="btn btn--glass" href="#services"><?php blik_t( 's2.a-81a5' ); ?></a></div>
    </div>
    <div class="phero__art" data-reveal data-cons-art>
      <svg class="cons" viewBox="0 0 540 540" aria-hidden="true">
        <defs>
          <linearGradient id="cs-sweep" gradientUnits="userSpaceOnUse" x1="270" y1="0" x2="120" y2="0"><stop offset="0" stop-color="rgb(97 178 57)" stop-opacity=".34"/><stop offset="1" stop-color="rgb(97 178 57)" stop-opacity="0"/></linearGradient>
          <radialGradient id="cs-core"><stop offset="0" stop-color="rgb(180 240 106)" stop-opacity=".35"/><stop offset="1" stop-color="rgb(180 240 106)" stop-opacity="0"/></radialGradient>
        </defs>
        <!-- сетка обзора -->
        <g class="cs-grid">
          <circle class="draw" pathLength="1" cx="270" cy="270" r="70"/>
          <circle class="draw" pathLength="1" cx="270" cy="270" r="140" style="--i:1"/>
          <circle class="draw" pathLength="1" cx="270" cy="270" r="210" style="--i:2"/>
          <circle class="cs-outer" cx="270" cy="270" r="250"/>
          <path class="cs-cross" d="M270 14V526M14 270H526"/>
          <path class="cs-ticks" d="M270 20v10M520 270h-10M270 520v-10M20 270h10M446.8 93.2l-7 7M446.8 446.8l-7-7M93.2 446.8l7-7M93.2 93.2l7 7"/>
        </g>
        <!-- луч обзора -->
        <g class="cs-sweep">
          <path class="cs-wedge" d="M270 270L109.3 78.5A250 250 0 0 1 270 20Z"/>
          <path class="cs-beam" d="M270 270V20"/>
        </g>
        <g class="cs-sky">
          <!-- связи между системами: зелёные — обмен, тёплые пунктирные — ручной перенос -->
          <path class="cs-l" d="M317.9 138.4L472.8 215.6"/>
          <path class="cs-l" d="M472.8 215.6L384.7 350.3"/>
          <path class="cs-l" d="M384.7 350.3L341.8 467.3"/>
          <path class="cs-l" d="M317.9 138.4L339.7 276.1"/>
          <path class="cs-l" d="M339.7 276.1L384.7 350.3"/>
          <path class="cs-l" d="M229.8 327.3L72.7 341.8"/>
          <path class="cs-l cs-l--m" d="M148.8 200L317.9 138.4"/>
          <path class="cs-l cs-l--m" d="M148.8 200L181.3 79.7"/>
          <path class="cs-l cs-l--m" d="M148.8 200L229.8 327.3"/>
          <path class="cs-l cs-l--m" d="M384.7 350.3L229.8 327.3"/>
          <path class="pulse cs-p" pathLength="100" d="M317.9 138.4L472.8 215.6L384.7 350.3L341.8 467.3" style="--d:.4s"/>
          <path class="pulse pulse--w cs-p" pathLength="100" d="M317.9 138.4L339.7 276.1L384.7 350.3" style="--d:2.2s"/>
          <!-- системы; --d — когда луч проходит над узлом -->
          <g class="cn" style="--d:.44s"><circle class="cn__r" cx="317.9" cy="138.4" r="11"/><circle class="cn__c" cx="317.9" cy="138.4" r="4.5"/><text class="svg-t cn__t" x="333" y="128">ERP</text></g>
          <g class="cn" style="--d:1.67s"><circle class="cn__r" cx="472.8" cy="215.6" r="11"/><circle class="cn__c" cx="472.8" cy="215.6" r="4.5"/><text class="svg-t cn__t" x="472.8" y="196" text-anchor="middle">CRM</text></g>
          <g class="cn" style="--d:2.11s"><circle class="cn__r" cx="339.7" cy="276.1" r="9"/><circle class="cn__c" cx="339.7" cy="276.1" r="3.5"/><text class="svg-t cn__t" x="354" y="280">ЭДО</text></g>
          <g class="cn" style="--d:2.78s"><circle class="cn__r" cx="384.7" cy="350.3" r="11"/><circle class="cn__c" cx="384.7" cy="350.3" r="4.5"/><text class="svg-t cn__t" x="400" y="354">СКЛАД</text></g>
          <g class="cn" style="--d:3.56s"><circle class="cn__r" cx="341.8" cy="467.3" r="11"/><circle class="cn__c" cx="341.8" cy="467.3" r="4.5"/><text class="svg-t cn__t" x="357" y="482">MES</text></g>
          <g class="cn" style="--d:4.78s"><circle class="cn__r" cx="229.8" cy="327.3" r="9"/><circle class="cn__c" cx="229.8" cy="327.3" r="3.5"/><text class="svg-t cn__t" x="229.8" y="352" text-anchor="middle">ОТЧЁТЫ</text></g>
          <g class="cn" style="--d:5.56s"><circle class="cn__r" cx="72.7" cy="341.8" r="9"/><circle class="cn__c" cx="72.7" cy="341.8" r="3.5"/><text class="svg-t cn__t" x="72.7" y="366" text-anchor="middle">КАДРЫ</text></g>
          <g class="cn cn--w" style="--d:6.67s"><circle class="cn__r" cx="148.8" cy="200" r="13"/><circle class="cn__c" cx="148.8" cy="200" r="4.5"/><text class="svg-t cn__t" x="132" y="204" text-anchor="end">EXCEL</text><circle class="cn__dup" cx="148.8" cy="200" r="20"/></g>
          <g class="cn" style="--d:7.44s"><circle class="cn__r" cx="181.3" cy="79.7" r="9"/><circle class="cn__c" cx="181.3" cy="79.7" r="3.5"/><text class="svg-t cn__t" x="166" y="84" text-anchor="end">САЙТ</text></g>
        </g>
        <!-- центр: взгляд консультанта -->
        <circle cx="270" cy="270" r="44" fill="url(#cs-core)"/>
        <path class="cs-star" d="M270 252l3.6 12.4 12.4 3.6-12.4 3.6-3.6 12.4-3.6-12.4-12.4-3.6 12.4-3.6z"/>
        <!-- подписи -->
        <text class="svg-t" x="10" y="24">КАРТА СИСТЕМ · ПРИМЕР</text>
        <g class="cs-status"><circle cx="420" cy="20" r="4"/><text class="svg-t" x="530" y="24" text-anchor="end">ОБСЛЕДОВАНИЕ</text></g>
        <g class="cs-key"><path d="M10 524h22"/><path class="m" d="M120 524h22"/><text class="svg-t" x="40" y="528">обмен</text><text class="svg-t" x="150" y="528">ручной перенос</text></g>
      </svg>
    </div>
  </div>
  <div class="phero__foot" data-in>
    <div><?php blik_t( 's2.div-c158' ); ?></div>
    <div><?php blik_t( 's2.div-1e2a' ); ?></div>
    <div><?php blik_t( 's2.div-bdc7' ); ?></div>
    <div><?php blik_t( 's2.div-f7af' ); ?></div>
  </div>
</section>

<!-- ============ Фирменная сцена: карта систем «как сейчас / как будет» ============ -->
<section class="sec wrap dscene beam-top" id="map" data-toc-title="Карта систем">
  <div class="shead">
    <div><p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'map.p-5e18' ); ?></p><h2 class="h2" data-split><?php blik_t( 'map.h2-6956' ); ?></h2></div>
    <p class="lead" data-in><?php blik_t( 'map.p-4109' ); ?></p>
  </div>
  <div class="smap" data-smap>
    <div class="smap__bar" data-in>
      <div class="smap__seg" role="group" aria-label="Состояние карты">
        <i class="smap__ind" aria-hidden="true"></i>
        <button type="button" data-state="before" aria-pressed="true"><?php blik_t( 'map.button-b89a' ); ?></button>
        <button type="button" data-state="after" aria-pressed="false"><?php blik_t( 'map.button-c7d3' ); ?></button>
      </div>
      <dl class="smap__stats" aria-label="На этой карте (пример)">
        <div><dt><?php blik_t( 'map.dt-16ce' ); ?></dt><dd><b data-a="7" data-b="0">7</b></dd></div>
        <div><dt><?php blik_t( 'map.dt-643b' ); ?></dt><dd><b data-a="3" data-b="1">3</b></dd></div>
        <div><dt><?php blik_t( 'map.dt-716f' ); ?></dt><dd><b data-a="2" data-b="1">2</b></dd></div>
      </dl>
    </div>
    <div class="smap__stage" data-reveal>
      <svg class="smap__svg" aria-hidden="true"></svg>
      <span class="smap__tag" aria-hidden="true">Пример: условное предприятие</span>
    </div>
    <ol class="smap__finds" aria-label="Где теряется время">
      <li><button class="smap__f" type="button" data-f="1" aria-pressed="true"><span class="smap__fn">01</span><span class="smap__ft"><?php blik_t( 'map.span-9829' ); ?></span><span class="smap__fx"><span class="is-a"><?php blik_t( 'map.span-ec2f' ); ?></span><span class="is-b"><?php blik_t( 'map.span-3000' ); ?></span></span></button></li>
      <li><button class="smap__f" type="button" data-f="2" aria-pressed="false"><span class="smap__fn">02</span><span class="smap__ft"><?php blik_t( 'map.span-8027' ); ?></span><span class="smap__fx"><span class="is-a"><?php blik_t( 'map.span-acff' ); ?></span><span class="is-b"><?php blik_t( 'map.span-00c4' ); ?></span></span></button></li>
      <li><button class="smap__f" type="button" data-f="3" aria-pressed="false"><span class="smap__fn">03</span><span class="smap__ft"><?php blik_t( 'map.span-26b5' ); ?></span><span class="smap__fx"><span class="is-a"><?php blik_t( 'map.span-707a' ); ?></span><span class="is-b"><?php blik_t( 'map.span-956d' ); ?></span></span></button></li>
      <li><button class="smap__f" type="button" data-f="4" aria-pressed="false"><span class="smap__fn">04</span><span class="smap__ft"><?php blik_t( 'map.span-768f' ); ?></span><span class="smap__fx"><span class="is-a"><?php blik_t( 'map.span-c728' ); ?></span><span class="is-b"><?php blik_t( 'map.span-5fe0' ); ?></span></span></button></li>
    </ol>
    <p class="sr-only" aria-live="polite" data-smap-live></p>
  </div>
  <div class="dscene__legend" data-in><span><?php blik_t( 'map.span-f0fd' ); ?></span><span><?php blik_t( 'map.span-a942' ); ?></span><span><?php blik_t( 'map.span-298c' ); ?></span></div>
</section>

<!-- ============ Содержание ============ -->
<div class="wrap dinner">
  <div class="inner">
    <div>

      <section class="dblock dsvc" id="services" data-toc-title="Что делаем">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'services.p-81a5' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'services.h2-9207' ); ?></h2>
          <p data-in><?php blik_t( 'services.p-49e2' ); ?></p>
        </div>
        <div class="dsvc__bar" data-in>
          <div class="chips" role="group" aria-label="Тип работ">
            <button class="chip" type="button" data-f="" aria-pressed="true"><?php blik_t( 'services.button-fd08' ); ?></button>
            <button class="chip" type="button" data-f="audit" aria-pressed="false"><?php blik_t( 'services.button-d499' ); ?></button>
            <button class="chip" type="button" data-f="arch" aria-pressed="false"><?php blik_t( 'services.button-4419' ); ?></button>
            <button class="chip" type="button" data-f="plan" aria-pressed="false"><?php blik_t( 'services.button-46ed' ); ?></button>
            <button class="chip" type="button" data-f="pick" aria-pressed="false"><?php blik_t( 'services.button-5044' ); ?></button>
          </div>
          <p class="sr-only" aria-live="polite" data-live></p>
        </div>
        <div class="dsvc__grid" data-stagger>
          <article class="glass dsvc__i" data-spot data-in data-cat="audit"><div class="dsvc__top"><span class="num-label">01</span><span class="dsvc__tag"><?php blik_t( 's3.span-d499' ); ?></span></div><h3><?php blik_t( 's3.h3-a3a4' ); ?></h3><p><?php blik_t( 's3.p-4ac3' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="audit"><div class="dsvc__top"><span class="num-label">02</span><span class="dsvc__tag"><?php blik_t( 's4.span-d499' ); ?></span></div><h3><?php blik_t( 's4.h3-afd9' ); ?></h3><p><?php blik_t( 's4.p-979b' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="arch"><div class="dsvc__top"><span class="num-label">03</span><span class="dsvc__tag"><?php blik_t( 's5.span-ec7f' ); ?></span></div><h3><?php blik_t( 's5.h3-5e18' ); ?></h3><p><?php blik_t( 's5.p-eb31' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="arch"><div class="dsvc__top"><span class="num-label">04</span><span class="dsvc__tag"><?php blik_t( 's6.span-ec7f' ); ?></span></div><h3><?php blik_t( 's6.h3-b136' ); ?></h3><p><?php blik_t( 's6.p-0e74' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="plan"><div class="dsvc__top"><span class="num-label">05</span><span class="dsvc__tag"><?php blik_t( 's7.span-3146' ); ?></span></div><h3><?php blik_t( 's7.h3-a0e8' ); ?></h3><p><?php blik_t( 's7.p-49f0' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="plan"><div class="dsvc__top"><span class="num-label">06</span><span class="dsvc__tag"><?php blik_t( 's8.span-3146' ); ?></span></div><h3><?php blik_t( 's8.h3-fbbd' ); ?></h3><p><?php blik_t( 's8.p-c9b3' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="plan"><div class="dsvc__top"><span class="num-label">07</span><span class="dsvc__tag"><?php blik_t( 's9.span-3146' ); ?></span></div><h3><?php blik_t( 's9.h3-35ee' ); ?></h3><p><?php blik_t( 's9.p-7dd0' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="pick"><div class="dsvc__top"><span class="num-label">08</span><span class="dsvc__tag"><?php blik_t( 's10.span-5044' ); ?></span></div><h3><?php blik_t( 's10.h3-d564' ); ?></h3><p><?php blik_t( 's10.p-7dc9' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="pick"><div class="dsvc__top"><span class="num-label">09</span><span class="dsvc__tag"><?php blik_t( 's11.span-5044' ); ?></span></div><h3><?php blik_t( 's11.h3-be3a' ); ?></h3><p><?php blik_t( 's11.p-ecb6' ); ?></p></article>
        </div>
      </section>

      <section class="dblock" id="process" data-toc-title="Как идёт проект">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'process.p-5133' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'process.h2-35d2' ); ?></h2>
          <p data-in><?php blik_t( 'process.p-da32' ); ?></p>
        </div>
        <ol class="dsteps" data-reveal>
          <li style="--i:0"><small>01</small><h3><?php blik_t( 'process.h3-d499' ); ?></h3><p><?php blik_t( 'process.p-118a' ); ?></p><span class="res"><?php blik_t( 'process.span-c670' ); ?></span></li>
          <li style="--i:1"><small>02</small><h3><?php blik_t( 'process.h3-48b4' ); ?></h3><p><?php blik_t( 'process.p-70f3' ); ?></p><span class="res"><?php blik_t( 'process.span-db45' ); ?></span></li>
          <li style="--i:2"><small>03</small><h3><?php blik_t( 'process.h3-4579' ); ?></h3><p><?php blik_t( 'process.p-f494' ); ?></p><span class="res"><?php blik_t( 'process.span-517c' ); ?></span></li>
          <li style="--i:3"><small>04</small><h3><?php blik_t( 'process.h3-c001' ); ?></h3><p><?php blik_t( 'process.p-6dcc' ); ?></p><span class="res"><?php blik_t( 'process.span-1d43' ); ?></span></li>
          <li style="--i:4"><small>05</small><h3><?php blik_t( 'process.h3-56cb' ); ?></h3><p><?php blik_t( 'process.p-3cda' ); ?></p><span class="res"><?php blik_t( 'process.span-72cc' ); ?></span></li>
        </ol>
      </section>

      <section class="dblock" id="why" data-toc-title="Почему ПКБ&nbsp;БЛИК+">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'why.p-da23' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'why.h2-d239' ); ?></h2>
        </div>
        <div class="dwhy">
          <div class="dwhy__nums" data-stagger>
            <div data-in><b><span class="ph" title="Заглушка: число обследований и ИТ‑стратегий у консультантов команды"><?php blik_t( 'why.span-2002' ); ?></span></b><p><?php blik_t( 'why.p-d89a' ); ?></p></div>
            <div data-in><b><span class="ph" title="Заглушка: средний опыт консультантов в ИТ‑проектах, лет"><?php blik_t( 'why.span-2002-2' ); ?></span></b><p><?php blik_t( 'why.p-2a49' ); ?></p></div>
          </div>
          <ul class="dwhy__list" data-stagger>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-305e' ); ?></h3><p><?php blik_t( 'why.p-9cc7' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-315f' ); ?></h3><p><?php blik_t( 'why.p-38e9' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-a047' ); ?></h3><p><?php blik_t( 'why.p-cc0a' ); ?></p></div></li>
          </ul>
        </div>
      </section>

      <section class="dblock" id="related" data-toc-title="Смежные направления">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'related.p-e924' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'related.h2-e6a5' ); ?></h2>
        </div>
        <div class="drel" data-stagger>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-business-apps' ) ); ?>" data-spot data-in style="--beam: var(--c2)"><span class="drel__g"><?php blik_t( 'related.span-2644' ); ?></span><h3><?php blik_t( 'related.h3-9256' ); ?></h3><p><?php blik_t( 'related.p-c930' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-custom-development' ) ); ?>" data-spot data-in style="--beam: var(--c2)"><span class="drel__g"><?php blik_t( 'related.span-2644-2' ); ?></span><h3><?php blik_t( 'related.h3-5889' ); ?></h3><p><?php blik_t( 'related.p-49b8' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-analytics' ) ); ?>" data-spot data-in style="--beam: var(--c3)"><span class="drel__g"><?php blik_t( 'related.span-44e3' ); ?></span><h3><?php blik_t( 'related.h3-6cdd' ); ?></h3><p><?php blik_t( 'related.p-97f7' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-infrastructure' ) ); ?>" data-spot data-in style="--beam: var(--c4)"><span class="drel__g"><?php blik_t( 'related.span-4790' ); ?></span><h3><?php blik_t( 'related.h3-1b9e' ); ?></h3><p><?php blik_t( 'related.p-d15e' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
        </div>
      </section>

      <section class="dblock" id="faq" data-toc-title="Частые вопросы">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'faq.p-6cf6' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'faq.h2-45c3' ); ?></h2>
        </div>
        <div class="acc" data-acc="single">
          <div class="acc__item is-open"><button class="acc__q" type="button"><?php blik_t( 'faq.button-59b4' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-01ea' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-0d8f' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-4455' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-817b' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-8cdf' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-7b44' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-0b30' ); ?></p></div></div></div>
        </div>
      </section>

    </div>
    <aside class="toc" data-toc aria-label="Содержание страницы">
      <h4><?php blik_t( 's12.h4-5f2f' ); ?></h4>
      <div data-toc-links></div>
      <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-message="ИТ‑консалтинг и стратегия: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's12.button-7e37' ); ?></button>
    </aside>
  </div>
</div>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/direction.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/directions/consulting.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
