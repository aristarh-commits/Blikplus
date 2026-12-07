<?php /* Вид «cases» — из site/cases.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/case.css' ) ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/cases.css' ) ); ?>">
</head>
<body data-page="cases">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">
  <!-- Шапка: генератор световых обложек -->
  <section class="phero cs-hero" aria-labelledby="cs-t">
    <div class="phero__grid">
      <div class="phero__text">
        <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-b90d' ); ?></span></nav>
        <h1 class="h1" id="cs-t" data-split><?php blik_t( 'cs-t.h1-cc03' ); ?></h1>
        <p class="lead" data-in><?php blik_t( 'cs-t.p-333e' ); ?></p>
        <p class="note" data-in style="--i:2"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 'cs-t.span-d36e' ); ?></span></p>
        <div class="btns" data-in style="--i:3"><a class="btn" href="#list"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'cs-t.a-dc11' ); ?></a><a class="btn btn--glass" href="<?php echo esc_url( blik_url( 'case' ) ); ?>"><?php blik_t( 'cs-t.a-2822' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></div>
      </div>
      <div class="phero__art">
        <figure class="gen" data-gen data-in="scale">
          <div class="gen__screen" data-gen-screen>
            <span class="gen__hud gen__hud--tl" aria-hidden="true">обложка · генерируется</span>
            <span class="gen__hud gen__hud--tr" aria-hidden="true" data-gen-seed>seed —</span>
          </div>
          <figcaption class="gen__cap" aria-live="polite"><span class="gen__g" data-gen-group><?php blik_t( 'cs-t.span-1699' ); ?></span><b data-gen-name><?php blik_t( 'cs-t.b-3884' ); ?></b></figcaption>
          <div class="gen__dots" role="group" aria-label="Обложки направлений" data-gen-dots></div>
        </figure>
      </div>
    </div>
    <div class="phero__foot">
      <div><?php blik_t( 'cs-t.div-b055' ); ?></div>
      <div><?php blik_t( 'cs-t.div-887c' ); ?></div>
      <div><?php blik_t( 'cs-t.div-5b5f' ); ?></div>
    </div>
  </section>

  <!-- Примеры: фильтр и сетка -->
  <section class="sec wrap" id="list" aria-labelledby="list-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'list.p-9ac7' ); ?></p>
        <h2 class="h2" id="list-t" data-split><?php blik_t( 'list.h2-be92' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'list.p-979a' ); ?></p>
    </div>

    <div class="flt" data-in>
      <div class="chips flt__chips" role="group" aria-label="Фильтр по группам направлений">
        <button class="chip" type="button" data-filter="all" aria-pressed="true"><?php blik_t( 'list.button-fd08' ); ?><span class="chip__n" data-n></span></button>
        <button class="chip" type="button" data-filter="g1" aria-pressed="false" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'list.button-1699' ); ?><span class="chip__n" data-n></span></button>
        <button class="chip" type="button" data-filter="g2" aria-pressed="false" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'list.button-2644' ); ?><span class="chip__n" data-n></span></button>
        <button class="chip" type="button" data-filter="g3" aria-pressed="false" style="--beam: var(--c3)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'list.button-44e3' ); ?><span class="chip__n" data-n></span></button>
        <button class="chip" type="button" data-filter="g4" aria-pressed="false" style="--beam: var(--c4)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'list.button-4790' ); ?><span class="chip__n" data-n></span></button>
      </div>
      <p class="flt__count" aria-live="polite" data-flt-count><?php blik_t( 'list.p-1f25' ); ?></p>
    </div>

    <div class="pgrid" data-pgrid>
      <a class="pcard pcard--feat glass" href="<?php echo esc_url( blik_url( 'case' ) ); ?>" data-spot data-group="g1" style="--beam: var(--c1)">
        <div class="pcard__cover" data-tilt="3"><svg data-cover="mes" data-seed="plan-fact-shift"></svg><span class="pcard__badge"><?php blik_t( 'list.span-e90b' ); ?></span></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label">01</span><span><?php blik_t( 'list.span-1699' ); ?></span></p>
          <h3><?php blik_t( 'list.h3-3ce2' ); ?></h3>
          <p><?php blik_t( 'list.p-2b4a' ); ?></p>
          <ul class="pcard__tags"><li><?php blik_t( 'list.li-b912' ); ?></li><li><?php blik_t( 'list.li-16fc' ); ?></li><li><?php blik_t( 'list.li-e2ad' ); ?></li></ul>
          <p class="pcard__foot"><span><?php blik_t( 'list.span-da1f' ); ?></span><span class="pcard__go"><?php blik_t( 'list.span-f26a' ); ?><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></span></p>
        </div>
      </a>

      <a class="pcard glass" href="<?php echo esc_url( blik_url( 'case' ) ); ?>" data-spot data-group="g2" style="--beam: var(--c2)">
        <div class="pcard__cover" data-tilt="4"><svg data-cover="business-apps" data-seed="release-1c"></svg><span class="pcard__badge"><?php blik_t( 'list.span-e90b-2' ); ?></span></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label">02</span><span><?php blik_t( 'list.span-2644' ); ?></span></p>
          <h3><?php blik_t( 'list.h3-4e78' ); ?></h3>
          <p><?php blik_t( 'list.p-b81b' ); ?></p>
          <ul class="pcard__tags"><li><?php blik_t( 'list.li-e2ad-2' ); ?></li><li><?php blik_t( 'list.li-b912-2' ); ?></li></ul>
          <p class="pcard__foot"><span><?php blik_t( 'list.span-da1f-2' ); ?></span><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></p>
        </div>
      </a>

      <a class="pcard glass" href="<?php echo esc_url( blik_url( 'case' ) ); ?>" data-spot data-group="g1" style="--beam: var(--c1)">
        <div class="pcard__cover" data-tilt="4"><svg data-cover="electronics" data-seed="sensor-board"></svg><span class="pcard__badge"><?php blik_t( 'list.span-e90b-3' ); ?></span></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label">03</span><span><?php blik_t( 'list.span-1699-2' ); ?></span></p>
          <h3><?php blik_t( 'list.h3-64b6' ); ?></h3>
          <p><?php blik_t( 'list.p-7ce3' ); ?></p>
          <ul class="pcard__tags"><li><?php blik_t( 'list.li-e55d' ); ?></li><li><?php blik_t( 'list.li-4ffa' ); ?></li></ul>
          <p class="pcard__foot"><span><?php blik_t( 'list.span-da1f-3' ); ?></span><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></p>
        </div>
      </a>

      <a class="pcard glass" href="<?php echo esc_url( blik_url( 'case' ) ); ?>" data-spot data-group="g3" style="--beam: var(--c3)">
        <div class="pcard__cover" data-tilt="4"><svg data-cover="analytics" data-seed="order-to-ship"></svg><span class="pcard__badge"><?php blik_t( 'list.span-e90b-4' ); ?></span></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label">04</span><span><?php blik_t( 'list.span-44e3' ); ?></span></p>
          <h3><?php blik_t( 'list.h3-1727' ); ?></h3>
          <p><?php blik_t( 'list.p-b3f3' ); ?></p>
          <ul class="pcard__tags"><li><?php blik_t( 'list.li-f8ff' ); ?></li><li><?php blik_t( 'list.li-e2ad-3' ); ?></li></ul>
          <p class="pcard__foot"><span><?php blik_t( 'list.span-da1f-4' ); ?></span><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></p>
        </div>
      </a>

      <a class="pcard glass" href="<?php echo esc_url( blik_url( 'case' ) ); ?>" data-spot data-group="g3" style="--beam: var(--c3)">
        <div class="pcard__cover" data-tilt="4"><svg data-cover="ai" data-seed="doc-assistant"></svg><span class="pcard__badge"><?php blik_t( 'list.span-e90b-5' ); ?></span></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label">05</span><span><?php blik_t( 'list.span-44e3-2' ); ?></span></p>
          <h3><?php blik_t( 'list.h3-8f35' ); ?></h3>
          <p><?php blik_t( 'list.p-b234' ); ?></p>
          <ul class="pcard__tags"><li><?php blik_t( 'list.li-1aa5' ); ?></li><li><?php blik_t( 'list.li-d8e5' ); ?></li></ul>
          <p class="pcard__foot"><span><?php blik_t( 'list.span-da1f-5' ); ?></span><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></p>
        </div>
      </a>

      <a class="pcard glass" href="<?php echo esc_url( blik_url( 'case' ) ); ?>" data-spot data-group="g2" style="--beam: var(--c2)">
        <div class="pcard__cover" data-tilt="4"><svg data-cover="custom-development" data-seed="rounds-app"></svg><span class="pcard__badge"><?php blik_t( 'list.span-e90b-6' ); ?></span></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label">06</span><span><?php blik_t( 'list.span-2644-2' ); ?></span></p>
          <h3><?php blik_t( 'list.h3-7103' ); ?></h3>
          <p><?php blik_t( 'list.p-9a1e' ); ?></p>
          <ul class="pcard__tags"><li><?php blik_t( 'list.li-d68a' ); ?></li><li><?php blik_t( 'list.li-0aac' ); ?></li></ul>
          <p class="pcard__foot"><span><?php blik_t( 'list.span-da1f-6' ); ?></span><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></p>
        </div>
      </a>

      <a class="pcard glass" href="<?php echo esc_url( blik_url( 'case' ) ); ?>" data-spot data-group="g4" style="--beam: var(--c4)">
        <div class="pcard__cover" data-tilt="4"><svg data-cover="infrastructure" data-seed="remote-site"></svg><span class="pcard__badge"><?php blik_t( 'list.span-e90b-7' ); ?></span></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label">07</span><span><?php blik_t( 'list.span-4790' ); ?></span></p>
          <h3><?php blik_t( 'list.h3-da34' ); ?></h3>
          <p><?php blik_t( 'list.p-f8c4' ); ?></p>
          <ul class="pcard__tags"><li><?php blik_t( 'list.li-1b9e' ); ?></li><li><?php blik_t( 'list.li-6e44' ); ?></li></ul>
          <p class="pcard__foot"><span><?php blik_t( 'list.span-da1f-7' ); ?></span><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></p>
        </div>
      </a>

      <a class="pcard glass" href="<?php echo esc_url( blik_url( 'case' ) ); ?>" data-spot data-group="g4" style="--beam: var(--c4)">
        <div class="pcard__cover" data-tilt="4"><svg data-cover="security" data-seed="roles-access"></svg><span class="pcard__badge"><?php blik_t( 'list.span-e90b-8' ); ?></span></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label">08</span><span><?php blik_t( 'list.span-4790-2' ); ?></span></p>
          <h3><?php blik_t( 'list.h3-a1b8' ); ?></h3>
          <p><?php blik_t( 'list.p-f315' ); ?></p>
          <ul class="pcard__tags"><li><?php blik_t( 'list.li-34b5' ); ?></li></ul>
          <p class="pcard__foot"><span><?php blik_t( 'list.span-da1f-8' ); ?></span><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></p>
        </div>
      </a>

      <div class="pcard pcard--ask" data-group="any">
        <div class="pcard__cover" aria-hidden="true">
          <svg class="ask-art" viewBox="0 0 400 250" preserveAspectRatio="xMidYMid slice">
            <defs><pattern id="askDots" width="16" height="16" patternUnits="userSpaceOnUse"><circle cx="1.5" cy="1.5" r=".8" fill="rgb(255 255 255 / 9%)"/></pattern></defs>
            <rect width="400" height="250" fill="url(#askDots)"/>
            <path class="ask-art__l" d="M-10 125H170M230 125H410"/>
            <path class="pulse" pathLength="100" d="M-10 125H170"/>
            <circle class="ask-art__r" cx="200" cy="125" r="34"/><circle class="ask-art__r ask-art__r--2" cx="200" cy="125" r="34"/>
            <path class="ask-art__s" d="M200 101C200.8 115.4 209.6 124.2 224 125 209.6 125.8 200.8 134.6 200 149 199.2 134.6 190.4 125.8 176 125 190.4 124.2 199.2 115.4 200 101Z"/>
          </svg>
        </div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label">09</span><span><?php blik_t( 'list.span-195f' ); ?></span></p>
          <h3><?php blik_t( 'list.h3-f2ad' ); ?></h3>
          <p><?php blik_t( 'list.p-92cb' ); ?></p>
          <div class="pcard__btn"><button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'list.button-7e37' ); ?></button></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Формат кейса: анатомия страницы проекта -->
  <section class="sec sec--alt wrap" aria-labelledby="fmt-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'fmt-t.p-5e16' ); ?></p>
        <h2 class="h2" id="fmt-t" data-sweep><?php blik_t( 'fmt-t.h2-aed0' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'fmt-t.p-a6a5' ); ?></p>
    </div>
    <div class="anat" data-anat>
      <div class="anat__sheet" aria-hidden="true" data-in="left">
        <div class="anat__top">
          <div class="anat__cover" style="--beam: var(--c1)"><svg data-cover="mes" data-seed="plan-fact-shift" data-ratio="2.4"></svg></div>
          <i class="sk sk--t"></i><i class="sk sk--m"></i>
        </div>
        <div class="anat__blk" data-k="0"><small>01 · Задача</small><i class="sk"></i><i class="sk sk--s"></i><svg class="anat__ico" viewBox="0 0 120 24"><path class="anat__gap" d="M2 12H52M68 12H118"/><path class="anat__xx" d="M56 8l8 8M64 8l-8 8"/></svg></div>
        <div class="anat__blk" data-k="1"><small>02 · Решение</small><svg class="anat__ico" viewBox="0 0 120 24"><path class="anat__w" d="M8 12H112"/><circle cx="8" cy="12" r="4"/><circle cx="44" cy="12" r="4"/><circle cx="80" cy="12" r="4"/><circle cx="112" cy="12" r="4"/><path class="pulse" pathLength="100" d="M8 12H112"/></svg><i class="sk sk--s"></i></div>
        <div class="anat__blk" data-k="2"><small>03 · Проверка</small><span class="anat__checks"><svg class="ico"><use href="#i-check"/></svg><svg class="ico"><use href="#i-check"/></svg><svg class="ico"><use href="#i-check"/></svg></span><i class="sk sk--s"></i></div>
        <div class="anat__blk" data-k="3"><small>04 · Результат</small><span class="anat__nums"><b>XX</b><b>XX%</b><b>X</b></span></div>
      </div>
      <ol class="anat__steps">
        <li class="is-on" data-k="0"><span class="anat__n">01</span><h3><button type="button" aria-pressed="true"><?php blik_t( 'fmt-t.button-4a19' ); ?></button></h3><p><?php blik_t( 'fmt-t.p-1723' ); ?></p></li>
        <li data-k="1"><span class="anat__n">02</span><h3><button type="button" aria-pressed="false"><?php blik_t( 'fmt-t.button-92f4' ); ?></button></h3><p><?php blik_t( 'fmt-t.p-1ee0' ); ?></p></li>
        <li data-k="2"><span class="anat__n">03</span><h3><button type="button" aria-pressed="false"><?php blik_t( 'fmt-t.button-4579' ); ?></button></h3><p><?php blik_t( 'fmt-t.p-d2ee' ); ?></p></li>
        <li data-k="3"><span class="anat__n">04</span><h3><button type="button" aria-pressed="false"><?php blik_t( 'fmt-t.button-9fa2' ); ?></button></h3><p><?php blik_t( 'fmt-t.p-10b2' ); ?></p></li>
      </ol>
    </div>
    <p class="anat__more" data-in><a class="more" href="<?php echo esc_url( blik_url( 'case' ) ); ?>"><span><?php blik_t( 'fmt-t.span-5262' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></p>
  </section>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/case.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/cases.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
