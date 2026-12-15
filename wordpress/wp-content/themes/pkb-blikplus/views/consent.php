<?php /* Вид «consent» — из site/consent.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/privacy.css' ) ); ?>">
</head>
<body data-page="consent">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">
  <!-- Первый экран: световая печать -->
  <section class="phero pv-hero" aria-labelledby="pv-t">
    <div class="phero__grid">
      <div class="phero__text">
        <nav class="crumbs" aria-label="Хлебные крошки" data-in="fade"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'privacy' ) ); ?>"><?php blik_t( 's1.a-7e56' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-43f6' ); ?></span></nav>
        <h1 class="h1" id="pv-t" data-split><?php blik_t( 'pv-t.h1-205c' ); ?></h1>
        <p class="lead" data-in style="--i:4"><?php blik_t( 'pv-t.p-38ed' ); ?></p>
        <div class="pv-draft" role="note" data-in style="--i:6">
          <svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg>
          <p><?php blik_t( 'pv-t.p-b3b5' ); ?></p>
        </div>
      </div>
      <div class="phero__art pv-hero__art">
        <svg class="pv-seal" viewBox="0 0 400 400" aria-hidden="true" data-reveal>
          <defs>
            <path id="pvRing" d="M200 200m-163 0a163 163 0 1 1 326 0a163 163 0 1 1-326 0"/>
            <clipPath id="pvShieldClip"><path d="M200 108L268 132V202C268 246 240 276 200 292C160 276 132 246 132 202V132Z"/></clipPath>
            <radialGradient id="pvGlow"><stop offset="0" stop-color="#61b239" stop-opacity=".35"/><stop offset="1" stop-color="#61b239" stop-opacity="0"/></radialGradient>
            <linearGradient id="pvGlint" x1="0" x2="1"><stop offset=".3" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".45"/><stop offset=".7" stop-color="#fff" stop-opacity="0"/></linearGradient>
          </defs>
          <circle cx="200" cy="200" r="150" fill="url(#pvGlow)"/>
          <circle class="pv-seal__c" cx="200" cy="200" r="186"/>
          <circle class="pv-seal__ticks" cx="200" cy="200" r="146"/>
          <circle class="pv-seal__c pv-seal__c--in" cx="200" cy="200" r="138"/>
          <g class="pv-seal__spin">
            <text class="pv-seal__txt"><textPath href="#pvRing" textLength="1015" lengthAdjust="spacing">ПКБ&nbsp;БЛИК+ ✦ ПЕРСОНАЛЬНЫЕ ДАННЫЕ ✦ ПОД ЗАЩИТОЙ ЗАКОНА ✦</textPath></text>
          </g>
          <path class="pulse" pathLength="100" d="M200 14a186 186 0 1 1-.1 0"/>
          <path class="pv-shield draw" pathLength="1" d="M200 108L268 132V202C268 246 240 276 200 292C160 276 132 246 132 202V132Z"/>
          <g class="pv-fieldlines">
            <path style="--k:0" d="M165 158H235"/>
            <path style="--k:1" d="M165 180H220"/>
            <path style="--k:2" d="M165 202H230"/>
            <path style="--k:3" d="M165 224H212"/>
            <path style="--k:4" d="M165 246H226"/>
          </g>
          <g clip-path="url(#pvShieldClip)"><rect class="pv-glint" x="40" y="100" width="120" height="200" fill="url(#pvGlint)"/></g>
          <path class="pv-star" d="M200 92C200.9 102.6 205.4 107.1 216 108 205.4 108.9 200.9 113.4 200 124 199.1 113.4 194.6 108.9 184 108 194.6 107.1 199.1 102.6 200 92Z"/>
        </svg>
        <p class="pv-seal__cap" aria-hidden="true">Действует 12&nbsp;месяцев · отзывается одним письмом</p>
      </div>
    </div>
    <div class="phero__foot" data-in="fade">
      <div><?php blik_t( 'pv-t.div-0694' ); ?></div>
      <div><?php blik_t( 'pv-t.div-d639' ); ?></div>
      <div><b><?php blik_t( 'pv-t.b-9614' ); ?></b><a href="mailto:<?php echo esc_attr( blik_opt( 'email' ) ); ?>"><?php echo esc_html( blik_opt( 'email' ) ); ?></a></div>
    </div>
  </section>

  <!-- Документ + содержание -->
  <section class="sec wrap pv-body" aria-label="Текст согласия">
    <div class="inner">
      <div class="pv-doc">
        <nav class="pv-mtoc" aria-label="Разделы согласия">
          <p class="pv-mtoc__h"><?php blik_t( 's2.p-946e' ); ?></p>
          <ol>
            <li><a href="#operator"><?php blik_t( 's2.a-1815' ); ?></a></li>
            <li><a href="#scope"><?php blik_t( 's2.a-491c' ); ?></a></li>
            <li><a href="#goals"><?php blik_t( 's2.a-3cd0' ); ?></a></li>
            <li><a href="#actions"><?php blik_t( 's2.a-2b6d' ); ?></a></li>
            <li><a href="#recipients"><?php blik_t( 's2.a-1d7e' ); ?></a></li>
            <li><a href="#term"><?php blik_t( 's2.a-a3b9' ); ?></a></li>
          </ol>
        </nav>

        <section class="pv-sec" id="operator" data-toc-title="Кому даю согласие" aria-labelledby="operator-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">01</span><h2 id="operator-t"><?php blik_t( 's3.h2-ac6b' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'operator.p-9343' ); ?></p>
            <p><?php blik_t( 'operator.p-d905' ); ?></p>
            <dl class="pv-facts">
              <div><dt><?php blik_t( 'operator.dt-839e' ); ?></dt><dd><?php blik_t( 'operator.dd-8cd0' ); ?></dd></div>
              <div><dt><?php blik_t( 'operator.dt-a038' ); ?></dt><dd><?php blik_t( 'operator.dd-d2d6' ); ?></dd></div>
              <div><dt><?php blik_t( 'operator.dt-8db4' ); ?></dt><dd><?php blik_t( 'operator.dd-59e1' ); ?></dd></div>
            </dl>
            <p><?php blik_t( 'operator.p-f0ab' ); ?></p>
          </div>
        </section>

        <section class="pv-sec" id="scope" data-toc-title="Какие данные" aria-labelledby="scope-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">02</span><h2 id="scope-t"><?php blik_t( 's4.h2-39de' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'scope.p-2c85' ); ?></p>
            <ul>
              <li><?php blik_t( 'scope.li-fb43' ); ?></li>
              <li><?php blik_t( 'scope.li-8eb2' ); ?></li>
              <li><?php blik_t( 'scope.li-148d' ); ?></li>
              <li><?php blik_t( 'scope.li-c87e' ); ?></li>
              <li><?php blik_t( 'scope.li-57a7' ); ?></li>
            </ul>
          </div>
        </section>

        <section class="pv-sec" id="goals" data-toc-title="Цели" aria-labelledby="goals-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">03</span><h2 id="goals-t"><?php blik_t( 's5.h2-0b01' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'goals.p-6b0c' ); ?></p>
            <ul>
              <li><?php blik_t( 'goals.li-7471' ); ?></li>
              <li><?php blik_t( 'goals.li-c373' ); ?></li>
              <li><?php blik_t( 'goals.li-536f' ); ?></li>
            </ul>
          </div>
        </section>

        <section class="pv-sec" id="actions" data-toc-title="Действия с данными" aria-labelledby="actions-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">04</span><h2 id="actions-t"><?php blik_t( 's6.h2-7037' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'actions.p-636a' ); ?></p>
            <p><?php blik_t( 'actions.p-d2f6' ); ?></p>
          </div>
        </section>

        <section class="pv-sec" id="recipients" data-toc-title="Кому передаются" aria-labelledby="recipients-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">05</span><h2 id="recipients-t"><?php blik_t( 's7.h2-be3d' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'recipients.p-61f2' ); ?></p>
            <p><?php blik_t( 'recipients.p-39af' ); ?></p>
          </div>
        </section>

        <section class="pv-sec" id="term" data-toc-title="Срок и отзыв" aria-labelledby="term-t">
          <header class="pv-sec__h"><span class="pv-n" aria-hidden="true">06</span><h2 id="term-t"><?php blik_t( 's8.h2-1138' ); ?></h2></header>
          <div class="prose">
            <p class="pv-what"><?php blik_t( 'term.p-0220' ); ?></p>
            <dl class="pv-facts">
              <div><dt><?php blik_t( 'term.dt-87e7' ); ?></dt><dd><?php blik_t( 'term.dd-dc8e' ); ?></dd></div>
              <div><dt><?php blik_t( 'term.dt-bf4b' ); ?></dt><dd><?php blik_t( 'term.dd-6623' ); ?><a href="mailto:<?php echo esc_attr( blik_opt( 'email' ) ); ?>"><?php echo esc_html( blik_opt( 'email' ) ); ?></a> <?php blik_t( 'term.dd-9886' ); ?></dd></div>
            </dl>
            <p><?php blik_t( 'term.p-899b' ); ?><a href="<?php echo esc_url( blik_url( 'privacy' ) ); ?>"><?php blik_t( 'term.a-518a' ); ?></a>.</p>
          </div>
        </section>
      </div>
      <aside class="toc pv-toc" data-toc aria-label="Содержание">
        <p class="pv-toc__h"><?php blik_t( 's9.p-5f2f' ); ?></p>
        <div class="pv-toc__nav"><span class="pv-toc__rail" aria-hidden="true"><i></i></span><div data-toc-links></div></div>
        <p class="pv-toc__pct" aria-hidden="true"><b data-pv-pct>0</b>% прочитано</p>
      </aside>
    </div>
  </section>

  <button class="pv-top" type="button" data-pv-top aria-label="Наверх">
    <svg class="pv-top__ring" viewBox="0 0 56 56" aria-hidden="true"><circle cx="28" cy="28" r="26"/><circle class="pv-top__fg" cx="28" cy="28" r="26" pathLength="1"/></svg>
    <svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg>
  </button>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/privacy.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
