<?php /* Вид «direction-industrial-automation» — из site/directions/industrial-automation.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/direction.css' ) ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/directions/industrial-automation.css' ) ); ?>">
</head>
<body data-page="directions" class="dir" style="--beam: var(--c1)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">

<!-- ============ Первый экран: мнемосхема ============ -->
<section class="phero dhero">
  <div class="phero__grid">
    <div class="phero__text">
      <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's1.a-01dd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-16fc' ); ?></span></nav>
      <a class="dhero__grp" href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's2.a-f868' ); ?></a>
      <h1 class="h1" data-split><?php blik_t( 's2.h1-16fc' ); ?></h1>
      <p class="lead" data-in><?php blik_t( 's2.p-091c' ); ?></p>
      <div class="btns" data-in><button class="btn" type="button" data-modal-open="contact" data-topic="task" data-message="Промышленная автоматизация: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.button-0407' ); ?></button><a class="btn btn--glass" href="#services"><?php blik_t( 's2.a-81a5' ); ?></a></div>
    </div>
    <div class="phero__art" data-reveal>
      <svg class="mimic" viewBox="0 0 540 540" aria-hidden="true">
        <defs>
          <linearGradient id="liq" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="rgb(180 240 106)" stop-opacity=".42"/><stop offset="1" stop-color="rgb(97 178 57)" stop-opacity=".06"/></linearGradient>
          <clipPath id="tk1"><rect x="40" y="220" width="120" height="200" rx="18"/></clipPath>
          <clipPath id="tk2"><rect x="380" y="200" width="120" height="220" rx="18"/></clipPath>
        </defs>
        <!-- экран -->
        <rect class="mm-frame draw" pathLength="1" x="6" y="6" width="528" height="528" rx="22"/>
        <text class="svg-t" x="32" y="40">МНЕМОСХЕМА · ЛИНИЯ 1</text>
        <g class="mm-status"><circle cx="420" cy="36" r="4"/><text class="svg-t" x="508" y="40" text-anchor="end">В РАБОТЕ</text></g>
        <path class="mm-div" d="M6 60H534"/>
        <!-- трубы -->
        <path class="mm-pipe draw" pathLength="1" d="M440 200V180H100V220"/>
        <path class="mm-pipe draw" pathLength="1" d="M160 390H224"/>
        <path class="mm-pipe draw" pathLength="1" d="M276 390H380"/>
        <path class="mm-flow" d="M440 200V180H100V220"/>
        <path class="mm-flow" d="M160 390H224"/>
        <path class="mm-flow" d="M276 390H380"/>
        <!-- ёмкости -->
        <g clip-path="url(#tk1)"><rect class="mm-liq" data-tank="1" x="40" y="300" width="120" height="120"/><path class="mm-surf" data-surf="1" d="M40 300H160"/></g>
        <g clip-path="url(#tk2)"><rect class="mm-liq" data-tank="2" x="380" y="320" width="120" height="100"/><path class="mm-surf" data-surf="2" d="M380 320H500"/></g>
        <rect class="mm-tank draw" pathLength="1" x="40" y="220" width="120" height="200" rx="18"/>
        <rect class="mm-tank draw" pathLength="1" x="380" y="200" width="120" height="220" rx="18"/>
        <text class="svg-t svg-t--b" x="100" y="446" text-anchor="middle">TK‑1</text>
        <text class="svg-t svg-t--b" x="440" y="446" text-anchor="middle">TK‑2</text>
        <!-- насос -->
        <circle class="mm-pump draw" pathLength="1" cx="250" cy="390" r="26"/>
        <g class="mm-imp"><path d="M250 390l0-17M250 390l14.7 8.5M250 390l-14.7 8.5"/></g>
        <text class="svg-t svg-t--b" x="250" y="446" text-anchor="middle">P‑01</text>
        <!-- клапан -->
        <path class="mm-valve" d="M318 378L330 390L318 402ZM342 378L330 390L342 402Z"/>
        <path class="mm-pipe" d="M330 390V364"/><rect class="mm-act" x="318" y="352" width="24" height="12" rx="2"/>
        <!-- контроллер -->
        <rect class="mm-plc draw" pathLength="1" x="190" y="80" width="160" height="64" rx="12"/>
        <text class="svg-t svg-t--b" x="270" y="107" text-anchor="middle">ПЛК</text>
        <g class="mm-leds"><circle cx="246" cy="124" r="3"/><circle cx="262" cy="124" r="3"/><circle cx="278" cy="124" r="3"/><circle cx="294" cy="124" r="3"/></g>
        <!-- сигналы: данные вверх (зелёные), команды вниз (белые) -->
        <path class="mm-sig" d="M160 290H176V112H190"/><path class="mm-sig" d="M296 380V144"/><path class="mm-sig" d="M380 270H366V112H350"/>
        <path class="mm-sig mm-sig--w" d="M250 364V144"/><path class="mm-sig mm-sig--w" d="M330 352V144"/>
        <path class="pulse mm-p" pathLength="100" d="M160 290H176V112H190" style="--d:.2s"/>
        <path class="pulse mm-p" pathLength="100" d="M296 380V144" style="--d:1.6s"/>
        <path class="pulse mm-p" pathLength="100" d="M380 270H366V112H350" style="--d:3s"/>
        <path class="pulse pulse--w mm-p" pathLength="100" d="M250 364V144" style="--d:.8s"/>
        <path class="pulse pulse--w mm-p" pathLength="100" d="M330 352V144" style="--d:2.6s"/>
        <!-- датчики -->
        <g class="mm-sens"><circle cx="160" cy="290" r="7"/><circle cx="296" cy="390" r="7"/><circle cx="380" cy="270" r="7"/></g>
        <text class="svg-t" x="186" y="306">LT</text><text class="svg-t" x="296" y="420" text-anchor="middle">FT</text><text class="svg-t" x="394" y="256">TT</text>
        <!-- показания -->
        <path class="mm-div" d="M6 470H534"/>
        <text class="svg-t" x="32" y="506">TK‑1 <tspan class="mm-v" data-val="1">60</tspan> %</text>
        <text class="svg-t" x="200" y="506">TK‑2 <tspan class="mm-v" data-val="2">45</tspan> %</text>
        <text class="svg-t" x="508" y="506" text-anchor="end">P‑01 · ПУСК</text>
      </svg>
    </div>
  </div>
  <div class="phero__foot" data-in>
    <div><?php blik_t( 's2.div-5318' ); ?></div>
    <div><?php blik_t( 's2.div-d6bf' ); ?></div>
    <div><?php blik_t( 's2.div-9f90' ); ?></div>
    <div><?php blik_t( 's2.div-99a8' ); ?></div>
  </div>
</section>

<!-- ============ Фирменная сцена: уровни ============ -->
<section class="sec wrap dscene beam-top" id="levels" data-toc-title="Обмен данными">
  <div class="shead">
    <div><p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'levels.p-c447' ); ?></p><h2 class="h2" data-split><?php blik_t( 'levels.h2-0288' ); ?></h2></div>
    <p class="lead" data-in><?php blik_t( 'levels.p-dd3b' ); ?></p>
  </div>
  <div class="levels" data-levels>
    <div class="levels__scene" data-reveal>
      <svg viewBox="0 0 680 640" aria-hidden="true">
<g class="lv" data-i="0" style="--i:0">
  <path class="lv__side" d="M60 510L270 615L480 510V522L270 627L60 522Z"/>
  <path class="lv__top" d="M60 510L270 405L480 510L270 615Z"/>
  <g class="lv__ink" transform="matrix(2.1 -1.05 2.1 1.05 60 510)">
   <path class="lv__grid" d="M12.5 0V100M0 12.5H100M25 0V100M0 25H100M37.5 0V100M0 37.5H100M50 0V100M0 50H100M62.5 0V100M0 62.5H100M75 0V100M0 75H100M87.5 0V100M0 87.5H100" vector-effect="non-scaling-stroke"/>
   <rect x="10" y="12" width="22" height="18" rx="2" vector-effect="non-scaling-stroke"/><rect x="39" y="12" width="22" height="18" rx="2" vector-effect="non-scaling-stroke"/><rect x="68" y="12" width="22" height="18" rx="2" vector-effect="non-scaling-stroke"/>
   <path d="M6 44H94M6 54H94" vector-effect="non-scaling-stroke"/><path class="ink-d" d="M14 49h4M26 49h4M38 49h4M50 49h4M62 49h4M74 49h4M86 49h4" vector-effect="non-scaling-stroke"/>
   <circle class="ink-s" cx="21" cy="21" r="3.2" vector-effect="non-scaling-stroke"/><circle class="ink-s" cx="50" cy="21" r="3.2" vector-effect="non-scaling-stroke"/><circle class="ink-s" cx="79" cy="21" r="3.2" vector-effect="non-scaling-stroke"/>
   <circle class="ink-s" cx="30" cy="74" r="3.2" vector-effect="non-scaling-stroke"/><circle class="ink-s" cx="58" cy="74" r="3.2" vector-effect="non-scaling-stroke"/><circle cx="80" cy="80" r="8" vector-effect="non-scaling-stroke"/><path d="M80 72v16M72 80h16" vector-effect="non-scaling-stroke"/>
   <circle class="lv__scan" cx="50" cy="50" r="12" vector-effect="non-scaling-stroke"/>
  </g>
  <path class="lv__lead" d="M488 510H514"/>
</g>
<g class="lv" data-i="1" style="--i:1">
  <path class="lv__side" d="M60 390L270 495L480 390V402L270 507L60 402Z"/>
  <path class="lv__top" d="M60 390L270 285L480 390L270 495Z"/>
  <g class="lv__ink" transform="matrix(2.1 -1.05 2.1 1.05 60 390)">
   <path class="lv__grid" d="M12.5 0V100M0 12.5H100M25 0V100M0 25H100M37.5 0V100M0 37.5H100M50 0V100M0 50H100M62.5 0V100M0 62.5H100M75 0V100M0 75H100M87.5 0V100M0 87.5H100" vector-effect="non-scaling-stroke"/>
   <rect x="10" y="12" width="15" height="30" rx="2" vector-effect="non-scaling-stroke"/><rect x="30" y="12" width="15" height="30" rx="2" vector-effect="non-scaling-stroke"/>
   <path class="ink-d" d="M13 18h9M13 23h9M13 28h9M33 18h9M33 23h9M33 28h9" vector-effect="non-scaling-stroke"/>
   <path d="M8 70H92M17 42V70M37 42V70" vector-effect="non-scaling-stroke"/><rect x="55" y="66" width="6" height="8" vector-effect="non-scaling-stroke"/><rect x="68" y="66" width="6" height="8" vector-effect="non-scaling-stroke"/><rect x="81" y="66" width="6" height="8" vector-effect="non-scaling-stroke"/>
   <rect x="58" y="12" width="32" height="22" rx="2" vector-effect="non-scaling-stroke"/><path class="ink-s" d="M62 28l6-6 5 4 7-8 6 5" vector-effect="non-scaling-stroke"/>
   <circle class="lv__scan" cx="50" cy="50" r="12" vector-effect="non-scaling-stroke"/>
  </g>
  <path class="lv__lead" d="M488 390H514"/>
</g>
<g class="lv" data-i="2" style="--i:2">
  <path class="lv__side" d="M60 270L270 375L480 270V282L270 387L60 282Z"/>
  <path class="lv__top" d="M60 270L270 165L480 270L270 375Z"/>
  <g class="lv__ink" transform="matrix(2.1 -1.05 2.1 1.05 60 270)">
   <path class="lv__grid" d="M12.5 0V100M0 12.5H100M25 0V100M0 25H100M37.5 0V100M0 37.5H100M50 0V100M0 50H100M62.5 0V100M0 62.5H100M75 0V100M0 75H100M87.5 0V100M0 87.5H100" vector-effect="non-scaling-stroke"/>
   <path d="M8 86H92" vector-effect="non-scaling-stroke"/>
   <rect x="12" y="34" width="7" height="52" vector-effect="non-scaling-stroke"/><rect class="ink-f" x="20" y="40" width="7" height="46" vector-effect="non-scaling-stroke"/>
   <rect x="34" y="42" width="7" height="44" vector-effect="non-scaling-stroke"/><rect class="ink-f" x="42" y="42" width="7" height="44" vector-effect="non-scaling-stroke"/>
   <rect x="56" y="30" width="7" height="56" vector-effect="non-scaling-stroke"/><rect class="ink-f" x="64" y="38" width="7" height="48" vector-effect="non-scaling-stroke"/>
   <rect x="78" y="46" width="7" height="40" vector-effect="non-scaling-stroke"/><rect class="ink-f" x="86" y="48" width="7" height="38" vector-effect="non-scaling-stroke"/>
   <path class="ink-s" d="M15 26L37 34L59 22L81 38" vector-effect="non-scaling-stroke"/>
   <circle class="lv__scan" cx="50" cy="50" r="12" vector-effect="non-scaling-stroke"/>
  </g>
  <path class="lv__lead" d="M488 270H514"/>
</g>
<g class="lv" data-i="3" style="--i:3">
  <path class="lv__side" d="M60 150L270 255L480 150V162L270 267L60 162Z"/>
  <path class="lv__top" d="M60 150L270 45L480 150L270 255Z"/>
  <g class="lv__ink" transform="matrix(2.1 -1.05 2.1 1.05 60 150)">
   <path class="lv__grid" d="M12.5 0V100M0 12.5H100M25 0V100M0 25H100M37.5 0V100M0 37.5H100M50 0V100M0 50H100M62.5 0V100M0 62.5H100M75 0V100M0 75H100M87.5 0V100M0 87.5H100" vector-effect="non-scaling-stroke"/>
   <rect x="18" y="20" width="34" height="46" rx="2" vector-effect="non-scaling-stroke"/><rect x="12" y="14" width="34" height="46" rx="2" vector-effect="non-scaling-stroke"/>
   <path class="ink-d" d="M17 24h22M17 30h24M17 36h18M17 42h22" vector-effect="non-scaling-stroke"/>
   <rect x="60" y="24" width="30" height="56" rx="2" vector-effect="non-scaling-stroke"/><path d="M60 34H90M60 44H90M60 54H90M60 64H90M60 72H90M74 24V80" vector-effect="non-scaling-stroke"/>
   <path class="ink-s" d="M18 78h28" vector-effect="non-scaling-stroke"/>
   <circle class="lv__scan" cx="50" cy="50" r="12" vector-effect="non-scaling-stroke"/>
  </g>
  <path class="lv__lead" d="M488 150H514"/>
</g>
<path class="lv__riser" d="M190 510V80"/><path class="lv__riser lv__riser--w" d="M350 80V510"/>
<path class="lvp" pathLength="100" d="M190 510V80"/><path class="lvp lvp--w" pathLength="100" d="M350 80V510"/>
<g class="lv__ports" data-i="0"><ellipse cx="190" cy="510" rx="9" ry="4.5"/><ellipse class="w" cx="350" cy="510" rx="9" ry="4.5"/></g>
<g class="lv__ports" data-i="1"><ellipse cx="190" cy="390" rx="9" ry="4.5"/><ellipse class="w" cx="350" cy="390" rx="9" ry="4.5"/></g>
<g class="lv__ports" data-i="2"><ellipse cx="190" cy="270" rx="9" ry="4.5"/><ellipse class="w" cx="350" cy="270" rx="9" ry="4.5"/></g>
<g class="lv__ports" data-i="3"><ellipse cx="190" cy="150" rx="9" ry="4.5"/><ellipse class="w" cx="350" cy="150" rx="9" ry="4.5"/></g>
<g class="lv__ends"><path class="spark-p" d="M190 58l3 9 9 3-9 3-3 9-3-9-9-3 9-3z"/><circle class="w" cx="350" cy="68" r="4"/>
<text class="svg-t" x="176" y="72" text-anchor="end">отчёты</text><text class="svg-t" x="364" y="72">план</text></g>
      </svg>
      <div class="levels__tabs" role="tablist" aria-label="Уровни системы" aria-orientation="vertical">
        <button class="levels__tab" role="tab" id="lvt-0" aria-controls="lv-0" aria-selected="true" style="--y:79.7%"><b>01</b><span><?php blik_t( 'levels.span-f88c' ); ?></span></button>
        <button class="levels__tab" role="tab" id="lvt-1" aria-controls="lv-1" aria-selected="false" tabindex="-1" style="--y:60.9%"><b>02</b><span><?php blik_t( 'levels.span-92f3' ); ?></span></button>
        <button class="levels__tab" role="tab" id="lvt-2" aria-controls="lv-2" aria-selected="false" tabindex="-1" style="--y:42.2%"><b>03</b><span><?php blik_t( 'levels.span-f2b1' ); ?></span></button>
        <button class="levels__tab" role="tab" id="lvt-3" aria-controls="lv-3" aria-selected="false" tabindex="-1" style="--y:23.4%"><b>04</b><span><?php blik_t( 'levels.span-fbc7' ); ?></span></button>
      </div>
    </div>
    <div class="levels__panel glass" data-spot data-in="right">
      <div class="levels__bar" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
      <div role="tabpanel" id="lv-0" aria-labelledby="lvt-0">
        <p class="levels__k"><?php blik_t( 'levels.p-e10b' ); ?></p>
        <h3><?php blik_t( 'levels.h3-4ae1' ); ?></h3>
        <dl class="levels__flow"><div><dt><?php blik_t( 'levels.dt-c9c9' ); ?></dt><dd><?php blik_t( 'levels.dd-b773' ); ?></dd></div><div class="w"><dt><?php blik_t( 'levels.dt-81ed' ); ?></dt><dd><?php blik_t( 'levels.dd-4262' ); ?></dd></div></dl>
        <p><?php blik_t( 'levels.p-1029' ); ?></p>
        <a class="more" href="<?php echo esc_url( blik_url( 'direction-electronics' ) ); ?>"><span><?php blik_t( 'levels.span-8bb0' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>
      <div role="tabpanel" id="lv-1" aria-labelledby="lvt-1" hidden>
        <p class="levels__k"><?php blik_t( 'levels.p-b7e2' ); ?></p>
        <h3><?php blik_t( 'levels.h3-4aca' ); ?></h3>
        <dl class="levels__flow"><div><dt><?php blik_t( 'levels.dt-c9c9-2' ); ?></dt><dd><?php blik_t( 'levels.dd-a234' ); ?></dd></div><div class="w"><dt><?php blik_t( 'levels.dt-81ed-2' ); ?></dt><dd><?php blik_t( 'levels.dd-7adf' ); ?></dd></div></dl>
        <p><?php blik_t( 'levels.p-a227' ); ?></p>
        <a class="more" href="#services"><span><?php blik_t( 'levels.span-3c9a' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>
      <div role="tabpanel" id="lv-2" aria-labelledby="lvt-2" hidden>
        <p class="levels__k"><?php blik_t( 'levels.p-67b3' ); ?></p>
        <h3><?php blik_t( 'levels.h3-b912' ); ?></h3>
        <dl class="levels__flow"><div><dt><?php blik_t( 'levels.dt-c9c9-3' ); ?></dt><dd><?php blik_t( 'levels.dd-03bc' ); ?></dd></div><div class="w"><dt><?php blik_t( 'levels.dt-81ed-3' ); ?></dt><dd><?php blik_t( 'levels.dd-de03' ); ?></dd></div></dl>
        <p><?php blik_t( 'levels.p-dbb0' ); ?></p>
        <a class="more" href="<?php echo esc_url( blik_url( 'direction-mes' ) ); ?>"><span><?php blik_t( 'levels.span-6535' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>
      <div role="tabpanel" id="lv-3" aria-labelledby="lvt-3" hidden>
        <p class="levels__k"><?php blik_t( 'levels.p-5f8b' ); ?></p>
        <h3><?php blik_t( 'levels.h3-e2ad' ); ?></h3>
        <dl class="levels__flow"><div><dt><?php blik_t( 'levels.dt-c9c9-4' ); ?></dt><dd><?php blik_t( 'levels.dd-8efb' ); ?></dd></div><div class="w"><dt><?php blik_t( 'levels.dt-81ed-4' ); ?></dt><dd><?php blik_t( 'levels.dd-96e8' ); ?></dd></div></dl>
        <p><?php blik_t( 'levels.p-523f' ); ?></p>
        <a class="more" href="<?php echo esc_url( blik_url( 'direction-business-apps' ) ); ?>"><span><?php blik_t( 'levels.span-d45b' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>
      <div class="levels__nav">
        <button class="arrow" type="button" data-lv-step="-1" aria-label="Уровень ниже"><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></button>
        <button class="arrow" type="button" data-lv-step="1" aria-label="Уровень выше"><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></button>
      </div>
    </div>
  </div>
  <div class="dscene__legend" data-in><span><?php blik_t( 'levels.span-519a' ); ?></span><span><?php blik_t( 'levels.span-7019' ); ?></span></div>
</section>

<!-- ============ Содержание ============ -->
<div class="wrap dinner">
  <div class="inner">
    <div>

      <section class="dblock dsvc" id="services" data-toc-title="Что делаем">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'services.p-81a5' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'services.h2-96d6' ); ?></h2>
          <p data-in><?php blik_t( 'services.p-796b' ); ?></p>
        </div>
        <div class="dsvc__bar" data-in>
          <div class="chips" role="group" aria-label="Тип работ">
            <button class="chip" type="button" data-f="" aria-pressed="true"><?php blik_t( 'services.button-fd08' ); ?></button>
            <button class="chip" type="button" data-f="new" aria-pressed="false"><?php blik_t( 'services.button-f359' ); ?></button>
            <button class="chip" type="button" data-f="mod" aria-pressed="false"><?php blik_t( 'services.button-061f' ); ?></button>
            <button class="chip" type="button" data-f="ops" aria-pressed="false"><?php blik_t( 'services.button-1180' ); ?></button>
            <button class="chip" type="button" data-f="opt" aria-pressed="false"><?php blik_t( 'services.button-7b9c' ); ?></button>
          </div>
          <p class="sr-only" aria-live="polite" data-live></p>
        </div>
        <div class="dsvc__grid" data-stagger>
          <article class="glass dsvc__i" data-spot data-in data-cat="new"><div class="dsvc__top"><span class="num-label">01</span><span class="dsvc__tag"><?php blik_t( 's3.span-f359' ); ?></span></div><h3><?php blik_t( 's3.h3-0f0c' ); ?></h3><p><?php blik_t( 's3.p-fdef' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="new"><div class="dsvc__top"><span class="num-label">02</span><span class="dsvc__tag"><?php blik_t( 's4.span-f359' ); ?></span></div><h3><?php blik_t( 's4.h3-6d46' ); ?></h3><p><?php blik_t( 's4.p-b293' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="mod"><div class="dsvc__top"><span class="num-label">03</span><span class="dsvc__tag"><?php blik_t( 's5.span-061f' ); ?></span></div><h3><?php blik_t( 's5.h3-3eeb' ); ?></h3><p><?php blik_t( 's5.p-dbe5' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="mod"><div class="dsvc__top"><span class="num-label">04</span><span class="dsvc__tag"><?php blik_t( 's6.span-061f' ); ?></span></div><h3><?php blik_t( 's6.h3-c9f4' ); ?></h3><p><?php blik_t( 's6.p-0719' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="ops"><div class="dsvc__top"><span class="num-label">05</span><span class="dsvc__tag"><?php blik_t( 's7.span-ef08' ); ?></span></div><h3><?php blik_t( 's7.h3-9827' ); ?></h3><p><?php blik_t( 's7.p-4ec5' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="ops"><div class="dsvc__top"><span class="num-label">06</span><span class="dsvc__tag"><?php blik_t( 's8.span-ef08' ); ?></span></div><h3><?php blik_t( 's8.h3-d54a' ); ?></h3><p><?php blik_t( 's8.p-ac2b' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="ops"><div class="dsvc__top"><span class="num-label">07</span><span class="dsvc__tag"><?php blik_t( 's9.span-ef08' ); ?></span></div><h3><?php blik_t( 's9.h3-103d' ); ?></h3><p><?php blik_t( 's9.p-1c9e' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="opt"><div class="dsvc__top"><span class="num-label">08</span><span class="dsvc__tag"><?php blik_t( 's10.span-04bd' ); ?></span></div><h3><?php blik_t( 's10.h3-a40c' ); ?></h3><p><?php blik_t( 's10.p-b3e2' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="opt"><div class="dsvc__top"><span class="num-label">09</span><span class="dsvc__tag"><?php blik_t( 's11.span-04bd' ); ?></span></div><h3><?php blik_t( 's11.h3-2729' ); ?></h3><p><?php blik_t( 's11.p-86b0' ); ?></p></article>
        </div>
      </section>

      <section class="dblock" id="process" data-toc-title="Как идёт проект">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'process.p-5133' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'process.h2-a9e0' ); ?></h2>
          <p data-in><?php blik_t( 'process.p-0f25' ); ?></p>
        </div>
        <ol class="dsteps" data-reveal>
          <li style="--i:0"><small>01</small><h3><?php blik_t( 'process.h3-d499' ); ?></h3><p><?php blik_t( 'process.p-fff1' ); ?></p><span class="res"><?php blik_t( 'process.span-dfea' ); ?></span></li>
          <li style="--i:1"><small>02</small><h3><?php blik_t( 'process.h3-48b4' ); ?></h3><p><?php blik_t( 'process.p-d732' ); ?></p><span class="res"><?php blik_t( 'process.span-58fe' ); ?></span></li>
          <li style="--i:2"><small>03</small><h3><?php blik_t( 'process.h3-5eca' ); ?></h3><p><?php blik_t( 'process.p-cad7' ); ?></p><span class="res"><?php blik_t( 'process.span-e747' ); ?></span></li>
          <li style="--i:3"><small>04</small><h3><?php blik_t( 'process.h3-c001' ); ?></h3><p><?php blik_t( 'process.p-8b72' ); ?></p><span class="res"><?php blik_t( 'process.span-9161' ); ?></span></li>
          <li style="--i:4"><small>05</small><h3><?php blik_t( 'process.h3-56cb' ); ?></h3><p><?php blik_t( 'process.p-9658' ); ?></p><span class="res"><?php blik_t( 'process.span-f359' ); ?></span></li>
        </ol>
      </section>

      <section class="dblock" id="why" data-toc-title="Почему ПКБ&nbsp;БЛИК+">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'why.p-da23' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'why.h2-4e19' ); ?></h2>
        </div>
        <div class="dwhy">
          <div class="dwhy__nums" data-stagger>
            <div data-in><b><span class="ph" title="Заглушка: число проектов автоматизации у инженеров команды"><?php blik_t( 'why.span-2002' ); ?></span></b><p><?php blik_t( 'why.p-a874' ); ?></p></div>
            <div data-in><b><span class="ph" title="Заглушка: средний опыт в промышленных проектах, лет"><?php blik_t( 'why.span-2002-2' ); ?></span></b><p><?php blik_t( 'why.p-99ce' ); ?></p></div>
          </div>
          <ul class="dwhy__list" data-stagger>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-5dfa' ); ?></h3><p><?php blik_t( 'why.p-7bc4' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-e79f' ); ?></h3><p><?php blik_t( 'why.p-172b' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-e272' ); ?></h3><p><?php blik_t( 'why.p-2080' ); ?></p></div></li>
          </ul>
        </div>
      </section>

      <section class="dblock" id="related" data-toc-title="Смежные направления">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'related.p-e924' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'related.h2-2288' ); ?></h2>
        </div>
        <div class="drel" data-stagger>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-electronics' ) ); ?>" data-spot data-in style="--beam: var(--c1)"><span class="drel__g"><?php blik_t( 'related.span-1699' ); ?></span><h3><?php blik_t( 'related.h3-3884' ); ?></h3><p><?php blik_t( 'related.p-1c2e' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-mes' ) ); ?>" data-spot data-in style="--beam: var(--c1)"><span class="drel__g"><?php blik_t( 'related.span-1699-2' ); ?></span><h3><?php blik_t( 'related.h3-68cd' ); ?></h3><p><?php blik_t( 'related.p-0093' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-analytics' ) ); ?>" data-spot data-in style="--beam: var(--c3)"><span class="drel__g"><?php blik_t( 'related.span-44e3' ); ?></span><h3><?php blik_t( 'related.h3-6cdd' ); ?></h3><p><?php blik_t( 'related.p-83ab' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-infrastructure' ) ); ?>" data-spot data-in style="--beam: var(--c4)"><span class="drel__g"><?php blik_t( 'related.span-4790' ); ?></span><h3><?php blik_t( 'related.h3-1b9e' ); ?></h3><p><?php blik_t( 'related.p-6500' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
        </div>
      </section>

      <section class="dblock" id="faq" data-toc-title="Частые вопросы">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'faq.p-6cf6' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'faq.h2-45c3' ); ?></h2>
        </div>
        <div class="acc" data-acc="single">
          <div class="acc__item is-open"><button class="acc__q" type="button"><?php blik_t( 'faq.button-c27e' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-050a' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-a1d7' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-3043' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-d2d6' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-a1b0' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-f560' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-b241' ); ?></p></div></div></div>
        </div>
      </section>

    </div>
    <aside class="toc" data-toc aria-label="Содержание страницы">
      <h4><?php blik_t( 's12.h4-5f2f' ); ?></h4>
      <div data-toc-links></div>
      <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-message="Промышленная автоматизация: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's12.button-7e37' ); ?></button>
    </aside>
  </div>
</div>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/direction.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/directions/industrial-automation.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
