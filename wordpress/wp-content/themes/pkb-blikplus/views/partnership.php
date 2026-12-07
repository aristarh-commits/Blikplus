<?php /* Вид «partnership» — из site/partnership.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/partnership.css' ) ); ?>">
</head>
<body data-page="partnership">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">

  <!-- Шапка: два созвездия-команды связаны через общий интерфейс -->
  <section class="phero" aria-labelledby="pt-t">
    <div class="phero__grid">
      <div class="phero__text">
        <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-1516' ); ?></span></nav>
        <h1 class="h1" id="pt-t" data-split><?php blik_t( 'pt-t.h1-78e3' ); ?></h1>
        <p class="lead" data-in style="--i:4"><?php blik_t( 'pt-t.p-ea8c' ); ?></p>
        <div class="btns" data-in style="--i:6">
          <button class="btn" type="button" data-modal-open="contact" data-topic="partner" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'pt-t.button-824f' ); ?></button>
          <a class="btn btn--glass" href="#matrix"><?php blik_t( 'pt-t.a-00e9' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>
      </div>
      <div class="phero__art" data-reveal>
        <svg class="duo" viewBox="0 0 560 480" aria-hidden="true">
          <defs>
            <radialGradient id="duoHalo"><stop offset="0" stop-color="#b4f06a" stop-opacity=".35"/><stop offset="1" stop-color="#61b239" stop-opacity="0"/></radialGradient>
          </defs>
          <circle class="duo__halo" cx="280" cy="245" r="150" fill="url(#duoHalo)"/>
          <!-- ваша команда: белое созвездие -->
          <g class="duo__mesh duo__mesh--y">
            <path class="draw" pathLength="1" d="M70 180L130 110L205 165L120 250L70 180M205 165L220 245L120 250L95 340L195 330L220 245M120 250L195 330"/>
          </g>
          <!-- ПКБ&nbsp;БЛИК+: лаймовое созвездие -->
          <g class="duo__mesh duo__mesh--b">
            <path class="draw" pathLength="1" d="M490 180L430 110L355 165L440 250L490 180M355 165L340 245L440 250L465 340L365 330L340 245M440 250L365 330"/>
          </g>
          <!-- общий интерфейс -->
          <path class="duo__seam" d="M280 92V398"/>
          <path class="duo__bridge draw" pathLength="1" style="--i:1" d="M205 165H355"/>
          <path class="duo__bridge draw" pathLength="1" style="--i:2" d="M220 245H340"/>
          <path class="duo__bridge draw" pathLength="1" style="--i:3" d="M195 330H365"/>
          <path class="pulse duo__p" pathLength="100" d="M355 165H205"/>
          <path class="pulse pulse--w duo__p" pathLength="100" d="M340 245H220"/>
          <path class="pulse duo__p" pathLength="100" style="animation-delay:-2s" d="M365 330H195"/>
          <path class="pulse pulse--w duo__p" pathLength="100" style="animation-delay:-3s" d="M365 330H195"/>
          <rect class="duo__pin" style="--i:1" x="274" y="159" width="12" height="12" rx="3"/>
          <rect class="duo__pin" style="--i:2" x="274" y="239" width="12" height="12" rx="3"/>
          <rect class="duo__pin" style="--i:3" x="274" y="324" width="12" height="12" rx="3"/>
          <g class="duo__nodes duo__nodes--y">
            <circle style="--i:0" cx="70" cy="180" r="5"/><circle style="--i:1" cx="130" cy="110" r="4"/><circle style="--i:2" cx="205" cy="165" r="6"/><circle style="--i:3" cx="120" cy="250" r="5"/><circle style="--i:4" cx="220" cy="245" r="6"/><circle style="--i:5" cx="95" cy="340" r="4"/><circle style="--i:6" cx="195" cy="330" r="6"/>
          </g>
          <g class="duo__nodes duo__nodes--b">
            <circle style="--i:0" cx="490" cy="180" r="5"/><circle style="--i:1" cx="430" cy="110" r="4"/><circle style="--i:2" cx="355" cy="165" r="6"/><circle style="--i:3" cx="440" cy="250" r="5"/><circle style="--i:4" cx="340" cy="245" r="6"/><circle style="--i:5" cx="465" cy="340" r="4"/><circle style="--i:6" cx="365" cy="330" r="6"/>
          </g>
          <g transform="translate(280 70)"><path class="duo__spark" d="M0 -16C.9 -6.6 6.6 -.9 16 0 6.6 .9 .9 6.6 0 16 -.9 6.6 -6.6 .9 -16 0 -6.6 -.9 -.9 -6.6 0 -16Z"/></g>
          <g class="duo__t">
            <text x="140" y="420" text-anchor="middle" class="duo__k">Ваша команда</text>
            <text x="140" y="444" text-anchor="middle">управление</text>
            <text x="420" y="420" text-anchor="middle" class="duo__k">ПКБ&nbsp;БЛИК+</text>
            <text x="420" y="444" text-anchor="middle">данные</text>
            <text x="280" y="34" text-anchor="middle">общий интерфейс</text>
          </g>
        </svg>
      </div>
    </div>
    <div class="phero__foot" data-in="fade" style="--i:8">
      <div><?php blik_t( 'pt-t.div-5b65' ); ?></div>
      <div><?php blik_t( 'pt-t.div-062d' ); ?></div>
      <div><?php blik_t( 'pt-t.div-5640' ); ?></div>
    </div>
  </section>

  <!-- Фирменная сцена: стыковка модулей -->
  <section class="dock" id="dock" aria-labelledby="dk-t" data-dock>
    <div class="dock__pin">
      <div class="dock__head wrap">
        <div>
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'dock.p-d5eb' ); ?></p>
          <h2 class="h2" id="dk-t" data-split><?php blik_t( 'dock.h2-c398' ); ?></h2>
        </div>
        <p class="lead" data-in><?php blik_t( 'dock.p-d013' ); ?></p>
      </div>

      <div class="dock__stage wrap">
        <div class="dock__sys" data-dock-sys>
          <div class="mod mod--you" data-dock-l>
            <div class="mod__head"><span class="mod__who"><?php blik_t( 'dock.span-1a46' ); ?></span><span class="mod__code"><?php blik_t( 'dock.span-aae5' ); ?></span></div>
            <ul class="mod__list">
              <li><?php blik_t( 'dock.li-7e30' ); ?></li>
              <li><?php blik_t( 'dock.li-f845' ); ?></li>
              <li><?php blik_t( 'dock.li-9499' ); ?></li>
            </ul>
            <span class="mod__pins" aria-hidden="true"><i></i><i></i><i></i></span>
          </div>
          <div class="seam" aria-hidden="true">
            <span class="seam__label">общий интерфейс<small>протоколы · форматы · испытания</small></span>
            <span class="seam__line" data-dock-seam></span>
            <span class="seam__glow"></span>
            <span class="seam__flash"></span>
            <span class="seam__ring"></span>
            <svg class="seam__spark" viewBox="0 0 24 24"><path d="M12 0C12.6 6.6 17.4 11.4 24 12 17.4 12.6 12.6 17.4 12 24 11.4 17.4 6.6 12.6 0 12 6.6 11.4 11.4 6.6 12 0Z"/></svg>
            <span class="dock__bus">
              <span class="bus"><i class="bus__c"></i><i class="bus__d"></i></span>
              <span class="bus"><i class="bus__c"></i><i class="bus__d"></i></span>
              <span class="bus"><i class="bus__c"></i><i class="bus__d"></i></span>
            </span>
          </div>
          <div class="mod mod--blik" data-dock-r>
            <div class="mod__head"><span class="mod__who"><?php blik_t( 'dock.span-e87f' ); ?></span><span class="mod__code"><?php blik_t( 'dock.span-57c1' ); ?></span></div>
            <ul class="mod__list">
              <li><?php blik_t( 'dock.li-5d6c' ); ?></li>
              <li><?php blik_t( 'dock.li-7832' ); ?></li>
              <li><?php blik_t( 'dock.li-c537' ); ?></li>
            </ul>
            <span class="mod__pins" aria-hidden="true"><i></i><i></i><i></i></span>
          </div>
        </div>
      </div>

      <ol class="dock__steps wrap">
        <li><i class="dock__fill" aria-hidden="true"></i><b>01</b><span><?php blik_t( 'dock.span-ca3d' ); ?></span><small><?php blik_t( 'dock.small-1975' ); ?></small></li>
        <li><i class="dock__fill" aria-hidden="true"></i><b>02</b><span><?php blik_t( 'dock.span-c343' ); ?></span><small><?php blik_t( 'dock.small-4a9d' ); ?></small></li>
        <li><i class="dock__fill" aria-hidden="true"></i><b>03</b><span><?php blik_t( 'dock.span-d542' ); ?></span><small><?php blik_t( 'dock.small-8084' ); ?></small></li>
      </ol>
    </div>
  </section>

  <!-- Матрица ответственности -->
  <section class="sec sec--alt wrap" id="matrix" aria-labelledby="mx-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'matrix.p-00e9' ); ?></p>
        <h2 class="h2" id="mx-t" data-split><?php blik_t( 'matrix.h2-d6a8' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'matrix.p-f5a5' ); ?></p>
    </div>

    <div class="mx glass" data-mx data-spot data-in>
      <div class="mx__bar">
        <div class="chips" role="group" aria-label="Сценарий">
          <button class="chip" type="button" aria-pressed="true" data-mx-s="device"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'matrix.button-a8e4' ); ?></button>
          <button class="chip" type="button" aria-pressed="false" data-mx-s="soft"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'matrix.button-f227' ); ?></button>
          <button class="chip" type="button" aria-pressed="false" data-mx-s="stand"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'matrix.button-0e76' ); ?></button>
        </div>
        <span class="mx__tag"><?php blik_t( 'matrix.span-903d' ); ?></span>
      </div>
      <p class="mx__desc" data-mx-desc aria-live="polite"><?php blik_t( 'matrix.p-0f33' ); ?></p>

      <div class="mx__grid">
        <div class="mx__row mx__row--head" aria-hidden="true">
          <span>Работы</span>
          <span class="mx__cols"><span class="mx__col mx__col--y">Ваша команда</span><span class="mx__col mx__col--j">Вместе</span><span class="mx__col mx__col--b">ПКБ&nbsp;БЛИК+</span></span>
        </div>
        <ul class="mx__rows">
          <li class="mx__row" style="--i:0"><span class="mx__name"><?php blik_t( 'matrix.span-dc9e' ); ?></span><span class="mx__rail" aria-hidden="true"><i></i><i></i><i></i><b class="mx__light"></b></span><span class="sr-only" data-mx-sr></span></li>
          <li class="mx__row" style="--i:1"><span class="mx__name"><?php blik_t( 'matrix.span-df18' ); ?></span><span class="mx__rail" aria-hidden="true"><i></i><i></i><i></i><b class="mx__light"></b></span><span class="sr-only" data-mx-sr></span></li>
          <li class="mx__row" style="--i:2"><span class="mx__name"><?php blik_t( 'matrix.span-9139' ); ?></span><span class="mx__rail" aria-hidden="true"><i></i><i></i><i></i><b class="mx__light"></b></span><span class="sr-only" data-mx-sr></span></li>
          <li class="mx__row" style="--i:3"><span class="mx__name"><?php blik_t( 'matrix.span-f988' ); ?></span><span class="mx__rail" aria-hidden="true"><i></i><i></i><i></i><b class="mx__light"></b></span><span class="sr-only" data-mx-sr></span></li>
          <li class="mx__row" style="--i:4"><span class="mx__name"><?php blik_t( 'matrix.span-eda6' ); ?></span><span class="mx__rail" aria-hidden="true"><i></i><i></i><i></i><b class="mx__light"></b></span><span class="sr-only" data-mx-sr></span></li>
          <li class="mx__row" style="--i:5"><span class="mx__name"><?php blik_t( 'matrix.span-c53a' ); ?></span><span class="mx__rail" aria-hidden="true"><i></i><i></i><i></i><b class="mx__light"></b></span><span class="sr-only" data-mx-sr></span></li>
          <li class="mx__row" style="--i:6"><span class="mx__name"><?php blik_t( 'matrix.span-f013' ); ?></span><span class="mx__rail" aria-hidden="true"><i></i><i></i><i></i><b class="mx__light"></b></span><span class="sr-only" data-mx-sr></span></li>
        </ul>
        <div class="mx__row mx__row--sum" aria-hidden="true">
          <span>Итого</span>
          <span class="mx__cols"><span class="mx__n"><b data-mx-n>1</b><small>работа</small></span><span class="mx__n"><b data-mx-n>4</b><small>работы</small></span><span class="mx__n"><b data-mx-n>2</b><small>работы</small></span></span>
        </div>
      </div>
    </div>
  </section>

  <!-- Общий интерфейс: «распиновка» договорённостей -->
  <section class="sec wrap" id="interface" aria-labelledby="if-t">
    <div class="ifc">
      <div class="ifc__head">
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'interface.p-77ff' ); ?></p>
        <h2 class="h2" id="if-t" data-split><?php blik_t( 'interface.h2-384f' ); ?></h2>
        <p class="lead" data-in><?php blik_t( 'interface.p-0673' ); ?></p>
      </div>
      <ol class="ifc__pins" data-reveal>
        <li style="--i:0" tabindex="0">
          <span class="plug" aria-hidden="true"><i class="plug__a"></i><i class="plug__b"></i><i class="plug__x"></i><i class="plug__run"></i></span>
          <div><small><?php blik_t( 'interface.small-0966' ); ?></small><h3><?php blik_t( 'interface.h3-c036' ); ?></h3><p><?php blik_t( 'interface.p-0853' ); ?></p></div>
        </li>
        <li style="--i:1" tabindex="0">
          <span class="plug" aria-hidden="true"><i class="plug__a"></i><i class="plug__b"></i><i class="plug__x"></i><i class="plug__run"></i></span>
          <div><small><?php blik_t( 'interface.small-c480' ); ?></small><h3><?php blik_t( 'interface.h3-cc5c' ); ?></h3><p><?php blik_t( 'interface.p-6efe' ); ?></p></div>
        </li>
        <li style="--i:2" tabindex="0">
          <span class="plug" aria-hidden="true"><i class="plug__a"></i><i class="plug__b"></i><i class="plug__x"></i><i class="plug__run"></i></span>
          <div><small><?php blik_t( 'interface.small-363b' ); ?></small><h3><?php blik_t( 'interface.h3-c185' ); ?></h3><p><?php blik_t( 'interface.p-86d7' ); ?></p></div>
        </li>
        <li style="--i:3" tabindex="0">
          <span class="plug" aria-hidden="true"><i class="plug__a"></i><i class="plug__b"></i><i class="plug__x"></i><i class="plug__run"></i></span>
          <div><small><?php blik_t( 'interface.small-87c5' ); ?></small><h3><?php blik_t( 'interface.h3-79c4' ); ?></h3><p><?php blik_t( 'interface.p-5333' ); ?></p></div>
        </li>
      </ol>
    </div>
  </section>

  <!-- Испытательный стенд: схема и протокол -->
  <section class="sec sec--alt wrap" id="stand" aria-labelledby="st-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'stand.p-eda6' ); ?></p>
        <h2 class="h2" id="st-t" data-sweep><?php blik_t( 'stand.h2-dfb3' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'stand.p-357b' ); ?></p>
    </div>

    <div class="bench" data-bench data-in>
      <div class="bench__side bench__side--you">
        <p class="bench__who"><?php blik_t( 'stand.p-1a46' ); ?></p>
        <div class="bench__mod"><span><?php blik_t( 'stand.span-479f' ); ?></span><span class="wire" data-w="a"><i></i></span></div>
        <div class="bench__mod"><span><?php blik_t( 'stand.span-e4f2' ); ?></span><span class="wire" data-w="b"><i></i></span></div>
      </div>
      <div class="bench__core">
        <div class="bench__top">
          <b><?php blik_t( 'stand.b-eda6' ); ?></b>
          <span class="bench__state" data-bench-state aria-live="polite"><?php blik_t( 'stand.span-994f' ); ?></span>
        </div>
        <table class="bench__proto">
          <caption><?php blik_t( 'stand.caption-3e46' ); ?></caption>
          <thead><tr><th scope="col">№</th><th scope="col"><?php blik_t( 'stand.th-f0aa' ); ?></th><th scope="col"><?php blik_t( 'stand.th-1b46' ); ?></th><th scope="col"><?php blik_t( 'stand.th-f7f2' ); ?></th></tr></thead>
          <tbody>
            <tr data-t="0"><td>01</td><td><?php blik_t( 'stand.td-5c73' ); ?></td><td><?php blik_t( 'stand.td-15b9' ); ?></td><td><span class="st"><?php blik_t( 'stand.span-e837' ); ?></span></td></tr>
            <tr data-t="1"><td>02</td><td><?php blik_t( 'stand.td-f9b9' ); ?></td><td><?php blik_t( 'stand.td-32ae' ); ?></td><td><span class="st"><?php blik_t( 'stand.span-e837-2' ); ?></span></td></tr>
            <tr data-t="2"><td>03</td><td><?php blik_t( 'stand.td-4269' ); ?></td><td><?php blik_t( 'stand.td-3209' ); ?></td><td><span class="st"><?php blik_t( 'stand.span-e837-3' ); ?></span></td></tr>
            <tr data-t="3"><td>04</td><td><?php blik_t( 'stand.td-be66' ); ?></td><td><?php blik_t( 'stand.td-ef8f' ); ?></td><td><span class="st"><?php blik_t( 'stand.span-e837-4' ); ?></span></td></tr>
          </tbody>
        </table>
        <button class="btn btn--sm btn--glass bench__run" type="button" data-bench-run><?php blik_t( 'stand.button-6e25' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></button>
      </div>
      <div class="bench__side bench__side--blik">
        <p class="bench__who"><?php blik_t( 'stand.p-e87f' ); ?></p>
        <div class="bench__mod"><span><?php blik_t( 'stand.span-459c' ); ?></span><span class="wire" data-w="c"><i></i></span></div>
        <div class="bench__mod"><span><?php blik_t( 'stand.span-519f' ); ?></span><span class="wire" data-w="d"><i></i></span></div>
      </div>
    </div>
  </section>

  <!-- Шаги партнёрства: крупные номера -->
  <section class="sec wrap" id="steps" aria-labelledby="sp-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'steps.p-b964' ); ?></p>
        <h2 class="h2" id="sp-t" data-split><?php blik_t( 'steps.h2-ad53' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'steps.p-0d18' ); ?></p>
    </div>
    <ol class="big5" data-stagger>
      <li data-in><span class="big5__n">01</span><h3><?php blik_t( 'steps.h3-eff8' ); ?></h3><p><?php blik_t( 'steps.p-a893' ); ?></p></li>
      <li data-in><span class="big5__n">02</span><h3><?php blik_t( 'steps.h3-5a89' ); ?></h3><p><?php blik_t( 'steps.p-45ba' ); ?></p></li>
      <li data-in><span class="big5__n">03</span><h3><?php blik_t( 'steps.h3-e0e9' ); ?></h3><p><?php blik_t( 'steps.p-5c56' ); ?></p></li>
      <li data-in><span class="big5__n">04</span><h3><?php blik_t( 'steps.h3-2705' ); ?></h3><p><?php blik_t( 'steps.p-8bfa' ); ?></p></li>
      <li data-in><span class="big5__n">05</span><h3><?php blik_t( 'steps.h3-a8a9' ); ?></h3><p><?php blik_t( 'steps.p-f920' ); ?></p></li>
    </ol>
  </section>

  <!-- Вопросы -->
  <section class="sec wrap" id="faq" aria-labelledby="fq-t">
    <div class="faq">
      <div class="faq__head">
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'faq.p-beea' ); ?></p>
        <h2 class="h2" id="fq-t" data-split><?php blik_t( 'faq.h2-77ea' ); ?></h2>
        <p class="lead" data-in><?php blik_t( 'faq.p-e890' ); ?></p>
      </div>
      <div class="acc" data-acc="single" data-in>
        <div class="acc__item">
          <button class="acc__q" type="button"><?php blik_t( 'faq.button-78f9' ); ?><span class="x" aria-hidden="true"></span></button>
          <div class="acc__a"><div><p><span class="ph" title="Заглушка: подтвердить порядок подписания NDA"><?php blik_t( 'faq.span-a719' ); ?></span></p></div></div>
        </div>
        <div class="acc__item">
          <button class="acc__q" type="button"><?php blik_t( 'faq.button-5b59' ); ?><span class="x" aria-hidden="true"></span></button>
          <div class="acc__a"><div><p><?php blik_t( 'faq.p-e34e' ); ?></p></div></div>
        </div>
        <div class="acc__item">
          <button class="acc__q" type="button"><?php blik_t( 'faq.button-a9b3' ); ?><span class="x" aria-hidden="true"></span></button>
          <div class="acc__a"><div><p><?php blik_t( 'faq.p-6cee' ); ?></p></div></div>
        </div>
        <div class="acc__item">
          <button class="acc__q" type="button"><?php blik_t( 'faq.button-072d' ); ?><span class="x" aria-hidden="true"></span></button>
          <div class="acc__a"><div><p><?php blik_t( 'faq.p-0e46' ); ?></p></div></div>
        </div>
        <div class="acc__item">
          <button class="acc__q" type="button"><?php blik_t( 'faq.button-f6e9' ); ?><span class="x" aria-hidden="true"></span></button>
          <div class="acc__a"><div><p><?php blik_t( 'faq.p-d877' ); ?></p></div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Своя заявка: тема «партнёрство» -->
  <section class="ask ask--duo" id="ask" aria-labelledby="ask-t">
    <svg class="ask__beams" viewBox="0 0 1440 600" preserveAspectRatio="none" aria-hidden="true">
      <path class="ask__b ask__b--y" d="M-20 330C190 330 200 432 340 432"/>
      <path class="ask__b ask__b--b" d="M1460 540C1250 540 1240 432 1100 432"/>
      <path class="pulse pulse--w" pathLength="100" d="M-20 330C190 330 200 432 340 432"/>
      <path class="pulse" pathLength="100" d="M1460 540C1250 540 1240 432 1100 432"/>
    </svg>
    <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'ask.p-47fa' ); ?></p>
    <h2 id="ask-t" data-sweep><?php blik_t( 'ask.h2-a9fa' ); ?></h2>
    <p><?php blik_t( 'ask.p-303e' ); ?></p>
    <form class="ask__form" data-partner-ask>
      <input aria-label="Опишите, какая часть системы нужна" placeholder="Например: нужна прошивка и стенд для нашего контроллера">
      <button class="btn" type="submit" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'ask.button-824f' ); ?></button>
    </form>
    <div class="ask__contacts"><a href="<?php echo esc_attr( blik_phone_href() ); ?>"><?php echo esc_html( blik_opt( 'phone' ) ); ?></a><a href="mailto:<?php echo esc_attr( blik_opt( 'email' ) ); ?>"><?php echo esc_html( blik_opt( 'email' ) ); ?></a></div>
  </section>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/partnership.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
