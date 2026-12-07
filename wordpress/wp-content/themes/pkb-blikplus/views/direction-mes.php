<?php /* Вид «direction-mes» — из site/directions/mes.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/direction.css' ) ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/directions/mes.css' ) ); ?>">
</head>
<body data-page="directions" class="dir" style="--beam: var(--c1)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">

<!-- ============ Первый экран: световая диаграмма смены ============ -->
<section class="phero dhero">
  <div class="phero__grid">
    <div class="phero__text">
      <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's1.a-01dd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-68cd' ); ?></span></nav>
      <a class="dhero__grp" href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's2.a-f868' ); ?></a>
      <h1 class="h1" data-split><?php blik_t( 's2.h1-92f8' ); ?></h1>
      <p class="lead" data-in><?php blik_t( 's2.p-83bc' ); ?></p>
      <div class="btns" data-in><button class="btn" type="button" data-modal-open="contact" data-topic="task" data-message="Производственные системы (MES): "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.button-0407' ); ?></button><a class="btn btn--glass" href="#services"><?php blik_t( 's2.a-81a5' ); ?></a></div>
    </div>
    <div class="phero__art" data-reveal data-gantt>
<svg class="gantt" viewBox="0 0 540 540" aria-hidden="true">
<defs><linearGradient id="mgFact" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#b4f06a" stop-opacity=".55"/><stop offset="1" stop-color="#61b239" stop-opacity=".16"/></linearGradient><pattern id="mgHatch" width="6" height="6" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><path d="M1 0V6" stroke="#e8dcc4" stroke-opacity=".55" stroke-width="2"/></pattern><clipPath id="mgClip"><rect class="mg-clip" x="110" y="90" width="165" height="310"/></clipPath></defs>
<rect class="mg-frame draw" pathLength="1" x="6" y="6" width="528" height="528" rx="22"/>
<text class="svg-t" x="32" y="40">ДИАГРАММА СМЕНЫ · ПРИМЕР</text>
<g class="mg-status"><circle cx="420" cy="36" r="4"/><text class="svg-t" x="508" y="40" text-anchor="end">СМЕНА А</text></g>
<path class="mg-div" d="M6 60H534"/>
<path class="mg-grid" d="M110 96V392M143 96V392M176 96V392M209 96V392M242 96V392M275 96V392M308 96V392M341 96V392M374 96V392M407 96V392M440 96V392M473 96V392M506 96V392"/>
<text class="svg-t mg-hr" x="110" y="84" text-anchor="middle">08</text>
<text class="svg-t mg-hr" x="176" y="84" text-anchor="middle">10</text>
<text class="svg-t mg-hr" x="242" y="84" text-anchor="middle">12</text>
<text class="svg-t mg-hr" x="308" y="84" text-anchor="middle">14</text>
<text class="svg-t mg-hr" x="374" y="84" text-anchor="middle">16</text>
<text class="svg-t mg-hr" x="440" y="84" text-anchor="middle">18</text>
<text class="svg-t mg-hr" x="506" y="84" text-anchor="middle">20</text>
<text class="svg-t svg-t--b mg-ln" x="32" y="136">Л‑1</text>
<circle class="mg-dot" data-row="0" cx="88" cy="132" r="3.5"/>
<rect class="mg-plan draw" pathLength="1" style="--i:0" x="110" y="119" width="148.5" height="26" rx="6"/>
<rect class="mg-plan draw" pathLength="1" style="--i:1" x="268.4" y="119" width="138.6" height="26" rx="6"/>
<rect class="mg-plan draw" pathLength="1" style="--i:2" x="413.6" y="119" width="92.4" height="26" rx="6"/>
<text class="svg-t svg-t--b mg-ln" x="32" y="194">Л‑2</text>
<circle class="mg-dot" data-row="1" cx="88" cy="190" r="3.5"/>
<rect class="mg-plan draw" pathLength="1" style="--i:1" x="110" y="177" width="99" height="26" rx="6"/>
<rect class="mg-plan draw" pathLength="1" style="--i:2" x="222.2" y="177" width="151.8" height="26" rx="6"/>
<rect class="mg-plan draw" pathLength="1" style="--i:3" x="387.2" y="177" width="118.8" height="26" rx="6"/>
<text class="svg-t svg-t--b mg-ln" x="32" y="252">Л‑3</text>
<circle class="mg-dot" data-row="2" cx="88" cy="248" r="3.5"/>
<rect class="mg-plan draw" pathLength="1" style="--i:2" x="110" y="235" width="198" height="26" rx="6"/>
<rect class="mg-plan draw" pathLength="1" style="--i:3" x="324.5" y="235" width="181.5" height="26" rx="6"/>
<text class="svg-t svg-t--b mg-ln" x="32" y="310">Л‑4</text>
<circle class="mg-dot" data-row="3" cx="88" cy="306" r="3.5"/>
<rect class="mg-plan draw" pathLength="1" style="--i:3" x="110" y="293" width="82.5" height="26" rx="6"/>
<rect class="mg-plan draw" pathLength="1" style="--i:4" x="205.7" y="293" width="135.3" height="26" rx="6"/>
<rect class="mg-plan draw" pathLength="1" style="--i:5" x="350.9" y="293" width="155.1" height="26" rx="6"/>
<text class="svg-t svg-t--b mg-ln" x="32" y="368">Л‑5</text>
<circle class="mg-dot" data-row="4" cx="88" cy="364" r="3.5"/>
<rect class="mg-plan draw" pathLength="1" style="--i:4" x="110" y="351" width="165" height="26" rx="6"/>
<rect class="mg-plan draw" pathLength="1" style="--i:5" x="291.5" y="351" width="214.5" height="26" rx="6"/>
<g class="mg-facts" clip-path="url(#mgClip)"><rect class="mg-fact" x="111" y="120" width="146.5" height="24" rx="5"/><rect class="mg-fact" x="269.4" y="120" width="40.9" height="24" rx="5"/><rect class="mg-fact" x="335.4" y="120" width="70.6" height="24" rx="5"/><rect class="mg-fact" x="414.6" y="120" width="90.4" height="24" rx="5"/><rect class="mg-down" x="311.3" y="119" width="23.1" height="26" rx="4"/><rect class="mg-fact" x="111" y="178" width="57.4" height="24" rx="5"/><rect class="mg-fact" x="190.2" y="178" width="17.8" height="24" rx="5"/><rect class="mg-fact" x="223.2" y="178" width="149.8" height="24" rx="5"/><rect class="mg-fact" x="388.2" y="178" width="37.6" height="24" rx="5"/><rect class="mg-fact" x="444.3" y="178" width="60.7" height="24" rx="5"/><rect class="mg-down" x="169.4" y="177" width="19.8" height="26" rx="4"/><rect class="mg-down" x="426.8" y="177" width="16.5" height="26" rx="4"/><rect class="mg-fact" x="111" y="236" width="196" height="24" rx="5"/><rect class="mg-fact" x="325.5" y="236" width="179.5" height="24" rx="5"/><rect class="mg-fact" x="111" y="294" width="80.5" height="24" rx="5"/><rect class="mg-fact" x="206.7" y="294" width="34.3" height="24" rx="5"/><rect class="mg-fact" x="282.6" y="294" width="57.4" height="24" rx="5"/><rect class="mg-fact" x="351.9" y="294" width="153.1" height="24" rx="5"/><rect class="mg-down" x="242" y="293" width="39.6" height="26" rx="4"/><rect class="mg-fact" x="111" y="352" width="163" height="24" rx="5"/><rect class="mg-fact" x="292.5" y="352" width="87.1" height="24" rx="5"/><rect class="mg-fact" x="394.8" y="352" width="110.2" height="24" rx="5"/><rect class="mg-down" x="380.6" y="351" width="13.2" height="26" rx="4"/></g>
<text class="mg-lab" x="118" y="135.5">П‑211</text>
<text class="mg-lab" x="276.4" y="135.5">П‑212</text>
<text class="mg-lab" x="421.6" y="135.5">П‑213</text>
<text class="mg-lab" x="118" y="193.5">П‑221</text>
<text class="mg-lab" x="230.2" y="193.5">П‑222</text>
<text class="mg-lab" x="395.2" y="193.5">П‑223</text>
<text class="mg-lab" x="118" y="251.5">П‑231</text>
<text class="mg-lab" x="332.5" y="251.5">П‑232</text>
<text class="mg-lab" x="118" y="309.5">П‑241</text>
<text class="mg-lab" x="213.7" y="309.5">П‑242</text>
<text class="mg-lab" x="358.9" y="309.5">П‑243</text>
<text class="mg-lab" x="118" y="367.5">П‑251</text>
<text class="mg-lab" x="299.5" y="367.5">П‑252</text>
<g class="mg-now" style="transform:translateX(165px)"><path class="mg-now__l" d="M110 92V398"/><path class="mg-now__h" d="M105 92h10l-5 7z"/><text class="svg-t mg-now__t" x="110" y="414" text-anchor="middle" data-mg-clock>13:00</text></g>
<g class="mg-heads"><circle class="mg-head" data-head="0" cx="275" cy="132" r="4"/><circle class="mg-head" data-head="1" cx="275" cy="190" r="4"/><circle class="mg-head" data-head="2" cx="275" cy="248" r="4"/><circle class="mg-head" data-head="3" cx="275" cy="306" r="4"/><circle class="mg-head" data-head="4" cx="275" cy="364" r="4"/></g>
<path class="mg-div" d="M6 432H534"/>
<text class="svg-t" x="32" y="462">ПЛАН К ЭТОМУ ЧАСУ</text><text class="mg-v" x="32" y="500" data-mg="plan">500</text>
<text class="svg-t" x="214" y="462">ФАКТ</text><text class="mg-v mg-v--l" x="214" y="500" data-mg="fact">470</text>
<text class="svg-t" x="372" y="462">ПРОСТОИ</text><text class="mg-v mg-v--w" x="372" y="500" data-mg="down">36<tspan class="mg-u"> мин</tspan></text>
</svg>
    </div>
  </div>
  <div class="phero__foot" data-in>
    <div><?php blik_t( 's2.div-5318' ); ?></div>
    <div><?php blik_t( 's2.div-b43c' ); ?></div>
    <div><?php blik_t( 's2.div-96f3' ); ?></div>
    <div><?php blik_t( 's2.div-6f89' ); ?></div>
  </div>
</section>

<!-- ============ Фирменная сцена: план и факт смены ============ -->
<section class="sec wrap dscene beam-top" id="shift" data-toc-title="План и факт смены">
  <div class="shead">
    <div><p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'shift.p-0fb7' ); ?></p><h2 class="h2" data-split><?php blik_t( 'shift.h2-4b4a' ); ?></h2></div>
    <p class="lead" data-in><?php blik_t( 'shift.p-3a3d' ); ?></p>
  </div>
  <div class="shift" data-shift>
    <div class="shift__board glass" data-in>
      <div class="shift__top">
        <div class="shift__id"><span class="shift__live" data-live-st><i></i><span><?php blik_t( 'shift.span-8113' ); ?></span></span><b><?php blik_t( 'shift.b-7c50' ); ?></b></div>
        <div class="shift__clock"><small><?php blik_t( 'shift.small-4cf1' ); ?></small><b data-clock><?php blik_t( 'shift.b-a843' ); ?></b></div>
        <span class="shift__ex" title="Цифры и названия на табло — пример, а не данные заказчика"><?php blik_t( 'shift.span-836d' ); ?></span>
        <div class="shift__ctl">
          <button class="shift__btn" type="button" data-play aria-pressed="false" aria-label="Пауза"><svg class="ico" aria-hidden="true"><path class="i-pause" d="M9 6v12M15 6v12"/><path class="i-play" d="M8 5.5v13l10.5-6.5z"/></svg></button>
          <button class="shift__btn" type="button" data-restart aria-label="Начать смену заново"><svg class="ico" aria-hidden="true"><path d="M4.5 12a7.5 7.5 0 1 0 2.2-5.3M4.5 4.5v4h4"/></svg></button>
        </div>
      </div>
      <div class="shift__grid">
        <div class="shift__ruler" aria-hidden="true"><span>08</span><span>10</span><span>12</span><span>14</span><span>16</span><span>18</span><span>20</span></div>
        <div class="shift__rows" role="tablist" aria-label="Линии цеха" aria-orientation="vertical">
          <i class="shift__now" aria-hidden="true"><b data-clock-tag>08:00</b></i>
          <button class="shift__row" type="button" role="tab" id="sl-0" aria-controls="shift-detail" aria-selected="false" tabindex="-1" data-l="0">
            <span class="shift__name"><b><?php blik_t( 'shift.b-3ab5' ); ?></b><small data-st><?php blik_t( 'shift.small-e23d' ); ?></small></span>
            <span class="trk" aria-hidden="true"><i class="trk__plan"></i><i class="trk__fact"></i><span class="trk__cuts"></span><span class="trk__marks"></span></span>
            <span class="shift__num"><b data-fact>0</b><small><?php blik_t( 'shift.small-6011' ); ?> <span data-plan>0</span></small><em data-dev>0&nbsp;%</em></span>
          </button>
          <button class="shift__row" type="button" role="tab" id="sl-1" aria-controls="shift-detail" aria-selected="true" data-l="1">
            <span class="shift__name"><b><?php blik_t( 'shift.b-b012' ); ?></b><small data-st><?php blik_t( 'shift.small-e23d-2' ); ?></small></span>
            <span class="trk" aria-hidden="true"><i class="trk__plan"></i><i class="trk__fact"></i><span class="trk__cuts"></span><span class="trk__marks"></span></span>
            <span class="shift__num"><b data-fact>0</b><small><?php blik_t( 'shift.small-6011-2' ); ?> <span data-plan>0</span></small><em data-dev>0&nbsp;%</em></span>
          </button>
          <button class="shift__row" type="button" role="tab" id="sl-2" aria-controls="shift-detail" aria-selected="false" tabindex="-1" data-l="2">
            <span class="shift__name"><b><?php blik_t( 'shift.b-3ef1' ); ?></b><small data-st><?php blik_t( 'shift.small-e23d-3' ); ?></small></span>
            <span class="trk" aria-hidden="true"><i class="trk__plan"></i><i class="trk__fact"></i><span class="trk__cuts"></span><span class="trk__marks"></span></span>
            <span class="shift__num"><b data-fact>0</b><small><?php blik_t( 'shift.small-6011-3' ); ?> <span data-plan>0</span></small><em data-dev>0&nbsp;%</em></span>
          </button>
          <button class="shift__row" type="button" role="tab" id="sl-3" aria-controls="shift-detail" aria-selected="false" tabindex="-1" data-l="3">
            <span class="shift__name"><b><?php blik_t( 'shift.b-dbb9' ); ?></b><small data-st><?php blik_t( 'shift.small-e23d-4' ); ?></small></span>
            <span class="trk" aria-hidden="true"><i class="trk__plan"></i><i class="trk__fact"></i><span class="trk__cuts"></span><span class="trk__marks"></span></span>
            <span class="shift__num"><b data-fact>0</b><small><?php blik_t( 'shift.small-6011-4' ); ?> <span data-plan>0</span></small><em data-dev>0&nbsp;%</em></span>
          </button>
        </div>
      </div>
      <div class="shift__sum">
        <div><small><?php blik_t( 'shift.small-bc30' ); ?></small><b data-sum="plan">0</b></div>
        <div><small><?php blik_t( 'shift.small-2b97' ); ?></small><b class="l" data-sum="fact">0</b></div>
        <div><small><?php blik_t( 'shift.small-9239' ); ?></small><b data-sum="dev">0&nbsp;%</b></div>
        <div><small><?php blik_t( 'shift.small-5db6' ); ?></small><b class="w" data-sum="down"><?php blik_t( 'shift.b-d614' ); ?></b></div>
      </div>
    </div>
    <div class="shift__detail glass" id="shift-detail" role="tabpanel" aria-labelledby="sl-1" data-in="right">
      <div data-detail><p class="sd__k"><?php blik_t( 'shift.p-2eb9' ); ?></p><h3><?php blik_t( 'shift.h3-4109' ); ?></h3></div>
    </div>
  </div>
  <div class="dscene__legend" data-in><span><?php blik_t( 'shift.span-44f9' ); ?></span><span><?php blik_t( 'shift.span-388d' ); ?></span><span><?php blik_t( 'shift.span-9f0d' ); ?></span></div>
</section>

<!-- ============ Содержание ============ -->
<div class="wrap dinner">
  <div class="inner">
    <div>

      <section class="dblock dsvc" id="services" data-toc-title="Что делаем">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'services.p-81a5' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'services.h2-85e1' ); ?></h2>
          <p data-in><?php blik_t( 'services.p-95d9' ); ?></p>
        </div>
        <div class="dsvc__bar" data-in>
          <div class="chips" role="group" aria-label="Тип работ">
            <button class="chip" type="button" data-f="" aria-pressed="true"><?php blik_t( 'services.button-fd08' ); ?></button>
            <button class="chip" type="button" data-f="plan" aria-pressed="false"><?php blik_t( 'services.button-de14' ); ?></button>
            <button class="chip" type="button" data-f="out" aria-pressed="false"><?php blik_t( 'services.button-3c6f' ); ?></button>
            <button class="chip" type="button" data-f="qual" aria-pressed="false"><?php blik_t( 'services.button-4fa3' ); ?></button>
            <button class="chip" type="button" data-f="int" aria-pressed="false"><?php blik_t( 'services.button-9139' ); ?></button>
          </div>
          <p class="sr-only" aria-live="polite" data-live></p>
        </div>
        <div class="dsvc__grid" data-stagger>
          <article class="glass dsvc__i" data-spot data-in data-cat="plan"><div class="dsvc__top"><span class="num-label">01</span><span class="dsvc__tag"><?php blik_t( 's3.span-de14' ); ?></span></div><h3><?php blik_t( 's3.h3-de03' ); ?></h3><p><?php blik_t( 's3.p-46e0' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="plan"><div class="dsvc__top"><span class="num-label">02</span><span class="dsvc__tag"><?php blik_t( 's4.span-de14' ); ?></span></div><h3><?php blik_t( 's4.h3-3406' ); ?></h3><p><?php blik_t( 's4.p-77a6' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="out"><div class="dsvc__top"><span class="num-label">03</span><span class="dsvc__tag"><?php blik_t( 's5.span-3c6f' ); ?></span></div><h3><?php blik_t( 's5.h3-03bc' ); ?></h3><p><?php blik_t( 's5.p-4f65' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="out"><div class="dsvc__top"><span class="num-label">04</span><span class="dsvc__tag"><?php blik_t( 's6.span-3c6f' ); ?></span></div><h3><?php blik_t( 's6.h3-d934' ); ?></h3><p><?php blik_t( 's6.p-98cd' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="qual"><div class="dsvc__top"><span class="num-label">05</span><span class="dsvc__tag"><?php blik_t( 's7.span-5db6' ); ?></span></div><h3><?php blik_t( 's7.h3-3093' ); ?></h3><p><?php blik_t( 's7.p-185c' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="qual"><div class="dsvc__top"><span class="num-label">06</span><span class="dsvc__tag"><?php blik_t( 's8.span-fa7e' ); ?></span></div><h3><?php blik_t( 's8.h3-74bf' ); ?></h3><p><?php blik_t( 's8.p-396a' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="qual"><div class="dsvc__top"><span class="num-label">07</span><span class="dsvc__tag"><?php blik_t( 's9.span-5db6' ); ?></span></div><h3><?php blik_t( 's9.h3-39f6' ); ?></h3><p><?php blik_t( 's9.p-2dec' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="int"><div class="dsvc__top"><span class="num-label">08</span><span class="dsvc__tag"><?php blik_t( 's10.span-9139' ); ?></span></div><h3><?php blik_t( 's10.h3-e88c' ); ?></h3><p><?php blik_t( 's10.p-22c1' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="int plan"><div class="dsvc__top"><span class="num-label">09</span><span class="dsvc__tag"><?php blik_t( 's11.span-9139' ); ?></span></div><h3><?php blik_t( 's11.h3-cbe9' ); ?></h3><p><?php blik_t( 's11.p-4336' ); ?></p></article>
        </div>
      </section>

      <section class="dblock" id="process" data-toc-title="Как идёт проект">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'process.p-5133' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'process.h2-6f50' ); ?></h2>
          <p data-in><?php blik_t( 'process.p-33d8' ); ?></p>
        </div>
        <ol class="dsteps" data-reveal>
          <li style="--i:0"><small>01</small><h3><?php blik_t( 'process.h3-d499' ); ?></h3><p><?php blik_t( 'process.p-49ac' ); ?></p><span class="res"><?php blik_t( 'process.span-5791' ); ?></span></li>
          <li style="--i:1"><small>02</small><h3><?php blik_t( 'process.h3-48b4' ); ?></h3><p><?php blik_t( 'process.p-75a7' ); ?></p><span class="res"><?php blik_t( 'process.span-d5a2' ); ?></span></li>
          <li style="--i:2"><small>03</small><h3><?php blik_t( 'process.h3-5eca' ); ?></h3><p><?php blik_t( 'process.p-fadd' ); ?></p><span class="res"><?php blik_t( 'process.span-a6f9' ); ?></span></li>
          <li style="--i:3"><small>04</small><h3><?php blik_t( 'process.h3-c001' ); ?></h3><p><?php blik_t( 'process.p-3ab9' ); ?></p><span class="res"><?php blik_t( 'process.span-786e' ); ?></span></li>
          <li style="--i:4"><small>05</small><h3><?php blik_t( 'process.h3-56cb' ); ?></h3><p><?php blik_t( 'process.p-745b' ); ?></p><span class="res"><?php blik_t( 'process.span-5463' ); ?></span></li>
        </ol>
      </section>

      <section class="dblock" id="why" data-toc-title="Почему ПКБ&nbsp;БЛИК+">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'why.p-da23' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'why.h2-b862' ); ?></h2>
        </div>
        <div class="dwhy">
          <div class="dwhy__nums" data-stagger>
            <div data-in><b><span class="ph" title="Заглушка: число внедрений MES и систем учёта выпуска у инженеров команды"><?php blik_t( 'why.span-2002' ); ?></span></b><p><?php blik_t( 'why.p-69f1' ); ?></p></div>
            <div data-in><b><span class="ph" title="Заглушка: средний опыт инженеров в производственных системах, лет"><?php blik_t( 'why.span-2002-2' ); ?></span></b><p><?php blik_t( 'why.p-a2e5' ); ?></p></div>
          </div>
          <ul class="dwhy__list" data-stagger>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-f2c7' ); ?></h3><p><?php blik_t( 'why.p-7b0a' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-d3b5' ); ?></h3><p><?php blik_t( 'why.p-b0a6' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-b158' ); ?></h3><p><?php blik_t( 'why.p-59c8' ); ?></p></div></li>
          </ul>
        </div>
      </section>

      <section class="dblock" id="related" data-toc-title="Смежные направления">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'related.p-e924' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'related.h2-e96f' ); ?></h2>
        </div>
        <div class="drel" data-stagger>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-industrial-automation' ) ); ?>" data-spot data-in style="--beam: var(--c1)"><span class="drel__g"><?php blik_t( 'related.span-1699' ); ?></span><h3><?php blik_t( 'related.h3-16fc' ); ?></h3><p><?php blik_t( 'related.p-488d' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-business-apps' ) ); ?>" data-spot data-in style="--beam: var(--c2)"><span class="drel__g"><?php blik_t( 'related.span-2644' ); ?></span><h3><?php blik_t( 'related.h3-9256' ); ?></h3><p><?php blik_t( 'related.p-d002' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-analytics' ) ); ?>" data-spot data-in style="--beam: var(--c3)"><span class="drel__g"><?php blik_t( 'related.span-44e3' ); ?></span><h3><?php blik_t( 'related.h3-6cdd' ); ?></h3><p><?php blik_t( 'related.p-0bdf' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-ai' ) ); ?>" data-spot data-in style="--beam: var(--c3)"><span class="drel__g"><?php blik_t( 'related.span-44e3-2' ); ?></span><h3><?php blik_t( 'related.h3-1aa5' ); ?></h3><p><?php blik_t( 'related.p-5226' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
        </div>
      </section>

      <section class="dblock" id="faq" data-toc-title="Частые вопросы">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'faq.p-6cf6' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'faq.h2-45c3' ); ?></h2>
        </div>
        <div class="acc" data-acc="single">
          <div class="acc__item is-open"><button class="acc__q" type="button"><?php blik_t( 'faq.button-b017' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-4fbf' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-c27e' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-41da' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-54fe' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-8379' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-e320' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-0995' ); ?></p></div></div></div>
        </div>
      </section>

    </div>
    <aside class="toc" data-toc aria-label="Содержание страницы">
      <h4><?php blik_t( 's12.h4-5f2f' ); ?></h4>
      <div data-toc-links></div>
      <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-message="Производственные системы (MES): "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's12.button-7e37' ); ?></button>
    </aside>
  </div>
</div>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/direction.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/directions/mes.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
