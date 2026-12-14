<?php /* Вид «index» — из site/index.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/home.css' ) ); ?>">
</head>
<body data-page="home">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>

<main id="main">
  <!-- Первый экран: логотип собирается светом -->
  <section class="hero" aria-labelledby="hero-t">
    <svg class="hero__lines" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
      <defs><linearGradient id="hlg" x1="0" x2="1"><stop offset="0" stop-color="#61b239" stop-opacity="0"/><stop offset=".55" stop-color="#b4f06a"/><stop offset="1" stop-color="#61b239" stop-opacity=".1"/></linearGradient></defs>
      <path class="hl-base" d="M-40 700C260 700 520 330 900 360S1250 640 1480 520"/>
      <path class="hl-base" d="M-40 300C320 300 560 640 940 560S1240 210 1480 250"/>
      <path class="hl-glow" d="M-40 700C260 700 520 330 900 360S1250 640 1480 520"/>
      <path class="pulse" pathLength="100" d="M-40 700C260 700 520 330 900 360S1250 640 1480 520"/>
      <path class="pulse pulse--w" pathLength="100" d="M-40 300C320 300 560 640 940 560S1240 210 1480 250"/>
    </svg>

    <div class="hero__text">
      <p class="eyebrow" data-in="fade"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'hero-t.p-ace4' ); ?></p>
      <h1 class="display hero__title" id="hero-t" data-split><?php blik_t( 'hero-t.h1-1c5c' ); ?></h1>
      <p class="lead hero__lead" data-in style="--i:6"><?php blik_t( 'hero-t.p-6a5f' ); ?></p>
      <div class="btns hero__btns" data-in style="--i:8">
        <button class="btn" type="button" data-modal-open="contact" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'hero-t.button-7e37' ); ?></button>
        <a class="btn btn--glass" href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 'hero-t.a-01dd' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>
    </div>

    <div class="hlogo" data-hlogo>
      <div class="hlogo__tilt">
      <!-- Знак меняется на глазах: лента «БЛИК+» превращается в дорожки платы «ПКБ БЛИК+».
           Без скрипта и при «уменьшить движение» сразу виден новый логотип. -->
      <svg class="hlogo__svg" viewBox="110 50 420 535" aria-hidden="true">
        <defs>
          <path id="nm-o" d="M15.9 46.357V35.516L35.516 15.9H63.7V10.8L79.8 19 63.7 27.2V22.1H38.084L22.1 38.084V46.357A5.75 5.75 0 1 1 15.9 46.357ZM16.35 51.2a2.65 2.65 0 1 0 5.3 0a2.65 2.65 0 1 0-5.3 0Z"/>
          <path id="nm-i" d="M27.6 58.414V40.362L40.362 27.6H55.5L51.1 32H42.185L32 42.185V58.414A5.45 5.45 0 1 1 27.6 58.414ZM27.15 63.4a2.65 2.65 0 1 0 5.3 0a2.65 2.65 0 1 0-5.3 0Z"/>
          <linearGradient id="glintM" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".36" stop-color="#fff" stop-opacity="0"/><stop offset=".47" stop-color="#fff" stop-opacity=".35"/><stop offset=".5" stop-color="#fff" stop-opacity=".9"/><stop offset=".53" stop-color="#fff" stop-opacity=".35"/><stop offset=".64" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient><radialGradient id="headG"><stop offset="0" stop-color="#fff"/><stop offset=".18" stop-color="#f1ffd9" stop-opacity=".95"/><stop offset=".45" stop-color="#b4f06a" stop-opacity=".35"/><stop offset="1" stop-color="#61b239" stop-opacity="0"/></radialGradient><radialGradient id="headW"><stop offset="0" stop-color="#fff"/><stop offset=".18" stop-color="#fff" stop-opacity=".95"/><stop offset=".45" stop-color="#e4ebe6" stop-opacity=".3"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient><linearGradient id="glint" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".45" stop-color="#fff" stop-opacity=".0"/><stop offset=".5" stop-color="#fff" stop-opacity=".55"/><stop offset=".55" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient><radialGradient id="spec"><stop offset="0" stop-color="#fff" stop-opacity=".38"/><stop offset=".5" stop-color="#d8ffb0" stop-opacity=".1"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
          <linearGradient id="wmS" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#eef1ef"/><stop offset=".55" stop-color="#a9aeab"/><stop offset="1" stop-color="#6f7471"/></linearGradient>
          <linearGradient id="wmG" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#9ee06a"/><stop offset="1" stop-color="#4f9c2b"/></linearGradient>
          <filter id="halo" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="22"/></filter>
          <filter id="mglow" x="-30%" y="-30%" width="160%" height="160%"><feGaussianBlur stdDeviation="9"/></filter>
          <clipPath id="clipN"><use href="#nm-o" transform="translate(120 37) scale(4)"/><use href="#nm-i" transform="translate(120 37) scale(4)"/><use href="#nm-o" transform="translate(120 37) scale(4) rotate(180 50 50)"/><use href="#nm-i" transform="translate(120 37) scale(4) rotate(180 50 50)"/><path transform="translate(120 37) scale(4)" d="M47.05 38.7H52.95V47.05H61.3V52.95H52.95V61.3H47.05V52.95H38.7V47.05H47.05Z"/></clipPath>
          <filter id="haloM" x="-40%" y="-40%" width="180%" height="180%"><feGaussianBlur stdDeviation="38"/></filter>
          <filter id="revSoft" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation="10"/></filter>
          <!-- проявление: широкая полоса вдоль оси ленты с мягким фронтом; длину штриха задаёт скрипт -->
          <mask id="revG" maskUnits="userSpaceOnUse" x="-80" y="-120" width="720" height="1000"><path class="rev" filter="url(#revSoft)" data-e0="186" data-e1="45" d="M530 -100L385 16C371 28 331 59 300 85C269 111 232 141 200 170C168 199 134 233 110 260C86 287 68 308 55 330C42 352 34 371 32 390C30 409 34 430 45 445C56 460 74 472 95 480C116 488 144 492 170 495C196 498 227 498 250 497C273 496 293 491 310 488C327 485 345 480 352 478L395 463"/></mask>
          <mask id="revD" maskUnits="userSpaceOnUse" x="-80" y="-120" width="720" height="1000"><path class="rev" filter="url(#revSoft)" data-e0="140" data-e1="46" d="M90 843L200 757C217 744 267 710 300 680C333 650 372 610 400 580C428 550 451 525 470 500C489 475 505 450 515 430C525 410 530 397 530 380C530 363 525 343 515 330C505 317 489 307 470 300C451 293 425 289 400 288C375 287 345 289 320 292C295 295 272 301 250 305C228 309 196 316 185 318L140 327"/></mask>
          <!-- силуэты лент (по прозрачности картинки): для бликов и «раскалённого» металла -->
          <mask id="mG" mask-type="alpha" maskUnits="userSpaceOnUse" x="-10" y="-10" width="580" height="800"><image href="<?php echo esc_url( blik_asset( 'img/ribbon-green.webp' ) ); ?>" x="0" y="7" width="508" height="561"/></mask>
          <mask id="mD" mask-type="alpha" maskUnits="userSpaceOnUse" x="-10" y="-10" width="580" height="800"><image href="<?php echo esc_url( blik_asset( 'img/ribbon-dark.webp' ) ); ?>" x="102" y="234" width="443" height="530"/></mask>
        </defs>

        <!-- I. Прежний знак «БЛИК+» — металлические ленты (рендер docs/blik-brand/logo-blik-metal.png, слои — site/tools/ribbons.py).
             Свет обводит контур, металл проявляется вдоль ленты за огоньком, по нему проходит блик, затем металл раскаляется
             добела и перетекает в нити света. Координаты внутри группы — пиксели исходной картинки 554×773. -->
        <g class="ho" transform="translate(205.6 74.1) scale(.42)">
          <path class="ho-cl" data-cl="g" d="M385 16C371 28 331 59 300 85C269 111 232 141 200 170C168 199 134 233 110 260C86 287 68 308 55 330C42 352 34 371 32 390C30 409 34 430 45 445C56 460 74 472 95 480C116 488 144 492 170 495C196 498 227 498 250 497C273 496 293 491 310 488C327 485 345 480 352 478"/>
          <path class="ho-cl" data-cl="d" d="M200 757C217 744 267 710 300 680C333 650 372 610 400 580C428 550 451 525 470 500C489 475 505 450 515 430C525 410 530 397 530 380C530 363 525 343 515 330C505 317 489 307 470 300C451 293 425 289 400 288C375 287 345 289 320 292C295 295 272 301 250 305C228 309 196 316 185 318"/>
          <image class="ho-halo" filter="url(#haloM)" href="<?php echo esc_url( blik_asset( 'img/ribbon-green.webp' ) ); ?>" x="0" y="7" width="508" height="561"/>
          <g class="ho-halo ho-halo--d" filter="url(#haloM)"><rect x="0" y="0" width="554" height="773" fill="#dfe7e2" mask="url(#mD)"/></g>
          <g class="ho-rib" mask="url(#revD)">
            <image href="<?php echo esc_url( blik_asset( 'img/ribbon-dark.webp' ) ); ?>" x="102" y="234" width="443" height="530"/>
            <g mask="url(#mD)"><rect class="ho-glint" x="-420" y="-80" width="420" height="940" fill="url(#glintM)"/><rect class="ho-hot" x="0" y="0" width="554" height="773" fill="#fff"/></g>
          </g>
          <g class="ho-rib" mask="url(#revG)">
            <image href="<?php echo esc_url( blik_asset( 'img/ribbon-green.webp' ) ); ?>" x="0" y="7" width="508" height="561"/>
            <g mask="url(#mG)"><rect class="ho-glint" x="-420" y="-80" width="420" height="940" fill="url(#glintM)"/><rect class="ho-hot" x="0" y="0" width="554" height="773" fill="#f1ffdc"/></g>
          </g>
          <path class="ho-line" pathLength="1" d="M330.0 9.0L503.0 9.7L504.1 13.0L501.0 15.8L483.0 28.0L384.0 104.2L337.0 138.2L332.0 143.0L330.0 143.4L313.0 158.0L262.0 197.0L209.1 241.0L151.7 293.0L103.0 341.5L85.0 363.0L67.1 391.0L60.0 409.0L62.0 414.4L69.0 418.6L73.0 422.9L94.0 429.0L118.0 433.0L136.0 435.0L157.0 434.9L165.0 436.8L209.0 436.9L210.0 434.1L221.0 423.0L223.0 423.0L221.0 412.0L221.0 406.0L223.0 402.0L228.0 398.0L233.0 398.0L261.8 415.0L263.0 417.0L287.0 431.8L293.0 437.0L298.0 438.8L316.0 451.9L320.0 452.8L326.0 458.0L329.7 459.0L340.0 467.0L342.0 466.6L349.3 472.0L353.0 479.0L350.0 487.0L234.0 565.0L228.0 565.0L224.0 562.0L222.0 558.0L223.9 538.0L211.5 526.0L212.0 525.0L155.0 524.0L116.0 520.0L78.0 509.0L60.0 499.0L58.0 499.5L58.0 498.0L50.0 492.0L48.3 492.0L45.0 488.0L44.0 489.4L42.4 489.0L37.7 483.0L39.0 482.0L32.0 476.9L33.0 475.0L23.6 464.0L24.0 462.0L16.0 446.0L8.0 420.0L6.0 400.0L3.6 396.0L3.5 366.0L4.0 364.0L6.0 364.0L9.0 345.0L18.0 320.0L39.0 285.0L39.6 281.0L51.0 267.0L63.6 247.0L69.4 241.0L69.6 239.0L73.6 236.0L96.0 205.0L104.0 197.0L103.6 195.0L107.0 192.4L107.6 190.0L111.8 187.0L111.6 185.0L116.0 182.0L119.6 175.0L125.8 170.0L130.0 163.1L137.5 155.0L137.6 153.0L147.3 143.0L147.6 141.0L154.3 135.0L154.6 133.0L160.0 128.4L172.0 113.0L185.3 99.0L186.0 96.6L193.0 90.3L193.6 88.0L206.3 75.0L207.5 72.0L215.4 65.0L216.5 62.0L230.3 49.0L233.0 44.5L236.0 43.3L244.0 34.6L255.0 27.2L277.4 16.0L302.0 9.9Z"/>
          <path class="ho-line ho-line--d" pathLength="1" d="M178.0 700.3L196.6 686.0L326.0 583.7L389.0 527.5L443.0 476.6L475.6 442.0L492.8 420.0L471.0 397.3L450.0 385.0L414.0 374.0L359.0 366.0L329.0 364.0L319.0 364.9L309.3 375.0L310.0 398.0L309.0 401.0L305.0 403.9L301.0 404.0L182.0 323.0L181.0 317.0L188.0 312.2L246.0 275.0L302.0 237.1L312.0 237.0L313.0 245.0L310.0 262.0L310.3 267.0L311.0 269.0L315.0 270.0L318.0 274.9L322.0 277.9L393.0 283.3L436.0 291.1L463.0 299.2L481.0 308.0L492.0 316.0L501.0 325.1L510.0 339.8L513.0 341.0L517.7 346.0L520.0 345.0L523.0 346.0L528.9 359.0L535.8 380.0L540.4 405.0L540.7 443.0L536.8 464.0L532.0 478.0L524.0 495.0L512.0 515.0L482.0 556.0L428.0 621.0L365.0 692.0L360.0 694.0L350.0 705.0L348.0 705.5L315.0 736.6L308.0 745.0L288.0 755.0L267.0 759.5L106.0 759.9L105.0 757.0L142.0 728.1L173.4 701.0Z"/>
          <g class="ho-head"><circle r="46" fill="url(#headG)"/></g>
          <g class="ho-head"><circle r="46" fill="url(#headW)"/></g>
          <path class="ho-spark" d="M352.0 452.0C353.3 466.3 363.7 476.7 378.0 478.0C363.7 479.3 353.3 489.7 352.0 504.0C350.7 489.7 340.3 479.3 326.0 478.0C340.3 476.7 350.7 466.3 352.0 452.0Z"/>
          <path class="ho-spark ho-spark--d" d="M183.0 292.0C184.3 306.3 194.7 316.7 209.0 318.0C194.7 319.3 184.3 329.7 183.0 344.0C181.7 329.7 171.3 319.3 157.0 318.0C171.3 316.7 181.7 306.3 183.0 292.0Z"/>
        </g>

        <!-- II. Свет перестраивается: ленты превращаются в дорожки (точки рисует скрипт) -->
        <g class="hm">
          <g class="hm__halo" filter="url(#mglow)"><path class="hm-g"/><path class="hm-g"/><path class="hm-w"/><path class="hm-w"/></g>
          <g class="hm__core"><path class="hm-g"/><path class="hm-g"/><path class="hm-w"/><path class="hm-w"/></g>
        </g>

        <!-- III. Новый знак ПКБ БЛИК+ -->
        <use class="hn-halo" href="#nm-o" transform="translate(120 37) scale(4)" filter="url(#halo)"/>
        <g class="hn" transform="translate(120 37) scale(4)">
          <g class="hn-tr" fill="#83C85D" fill-rule="evenodd"><use href="#nm-o"/><use href="#nm-i"/></g>
          <g class="hn-tr hn-tr--w" fill="#F3F6EE" fill-rule="evenodd" transform="rotate(180 50 50)"><use href="#nm-o"/><use href="#nm-i"/></g>
          <path class="hn-plus" fill="#F3F6EE" d="M47.05 38.7H52.95V47.05H61.3V52.95H52.95V61.3H47.05V52.95H38.7V47.05H47.05Z"/>
          <g class="hn-run"><path pathLength="100" d="M19 51.2V36.8L36.8 19H72"/><path pathLength="100" d="M29.8 63.4V41.3L41.3 29.8H51.5"/><g transform="rotate(180 50 50)"><path class="w" pathLength="100" d="M19 51.2V36.8L36.8 19H72"/><path class="w" pathLength="100" d="M29.8 63.4V41.3L41.3 29.8H51.5"/></g></g>
          <g class="hn-ping"><circle cx="19" cy="51.2" r="5.75"/><circle cx="29.8" cy="63.4" r="5.45"/><circle class="w" cx="81" cy="48.8" r="5.75"/><circle class="w" cx="70.2" cy="36.6" r="5.45"/></g>
        </g>
        <g class="hn-light" clip-path="url(#clipN)"><rect class="hn-glint" x="-200" y="0" width="420" height="700" fill="url(#glint)"/><circle class="hl-spec" cx="320" cy="237" r="150" fill="url(#spec)"/></g>
        <path class="hx-spark" d="M320 213C321.6 230.6 334.4 243.4 352 245 334.4 246.6 321.6 259.4 320 277 318.4 259.4 305.6 246.6 288 245 305.6 243.4 318.4 230.6 320 213Z"/>

        <!-- Название: «БЛИК+» было и осталось, сверху встаёт «ПКБ» -->
        <g class="hw" transform="translate(12 413.5) scale(1.45)" fill-rule="evenodd">
          <g class="hw-pkb" fill="#F3F6EE"><g class="hw-l"><path transform="translate(111.50000 34) scale(0.01171875 -0.01171875)" d="M1317 0H1077V1257H432V0H193V1462H1317Z"/></g><g class="hw-l"><path transform="translate(133.18359 34) scale(0.01171875 -0.01171875)" d="M1315 0H1034L432 741V0H193V1462H432V754L1024 1462H1286L696 756Z"/></g><g class="hw-l"><path transform="translate(152.59375 34) scale(0.01171875 -0.01171875)" d="M1182 440Q1182 0 618 0H193V1462H1085V1257H432V868H606Q1182 868 1182 440ZM432 201H604Q776 201 856.0 257.5Q936 314 936 440Q936 561 855.5 614.5Q775 668 575 668H432Z"/></g></g>
          <g class="hw-blik"><g class="hw-old"><g fill="url(#wmS)"><g class="hw-L"><path transform="translate(110.50 46) scale(.79)" d="M1 0H43L40 10H12V21H25C38 21 46 28 46 40.5S38 60 25 60H1ZM12 31V50H24C31 50 35 47 35 40.5S31 31 24 31Z"/></g><g class="hw-L"><path transform="translate(151.58 46) scale(.79)" d="M0 60 21 0H33L54 60H42L27 15 12 60Z"/></g><g class="hw-L"><path transform="translate(198.98 46) scale(.79)" d="M1 0H12V41L37 0H48V60H37V19L12 60H1Z"/></g><g class="hw-L"><path transform="translate(242.43 46) scale(.79)" d="M1 0H12V25H17L35 0H48L26 29 49 60H35L17 35H12V60H1Z"/></g></g><g class="hw-plus" fill="url(#wmG)"><path transform="translate(285.88 46) scale(.79)" d="M13 11H22V24H35V33H22V46H13V33H0V24H13Z"/></g></g><g class="hw-new"><g fill="#F3F6EE"><g class="hw-L"><path transform="translate(110.50 46) scale(.79)" d="M1 0H43L40 10H12V21H25C38 21 46 28 46 40.5S38 60 25 60H1ZM12 31V50H24C31 50 35 47 35 40.5S31 31 24 31Z"/></g><g class="hw-L"><path transform="translate(151.58 46) scale(.79)" d="M0 60 21 0H33L54 60H42L27 15 12 60Z"/></g><g class="hw-L"><path transform="translate(198.98 46) scale(.79)" d="M1 0H12V41L37 0H48V60H37V19L12 60H1Z"/></g><g class="hw-L"><path transform="translate(242.43 46) scale(.79)" d="M1 0H12V25H17L35 0H48L26 29 49 60H35L17 35H12V60H1Z"/></g></g><g class="hw-plus" fill="#83C85D"><path transform="translate(285.88 46) scale(.79)" d="M13 11H22V24H35V33H22V46H13V33H0V24H13Z"/></g></g></g>
        </g>
      </svg>
      </div>
      <p class="hlogo__cap"><span aria-hidden="true"><i></i>данные</span><span aria-hidden="true"><i></i>управление</span><button class="hlogo__replay" type="button" data-hlogo-replay hidden><svg class="ico" aria-hidden="true" viewBox="0 0 24 24"><path d="M4 12a8 8 0 1 0 2.4-5.7M4 4v4.5h4.5"/></svg><?php blik_t( 'hero-t.button-8c7e' ); ?></button></p>
    </div>

    <div class="hero__foot" data-in="fade" style="--i:10">
      <dl class="hero__facts">
        <div><dt>9</dt><dd><?php blik_t( 'hero-t.dd-eef0' ); ?></dd></div>
        <div><dt>4</dt><dd><?php blik_t( 'hero-t.dd-0924' ); ?></dd></div>
        <div><dt>1</dt><dd><?php blik_t( 'hero-t.dd-605c' ); ?></dd></div>
      </dl>
      <a class="hero__scroll" href="#about"><span><?php blik_t( 'hero-t.span-ca32' ); ?></span><i></i></a>
    </div>
  </section>

  <!-- Бегущая строка направлений -->
  <div class="band-marquee marquee" data-marquee role="marquee" aria-label="Направления ПКБ&nbsp;БЛИК+">
    <div class="marquee__track" style="--dur: 60s">
      <span><?php blik_t( 'page.span-3884' ); ?><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg></span>
      <span><?php blik_t( 'page.span-16fc' ); ?><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg></span>
      <span><?php blik_t( 'page.span-b912' ); ?><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg></span>
      <span><?php blik_t( 'page.span-3efd' ); ?><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg></span>
      <span><?php blik_t( 'page.span-e2ad' ); ?><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg></span>
      <span><?php blik_t( 'page.span-d68a' ); ?><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg></span>
      <span><?php blik_t( 'page.span-6cdd' ); ?><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg></span>
      <span><?php blik_t( 'page.span-1aa5' ); ?><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg></span>
      <span><?php blik_t( 'page.span-1b9e' ); ?><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg></span>
      <span><?php blik_t( 'page.span-34b5' ); ?><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg></span>
    </div>
  </div>

  <!-- Кто мы + цифры -->
  <section class="sec wrap" id="about" aria-labelledby="about-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'about.p-2530' ); ?></p>
        <h2 class="h2" id="about-t" data-split><?php blik_t( 'about.h2-2ab5' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'about.p-40e5' ); ?></p>
    </div>
    <div class="nums" data-stagger>
      <div class="num" data-in><b data-count><?php blik_t( 'about.b-0ade' ); ?></b><p><?php blik_t( 'about.p-3352' ); ?></p></div>
      <div class="num" data-in><b data-count><?php blik_t( 'about.b-1b64' ); ?></b><p><?php blik_t( 'about.p-e695' ); ?></p></div>
      <div class="num" data-in><b><?php blik_t( 'about.b-2002' ); ?></b><p><?php blik_t( 'about.p-2284' ); ?></p></div>
      <div class="num" data-in><b><?php blik_t( 'about.b-d50f' ); ?></b><p><?php blik_t( 'about.p-a201' ); ?></p></div>
    </div>
  </section>

  <!-- Спектр направлений -->
  <section class="sec wrap" id="spectrum" aria-labelledby="sp-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'spectrum.p-1776' ); ?></p>
        <h2 class="h2" id="sp-t" data-sweep><?php blik_t( 'spectrum.h2-89d4' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'spectrum.p-ab74' ); ?></p>
    </div>
    <div class="spectrum" data-in data-spectrum>
      <article class="band on" style="--beam: var(--c1)" tabindex="0">
        <span class="band__n">01</span>
        <h3 class="band__t"><?php blik_t( 's1.h3-1699' ); ?></h3>
        <div class="band__body"><div>
          <p><?php blik_t( 's1.p-a3dd' ); ?></p>
          <ul>
            <li><a href="<?php echo esc_url( blik_url( 'direction-electronics' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's1.a-3884' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
            <li><a href="<?php echo esc_url( blik_url( 'direction-industrial-automation' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's1.a-16fc' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
            <li><a href="<?php echo esc_url( blik_url( 'direction-mes' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's1.a-68cd' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
          </ul>
        </div></div>
      </article>
      <article class="band" style="--beam: var(--c2)" tabindex="0">
        <span class="band__n">02</span>
        <h3 class="band__t"><?php blik_t( 's2.h3-2644' ); ?></h3>
        <div class="band__body"><div>
          <p><?php blik_t( 's2.p-c202' ); ?></p>
          <ul>
            <li><a href="<?php echo esc_url( blik_url( 'direction-consulting' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.a-f555' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
            <li><a href="<?php echo esc_url( blik_url( 'direction-business-apps' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.a-9256' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
            <li><a href="<?php echo esc_url( blik_url( 'direction-custom-development' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.a-5889' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
          </ul>
        </div></div>
      </article>
      <article class="band" style="--beam: var(--c3)" tabindex="0">
        <span class="band__n">03</span>
        <h3 class="band__t"><?php blik_t( 's3.h3-44e3' ); ?></h3>
        <div class="band__body"><div>
          <p><?php blik_t( 's3.p-70cf' ); ?></p>
          <ul>
            <li><a href="<?php echo esc_url( blik_url( 'direction-analytics' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's3.a-a7c9' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
            <li><a href="<?php echo esc_url( blik_url( 'direction-ai' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's3.a-1aa5' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
          </ul>
        </div></div>
      </article>
      <article class="band" style="--beam: var(--c4)" tabindex="0">
        <span class="band__n">04</span>
        <h3 class="band__t"><?php blik_t( 's4.h3-4790' ); ?></h3>
        <div class="band__body"><div>
          <p><?php blik_t( 's4.p-c814' ); ?></p>
          <ul>
            <li><a href="<?php echo esc_url( blik_url( 'direction-infrastructure' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's4.a-1b9e' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
            <li><a href="<?php echo esc_url( blik_url( 'direction-security' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's4.a-34b5' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></li>
          </ul>
        </div></div>
      </article>
    </div>
    <p class="spectrum__all" data-in><a class="more" href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><span><?php blik_t( 'spectrum.span-1b8e' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></p>
  </section>

  <!-- Форматы работы -->
  <section class="sec wrap" aria-labelledby="fmt-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'fmt-t.p-e30d' ); ?></p>
        <h2 class="h2" id="fmt-t" data-split><?php blik_t( 'fmt-t.h2-3f75' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'fmt-t.p-2dfe' ); ?></p>
    </div>
    <div class="cards formats" data-stagger>
      <article class="glass card fmt" data-spot data-in>
        <svg class="fmt__art" viewBox="0 0 240 120" aria-hidden="true">
          <path class="fmt__w" d="M20 60H220"/>
          <circle class="fmt__n fmt__n--on" cx="120" cy="60" r="10"/>
          <path class="pulse" pathLength="100" d="M20 60H220"/>
        </svg>
        <span class="num-label">01</span>
        <h3><?php blik_t( 's5.h3-e198' ); ?></h3>
        <p><?php blik_t( 's5.p-598f' ); ?></p>
        <button class="more" type="button" data-modal-open="contact" data-topic="task"><span><?php blik_t( 's5.span-7e37' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></button>
      </article>
      <article class="glass card fmt" data-spot data-in>
        <svg class="fmt__art" viewBox="0 0 240 120" aria-hidden="true">
          <path class="fmt__w" d="M40 30L120 60L200 30M40 90L120 60L200 90M40 30V90M200 30V90"/>
          <circle class="fmt__n" cx="40" cy="30" r="7"/><circle class="fmt__n" cx="200" cy="30" r="7"/><circle class="fmt__n" cx="40" cy="90" r="7"/><circle class="fmt__n" cx="200" cy="90" r="7"/>
          <circle class="fmt__n fmt__n--on" cx="120" cy="60" r="10"/>
          <path class="pulse" pathLength="100" d="M40 30L120 60L200 90"/>
          <path class="pulse pulse--w" pathLength="100" d="M40 90L120 60L200 30"/>
        </svg>
        <span class="num-label">02</span>
        <h3><?php blik_t( 's6.h3-6144' ); ?></h3>
        <p><?php blik_t( 's6.p-2dcb' ); ?></p>
        <button class="more" type="button" data-modal-open="contact" data-topic="complex"><span><?php blik_t( 's6.span-0407' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></button>
      </article>
      <article class="glass card fmt" data-spot data-in>
        <svg class="fmt__art" viewBox="0 0 240 120" aria-hidden="true">
          <path class="fmt__w" d="M20 25C90 25 100 60 150 60M20 95C90 95 100 60 150 60M150 60H220"/>
          <path class="pulse" pathLength="100" d="M20 25C90 25 100 60 150 60H220"/>
          <path class="pulse pulse--w" pathLength="100" d="M20 95C90 95 100 60 150 60H220"/>
          <path class="fmt__star" d="M150.0 48.0C150.6 54.6 155.4 59.4 162.0 60.0 155.4 60.6 150.6 65.4 150.0 72.0 149.4 65.4 144.6 60.6 138.0 60.0 144.6 59.4 149.4 54.6 150.0 48.0Z"/>
        </svg>
        <span class="num-label">03</span>
        <h3><?php blik_t( 's7.h3-1516' ); ?></h3>
        <p><?php blik_t( 's7.p-ee4a' ); ?></p>
        <a class="more" href="<?php echo esc_url( blik_url( 'partnership' ) ); ?>"><span><?php blik_t( 's7.span-3387' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </article>
    </div>
  </section>

  <!-- Поток сигнала: цех и офис -->
  <section class="sec sec--alt wrap" aria-labelledby="sig-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'sig-t.p-90ae' ); ?></p>
        <h2 class="h2" id="sig-t" data-sweep><?php blik_t( 'sig-t.h2-e96c' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'sig-t.p-dee1' ); ?></p>
    </div>
    <div class="signal" data-in>
      <div class="wire wire--d"><i style="--d:0"></i><i style="--d:1"></i><i style="--d:2"></i><i style="--d:3"></i></div>
      <div class="wire wire--c"><i style="--d:0"></i><i style="--d:1.7"></i><i style="--d:3.4"></i></div>
      <div class="node" style="--i:0"><h3><?php blik_t( 'sig-t.h3-2cf0' ); ?></h3><p><?php blik_t( 'sig-t.p-4ae1' ); ?></p></div>
      <div class="node" style="--i:1"><h3><?php blik_t( 'sig-t.h3-171d' ); ?></h3><p><?php blik_t( 'sig-t.p-4aca' ); ?></p></div>
      <div class="node" style="--i:2"><h3><?php blik_t( 'sig-t.h3-03f2' ); ?></h3><p><?php blik_t( 'sig-t.p-b912' ); ?></p></div>
      <div class="node" style="--i:3"><h3><?php blik_t( 'sig-t.h3-5f82' ); ?></h3><p><?php blik_t( 'sig-t.p-6ab6' ); ?></p></div>
    </div>
    <div class="legend"><span><?php blik_t( 'sig-t.span-d8e5' ); ?></span><span><?php blik_t( 'sig-t.span-81ed' ); ?></span></div>
    <div class="pairs" data-stagger>
      <div class="pair" data-in><b><?php blik_t( 'sig-t.b-b773' ); ?></b><span><?php blik_t( 'sig-t.span-a94f' ); ?></span></div>
      <div class="pair" data-in><b><?php blik_t( 'sig-t.b-a234' ); ?></b><span><?php blik_t( 'sig-t.span-6a70' ); ?></span></div>
      <div class="pair" data-in><b><?php blik_t( 'sig-t.b-03bc' ); ?></b><span><?php blik_t( 'sig-t.span-114c' ); ?></span></div>
      <div class="pair" data-in><b><?php blik_t( 'sig-t.b-5a27' ); ?></b><span><?php blik_t( 'sig-t.span-a68b' ); ?></span></div>
    </div>
  </section>

  <!-- Световой путь -->
  <section class="sec wrap" aria-labelledby="path-t">
    <div class="split">
      <div class="split__head">
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'path-t.p-22f3' ); ?></p>
        <h2 class="h2" id="path-t" data-split><?php blik_t( 'path-t.h2-76ce' ); ?></h2>
        <p class="lead" data-in><?php blik_t( 'path-t.p-1779' ); ?></p>
        <p data-in><a class="more" href="<?php echo esc_url( blik_url( 'approach' ) ); ?>"><span><?php blik_t( 'path-t.span-864e' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></p>
      </div>
      <ol class="path" data-progress>
        <li class="step"><small><?php blik_t( 'path-t.small-6876' ); ?></small><h3><?php blik_t( 'path-t.h3-d499' ); ?></h3><p><?php blik_t( 'path-t.p-fff1' ); ?></p><span class="res"><?php blik_t( 'path-t.span-9b00' ); ?></span></li>
        <li class="step"><small><?php blik_t( 'path-t.small-59b5' ); ?></small><h3><?php blik_t( 'path-t.h3-48b4' ); ?></h3><p><?php blik_t( 'path-t.p-d732' ); ?></p><span class="res"><?php blik_t( 'path-t.span-35b3' ); ?></span></li>
        <li class="step"><small><?php blik_t( 'path-t.small-212c' ); ?></small><h3><?php blik_t( 'path-t.h3-5eca' ); ?></h3><p><?php blik_t( 'path-t.p-cad7' ); ?></p><span class="res"><?php blik_t( 'path-t.span-7746' ); ?></span></li>
        <li class="step"><small><?php blik_t( 'path-t.small-e6ce' ); ?></small><h3><?php blik_t( 'path-t.h3-c001' ); ?></h3><p><?php blik_t( 'path-t.p-8b72' ); ?></p><span class="res"><?php blik_t( 'path-t.span-1d54' ); ?></span></li>
        <li class="step"><small><?php blik_t( 'path-t.small-b35f' ); ?></small><h3><?php blik_t( 'path-t.h3-f013' ); ?></h3><p><?php blik_t( 'path-t.p-9658' ); ?></p><span class="res"><?php blik_t( 'path-t.span-83ae' ); ?></span></li>
      </ol>
    </div>
  </section>

  <!-- Проверки -->
  <section class="sec wrap" aria-labelledby="chk-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'chk-t.p-320c' ); ?></p>
        <h2 class="h2" id="chk-t" data-sweep><?php blik_t( 'chk-t.h2-ef30' ); ?></h2>
      </div>
    </div>
    <div class="cards cards--2 checks" data-stagger>
      <article class="glass card" data-spot data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><h3><?php blik_t( 's8.h3-76e1' ); ?></h3><p><?php blik_t( 's8.p-88b7' ); ?></p></article>
      <article class="glass card" data-spot data-in style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><h3><?php blik_t( 's9.h3-562b' ); ?></h3><p><?php blik_t( 's9.p-6696' ); ?></p></article>
      <article class="glass card" data-spot data-in style="--beam: var(--c3)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><h3><?php blik_t( 's10.h3-0eda' ); ?></h3><p><?php blik_t( 's10.p-ab67' ); ?></p></article>
      <article class="glass card" data-spot data-in style="--beam: var(--c4)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><h3><?php blik_t( 's11.h3-581a' ); ?></h3><p><?php blik_t( 's11.p-bf0c' ); ?></p></article>
    </div>
  </section>

  <!-- Два луча -->
  <section class="sec wrap" aria-labelledby="bm-t">
    <div class="beams" data-in data-beams>
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'bm-t.p-1516' ); ?></p>
        <h2 class="h2" id="bm-t" data-split><?php blik_t( 'bm-t.h2-78e3' ); ?></h2>
        <ol class="beam-notes">
          <li><b>01</b><div><h3><?php blik_t( 'bm-t.h3-4e0d' ); ?></h3><p><?php blik_t( 'bm-t.p-25a4' ); ?></p></div></li>
          <li><b>02</b><div><h3><?php blik_t( 'bm-t.h3-77ff' ); ?></h3><p><?php blik_t( 'bm-t.p-4a97' ); ?></p></div></li>
          <li><b>03</b><div><h3><?php blik_t( 'bm-t.h3-c14c' ); ?></h3><p><?php blik_t( 'bm-t.p-30fe' ); ?></p></div></li>
        </ol>
        <p class="beams__more"><a class="more" href="<?php echo esc_url( blik_url( 'partnership' ) ); ?>"><span><?php blik_t( 'bm-t.span-213c' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></p>
      </div>
      <svg class="beams__svg" viewBox="0 0 760 400" role="img" aria-label="Две линии сходятся в знаке ПКБ&nbsp;БЛИК+ и продолжаются одной">
        <defs><linearGradient id="gradOut" gradientUnits="userSpaceOnUse" x1="470" y1="0" x2="760" y2="0"><stop offset="0" stop-color="#fff"/><stop offset="1" stop-color="#b4f06a" stop-opacity="0"/></linearGradient></defs>
        <path class="bA" pathLength="1" d="M10 60C200 60 300 200 470 200"/>
        <path class="bB" pathLength="1" d="M10 340C200 340 300 200 470 200"/>
        <path class="bC" pathLength="1" d="M470 200H760"/>
        <text x="10" y="40" class="tl">Ваша команда</text>
        <text x="10" y="380" class="tl">ПКБ&nbsp;БЛИК+</text>
        <text x="540" y="180" class="tl">Одна система</text>
        <text x="540" y="232">интерфейс · стенд · запуск</text>
        <g class="star"><circle cx="470" cy="200" r="44" fill="rgb(180 240 106 / 14%)"/><image href="<?php echo esc_url( blik_asset( 'img/logo-mark-ondark.svg' ) ); ?>" x="444" y="174" width="52" height="52"/></g>
      </svg>
    </div>
  </section>

<?php blik_part( 'cta' ); ?>
</main>

<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/home.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
