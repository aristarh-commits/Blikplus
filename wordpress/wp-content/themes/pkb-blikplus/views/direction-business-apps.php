<?php /* Вид «direction-business-apps» — из site/directions/business-apps.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/direction.css' ) ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/directions/business-apps.css' ) ); ?>">
</head>
<body data-page="directions" class="dir" style="--beam: var(--c2)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">

<!-- ============ Первый экран: документы собираются светом ============ -->
<section class="phero dhero">
  <div class="phero__grid">
    <div class="phero__text">
      <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's1.a-01dd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-9256' ); ?></span></nav>
      <a class="dhero__grp" href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's2.a-76d8' ); ?></a>
      <h1 class="h1" data-split><?php blik_t( 's2.h1-e2ca' ); ?></h1>
      <p class="lead" data-in><?php blik_t( 's2.p-c1a7' ); ?></p>
      <div class="btns" data-in><button class="btn" type="button" data-modal-open="contact" data-topic="task" data-message="Бизнес‑приложения (ERP, 1С): "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.button-0407' ); ?></button><a class="btn btn--glass" href="#services"><?php blik_t( 's2.a-81a5' ); ?></a></div>
    </div>
    <div class="phero__art" data-reveal data-ba-art>
      <svg class="bastack" viewBox="0 0 540 540" aria-hidden="true">
        <defs>
          <linearGradient id="ba-val" x1="0" x2="1"><stop offset="0" stop-color="rgb(97 178 57)" stop-opacity=".55"/><stop offset="1" stop-color="rgb(180 240 106)"/></linearGradient>
          <linearGradient id="ba-sheen" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".07"/><stop offset=".5" stop-color="#fff" stop-opacity=".015"/><stop offset="1" stop-color="#fff" stop-opacity=".04"/></linearGradient>
        </defs>
        <!-- копии: накладная и счёт — данные приходят в них из заказа -->
        <g class="ba-copy">
          <rect class="ba-sheet draw" pathLength="1" x="148" y="42" width="320" height="360" rx="18"/>
          <text class="svg-t" x="172" y="70">РАСХОДНАЯ НАКЛАДНАЯ</text>
          <path class="ba-edge" d="M434 134h22M434 180h22M434 226h22M434 272h22M434 318h22"/>
          <path class="ba-tick" data-r="0" d="M434 134h22"/><path class="ba-tick" data-r="1" d="M434 180h22"/><path class="ba-tick" data-r="2" d="M434 226h22"/><path class="ba-tick" data-r="3" d="M434 272h22"/><path class="ba-tick" data-r="4" d="M434 318h22"/>
        </g>
        <g class="ba-copy">
          <rect class="ba-sheet draw" pathLength="1" x="104" y="86" width="320" height="360" rx="18" style="--i:1"/>
          <text class="svg-t" x="128" y="114">СЧЁТ НА&nbsp;ОПЛАТУ</text>
          <path class="ba-edge" d="M390 178h22M390 224h22M390 270h22M390 316h22M390 362h22"/>
          <path class="ba-tick" data-r="0" d="M390 178h22"/><path class="ba-tick" data-r="1" d="M390 224h22"/><path class="ba-tick" data-r="2" d="M390 270h22"/><path class="ba-tick" data-r="3" d="M390 316h22"/><path class="ba-tick" data-r="4" d="M390 362h22"/>
        </g>
        <!-- заказ -->
        <rect class="ba-sheet ba-sheet--f draw" pathLength="1" x="60" y="130" width="320" height="360" rx="18" style="--i:2"/>
        <rect class="ba-gloss" x="60" y="130" width="320" height="360" rx="18"/>
        <text class="svg-t svg-t--b" x="84" y="162">ЗАКАЗ ПОКУПАТЕЛЯ</text>
        <text class="svg-t" x="356" y="162" text-anchor="end">ПРИМЕР</text>
        <path class="ba-div" d="M60 180H380"/>
        <!-- переходы данных в копии -->
        <path class="ba-jump-b" d="M356 222L400 178L444 134M356 268L400 224L444 180M356 314L400 270L444 226M356 360L400 316L444 272M356 406L400 362L444 318"/>
        <path class="ba-jump" data-r="0" pathLength="1" d="M356 222L400 178L444 134"/>
        <path class="ba-jump" data-r="1" pathLength="1" d="M356 268L400 224L444 180"/>
        <path class="ba-jump" data-r="2" pathLength="1" d="M356 314L400 270L444 226"/>
        <path class="ba-jump" data-r="3" pathLength="1" d="M356 360L400 316L444 272"/>
        <path class="ba-jump" data-r="4" pathLength="1" d="M356 406L400 362L444 318"/>
        <!-- поля заказа -->
        <g class="ba-row" data-r="0"><text class="svg-t" x="84" y="226">КЛИЕНТ</text><rect class="ba-field" x="170" y="208" width="186" height="28" rx="8"/><rect class="ba-val" x="180" y="218" width="118" height="8" rx="4"/><path class="ba-caret" d="M304 214v16"/></g>
        <g class="ba-row" data-r="1"><text class="svg-t" x="84" y="272">ТОВАР</text><rect class="ba-field" x="170" y="254" width="186" height="28" rx="8"/><rect class="ba-val" x="180" y="264" width="96" height="8" rx="4"/><path class="ba-caret" d="M282 260v16"/></g>
        <g class="ba-row" data-r="2"><text class="svg-t" x="84" y="318">КОЛ‑ВО</text><rect class="ba-field" x="170" y="300" width="186" height="28" rx="8"/><rect class="ba-val" x="180" y="310" width="44" height="8" rx="4"/><path class="ba-caret" d="M230 306v16"/></g>
        <g class="ba-row" data-r="3"><text class="svg-t" x="84" y="364">ЦЕНА</text><rect class="ba-field" x="170" y="346" width="186" height="28" rx="8"/><rect class="ba-val" x="180" y="356" width="70" height="8" rx="4"/><path class="ba-caret" d="M256 352v16"/></g>
        <g class="ba-row" data-r="4"><text class="svg-t" x="84" y="410">СКЛАД</text><rect class="ba-field" x="170" y="392" width="186" height="28" rx="8"/><rect class="ba-val" x="180" y="402" width="104" height="8" rx="4"/><path class="ba-caret" d="M290 398v16"/></g>
        <!-- итог -->
        <path class="ba-div" d="M60 438H380"/>
        <g class="ba-done" data-r="5"><circle cx="94" cy="464" r="11"/><path d="M89 464.5l3.5 3.5 7-7.5"/><text class="svg-t" x="114" y="468">СЧЁТ И&nbsp;НАКЛАДНАЯ ГОТОВЫ</text></g>
        <text class="svg-t ba-once" x="10" y="528">ВВОД ОДИН РАЗ</text>
        <path class="ba-once-l" d="M110 524H300"/>
      </svg>
    </div>
  </div>
  <div class="phero__foot" data-in>
    <div><?php blik_t( 's2.div-c158' ); ?></div>
    <div><?php blik_t( 's2.div-5ade' ); ?></div>
    <div><?php blik_t( 's2.div-5877' ); ?></div>
    <div><?php blik_t( 's2.div-8607' ); ?></div>
  </div>
</section>

<!-- ============ Фирменная сцена: ввод один раз ============ -->
<section class="sec wrap dscene beam-top" id="flow" data-toc-title="Ввод один раз">
  <div class="shead">
    <div><p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'flow.p-894b' ); ?></p><h2 class="h2" data-split><?php blik_t( 'flow.h2-1c6d' ); ?></h2></div>
    <p class="lead" data-in><?php blik_t( 'flow.p-bfa9' ); ?></p>
  </div>
  <div class="once" data-once>
    <div class="once__bar" data-in>
      <div class="once__seg" role="group" aria-label="Как проходит заказ">
        <i class="once__ind" aria-hidden="true"></i>
        <button type="button" data-mode="before" aria-pressed="true"><?php blik_t( 'flow.button-b89a' ); ?></button>
        <button type="button" data-mode="after" aria-pressed="false"><?php blik_t( 'flow.button-c7d3' ); ?></button>
      </div>
      <button class="btn btn--sm btn--glass once__run" type="button" data-once-run><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg><?php blik_t( 'flow.button-06b3' ); ?></button>
      <dl class="once__stats" aria-label="В этом примере">
        <div><dt><?php blik_t( 'flow.dt-6da3' ); ?></dt><dd><b data-a="4" data-b="0">4</b></dd></div>
        <div><dt><?php blik_t( 'flow.dt-53ac' ); ?></dt><dd><b data-a="1" data-b="0">1</b></dd></div>
      </dl>
    </div>
    <div class="once__line" data-reveal>
      <div class="once__rail" aria-hidden="true"><i class="once__fill"></i></div>
      <i class="once__dot" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 3h7l4 4v14H7z"/><path d="M10 11h5M10 15h5"/></svg></i>

      <div class="once__col once__col--doc">
        <span class="once__node" aria-hidden="true"><svg class="ico" viewBox="0 0 24 24"><path d="M7 3h7l4 4v14H7z"/><path d="M14 3v4h4M10 12h5M10 16h5"/></svg></span>
        <article class="once__card">
          <p class="once__k"><?php blik_t( 's3.p-8c19' ); ?></p>
          <h3><?php blik_t( 's3.h3-1be2' ); ?></h3>
          <dl class="once__fields"><div><dt><?php blik_t( 's3.dt-190a' ); ?></dt><dd><?php blik_t( 's3.dd-ba08' ); ?></dd></div><div><dt><?php blik_t( 's3.dt-6388' ); ?></dt><dd><?php blik_t( 's3.dd-ff57' ); ?></dd></div><div><dt><?php blik_t( 's3.dt-5766' ); ?></dt><dd><?php blik_t( 's3.dd-9874' ); ?></dd></div></dl>
          <p class="once__st"><span class="is-a"><?php blik_t( 's3.span-ec0c' ); ?></span><span class="is-b"><?php blik_t( 's3.span-4994' ); ?></span></p>
        </article>
      </div>

      <div class="once__col" data-st="0">
        <span class="once__node" aria-hidden="true"><svg class="ico" viewBox="0 0 24 24"><path d="M3 21V9l9-5 9 5v12"/><path d="M7 21v-7h10v7M7 17.5h10"/></svg><svg class="once__ok" viewBox="0 0 24 24"><use href="#i-check"/></svg></span>
        <article class="once__card">
          <p class="once__k"><?php blik_t( 's4.p-3d8b' ); ?></p>
          <h3><?php blik_t( 's4.h3-7094' ); ?></h3>
          <p class="once__val"><span><?php blik_t( 's4.span-5ec3' ); ?></span></p>
          <p class="once__st"><span class="is-a"><?php blik_t( 's4.span-6b7f' ); ?></span><span class="is-b"><?php blik_t( 's4.span-63f9' ); ?></span></p>
        </article>
      </div>

      <div class="once__col" data-st="1">
        <span class="once__node" aria-hidden="true"><svg class="ico" viewBox="0 0 24 24"><path d="M3 21V10l5 3v-3l5 3V5h5v16z"/><path d="M2 21h20"/></svg><svg class="once__ok" viewBox="0 0 24 24"><use href="#i-check"/></svg></span>
        <article class="once__card">
          <p class="once__k"><?php blik_t( 's5.p-3bd2' ); ?></p>
          <h3><?php blik_t( 's5.h3-aeae' ); ?></h3>
          <p class="once__val"><span><?php blik_t( 's5.span-5ec3' ); ?></span></p>
          <p class="once__st"><span class="is-a"><?php blik_t( 's5.span-c54f' ); ?></span><span class="is-b"><?php blik_t( 's5.span-eaea' ); ?></span></p>
        </article>
      </div>

      <div class="once__col" data-st="2" data-err>
        <span class="once__node" aria-hidden="true"><svg class="ico" viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8.5 7.5h7M8.5 11.5h1M12 11.5h1M15.5 11.5h0M8.5 15.5h1M12 15.5h1"/></svg><svg class="once__ok" viewBox="0 0 24 24"><use href="#i-check"/></svg></span>
        <article class="once__card">
          <p class="once__k"><?php blik_t( 's6.p-f8b7' ); ?></p>
          <h3><?php blik_t( 's6.h3-ea40' ); ?></h3>
          <p class="once__val"><span class="is-a"><?php blik_t( 's6.span-9119' ); ?></span><span class="is-b"><?php blik_t( 's6.span-960f' ); ?></span></p>
          <p class="once__st"><span class="is-a"><?php blik_t( 's6.span-af2f' ); ?></span><span class="is-b"><?php blik_t( 's6.span-5ad2' ); ?></span></p>
        </article>
      </div>

      <div class="once__col" data-st="3">
        <span class="once__node" aria-hidden="true"><svg class="ico" viewBox="0 0 24 24"><path d="M4 4v16h16"/><path d="M8 16v-4M12 16V8M16 16v-6"/></svg><svg class="once__ok" viewBox="0 0 24 24"><use href="#i-check"/></svg></span>
        <article class="once__card">
          <p class="once__k"><?php blik_t( 's7.p-8950' ); ?></p>
          <h3><?php blik_t( 's7.h3-ff84' ); ?></h3>
          <p class="once__val"><span><?php blik_t( 's7.span-5108' ); ?></span></p>
          <p class="once__st"><span class="is-a"><?php blik_t( 's7.span-7c56' ); ?></span><span class="is-b"><?php blik_t( 's7.span-654a' ); ?></span></p>
        </article>
      </div>
    </div>
    <p class="sr-only" aria-live="polite" data-once-live></p>
  </div>
  <div class="dscene__legend" data-in><span><?php blik_t( 'flow.span-9fe6' ); ?></span><span><?php blik_t( 'flow.span-298c' ); ?></span></div>
</section>

<!-- ============ Содержание ============ -->
<div class="wrap dinner">
  <div class="inner">
    <div>

      <section class="dblock dsvc" id="services" data-toc-title="Что делаем">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'services.p-81a5' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'services.h2-ab75' ); ?></h2>
          <p data-in><?php blik_t( 'services.p-3028' ); ?></p>
        </div>
        <div class="dsvc__bar" data-in>
          <div class="chips" role="group" aria-label="Тип работ">
            <button class="chip" type="button" data-f="" aria-pressed="true"><?php blik_t( 'services.button-fd08' ); ?></button>
            <button class="chip" type="button" data-f="impl" aria-pressed="false"><?php blik_t( 'services.button-f7ed' ); ?></button>
            <button class="chip" type="button" data-f="int" aria-pressed="false"><?php blik_t( 'services.button-9db5' ); ?></button>
            <button class="chip" type="button" data-f="mig" aria-pressed="false"><?php blik_t( 'services.button-2c83' ); ?></button>
            <button class="chip" type="button" data-f="sup" aria-pressed="false"><?php blik_t( 'services.button-f013' ); ?></button>
          </div>
          <p class="sr-only" aria-live="polite" data-live></p>
        </div>
        <div class="dsvc__grid" data-stagger>
          <article class="glass dsvc__i" data-spot data-in data-cat="impl"><div class="dsvc__top"><span class="num-label">01</span><span class="dsvc__tag"><?php blik_t( 's8.span-f7ed' ); ?></span></div><h3><?php blik_t( 's8.h3-47dd' ); ?></h3><p><?php blik_t( 's8.p-bc91' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="impl"><div class="dsvc__top"><span class="num-label">02</span><span class="dsvc__tag"><?php blik_t( 's9.span-f7ed' ); ?></span></div><h3><?php blik_t( 's9.h3-3735' ); ?></h3><p><?php blik_t( 's9.p-bcb6' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="int"><div class="dsvc__top"><span class="num-label">03</span><span class="dsvc__tag"><?php blik_t( 's10.span-605d' ); ?></span></div><h3><?php blik_t( 's10.h3-5519' ); ?></h3><p><?php blik_t( 's10.p-c537' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="int"><div class="dsvc__top"><span class="num-label">04</span><span class="dsvc__tag"><?php blik_t( 's11.span-605d' ); ?></span></div><h3><?php blik_t( 's11.h3-2fe8' ); ?></h3><p><?php blik_t( 's11.p-2569' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="int"><div class="dsvc__top"><span class="num-label">05</span><span class="dsvc__tag"><?php blik_t( 's12.span-e095' ); ?></span></div><h3><?php blik_t( 's12.h3-1d22' ); ?></h3><p><?php blik_t( 's12.p-895d' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="mig"><div class="dsvc__top"><span class="num-label">06</span><span class="dsvc__tag"><?php blik_t( 's13.span-07ec' ); ?></span></div><h3><?php blik_t( 's13.h3-6c2e' ); ?></h3><p><?php blik_t( 's13.p-1adc' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="mig"><div class="dsvc__top"><span class="num-label">07</span><span class="dsvc__tag"><?php blik_t( 's14.span-07ec' ); ?></span></div><h3><?php blik_t( 's14.h3-b09d' ); ?></h3><p><?php blik_t( 's14.p-b285' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="sup"><div class="dsvc__top"><span class="num-label">08</span><span class="dsvc__tag"><?php blik_t( 's15.span-f013' ); ?></span></div><h3><?php blik_t( 's15.h3-e855' ); ?></h3><p><?php blik_t( 's15.p-5c80' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="sup"><div class="dsvc__top"><span class="num-label">09</span><span class="dsvc__tag"><?php blik_t( 's16.span-f013' ); ?></span></div><h3><?php blik_t( 's16.h3-58a7' ); ?></h3><p><?php blik_t( 's16.p-f64e' ); ?></p></article>
        </div>
      </section>

      <section class="dblock" id="process" data-toc-title="Как идёт проект">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'process.p-5133' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'process.h2-d776' ); ?></h2>
          <p data-in><?php blik_t( 'process.p-0f25' ); ?></p>
        </div>
        <ol class="dsteps" data-reveal>
          <li style="--i:0"><small>01</small><h3><?php blik_t( 'process.h3-d499' ); ?></h3><p><?php blik_t( 'process.p-1e53' ); ?></p><span class="res"><?php blik_t( 'process.span-fd12' ); ?></span></li>
          <li style="--i:1"><small>02</small><h3><?php blik_t( 'process.h3-48b4' ); ?></h3><p><?php blik_t( 'process.p-f1ab' ); ?></p><span class="res"><?php blik_t( 'process.span-ead7' ); ?></span></li>
          <li style="--i:2"><small>03</small><h3><?php blik_t( 'process.h3-5eca' ); ?></h3><p><?php blik_t( 'process.p-89a3' ); ?></p><span class="res"><?php blik_t( 'process.span-020f' ); ?></span></li>
          <li style="--i:3"><small>04</small><h3><?php blik_t( 'process.h3-c001' ); ?></h3><p><?php blik_t( 'process.p-e164' ); ?></p><span class="res"><?php blik_t( 'process.span-3858' ); ?></span></li>
          <li style="--i:4"><small>05</small><h3><?php blik_t( 'process.h3-56cb' ); ?></h3><p><?php blik_t( 'process.p-7621' ); ?></p><span class="res"><?php blik_t( 'process.span-bca5' ); ?></span></li>
        </ol>
      </section>

      <section class="dblock" id="why" data-toc-title="Почему ПКБ&nbsp;БЛИК+">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'why.p-da23' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'why.h2-0421' ); ?></h2>
        </div>
        <div class="dwhy">
          <div class="dwhy__nums" data-stagger>
            <div data-in><b><span class="ph" title="Заглушка: число внедрений 1С и ERP у инженеров команды"><?php blik_t( 'why.span-2002' ); ?></span></b><p><?php blik_t( 'why.p-e7ce' ); ?></p></div>
            <div data-in><b><span class="ph" title="Заглушка: средний опыт специалистов в проектах 1С и ERP, лет"><?php blik_t( 'why.span-2002-2' ); ?></span></b><p><?php blik_t( 'why.p-53bc' ); ?></p></div>
          </div>
          <ul class="dwhy__list" data-stagger>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-3551' ); ?></h3><p><?php blik_t( 'why.p-287f' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-1e01' ); ?></h3><p><?php blik_t( 'why.p-89f7' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-4bf6' ); ?></h3><p><?php blik_t( 'why.p-88b5' ); ?></p></div></li>
          </ul>
        </div>
      </section>

      <section class="dblock" id="related" data-toc-title="Смежные направления">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'related.p-e924' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'related.h2-65ee' ); ?></h2>
        </div>
        <div class="drel" data-stagger>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-consulting' ) ); ?>" data-spot data-in style="--beam: var(--c2)"><span class="drel__g"><?php blik_t( 'related.span-2644' ); ?></span><h3><?php blik_t( 'related.h3-f555' ); ?></h3><p><?php blik_t( 'related.p-6c44' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-custom-development' ) ); ?>" data-spot data-in style="--beam: var(--c2)"><span class="drel__g"><?php blik_t( 'related.span-2644-2' ); ?></span><h3><?php blik_t( 'related.h3-5889' ); ?></h3><p><?php blik_t( 'related.p-0f30' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-mes' ) ); ?>" data-spot data-in style="--beam: var(--c1)"><span class="drel__g"><?php blik_t( 'related.span-1699' ); ?></span><h3><?php blik_t( 'related.h3-68cd' ); ?></h3><p><?php blik_t( 'related.p-a702' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-analytics' ) ); ?>" data-spot data-in style="--beam: var(--c3)"><span class="drel__g"><?php blik_t( 'related.span-44e3' ); ?></span><h3><?php blik_t( 'related.h3-6cdd' ); ?></h3><p><?php blik_t( 'related.p-184e' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
        </div>
      </section>

      <section class="dblock" id="faq" data-toc-title="Частые вопросы">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'faq.p-6cf6' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'faq.h2-45c3' ); ?></h2>
        </div>
        <div class="acc" data-acc="single">
          <div class="acc__item is-open"><button class="acc__q" type="button"><?php blik_t( 'faq.button-e549' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-3d93' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-5811' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-338f' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-3bb6' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-934d' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-0234' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-5b79' ); ?></p></div></div></div>
        </div>
      </section>

    </div>
    <aside class="toc" data-toc aria-label="Содержание страницы">
      <h4><?php blik_t( 's17.h4-5f2f' ); ?></h4>
      <div data-toc-links></div>
      <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-message="Бизнес‑приложения (ERP, 1С): "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's17.button-7e37' ); ?></button>
    </aside>
  </div>
</div>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/direction.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/directions/business-apps.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
