<?php /* Вид «journal-entry» — из site/journal/ai-meetings.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/journal.css' ) ); ?>">
</head>
<body data-page="journal" style="--beam: var(--c<?php echo esc_attr( blik_journal_beam() ); ?>)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>

<main id="main">
  <article class="jentry">
    <!-- Первый экран: галактика, в которой звёзды — нейроны -->
    <section class="jhero" aria-labelledby="j-t">
      <?php blik_part( 'journal-scene' ); ?>
      <div class="jhero__in">
        <nav class="crumbs" aria-label="Хлебные крошки" data-in="fade"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'journal' ) ); ?>"><?php blik_t( 's1.a-67ad' ); ?></a></nav>
        <?php blik_part( 'journal-meta' ); ?>
        <h1 class="h1 jhero__t" id="j-t" data-split><?php blik_part( 'journal-title' ); ?></h1>
        <?php blik_part( 'journal-lead' ); ?>
        <p class="jhero__hint" data-in="fade" style="--i:7"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span class="on-mouse"><?php blik_t( 'j-t.span-ddb0' ); ?></span><span class="on-touch"><?php blik_t( 'j-t.span-7a17' ); ?></span></p>
      </div>
      <a class="jhero__down" href="#j-body" aria-label="К&nbsp;тексту записи"><svg class="ico" aria-hidden="true"><use href="#i-down"/></svg></a>
    </section>

    <!-- Текст записи -->
    <section class="jbody wrap" id="j-body" aria-label="Текст записи">
      <div class="jbody__grid">
        <aside class="jaside" data-in="fade">
          <a class="more" href="<?php echo esc_url( blik_url( 'journal' ) ); ?>"><svg class="ico jaside__back" aria-hidden="true"><use href="#i-arrow"/></svg><span><?php blik_t( 's2.span-a4b5' ); ?></span></a>
          <button class="jshare" type="button" data-share><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg><span><?php blik_t( 's2.span-a448' ); ?></span></button>
        </aside>
        <div class="jprose prose" data-in>
          <?php blik_part( 'journal-body' ); ?>
        </div>
      </div>
    </section>

    <!-- Другая запись -->
    <?php blik_part( 'journal-next' ); ?>
  </article>
</main>

<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/cosmos.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/journal.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/journal-space.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
