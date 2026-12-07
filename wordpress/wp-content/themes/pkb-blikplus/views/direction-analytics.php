<?php /* Вид «direction-analytics» — из site/directions/analytics.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/direction.css' ) ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/directions/analytics.css' ) ); ?>">
</head>
<body data-page="directions" class="dir" style="--beam: var(--c3)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">
<!-- ============ Первый экран: три потока сходятся в отчёт ============ -->
<section class="phero dhero">
  <div class="phero__grid">
    <div class="phero__text">
      <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's1.a-01dd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-a7c9' ); ?></span></nav>
      <a class="dhero__grp" href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's2.a-a435' ); ?></a>
      <h1 class="h1 an-h1" data-split><?php blik_t( 's2.h1-a7c9' ); ?></h1>
      <p class="lead" data-in><?php blik_t( 's2.p-8eac' ); ?></p>
      <div class="btns" data-in><button class="btn" type="button" data-modal-open="contact" data-topic="task" data-message="Сквозная аналитика: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.button-0407' ); ?></button><a class="btn btn--glass" href="#services"><?php blik_t( 's2.a-81a5' ); ?></a></div>
    </div>
    <div class="phero__art" data-reveal>
      <svg class="ahero" viewBox="0 0 540 540" aria-hidden="true">
        <!-- источники -->
        <g class="ah-src" style="--c: 180 240 106; --i: 0">
          <circle class="ah-ring" cx="70" cy="130" r="44"/>
          <circle class="ah-node" cx="70" cy="130" r="34"/>
          <path class="ah-ico" d="M55 142V128l9 6V128l9 6V118h6v24Z"/>
          <text class="svg-t" x="70" y="192" text-anchor="middle">ПРОИЗВОДСТВО</text>
        </g>
        <g class="ah-src" style="--c: 120 230 200; --i: 1">
          <circle class="ah-ring" cx="70" cy="270" r="44"/>
          <circle class="ah-node" cx="70" cy="270" r="34"/>
          <path class="ah-ico" d="M57 264L70 257L83 264V278L70 285L57 278ZM57 264L70 271L83 264M70 271V285"/>
          <text class="svg-t" x="70" y="332" text-anchor="middle">ПРОДАЖИ</text>
        </g>
        <g class="ah-src" style="--c: 220 228 222; --i: 2">
          <circle class="ah-ring" cx="70" cy="410" r="44"/>
          <circle class="ah-node" cx="70" cy="410" r="34"/>
          <path class="ah-ico" d="M58 401a12 4 0 1 0 24 0a12 4 0 1 0-24 0M58 401v6a12 4 0 0 0 24 0v-6M58 407v6a12 4 0 0 0 24 0v-6M58 413v6a12 4 0 0 0 24 0v-6"/>
          <text class="svg-t" x="70" y="472" text-anchor="middle">ФИНАНСЫ</text>
        </g>
        <!-- потоки -->
        <g class="ah-flow" style="--c: 180 240 106">
          <path class="ah-s draw" pathLength="1" d="M104 130C182 130 186 270 246 270"/>
          <path class="pulse ah-p" pathLength="100" d="M104 130C182 130 186 270 246 270" style="--d: .4s"/>
          <path class="pulse ah-p" pathLength="100" d="M104 130C182 130 186 270 246 270" style="--d: 2.2s"/>
        </g>
        <g class="ah-flow" style="--c: 120 230 200">
          <path class="ah-s draw" pathLength="1" d="M104 270H246"/>
          <path class="pulse ah-p" pathLength="100" d="M104 270H246" style="--d: 1.1s"/>
          <path class="pulse ah-p" pathLength="100" d="M104 270H246" style="--d: 2.9s"/>
        </g>
        <g class="ah-flow" style="--c: 220 228 222">
          <path class="ah-s draw" pathLength="1" d="M104 410C182 410 186 270 246 270"/>
          <path class="pulse ah-p" pathLength="100" d="M104 410C182 410 186 270 246 270" style="--d: 1.7s"/>
          <path class="pulse ah-p" pathLength="100" d="M104 410C182 410 186 270 246 270" style="--d: 3.4s"/>
        </g>
        <!-- сверка -->
        <g class="ah-chk">
          <circle class="ah-chk__halo" cx="262" cy="270" r="16"/>
          <circle class="ah-chk__c" cx="262" cy="270" r="16"/>
          <path class="ah-chk__v" d="M255 270.5l4.8 4.8 9-9.6"/>
          <text class="svg-t" x="262" y="236" text-anchor="middle">сверка</text>
        </g>
        <path class="ah-out" d="M278 270H316"/>
        <path class="pulse ah-p ah-p--out" pathLength="100" d="M278 270H316"/>
        <!-- единый отчёт -->
        <rect class="ah-panel draw" pathLength="1" x="316" y="96" width="208" height="348" rx="20"/>
        <g class="ah-in">
          <text class="svg-t" x="336" y="128">ЕДИНЫЙ ОТЧЁТ</text>
          <circle class="ah-live" cx="502" cy="124" r="3.5"/>
          <path class="ah-div" d="M316 146H524"/>
          <path class="ah-grid" d="M332 204H508M332 254H508M332 304H508M332 354H508"/>
          <path class="ah-base" d="M332 404H508"/>
        </g>
        <g class="ah-bars">
          <g class="ah-bar" style="--i: 0"><rect class="b1" x="340" y="350" width="20" height="54"/><rect class="b2" x="340" y="310" width="20" height="40"/><rect class="b3" x="340" y="290" width="20" height="20"/><path class="cap" d="M340 290h20"/></g>
          <g class="ah-bar" style="--i: 1"><rect class="b1" x="374" y="336" width="20" height="68"/><rect class="b2" x="374" y="286" width="20" height="50"/><rect class="b3" x="374" y="262" width="20" height="24"/><path class="cap" d="M374 262h20"/></g>
          <g class="ah-bar" style="--i: 2"><rect class="b1" x="408" y="344" width="20" height="60"/><rect class="b2" x="408" y="300" width="20" height="44"/><rect class="b3" x="408" y="278" width="20" height="22"/><path class="cap" d="M408 278h20"/></g>
          <g class="ah-bar" style="--i: 3"><rect class="b1" x="442" y="322" width="20" height="82"/><rect class="b2" x="442" y="262" width="20" height="60"/><rect class="b3" x="442" y="234" width="20" height="28"/><path class="cap" d="M442 234h20"/></g>
          <g class="ah-bar ah-bar--now" style="--i: 4"><rect class="b1" x="476" y="312" width="20" height="92"/><rect class="b2" x="476" y="244" width="20" height="68"/><rect class="b3" x="476" y="212" width="20" height="32"/><path class="cap" d="M476 212h20"/></g>
        </g>
        <path class="ah-trend draw" pathLength="1" d="M350 276L384 248L418 264L452 220L486 198"/>
        <g class="ah-dots"><circle cx="350" cy="276" r="3"/><circle cx="384" cy="248" r="3"/><circle cx="418" cy="264" r="3"/><circle cx="452" cy="220" r="3"/><circle class="now" cx="486" cy="198" r="4.5"/></g>
        <g class="ah-in">
          <text class="svg-t" x="350" y="424" text-anchor="middle">I</text><text class="svg-t" x="384" y="424" text-anchor="middle">II</text><text class="svg-t" x="418" y="424" text-anchor="middle">III</text><text class="svg-t" x="452" y="424" text-anchor="middle">IV</text><text class="svg-t svg-t--b" x="486" y="424" text-anchor="middle">V</text>
        </g>
        <path class="ah-spark" d="M486 168l3 9 9 3-9 3-3 9-3-9-9-3 9-3z"/>
      </svg>
    </div>
  </div>
  <div class="phero__foot" data-in>
    <div><?php blik_t( 's2.div-c728' ); ?></div>
    <div><?php blik_t( 's2.div-b549' ); ?></div>
    <div><?php blik_t( 's2.div-e0ad' ); ?></div>
    <div><?php blik_t( 's2.div-dda2' ); ?></div>
  </div>
</section>
<!-- ============ Фирменная сцена: от цифры к источнику ============ -->
<section class="sec wrap dscene beam-top" id="drill" data-toc-title="От цифры к источнику">
  <div class="shead">
    <div><p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'drill.p-51cd' ); ?></p><h2 class="h2" data-split><?php blik_t( 'drill.h2-0d9d' ); ?></h2></div>
    <p class="lead" data-in><?php blik_t( 'drill.p-c66d' ); ?></p>
  </div>
  <div class="drill" data-drill>
    <div class="drill__board glass" data-reveal>
      <svg class="drill__wires" aria-hidden="true"></svg>
      <div class="drill__head">
        <div><h3 class="drill__k"><?php blik_t( 'drill.h3-4b33' ); ?></h3><p class="drill__sub"><?php blik_t( 'drill.p-efda' ); ?></p></div>
        <p class="drill__hint"><?php blik_t( 'drill.p-ca4b' ); ?></p>
      </div>
      <div class="drill__chart" role="group" aria-label="Месяцы: выберите, чтобы раскрыть цифру"></div>
      <div class="drill__lanes">
        <div class="drill__lane" data-lane="s" style="--c: var(--ss)">
          <p class="drill__lh"><i></i><b><?php blik_t( 'drill.b-1794' ); ?></b><small><?php blik_t( 'drill.small-1c6a' ); ?></small></p>
          <ul></ul>
          <p class="drill__sum"><span><?php blik_t( 'drill.span-d27a' ); ?></span><b></b></p>
        </div>
        <div class="drill__lane" data-lane="p" style="--c: var(--sp)">
          <p class="drill__lh"><i></i><b><?php blik_t( 'drill.b-4503' ); ?></b><small><?php blik_t( 'drill.small-3ccd' ); ?></small></p>
          <ul></ul>
          <p class="drill__sum"><span><?php blik_t( 'drill.span-d27a-2' ); ?></span><b></b></p>
        </div>
        <div class="drill__lane" data-lane="f" style="--c: var(--sf)">
          <p class="drill__lh"><i></i><b><?php blik_t( 'drill.b-61dc' ); ?></b><small><?php blik_t( 'drill.small-3de4' ); ?></small></p>
          <ul></ul>
          <p class="drill__sum"><span><?php blik_t( 'drill.span-d27a-3' ); ?></span><b></b></p>
        </div>
      </div>
    </div>
    <div class="drill__info glass" data-spot data-in="right">
      <div class="drill__bar" aria-hidden="true"></div>
      <div aria-live="polite">
        <p class="drill__ik"><span data-drill-n><?php blik_t( 'drill.span-9055' ); ?></span><b data-drill-m><?php blik_t( 'drill.b-9ba7' ); ?></b></p>
        <p class="drill__big"><b data-drill-total><?php blik_t( 'drill.b-6d40' ); ?></b><span><?php blik_t( 'drill.span-80d5' ); ?></span></p>
        <dl class="drill__f">
          <div style="--c: var(--ss)"><dt><?php blik_t( 'drill.dt-0ead' ); ?></dt><dd data-drill-s></dd></div>
          <div style="--c: var(--sp)"><dt><?php blik_t( 'drill.dt-e29a' ); ?></dt><dd data-drill-p></dd></div>
          <div style="--c: var(--sf)"><dt><?php blik_t( 'drill.dt-d967' ); ?></dt><dd data-drill-f></dd></div>
        </dl>
        <p class="drill__st" data-drill-st></p>
      </div>
      <p class="drill__note"><?php blik_t( 'drill.p-5c3b' ); ?></p>
      <div class="drill__nav">
        <button class="arrow" type="button" data-drill-step="-1" aria-label="Предыдущий месяц"><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></button>
        <button class="arrow" type="button" data-drill-step="1" aria-label="Следующий месяц"><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></button>
      </div>
    </div>
  </div>
  <div class="dscene__legend drill__legend" data-in>
    <span style="--c: var(--ss)"><?php blik_t( 'drill.span-b689' ); ?></span><span style="--c: var(--sp)"><?php blik_t( 'drill.span-55c7' ); ?></span><span style="--c: var(--sf)"><?php blik_t( 'drill.span-a91e' ); ?></span><span class="warn"><?php blik_t( 'drill.span-c133' ); ?></span>
  </div>
</section>
<!-- ============ Содержание ============ -->
<div class="wrap dinner">
  <div class="inner">
    <div>
      <section class="dblock dsvc" id="services" data-toc-title="Что делаем">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'services.p-81a5' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'services.h2-c81f' ); ?></h2>
          <p data-in><?php blik_t( 'services.p-09c9' ); ?></p>
        </div>
        <div class="dsvc__bar" data-in>
          <div class="chips" role="group" aria-label="Тип работ">
            <button class="chip" type="button" data-f="" aria-pressed="true"><?php blik_t( 'services.button-fd08' ); ?></button>
            <button class="chip" type="button" data-f="col" aria-pressed="false"><?php blik_t( 'services.button-a588' ); ?></button>
            <button class="chip" type="button" data-f="dwh" aria-pressed="false"><?php blik_t( 'services.button-5347' ); ?></button>
            <button class="chip" type="button" data-f="rep" aria-pressed="false"><?php blik_t( 'services.button-d865' ); ?></button>
            <button class="chip" type="button" data-f="chk" aria-pressed="false"><?php blik_t( 'services.button-55c1' ); ?></button>
          </div>
          <p class="sr-only" aria-live="polite" data-live></p>
        </div>
        <div class="dsvc__grid" data-stagger>
          <article class="glass dsvc__i" data-spot data-in data-cat="col"><div class="dsvc__top"><span class="num-label">01</span><span class="dsvc__tag"><?php blik_t( 's3.span-4cb8' ); ?></span></div><h3><?php blik_t( 's3.h3-9007' ); ?></h3><p><?php blik_t( 's3.p-9179' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="col"><div class="dsvc__top"><span class="num-label">02</span><span class="dsvc__tag"><?php blik_t( 's4.span-14fa' ); ?></span></div><h3><?php blik_t( 's4.h3-075e' ); ?></h3><p><?php blik_t( 's4.p-1356' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="dwh"><div class="dsvc__top"><span class="num-label">03</span><span class="dsvc__tag"><?php blik_t( 's5.span-5347' ); ?></span></div><h3><?php blik_t( 's5.h3-d0a8' ); ?></h3><p><?php blik_t( 's5.p-1632' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="dwh"><div class="dsvc__top"><span class="num-label">04</span><span class="dsvc__tag"><?php blik_t( 's6.span-5347' ); ?></span></div><h3><?php blik_t( 's6.h3-5404' ); ?></h3><p><?php blik_t( 's6.p-38bd' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="rep"><div class="dsvc__top"><span class="num-label">05</span><span class="dsvc__tag"><?php blik_t( 's7.span-2929' ); ?></span></div><h3><?php blik_t( 's7.h3-4d9e' ); ?></h3><p><?php blik_t( 's7.p-739f' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="rep"><div class="dsvc__top"><span class="num-label">06</span><span class="dsvc__tag"><?php blik_t( 's8.span-d269' ); ?></span></div><h3><?php blik_t( 's8.h3-0619' ); ?></h3><p><?php blik_t( 's8.p-5cd1' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="rep"><div class="dsvc__top"><span class="num-label">07</span><span class="dsvc__tag"><?php blik_t( 's9.span-d269' ); ?></span></div><h3><?php blik_t( 's9.h3-da2b' ); ?></h3><p><?php blik_t( 's9.p-5626' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="chk"><div class="dsvc__top"><span class="num-label">08</span><span class="dsvc__tag"><?php blik_t( 's10.span-98db' ); ?></span></div><h3><?php blik_t( 's10.h3-c275' ); ?></h3><p><?php blik_t( 's10.p-6278' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="chk"><div class="dsvc__top"><span class="num-label">09</span><span class="dsvc__tag"><?php blik_t( 's11.span-98db' ); ?></span></div><h3><?php blik_t( 's11.h3-6ac1' ); ?></h3><p><?php blik_t( 's11.p-db96' ); ?></p></article>
        </div>
      </section>
      <section class="dblock" id="process" data-toc-title="Как идёт проект">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'process.p-5133' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'process.h2-f010' ); ?></h2>
          <p data-in><?php blik_t( 'process.p-cf03' ); ?></p>
        </div>
        <ol class="dsteps" data-reveal>
          <li style="--i:0"><small>01</small><h3><?php blik_t( 'process.h3-d499' ); ?></h3><p><?php blik_t( 'process.p-476f' ); ?></p><span class="res"><?php blik_t( 'process.span-59c7' ); ?></span></li>
          <li style="--i:1"><small>02</small><h3><?php blik_t( 'process.h3-48b4' ); ?></h3><p><?php blik_t( 'process.p-1eed' ); ?></p><span class="res"><?php blik_t( 'process.span-a3b4' ); ?></span></li>
          <li style="--i:2"><small>03</small><h3><?php blik_t( 'process.h3-98db' ); ?></h3><p><?php blik_t( 'process.p-8825' ); ?></p><span class="res"><?php blik_t( 'process.span-f538' ); ?></span></li>
          <li style="--i:3"><small>04</small><h3><?php blik_t( 'process.h3-c001' ); ?></h3><p><?php blik_t( 'process.p-fc13' ); ?></p><span class="res"><?php blik_t( 'process.span-5eef' ); ?></span></li>
          <li style="--i:4"><small>05</small><h3><?php blik_t( 'process.h3-56cb' ); ?></h3><p><?php blik_t( 'process.p-4020' ); ?></p><span class="res"><?php blik_t( 'process.span-43e6' ); ?></span></li>
        </ol>
      </section>
      <section class="dblock" id="why" data-toc-title="Почему ПКБ&nbsp;БЛИК+">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'why.p-da23' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'why.h2-1cf5' ); ?></h2>
        </div>
        <div class="dwhy">
          <div class="dwhy__nums" data-stagger>
            <div data-in><b><span class="ph" title="Заглушка: сколько систем-источников подключали инженеры команды"><?php blik_t( 'why.span-2002' ); ?></span></b><p><?php blik_t( 'why.p-e1e5' ); ?></p></div>
            <div data-in><b><span class="ph" title="Заглушка: сколько отчётов перевели с ручного сбора на автоматический расчёт"><?php blik_t( 'why.span-2002-2' ); ?></span></b><p><?php blik_t( 'why.p-9115' ); ?></p></div>
          </div>
          <ul class="dwhy__list" data-stagger>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-9453' ); ?></h3><p><?php blik_t( 'why.p-67b1' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-da8f' ); ?></h3><p><?php blik_t( 'why.p-a5c9' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-aee2' ); ?></h3><p><?php blik_t( 'why.p-247e' ); ?></p></div></li>
          </ul>
        </div>
      </section>
      <section class="dblock" id="related" data-toc-title="Смежные направления">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'related.p-e924' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'related.h2-9a37' ); ?></h2>
        </div>
        <div class="drel" data-stagger>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-ai' ) ); ?>" data-spot data-in style="--beam: var(--c3)"><span class="drel__g"><?php blik_t( 'related.span-44e3' ); ?></span><h3><?php blik_t( 'related.h3-1aa5' ); ?></h3><p><?php blik_t( 'related.p-0cde' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-business-apps' ) ); ?>" data-spot data-in style="--beam: var(--c2)"><span class="drel__g"><?php blik_t( 'related.span-2644' ); ?></span><h3><?php blik_t( 'related.h3-9256' ); ?></h3><p><?php blik_t( 'related.p-4eda' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-mes' ) ); ?>" data-spot data-in style="--beam: var(--c1)"><span class="drel__g"><?php blik_t( 'related.span-1699' ); ?></span><h3><?php blik_t( 'related.h3-68cd' ); ?></h3><p><?php blik_t( 'related.p-6919' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-infrastructure' ) ); ?>" data-spot data-in style="--beam: var(--c4)"><span class="drel__g"><?php blik_t( 'related.span-4790' ); ?></span><h3><?php blik_t( 'related.h3-1b9e' ); ?></h3><p><?php blik_t( 'related.p-10c5' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
        </div>
      </section>
      <section class="dblock" id="faq" data-toc-title="Частые вопросы">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'faq.p-6cf6' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'faq.h2-45c3' ); ?></h2>
        </div>
        <div class="acc" data-acc="single">
          <div class="acc__item is-open"><button class="acc__q" type="button"><?php blik_t( 'faq.button-bad9' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-a567' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-337e' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-a49e' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-cc6d' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-788e' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-44a6' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-5b69' ); ?></p></div></div></div>
        </div>
      </section>

    </div>
    <aside class="toc" data-toc aria-label="Содержание страницы">
      <h4><?php blik_t( 's12.h4-5f2f' ); ?></h4>
      <div data-toc-links></div>
      <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-message="Сквозная аналитика: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's12.button-7e37' ); ?></button>
    </aside>
  </div>
</div>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/direction.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/directions/analytics.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
