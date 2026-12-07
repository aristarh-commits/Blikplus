<?php /* Вид «direction-security» — из site/directions/security.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/direction.css' ) ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/directions/security.css' ) ); ?>">
</head>
<body data-page="directions" class="dir" style="--beam: var(--c4)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">
<!-- ============ Первый экран: щит и периметр ============ -->
<section class="phero dhero">
  <div class="phero__grid">
    <div class="phero__text">
      <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's1.a-01dd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-34b5' ); ?></span></nav>
      <a class="dhero__grp" href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's2.a-b451' ); ?></a>
      <h1 class="h1 se-h1" data-split><?php blik_t( 's2.h1-34b5' ); ?></h1>
      <p class="lead" data-in><?php blik_t( 's2.p-1098' ); ?></p>
      <div class="btns" data-in><button class="btn" type="button" data-modal-open="contact" data-topic="task" data-message="Информационная безопасность: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.button-0407' ); ?></button><a class="btn btn--glass" href="#services"><?php blik_t( 's2.a-81a5' ); ?></a></div>
    </div>
    <div class="phero__art" data-reveal>
      <svg class="shero" viewBox="0 0 540 540" aria-hidden="true">
        <defs>
          <linearGradient id="sh-wg" x1="270" y1="0" x2="96" y2="0" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="rgb(220 228 222)" stop-opacity=".26"/><stop offset="1" stop-color="rgb(220 228 222)" stop-opacity="0"/></linearGradient>
          <radialGradient id="sh-core" cx="270" cy="270" r="190" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="rgb(220 228 222)" stop-opacity=".09"/><stop offset="1" stop-color="rgb(220 228 222)" stop-opacity="0"/></radialGradient>
        </defs>
        <circle class="sh-glow" cx="270" cy="270" r="190"/>
        <circle class="sh-rim draw" pathLength="1" cx="270" cy="270" r="236"/>
        <path class="sh-ticks" d="M270.0 44.0L270.0 34.0M290.1 39.9L290.6 34.9M310.1 42.5L311.0 37.6M329.8 46.9L331.1 42.0M349.0 52.9L350.7 48.2M367.6 60.6L369.7 56.1M383.0 74.3L388.0 65.6M402.5 80.8L405.4 76.7M418.5 93.0L421.7 89.2M433.3 106.7L436.9 103.1M447.0 121.5L450.8 118.3M459.2 137.5L463.3 134.6M465.7 157.0L474.4 152.0M479.4 172.4L483.9 170.3M487.1 191.0L491.8 189.3M493.1 210.2L498.0 208.9M497.5 229.9L502.4 229.0M500.1 249.9L505.1 249.4M496.0 270.0L506.0 270.0M500.1 290.1L505.1 290.6M497.5 310.1L502.4 311.0M493.1 329.8L498.0 331.1M487.1 349.0L491.8 350.7M479.4 367.6L483.9 369.7M465.7 383.0L474.4 388.0M459.2 402.5L463.3 405.4M447.0 418.5L450.8 421.7M433.3 433.3L436.9 436.9M418.5 447.0L421.7 450.8M402.5 459.2L405.4 463.3M383.0 465.7L388.0 474.4M367.6 479.4L369.7 483.9M349.0 487.1L350.7 491.8M329.8 493.1L331.1 498.0M310.1 497.5L311.0 502.4M290.1 500.1L290.6 505.1M270.0 496.0L270.0 506.0M249.9 500.1L249.4 505.1M229.9 497.5L229.0 502.4M210.2 493.1L208.9 498.0M191.0 487.1L189.3 491.8M172.4 479.4L170.3 483.9M157.0 465.7L152.0 474.4M137.5 459.2L134.6 463.3M121.5 447.0L118.3 450.8M106.7 433.3L103.1 436.9M93.0 418.5L89.2 421.7M80.8 402.5L76.7 405.4M74.3 383.0L65.6 388.0M60.6 367.6L56.1 369.7M52.9 349.0L48.2 350.7M46.9 329.8L42.0 331.1M42.5 310.1L37.6 311.0M39.9 290.1L34.9 290.6M44.0 270.0L34.0 270.0M39.9 249.9L34.9 249.4M42.5 229.9L37.6 229.0M46.9 210.2L42.0 208.9M52.9 191.0L48.2 189.3M60.6 172.4L56.1 170.3M74.3 157.0L65.6 152.0M80.8 137.5L76.7 134.6M93.0 121.5L89.2 118.3M106.7 106.7L103.1 103.1M121.5 93.0L118.3 89.2M137.5 80.8L134.6 76.7M157.0 74.3L152.0 65.6M172.4 60.6L170.3 56.1M191.0 52.9L189.3 48.2M210.2 46.9L208.9 42.0M229.9 42.5L229.0 37.6M249.9 39.9L249.4 34.9"/>
        <g class="sh-scan"><path class="sh-wedge" d="M270 270L89.2 118.3A236 236 0 0 1 270.0 34.0Z"/><path class="sh-ray" d="M270 270L270.0 34.0"/></g>
        <g class="sh-nodes"><g class="sh-n sh-n--o" style="--d:6.16s"><rect x="189" y="188" width="22" height="16" rx="4"/><circle cx="200" cy="196" r="2.2"/></g><g class="sh-n sh-n--o" style="--d:0.00s"><rect x="259" y="166" width="22" height="16" rx="4"/><circle cx="270" cy="174" r="2.2"/></g><g class="sh-n sh-n--o" style="--d:0.84s"><rect x="329" y="188" width="22" height="16" rx="4"/><circle cx="340" cy="196" r="2.2"/></g><g class="sh-n sh-n--s" style="--d:4.34s"><rect x="195" y="330" width="22" height="16" rx="4"/><circle cx="206" cy="338" r="2.2"/></g><g class="sh-n sh-n--s" style="--d:3.50s"><rect x="259" y="356" width="22" height="16" rx="4"/><circle cx="270" cy="364" r="2.2"/></g><g class="sh-n sh-n--s" style="--d:2.66s"><rect x="323" y="330" width="22" height="16" rx="4"/><circle cx="334" cy="338" r="2.2"/></g></g>
        <g class="sh-ports"><circle cx="350.7" cy="48.2" r="3.5" style="--d:0.39s"/><circle cx="498.0" cy="208.9" r="3.5" style="--d:1.46s"/><circle cx="421.7" cy="450.8" r="3.5" style="--d:2.72s"/><circle cx="189.3" cy="491.8" r="3.5" style="--d:3.89s"/><circle cx="42.0" cy="331.1" r="3.5" style="--d:4.96s"/><circle cx="118.3" cy="89.2" r="3.5" style="--d:6.22s"/></g>
        <!-- щит -->
        <path class="sh-shield2" d="M270 92L420 146V262C420 352 356 418 270 456C184 418 120 352 120 262V146Z" transform="translate(270 274) scale(.86) translate(-270 -274)"/>
        <path class="sh-shield draw" pathLength="1" d="M270 92L420 146V262C420 352 356 418 270 456C184 418 120 352 120 262V146Z"/>
        <g class="sh-in">
          <text class="svg-t" x="270" y="140" text-anchor="middle">СЕТЬ ОФИСА</text>
          <text class="svg-t" x="270" y="412" text-anchor="middle">СЕТЬ ЦЕХА</text>
          <path class="sh-link" d="M211 196L259 178M281 178L329 196M217 338L259 360M281 360L323 338"/>
          <path class="sh-wall" d="M140 268H248M292 268H400"/>
          <path class="sh-link sh-link--v" d="M270 182V256M270 280V356"/>
          <rect class="sh-gate" x="250" y="256" width="40" height="24" rx="7"/>
          <path class="sh-lock" d="M265 266v-3a5 5 0 0 1 10 0v3M263 266h14v8h-14z"/>
          <text class="svg-t" x="300" y="290">шлюз</text>
        </g>
        <path class="pulse sh-p" pathLength="100" d="M270 356V182"/>
        <path class="pulse pulse--w sh-p sh-p--w" pathLength="100" d="M270 356V182"/>
        <!-- попытка снаружи: останавливается на щите -->
        <path class="sh-threat" d="M34 470L148 382"/>
        <path class="pulse sh-tp" pathLength="100" d="M34 470L148 382"/>
        <circle class="sh-hit" cx="150" cy="380" r="8"/>
      </svg>
    </div>
  </div>
  <div class="phero__foot" data-in>
    <div><?php blik_t( 's2.div-1244' ); ?></div>
    <div><?php blik_t( 's2.div-62d2' ); ?></div>
    <div><?php blik_t( 's2.div-f4e8' ); ?></div>
    <div><?php blik_t( 's2.div-c8bb' ); ?></div>
  </div>
</section>
<!-- ============ Фирменная сцена: роли × системы и журнал ============ -->
<section class="sec wrap dscene beam-top" id="access" data-toc-title="Права и журнал">
  <div class="shead">
    <div><p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'access.p-5518' ); ?></p><h2 class="h2" data-split><?php blik_t( 'access.h2-f4d2' ); ?></h2></div>
    <p class="lead" data-in><?php blik_t( 'access.p-cecf' ); ?></p>
  </div>
  <div class="rx is-after" data-rx>
    <div class="rx__bar">
      <div class="rx__mode" role="group" aria-label="Режим сравнения">
        <button type="button" aria-pressed="false" data-mode="before"><?php blik_t( 'access.button-11fd' ); ?></button>
        <button type="button" aria-pressed="true" data-mode="after"><?php blik_t( 'access.button-cccd' ); ?></button>
      </div>
      <p class="rx__hint"><?php blik_t( 'access.p-6be6' ); ?></p>
    </div>
    <div class="rx__grid">
      <div class="rx__board glass" data-reveal>
        <table class="rx__t">
          <caption class="sr-only"><?php blik_t( 'access.caption-0dda' ); ?></caption>
          <thead>
            <tr class="rx__zones"><td></td><th scope="colgroup" colspan="2"><?php blik_t( 'access.th-562a' ); ?></th><th class="z" scope="colgroup" colspan="3"><span class="gate" aria-hidden="true"></span><?php blik_t( 'access.th-e4a8' ); ?></th></tr>
            <tr class="rx__sys"><td></td><th scope="col"><?php blik_t( 'access.th-4aca' ); ?></th><th scope="col"><?php blik_t( 'access.th-b912' ); ?></th><th class="z" scope="col"><?php blik_t( 'access.th-33b7' ); ?></th><th scope="col"><span class="l"><?php blik_t( 'access.span-9b19' ); ?></span><span class="s" aria-hidden="true">Док.</span></th><th scope="col"><span class="l"><?php blik_t( 'access.span-d269' ); ?></span><span class="s" aria-hidden="true">Отч.</span></th></tr>
          </thead>
          <tbody></tbody>
        </table>
        <ul class="rx__legend" aria-label="Обозначения">
          <li><span class="rx__c" data-l="0"></span><?php blik_t( 'access.li-7cf6' ); ?></li>
          <li><span class="rx__c" data-l="r"></span><?php blik_t( 'access.li-4703' ); ?></li>
          <li><span class="rx__c" data-l="w"></span><?php blik_t( 'access.li-a93c' ); ?></li>
          <li><span class="rx__c" data-l="a"></span><?php blik_t( 'access.li-3c97' ); ?></li>
          <li><span class="rx__c" data-l="t"></span><?php blik_t( 'access.li-d4cf' ); ?></li>
          <li class="x"><span class="rx__c is-x" data-l="w"></span><?php blik_t( 'access.li-fa3c' ); ?></li>
        </ul>
      </div>
      <div class="rx__info glass" data-spot data-in="right">
        <div class="rx__bars" aria-hidden="true"></div>
        <div aria-live="polite">
          <p class="rx__k"><span data-rx-n><?php blik_t( 'access.span-855e' ); ?></span><?php blik_t( 'access.p-ab51' ); ?></p>
          <h3 data-rx-role><?php blik_t( 'access.h3-15b9' ); ?></h3>
          <p class="rx__txt" data-rx-txt></p>
          <p class="rx__st" data-rx-st></p>
        </div>
        <div class="rx__nav">
          <button class="arrow" type="button" data-rx-step="-1" aria-label="Предыдущая роль"><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></button>
          <button class="arrow" type="button" data-rx-step="1" aria-label="Следующая роль"><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></button>
        </div>
      </div>
    </div>
    <div class="rx__log glass">
      <div class="rx__lh"><p><?php blik_t( 'access.p-e774' ); ?></p><span><?php blik_t( 'access.span-b5e2' ); ?></span></div>
      <div class="rx__cols" aria-hidden="true"><span>Время</span><span>Кто</span><span>Система</span><span>Что изменили</span><span>Итог</span></div>
      <ol class="rx__lines" aria-label="Журнал изменений, пример"></ol>
    </div>
  </div>
</section>
<!-- ============ Содержание ============ -->
<div class="wrap dinner">
  <div class="inner">
    <div>
      <section class="dblock dsvc" id="services" data-toc-title="Что делаем">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'services.p-81a5' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'services.h2-94d4' ); ?></h2>
          <p data-in><?php blik_t( 'services.p-bd97' ); ?></p>
        </div>
        <div class="dsvc__bar" data-in>
          <div class="chips" role="group" aria-label="Тип работ">
            <button class="chip" type="button" data-f="" aria-pressed="true"><?php blik_t( 'services.button-fd08' ); ?></button>
            <button class="chip" type="button" data-f="acc" aria-pressed="false"><?php blik_t( 'services.button-71ca' ); ?></button>
            <button class="chip" type="button" data-f="prt" aria-pressed="false"><?php blik_t( 'services.button-4191' ); ?></button>
            <button class="chip" type="button" data-f="log" aria-pressed="false"><?php blik_t( 'services.button-4e61' ); ?></button>
            <button class="chip" type="button" data-f="doc" aria-pressed="false"><?php blik_t( 'services.button-093c' ); ?></button>
          </div>
          <p class="sr-only" aria-live="polite" data-live></p>
        </div>
        <div class="dsvc__grid" data-stagger>
          <article class="glass dsvc__i" data-spot data-in data-cat="acc"><div class="dsvc__top"><span class="num-label">01</span><span class="dsvc__tag"><?php blik_t( 's3.span-e39f' ); ?></span></div><h3><?php blik_t( 's3.h3-b683' ); ?></h3><p><?php blik_t( 's3.p-b9cc' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="acc"><div class="dsvc__top"><span class="num-label">02</span><span class="dsvc__tag"><?php blik_t( 's4.span-e39f' ); ?></span></div><h3><?php blik_t( 's4.h3-bb77' ); ?></h3><p><?php blik_t( 's4.p-a6c6' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="acc"><div class="dsvc__top"><span class="num-label">03</span><span class="dsvc__tag"><?php blik_t( 's5.span-e39f' ); ?></span></div><h3><?php blik_t( 's5.h3-9a48' ); ?></h3><p><?php blik_t( 's5.p-a627' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="prt"><div class="dsvc__top"><span class="num-label">04</span><span class="dsvc__tag"><?php blik_t( 's6.span-7ec5' ); ?></span></div><h3><?php blik_t( 's6.h3-7019' ); ?></h3><p><?php blik_t( 's6.p-7284' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="prt"><div class="dsvc__top"><span class="num-label">05</span><span class="dsvc__tag"><?php blik_t( 's7.span-7ec5' ); ?></span></div><h3><?php blik_t( 's7.h3-3567' ); ?></h3><p><?php blik_t( 's7.p-4915' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="log"><div class="dsvc__top"><span class="num-label">06</span><span class="dsvc__tag"><?php blik_t( 's8.span-d821' ); ?></span></div><h3><?php blik_t( 's8.h3-e774' ); ?></h3><p><?php blik_t( 's8.p-7f02' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="log"><div class="dsvc__top"><span class="num-label">07</span><span class="dsvc__tag"><?php blik_t( 's9.span-3468' ); ?></span></div><h3><?php blik_t( 's9.h3-e630' ); ?></h3><p><?php blik_t( 's9.p-539d' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="doc"><div class="dsvc__top"><span class="num-label">08</span><span class="dsvc__tag"><?php blik_t( 's10.span-9b19' ); ?></span></div><h3><?php blik_t( 's10.h3-64c6' ); ?></h3><p><?php blik_t( 's10.p-6ae9' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="doc"><div class="dsvc__top"><span class="num-label">09</span><span class="dsvc__tag"><?php blik_t( 's11.span-9b19' ); ?></span></div><h3><?php blik_t( 's11.h3-37bb' ); ?></h3><p><?php blik_t( 's11.p-8fc1' ); ?></p></article>
        </div>
      </section>
      <section class="dblock" id="process" data-toc-title="Как идёт проект">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'process.p-5133' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'process.h2-731e' ); ?></h2>
          <p data-in><?php blik_t( 'process.p-618d' ); ?></p>
        </div>
        <ol class="dsteps" data-reveal>
          <li style="--i:0"><small>01</small><h3><?php blik_t( 'process.h3-d499' ); ?></h3><p><?php blik_t( 'process.p-0051' ); ?></p><span class="res"><?php blik_t( 'process.span-e654' ); ?></span></li>
          <li style="--i:1"><small>02</small><h3><?php blik_t( 'process.h3-48b4' ); ?></h3><p><?php blik_t( 'process.p-05b9' ); ?></p><span class="res"><?php blik_t( 'process.span-9049' ); ?></span></li>
          <li style="--i:2"><small>03</small><h3><?php blik_t( 'process.h3-4579' ); ?></h3><p><?php blik_t( 'process.p-3084' ); ?></p><span class="res"><?php blik_t( 'process.span-517c' ); ?></span></li>
          <li style="--i:3"><small>04</small><h3><?php blik_t( 'process.h3-c001' ); ?></h3><p><?php blik_t( 'process.p-5352' ); ?></p><span class="res"><?php blik_t( 'process.span-e13c' ); ?></span></li>
          <li style="--i:4"><small>05</small><h3><?php blik_t( 'process.h3-56cb' ); ?></h3><p><?php blik_t( 'process.p-7194' ); ?></p><span class="res"><?php blik_t( 'process.span-3129' ); ?></span></li>
        </ol>
      </section>
      <section class="dblock" id="why" data-toc-title="Почему ПКБ&nbsp;БЛИК+">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'why.p-da23' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'why.h2-53c8' ); ?></h2>
        </div>
        <div class="dwhy">
          <div class="dwhy__nums" data-stagger>
            <div data-in><b><span class="ph" title="Заглушка: в скольких системах инженеры команды настраивали права и роли"><?php blik_t( 'why.span-2002' ); ?></span></b><p><?php blik_t( 'why.p-82e4' ); ?></p></div>
            <div data-in><b><span class="ph" title="Заглушка: средний опыт команды в защите информации, лет"><?php blik_t( 'why.span-2002-2' ); ?></span></b><p><?php blik_t( 'why.p-883d' ); ?></p></div>
          </div>
          <ul class="dwhy__list" data-stagger>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-004b' ); ?></h3><p><?php blik_t( 'why.p-7f7f' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-d8f9' ); ?></h3><p><?php blik_t( 'why.p-093f' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-1359' ); ?></h3><p><?php blik_t( 'why.p-befa' ); ?></p></div></li>
          </ul>
        </div>
      </section>
      <section class="dblock" id="related" data-toc-title="Смежные направления">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'related.p-e924' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'related.h2-d61a' ); ?></h2>
        </div>
        <div class="drel" data-stagger>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-infrastructure' ) ); ?>" data-spot data-in style="--beam: var(--c4)"><span class="drel__g"><?php blik_t( 'related.span-4790' ); ?></span><h3><?php blik_t( 'related.h3-1b9e' ); ?></h3><p><?php blik_t( 'related.p-43a1' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-industrial-automation' ) ); ?>" data-spot data-in style="--beam: var(--c1)"><span class="drel__g"><?php blik_t( 'related.span-1699' ); ?></span><h3><?php blik_t( 'related.h3-16fc' ); ?></h3><p><?php blik_t( 'related.p-e8bb' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-business-apps' ) ); ?>" data-spot data-in style="--beam: var(--c2)"><span class="drel__g"><?php blik_t( 'related.span-2644' ); ?></span><h3><?php blik_t( 'related.h3-9256' ); ?></h3><p><?php blik_t( 'related.p-23de' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-ai' ) ); ?>" data-spot data-in style="--beam: var(--c3)"><span class="drel__g"><?php blik_t( 'related.span-44e3' ); ?></span><h3><?php blik_t( 'related.h3-1aa5' ); ?></h3><p><?php blik_t( 'related.p-d54b' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
        </div>
      </section>
      <section class="dblock" id="faq" data-toc-title="Частые вопросы">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'faq.p-6cf6' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'faq.h2-45c3' ); ?></h2>
        </div>
        <div class="acc" data-acc="single">
          <div class="acc__item is-open"><button class="acc__q" type="button"><?php blik_t( 'faq.button-17d8' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-eafb' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-c813' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-49b5' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-6fb1' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-c748' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-2ae5' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-730f' ); ?></p></div></div></div>
        </div>
      </section>

    </div>
    <aside class="toc" data-toc aria-label="Содержание страницы">
      <h4><?php blik_t( 's12.h4-5f2f' ); ?></h4>
      <div data-toc-links></div>
      <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-message="Информационная безопасность: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's12.button-7e37' ); ?></button>
    </aside>
  </div>
</div>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/direction.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/directions/security.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
