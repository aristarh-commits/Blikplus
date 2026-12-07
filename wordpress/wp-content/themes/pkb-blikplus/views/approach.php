<?php /* Вид «approach» — из site/approach.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/approach.css' ) ); ?>">
</head>
<body data-page="approach">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">

  <!-- Шапка: траектория проекта к запуску -->
  <section class="phero" aria-labelledby="ap-t">
    <div class="phero__grid">
      <div class="phero__text">
        <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-7341' ); ?></span></nav>
        <h1 class="h1" id="ap-t" data-split><?php blik_t( 'ap-t.h1-02f4' ); ?></h1>
        <p class="lead" data-in style="--i:4"><?php blik_t( 'ap-t.p-177f' ); ?></p>
        <div class="btns" data-in style="--i:6">
          <button class="btn" type="button" data-modal-open="contact" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'ap-t.button-7e37' ); ?></button>
          <a class="btn btn--glass" href="#stages"><?php blik_t( 'ap-t.a-0bc3' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>
      </div>
      <div class="phero__art" data-reveal>
        <svg class="lift" viewBox="0 0 560 480" aria-hidden="true">
          <defs>
            <linearGradient id="liftG" gradientUnits="userSpaceOnUse" x1="30" y1="0" x2="540" y2="0"><stop offset="0" stop-color="#61b239" stop-opacity=".2"/><stop offset=".62" stop-color="#b4f06a"/><stop offset="1" stop-color="#fff"/></linearGradient>
            <radialGradient id="liftHalo"><stop offset="0" stop-color="#b4f06a" stop-opacity=".45"/><stop offset=".5" stop-color="#61b239" stop-opacity=".12"/><stop offset="1" stop-color="#61b239" stop-opacity="0"/></radialGradient>
            <radialGradient id="liftFade" cx=".55" cy=".5" r=".6"><stop offset=".4" stop-color="#fff"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
            <mask id="liftMask"><rect width="560" height="480" fill="url(#liftFade)"/></mask>
          </defs>
          <g class="lift__grid" mask="url(#liftMask)">
            <path d="M0 65H560M0 125H560M0 185H560M0 245H560M0 305H560M0 365H560M0 425H560M70 0V480M150 0V480M230 0V480M310 0V480M390 0V480M470 0V480M550 0V480"/>
          </g>
          <circle class="lift__halo" cx="380" cy="125" r="110" fill="url(#liftHalo)"/>
          <path class="lift__base" d="M30 445C55 432 80 410 100 395C140 365 155 338 190 310C228 280 250 252 280 215C310 178 330 128 380 125H430L438 111L446 139L454 116L462 125H530"/>
          <path class="lift__glow draw" pathLength="1" d="M30 445C55 432 80 410 100 395C140 365 155 338 190 310C228 280 250 252 280 215C310 178 330 128 380 125H430L438 111L446 139L454 116L462 125H530"/>
          <path class="pulse lift__pulse" pathLength="100" d="M30 445C55 432 80 410 100 395C140 365 155 338 190 310C228 280 250 252 280 215C310 178 330 128 380 125H430L438 111L446 139L454 116L462 125H530"/>
          <circle class="lift__n" style="--i:1" cx="100" cy="395" r="6"/>
          <circle class="lift__n" style="--i:2" cx="190" cy="310" r="6"/>
          <circle class="lift__n" style="--i:3" cx="280" cy="215" r="6"/>
          <circle class="lift__n" style="--i:5" cx="530" cy="125" r="6"/>
          <g transform="translate(380 125)"><path class="lift__spark" d="M0 -26C1.4 -10.8 10.8 -1.4 26 0 10.8 1.4 1.4 10.8 0 26 -1.4 10.8 -10.8 1.4 -26 0 -10.8 -1.4 -1.4 -10.8 0 -26Z"/></g>
          <g class="lift__t">
            <text style="--i:1" x="114" y="418"><tspan class="lift__k">01</tspan> обследование</text>
            <text style="--i:2" x="204" y="333"><tspan class="lift__k">02</tspan> проект</text>
            <text style="--i:3" x="294" y="238"><tspan class="lift__k">03</tspan> стенд</text>
            <text style="--i:4" x="380" y="82" text-anchor="middle"><tspan class="lift__k">04</tspan> запуск</text>
            <text style="--i:5" x="530" y="160" text-anchor="end"><tspan class="lift__k">05</tspan> сопровождение</text>
          </g>
        </svg>
      </div>
    </div>
    <div class="phero__foot" data-in="fade" style="--i:8">
      <div><?php blik_t( 'ap-t.div-e9f5' ); ?></div>
      <div><?php blik_t( 'ap-t.div-b310' ); ?></div>
      <div><?php blik_t( 'ap-t.div-e8ba' ); ?></div>
    </div>
  </section>

  <!-- Фирменная сцена: этапы едут по горизонтали при прокрутке -->
  <section class="tl" id="stages" aria-labelledby="tl-t" data-tl>
    <div class="tl__pin">
      <div class="tl__head wrap">
        <div>
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'stages.p-fbd1' ); ?></p>
          <h2 class="h2" id="tl-t" data-split><?php blik_t( 'stages.h2-7707' ); ?></h2>
        </div>
        <div class="tl__meta" aria-hidden="true">
          <p class="tl__count"><b data-tl-num>01</b><span>/&nbsp;05</span></p>
          <p class="tl__hint">Листайте&nbsp;— этапы идут по&nbsp;порядку</p>
        </div>
      </div>

      <div class="tl__view">
        <div class="tl__track" data-tl-track>
          <div class="tl__line" aria-hidden="true"><i data-tl-fill></i></div>
          <span class="tl__cursor" aria-hidden="true" data-tl-cursor><i></i></span>
          <div class="tl__edge tl__edge--start">
            <div class="tl__top"><div><small><?php blik_t( 'stages.small-c70e' ); ?></small><h3><?php blik_t( 'stages.h3-ca87' ); ?></h3></div></div>
            <p><?php blik_t( 'stages.p-9c9f' ); ?></p>
          </div>
          <div class="tl__edge tl__edge--end">
            <svg class="tl__fin" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C12.6 6.6 17.4 11.4 24 12 17.4 12.6 12.6 17.4 12 24 11.4 17.4 6.6 12.6 0 12 6.6 11.4 11.4 6.6 12 0Z"/></svg>
            <p><?php blik_t( 'stages.p-9ec7' ); ?></p>
            <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'stages.button-7e37' ); ?></button>
          </div>
          <ol class="path tl__list" data-progress>
            <li class="step tl__st">
              <div class="tl__top">
                <div><small><?php blik_t( 'stages.small-47b5' ); ?></small><h3><?php blik_t( 'stages.h3-d499' ); ?></h3></div>
                <span class="tl__n" aria-hidden="true">01</span>
              </div>
              <i class="tl__node" aria-hidden="true"></i>
              <div class="tl__card">
                <p class="tl__do"><?php blik_t( 'stages.p-b1a2' ); ?></p>
                <div class="tl__out">
                  <svg class="tl__glyph" viewBox="0 0 120 72" aria-hidden="true">
                    <path class="gl-w draw" pathLength="1" d="M14 36L44 14L80 28L106 52M14 36L44 58L80 28M44 14V58"/>
                    <path class="gl-l draw" pathLength="1" style="--i:2" d="M44 58L80 28"/>
                    <circle class="gl-n" cx="14" cy="36" r="4"/><circle class="gl-n" cx="44" cy="14" r="4"/><circle class="gl-n" cx="44" cy="58" r="4"/><circle class="gl-n gl-n--on" cx="80" cy="28" r="5"/><circle class="gl-n" cx="106" cy="52" r="4"/>
                  </svg>
                  <div><b><?php blik_t( 'stages.b-7f8e' ); ?></b><span><?php blik_t( 'stages.span-f76d' ); ?></span></div>
                </div>
                <p class="tl__time"><?php blik_t( 'stages.p-dadc' ); ?></p>
              </div>
            </li>
            <li class="step tl__st">
              <div class="tl__top">
                <div><small><?php blik_t( 'stages.small-7b83' ); ?></small><h3><?php blik_t( 'stages.h3-48b4' ); ?></h3></div>
                <span class="tl__n" aria-hidden="true">02</span>
              </div>
              <i class="tl__node" aria-hidden="true"></i>
              <div class="tl__card">
                <p class="tl__do"><?php blik_t( 'stages.p-f6f3' ); ?></p>
                <div class="tl__out">
                  <svg class="tl__glyph" viewBox="0 0 120 72" aria-hidden="true">
                    <path class="gl-w draw" pathLength="1" d="M14 6H46L56 16V66H14ZM46 6V16H56M22 28H48M22 38H48M22 48H40"/>
                    <path class="gl-l draw" pathLength="1" style="--i:2" d="M70 22H84V36H70ZM96 22H110V36H96ZM83 52H97V66H83ZM84 29H96M77 36V44H90V52M103 36V44H90"/>
                  </svg>
                  <div><b><?php blik_t( 'stages.b-7f8e-2' ); ?></b><span><?php blik_t( 'stages.span-88dd' ); ?></span></div>
                </div>
                <p class="tl__time"><?php blik_t( 'stages.p-dadc-2' ); ?></p>
              </div>
            </li>
            <li class="step tl__st">
              <div class="tl__top">
                <div><small><?php blik_t( 'stages.small-1eaa' ); ?></small><h3><?php blik_t( 'stages.h3-5eca' ); ?></h3></div>
                <span class="tl__n" aria-hidden="true">03</span>
              </div>
              <i class="tl__node" aria-hidden="true"></i>
              <div class="tl__card">
                <p class="tl__do"><?php blik_t( 'stages.p-93c6' ); ?></p>
                <div class="tl__out">
                  <svg class="tl__glyph" viewBox="0 0 120 72" aria-hidden="true">
                    <path class="gl-w draw" pathLength="1" d="M6 24H30V48H6ZM48 24H72V48H48ZM90 24H114V48H90ZM30 36H48M72 36H90M12 54V62M24 54V62M96 54V62M108 54V62"/>
                    <path class="gl-pulse" pathLength="100" d="M18 36H102"/>
                    <circle class="gl-n gl-n--on" cx="60" cy="36" r="4"/>
                  </svg>
                  <div><b><?php blik_t( 'stages.b-7f8e-3' ); ?></b><span><?php blik_t( 'stages.span-4a1a' ); ?></span></div>
                </div>
                <p class="tl__time"><?php blik_t( 'stages.p-dadc-3' ); ?></p>
              </div>
            </li>
            <li class="step tl__st">
              <div class="tl__top">
                <div><small><?php blik_t( 'stages.small-a689' ); ?></small><h3><?php blik_t( 'stages.h3-c001' ); ?></h3></div>
                <span class="tl__n" aria-hidden="true">04</span>
              </div>
              <i class="tl__node" aria-hidden="true"></i>
              <div class="tl__card">
                <p class="tl__do"><?php blik_t( 'stages.p-fd72' ); ?></p>
                <div class="tl__out">
                  <svg class="tl__glyph" viewBox="0 0 120 72" aria-hidden="true">
                    <rect class="gl-sw" x="8" y="26" width="40" height="22" rx="11"/>
                    <circle class="gl-knob" cx="19" cy="37" r="7"/>
                    <path class="gl-l draw" pathLength="1" style="--i:2" d="M48 37H66C82 37 84 16 100 16"/>
                    <g transform="translate(104 16)"><path class="gl-star" d="M0 -12C.7 -5 5 -.7 12 0 5 .7 .7 5 0 12 -.7 5 -5 .7 -12 0 -5 -.7 -.7 -5 0 -12Z"/></g>
                  </svg>
                  <div><b><?php blik_t( 'stages.b-7f8e-4' ); ?></b><span><?php blik_t( 'stages.span-df18' ); ?></span></div>
                </div>
                <p class="tl__time"><?php blik_t( 'stages.p-8701' ); ?></p>
              </div>
            </li>
            <li class="step tl__st">
              <div class="tl__top">
                <div><small><?php blik_t( 'stages.small-8dd5' ); ?></small><h3><?php blik_t( 'stages.h3-f013' ); ?></h3></div>
                <span class="tl__n" aria-hidden="true">05</span>
              </div>
              <i class="tl__node" aria-hidden="true"></i>
              <div class="tl__card">
                <p class="tl__do"><?php blik_t( 'stages.p-c0d0' ); ?></p>
                <div class="tl__out">
                  <svg class="tl__glyph" viewBox="0 0 120 72" aria-hidden="true">
                    <path class="gl-w draw" pathLength="1" d="M4 62H116M4 10V62"/>
                    <path class="gl-l draw" pathLength="1" style="--i:1" d="M8 42H36L44 28L52 54L60 22L68 42H114"/>
                    <path class="gl-pulse" pathLength="100" d="M8 42H36L44 28L52 54L60 22L68 42H114"/>
                  </svg>
                  <div><b><?php blik_t( 'stages.b-7f8e-5' ); ?></b><span><?php blik_t( 'stages.span-5014' ); ?></span></div>
                </div>
                <p class="tl__time"><?php blik_t( 'stages.p-db65' ); ?></p>
              </div>
            </li>
          </ol>
        </div>
      </div>

      <div class="tl__map wrap" role="group" aria-label="Перейти к этапу">
        <span class="tl__rail" aria-hidden="true"><i data-tl-map></i></span>
        <button type="button" data-tl-go="0"><i aria-hidden="true"></i><span><?php blik_t( 'stages.span-d499' ); ?></span></button>
        <button type="button" data-tl-go="1"><i aria-hidden="true"></i><span><?php blik_t( 'stages.span-48b4' ); ?></span></button>
        <button type="button" data-tl-go="2"><i aria-hidden="true"></i><span><?php blik_t( 'stages.span-5eca' ); ?></span></button>
        <button type="button" data-tl-go="3"><i aria-hidden="true"></i><span><?php blik_t( 'stages.span-c001' ); ?></span></button>
        <button type="button" data-tl-go="4"><i aria-hidden="true"></i><span><?php blik_t( 'stages.span-f013' ); ?></span></button>
      </div>
    </div>
  </section>

  <!-- Три формата: переключатель и световая схема ответственности -->
  <section class="sec wrap" id="formats" aria-labelledby="fm-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'formats.p-c5ef' ); ?></p>
        <h2 class="h2" id="fm-t" data-split><?php blik_t( 'formats.h2-6ad5' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'formats.p-a8d7' ); ?></p>
    </div>

    <div class="fmtb" data-fmt>
      <div class="fmtb__tabs" role="tablist" aria-label="Формат работы" aria-orientation="vertical" data-stagger>
        <button class="fmtb__tab" type="button" role="tab" id="ft-task" aria-controls="fp-task" aria-selected="true" data-fmt-key="task" data-in>
          <span class="fmtb__n">01</span><b><?php blik_t( 'formats.b-e198' ); ?></b><span class="fmtb__q"><?php blik_t( 'formats.span-1bd2' ); ?></span>
        </button>
        <button class="fmtb__tab" type="button" role="tab" id="ft-complex" aria-controls="fp-complex" aria-selected="false" tabindex="-1" data-fmt-key="complex" data-in>
          <span class="fmtb__n">02</span><b><?php blik_t( 'formats.b-6144' ); ?></b><span class="fmtb__q"><?php blik_t( 'formats.span-9798' ); ?></span>
        </button>
        <button class="fmtb__tab" type="button" role="tab" id="ft-partner" aria-controls="fp-partner" aria-selected="false" tabindex="-1" data-fmt-key="partner" data-in>
          <span class="fmtb__n">03</span><b><?php blik_t( 'formats.b-1516' ); ?></b><span class="fmtb__q"><?php blik_t( 'formats.span-0647' ); ?></span>
        </button>
      </div>

      <div class="fmtb__board glass" data-in data-spot>
        <div class="fmtb__map" data-fmt-map>
          <svg class="fmtb__svg" aria-hidden="true" data-fmt-svg></svg>
        </div>
        <div class="fmtb__legend" aria-hidden="true">
          <span class="lg lg--b">Ведёт ПКБ&nbsp;БЛИК+</span><span class="lg lg--j">Вместе</span><span class="lg lg--y">Ваша команда</span>
          <em>Пример раскладки&nbsp;— точную фиксируем в&nbsp;проекте</em>
        </div>
        <div class="fmtb__panels">
          <div role="tabpanel" id="fp-task" aria-labelledby="ft-task" tabindex="0">
            <p class="sr-only"><?php blik_t( 'formats.p-0cb9' ); ?></p>
            <div class="fmtb__fit"><b><?php blik_t( 'formats.b-cad7' ); ?></b><p><?php blik_t( 'formats.p-129b' ); ?></p></div>
            <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'formats.button-7e37' ); ?></button>
          </div>
          <div role="tabpanel" id="fp-complex" aria-labelledby="ft-complex" tabindex="0" hidden>
            <p class="sr-only"><?php blik_t( 'formats.p-0681' ); ?></p>
            <div class="fmtb__fit"><b><?php blik_t( 'formats.b-cad7-2' ); ?></b><p><?php blik_t( 'formats.p-c98b' ); ?></p></div>
            <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="complex"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'formats.button-0407' ); ?></button>
          </div>
          <div role="tabpanel" id="fp-partner" aria-labelledby="ft-partner" tabindex="0" hidden>
            <p class="sr-only"><?php blik_t( 'formats.p-41a8' ); ?></p>
            <div class="fmtb__fit"><b><?php blik_t( 'formats.b-cad7-3' ); ?></b><p><?php blik_t( 'formats.p-2ea8' ); ?></p></div>
            <a class="btn btn--sm btn--glass" href="<?php echo esc_url( blik_url( 'partnership' ) ); ?>"><?php blik_t( 'formats.a-213c' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Проверки как приборы -->
  <section class="sec sec--alt wrap" id="checks" aria-labelledby="ck-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'checks.p-7f54' ); ?></p>
        <h2 class="h2" id="ck-t" data-sweep><?php blik_t( 'checks.h2-9d67' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'checks.p-190c' ); ?></p>
    </div>

    <div class="rack" data-reveal>
      <div class="rack__top" aria-hidden="true">
        <span>Контроль результата</span>
        <span class="rack__leds"><i style="--d:0"></i><i style="--d:1"></i><i style="--d:2"></i><i style="--d:3"></i></span>
      </div>
      <div class="rack__bays">
        <article class="inst" style="--d:0">
          <div class="inst__screen">
            <svg viewBox="0 0 240 130" aria-hidden="true">
              <path class="sc-grid" d="M0 32.5H240M0 65H240M0 97.5H240M60 0V130M120 0V130M180 0V130"/>
              <path class="sc-wire" d="M54 65H96M144 65H186"/>
              <rect class="sc-box" style="--k:0" x="14" y="45" width="40" height="40" rx="8"/>
              <rect class="sc-box" style="--k:1" x="96" y="45" width="48" height="40" rx="8"/>
              <rect class="sc-box" style="--k:2" x="186" y="45" width="40" height="40" rx="8"/>
              <path class="sc-ic" d="M26 57H42V73H26ZM30 53V57M38 53V57M30 73V77M38 73V77M104 57H136M104 65H136M104 73H124M196 55H216V75H196ZM196 61H216"/>
              <path class="sc-run" pathLength="100" d="M34 65H206"/>
            </svg>
          </div>
          <h3><?php blik_t( 's2.h3-76e1' ); ?></h3>
          <p><?php blik_t( 's2.p-af12' ); ?></p>
          <p class="inst__st"><span class="led"><svg class="ico" aria-hidden="true"><use href="#i-check"/></svg></span><?php blik_t( 's2.p-fd1e' ); ?></p>
        </article>
        <article class="inst" style="--d:1">
          <div class="inst__screen">
            <svg viewBox="0 0 240 130" aria-hidden="true">
              <path class="sc-grid" d="M0 32.5H240M0 65H240M0 97.5H240M60 0V130M120 0V130M180 0V130"/>
              <g class="sc-rows">
                <path style="--k:0" d="M16 24H108"/><path style="--k:1" d="M16 44H96"/><path style="--k:2" d="M16 64H112"/><path style="--k:3" d="M16 84H88"/>
              </g>
              <rect class="sc-hl" x="10" y="55" width="108" height="18" rx="5"/>
              <path class="sc-tot" d="M16 108H112"/>
              <path class="sc-link" pathLength="1" d="M118 64H146C156 64 156 48 166 48"/>
              <g class="sc-doc">
                <rect x="166" y="22" width="56" height="78" rx="6"/>
                <path d="M176 38H210M176 50H204M176 62H212M176 74H198M176 88H190"/>
              </g>
            </svg>
          </div>
          <h3><?php blik_t( 's3.h3-562b' ); ?></h3>
          <p><?php blik_t( 's3.p-0926' ); ?></p>
          <p class="inst__st"><span class="led"><svg class="ico" aria-hidden="true"><use href="#i-check"/></svg></span><?php blik_t( 's3.p-4325' ); ?></p>
        </article>
        <article class="inst" style="--d:2">
          <div class="inst__screen">
            <svg viewBox="0 0 240 130" aria-hidden="true">
              <path class="sc-grid" d="M0 32.5H240M0 65H240M0 97.5H240M60 0V130M120 0V130M180 0V130"/>
              <path class="sc-fc" pathLength="1" d="M12 96C40 90 56 58 84 62S124 86 150 70 196 44 226 46"/>
              <path class="sc-fact" pathLength="1" d="M12 104C40 100 60 76 84 80S126 96 150 78 196 50 226 46"/>
              <circle class="sc-meet" cx="226" cy="46" r="6"/>
              <circle class="sc-ring" cx="226" cy="46" r="6"/>
            </svg>
          </div>
          <h3><?php blik_t( 's4.h3-0eda' ); ?></h3>
          <p><?php blik_t( 's4.p-c976' ); ?></p>
          <p class="inst__st"><span class="led"><svg class="ico" aria-hidden="true"><use href="#i-check"/></svg></span><?php blik_t( 's4.p-c3a9' ); ?></p>
        </article>
        <article class="inst" style="--d:3">
          <div class="inst__screen">
            <svg viewBox="0 0 240 130" aria-hidden="true">
              <path class="sc-grid" d="M0 32.5H240M0 65H240M0 97.5H240M60 0V130M120 0V130M180 0V130"/>
              <g class="sc-db sc-db--src"><path d="M160 34C160 27 214 27 214 34V96C214 103 160 103 160 96ZM160 34C160 41 214 41 214 34"/></g>
              <g class="sc-db"><path d="M26 34C26 27 80 27 80 34V96C80 103 26 103 26 96ZM26 34C26 41 80 41 80 34"/></g>
              <rect class="sc-lvl" x="28" y="44" width="50" height="52"/>
              <rect class="sc-bit" style="--k:0" x="136" y="50" width="10" height="10" rx="2"/>
              <rect class="sc-bit" style="--k:1" x="136" y="64" width="10" height="10" rx="2"/>
              <rect class="sc-bit" style="--k:2" x="136" y="78" width="10" height="10" rx="2"/>
              <text class="sc-tx" x="187" y="120" text-anchor="middle">копия</text>
              <text class="sc-tx" x="53" y="120" text-anchor="middle">система</text>
            </svg>
          </div>
          <h3><?php blik_t( 's5.h3-e4ad' ); ?></h3>
          <p><?php blik_t( 's5.p-3f98' ); ?></p>
          <p class="inst__st"><span class="led"><svg class="ico" aria-hidden="true"><use href="#i-check"/></svg></span><?php blik_t( 's5.p-41a1' ); ?></p>
        </article>
      </div>
    </div>
  </section>

  <!-- Что нужно от заказчика: интерактивный чек-лист -->
  <section class="sec wrap" id="need" aria-labelledby="nd-t">
    <div class="need">
      <div class="need__head">
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'need.p-7e91' ); ?></p>
        <h2 class="h2" id="nd-t" data-split><?php blik_t( 'need.h2-2b5b' ); ?></h2>
        <p class="lead" data-in><?php blik_t( 'need.p-0793' ); ?></p>
      </div>
      <div class="need__panel glass" data-need data-spot data-in>
        <div class="need__top">
          <span><?php blik_t( 'need.span-f82d' ); ?></span>
          <span class="need__count" aria-live="polite"><b data-need-n>0</b><?php blik_t( 'need.span-deb1' ); ?></span>
        </div>
        <div class="need__bar" aria-hidden="true"><i data-need-bar></i></div>
        <ul class="need__list">
          <li><label class="need__item"><input type="checkbox"><span class="need__box" aria-hidden="true"><svg class="ico"><use href="#i-check"/></svg></span><span class="need__txt"><b><?php blik_t( 'need.b-6d5e' ); ?></b><span><?php blik_t( 'need.span-4646' ); ?></span></span></label></li>
          <li><label class="need__item"><input type="checkbox"><span class="need__box" aria-hidden="true"><svg class="ico"><use href="#i-check"/></svg></span><span class="need__txt"><b><?php blik_t( 'need.b-00ff' ); ?></b><span><?php blik_t( 'need.span-368f' ); ?></span></span></label></li>
          <li><label class="need__item"><input type="checkbox"><span class="need__box" aria-hidden="true"><svg class="ico"><use href="#i-check"/></svg></span><span class="need__txt"><b><?php blik_t( 'need.b-e630' ); ?></b><span><?php blik_t( 'need.span-cbdd' ); ?></span></span></label></li>
          <li><label class="need__item"><input type="checkbox"><span class="need__box" aria-hidden="true"><svg class="ico"><use href="#i-check"/></svg></span><span class="need__txt"><b><?php blik_t( 'need.b-b30b' ); ?></b><span><?php blik_t( 'need.span-f22b' ); ?></span></span></label></li>
          <li><label class="need__item"><input type="checkbox"><span class="need__box" aria-hidden="true"><svg class="ico"><use href="#i-check"/></svg></span><span class="need__txt"><b><?php blik_t( 'need.b-821e' ); ?></b><span><?php blik_t( 'need.span-8022' ); ?></span></span></label></li>
        </ul>
        <div class="need__foot">
          <p data-need-msg><?php blik_t( 'need.p-6041' ); ?></p>
          <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'need.button-1f19' ); ?></button>
        </div>
      </div>
    </div>
  </section>

  <!-- Вопросы -->
  <section class="sec wrap" id="faq" aria-labelledby="fq-t">
    <div class="faq">
      <div class="faq__head">
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'faq.p-beea' ); ?></p>
        <h2 class="h2" id="fq-t" data-split><?php blik_t( 'faq.h2-a5e6' ); ?></h2>
        <p class="lead" data-in><?php blik_t( 'faq.p-1467' ); ?></p>
        <p data-in><a class="more" href="<?php echo esc_url( blik_url( 'contacts' ) ); ?>"><span><?php blik_t( 'faq.span-dba0' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></p>
      </div>
      <div class="acc" data-acc="single" data-in>
        <div class="acc__item">
          <button class="acc__q" type="button"><?php blik_t( 'faq.button-09d5' ); ?><span class="x" aria-hidden="true"></span></button>
          <div class="acc__a"><div><p><?php blik_t( 'faq.p-230b' ); ?></p></div></div>
        </div>
        <div class="acc__item">
          <button class="acc__q" type="button"><?php blik_t( 'faq.button-1071' ); ?><span class="x" aria-hidden="true"></span></button>
          <div class="acc__a"><div><p><?php blik_t( 'faq.p-0606' ); ?></p></div></div>
        </div>
        <div class="acc__item">
          <button class="acc__q" type="button"><?php blik_t( 'faq.button-4aa0' ); ?><span class="x" aria-hidden="true"></span></button>
          <div class="acc__a"><div><p><span class="ph" title="Заглушка: уточнить у заказчика порядок передачи прав на код и документацию"><?php blik_t( 'faq.span-f828' ); ?></span></p></div></div>
        </div>
        <div class="acc__item">
          <button class="acc__q" type="button"><?php blik_t( 'faq.button-618c' ); ?><span class="x" aria-hidden="true"></span></button>
          <div class="acc__a"><div><p><?php blik_t( 'faq.p-1f27' ); ?></p></div></div>
        </div>
        <div class="acc__item">
          <button class="acc__q" type="button"><?php blik_t( 'faq.button-5baa' ); ?><span class="x" aria-hidden="true"></span></button>
          <div class="acc__a"><div><p><?php blik_t( 'faq.p-5927' ); ?></p></div></div>
        </div>
        <div class="acc__item">
          <button class="acc__q" type="button"><?php blik_t( 'faq.button-e32b' ); ?><span class="x" aria-hidden="true"></span></button>
          <div class="acc__a"><div><p><?php blik_t( 'faq.p-9b18' ); ?></p></div></div>
        </div>
      </div>
    </div>
  </section>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/approach.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
