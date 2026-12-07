<?php /* Вид «direction-ai» — из site/directions/ai.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/direction.css' ) ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/directions/ai.css' ) ); ?>">
</head>
<body data-page="directions" class="dir" style="--beam: var(--c3)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">
<!-- ============ Первый экран: созвездие модели ============ -->
<section class="phero dhero">
  <div class="phero__grid">
    <div class="phero__text">
      <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's1.a-01dd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-1aa5' ); ?></span></nav>
      <a class="dhero__grp" href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's2.a-a435' ); ?></a>
      <h1 class="h1" data-split><?php blik_t( 's2.h1-1aa5' ); ?></h1>
      <p class="lead" data-in><?php blik_t( 's2.p-8d1e' ); ?></p>
      <div class="btns" data-in><button class="btn" type="button" data-modal-open="contact" data-topic="task" data-message="Искусственный интеллект: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.button-0407' ); ?></button><a class="btn btn--glass" href="#services"><?php blik_t( 's2.a-81a5' ); ?></a></div>
    </div>
    <div class="phero__art" data-reveal>
      <svg class="aihero" viewBox="0 0 540 540" aria-hidden="true">
        <g class="ai-stars"><circle cx="128" cy="62" r="1.4"/><circle cx="262" cy="58" r="1"/><circle cx="388" cy="92" r="1.6"/><circle cx="476" cy="140" r="1"/><circle cx="512" cy="414" r="1.4"/><circle cx="270" cy="486" r="1.2"/><circle cx="140" cy="492" r="1"/><circle cx="24" cy="206" r="1.2"/><circle cx="252" cy="140" r="1"/><circle cx="378" cy="440" r="1.2"/><circle cx="118" cy="214" r="1"/><circle cx="262" cy="350" r="1"/></g>
        <circle class="ai-orbit" cx="478" cy="262" r="56"/>
        <circle class="ai-orbit ai-orbit--d" cx="478" cy="262" r="36"/>
        <g class="ai-edges">
        <path class="draw" pathLength="1" d="M70 140L190 104" style="--i:0"/>
        <path class="draw" pathLength="1" d="M70 140L208 212" style="--i:1"/>
        <path class="draw" pathLength="1" d="M70 140L184 322" style="--i:2"/>
        <path class="draw" pathLength="1" d="M70 140L206 432" style="--i:3"/>
        <path class="draw" pathLength="1" d="M70 270L190 104" style="--i:4"/>
        <path class="draw" pathLength="1" d="M70 270L208 212" style="--i:5"/>
        <path class="draw" pathLength="1" d="M70 270L184 322" style="--i:6"/>
        <path class="draw" pathLength="1" d="M70 270L206 432" style="--i:7"/>
        <path class="draw" pathLength="1" d="M70 400L190 104" style="--i:0"/>
        <path class="draw" pathLength="1" d="M70 400L208 212" style="--i:1"/>
        <path class="draw" pathLength="1" d="M70 400L184 322" style="--i:2"/>
        <path class="draw" pathLength="1" d="M70 400L206 432" style="--i:3"/>
        <path class="draw" pathLength="1" d="M190 104L318 150" style="--i:4"/>
        <path class="draw" pathLength="1" d="M190 104L336 262" style="--i:5"/>
        <path class="draw" pathLength="1" d="M190 104L314 378" style="--i:6"/>
        <path class="draw" pathLength="1" d="M208 212L318 150" style="--i:7"/>
        <path class="draw" pathLength="1" d="M208 212L336 262" style="--i:0"/>
        <path class="draw" pathLength="1" d="M208 212L314 378" style="--i:1"/>
        <path class="draw" pathLength="1" d="M184 322L318 150" style="--i:2"/>
        <path class="draw" pathLength="1" d="M184 322L336 262" style="--i:3"/>
        <path class="draw" pathLength="1" d="M184 322L314 378" style="--i:4"/>
        <path class="draw" pathLength="1" d="M206 432L318 150" style="--i:5"/>
        <path class="draw" pathLength="1" d="M206 432L336 262" style="--i:6"/>
        <path class="draw" pathLength="1" d="M206 432L314 378" style="--i:7"/>
        <path class="draw" pathLength="1" d="M318 150L404 206" style="--i:0"/>
        <path class="draw" pathLength="1" d="M318 150L414 318" style="--i:1"/>
        <path class="draw" pathLength="1" d="M336 262L404 206" style="--i:2"/>
        <path class="draw" pathLength="1" d="M336 262L414 318" style="--i:3"/>
        <path class="draw" pathLength="1" d="M314 378L404 206" style="--i:4"/>
        <path class="draw" pathLength="1" d="M314 378L414 318" style="--i:5"/>
        <path class="draw" pathLength="1" d="M404 206L478 262" style="--i:6"/>
        <path class="draw" pathLength="1" d="M414 318L478 262" style="--i:7"/>
        </g>
        <g class="ai-routes">
        <path class="pulse ai-p" pathLength="100" d="M70 140L190 104L318 150L404 206L478 262" style="--d:0.00s"/>
        <path class="pulse ai-p" pathLength="100" d="M70 270L208 212L336 262L414 318L478 262" style="--d:0.62s"/>
        <path class="pulse ai-p" pathLength="100" d="M70 400L206 432L314 378L414 318L478 262" style="--d:1.24s"/>
        <path class="pulse ai-p" pathLength="100" d="M70 140L184 322L336 262L404 206L478 262" style="--d:1.86s"/>
        <path class="pulse ai-p" pathLength="100" d="M70 400L184 322L314 378L414 318L478 262" style="--d:2.48s"/>
        <path class="pulse ai-p" pathLength="100" d="M70 270L190 104L318 150L404 206L478 262" style="--d:3.10s"/>
        </g>
        <g class="ai-nodes">
        <g style="--i:0"><circle class="ai-halo" cx="190" cy="104" r="12"/><circle class="ai-n" cx="190" cy="104" r="4.5"/></g>
        <g style="--i:1"><circle class="ai-halo" cx="208" cy="212" r="12"/><circle class="ai-n" cx="208" cy="212" r="4.5"/></g>
        <g style="--i:2"><circle class="ai-halo" cx="184" cy="322" r="12"/><circle class="ai-n" cx="184" cy="322" r="4.5"/></g>
        <g style="--i:3"><circle class="ai-halo" cx="206" cy="432" r="12"/><circle class="ai-n" cx="206" cy="432" r="4.5"/></g>
        <g style="--i:4"><circle class="ai-halo" cx="318" cy="150" r="12"/><circle class="ai-n" cx="318" cy="150" r="4.5"/></g>
        <g style="--i:5"><circle class="ai-halo" cx="336" cy="262" r="12"/><circle class="ai-n" cx="336" cy="262" r="4.5"/></g>
        <g style="--i:6"><circle class="ai-halo" cx="314" cy="378" r="12"/><circle class="ai-n" cx="314" cy="378" r="4.5"/></g>
        <g style="--i:7"><circle class="ai-halo" cx="404" cy="206" r="12"/><circle class="ai-n" cx="404" cy="206" r="4.5"/></g>
        <g style="--i:8"><circle class="ai-halo" cx="414" cy="318" r="12"/><circle class="ai-n" cx="414" cy="318" r="4.5"/></g>
        </g>
        <!-- входы -->
        <g class="ai-in" style="--i:0"><rect x="62" y="132" width="16" height="16" rx="4"/><text class="svg-t" x="70" y="112" text-anchor="middle">ДОКУМЕНТЫ</text></g>
        <g class="ai-in" style="--i:1"><rect x="62" y="262" width="16" height="16" rx="4"/><text class="svg-t" x="70" y="242" text-anchor="middle">ДАТЧИКИ</text></g>
        <g class="ai-in" style="--i:2"><rect x="62" y="392" width="16" height="16" rx="4"/><text class="svg-t" x="70" y="372" text-anchor="middle">КАМЕРЫ</text></g>
        <!-- выход: искра и проверка -->
        <circle class="ai-core" cx="478" cy="262" r="24"/>
        <path class="ai-spark" d="M478 242c1.14 10.57 9.43 18.86 20 20-10.57 1.14-18.86 9.43-20 20-1.14-10.57-9.43-18.86-20-20 10.57-1.14 18.86-9.43 20-20z"/>
        <path class="ai-lead" d="M478 318V350"/>
        <g class="ai-chk">
          <rect x="352" y="350" width="156" height="74" rx="14"/>
          <path class="ai-chk__v" d="M368 375l3.6 3.6 7-7.4M368 403l3.6 3.6 7-7.4"/>
          <text class="svg-t svg-t--b" x="388" y="379">ответ ↔ документ</text>
          <text class="svg-t svg-t--b" x="388" y="407">прогноз ↔ факт</text>
        </g>
      </svg>
    </div>
  </div>
  <div class="phero__foot" data-in>
    <div><?php blik_t( 's2.div-c728' ); ?></div>
    <div><?php blik_t( 's2.div-7aee' ); ?></div>
    <div><?php blik_t( 's2.div-2806' ); ?></div>
    <div><?php blik_t( 's2.div-2cab' ); ?></div>
  </div>
</section>
<!-- ============ Фирменная сцена: сверка ответа и прогноза ============ -->
<section class="sec wrap dscene beam-top" id="check" data-toc-title="Как проверяем ИИ">
  <div class="shead">
    <div><p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'check.p-3a3d' ); ?></p><h2 class="h2" data-split><?php blik_t( 'check.h2-f6e0' ); ?></h2></div>
    <p class="lead" data-in><?php blik_t( 'check.p-97ab' ); ?></p>
  </div>
  <div class="aiscene" data-tabs>
    <div class="tabs__list" role="tablist" aria-label="Пример проверки">
      <button type="button" role="tab" id="ait-qa" aria-controls="aip-qa" aria-selected="true"><?php blik_t( 'check.button-d84d' ); ?></button>
      <button type="button" role="tab" id="ait-fc" aria-controls="aip-fc" aria-selected="false" tabindex="-1"><?php blik_t( 'check.button-5133' ); ?></button>
    </div>

    <!-- вкладка 1: вопрос → ответ → цитаты -->
    <div class="qa" role="tabpanel" id="aip-qa" aria-labelledby="ait-qa" data-qa>
      <svg class="qa__wires" aria-hidden="true"></svg>
      <div class="qa__chat glass">
        <p class="qa__k"><?php blik_t( 'check.p-a339' ); ?></p>
        <div class="qa__qs" role="group" aria-label="Выберите вопрос">
          <button class="chip" type="button" aria-pressed="true" data-q="0"><?php blik_t( 'check.button-a691' ); ?></button>
          <button class="chip" type="button" aria-pressed="false" data-q="1"><?php blik_t( 'check.button-7a8b' ); ?></button>
          <button class="chip" type="button" aria-pressed="false" data-q="2"><?php blik_t( 'check.button-0390' ); ?></button>
        </div>
        <div class="qa__log">
          <p class="qa__ask" data-qa-ask></p>
          <div class="qa__ans" data-qa-ans aria-live="polite"></div>
        </div>
        <p class="qa__st" data-qa-st></p>
      </div>
      <div class="qa__doc glass">
        <div class="qa__dh">
          <svg class="qa__di" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4M9 12h6M9 16h6"/></svg>
          <div><h3><?php blik_t( 'check.h3-fd01' ); ?></h3><p><?php blik_t( 'check.p-aae6' ); ?></p></div>
        </div>
        <ol class="qa__ps">
          <li data-p="2.1"><b>2.1</b><span><?php blik_t( 'check.span-80d7' ); ?></span></li>
          <li data-p="2.4"><b>2.4</b><span><?php blik_t( 'check.span-ad8d' ); ?></span></li>
          <li data-p="2.5"><b>2.5</b><span><?php blik_t( 'check.span-8fb6' ); ?></span></li>
          <li data-p="3.2"><b>3.2</b><span><?php blik_t( 'check.span-7cb3' ); ?></span></li>
          <li data-p="3.3"><b>3.3</b><span><?php blik_t( 'check.span-7856' ); ?></span></li>
          <li data-p="4.1"><b>4.1</b><span><?php blik_t( 'check.span-086f' ); ?></span></li>
        </ol>
        <i class="qa__scan" aria-hidden="true"></i>
      </div>
    </div>

    <!-- вкладка 2: прогноз против факта -->
    <div class="fc" role="tabpanel" id="aip-fc" aria-labelledby="ait-fc" hidden data-fc>
      <div class="fc__board glass">
        <div class="fc__head">
          <div><h3 class="fc__t"><?php blik_t( 'check.h3-ea14' ); ?></h3><p class="fc__sub"><?php blik_t( 'check.p-4fb0' ); ?></p></div>
          <div class="fc__legend" aria-hidden="true"><span class="f"><i></i>прогноз</span><span class="b"><i></i>коридор ±8&nbsp;%</span><span class="a"><i></i>факт</span></div>
        </div>
        <div class="fc__plot" aria-hidden="true">
          <div class="fc__y"><span style="--v:0">140</span><span style="--v:.3333">120</span><span style="--v:.6667">100</span><span style="--v:1">80</span></div>
          <div class="fc__area">
            <svg class="fc__svg" viewBox="0 0 1200 100" preserveAspectRatio="none">
              <defs><clipPath id="fc-clip"><rect class="fc__clip" x="0" y="-10" width="1200" height="120"/></clipPath></defs>
              <path class="fc__grid" d="M0 0H1200M0 33.33H1200M0 66.67H1200M0 100H1200"/>
              <path class="fc__band" d=""/>
              <path class="fc__fl" d=""/>
              <path class="fc__fa" d="" clip-path="url(#fc-clip)"/>
            </svg>
            <i class="fc__cur"></i>
            <i class="fc__flag"></i>
            <i class="fc__dot"></i>
          </div>
          <div class="fc__x"></div>
        </div>
        <div class="fc__ctl">
          <button class="btn btn--glass btn--sm fc__play" type="button" data-fc-play><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg><?php blik_t( 'check.button-5146' ); ?></button>
          <label class="fc__range"><span><?php blik_t( 'check.span-9207' ); ?></span><input type="range" min="1" max="12" value="12" step="1" data-fc-range aria-label="Неделя"><output data-fc-out>12</output></label>
        </div>
      </div>
      <div class="fc__info glass" aria-live="polite">
        <p class="fc__k"><span data-fc-wk><?php blik_t( 'check.span-6571' ); ?></span><?php blik_t( 'check.p-8161' ); ?></p>
        <dl class="fc__vals">
          <div class="f"><dt><?php blik_t( 'check.dt-8770' ); ?></dt><dd data-fc-f>128</dd></div>
          <div class="a"><dt><?php blik_t( 'check.dt-2b97' ); ?></dt><dd data-fc-a>126</dd></div>
        </dl>
        <p class="fc__dev"><b data-fc-d><?php blik_t( 'check.b-5aee' ); ?></b><span><?php blik_t( 'check.span-e56f' ); ?></span></p>
        <p class="fc__st" data-fc-st></p>
        <p class="fc__note"><?php blik_t( 'check.p-7633' ); ?></p>
      </div>
    </div>
  </div>
</section>
<!-- ============ Содержание ============ -->
<div class="wrap dinner">
  <div class="inner">
    <div>
      <section class="dblock dsvc" id="services" data-toc-title="Что делаем">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'services.p-81a5' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'services.h2-aa7c' ); ?></h2>
          <p data-in><?php blik_t( 'services.p-41ef' ); ?></p>
        </div>
        <div class="dsvc__bar" data-in>
          <div class="chips" role="group" aria-label="Тип работ">
            <button class="chip" type="button" data-f="" aria-pressed="true"><?php blik_t( 'services.button-fd08' ); ?></button>
            <button class="chip" type="button" data-f="doc" aria-pressed="false"><?php blik_t( 'services.button-1f42' ); ?></button>
            <button class="chip" type="button" data-f="fc" aria-pressed="false"><?php blik_t( 'services.button-435a' ); ?></button>
            <button class="chip" type="button" data-f="cv" aria-pressed="false"><?php blik_t( 'services.button-27ed' ); ?></button>
            <button class="chip" type="button" data-f="ops" aria-pressed="false"><?php blik_t( 'services.button-ab45' ); ?></button>
          </div>
          <p class="sr-only" aria-live="polite" data-live></p>
        </div>
        <div class="dsvc__grid" data-stagger>
          <article class="glass dsvc__i" data-spot data-in data-cat="doc"><div class="dsvc__top"><span class="num-label">01</span><span class="dsvc__tag"><?php blik_t( 's3.span-9b19' ); ?></span></div><h3><?php blik_t( 's3.h3-9d06' ); ?></h3><p><?php blik_t( 's3.p-304e' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="doc"><div class="dsvc__top"><span class="num-label">02</span><span class="dsvc__tag"><?php blik_t( 's4.span-9b19' ); ?></span></div><h3><?php blik_t( 's4.h3-d32d' ); ?></h3><p><?php blik_t( 's4.p-aacf' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="fc"><div class="dsvc__top"><span class="num-label">03</span><span class="dsvc__tag"><?php blik_t( 's5.span-435a' ); ?></span></div><h3><?php blik_t( 's5.h3-0df5' ); ?></h3><p><?php blik_t( 's5.p-680d' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="fc"><div class="dsvc__top"><span class="num-label">04</span><span class="dsvc__tag"><?php blik_t( 's6.span-435a' ); ?></span></div><h3><?php blik_t( 's6.h3-0d12' ); ?></h3><p><?php blik_t( 's6.p-7054' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="cv"><div class="dsvc__top"><span class="num-label">05</span><span class="dsvc__tag"><?php blik_t( 's7.span-879a' ); ?></span></div><h3><?php blik_t( 's7.h3-e5e1' ); ?></h3><p><?php blik_t( 's7.p-e9d5' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="cv"><div class="dsvc__top"><span class="num-label">06</span><span class="dsvc__tag"><?php blik_t( 's8.span-879a' ); ?></span></div><h3><?php blik_t( 's8.h3-678d' ); ?></h3><p><?php blik_t( 's8.p-4208' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="ops"><div class="dsvc__top"><span class="num-label">07</span><span class="dsvc__tag"><?php blik_t( 's9.span-f7ed' ); ?></span></div><h3><?php blik_t( 's9.h3-9253' ); ?></h3><p><?php blik_t( 's9.p-6178' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="ops"><div class="dsvc__top"><span class="num-label">08</span><span class="dsvc__tag"><?php blik_t( 's10.span-3468' ); ?></span></div><h3><?php blik_t( 's10.h3-4d23' ); ?></h3><p><?php blik_t( 's10.p-e798' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="ops"><div class="dsvc__top"><span class="num-label">09</span><span class="dsvc__tag"><?php blik_t( 's11.span-f7ed' ); ?></span></div><h3><?php blik_t( 's11.h3-10b2' ); ?></h3><p><?php blik_t( 's11.p-301d' ); ?></p></article>
        </div>
      </section>
      <section class="dblock" id="process" data-toc-title="Как идёт проект">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'process.p-5133' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'process.h2-3ca2' ); ?></h2>
          <p data-in><?php blik_t( 'process.p-dfe3' ); ?></p>
        </div>
        <ol class="dsteps" data-reveal>
          <li style="--i:0"><small>01</small><h3><?php blik_t( 'process.h3-d499' ); ?></h3><p><?php blik_t( 'process.p-197f' ); ?></p><span class="res"><?php blik_t( 'process.span-a15f' ); ?></span></li>
          <li style="--i:1"><small>02</small><h3><?php blik_t( 'process.h3-48b4' ); ?></h3><p><?php blik_t( 'process.p-1dc0' ); ?></p><span class="res"><?php blik_t( 'process.span-b555' ); ?></span></li>
          <li style="--i:2"><small>03</small><h3><?php blik_t( 'process.h3-e8df' ); ?></h3><p><?php blik_t( 'process.p-8293' ); ?></p><span class="res"><?php blik_t( 'process.span-706d' ); ?></span></li>
          <li style="--i:3"><small>04</small><h3><?php blik_t( 'process.h3-c001' ); ?></h3><p><?php blik_t( 'process.p-72d2' ); ?></p><span class="res"><?php blik_t( 'process.span-9ad7' ); ?></span></li>
          <li style="--i:4"><small>05</small><h3><?php blik_t( 'process.h3-56cb' ); ?></h3><p><?php blik_t( 'process.p-cf67' ); ?></p><span class="res"><?php blik_t( 'process.span-9454' ); ?></span></li>
        </ol>
      </section>
      <section class="dblock" id="why" data-toc-title="Почему ПКБ&nbsp;БЛИК+">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'why.p-da23' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'why.h2-72e3' ); ?></h2>
        </div>
        <div class="dwhy">
          <div class="dwhy__nums" data-stagger>
            <div data-in><b><span class="ph" title="Заглушка: сколько моделей ИИ инженеры команды довели до работы"><?php blik_t( 'why.span-2002' ); ?></span></b><p><?php blik_t( 'why.p-b800' ); ?></p></div>
            <div data-in><b><span class="ph" title="Заглушка: средний опыт команды в машинном обучении, лет"><?php blik_t( 'why.span-2002-2' ); ?></span></b><p><?php blik_t( 'why.p-97f9' ); ?></p></div>
          </div>
          <ul class="dwhy__list" data-stagger>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-e475' ); ?></h3><p><?php blik_t( 'why.p-4979' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-890c' ); ?></h3><p><?php blik_t( 'why.p-c1f5' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-2344' ); ?></h3><p><?php blik_t( 'why.p-9ad2' ); ?></p></div></li>
          </ul>
        </div>
      </section>
      <section class="dblock" id="related" data-toc-title="Смежные направления">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'related.p-e924' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'related.h2-f306' ); ?></h2>
        </div>
        <div class="drel" data-stagger>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-analytics' ) ); ?>" data-spot data-in style="--beam: var(--c3)"><span class="drel__g"><?php blik_t( 'related.span-44e3' ); ?></span><h3><?php blik_t( 'related.h3-6cdd' ); ?></h3><p><?php blik_t( 'related.p-dd41' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-industrial-automation' ) ); ?>" data-spot data-in style="--beam: var(--c1)"><span class="drel__g"><?php blik_t( 'related.span-1699' ); ?></span><h3><?php blik_t( 'related.h3-16fc' ); ?></h3><p><?php blik_t( 'related.p-9dd6' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-custom-development' ) ); ?>" data-spot data-in style="--beam: var(--c2)"><span class="drel__g"><?php blik_t( 'related.span-2644' ); ?></span><h3><?php blik_t( 'related.h3-5889' ); ?></h3><p><?php blik_t( 'related.p-9108' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-security' ) ); ?>" data-spot data-in style="--beam: var(--c4)"><span class="drel__g"><?php blik_t( 'related.span-4790' ); ?></span><h3><?php blik_t( 'related.h3-34b5' ); ?></h3><p><?php blik_t( 'related.p-97fc' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
        </div>
      </section>
      <section class="dblock" id="faq" data-toc-title="Частые вопросы">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'faq.p-6cf6' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'faq.h2-45c3' ); ?></h2>
        </div>
        <div class="acc" data-acc="single">
          <div class="acc__item is-open"><button class="acc__q" type="button"><?php blik_t( 'faq.button-7ee5' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-5f6f' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-08e4' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-34dd' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-14fa' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-a046' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-7d49' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-beea' ); ?></p></div></div></div>
        </div>
      </section>

    </div>
    <aside class="toc" data-toc aria-label="Содержание страницы">
      <h4><?php blik_t( 's12.h4-5f2f' ); ?></h4>
      <div data-toc-links></div>
      <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-message="Искусственный интеллект: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's12.button-7e37' ); ?></button>
    </aside>
  </div>
</div>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/direction.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/directions/ai.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
