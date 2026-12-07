<?php /* Вид «case» — из site/cases/example.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/case.css' ) ); ?>">
</head>
<body data-page="cases" style="--beam: var(--c1)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">
  <!-- Шапка кейса -->
  <section class="phero ex-hero" aria-labelledby="ex-t">
    <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'cases' ) ); ?>"><?php blik_t( 's1.a-b90d' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-fda2' ); ?></span></nav>
    <h1 class="h1" id="ex-t" data-split data-wp-bind="title"><?php blik_t( 'ex-t.h1-3ce2' ); ?></h1>
    <div class="ex-hero__row">
      <p class="lead" data-in><?php blik_t( 'ex-t.p-0917' ); ?></p>
      <div class="btns" data-in style="--i:2"><button class="btn" type="button" data-modal-open="contact" data-topic="complex" data-message="Хотим видеть план и факт смены без ручного ввода" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'ex-t.button-e809' ); ?></button></div>
    </div>
    <p class="note" data-in style="--i:3"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 'ex-t.span-675f' ); ?></span></p>
    <figure class="ex-cover" data-in="scale">
      <div class="ex-cover__box" data-tilt="2">
        <svg data-cover="mes" data-seed="plan-fact-shift"></svg>
        <span class="ex-cover__hud ex-cover__hud--tl" aria-hidden="true"><i></i>MES · план и&nbsp;факт</span>
        <span class="ex-cover__hud ex-cover__hud--br" aria-hidden="true">Пример формата</span>
      </div>
    </figure>
    <dl class="pass" data-stagger>
      <div data-in><dt><?php blik_t( 'ex-t.dt-de67' ); ?></dt><dd><span class="ph" title="Заглушка: отрасль заказчика"><?php blik_t( 'ex-t.span-0e03' ); ?></span></dd></div>
      <div data-in><dt><?php blik_t( 'ex-t.dt-71e1' ); ?></dt><dd><span class="ph" title="Заглушка: срок проекта"><?php blik_t( 'ex-t.span-8c61' ); ?></span></dd></div>
      <div data-in><dt><?php blik_t( 'ex-t.dt-01dd' ); ?></dt><dd><a href="<?php echo esc_url( blik_url( 'direction-mes' ) ); ?>"><?php blik_t( 'ex-t.a-b912' ); ?></a>, <a href="<?php echo esc_url( blik_url( 'direction-industrial-automation' ) ); ?>"><?php blik_t( 'ex-t.a-16fc' ); ?></a>, <a href="<?php echo esc_url( blik_url( 'direction-business-apps' ) ); ?>"><?php blik_t( 'ex-t.a-9256' ); ?></a></dd></div>
      <div data-in><dt><?php blik_t( 'ex-t.dt-80fd' ); ?></dt><dd><?php blik_t( 'ex-t.dd-532d' ); ?></dd></div>
    </dl>
  </section>

  <!-- Тело кейса с содержанием -->
  <section class="sec wrap ex-body" aria-label="Описание проекта">
    <div class="inner">
      <div>
        <!-- Задача -->
        <section class="ex-sec" id="task" data-toc-title="Задача" aria-labelledby="task-t">
          <div class="ex-sec__h"><small>01</small><h2 id="task-t"><?php blik_t( 'task.h2-4a19' ); ?></h2></div>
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

        <!-- Что сделали -->
        <section class="ex-sec" id="done" data-toc-title="Что сделали" aria-labelledby="done-t">
          <div class="ex-sec__h"><small>02</small><h2 id="done-t"><?php blik_t( 'done.h2-4770' ); ?></h2></div>
          <ol class="ex-steps" data-stagger>
            <li data-in><b>01</b><div><h3><?php blik_t( 'done.h3-c063' ); ?></h3><p><?php blik_t( 'done.p-a7ab' ); ?></p></div><a class="chip" href="<?php echo esc_url( blik_url( 'approach' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'done.a-d499' ); ?></a></li>
            <li data-in><b>02</b><div><h3><?php blik_t( 'done.h3-687d' ); ?></h3><p><?php blik_t( 'done.p-b11d' ); ?></p></div><a class="chip" href="<?php echo esc_url( blik_url( 'direction-industrial-automation' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'done.a-279f' ); ?></a></li>
            <li data-in><b>03</b><div><h3><?php blik_t( 'done.h3-80e4' ); ?></h3><p><?php blik_t( 'done.p-be8c' ); ?></p></div><a class="chip" href="<?php echo esc_url( blik_url( 'direction-mes' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'done.a-b912' ); ?></a></li>
            <li data-in><b>04</b><div><h3><?php blik_t( 'done.h3-423b' ); ?></h3><p><?php blik_t( 'done.p-1022' ); ?></p></div><a class="chip" href="<?php echo esc_url( blik_url( 'direction-business-apps' ) ); ?>" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'done.a-e2ad' ); ?></a></li>
            <li data-in><b>05</b><div><h3><?php blik_t( 'done.h3-028f' ); ?></h3><p><?php blik_t( 'done.p-dff9' ); ?></p></div><a class="chip" href="<?php echo esc_url( blik_url( 'direction-mes' ) ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'done.a-b912-2' ); ?></a></li>
          </ol>
        </section>

        <!-- Схема решения: было / стало -->
        <section class="ex-sec" id="scheme" data-toc-title="Схема решения" aria-labelledby="scheme-t">
          <div class="ex-sec__h"><small>03</small><h2 id="scheme-t"><?php blik_t( 'scheme.h2-f4d1' ); ?></h2></div>
          <div class="sc" data-scheme data-view="before">
            <div class="sc__bar">
              <p class="sc__state"><span data-s="before"><?php blik_t( 'scheme.span-a403' ); ?></span><span data-s="after"><?php blik_t( 'scheme.span-24c8' ); ?></span></p>
              <div class="seg" role="group" aria-label="Показать схему">
                <button type="button" data-state="before" aria-pressed="true"><?php blik_t( 'scheme.button-5189' ); ?></button>
                <button type="button" data-state="after" aria-pressed="false"><?php blik_t( 'scheme.button-24e5' ); ?></button>
              </div>
            </div>
            <div class="sc__stage" data-scheme-stage role="img" aria-label="Схема: было — линия, журнал мастера, Excel и 1С связаны ручным переносом с разрывами; стало — датчики и контроллеры передают выпуск в MES, MES — в 1С, сменное задание идёт обратно, план и факт выводятся на экран смены"></div>
            <div class="sc__legend" aria-hidden="true"><span><i></i>Данные</span><span class="lg-w"><i></i>Команды и&nbsp;план</span><span class="lg-m"><i></i>Ручной перенос</span><span class="lg-x"><i></i>Разрыв</span></div>
          </div>
          <ul class="sc-notes" data-note="before" aria-live="polite">
            <li><?php blik_t( 'scheme.li-d15b' ); ?></li>
            <li><?php blik_t( 'scheme.li-6d25' ); ?></li>
            <li><?php blik_t( 'scheme.li-ef39' ); ?></li>
          </ul>
          <ul class="sc-notes" data-note="after" hidden aria-live="polite">
            <li><?php blik_t( 'scheme.li-3167' ); ?></li>
            <li><?php blik_t( 'scheme.li-25d1' ); ?></li>
            <li><?php blik_t( 'scheme.li-55c6' ); ?></li>
          </ul>
        </section>

        <!-- Как проверили -->
        <section class="ex-sec" id="check" data-toc-title="Как проверили" aria-labelledby="check-t">
          <div class="ex-sec__h"><small>04</small><h2 id="check-t"><?php blik_t( 'check.h2-eb5e' ); ?></h2></div>
          <ul class="ex-checks" data-stagger>
            <li data-in><svg viewBox="0 0 56 56" aria-hidden="true"><circle class="ring" cx="28" cy="28" r="26"/><path class="arc draw" pathLength="1" d="M28 2a26 26 0 1 1 0 52a26 26 0 1 1 0-52"/><path class="tick draw" pathLength="1" d="m18 29 7 7 13-15"/></svg><div><small><?php blik_t( 'check.small-5eca' ); ?></small><h3><?php blik_t( 'check.h3-62e5' ); ?></h3><p><?php blik_t( 'check.p-7137' ); ?></p></div></li>
            <li data-in><svg viewBox="0 0 56 56" aria-hidden="true"><circle class="ring" cx="28" cy="28" r="26"/><path class="arc draw" pathLength="1" d="M28 2a26 26 0 1 1 0 52a26 26 0 1 1 0-52"/><path class="tick draw" pathLength="1" d="m18 29 7 7 13-15"/></svg><div><small><?php blik_t( 'check.small-98db' ); ?></small><h3><?php blik_t( 'check.h3-1f1d' ); ?></h3><p><?php blik_t( 'check.p-0550' ); ?></p></div></li>
            <li data-in><svg viewBox="0 0 56 56" aria-hidden="true"><circle class="ring" cx="28" cy="28" r="26"/><path class="arc draw" pathLength="1" d="M28 2a26 26 0 1 1 0 52a26 26 0 1 1 0-52"/><path class="tick draw" pathLength="1" d="m18 29 7 7 13-15"/></svg><div><small><?php blik_t( 'check.small-88fe' ); ?></small><h3><?php blik_t( 'check.h3-5e22' ); ?></h3><p><?php blik_t( 'check.p-c994' ); ?></p></div></li>
            <li data-in><svg viewBox="0 0 56 56" aria-hidden="true"><circle class="ring" cx="28" cy="28" r="26"/><path class="arc draw" pathLength="1" d="M28 2a26 26 0 1 1 0 52a26 26 0 1 1 0-52"/><path class="tick draw" pathLength="1" d="m18 29 7 7 13-15"/></svg><div><small><?php blik_t( 'check.small-3f17' ); ?></small><h3><?php blik_t( 'check.h3-d6e9' ); ?></h3><p><?php blik_t( 'check.p-0481' ); ?></p></div></li>
          </ul>
        </section>

        <!-- Результат -->
        <section class="ex-sec ex-res" id="result" data-toc-title="Результат" aria-labelledby="result-t">
          <div class="ex-sec__h"><small>05</small><h2 id="result-t"><?php blik_t( 'result.h2-9fa2' ); ?></h2></div>
          <div class="nums" data-stagger>
            <div class="num" data-in><b><span class="ph" title="Заглушка: время на сводку смены после внедрения — подтверждает заказчик"><?php blik_t( 'result.span-2002' ); ?></span></b><p><?php blik_t( 'result.p-1525' ); ?></p></div>
            <div class="num" data-in><b><span class="ph" title="Заглушка: доля смен без ручных правок — подтверждает заказчик"><?php blik_t( 'result.span-75d8' ); ?></span></b><p><?php blik_t( 'result.p-2e1a' ); ?></p></div>
            <div class="num" data-in><b><span class="ph" title="Заглушка: сколько ручных переносов осталось"><?php blik_t( 'result.span-c032' ); ?></span></b><p><?php blik_t( 'result.p-9e4c' ); ?></p></div>
          </div>
          <ul class="ex-res__list" data-stagger>
            <li data-in><svg class="ico" aria-hidden="true"><use href="#i-check"/></svg><?php blik_t( 'result.li-5cd5' ); ?></li>
            <li data-in><svg class="ico" aria-hidden="true"><use href="#i-check"/></svg><?php blik_t( 'result.li-b3a3' ); ?></li>
            <li data-in><svg class="ico" aria-hidden="true"><use href="#i-check"/></svg><?php blik_t( 'result.li-4e86' ); ?></li>
          </ul>
        </section>

        <!-- Отзыв -->
        <section class="ex-sec" id="review" data-toc-title="Отзыв" aria-labelledby="review-t">
          <div class="ex-sec__h"><small>06</small><h2 id="review-t"><?php blik_t( 'review.h2-0fa8' ); ?></h2></div>
          <figure class="ex-quote" data-in>
            <svg class="ex-quote__mark" viewBox="0 0 72 56" aria-hidden="true"><path class="draw" pathLength="1" d="M28 4C12 10 4 22 4 36c0 9 5 16 13 16 7 0 12-5 12-12s-5-11-11-11c-2 0-3 0-4 1 2-9 8-16 16-20"/><path class="draw" pathLength="1" d="M66 4C50 10 42 22 42 36c0 9 5 16 13 16 7 0 12-5 12-12s-5-11-11-11c-2 0-3 0-4 1 2-9 8-16 16-20" style="--i:2"/></svg>
            <blockquote><p><span class="ph" title="Заглушка: текст отзыва — после согласования с заказчиком"><?php blik_t( 'review.span-d550' ); ?></span></p></blockquote>
            <figcaption><i aria-hidden="true"></i><span><b><span class="ph" title="Заглушка: имя и фамилия"><?php blik_t( 'review.span-289f' ); ?></span></b><span class="ph" title="Заглушка: должность и компания"><?php blik_t( 'review.span-0d0c' ); ?></span></span></figcaption>
          </figure>
        </section>
      </div>

      <aside class="toc" data-toc>
        <h4><?php blik_t( 's2.h4-5f2f' ); ?></h4>
        <div data-toc-links></div>
        <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="complex"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.button-ea43' ); ?></button>
      </aside>
    </div>
  </section>

  <!-- Другие проекты -->
  <section class="sec sec--alt wrap" aria-labelledby="more-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'more-t.p-59ba' ); ?></p>
        <h2 class="h2" id="more-t" data-split><?php blik_t( 'more-t.h2-1b71' ); ?></h2>
      </div>
      <p class="lead" data-in><a class="more" href="<?php echo esc_url( blik_url( 'cases' ) ); ?>"><span><?php blik_t( 'more-t.span-0332' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></p>
    </div>
    <div class="cards ex-more" data-stagger>
      <a class="pcard glass" href="<?php echo esc_url( blik_url( 'cases#g2' ) ); ?>" data-spot data-in style="--beam: var(--c2)">
        <div class="pcard__cover" data-tilt="4"><svg data-cover="business-apps" data-seed="release-1c"></svg><span class="pcard__badge"><?php blik_t( 'more-t.span-e90b' ); ?></span></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label">02</span><span><?php blik_t( 'more-t.span-2644' ); ?></span></p>
          <h3><?php blik_t( 'more-t.h3-4e78' ); ?></h3>
          <ul class="pcard__tags"><li><?php blik_t( 'more-t.li-e2ad' ); ?></li><li><?php blik_t( 'more-t.li-b912' ); ?></li></ul>
          <p class="pcard__foot"><span><?php blik_t( 'more-t.span-da1f' ); ?></span><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></p>
        </div>
      </a>
      <a class="pcard glass" href="<?php echo esc_url( blik_url( 'cases#g3' ) ); ?>" data-spot data-in style="--beam: var(--c3)">
        <div class="pcard__cover" data-tilt="4"><svg data-cover="analytics" data-seed="order-to-ship"></svg><span class="pcard__badge"><?php blik_t( 'more-t.span-e90b-2' ); ?></span></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label">04</span><span><?php blik_t( 'more-t.span-44e3' ); ?></span></p>
          <h3><?php blik_t( 'more-t.h3-1727' ); ?></h3>
          <ul class="pcard__tags"><li><?php blik_t( 'more-t.li-f8ff' ); ?></li><li><?php blik_t( 'more-t.li-e2ad-2' ); ?></li></ul>
          <p class="pcard__foot"><span><?php blik_t( 'more-t.span-da1f-2' ); ?></span><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></p>
        </div>
      </a>
      <a class="pcard glass" href="<?php echo esc_url( blik_url( 'cases#g4' ) ); ?>" data-spot data-in style="--beam: var(--c4)">
        <div class="pcard__cover" data-tilt="4"><svg data-cover="infrastructure" data-seed="remote-site"></svg><span class="pcard__badge"><?php blik_t( 'more-t.span-e90b-3' ); ?></span></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label">07</span><span><?php blik_t( 'more-t.span-4790' ); ?></span></p>
          <h3><?php blik_t( 'more-t.h3-da34' ); ?></h3>
          <ul class="pcard__tags"><li><?php blik_t( 'more-t.li-1b9e' ); ?></li><li><?php blik_t( 'more-t.li-6e44' ); ?></li></ul>
          <p class="pcard__foot"><span><?php blik_t( 'more-t.span-da1f-3' ); ?></span><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></p>
        </div>
      </a>
    </div>
  </section>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/case.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
