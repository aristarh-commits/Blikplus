<?php /* Вид «direction-electronics» — из site/directions/electronics.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/direction.css' ) ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/directions/electronics.css' ) ); ?>">
</head>
<body data-page="directions" class="dir" style="--beam: var(--c1)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">

<!-- ============ Первый экран: трассировка платы светом ============ -->
<section class="phero dhero">
  <div class="phero__grid">
    <div class="phero__text">
      <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's1.a-01dd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-3884' ); ?></span></nav>
      <a class="dhero__grp" href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's2.a-f868' ); ?></a>
      <h1 class="h1" data-split><?php blik_t( 's2.h1-3884' ); ?></h1>
      <p class="lead" data-in><?php blik_t( 's2.p-e7c1' ); ?></p>
      <div class="btns" data-in><button class="btn" type="button" data-modal-open="contact" data-topic="task" data-message="Электроника и встроенное ПО: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.button-0407' ); ?></button><a class="btn btn--glass" href="#services"><?php blik_t( 's2.a-81a5' ); ?></a></div>
    </div>
    <div class="phero__art" data-reveal data-eboard>
      <svg class="eboard" viewBox="22 42 496 456" aria-hidden="true">
        <defs>
          <radialGradient id="ebDie"><stop offset="0" stop-color="#b4f06a" stop-opacity=".5"/><stop offset=".55" stop-color="#61b239" stop-opacity=".12"/><stop offset="1" stop-color="#61b239" stop-opacity="0"/></radialGradient>
          <radialGradient id="ebSpot"><stop offset="0" stop-color="#b4f06a" stop-opacity=".18"/><stop offset="1" stop-color="#b4f06a" stop-opacity="0"/></radialGradient>
          <radialGradient id="ebLed"><stop offset="0" stop-color="#fff" stop-opacity=".9"/><stop offset=".35" stop-color="#b4f06a" stop-opacity=".5"/><stop offset="1" stop-color="#b4f06a" stop-opacity="0"/></radialGradient>
          <linearGradient id="ebGl" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".08"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>
          <clipPath id="ebClip"><rect x="34" y="54" width="472" height="432" rx="26"/></clipPath>
        </defs>
        <!-- плата -->
        <rect class="eb-board draw" pathLength="1" x="34" y="54" width="472" height="432" rx="26"/>
        <g class="eb-fx" clip-path="url(#ebClip)"><circle class="eb-spot" cx="270" cy="270" r="160" fill="url(#ebSpot)"/><rect class="eb-glint" x="-150" y="30" width="110" height="480" fill="url(#ebGl)"/></g>
        <rect class="eb-silk" x="50" y="70" width="440" height="400" rx="16"/>
        <g class="eb-holes"><circle cx="62" cy="82" r="7"/><circle cx="478" cy="82" r="7"/><circle cx="62" cy="458" r="7"/><circle cx="478" cy="458" r="7"/></g>
        <text class="svg-t" x="86" y="92">ПЛАТА УПРАВЛЕНИЯ</text>
        <!-- дорожки: рисуются от микросхемы наружу -->
        <path class="eb-tr draw" pathLength="1" style="--i:1" d="M190 235H120L111 226H88"/>
        <path class="eb-tr draw" pathLength="1" style="--i:2" d="M190 255H120L111 246H88"/>
        <path class="eb-tr draw" pathLength="1" style="--i:3" d="M190 275H120L111 266H88"/>
        <path class="eb-tr draw" pathLength="1" style="--i:4" d="M190 295H120L111 286H88"/>
        <path class="eb-tr draw" pathLength="1" style="--i:5" d="M190 315H120L111 306H88"/>
        <path class="eb-tr draw" pathLength="1" style="--i:2" d="M235 190V150L215 130H164"/>
        <path class="eb-tr draw" pathLength="1" style="--i:1" d="M285 190V154"/>
        <path class="eb-tr draw" pathLength="1" style="--i:3" d="M315 190V160L345 130H396H408V98H424V130H440V98H456V130H472V98"/>
        <path class="eb-tr draw" pathLength="1" style="--i:2" d="M350 245H446"/>
        <path class="eb-tr draw" pathLength="1" style="--i:4" d="M350 285H390L430 325V360"/>
        <path class="eb-tr draw" pathLength="1" style="--i:5" d="M350 305H380L410 335V360"/>
        <path class="eb-tr draw" pathLength="1" style="--i:3" d="M275 350V420"/>
        <path class="eb-tr draw" pathLength="1" style="--i:4" d="M235 350V376L205 406H142"/>
        <path class="eb-tr draw" pathLength="1" style="--i:5" d="M315 350V376L339 400H396"/>
        <path class="eb-tr eb-tr--pwr draw" pathLength="1" style="--i:6" d="M88 388V322"/>
        <g class="eb-vias"><circle cx="111" cy="226" r="4"/><circle cx="215" cy="130" r="4"/><circle cx="345" cy="130" r="4"/><circle cx="430" cy="325" r="4"/><circle cx="205" cy="406" r="4"/><circle cx="339" cy="400" r="4"/></g>
        <!-- компоненты -->
        <g class="eb-part"><rect x="62" y="212" width="34" height="110" rx="4"/><rect class="eb-pad" x="70" y="220" width="18" height="12" rx="2"/><rect class="eb-pad" x="70" y="240" width="18" height="12" rx="2"/><rect class="eb-pad" x="70" y="260" width="18" height="12" rx="2"/><rect class="eb-pad" x="70" y="280" width="18" height="12" rx="2"/><rect class="eb-pad" x="70" y="300" width="18" height="12" rx="2"/></g>
        <text class="svg-t svg-t--b" x="79" y="200" text-anchor="middle">J1</text>
        <g class="eb-part"><rect x="120" y="120" width="44" height="20" rx="10"/></g><text class="svg-t svg-t--b" x="142" y="162" text-anchor="middle">Y1</text>
        <g class="eb-part"><rect x="276" y="128" width="18" height="26" rx="3"/><rect class="eb-pad" x="279" y="131" width="12" height="7" rx="1"/><rect class="eb-pad" x="279" y="144" width="12" height="7" rx="1"/></g><text class="svg-t svg-t--b" x="285" y="118" text-anchor="middle">C1</text>
        <text class="svg-t svg-t--b" x="434" y="152" text-anchor="middle">ANT</text>
        <g class="eb-tp"><circle cx="452" cy="245" r="6"/></g><text class="svg-t" x="452" y="270" text-anchor="middle">TP1</text>
        <g class="eb-part"><rect x="396" y="360" width="76" height="58" rx="8"/><circle cx="434" cy="389" r="14"/><circle class="eb-sens" cx="434" cy="389" r="5"/></g><text class="svg-t svg-t--b" x="434" y="440" text-anchor="middle">U3 · ДАТЧИК</text>
        <g class="eb-part"><rect x="70" y="388" width="72" height="42" rx="6"/><path d="M82 401h48M82 409h36M82 417h42"/></g><text class="svg-t svg-t--b" x="150" y="430">U2 · ПИТАНИЕ</text>
        <circle class="eb-led" cx="275" cy="426" r="18" fill="url(#ebLed)"/>
        <g class="eb-part"><rect x="265" y="420" width="20" height="12" rx="2"/></g><text class="svg-t svg-t--b" x="296" y="430">D1</text>
        <!-- микроконтроллер -->
        <path class="eb-pins" d="M215 190v10M225 190v10M235 190v10M245 190v10M255 190v10M265 190v10M275 190v10M285 190v10M295 190v10M305 190v10M315 190v10M325 190v10M215 340v10M225 340v10M235 340v10M245 340v10M255 340v10M265 340v10M275 340v10M285 340v10M295 340v10M305 340v10M315 340v10M325 340v10M190 215h10M190 225h10M190 235h10M190 245h10M190 255h10M190 265h10M190 275h10M190 285h10M190 295h10M190 305h10M190 315h10M190 325h10M340 215h10M340 225h10M340 235h10M340 245h10M340 255h10M340 265h10M340 275h10M340 285h10M340 295h10M340 305h10M340 315h10M340 325h10"/>
        <rect class="eb-chip draw" pathLength="1" x="200" y="200" width="140" height="140" rx="10"/>
        <circle class="eb-glow" cx="270" cy="270" r="86" fill="url(#ebDie)"/>
        <rect class="eb-die" x="228" y="228" width="84" height="84" rx="6"/>
        <path class="eb-dgrid" d="M228 256H312M228 284H312M256 228V312M284 228V312"/>
        <g class="eb-cells"><rect x="238" y="238" width="8" height="8" style="--d:.2s"/><rect x="266" y="238" width="8" height="8" style="--d:1.3s"/><rect x="294" y="238" width="8" height="8" style="--d:.7s"/><rect x="238" y="294" width="8" height="8" style="--d:.9s"/><rect x="266" y="294" width="8" height="8" style="--d:2.6s"/><rect x="294" y="294" width="8" height="8" style="--d:.4s"/></g>
        <text class="eb-mcu" x="270" y="275" text-anchor="middle">MCU</text>
        <circle class="eb-pin1" cx="213" cy="213" r="3"/>
        <text class="svg-t svg-t--b" x="200" y="366">U1</text>
        <!-- импульсы: данные от датчика и в эфир (зелёные), команды и прошивка (белые) -->
        <path class="pulse eb-p" pathLength="100" style="--d:.4s" d="M430 360V325L390 285H350"/>
        <path class="pulse eb-p" pathLength="100" style="--d:2.2s" d="M410 360V335L380 305H350"/>
        <path class="pulse eb-p eb-p--long" pathLength="100" style="--d:1.2s" d="M315 190V160L345 130H396H408V98H424V130H440V98H456V130H472V98"/>
        <path class="pulse pulse--w eb-p" pathLength="100" style="--d:.9s" d="M88 266H111L120 275H190"/>
        <path class="pulse pulse--w eb-p" pathLength="100" style="--d:3s" d="M88 226H111L120 235H190"/>
        <path class="pulse pulse--w eb-p" pathLength="100" style="--d:1.8s" d="M275 350V420"/>
      </svg>
    </div>
  </div>
  <div class="phero__foot" data-in>
    <div><?php blik_t( 's2.div-5318' ); ?></div>
    <div><?php blik_t( 's2.div-39fb' ); ?></div>
    <div><?php blik_t( 's2.div-bfea' ); ?></div>
    <div><?php blik_t( 's2.div-4fd1' ); ?></div>
  </div>
</section>

<!-- ============ Фирменная сцена: плата по слоям ============ -->
<section class="sec wrap dscene beam-top" id="layers" data-toc-title="Плата по слоям">
  <div class="shead">
    <div><p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'layers.p-ece5' ); ?></p><h2 class="h2" data-split><?php blik_t( 'layers.h2-46b1' ); ?></h2></div>
    <p class="lead" data-in><?php blik_t( 'layers.p-27b4' ); ?></p>
  </div>
  <div class="pcb" data-pcb>
    <div class="pcb__scene" data-reveal>
<svg viewBox="0 0 680 660" data-vb-m="100 20 480 612" aria-hidden="true">
<path class="pcb__guide" d="M120 180V540M281 260.5V620.5M511 145.5V505.5"/><path class="pcb__riser" d="M301.7 529.6V52"/><path class="pcb__riser pcb__riser--w" d="M329.3 52V515.9"/><path class="pcb__p" pathLength="100" d="M301.7 529.6V52"/><path class="pcb__p pcb__p--w" pathLength="100" d="M329.3 52V515.9"/>
<g class="ly ly--0" data-i="0" style="--i:0;--pk:-164px"><path class="ly__side" d="M120 540L281 620.5L511 505.5L511 507.5L281 622.5L120 542Z"/><path class="ly__top" d="M120 540L350 425L511 505.5L281 620.5Z"/><g class="ly__ink" transform="matrix(2.3 -1.15 2.3 1.15 120 540)"><path class="ly__grid" d="M10 0V70M20 0V70M30 0V70M40 0V70M50 0V70M60 0V70M70 0V70M80 0V70M90 0V70M0 10H100M0 20H100M0 30H100M0 40H100M0 50H100M0 60H100" vector-effect="non-scaling-stroke"/><path class="ink-d" d="M4 4H96V66H4Z" vector-effect="non-scaling-stroke"/><path d="M70 56H96M70 61H96M82 56V66" vector-effect="non-scaling-stroke"/><rect x="40" y="22" width="22" height="26" rx="1.5" vector-effect="non-scaling-stroke"/><path d="M40 27h-5M40 33h-5M40 39h-5M40 45h-5M62 27h5M62 33h5M62 39h5M62 45h5M46 22v-5M51 22v-5M56 22v-5" vector-effect="non-scaling-stroke"/><path class="ink-s" d="M8 27h6l1.5-2.5 2.5 5 2.5-5 2.5 5 1.5-2.5h11" vector-effect="non-scaling-stroke"/><path d="M8 39h12M20 35v8M23 35v8M23 39h12" vector-effect="non-scaling-stroke"/><path d="M14 39v10M10 49h8M11.5 51.5h5M13 54h2" vector-effect="non-scaling-stroke"/><path class="ink-s" d="M74 20v14l12-7zM67 27h7M86 27h6V40M67 33h7" vector-effect="non-scaling-stroke"/><path d="M51 48v8H30v6M56 48v12h20" vector-effect="non-scaling-stroke"/><circle class="ink-dot" cx="35" cy="27" r="1.2" vector-effect="non-scaling-stroke"/><circle class="ink-dot" cx="35" cy="39" r="1.2" vector-effect="non-scaling-stroke"/><circle class="ink-dot" cx="67" cy="27" r="1.2" vector-effect="non-scaling-stroke"/><path class="ly__scan" d="M0 0V70" vector-effect="non-scaling-stroke"/></g><g class="ly__ports"><ellipse cx="301.7" cy="529.6" rx="7" ry="3.5"/><ellipse class="w" cx="329.3" cy="515.9" rx="7" ry="3.5"/></g><path class="ly__lead" d="M519 505.5H541"/><text class="ly__n" x="547" y="509.5">01</text></g>
<g class="ly ly--1" data-i="1" style="--i:1;--pk:-82px"><path class="ly__side" d="M120 450L281 530.5L511 415.5L511 423.5L281 538.5L120 458Z"/><path class="ly__top" d="M120 450L350 335L511 415.5L281 530.5Z"/><g class="ly__ink" transform="matrix(2.3 -1.15 2.3 1.15 120 450)"><path class="ly__grid" d="M10 0V70M20 0V70M30 0V70M40 0V70M50 0V70M60 0V70M70 0V70M80 0V70M90 0V70M0 10H100M0 20H100M0 30H100M0 40H100M0 50H100M0 60H100" vector-effect="non-scaling-stroke"/><rect x="40" y="25" width="20" height="20" rx="1.5" vector-effect="non-scaling-stroke"/><path class="tr" d="M40 29H28L23 24H7" vector-effect="non-scaling-stroke"/><path class="tr" d="M40 34H26L21 39H7" vector-effect="non-scaling-stroke"/><path class="tr" d="M40 40H31L26 45V62" vector-effect="non-scaling-stroke"/><path class="tr" d="M60 29H71L77 23V7" vector-effect="non-scaling-stroke"/><path class="tr" d="M60 34H90" vector-effect="non-scaling-stroke"/><path class="tr" d="M60 40H69L75 46H92" vector-effect="non-scaling-stroke"/><path class="tr" d="M45 25V14L50 9H62" vector-effect="non-scaling-stroke"/><path class="tr" d="M55 45V55L61 61H82" vector-effect="non-scaling-stroke"/><circle class="via" cx="7" cy="24" r="1.8" vector-effect="non-scaling-stroke"/><circle class="via" cx="7" cy="39" r="1.8" vector-effect="non-scaling-stroke"/><circle class="via" cx="26" cy="62" r="1.8" vector-effect="non-scaling-stroke"/><circle class="via" cx="77" cy="7" r="1.8" vector-effect="non-scaling-stroke"/><circle class="via" cx="90" cy="34" r="1.8" vector-effect="non-scaling-stroke"/><circle class="via" cx="92" cy="46" r="1.8" vector-effect="non-scaling-stroke"/><circle class="via" cx="62" cy="9" r="1.8" vector-effect="non-scaling-stroke"/><circle class="via" cx="82" cy="61" r="1.8" vector-effect="non-scaling-stroke"/><path class="pour" d="M4 52h10v14H4z" vector-effect="non-scaling-stroke"/><path class="pulse tr-p" pathLength="100" d="M92 46H75L69 40H60" vector-effect="non-scaling-stroke"/><path class="pulse tr-p" pathLength="100" d="M60 29H71L77 23V7" vector-effect="non-scaling-stroke" style="animation-delay:-1.6s"/><path class="pulse pulse--w tr-p" pathLength="100" d="M7 39H21L26 34H40" vector-effect="non-scaling-stroke" style="animation-delay:-.8s"/><path class="ly__scan" d="M0 0V70" vector-effect="non-scaling-stroke"/></g><g class="ly__ports"><ellipse cx="301.7" cy="439.6" rx="7" ry="3.5"/><ellipse class="w" cx="329.3" cy="425.9" rx="7" ry="3.5"/></g><path class="ly__lead" d="M519 415.5H541"/><text class="ly__n" x="547" y="419.5">02</text></g>
<g class="ly ly--2" data-i="2" style="--i:2;--pk:0px"><path class="ly__side" d="M120 360L281 440.5L511 325.5L511 333.5L281 448.5L120 368Z"/><path class="ly__top" d="M120 360L350 245L511 325.5L281 440.5Z"/><g class="ly__ink" transform="matrix(2.3 -1.15 2.3 1.15 120 360)"><path class="ly__grid" d="M10 0V70M20 0V70M30 0V70M40 0V70M50 0V70M60 0V70M70 0V70M80 0V70M90 0V70M0 10H100M0 20H100M0 30H100M0 40H100M0 50H100M0 60H100" vector-effect="non-scaling-stroke"/><path class="ink-d" d="M40 25h20v20H40z" vector-effect="non-scaling-stroke"/><path class="ly__scan" d="M0 0V70" vector-effect="non-scaling-stroke"/></g><g class="bx bx--conn"><path class="bx__l" d="M175.2 373.8L239.6 406L239.6 397L175.2 364.8Z"/><path class="bx__r" d="M239.6 406L255.7 397.9L255.7 388.9L239.6 397Z"/><path class="bx__t" d="M175.2 364.8L191.3 356.8L255.7 388.9L239.6 397Z"/></g><g class="bx"><path class="bx__l" d="M184.4 346.2L195.9 351.9L195.9 345.9L184.4 340.2Z"/><path class="bx__r" d="M195.9 351.9L218.9 340.4L218.9 334.4L195.9 345.9Z"/><path class="bx__t" d="M184.4 340.2L207.4 328.7L218.9 334.4L195.9 345.9Z"/></g><g class="bx bx--sens"><path class="bx__l" d="M396 327.8L428.2 343.9L428.2 336.9L396 320.8Z"/><path class="bx__r" d="M428.2 343.9L465 325.5L465 318.5L428.2 336.9Z"/><path class="bx__t" d="M396 320.8L432.8 302.4L465 318.5L428.2 336.9Z"/></g><g class="bx"><path class="bx__l" d="M304 295.6L313.2 300.2L313.2 296.2L304 291.6Z"/><path class="bx__r" d="M313.2 300.2L327 293.3L327 289.3L313.2 296.2Z"/><path class="bx__t" d="M304 291.6L317.8 284.7L327 289.3L313.2 296.2Z"/></g><g class="bx"><path class="bx__l" d="M308.6 385.3L317.8 389.9L317.8 385.9L308.6 381.3Z"/><path class="bx__r" d="M317.8 389.9L331.6 383L331.6 379L317.8 385.9Z"/><path class="bx__t" d="M308.6 381.3L322.4 374.4L331.6 379L317.8 385.9Z"/></g><g class="bx bx--chip"><path class="bx__l" d="M269.5 342.8L315.5 365.8L315.5 354.8L269.5 331.8Z"/><path class="bx__r" d="M315.5 365.8L361.5 342.8L361.5 331.8L315.5 354.8Z"/><path class="bx__t" d="M269.5 331.8L315.5 308.8L361.5 331.8L315.5 354.8Z"/></g><circle class="chip-glow" cx="315.5" cy="331.8" r="16"/><g class="ly__ports"><ellipse cx="301.7" cy="349.6" rx="7" ry="3.5"/><ellipse class="w" cx="329.3" cy="335.9" rx="7" ry="3.5"/></g><path class="ly__lead" d="M519 325.5H541"/><text class="ly__n" x="547" y="329.5">03</text></g>
<g class="ly ly--3" data-i="3" style="--i:3;--pk:82px"><path class="ly__side" d="M120 270L281 350.5L511 235.5L511 237.5L281 352.5L120 272Z"/><path class="ly__top" d="M120 270L350 155L511 235.5L281 350.5Z"/><g class="ly__ink" transform="matrix(2.3 -1.15 2.3 1.15 120 270)"><path class="ly__grid" d="M10 0V70M20 0V70M30 0V70M40 0V70M50 0V70M60 0V70M70 0V70M80 0V70M90 0V70M0 10H100M0 20H100M0 30H100M0 40H100M0 50H100M0 60H100" vector-effect="non-scaling-stroke"/><path class="code" d="M8 8.0h22M12 18.4h10M16 28.8h14M12 34.0h8M8 39.2h4M12 49.6h16M12 54.8h22M8 60.0h4" vector-effect="non-scaling-stroke"/><path class="ink-s code" d="M12 13.2h18M16 23.6h20M8 44.4h26" vector-effect="non-scaling-stroke"/><path d="M66 14a5 5 0 1 0 .1 0M84 26a5 5 0 1 0 .1 0M66 44a5 5 0 1 0 .1 0M84 56a5 5 0 1 0 .1 0" vector-effect="non-scaling-stroke"/><path class="ink-d" d="M70 22l10 4M84 36l-14 6M70 52l10 4M66 34v5" vector-effect="non-scaling-stroke"/><circle class="state" cx="84" cy="31" r="3" vector-effect="non-scaling-stroke"/><path class="ly__scan" d="M0 0V70" vector-effect="non-scaling-stroke"/></g><g class="ly__ports"><ellipse cx="301.7" cy="259.6" rx="7" ry="3.5"/><ellipse class="w" cx="329.3" cy="245.9" rx="7" ry="3.5"/></g><path class="ly__lead" d="M519 235.5H541"/><text class="ly__n" x="547" y="239.5">04</text></g>
<g class="ly ly--4" data-i="4" style="--i:4;--pk:164px"><path class="ly__side" d="M120 180L281 260.5L511 145.5L511 153.5L281 268.5L120 188Z"/><path class="ly__top" d="M120 180L350 65L511 145.5L281 260.5Z"/><g class="ly__ink" transform="matrix(2.3 -1.15 2.3 1.15 120 180)"><rect x="6" y="6" width="88" height="58" rx="6" vector-effect="non-scaling-stroke"/><path class="ink-d" d="M70 14H88M70 18H88M70 22H88M70 26H88M70 30H88" vector-effect="non-scaling-stroke"/><rect x="14" y="14" width="34" height="22" rx="2" vector-effect="non-scaling-stroke"/><path class="ink-s wave" d="M16 27h5l3-8 4 14 3-10 3 6h4l2-3h6" vector-effect="non-scaling-stroke"/><path class="ink-s chk" d="M14 50l4 4 8-8" vector-effect="non-scaling-stroke"/><path class="ink-d" d="M32 48H60M32 54H52" vector-effect="non-scaling-stroke"/><circle class="led" cx="86" cy="56" r="2.2" vector-effect="non-scaling-stroke"/><path class="ly__scan" d="M0 0V70" vector-effect="non-scaling-stroke"/></g><g class="ly__ports"><ellipse cx="301.7" cy="169.7" rx="7" ry="3.5"/><ellipse class="w" cx="329.3" cy="155.9" rx="7" ry="3.5"/></g><path class="ly__lead" d="M519 145.5H541"/><text class="ly__n" x="547" y="149.5">05</text></g>
<g class="pcb__ends"><path class="spark-p" d="M301.7 30l3 9 9 3-9 3-3 9-3-9-9-3 9-3z"/><circle class="w" cx="329.3" cy="42" r="4"/><text class="svg-t" x="285.7" y="46" text-anchor="end">данные — в&#160;систему</text><text class="svg-t" x="343.3" y="46">команды и&#160;обновления</text></g>
</svg>
    </div>
    <div class="pcb__side" data-in="right">
      <p class="pcb__cap"><span><?php blik_t( 'layers.span-dd89' ); ?></span><span><?php blik_t( 'layers.span-218d' ); ?></span></p>
      <div class="pcb__list" role="tablist" aria-label="Слои устройства" aria-orientation="vertical">
        <button class="pcb__row" type="button" role="tab" id="pct-4" aria-controls="pc-4" aria-selected="false" tabindex="-1" data-k="4"><svg class="pcb__sw" viewBox="0 0 26 14" aria-hidden="true"><path d="M1 7 13 1l12 6-12 6Z"/></svg><b>05</b><span><?php blik_t( 'layers.span-80ec' ); ?></span></button>
        <button class="pcb__row" type="button" role="tab" id="pct-3" aria-controls="pc-3" aria-selected="false" tabindex="-1" data-k="3"><svg class="pcb__sw" viewBox="0 0 26 14" aria-hidden="true"><path d="M1 7 13 1l12 6-12 6Z"/></svg><b>04</b><span><?php blik_t( 'layers.span-5c6e' ); ?></span></button>
        <button class="pcb__row" type="button" role="tab" id="pct-2" aria-controls="pc-2" aria-selected="false" tabindex="-1" data-k="2"><svg class="pcb__sw" viewBox="0 0 26 14" aria-hidden="true"><path d="M1 7 13 1l12 6-12 6Z"/></svg><b>03</b><span><?php blik_t( 'layers.span-df7f' ); ?></span></button>
        <button class="pcb__row" type="button" role="tab" id="pct-1" aria-controls="pc-1" aria-selected="false" tabindex="-1" data-k="1"><svg class="pcb__sw" viewBox="0 0 26 14" aria-hidden="true"><path d="M1 7 13 1l12 6-12 6Z"/></svg><b>02</b><span><?php blik_t( 'layers.span-c828' ); ?></span></button>
        <button class="pcb__row" type="button" role="tab" id="pct-0" aria-controls="pc-0" aria-selected="true" data-k="0"><svg class="pcb__sw" viewBox="0 0 26 14" aria-hidden="true"><path d="M1 7 13 1l12 6-12 6Z"/></svg><b>01</b><span><?php blik_t( 'layers.span-397e' ); ?></span></button>
      </div>
      <button class="btn btn--glass btn--sm pcb__pack" type="button" aria-pressed="false" data-pack><svg class="ico" aria-hidden="true"><path class="pk-a" d="M5 9l7-4 7 4-7 4z"/><path class="pk-b" d="M5 15l7 4 7-4"/></svg><span><?php blik_t( 'layers.span-5fa7' ); ?></span></button>
    </div>
  </div>
  <div class="pcb__panel glass" data-spot data-in>
    <div class="pcb__bar" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
    <div role="tabpanel" id="pc-0" aria-labelledby="pct-0">
      <div class="pcb__head"><p class="pcb__k"><?php blik_t( 'layers.p-5b64' ); ?></p><h3><?php blik_t( 'layers.h3-d5fc' ); ?></h3></div>
      <dl class="pcb__cols">
        <div><dt><?php blik_t( 'layers.dt-1aa8' ); ?></dt><dd><?php blik_t( 'layers.dd-9dd4' ); ?></dd></div>
        <div><dt><?php blik_t( 'layers.dt-7f8e' ); ?></dt><dd><?php blik_t( 'layers.dd-74e1' ); ?></dd></div>
        <div><dt><?php blik_t( 'layers.dt-4f8c' ); ?></dt><dd><?php blik_t( 'layers.dd-3d2d' ); ?></dd></div>
      </dl>
    </div>
    <div role="tabpanel" id="pc-1" aria-labelledby="pct-1" hidden>
      <div class="pcb__head"><p class="pcb__k"><?php blik_t( 'layers.p-17c1' ); ?></p><h3><?php blik_t( 'layers.h3-4d4c' ); ?></h3></div>
      <dl class="pcb__cols">
        <div><dt><?php blik_t( 'layers.dt-1aa8-2' ); ?></dt><dd><?php blik_t( 'layers.dd-2950' ); ?></dd></div>
        <div><dt><?php blik_t( 'layers.dt-7f8e-2' ); ?></dt><dd><?php blik_t( 'layers.dd-2d8a' ); ?></dd></div>
        <div><dt><?php blik_t( 'layers.dt-4f8c-2' ); ?></dt><dd><?php blik_t( 'layers.dd-d306' ); ?></dd></div>
      </dl>
    </div>
    <div role="tabpanel" id="pc-2" aria-labelledby="pct-2" hidden>
      <div class="pcb__head"><p class="pcb__k"><?php blik_t( 'layers.p-41ef' ); ?></p><h3><?php blik_t( 'layers.h3-3b4c' ); ?></h3></div>
      <dl class="pcb__cols">
        <div><dt><?php blik_t( 'layers.dt-1aa8-3' ); ?></dt><dd><?php blik_t( 'layers.dd-ed1e' ); ?></dd></div>
        <div><dt><?php blik_t( 'layers.dt-7f8e-3' ); ?></dt><dd><?php blik_t( 'layers.dd-8872' ); ?></dd></div>
        <div><dt><?php blik_t( 'layers.dt-4f8c-3' ); ?></dt><dd><?php blik_t( 'layers.dd-ba25' ); ?></dd></div>
      </dl>
    </div>
    <div role="tabpanel" id="pc-3" aria-labelledby="pct-3" hidden>
      <div class="pcb__head"><p class="pcb__k"><?php blik_t( 'layers.p-c913' ); ?></p><h3><?php blik_t( 'layers.h3-4ffa' ); ?></h3></div>
      <dl class="pcb__cols">
        <div><dt><?php blik_t( 'layers.dt-1aa8-4' ); ?></dt><dd><?php blik_t( 'layers.dd-944e' ); ?></dd></div>
        <div><dt><?php blik_t( 'layers.dt-7f8e-4' ); ?></dt><dd><?php blik_t( 'layers.dd-b9d1' ); ?></dd></div>
        <div><dt><?php blik_t( 'layers.dt-4f8c-4' ); ?></dt><dd><?php blik_t( 'layers.dd-a99b' ); ?></dd></div>
      </dl>
    </div>
    <div role="tabpanel" id="pc-4" aria-labelledby="pct-4" hidden>
      <div class="pcb__head"><p class="pcb__k"><?php blik_t( 'layers.p-4da2' ); ?></p><h3><?php blik_t( 'layers.h3-57f7' ); ?></h3></div>
      <dl class="pcb__cols">
        <div><dt><?php blik_t( 'layers.dt-1aa8-5' ); ?></dt><dd><?php blik_t( 'layers.dd-5d4b' ); ?></dd></div>
        <div><dt><?php blik_t( 'layers.dt-7f8e-5' ); ?></dt><dd><?php blik_t( 'layers.dd-a258' ); ?></dd></div>
        <div><dt><?php blik_t( 'layers.dt-4f8c-5' ); ?></dt><dd><?php blik_t( 'layers.dd-de60' ); ?></dd></div>
      </dl>
    </div>
  </div>
  <div class="dscene__legend" data-in><span><?php blik_t( 'layers.span-390c' ); ?></span><span><?php blik_t( 'layers.span-8f69' ); ?></span></div>
</section>

<!-- ============ Содержание ============ -->
<div class="wrap dinner">
  <div class="inner">
    <div>

      <section class="dblock dsvc" id="services" data-toc-title="Что делаем">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'services.p-81a5' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'services.h2-bf5f' ); ?></h2>
          <p data-in><?php blik_t( 'services.p-ab68' ); ?></p>
        </div>
        <div class="dsvc__bar" data-in>
          <div class="chips" role="group" aria-label="Тип работ">
            <button class="chip" type="button" data-f="" aria-pressed="true"><?php blik_t( 'services.button-fd08' ); ?></button>
            <button class="chip" type="button" data-f="hw" aria-pressed="false"><?php blik_t( 'services.button-dc9e' ); ?></button>
            <button class="chip" type="button" data-f="fw" aria-pressed="false"><?php blik_t( 'services.button-4ffa' ); ?></button>
            <button class="chip" type="button" data-f="test" aria-pressed="false"><?php blik_t( 'services.button-e354' ); ?></button>
            <button class="chip" type="button" data-f="link" aria-pressed="false"><?php blik_t( 'services.button-ff84' ); ?></button>
          </div>
          <p class="sr-only" aria-live="polite" data-live></p>
        </div>
        <div class="dsvc__grid" data-stagger>
          <article class="glass dsvc__i" data-spot data-in data-cat="hw"><div class="dsvc__top"><span class="num-label">01</span><span class="dsvc__tag"><?php blik_t( 's3.span-dc9e' ); ?></span></div><h3><?php blik_t( 's3.h3-6c8b' ); ?></h3><p><?php blik_t( 's3.p-ffc2' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="hw"><div class="dsvc__top"><span class="num-label">02</span><span class="dsvc__tag"><?php blik_t( 's4.span-dc9e' ); ?></span></div><h3><?php blik_t( 's4.h3-dae4' ); ?></h3><p><?php blik_t( 's4.p-efac' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="hw fw"><div class="dsvc__top"><span class="num-label">03</span><span class="dsvc__tag"><?php blik_t( 's5.span-dc9e' ); ?></span></div><h3><?php blik_t( 's5.h3-24ab' ); ?></h3><p><?php blik_t( 's5.p-848e' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="fw"><div class="dsvc__top"><span class="num-label">04</span><span class="dsvc__tag"><?php blik_t( 's6.span-4ffa' ); ?></span></div><h3><?php blik_t( 's6.h3-d12c' ); ?></h3><p><?php blik_t( 's6.p-832b' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="fw link"><div class="dsvc__top"><span class="num-label">05</span><span class="dsvc__tag"><?php blik_t( 's7.span-4ffa' ); ?></span></div><h3><?php blik_t( 's7.h3-a7dd' ); ?></h3><p><?php blik_t( 's7.p-576b' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="test"><div class="dsvc__top"><span class="num-label">06</span><span class="dsvc__tag"><?php blik_t( 's8.span-e354' ); ?></span></div><h3><?php blik_t( 's8.h3-c892' ); ?></h3><p><?php blik_t( 's8.p-7852' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="test"><div class="dsvc__top"><span class="num-label">07</span><span class="dsvc__tag"><?php blik_t( 's9.span-e354' ); ?></span></div><h3><?php blik_t( 's9.h3-c15e' ); ?></h3><p><?php blik_t( 's9.p-def0' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="link"><div class="dsvc__top"><span class="num-label">08</span><span class="dsvc__tag"><?php blik_t( 's10.span-cbc0' ); ?></span></div><h3><?php blik_t( 's10.h3-407c' ); ?></h3><p><?php blik_t( 's10.p-2a20' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="link"><div class="dsvc__top"><span class="num-label">09</span><span class="dsvc__tag"><?php blik_t( 's11.span-cbc0' ); ?></span></div><h3><?php blik_t( 's11.h3-091a' ); ?></h3><p><?php blik_t( 's11.p-03b9' ); ?></p></article>
        </div>
      </section>

      <section class="dblock" id="process" data-toc-title="Как идёт проект">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'process.p-5133' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'process.h2-a6f5' ); ?></h2>
          <p data-in><?php blik_t( 'process.p-6a53' ); ?></p>
        </div>
        <ol class="dsteps" data-reveal>
          <li style="--i:0"><small>01</small><h3><?php blik_t( 'process.h3-d499' ); ?></h3><p><?php blik_t( 'process.p-4185' ); ?></p><span class="res"><?php blik_t( 'process.span-0624' ); ?></span></li>
          <li style="--i:1"><small>02</small><h3><?php blik_t( 'process.h3-48b4' ); ?></h3><p><?php blik_t( 'process.p-1814' ); ?></p><span class="res"><?php blik_t( 'process.span-23be' ); ?></span></li>
          <li style="--i:2"><small>03</small><h3><?php blik_t( 'process.h3-5eca' ); ?></h3><p><?php blik_t( 'process.p-d223' ); ?></p><span class="res"><?php blik_t( 'process.span-e747' ); ?></span></li>
          <li style="--i:3"><small>04</small><h3><?php blik_t( 'process.h3-c001' ); ?></h3><p><?php blik_t( 'process.p-2e16' ); ?></p><span class="res"><?php blik_t( 'process.span-0175' ); ?></span></li>
          <li style="--i:4"><small>05</small><h3><?php blik_t( 'process.h3-56cb' ); ?></h3><p><?php blik_t( 'process.p-b60f' ); ?></p><span class="res"><?php blik_t( 'process.span-2b00' ); ?></span></li>
        </ol>
      </section>

      <section class="dblock" id="why" data-toc-title="Почему ПКБ&nbsp;БЛИК+">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'why.p-da23' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'why.h2-0d41' ); ?></h2>
        </div>
        <div class="dwhy">
          <div class="dwhy__nums" data-stagger>
            <div data-in><b><span class="ph" title="Заглушка: сколько устройств и плат спроектировали инженеры команды"><?php blik_t( 'why.span-2002' ); ?></span></b><p><?php blik_t( 'why.p-73df' ); ?></p></div>
            <div data-in><b><span class="ph" title="Заглушка: средний опыт инженеров в разработке электроники, лет"><?php blik_t( 'why.span-2002-2' ); ?></span></b><p><?php blik_t( 'why.p-0002' ); ?></p></div>
          </div>
          <ul class="dwhy__list" data-stagger>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-3b01' ); ?></h3><p><?php blik_t( 'why.p-f2bf' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-2874' ); ?></h3><p><?php blik_t( 'why.p-fb4d' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-050f' ); ?></h3><p><?php blik_t( 'why.p-0778' ); ?></p></div></li>
          </ul>
        </div>
      </section>

      <section class="dblock" id="related" data-toc-title="Смежные направления">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'related.p-e924' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'related.h2-377b' ); ?></h2>
        </div>
        <div class="drel" data-stagger>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-industrial-automation' ) ); ?>" data-spot data-in style="--beam: var(--c1)"><span class="drel__g"><?php blik_t( 'related.span-1699' ); ?></span><h3><?php blik_t( 'related.h3-16fc' ); ?></h3><p><?php blik_t( 'related.p-a7bb' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-custom-development' ) ); ?>" data-spot data-in style="--beam: var(--c2)"><span class="drel__g"><?php blik_t( 'related.span-2644' ); ?></span><h3><?php blik_t( 'related.h3-5889' ); ?></h3><p><?php blik_t( 'related.p-09e6' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-ai' ) ); ?>" data-spot data-in style="--beam: var(--c3)"><span class="drel__g"><?php blik_t( 'related.span-44e3' ); ?></span><h3><?php blik_t( 'related.h3-1aa5' ); ?></h3><p><?php blik_t( 'related.p-484d' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-security' ) ); ?>" data-spot data-in style="--beam: var(--c4)"><span class="drel__g"><?php blik_t( 'related.span-4790' ); ?></span><h3><?php blik_t( 'related.h3-34b5' ); ?></h3><p><?php blik_t( 'related.p-c4b3' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
        </div>
      </section>

      <section class="dblock" id="faq" data-toc-title="Частые вопросы">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'faq.p-6cf6' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'faq.h2-45c3' ); ?></h2>
        </div>
        <div class="acc" data-acc="single">
          <div class="acc__item is-open"><button class="acc__q" type="button"><?php blik_t( 'faq.button-be26' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-80c5' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-ca15' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-2b92' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-d334' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-9dfa' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-d778' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-b6df' ); ?></p></div></div></div>
        </div>
      </section>

    </div>
    <aside class="toc" data-toc aria-label="Содержание страницы">
      <h4><?php blik_t( 's12.h4-5f2f' ); ?></h4>
      <div data-toc-links></div>
      <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-message="Электроника и встроенное ПО: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's12.button-7e37' ); ?></button>
    </aside>
  </div>
</div>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/direction.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/directions/electronics.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
