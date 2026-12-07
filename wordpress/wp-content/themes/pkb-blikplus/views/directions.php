<?php /* Вид «directions» — из site/directions.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/directions.css' ) ); ?>">
</head>
<body data-page="directions">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">
  <!-- Шапка + призма: задача раскладывается на направления -->
  <section class="phero dhero" aria-labelledby="dh-t">
    <div class="dhero__head">
      <div>
        <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-01dd' ); ?></span></nav>
        <h1 class="h1" id="dh-t" data-split><?php blik_t( 'dh-t.h1-d517' ); ?></h1>
      </div>
      <div class="dhero__side">
        <p class="lead" data-in><?php blik_t( 'dh-t.p-4b71' ); ?></p>
        <div class="btns" data-in style="--i:2">
          <button class="btn" type="button" data-modal-open="contact" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'dh-t.button-7e37' ); ?></button>
          <a class="btn btn--glass" href="#together"><?php blik_t( 'dh-t.a-3151' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>
      </div>
    </div>

    <div class="prism" data-prism data-reveal>
      <svg class="prism__svg" aria-hidden="true" focusable="false">
        <defs>
          <linearGradient id="pz-src" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".55" stop-color="#fff" stop-opacity=".55"/><stop offset="1" stop-color="#fff" stop-opacity=".95"/></linearGradient>
          <linearGradient id="pz-face" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".16"/><stop offset=".5" stop-color="#fff" stop-opacity=".04"/><stop offset="1" stop-color="#b4f06a" stop-opacity=".08"/></linearGradient>
          <linearGradient id="pz-fan" x1="0" y1="0" x2="0" y2="1"><stop class="pz-s1" offset="0"/><stop class="pz-s2" offset=".36"/><stop class="pz-s3" offset=".66"/><stop class="pz-s4" offset="1"/></linearGradient>
          <linearGradient id="pz-w1" x1="0" x2="1"><stop class="pz-s1" offset="0"/><stop class="pz-s1 pz-s--end" offset="1"/></linearGradient>
          <linearGradient id="pz-w2" x1="0" x2="1"><stop class="pz-s2" offset="0"/><stop class="pz-s2 pz-s--end" offset="1"/></linearGradient>
          <linearGradient id="pz-w3" x1="0" x2="1"><stop class="pz-s3" offset="0"/><stop class="pz-s3 pz-s--end" offset="1"/></linearGradient>
          <linearGradient id="pz-w4" x1="0" x2="1"><stop class="pz-s4" offset="0"/><stop class="pz-s4 pz-s--end" offset="1"/></linearGradient>
          <linearGradient id="pz-glint" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".5"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>
          <filter id="pz-blur" x="-20%" y="-50%" width="140%" height="200%"><feGaussianBlur stdDeviation="7"/></filter>
          <clipPath id="pz-clip"><polygon class="pz-clipshape"/></clipPath>
        </defs>
        <g class="pz-dust"></g>
        <g class="pz-src">
          <path class="pz-src__glow" filter="url(#pz-blur)"/>
          <path class="pz-src__core" pathLength="1"/>
          <path class="pz-src__pulse" pathLength="100"/>
          <path class="pz-src__pulse pz-src__pulse--2" pathLength="100"/>
        </g>
        <g class="pz-beams">
          <g class="pz-beam" data-g="g1" style="--beam: var(--c1); --i:0"><polygon class="pz-wedge" fill="url(#pz-w1)"/><path class="pz-glow" filter="url(#pz-blur)"/><path class="pz-core" pathLength="1"/><path class="pz-pulse" pathLength="100"/></g>
          <g class="pz-beam" data-g="g2" style="--beam: var(--c2); --i:1"><polygon class="pz-wedge" fill="url(#pz-w2)"/><path class="pz-glow" filter="url(#pz-blur)"/><path class="pz-core" pathLength="1"/><path class="pz-pulse" pathLength="100"/></g>
          <g class="pz-beam" data-g="g3" style="--beam: var(--c3); --i:2"><polygon class="pz-wedge" fill="url(#pz-w3)"/><path class="pz-glow" filter="url(#pz-blur)"/><path class="pz-core" pathLength="1"/><path class="pz-pulse" pathLength="100"/></g>
          <g class="pz-beam" data-g="g4" style="--beam: var(--c4); --i:3"><polygon class="pz-wedge" fill="url(#pz-w4)"/><path class="pz-glow" filter="url(#pz-blur)"/><path class="pz-core" pathLength="1"/><path class="pz-pulse" pathLength="100"/></g>
        </g>
        <g class="pz-prism">
          <polygon class="pz-halo" filter="url(#pz-blur)"/>
          <polygon class="pz-body" fill="url(#pz-face)"/>
          <polygon class="pz-fan" fill="url(#pz-fan)"/>
          <path class="pz-facet"/>
          <g clip-path="url(#pz-clip)"><rect class="pz-glint" fill="url(#pz-glint)"/></g>
          <path class="pz-edge" pathLength="1"/>
          <g class="pz-spark-at"><path class="pz-spark" d="M0-12C.6-5.4 5.4-.6 12 0 5.4.6.6 5.4 0 12-.6 5.4-5.4.6-12 0-5.4-.6-.6-5.4 0-12Z"/></g>
        </g>
      </svg>

      <p class="prism__src"><?php blik_t( 'dh-t.p-0add' ); ?></p>
      <div class="prism__core"><p class="prism__cap"><?php blik_t( 'dh-t.p-aeb2' ); ?></p></div>
      <div class="prism__outs" role="group" aria-label="Группы направлений: показать направления группы">
        <button class="pout" type="button" data-g="g1" style="--beam: var(--c1); --i:0" aria-pressed="false"><i class="pout__port" aria-hidden="true"></i><span class="pout__n">01</span><span class="pout__t"><?php blik_t( 'dh-t.span-1699' ); ?></span><span class="pout__d"><?php blik_t( 'dh-t.span-f2ad' ); ?></span></button>
        <button class="pout" type="button" data-g="g2" style="--beam: var(--c2); --i:1" aria-pressed="false"><i class="pout__port" aria-hidden="true"></i><span class="pout__n">02</span><span class="pout__t"><?php blik_t( 'dh-t.span-2644' ); ?></span><span class="pout__d"><?php blik_t( 'dh-t.span-09bd' ); ?></span></button>
        <button class="pout" type="button" data-g="g3" style="--beam: var(--c3); --i:2" aria-pressed="false"><i class="pout__port" aria-hidden="true"></i><span class="pout__n">03</span><span class="pout__t"><?php blik_t( 'dh-t.span-44e3' ); ?></span><span class="pout__d"><?php blik_t( 'dh-t.span-cbc5' ); ?></span></button>
        <button class="pout" type="button" data-g="g4" style="--beam: var(--c4); --i:3" aria-pressed="false"><i class="pout__port" aria-hidden="true"></i><span class="pout__n">04</span><span class="pout__t"><?php blik_t( 'dh-t.span-4790' ); ?></span><span class="pout__d"><?php blik_t( 'dh-t.span-a4ed' ); ?></span></button>
      </div>
    </div>
  </section>

  <!-- Все направления: фильтр по группам и строки -->
  <section class="sec wrap dlist" id="list" aria-labelledby="list-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'list.p-1b8e' ); ?></p>
        <h2 class="h2" id="list-t" data-split><?php blik_t( 'list.h2-1404' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'list.p-9fd6' ); ?></p>
    </div>

    <div class="dfilter" data-in>
      <svg class="mprism" viewBox="0 0 88 48" aria-hidden="true" focusable="false">
        <path class="mprism__in" d="M0 26H33"/>
        <path class="mprism__ray" data-g="g1" style="--beam: var(--c1)" d="M50 22L88 4"/>
        <path class="mprism__ray" data-g="g2" style="--beam: var(--c2)" d="M51 25L88 18"/>
        <path class="mprism__ray" data-g="g3" style="--beam: var(--c3)" d="M52 28L88 31"/>
        <path class="mprism__ray" data-g="g4" style="--beam: var(--c4)" d="M53 31L88 44"/>
        <path class="mprism__tri" d="M44 8L58 38H30Z"/>
      </svg>
      <div class="chips" role="group" aria-label="Показать направления группы">
        <button class="chip" type="button" data-f="all" aria-pressed="true"><?php blik_t( 'list.button-a050' ); ?></button>
        <button class="chip" type="button" data-f="g1" style="--beam: var(--c1)" aria-pressed="false"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'list.button-2fdc' ); ?></button>
        <button class="chip" type="button" data-f="g2" style="--beam: var(--c2)" aria-pressed="false"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'list.button-2692' ); ?></button>
        <button class="chip" type="button" data-f="g3" style="--beam: var(--c3)" aria-pressed="false"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'list.button-555b' ); ?></button>
        <button class="chip" type="button" data-f="g4" style="--beam: var(--c4)" aria-pressed="false"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'list.button-4ec5' ); ?></button>
      </div>
      <p class="dfilter__count" aria-live="polite"><?php blik_t( 'list.p-6ded' ); ?></p>
    </div>

    <div class="rows drows" data-rows>
      <a class="row" href="<?php echo esc_url( blik_url( 'direction-electronics' ) ); ?>" data-g="g1" style="--beam: var(--c1)">
        <span class="row__n">01</span>
        <div class="row__t"><small><?php blik_t( 'list.small-1699' ); ?></small><h3><?php blik_t( 'list.h3-3884' ); ?></h3></div>
        <p><?php blik_t( 'list.p-e315' ); ?></p>
        <span class="arrow" aria-hidden="true"><svg class="ico"><use href="#i-arrow-ur"/></svg></span>
      </a>
      <a class="row" href="<?php echo esc_url( blik_url( 'direction-industrial-automation' ) ); ?>" data-g="g1" style="--beam: var(--c1)">
        <span class="row__n">02</span>
        <div class="row__t"><small><?php blik_t( 'list.small-1699-2' ); ?></small><h3><?php blik_t( 'list.h3-16fc' ); ?></h3></div>
        <p><?php blik_t( 'list.p-43b1' ); ?></p>
        <span class="arrow" aria-hidden="true"><svg class="ico"><use href="#i-arrow-ur"/></svg></span>
      </a>
      <a class="row" href="<?php echo esc_url( blik_url( 'direction-mes' ) ); ?>" data-g="g1" style="--beam: var(--c1)">
        <span class="row__n">03</span>
        <div class="row__t"><small><?php blik_t( 'list.small-1699-3' ); ?></small><h3><?php blik_t( 'list.h3-68cd' ); ?></h3></div>
        <p><?php blik_t( 'list.p-c4d4' ); ?></p>
        <span class="arrow" aria-hidden="true"><svg class="ico"><use href="#i-arrow-ur"/></svg></span>
      </a>
      <a class="row" href="<?php echo esc_url( blik_url( 'direction-consulting' ) ); ?>" data-g="g2" style="--beam: var(--c2)">
        <span class="row__n">04</span>
        <div class="row__t"><small><?php blik_t( 'list.small-2644' ); ?></small><h3><?php blik_t( 'list.h3-f555' ); ?></h3></div>
        <p><?php blik_t( 'list.p-d890' ); ?></p>
        <span class="arrow" aria-hidden="true"><svg class="ico"><use href="#i-arrow-ur"/></svg></span>
      </a>
      <a class="row" href="<?php echo esc_url( blik_url( 'direction-business-apps' ) ); ?>" data-g="g2" style="--beam: var(--c2)">
        <span class="row__n">05</span>
        <div class="row__t"><small><?php blik_t( 'list.small-2644-2' ); ?></small><h3><?php blik_t( 'list.h3-9256' ); ?></h3></div>
        <p><?php blik_t( 'list.p-4073' ); ?></p>
        <span class="arrow" aria-hidden="true"><svg class="ico"><use href="#i-arrow-ur"/></svg></span>
      </a>
      <a class="row" href="<?php echo esc_url( blik_url( 'direction-custom-development' ) ); ?>" data-g="g2" style="--beam: var(--c2)">
        <span class="row__n">06</span>
        <div class="row__t"><small><?php blik_t( 'list.small-2644-3' ); ?></small><h3><?php blik_t( 'list.h3-5889' ); ?></h3></div>
        <p><?php blik_t( 'list.p-74af' ); ?></p>
        <span class="arrow" aria-hidden="true"><svg class="ico"><use href="#i-arrow-ur"/></svg></span>
      </a>
      <a class="row" href="<?php echo esc_url( blik_url( 'direction-analytics' ) ); ?>" data-g="g3" style="--beam: var(--c3)">
        <span class="row__n">07</span>
        <div class="row__t"><small><?php blik_t( 'list.small-44e3' ); ?></small><h3><?php blik_t( 'list.h3-a7c9' ); ?></h3></div>
        <p><?php blik_t( 'list.p-b41d' ); ?></p>
        <span class="arrow" aria-hidden="true"><svg class="ico"><use href="#i-arrow-ur"/></svg></span>
      </a>
      <a class="row" href="<?php echo esc_url( blik_url( 'direction-ai' ) ); ?>" data-g="g3" style="--beam: var(--c3)">
        <span class="row__n">08</span>
        <div class="row__t"><small><?php blik_t( 'list.small-44e3-2' ); ?></small><h3><?php blik_t( 'list.h3-1aa5' ); ?></h3></div>
        <p><?php blik_t( 'list.p-651c' ); ?></p>
        <span class="arrow" aria-hidden="true"><svg class="ico"><use href="#i-arrow-ur"/></svg></span>
      </a>
      <a class="row" href="<?php echo esc_url( blik_url( 'direction-infrastructure' ) ); ?>" data-g="g4" style="--beam: var(--c4)">
        <span class="row__n">09</span>
        <div class="row__t"><small><?php blik_t( 'list.small-4790' ); ?></small><h3><?php blik_t( 'list.h3-1b9e' ); ?></h3></div>
        <p><?php blik_t( 'list.p-18fc' ); ?></p>
        <span class="arrow" aria-hidden="true"><svg class="ico"><use href="#i-arrow-ur"/></svg></span>
      </a>
      <a class="row" href="<?php echo esc_url( blik_url( 'direction-security' ) ); ?>" data-g="g4" style="--beam: var(--c4)">
        <span class="row__n">10</span>
        <div class="row__t"><small><?php blik_t( 'list.small-4790-2' ); ?></small><h3><?php blik_t( 'list.h3-34b5' ); ?></h3></div>
        <p><?php blik_t( 'list.p-07bd' ); ?></p>
        <span class="arrow" aria-hidden="true"><svg class="ico"><use href="#i-arrow-ur"/></svg></span>
      </a>
    </div>
  </section>

  <!-- Как направления работают вместе: лестница данных на основании -->
  <section class="sec sec--alt wrap" id="together" aria-labelledby="tg-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'together.p-abb3' ); ?></p>
        <h2 class="h2" id="tg-t" data-sweep><?php blik_t( 'together.h2-1891' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'together.p-062f' ); ?></p>
    </div>

    <div class="flow" data-flow data-reveal>
      <a class="flow__plan" href="<?php echo esc_url( blik_url( 'direction-consulting' ) ); ?>" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><b><?php blik_t( 'together.b-3efd' ); ?></b><span><?php blik_t( 'together.span-1df3' ); ?></span></a>
      <svg class="flow__svg" aria-hidden="true" focusable="false">
        <path class="flow__cmd"/>
        <path class="flow__cmdpulse" pathLength="100"/>
        <path class="flow__glow"/>
        <path class="flow__line" pathLength="1"/>
        <path class="flow__pulse" pathLength="100"/>
        <path class="flow__pulse flow__pulse--2" pathLength="100"/>
      </svg>
      <p class="flow__cmdlabel" aria-hidden="true">задания и&nbsp;команды&nbsp;— обратно на&nbsp;линию</p>
      <ol class="flow__steps">
        <li class="fstep" style="--i:0; --beam: var(--c1)"><span class="fstep__dot"></span><div class="fstep__body"><small>01</small><h3><?php blik_t( 'together.h3-9c81' ); ?></h3><p><?php blik_t( 'together.p-1343' ); ?></p><a class="ftag" href="<?php echo esc_url( blik_url( 'direction-electronics' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'together.a-e55d' ); ?></a></div></li>
        <li class="fstep" style="--i:1; --beam: var(--c1)"><span class="fstep__dot"></span><div class="fstep__body"><small>02</small><h3><?php blik_t( 'together.h3-4aca' ); ?></h3><p><?php blik_t( 'together.p-9bc6' ); ?></p><a class="ftag" href="<?php echo esc_url( blik_url( 'direction-industrial-automation' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'together.a-279f' ); ?></a></div></li>
        <li class="fstep" style="--i:2; --beam: var(--c1)"><span class="fstep__dot"></span><div class="fstep__body"><small>03</small><h3><?php blik_t( 'together.h3-b912' ); ?></h3><p><?php blik_t( 'together.p-db15' ); ?></p><a class="ftag" href="<?php echo esc_url( blik_url( 'direction-mes' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'together.a-b912' ); ?></a></div></li>
        <li class="fstep" style="--i:3; --beam: var(--c2)"><span class="fstep__dot"></span><div class="fstep__body"><small>04</small><h3><?php blik_t( 'together.h3-e2ad' ); ?></h3><p><?php blik_t( 'together.p-d809' ); ?></p><a class="ftag" href="<?php echo esc_url( blik_url( 'direction-business-apps' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'together.a-e2ad' ); ?></a><a class="ftag" href="<?php echo esc_url( blik_url( 'direction-custom-development' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'together.a-7387' ); ?></a></div></li>
        <li class="fstep" style="--i:4; --beam: var(--c3)"><span class="fstep__dot"></span><div class="fstep__body"><small>05</small><h3><?php blik_t( 'together.h3-f8ff' ); ?></h3><p><?php blik_t( 'together.p-5e1c' ); ?></p><a class="ftag" href="<?php echo esc_url( blik_url( 'direction-analytics' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'together.a-f8ff' ); ?></a></div></li>
        <li class="fstep" style="--i:5; --beam: var(--c3)"><span class="fstep__dot"></span><div class="fstep__body"><small>06</small><h3><?php blik_t( 'together.h3-964b' ); ?></h3><p><?php blik_t( 'together.p-5e80' ); ?></p><a class="ftag" href="<?php echo esc_url( blik_url( 'direction-ai' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'together.a-964b' ); ?></a></div></li>
      </ol>
      <div class="flow__base">
        <a class="fbase" href="<?php echo esc_url( blik_url( 'direction-infrastructure' ) ); ?>" style="--beam: var(--c4)"><small><?php blik_t( 'together.small-481d' ); ?></small><b><?php blik_t( 'together.b-1b9e' ); ?></b><span><?php blik_t( 'together.span-d1aa' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        <a class="fbase" href="<?php echo esc_url( blik_url( 'direction-security' ) ); ?>" style="--beam: var(--c4)"><small><?php blik_t( 'together.small-481d-2' ); ?></small><b><?php blik_t( 'together.b-34b5' ); ?></b><span><?php blik_t( 'together.span-a87f' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>
    </div>
    <div class="dlegend" aria-hidden="true"><span>Данные</span><span>Управление</span><span>План и&nbsp;основание</span></div>
  </section>

  <!-- С чего начать: три частых запроса -->
  <section class="sec wrap" id="start" aria-labelledby="st-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'start.p-5eb2' ); ?></p>
        <h2 class="h2" id="st-t" data-split><?php blik_t( 'start.h2-c5c8' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'start.p-8790' ); ?></p>
    </div>

    <div class="pick" data-pick data-in>
      <div class="pick__list" role="tablist" aria-orientation="vertical" aria-label="Частые запросы">
        <button class="pick__q" type="button" role="tab" id="pk-1" aria-controls="pp-1" aria-selected="true" style="--a: var(--c3); --b: var(--c1)"><small><?php blik_t( 'start.small-440f' ); ?></small><span><?php blik_t( 'start.span-f1ca' ); ?></span><i aria-hidden="true"></i></button>
        <button class="pick__q" type="button" role="tab" id="pk-2" aria-controls="pp-2" aria-selected="false" tabindex="-1" style="--a: var(--c1); --b: var(--c2)"><small><?php blik_t( 'start.small-6dd2' ); ?></small><span><?php blik_t( 'start.span-1202' ); ?></span><i aria-hidden="true"></i></button>
        <button class="pick__q" type="button" role="tab" id="pk-3" aria-controls="pp-3" aria-selected="false" tabindex="-1" style="--a: var(--c4); --b: var(--c4)"><small><?php blik_t( 'start.small-083f' ); ?></small><span><?php blik_t( 'start.span-e344' ); ?></span><i aria-hidden="true"></i></button>
      </div>

      <div class="pick__panels">
        <div class="pp" role="tabpanel" id="pp-1" aria-labelledby="pk-1" style="--a: var(--c3); --b: var(--c1)">
          <div class="pp__art">
            <svg viewBox="0 0 600 220" preserveAspectRatio="none" aria-hidden="true" focusable="false">
              <path class="pp__a" pathLength="1" d="M0 40C190 40 250 110 400 110"/>
              <path class="pp__b" pathLength="1" d="M0 180C190 180 250 110 400 110"/>
              <path class="pp__out" pathLength="1" d="M400 110H600"/>
              <path class="pp__pa" pathLength="100" d="M0 40C190 40 250 110 400 110H600"/>
              <path class="pp__pb" pathLength="100" d="M0 180C190 180 250 110 400 110H600"/>
            </svg>
            <svg class="pp__star" viewBox="-12 -12 24 24" aria-hidden="true"><path d="M0-12C.6-5.4 5.4-.6 12 0 5.4.6.6 5.4 0 12-.6 5.4-5.4.6-12 0-5.4-.6-.6-5.4 0-12Z"/></svg>
            <a class="pp__la" href="<?php echo esc_url( blik_url( 'direction-analytics' ) ); ?>"><?php blik_t( 'start.a-f8ff' ); ?></a>
            <a class="pp__lb" href="<?php echo esc_url( blik_url( 'direction-mes' ) ); ?>"><?php blik_t( 'start.a-b912' ); ?></a>
            <p class="pp__res"><?php blik_t( 'start.p-8436' ); ?></p>
          </div>
          <p class="pp__text"><?php blik_t( 'start.p-a2b8' ); ?></p>
          <div class="pp__foot"><button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-message="На складе и в цеху разные цифры — хотим понять, где расходятся данные."><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'start.button-affb' ); ?></button><a class="more" href="<?php echo esc_url( blik_url( 'direction-analytics' ) ); ?>"><span><?php blik_t( 'start.span-5761' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></div>
        </div>
        <div class="pp" role="tabpanel" id="pp-2" aria-labelledby="pk-2" style="--a: var(--c1); --b: var(--c2)" hidden>
          <div class="pp__art">
            <svg viewBox="0 0 600 220" preserveAspectRatio="none" aria-hidden="true" focusable="false">
              <path class="pp__a" pathLength="1" d="M0 40C190 40 250 110 400 110"/>
              <path class="pp__b" pathLength="1" d="M0 180C190 180 250 110 400 110"/>
              <path class="pp__out" pathLength="1" d="M400 110H600"/>
              <path class="pp__pa" pathLength="100" d="M0 40C190 40 250 110 400 110H600"/>
              <path class="pp__pb" pathLength="100" d="M0 180C190 180 250 110 400 110H600"/>
            </svg>
            <svg class="pp__star" viewBox="-12 -12 24 24" aria-hidden="true"><path d="M0-12C.6-5.4 5.4-.6 12 0 5.4.6.6 5.4 0 12-.6 5.4-5.4.6-12 0-5.4-.6-.6-5.4 0-12Z"/></svg>
            <a class="pp__la" href="<?php echo esc_url( blik_url( 'direction-electronics' ) ); ?>"><?php blik_t( 'start.a-e55d' ); ?></a>
            <a class="pp__lb" href="<?php echo esc_url( blik_url( 'direction-custom-development' ) ); ?>"><?php blik_t( 'start.a-d68a' ); ?></a>
            <p class="pp__res"><?php blik_t( 'start.p-b645' ); ?></p>
          </div>
          <p class="pp__text"><?php blik_t( 'start.p-a3e3' ); ?></p>
          <div class="pp__foot"><button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-message="Нужно своё устройство: плата, прошивка и приложение к нему."><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'start.button-affb-2' ); ?></button><a class="more" href="<?php echo esc_url( blik_url( 'direction-electronics' ) ); ?>"><span><?php blik_t( 'start.span-e75a' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></div>
        </div>
        <div class="pp" role="tabpanel" id="pp-3" aria-labelledby="pk-3" style="--a: var(--c4); --b: var(--c4)" hidden>
          <div class="pp__art">
            <svg viewBox="0 0 600 220" preserveAspectRatio="none" aria-hidden="true" focusable="false">
              <path class="pp__a" pathLength="1" d="M0 40C190 40 250 110 400 110"/>
              <path class="pp__b" pathLength="1" d="M0 180C190 180 250 110 400 110"/>
              <path class="pp__out" pathLength="1" d="M400 110H600"/>
              <path class="pp__pa" pathLength="100" d="M0 40C190 40 250 110 400 110H600"/>
              <path class="pp__pb" pathLength="100" d="M0 180C190 180 250 110 400 110H600"/>
            </svg>
            <svg class="pp__star" viewBox="-12 -12 24 24" aria-hidden="true"><path d="M0-12C.6-5.4 5.4-.6 12 0 5.4.6.6 5.4 0 12-.6 5.4-5.4.6-12 0-5.4-.6-.6-5.4 0-12Z"/></svg>
            <a class="pp__la" href="<?php echo esc_url( blik_url( 'direction-infrastructure' ) ); ?>"><?php blik_t( 'start.a-1b9e' ); ?></a>
            <a class="pp__lb" href="<?php echo esc_url( blik_url( 'direction-security' ) ); ?>"><?php blik_t( 'start.a-d4fa' ); ?></a>
            <p class="pp__res"><?php blik_t( 'start.p-3d4d' ); ?></p>
          </div>
          <p class="pp__text"><?php blik_t( 'start.p-c03a' ); ?></p>
          <div class="pp__foot"><button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-message="Боимся потерять данные: нужны резервные копии с проверкой восстановления и права доступа по ролям."><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'start.button-affb-3' ); ?></button><a class="more" href="<?php echo esc_url( blik_url( 'direction-infrastructure' ) ); ?>"><span><?php blik_t( 'start.span-1ee6' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></div>
        </div>
      </div>
    </div>
  </section>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/directions.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
