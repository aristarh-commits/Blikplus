<?php /* Вид «contacts» — из site/contacts.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/contacts.css' ) ); ?>">
</head>
<body data-page="contacts">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">
  <!-- значки страницы: копирование, часы, сообщение -->
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="ct-i-copy" viewBox="0 0 24 24"><rect x="8.5" y="8.5" width="11" height="11" rx="2.5"/><path d="M15.5 8.5V6.5a2 2 0 0 0-2-2h-7a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2h2"/></symbol>
    <symbol id="ct-i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></symbol>
    <symbol id="ct-i-chat" viewBox="0 0 24 24"><path d="M4.5 17.5V7a2.5 2.5 0 0 1 2.5-2.5h10A2.5 2.5 0 0 1 19.5 7v6a2.5 2.5 0 0 1-2.5 2.5H8.5z"/><path d="M8.5 9.5h7M8.5 12.5h4"/></symbol>
  </svg>

  <!-- Первый экран: пульт связи -->
  <section class="phero ct-hero" aria-labelledby="ct-t">
    <div class="phero__grid">
      <div class="phero__text">
        <nav class="crumbs" aria-label="Хлебные крошки" data-in="fade"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-dba0' ); ?></span></nav>
        <h1 class="h1" id="ct-t" data-split><?php blik_t( 'ct-t.h1-f3a6' ); ?></h1>
        <p class="lead" data-in style="--i:4"><?php blik_t( 'ct-t.p-d524' ); ?></p>
        <div class="btns" data-in style="--i:6">
          <a class="btn" href="#form" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'ct-t.a-64f9' ); ?></a>
          <a class="btn btn--glass" href="#route"><?php blik_t( 'ct-t.a-f821' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>
      </div>
      <div class="phero__art ct-hero__art">
        <div class="ct-waves" aria-hidden="true"><i style="--d:0"></i><i style="--d:1"></i><i style="--d:2"></i></div>
        <div class="ct-console glass" data-spot data-in="right" style="--i:3">
          <div class="ct-console__top">
            <span class="ct-led" aria-hidden="true"></span><span><?php blik_t( 'ct-t.span-d28d' ); ?></span>
            <span class="ct-console__hours"><svg class="ico" aria-hidden="true"><use href="#ct-i-clock"/></svg><span class="ph" title="Заглушка: часы работы"><?php blik_t( 'ct-t.span-249a' ); ?></span></span>
          </div>
          <div class="ct-line">
            <span class="ct-line__k"><svg class="ico" aria-hidden="true"><use href="#i-phone"/></svg><?php blik_t( 'ct-t.span-87ec' ); ?></span>
            <button class="ct-copy" type="button" data-copy="<?php echo esc_attr( blik_opt( 'phone' ) ); ?>" data-copied="Номер скопирован" title="Нажмите, чтобы скопировать" aria-label="Скопировать номер +7 962 760-01-76"><span><?php echo esc_html( blik_opt( 'phone' ) ); ?></span><svg class="ico" aria-hidden="true"><use href="#ct-i-copy"/></svg></button>
            <div class="ct-line__act"><a class="btn btn--sm" href="<?php echo esc_attr( blik_phone_href() ); ?>"><svg class="ico" aria-hidden="true"><use href="#i-phone"/></svg><?php blik_t( 'ct-t.a-24e9' ); ?></a><span class="ct-line__hint"><?php blik_t( 'ct-t.span-14db' ); ?></span></div>
          </div>
          <div class="ct-line">
            <span class="ct-line__k"><svg class="ico" aria-hidden="true"><use href="#i-mail"/></svg><?php blik_t( 'ct-t.span-d6e2' ); ?></span>
            <button class="ct-copy" type="button" data-copy="<?php echo esc_attr( blik_opt( 'email' ) ); ?>" data-copied="Адрес почты скопирован" title="Нажмите, чтобы скопировать" aria-label="Скопировать адрес <?php echo esc_attr( blik_opt( 'email' ) ); ?>"><span><?php echo esc_html( blik_opt( 'email' ) ); ?></span><svg class="ico" aria-hidden="true"><use href="#ct-i-copy"/></svg></button>
            <div class="ct-line__act"><a class="btn btn--sm btn--glass" href="mailto:<?php echo esc_attr( blik_opt( 'email' ) ); ?>"><svg class="ico" aria-hidden="true"><use href="#i-mail"/></svg><?php blik_t( 'ct-t.a-63cb' ); ?></a></div>
          </div>
          <div class="ct-console__foot">
            <span class="ct-line__k"><?php blik_t( 'ct-t.span-3dc6' ); ?></span>
            <p><?php blik_t( 'ct-t.p-20ec' ); ?></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Фирменная сцена: сигнал до нас -->
  <section class="sec wrap ct-route-sec" id="route" aria-labelledby="route-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'route.p-56af' ); ?></p>
        <h2 class="h2" id="route-t" data-split><?php blik_t( 'route.h2-9c6e' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'route.p-0283' ); ?></p>
    </div>
    <div class="route" data-route data-in="fade">
      <svg class="route__svg" aria-hidden="true">
        <g class="route__base"></g>
        <g class="route__fan"></g>
        <path class="route__beam" pathLength="1" d="M0 0"/>
        <path class="route__run pulse" pathLength="100" d="M0 0"/>
        <path class="route__run pulse pulse--w" pathLength="100" d="M0 0"/>
      </svg>
      <div class="route__topics" role="radiogroup" aria-label="Тема обращения">
        <p class="route__cap" aria-hidden="true"><b>01</b>Вы · тема</p>
        <button class="rt" type="button" role="radio" aria-checked="true" data-topic="task" data-to="eng"><i class="port" aria-hidden="true"></i><span class="rt__t"><?php blik_t( 'route.span-e198' ); ?></span><span class="rt__d"><?php blik_t( 'route.span-fdfb' ); ?></span></button>
        <button class="rt" type="button" role="radio" aria-checked="false" data-topic="complex" data-to="pm"><i class="port" aria-hidden="true"></i><span class="rt__t"><?php blik_t( 'route.span-6144' ); ?></span><span class="rt__d"><?php blik_t( 'route.span-644c' ); ?></span></button>
        <button class="rt" type="button" role="radio" aria-checked="false" data-topic="partner" data-to="head"><i class="port" aria-hidden="true"></i><span class="rt__t"><?php blik_t( 'route.span-1516' ); ?></span><span class="rt__d"><?php blik_t( 'route.span-e511' ); ?></span></button>
        <button class="rt" type="button" role="radio" aria-checked="false" data-topic="other" data-to="all"><i class="port" aria-hidden="true"></i><span class="rt__t"><?php blik_t( 'route.span-8f96' ); ?></span><span class="rt__d"><?php blik_t( 'route.span-7b68' ); ?></span></button>
      </div>
      <div class="route__hub">
        <p class="route__cap" aria-hidden="true"><b>02</b>Приём</p>
        <div class="hub" aria-hidden="true">
          <i class="port port--in"></i><i class="port port--out"></i><span class="hub__ring"></span>
          <img src="<?php echo esc_url( blik_asset( 'img/logo-mark-ondark.svg' ) ); ?>" alt="" width="36" height="38">
        </div>
        <p class="hub__t"><?php blik_t( 'route.p-44c0' ); ?></p>
      </div>
      <div class="route__st">
        <p class="route__cap" aria-hidden="true"><b>03</b>Кто ответит</p>
        <div class="st" data-st="eng"><i class="port" aria-hidden="true"></i><span class="st__t"><?php blik_t( 'route.span-fc4b' ); ?></span><span class="st__d"><?php blik_t( 'route.span-a022' ); ?></span><span class="st__tag"><?php blik_t( 'route.span-8476' ); ?></span></div>
        <div class="st" data-st="pm"><i class="port" aria-hidden="true"></i><span class="st__t"><?php blik_t( 'route.span-12aa' ); ?></span><span class="st__d"><?php blik_t( 'route.span-fa23' ); ?></span><span class="st__tag"><?php blik_t( 'route.span-8476-2' ); ?></span></div>
        <div class="st" data-st="head"><i class="port" aria-hidden="true"></i><span class="st__t"><?php blik_t( 'route.span-3e25' ); ?></span><span class="st__d"><?php blik_t( 'route.span-b33c' ); ?></span><span class="st__tag"><?php blik_t( 'route.span-8476-3' ); ?></span></div>
      </div>
    </div>
    <div class="route__foot">
      <p class="route__out" aria-live="polite" data-route-out><?php blik_t( 'route.p-5779' ); ?></p>
      <div class="route__legend" aria-hidden="true"><span>Ваше обращение</span><span>Наш ответ</span></div>
      <a class="more" href="#form" data-to-form><span><?php blik_t( 'route.span-e50a' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
    </div>
  </section>

  <!-- Заявка на странице -->
  <section class="sec sec--alt wrap ct-form-sec" id="form" aria-labelledby="form-t">
    <div class="ct-grid">
      <div class="ct-intro">
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'form.p-ca87' ); ?></p>
        <h2 class="h2" id="form-t" data-split><?php blik_t( 'form.h2-1898' ); ?></h2>
        <p class="lead" data-in><?php blik_t( 'form.p-7776' ); ?></p>
        <ol class="ct-next" data-stagger>
          <li data-in><b>01</b><div><h3><?php blik_t( 'form.h3-70fa' ); ?></h3><p><?php blik_t( 'form.p-57c1' ); ?> <span data-route-name><?php blik_t( 'form.span-ab99' ); ?></span>.</p></div></li>
          <li data-in><b>02</b><div><h3><?php blik_t( 'form.h3-2d45' ); ?></h3><p><?php blik_t( 'form.p-0ebf' ); ?></p></div></li>
          <li data-in><b>03</b><div><h3><?php blik_t( 'form.h3-78e8' ); ?></h3><p><?php blik_t( 'form.p-0d34' ); ?></p></div></li>
        </ol>
      </div>
      <div class="ct-form glass" data-spot data-in>
        <p class="ct-form__to"><span class="ct-led" aria-hidden="true"></span><?php blik_t( 'form.p-586a' ); ?> <b data-route-name><?php blik_t( 'form.b-ab99' ); ?></b></p>
        <div class="ct-form__body">
          <form class="form" data-form novalidate aria-labelledby="form-t">
            <input type="hidden" name="topic" value="task">
            <div class="chips" role="group" aria-label="Тема обращения">
              <button class="chip" type="button" data-topic="task" aria-pressed="true"><?php blik_t( 'form.button-e198' ); ?></button>
              <button class="chip" type="button" data-topic="complex" aria-pressed="false"><?php blik_t( 'form.button-6144' ); ?></button>
              <button class="chip" type="button" data-topic="partner" aria-pressed="false"><?php blik_t( 'form.button-1516' ); ?></button>
              <button class="chip" type="button" data-topic="other" aria-pressed="false"><?php blik_t( 'form.button-8f96' ); ?></button>
            </div>
            <label class="field" data-error="Как к вам обращаться?"><input name="name" placeholder=" " required autocomplete="name"><span><?php blik_t( 'form.span-72d8' ); ?></span></label>
            <label class="field"><input name="company" placeholder=" " autocomplete="organization"><span><?php blik_t( 'form.span-d8f9' ); ?></span></label>
            <label class="field" data-error="Нужен номер, чтобы перезвонить"><input name="phone" type="tel" placeholder=" " required autocomplete="tel" inputmode="tel"><span><?php blik_t( 'form.span-03c0' ); ?></span></label>
            <label class="field" data-error="Проверьте адрес почты"><input name="email" type="email" placeholder=" " autocomplete="email"><span><?php blik_t( 'form.span-d6e2' ); ?></span></label>
            <label class="field full"><textarea name="message" placeholder=" " maxlength="1000"></textarea><span><?php blik_t( 'form.span-79bf' ); ?></span><em></em></label>
            <label class="check" data-error="Нужно согласие, чтобы мы могли ответить"><input type="checkbox" name="consent" required> <span><?php blik_t( 'form.span-4b00' ); ?><a href="<?php echo esc_url( blik_url( 'privacy' ) ); ?>"><?php blik_t( 'form.a-887c' ); ?></a></span></label>
            <div class="form__foot"><span class="form__note"><?php blik_t( 'form.span-2b98' ); ?></span><button class="btn" type="submit" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'form.button-7d2e' ); ?></button></div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Офис: световая карта-заглушка -->
  <section class="sec wrap ct-office-sec" aria-labelledby="office-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'office-t.p-5f82' ); ?></p>
        <h2 class="h2" id="office-t" data-sweep><?php blik_t( 'office-t.h2-46a3' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'office-t.p-3d98' ); ?></p>
    </div>
    <div class="ct-office">
      <div class="ct-map" data-map data-in="scale">
        <svg class="ct-map__svg" viewBox="0 0 800 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
          <g transform="rotate(-9 400 250)">
            <g class="m-blocks">
              <rect x="120" y="105" width="130" height="45" rx="4"/><rect x="350" y="105" width="60" height="45" rx="4"/><rect x="600" y="105" width="50" height="45" rx="4"/>
              <rect x="40" y="170" width="60" height="30" rx="4"/><rect x="270" y="170" width="60" height="30" rx="4"/><rect x="515" y="170" width="65" height="30" rx="4"/>
              <rect x="185" y="220" width="65" height="50" rx="4"/><rect x="430" y="220" width="65" height="50" rx="4"/><rect x="670" y="220" width="65" height="50" rx="4"/>
              <rect x="120" y="340" width="130" height="50" rx="4"/><rect x="350" y="340" width="145" height="50" rx="4"/><rect x="600" y="290" width="50" height="30" rx="4"/>
              <rect x="40" y="410" width="60" height="35" rx="4"/><rect x="515" y="410" width="135" height="35" rx="4"/>
            </g>
            <g class="m-st">
              <path d="M-120 40H920M-120 95H920M-120 160H920M-120 280H920M-120 330H920M-120 400H920M-120 455H920M-120 520H920"/>
              <path d="M30-140V640M110-140V640M175-140V640M340-140V640M420-140V640M590-140V640M660-140V640M745-140V640M820-140V640"/>
            </g>
            <g class="m-av">
              <path d="M-120 210H920"/><path d="M260-140V640"/><path d="M505-140V640"/>
            </g>
          </g>
          <path class="m-ring" d="M-40 470C120 420 180 300 300 250S560 120 860 60"/>
          <path class="m-route draw" pathLength="1" d="M-20 461L111 440L83 263L497 197"/>
          <path class="pulse" pathLength="100" d="M-20 461L111 440L83 263L497 197"/>
          <g class="m-pin">
            <circle class="m-pin__ring" cx="497" cy="197" r="16"/>
            <circle class="m-pin__ring m-pin__ring--2" cx="497" cy="197" r="16"/>
            <circle class="m-pin__dot" cx="497" cy="197" r="26"/>
            <path class="m-pin__spark" d="M497 179C497.9 189.6 503.4 195.1 515 197 503.4 198.9 497.9 204.4 497 215 496.1 204.4 490.6 198.9 479 197 490.6 195.1 496.1 189.6 497 179Z"/>
          </g>
        </svg>
        <div class="ct-map__tag"><svg class="ico" aria-hidden="true"><use href="#i-pin"/></svg><span><b><?php blik_t( 'office-t.b-759a' ); ?></b><span class="ph" title="Заглушка: адрес офиса, нужна точка на карте"><?php blik_t( 'office-t.span-5b0b' ); ?></span></span></div>
        <p class="ct-map__note" aria-hidden="true">Схема условная</p>
      </div>
      <dl class="ct-info" data-stagger>
        <div class="ct-info__row" data-in><dt><svg class="ico" aria-hidden="true"><use href="#i-pin"/></svg><?php blik_t( 'office-t.dt-e7bb' ); ?></dt><dd><span class="ph" title="Заглушка: адрес офиса"><?php blik_t( 'office-t.span-0669' ); ?></span></dd></div>
        <div class="ct-info__row" data-in><dt><svg class="ico" aria-hidden="true"><use href="#ct-i-clock"/></svg><?php blik_t( 'office-t.dt-9695' ); ?></dt><dd><span class="ph" title="Заглушка: часы работы и выходные"><?php blik_t( 'office-t.span-111f' ); ?></span></dd></div>
        <div class="ct-info__row" data-in><dt><svg class="ico" aria-hidden="true"><use href="#ct-i-chat"/></svg><?php blik_t( 'office-t.dt-e5de' ); ?></dt><dd><span class="ph" title="Заглушка: ссылки на мессенджеры, если они есть"><?php blik_t( 'office-t.span-e671' ); ?></span></dd></div>
        <div class="ct-info__row" data-in><dt><svg class="ico" aria-hidden="true"><use href="#i-mail"/></svg><?php blik_t( 'office-t.dt-73c0' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( blik_opt( 'email' ) ); ?>"><?php echo esc_html( blik_opt( 'email' ) ); ?></a></dd></div>
      </dl>
    </div>
  </section>

  <!-- Реквизиты -->
  <section class="sec sec--tight wrap ct-req-sec" aria-label="Реквизиты компании">
    <div class="acc ct-req" data-acc>
      <div class="acc__item">
        <h2 class="ct-req__h"><button class="acc__q" type="button" aria-controls="req-body"><span class="ct-req__q"><?php blik_t( 's2.span-42e6' ); ?></span><span class="x" aria-hidden="true"></span></button></h2>
        <div class="acc__a" id="req-body"><div>
          <div class="ct-req__body">
            <dl class="ct-req__list" data-req>
              <div><dt><?php blik_t( 's2.dt-643f' ); ?></dt><dd><span class="ph" title="Заглушка: полное наименование юрлица"><?php blik_t( 's2.span-23f9' ); ?></span></dd></div>
              <div><dt><?php blik_t( 's2.dt-a86e' ); ?></dt><dd><span class="ph" title="Заглушка: ИНН и КПП"><?php blik_t( 's2.span-fc74' ); ?></span></dd></div>
              <div><dt><?php blik_t( 's2.dt-dffe' ); ?></dt><dd><span class="ph" title="Заглушка: ОГРН"><?php blik_t( 's2.span-1734' ); ?></span></dd></div>
              <div><dt><?php blik_t( 's2.dt-9524' ); ?></dt><dd><span class="ph" title="Заглушка: юридический адрес"><?php blik_t( 's2.span-63e2' ); ?></span></dd></div>
              <div><dt><?php blik_t( 's2.dt-ac61' ); ?></dt><dd><span class="ph" title="Заглушка: банк, БИК, расчётный и корреспондентский счета"><?php blik_t( 's2.span-22f7' ); ?></span></dd></div>
            </dl>
            <div class="ct-req__foot">
              <button class="btn btn--sm btn--glass" type="button" data-copy-req><svg class="ico" aria-hidden="true"><use href="#ct-i-copy"/></svg><?php blik_t( 's2.button-b1ae' ); ?></button>
              <p class="small dim"><?php blik_t( 's2.p-a304' ); ?></p>
            </div>
          </div>
        </div></div>
      </div>
    </div>
  </section>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/contacts.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
