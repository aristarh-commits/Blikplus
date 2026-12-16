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
  <!-- Первый экран: знак «БЛИК+» превращается в ПКБ БЛИК+ -->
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
        <!-- Знак — видео «БЛИК+ → ПКБ БЛИК+» (компонент assets/blik/blik-transition.js, см. DESIGN.md): энергетический
             ландшафт «БЛИК+» распадается в вихрь и собирается в плату ПКБ БЛИК+, дальше по дорожкам бегут сигналы
             процессора и нейросети (круг 12 с). На телефоне — облегчённое видео; страница, открытая из файла, берёт видео
             из logo-file.js (по обычному адресу браузер его там рисовать не даёт). Если видео не запустилось
             (ошибка, запрет автозапуска) — неподвижный знак .hlogo__still. Название под знаком ведёт home.js по времени видео. -->
        <blik-transition class="hlogo__mark" src="<?php echo esc_url( blik_asset( 'blik/logo.mp4' ) ); ?>" src-small="<?php echo esc_url( blik_asset( 'blik/logo-m.mp4' ) ); ?>"></blik-transition>
        <img class="hlogo__still" src="<?php echo esc_url( blik_asset( 'blik/pkb-still.webp' ) ); ?>" alt="Знак ПКБ БЛИК+" width="800" height="800" loading="lazy">
        <i class="hlogo__sheen" aria-hidden="true"></i>
        <!-- Название: «БЛИК+» было и осталось (серебро → хром), при сборке знака сверху встаёт «ПКБ» -->
        <svg class="hlogo__word" viewBox="104 8 218 92" aria-hidden="true">
          <defs>
            <linearGradient id="wmS" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#eef1ef"/><stop offset=".55" stop-color="#a9aeab"/><stop offset="1" stop-color="#6f7471"/></linearGradient>
            <linearGradient id="wmG" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#9ee06a"/><stop offset="1" stop-color="#4f9c2b"/></linearGradient>
            <linearGradient id="wmL" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".42" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".75"/><stop offset=".58" stop-color="#fff" stop-opacity="0"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>
            <mask id="wmM" mask-type="alpha" maskUnits="userSpaceOnUse" x="100" y="0" width="230" height="110"><image x="111.75" y="14.75" width="17.25" height="21.25" href="<?php echo esc_url( blik_asset( 'img/metal-pkb-1.webp' ) ); ?>"/><image x="133.25" y="14.75" width="17.5" height="21.25" href="<?php echo esc_url( blik_asset( 'img/metal-pkb-2.webp' ) ); ?>"/><image x="152.75" y="14.75" width="15.75" height="21.25" href="<?php echo esc_url( blik_asset( 'img/metal-pkb-3.webp' ) ); ?>"/><image x="109.25" y="44" width="206.5" height="51.5" href="<?php echo esc_url( blik_asset( 'img/metal-word.webp' ) ); ?>"/></mask>
          </defs>
          <g class="hw-pkb"><g class="hw-l"><image x="111.75" y="14.75" width="17.25" height="21.25" href="<?php echo esc_url( blik_asset( 'img/metal-pkb-1.webp' ) ); ?>"/></g><g class="hw-l"><image x="133.25" y="14.75" width="17.5" height="21.25" href="<?php echo esc_url( blik_asset( 'img/metal-pkb-2.webp' ) ); ?>"/></g><g class="hw-l"><image x="152.75" y="14.75" width="15.75" height="21.25" href="<?php echo esc_url( blik_asset( 'img/metal-pkb-3.webp' ) ); ?>"/></g></g>
          <g class="hw-blik"><g class="hw-old"><g fill="url(#wmS)"><g class="hw-L"><path transform="translate(110.50 46) scale(.79)" d="M1 0H43L40 10H12V21H25C38 21 46 28 46 40.5S38 60 25 60H1ZM12 31V50H24C31 50 35 47 35 40.5S31 31 24 31Z"/></g><g class="hw-L"><path transform="translate(151.58 46) scale(.79)" d="M0 60 21 0H33L54 60H42L27 15 12 60Z"/></g><g class="hw-L"><path transform="translate(198.98 46) scale(.79)" d="M1 0H12V41L37 0H48V60H37V19L12 60H1Z"/></g><g class="hw-L"><path transform="translate(242.43 46) scale(.79)" d="M1 0H12V25H17L35 0H48L26 29 49 60H35L17 35H12V60H1Z"/></g></g><g class="hw-plus" fill="url(#wmG)"><path transform="translate(285.88 46) scale(.79)" d="M13 11H22V24H35V33H22V46H13V33H0V24H13Z"/></g></g><g class="hw-new"><image x="109.25" y="44" width="206.5" height="51.5" href="<?php echo esc_url( blik_asset( 'img/metal-word.webp' ) ); ?>"/></g></g>
          <g class="hw-light" mask="url(#wmM)"><rect class="hw-glint" x="30" y="0" width="80" height="110" fill="url(#wmL)"/></g>
        </svg>
      </div>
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
      <div class="num" data-in><b data-count><?php blik_t( 'about.b-da4b' ); ?></b><p><?php blik_t( 'about.p-f9a6' ); ?></p></div>
      <div class="num" data-in><b data-count><?php blik_t( 'about.b-356a' ); ?></b><p><?php blik_t( 'about.p-0405' ); ?></p></div>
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
<script src="<?php echo esc_url( blik_asset( 'blik/blik-transition.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/home.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
