<?php /* Вид «404» — из site/404.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/404.css' ) ); ?>">
</head>
<body data-page="404">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">
  <section class="e404" aria-labelledby="e404-t" data-e404 data-reveal>
    <div class="e404__scene" aria-hidden="true">
      <svg class="e404__svg" viewBox="120 40 1160 480" data-e404-svg>
        <defs>
          <filter id="e404glow" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation="14"/></filter>
          <radialGradient id="e404halo"><stop offset="0" stop-color="#b4f06a" stop-opacity=".35"/><stop offset="1" stop-color="#b4f06a" stop-opacity="0"/></radialGradient>
        </defs>
        <ellipse class="e404-halo" cx="640" cy="280" rx="260" ry="200" fill="url(#e404halo)"/>

        <!-- цифры: неоновые трубки из двух тонких линий -->
        <g class="e404-digit e404-digit--on" style="--i:0">
          <path class="e404-glow" pathLength="1" d="M370 490V70L150 350H450"/>
          <path class="e404-tube" pathLength="1" d="M370 490V70L150 350H450"/>
          <path class="e404-core" pathLength="1" d="M370 490V70L150 350H450"/>
        </g>
        <g class="e404-digit e404-digit--half" style="--i:1">
          <path class="e404-glow" pathLength="1" d="M700 70C791.1 70 865 164 865 280C865 396 791.1 490 700 490C608.9 490 535 396 535 280C535 164 608.9 70 700 70Z"/>
          <path class="e404-tube" pathLength="1" d="M700 70C791.1 70 865 164 865 280C865 396 791.1 490 700 490C608.9 490 535 396 535 280C535 164 608.9 70 700 70Z"/>
          <path class="e404-core" pathLength="1" d="M700 70C791.1 70 865 164 865 280C865 396 791.1 490 700 490C608.9 490 535 396 535 280C535 164 608.9 70 700 70Z"/>
        </g>
        <g class="e404-digit e404-digit--dead" style="--i:2">
          <path class="e404-glow" pathLength="1" d="M1170 490V70L950 350H1250"/>
          <path class="e404-tube" pathLength="1" d="M1170 490V70L950 350H1250"/>
          <path class="e404-core" pathLength="1" d="M1170 490V70L950 350H1250"/>
        </g>

        <!-- линия сигнала с разрывом внутри нуля -->
        <path class="e404-wire" d="M-420 280H640"/>
        <path class="e404-wire e404-wire--r" d="M760 280H1820"/>
        <path class="e404-wave" data-e404-wave d="M-420 280H640"/>
        <path class="e404-pulse" data-e404-pulse pathLength="100" d="M-420 280H640"/>
        <path class="e404-pulse e404-pulse--r" pathLength="100" d="M760 280H1820"/>
        <path class="e404-fray" d="M640 280l17-10M640 280l19 1M640 280l14 11"/>
        <path class="e404-fray e404-fray--r" d="M760 280l-17-9M760 280l-18 3M760 280l-12 11"/>
        <path class="e404-beam" data-e404-beam d="M640 280"/>
        <g data-e404-sparks></g>
        <circle class="e404-end" cx="640" cy="280" r="4"/>
        <circle class="e404-end e404-end--r" cx="760" cy="280" r="3.5"/>
        <path class="e404-star" data-e404-star d="M640 256C640.8 270.4 649.6 279.2 664 280 649.6 280.8 640.8 289.6 640 304 639.2 289.6 630.4 280.8 616 280 630.4 279.2 639.2 270.4 640 256Z"/>
        <text class="e404-cap" x="626" y="318" text-anchor="end">сигнал</text>
        <text class="e404-cap e404-cap--r" x="774" y="318">тишина</text>
      </svg>
    </div>

    <div class="e404__text">
      <p class="eyebrow" data-in="fade"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'e404-t.p-6ab5' ); ?></p>
      <h1 class="h1" id="e404-t" data-split><?php blik_t( 'e404-t.h1-c8ba' ); ?></h1>
      <p class="lead" data-in style="--i:4"><?php blik_t( 'e404-t.p-ee28' ); ?></p>
      <div class="btns" data-in style="--i:6">
        <a class="btn" href="<?php echo esc_url( blik_url( 'index' ) ); ?>" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'e404-t.a-ef1a' ); ?></a>
        <a class="btn btn--glass" href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 'e404-t.a-1b8e' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>
      <p class="e404__alt" data-in style="--i:8"><?php blik_t( 'e404-t.p-f80d' ); ?> <a class="more" href="<?php echo esc_url( blik_url( 'contacts' ) ); ?>"><span><?php blik_t( 'e404-t.span-c9bc' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></p>
    </div>
  </section>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/404.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
