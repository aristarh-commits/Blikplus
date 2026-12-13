<?php /* Общий блок «head»
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<?php if ( function_exists( 'blik_seo_head' ) ) { blik_seo_head(); } else { blik_fallback_title(); } ?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#090b0a">
<link rel="icon" href="<?php echo esc_url( blik_asset( 'img/icon.svg' ) ); ?>" type="image/svg+xml">
<link rel="icon" href="<?php echo esc_url( blik_asset( 'img/icon-32.png' ) ); ?>" sizes="32x32">
<link rel="apple-touch-icon" href="<?php echo esc_url( blik_asset( 'img/icon-180.png' ) ); ?>">
<link rel="preload" href="<?php echo esc_url( blik_asset( 'fonts/unbounded-300-cyrillic.ce7330fd.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?php echo esc_url( blik_asset( 'fonts/unbounded-300-latin.7fb69a26.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?php echo esc_url( blik_asset( 'fonts/golos-text-400-cyrillic.9b9f7a46.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?php echo esc_url( blik_asset( 'fonts/golos-text-400-latin.ed950a11.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/fonts.css' ) ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/blik.css' ) ); ?>">
<?php wp_head(); ?>
