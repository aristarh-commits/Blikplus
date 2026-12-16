<?php /* Вид «journal» — из site/journal.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/journal.css' ) ); ?>">
</head>
<body data-page="journal" style="--beam: var(--c3)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>

<main id="main">
  <!-- Первый экран -->
  <section class="phero jl-hero" aria-labelledby="jl-t">
    <div class="jl-hero__dust" aria-hidden="true"></div>
    <div class="phero__grid">
      <div class="phero__text">
        <nav class="crumbs" aria-label="Хлебные крошки" data-in="fade"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-67ad' ); ?></span></nav>
        <h1 class="h1" id="jl-t" data-split><?php blik_t( 'jl-t.h1-67ad' ); ?></h1>
        <p class="lead" data-in style="--i:4"><?php blik_t( 'jl-t.p-2b82' ); ?></p>
      </div>
    </div>
  </section>

  <!-- Записи -->
  <section class="wrap" aria-label="Записи журнала">
    <div class="jlist">
      <?php blik_part( 'journal-list' ); ?>
    </div>
  </section>
</main>

<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/cosmos.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/journal.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
