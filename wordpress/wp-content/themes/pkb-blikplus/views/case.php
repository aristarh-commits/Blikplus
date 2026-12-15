<?php /* Вид «case» — из site/cases/plan-fact-shift.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/case.css' ) ); ?>">
</head>
<body data-page="cases" style="--beam: var(--c<?php echo esc_attr( blik_case_beam() ); ?>)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">
  <!-- Шапка решения -->
  <section class="phero ex-hero" aria-labelledby="ex-t">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'cases' ) ); ?>"><?php blik_t( 's1.a-1ec7' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-0fb7' ); ?></span></nav>
    <h1 class="h1" id="ex-t" data-split data-wp-bind="title"><?php blik_t( 'ex-t.h1-a19a' ); ?></h1>
    <div class="ex-hero__row">
      <p class="lead" data-in><?php blik_t( 'ex-t.p-8423' ); ?></p>
      <div class="btns" data-in style="--i:2"><button class="btn" type="button" data-modal-open="contact" data-topic="task" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'ex-t.button-e809' ); ?></button></div>
    </div>
    <?php blik_part( 'case-cover' ); ?>
    <dl class="pass" data-stagger>
      <div data-in><dt><?php blik_t( 'ex-t.dt-e719' ); ?></dt><dd><?php blik_t( 'ex-t.dd-2c02' ); ?></dd></div>
      <div data-in><dt><?php blik_t( 'ex-t.dt-679f' ); ?></dt><dd><?php blik_t( 'ex-t.dd-b8a7' ); ?></dd></div>
      <?php blik_part( 'case-dirs' ); ?>
      <div data-in><dt><?php blik_t( 'ex-t.dt-80fd' ); ?></dt><dd><?php blik_t( 'ex-t.dd-532d' ); ?></dd></div>
    </dl>
  </section>

  <!-- Тело решения с содержанием -->
  <section class="sec wrap ex-body" aria-label="Описание решения">
    <div class="inner">
      <div>
        <!-- Задача -->
        <section class="ex-sec" id="task" data-toc-title="Задача" aria-labelledby="task-t">
          <div class="ex-sec__h"><small aria-hidden="true"></small><h2 id="task-t"><?php blik_t( 'task.h2-4a19' ); ?></h2></div>
          <p class="ex-text" data-in><?php blik_t( 'task.p-6d6d' ); ?></p>
          <div class="ex-pains" data-stagger>
            <div class="ex-pain" data-in>
              <svg viewBox="0 0 200 24" preserveAspectRatio="none" aria-hidden="true"><path class="w" d="M2 12H88M112 12H198"/><path class="p" pathLength="100" d="M2 12H88"/><path class="x" d="M95 5l10 14M105 5l-10 14"/></svg>
              <h3><?php blik_t( 'task.h3-16ce' ); ?></h3><p><?php blik_t( 'task.p-f22b' ); ?></p>
            </div>
            <div class="ex-pain" data-in>
              <svg viewBox="0 0 200 24" preserveAspectRatio="none" aria-hidden="true"><path class="w" d="M2 12H128M152 12H198"/><path class="p" pathLength="100" d="M2 12H128" style="animation-delay:-1s"/><path class="x" d="M135 5l10 14M145 5l-10 14" style="animation-delay:-1s"/></svg>
              <h3><?php blik_t( 'task.h3-32fe' ); ?></h3><p><?php blik_t( 'task.p-ca1b' ); ?></p>
            </div>
            <div class="ex-pain" data-in>
              <svg viewBox="0 0 200 24" preserveAspectRatio="none" aria-hidden="true"><path class="w" d="M2 12H48M72 12H198"/><path class="p" pathLength="100" d="M2 12H48" style="animation-delay:-2s"/><path class="x" d="M55 5l10 14M65 5l-10 14" style="animation-delay:-2s"/></svg>
              <h3><?php blik_t( 'task.h3-bf4e' ); ?></h3><p><?php blik_t( 'task.p-6a03' ); ?></p>
            </div>
          </div>
          <p class="ex-goal" data-in><?php blik_t( 'task.p-b262' ); ?></p>
        </section>

        <!-- Что делаем -->
        <section class="ex-sec" id="done" data-toc-title="Что делаем" aria-labelledby="done-t">
          <div class="ex-sec__h"><small aria-hidden="true"></small><h2 id="done-t"><?php blik_t( 'done.h2-81a5' ); ?></h2></div>
          <ol class="ex-steps" data-stagger>
            <li data-in><b>01</b><div><h3><?php blik_t( 'done.h3-a8ef' ); ?></h3><p><?php blik_t( 'done.p-e7e8' ); ?></p></div><span class="chip"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'done.span-d499' ); ?></span></li>
            <li data-in><b>02</b><div><h3><?php blik_t( 'done.h3-62e8' ); ?></h3><p><?php blik_t( 'done.p-3cf4' ); ?></p></div><span class="chip"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'done.span-4aca' ); ?></span></li>
            <li data-in><b>03</b><div><h3><?php blik_t( 'done.h3-9c39' ); ?></h3><p><?php blik_t( 'done.p-be8c' ); ?></p></div><span class="chip"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'done.span-b912' ); ?></span></li>
            <li data-in><b>04</b><div><h3><?php blik_t( 'done.h3-8dcd' ); ?></h3><p><?php blik_t( 'done.p-1022' ); ?></p></div><span class="chip"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'done.span-e2ad' ); ?></span></li>
            <li data-in><b>05</b><div><h3><?php blik_t( 'done.h3-5e69' ); ?></h3><p><?php blik_t( 'done.p-dff9' ); ?></p></div><span class="chip"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'done.span-b912-2' ); ?></span></li>
          </ol>
        </section>

        <!-- Схема решения: было / стало (в WordPress — только у этого решения) -->
        <?php blik_part( 'case-scheme' ); ?>

        <!-- Как проверяем -->
        <section class="ex-sec" id="check" data-toc-title="Как проверяем" aria-labelledby="check-t">
          <div class="ex-sec__h"><small aria-hidden="true"></small><h2 id="check-t"><?php blik_t( 'check.h2-320c' ); ?></h2></div>
          <ul class="ex-checks" data-stagger>
            <li data-in><svg viewBox="0 0 56 56" aria-hidden="true"><circle class="ring" cx="28" cy="28" r="26"/><path class="arc draw" pathLength="1" d="M28 2a26 26 0 1 1 0 52a26 26 0 1 1 0-52"/><path class="tick draw" pathLength="1" d="m18 29 7 7 13-15"/></svg><div><small><?php blik_t( 'check.small-5eca' ); ?></small><h3><?php blik_t( 'check.h3-62e5' ); ?></h3><p><?php blik_t( 'check.p-496c' ); ?></p></div></li>
            <li data-in><svg viewBox="0 0 56 56" aria-hidden="true"><circle class="ring" cx="28" cy="28" r="26"/><path class="arc draw" pathLength="1" d="M28 2a26 26 0 1 1 0 52a26 26 0 1 1 0-52"/><path class="tick draw" pathLength="1" d="m18 29 7 7 13-15"/></svg><div><small><?php blik_t( 'check.small-98db' ); ?></small><h3><?php blik_t( 'check.h3-1f1d' ); ?></h3><p><?php blik_t( 'check.p-0a0b' ); ?></p></div></li>
            <li data-in><svg viewBox="0 0 56 56" aria-hidden="true"><circle class="ring" cx="28" cy="28" r="26"/><path class="arc draw" pathLength="1" d="M28 2a26 26 0 1 1 0 52a26 26 0 1 1 0-52"/><path class="tick draw" pathLength="1" d="m18 29 7 7 13-15"/></svg><div><small><?php blik_t( 'check.small-88fe' ); ?></small><h3><?php blik_t( 'check.h3-5e22' ); ?></h3><p><?php blik_t( 'check.p-c994' ); ?></p></div></li>
            <li data-in><svg viewBox="0 0 56 56" aria-hidden="true"><circle class="ring" cx="28" cy="28" r="26"/><path class="arc draw" pathLength="1" d="M28 2a26 26 0 1 1 0 52a26 26 0 1 1 0-52"/><path class="tick draw" pathLength="1" d="m18 29 7 7 13-15"/></svg><div><small><?php blik_t( 'check.small-3f17' ); ?></small><h3><?php blik_t( 'check.h3-d6e9' ); ?></h3><p><?php blik_t( 'check.p-2ef0' ); ?></p></div></li>
          </ul>
        </section>

        <!-- Что получаете -->
        <section class="ex-sec ex-res" id="result" data-toc-title="Что получаете" aria-labelledby="result-t">
          <div class="ex-sec__h"><small aria-hidden="true"></small><h2 id="result-t"><?php blik_t( 'result.h2-1dcb' ); ?></h2></div>
          <p class="ex-text" data-in><?php blik_t( 'result.p-5b9d' ); ?></p>
          <ul class="ex-res__list" data-stagger>
            <li data-in><svg class="ico" aria-hidden="true"><use href="#i-check"/></svg><?php blik_t( 'result.li-5cd5' ); ?></li>
            <li data-in><svg class="ico" aria-hidden="true"><use href="#i-check"/></svg><?php blik_t( 'result.li-b3a3' ); ?></li>
            <li data-in><svg class="ico" aria-hidden="true"><use href="#i-check"/></svg><?php blik_t( 'result.li-4e86' ); ?></li>
          </ul>
        </section>
      </div>

      <aside class="toc" data-toc>
        <h4><?php blik_t( 's2.h4-5f2f' ); ?></h4>
        <div data-toc-links></div>
        <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.button-ea43' ); ?></button>
      </aside>
    </div>
  </section>

  <!-- Другие решения -->
  <section class="sec sec--alt wrap" aria-labelledby="more-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'more-t.p-d471' ); ?></p>
        <h2 class="h2" id="more-t" data-split><?php blik_t( 'more-t.h2-490c' ); ?></h2>
      </div>
      <p class="lead" data-in><a class="more" href="<?php echo esc_url( blik_url( 'cases' ) ); ?>"><span><?php blik_t( 'more-t.span-5c38' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></p>
    </div>
    <div class="cards ex-more" data-stagger>
      <?php blik_part( 'cases-related' ); ?>
    </div>
  </section>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/case.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
