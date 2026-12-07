<?php /* Вид «about» — из site/about.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/about.css' ) ); ?>">
</head>
<body data-page="about">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>

<main id="main">
  <!-- Первый экран: паспорт подразделения -->
  <section class="phero ab-hero" aria-labelledby="ab-t">
    <div class="phero__grid">
      <div class="phero__text">
        <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-e764' ); ?></span></nav>
        <h1 class="h1" id="ab-t" data-split><?php blik_t( 'ab-t.h1-e14c' ); ?></h1>
        <p class="lead" data-in style="--i:4"><?php blik_t( 'ab-t.p-4637' ); ?></p>
        <div class="btns" data-in style="--i:6">
          <button class="btn" type="button" data-modal-open="contact" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'ab-t.button-7e37' ); ?></button>
          <a class="btn btn--glass" href="#sign"><?php blik_t( 'ab-t.a-90c0' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>
      </div>

      <div class="phero__art">
        <div class="stamp" data-reveal data-tilt="4">
          <span class="stamp__corner" aria-hidden="true"></span><span class="stamp__corner" aria-hidden="true"></span><span class="stamp__corner" aria-hidden="true"></span><span class="stamp__corner" aria-hidden="true"></span>
          <div class="stamp__in">
            <div class="stamp__head"><span><?php blik_t( 'ab-t.span-83c4' ); ?></span><span><?php blik_t( 'ab-t.span-0ac4' ); ?></span></div>
            <p class="stamp__name"><?php blik_t( 'ab-t.p-e87f' ); ?></p>
            <figure class="stamp__wave" aria-hidden="true">
              <svg viewBox="0 0 480 84">
                <defs><linearGradient id="ab-wave" x1="0" x2="1"><stop offset="0" stop-color="#b4f06a"/><stop offset=".55" stop-color="#61b239"/><stop offset="1" stop-color="#78e6c8"/></linearGradient></defs>
                <path class="stamp__axis" d="M0 70H480"/>
                <path class="draw stamp__sig" pathLength="1" d="M2 62H22V22H46V62H70V22H94V62H118V22H142V62H160C176 62 178 22 196 22S216 62 232 62S256 26 272 26S300 58 318 56S352 30 372 32S420 48 440 44S468 38 478 38"/>
                <path class="pulse" pathLength="100" d="M2 62H22V22H46V62H70V22H94V62H118V22H142V62H160C176 62 178 22 196 22S216 62 232 62S256 26 272 26S300 58 318 56S352 30 372 32S420 48 440 44S468 38 478 38"/>
              </svg>
              <figcaption><span>микросхема</span><span>ИИ‑система</span></figcaption>
            </figure>
            <dl class="stamp__grid">
              <div class="cell cell--w" style="--i:0"><dt><?php blik_t( 'ab-t.dt-d256' ); ?></dt><dd><?php blik_t( 'ab-t.dd-cb6b' ); ?></dd></div>
              <div class="cell" style="--i:1"><dt><?php blik_t( 'ab-t.dt-4817' ); ?></dt><dd><?php blik_t( 'ab-t.dd-55b9' ); ?></dd></div>
              <div class="cell" style="--i:2"><dt><?php blik_t( 'ab-t.dt-2b10' ); ?></dt><dd>4</dd></div>
              <div class="cell" style="--i:3"><dt><?php blik_t( 'ab-t.dt-3dc6' ); ?></dt><dd><?php blik_t( 'ab-t.dd-bcba' ); ?></dd></div>
              <div class="cell" style="--i:4"><dt><?php blik_t( 'ab-t.dt-cee8' ); ?></dt><dd><span class="ph" title="Заглушка: год основания подразделения"><?php blik_t( 'ab-t.span-e3a8' ); ?></span></dd></div>
            </dl>
            <i class="stamp__scan" aria-hidden="true"></i>
          </div>
        </div>
      </div>
    </div>
    <nav class="phero__foot ab-anchors" aria-label="Разделы страницы" data-in="fade" style="--i:8">
      <a href="#sign"><?php blik_t( 's2.a-a113' ); ?></a>
      <a href="#principles"><?php blik_t( 's2.a-ff2b' ); ?></a>
      <a href="#numbers"><?php blik_t( 's2.a-8072' ); ?></a>
      <a href="#lead"><?php blik_t( 's2.a-a794' ); ?></a>
      <a href="#requisites"><?php blik_t( 's2.a-eb67' ); ?></a>
    </nav>
  </section>

  <!-- Фирменная сцена: знак как плата — две пары дорожек навстречу и плюс -->
  <section class="sg" id="sign" aria-labelledby="sg-t" data-sign>
    <div class="sg__stage" data-phase="0" data-reveal>
      <div class="sg__top">
        <div>
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'sign.p-cc9c' ); ?></p>
          <h2 class="h2 sg__title" id="sg-t"><?php blik_t( 'sign.h2-659f' ); ?></h2>
        </div>
        <ol class="sg__steps" aria-hidden="true">
          <li style="--a:.1; --b:.4"><i></i>Данные</li>
          <li style="--a:.4; --b:.7"><i></i>Управление</li>
          <li style="--a:.7; --b:.86"><i></i>Одна система</li>
        </ol>
      </div>

      <div class="sg__mid">
        <ul class="sg__list sg__list--g" aria-label="Зелёные дорожки: данные">
          <li class="sg__lh"><?php blik_t( 'sign.li-3774' ); ?></li>
          <li class="co" data-at=".14"><b><?php blik_t( 'sign.b-b773' ); ?></b><small><?php blik_t( 'sign.small-8cf8' ); ?></small></li>
          <li class="co" data-at=".2"><b><?php blik_t( 'sign.b-a234' ); ?></b><small><?php blik_t( 'sign.small-4e2e' ); ?></small></li>
          <li class="co" data-at=".26"><b><?php blik_t( 'sign.b-03bc' ); ?></b><small><?php blik_t( 'sign.small-af51' ); ?></small></li>
          <li class="co" data-at=".32"><b><?php blik_t( 'sign.b-5a27' ); ?></b><small><?php blik_t( 'sign.small-1c85' ); ?></small></li>
        </ul>

        <div class="sg__logo">
          <!-- Знак в координатах исходника (0…100, центр 50,50). Белые дорожки — те же зелёные, повёрнутые на 180°.
               Слои дорожки: свечение и тело (.tr__fill), светящиеся площадки, контур (рисуется светом), импульсы по осевым линиям. -->
          <svg class="sg__svg" viewBox="9 7 82 86" role="img" aria-label="Знак ПКБ&nbsp;БЛИК+ нарисован как дорожки печатной платы: зелёные дорожки несут данные из&nbsp;цеха в&nbsp;офис, белые&nbsp;— управление обратно на&nbsp;линию, круглые площадки&nbsp;— точки подключения, плюс в&nbsp;центре&nbsp;— одна система">
            <defs>
              <!-- дорожки с площадками (заливка, evenodd: отверстие площадки прозрачное) -->
              <path id="ab-fo" d="M15.9 46.357V35.516L35.516 15.9H63.7V10.8L79.8 19 63.7 27.2V22.1H38.084L22.1 38.084V46.357A5.75 5.75 0 1 1 15.9 46.357ZM16.35 51.2a2.65 2.65 0 1 0 5.3 0a2.65 2.65 0 1 0-5.3 0Z"/>
              <path id="ab-fi" d="M27.6 58.414V40.362L40.362 27.6H55.5L51.1 32H42.185L32 42.185V58.414A5.45 5.45 0 1 1 27.6 58.414ZM27.15 63.4a2.65 2.65 0 1 0 5.3 0a2.65 2.65 0 1 0-5.3 0Z"/>
              <!-- те же дорожки без отверстий: контур, который рисуется светом -->
              <path id="ab-eo" pathLength="1" d="M15.9 46.357V35.516L35.516 15.9H63.7V10.8L79.8 19 63.7 27.2V22.1H38.084L22.1 38.084V46.357A5.75 5.75 0 1 1 15.9 46.357Z"/>
              <path id="ab-ei" pathLength="1" d="M27.6 58.414V40.362L40.362 27.6H55.5L51.1 32H42.185L32 42.185V58.414A5.45 5.45 0 1 1 27.6 58.414Z"/>
              <clipPath id="ab-clip"><use href="#ab-fo" clip-rule="evenodd"/><use href="#ab-fi" clip-rule="evenodd"/></clipPath>
              <pattern id="ab-dots" width="2.5" height="2.5" patternUnits="userSpaceOnUse"><circle cx="1.25" cy="1.25" r=".14" fill="#fff" fill-opacity=".3"/></pattern>
              <radialGradient id="ab-fadeG" cx="50" cy="50" r="60" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#fff"/><stop offset=".5" stop-color="#fff" stop-opacity=".55"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
              <mask id="ab-fade" maskUnits="userSpaceOnUse" x="-15" y="-15" width="130" height="130"><rect x="-15" y="-15" width="130" height="130" fill="url(#ab-fadeG)"/></mask>
              <!-- свет площадки: кольцо по краю отверстия и ореол снаружи (середину закрывает сама площадка) -->
              <radialGradient id="ab-padG"><stop offset="0" stop-color="#b4f06a" stop-opacity=".2"/><stop offset=".29" stop-color="#e9ffd2" stop-opacity=".9"/><stop offset=".64" stop-color="#b4f06a" stop-opacity=".7"/><stop offset="1" stop-color="#61b239" stop-opacity="0"/></radialGradient>
              <radialGradient id="ab-padW"><stop offset="0" stop-color="#fff" stop-opacity=".12"/><stop offset=".29" stop-color="#fff" stop-opacity=".8"/><stop offset=".64" stop-color="#fff" stop-opacity=".5"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
              <radialGradient id="ab-tipW"><stop offset="0" stop-color="#fff" stop-opacity=".9"/><stop offset=".3" stop-color="#fff" stop-opacity=".4"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
              <radialGradient id="ab-flash"><stop offset="0" stop-color="#fff" stop-opacity=".9"/><stop offset=".25" stop-color="#d8ffb0" stop-opacity=".45"/><stop offset="1" stop-color="#b4f06a" stop-opacity="0"/></radialGradient>
            </defs>

            <g class="sg-board" aria-hidden="true">
              <rect x="-15" y="-15" width="130" height="130" fill="url(#ab-dots)" mask="url(#ab-fade)"/>
              <g class="sg-rings"><circle cx="50" cy="50" r="38"/><circle cx="50" cy="50" r="47"/></g>
            </g>

            <!-- зелёные дорожки: данные из цеха в офис, стрелка вправо -->
            <g class="tr tr--g">
              <g class="tr__fill">
                <g class="tr__halo"><use href="#ab-fo"/><use href="#ab-fi"/></g>
                <g class="tr__pads"><circle cx="19" cy="51.2" r="9"/><circle cx="29.8" cy="63.4" r="8.6"/></g>
                <g class="tr__body"><use href="#ab-fo"/><use href="#ab-fi"/></g>
              </g>
              <g class="tr__edge"><use href="#ab-eo"/><use href="#ab-ei"/><circle cx="19" cy="51.2" r="2.65" pathLength="1"/><circle cx="29.8" cy="63.4" r="2.65" pathLength="1"/></g>
              <g class="tr__ping"><circle cx="19" cy="51.2" r="5.75"/><circle cx="29.8" cy="63.4" r="5.45"/></g>
              <g class="tr__flow">
                <g class="tr__lane"><g clip-path="url(#ab-clip)">
                  <path class="tr__trail tr__trail--o" pathLength="100" d="M19 51.2V36.8L36.8 19H79.8"/>
                  <path class="tr__trail tr__trail--i" pathLength="100" d="M29.8 63.4V41.3L41.3 29.8H53.3"/>
                  <path class="tr__head tr__head--o" pathLength="100" d="M19 51.2V36.8L36.8 19H79.8"/>
                  <path class="tr__head tr__head--i" pathLength="100" d="M29.8 63.4V41.3L41.3 29.8H53.3"/>
                </g></g>
                <circle class="tr__tip" cx="75" cy="19" r="9"/>
              </g>
            </g>

            <!-- белые дорожки: управление из офиса обратно на линию, стрелка влево -->
            <g class="tr tr--w">
              <g transform="rotate(180 50 50)">
                <g class="tr__fill">
                  <g class="tr__halo"><use href="#ab-fo"/><use href="#ab-fi"/></g>
                  <g class="tr__pads"><circle cx="19" cy="51.2" r="9"/><circle cx="29.8" cy="63.4" r="8.6"/></g>
                  <g class="tr__body"><use href="#ab-fo"/><use href="#ab-fi"/></g>
                </g>
                <g class="tr__edge"><use href="#ab-eo"/><use href="#ab-ei"/><circle cx="19" cy="51.2" r="2.65" pathLength="1"/><circle cx="29.8" cy="63.4" r="2.65" pathLength="1"/></g>
                <g class="tr__ping"><circle cx="19" cy="51.2" r="5.75"/><circle cx="29.8" cy="63.4" r="5.45"/></g>
                <g class="tr__flow">
                  <g class="tr__lane"><g clip-path="url(#ab-clip)">
                    <path class="tr__trail tr__trail--o" pathLength="100" d="M19 51.2V36.8L36.8 19H79.8"/>
                    <path class="tr__trail tr__trail--i" pathLength="100" d="M29.8 63.4V41.3L41.3 29.8H53.3"/>
                    <path class="tr__head tr__head--o" pathLength="100" d="M19 51.2V36.8L36.8 19H79.8"/>
                    <path class="tr__head tr__head--i" pathLength="100" d="M29.8 63.4V41.3L41.3 29.8H53.3"/>
                  </g></g>
                  <circle class="tr__tip" cx="75" cy="19" r="9"/>
                </g>
              </g>
            </g>

            <!-- плюс в центре: одна система; при появлении загорается последним, в фазе 3 — вспышка и искра, которая сжимается в плюс -->
            <g class="pl"><g class="pl__in">
              <circle class="pl__flash" cx="50" cy="50" r="22" fill="url(#ab-flash)"/>
              <circle class="pl__ring" cx="50" cy="50" r="9"/>
              <path class="pl__halo" d="M47.05 38.7H52.95V47.05H61.3V52.95H52.95V61.3H47.05V52.95H38.7V47.05H47.05Z"/>
              <path class="pl__body" d="M47.05 38.7H52.95V47.05H61.3V52.95H52.95V61.3H47.05V52.95H38.7V47.05H47.05Z"/>
              <g class="pl__spark"><path d="M50 33C50.7 41.6 58.4 49.3 67 50 58.4 50.7 50.7 58.4 50 67 49.3 58.4 41.6 50.7 33 50 41.6 49.3 49.3 41.6 50 33Z"/></g>
            </g></g>
          </svg>
        </div>

        <ul class="sg__list sg__list--w" aria-label="Белые дорожки: управление">
          <li class="sg__lh"><?php blik_t( 'sign.li-31c7' ); ?></li>
          <li class="co" data-at=".44"><b><?php blik_t( 'sign.b-4262' ); ?></b><small><?php blik_t( 'sign.small-5cb6' ); ?></small></li>
          <li class="co" data-at=".5"><b><?php blik_t( 'sign.b-1005' ); ?></b><small><?php blik_t( 'sign.small-e76a' ); ?></small></li>
          <li class="co" data-at=".56"><b><?php blik_t( 'sign.b-de03' ); ?></b><small><?php blik_t( 'sign.small-dd83' ); ?></small></li>
          <li class="co" data-at=".62"><b><?php blik_t( 'sign.b-add9' ); ?></b><small><?php blik_t( 'sign.small-b29e' ); ?></small></li>
        </ul>
      </div>

      <div class="sg__cap" aria-live="off">
        <p data-ph="0"><b><?php blik_t( 'sign.b-e9be' ); ?></b><span><?php blik_t( 'sign.span-1fc0' ); ?></span></p>
        <p data-ph="1"><b><?php blik_t( 'sign.b-c3ae' ); ?></b><span><?php blik_t( 'sign.span-3b00' ); ?></span></p>
        <p data-ph="2"><b><?php blik_t( 'sign.b-abab' ); ?></b><span><?php blik_t( 'sign.span-87de' ); ?></span></p>
        <p data-ph="3"><b><?php blik_t( 'sign.b-902c' ); ?></b><span><?php blik_t( 'sign.span-8635' ); ?></span></p>
      </div>
    </div>
  </section>

  <!-- Принципы: строки загораются по мере чтения -->
  <section class="sec wrap" id="principles" aria-labelledby="pr-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'principles.p-bcbe' ); ?></p>
        <h2 class="h2" id="pr-t" data-split><?php blik_t( 'principles.h2-8399' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'principles.p-28f9' ); ?></p>
    </div>
    <ol class="vows" data-vows>
      <li class="vow"><span class="vow__n">01</span><h3 class="vow__t"><?php blik_t( 'principles.h3-7d5b' ); ?></h3><p class="vow__p"><?php blik_t( 'principles.p-4bb1' ); ?></p></li>
      <li class="vow"><span class="vow__n">02</span><h3 class="vow__t"><?php blik_t( 'principles.h3-1717' ); ?></h3><p class="vow__p"><?php blik_t( 'principles.p-44f7' ); ?></p></li>
      <li class="vow"><span class="vow__n">03</span><h3 class="vow__t"><?php blik_t( 'principles.h3-6583' ); ?></h3><p class="vow__p"><?php blik_t( 'principles.p-efe9' ); ?></p></li>
      <li class="vow"><span class="vow__n">04</span><h3 class="vow__t"><?php blik_t( 'principles.h3-8b10' ); ?></h3><p class="vow__p"><?php blik_t( 'principles.p-fae6' ); ?></p></li>
      <li class="vow"><span class="vow__n">05</span><h3 class="vow__t"><?php blik_t( 'principles.h3-00b0' ); ?></h3><p class="vow__p"><?php blik_t( 'principles.p-5d47' ); ?></p></li>
    </ol>
  </section>

  <!-- Цифры -->
  <section class="sec sec--alt wrap" id="numbers" aria-labelledby="nm-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'numbers.p-a532' ); ?></p>
        <h2 class="h2" id="nm-t" data-sweep><?php blik_t( 'numbers.h2-ae25' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'numbers.p-e859' ); ?></p>
    </div>
    <div class="nums ab-nums" data-stagger>
      <div class="num num--real" data-in><b data-count><?php blik_t( 'numbers.b-0ade' ); ?></b><p><?php blik_t( 'numbers.p-fff7' ); ?></p></div>
      <div class="num num--real" data-in><b data-count><?php blik_t( 'numbers.b-1b64' ); ?></b><p><?php blik_t( 'numbers.p-5666' ); ?></p></div>
      <div class="num" data-in><b><span class="ph" title="Заглушка: год основания подразделения"><?php blik_t( 'numbers.span-e3a8' ); ?></span></b><p><?php blik_t( 'numbers.p-62b7' ); ?></p></div>
      <div class="num" data-in><b><span class="ph" title="Заглушка: численность сотрудников"><?php blik_t( 'numbers.span-2002' ); ?></span></b><p><?php blik_t( 'numbers.p-3b12' ); ?></p></div>
      <div class="num" data-in><b><span class="ph" title="Заглушка: сколько в команде инженеров и разработчиков"><?php blik_t( 'numbers.span-2002-2' ); ?></span></b><p><?php blik_t( 'numbers.p-2284' ); ?></p></div>
      <div class="num" data-in><b><span class="ph" title="Заглушка: число проектов, запущенных инженерами команды"><?php blik_t( 'numbers.span-2002-3' ); ?></span></b><p><?php blik_t( 'numbers.p-4845' ); ?></p></div>
    </div>
  </section>

  <!-- Руководство -->
  <section class="sec wrap" id="lead" aria-labelledby="ld-t">
    <div class="chief" data-reveal>
      <div class="chief__art">
        <svg class="mono" viewBox="0 0 400 400" aria-hidden="true">
          <defs>
            <radialGradient id="ab-mono-bg"><stop offset="0" stop-color="#61b239" stop-opacity=".28"/><stop offset=".6" stop-color="#61b239" stop-opacity=".06"/><stop offset="1" stop-color="#61b239" stop-opacity="0"/></radialGradient>
            <linearGradient id="ab-mono-t" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff"/><stop offset=".5" stop-color="#b4f06a"/><stop offset="1" stop-color="#61b239"/></linearGradient>
          </defs>
          <circle cx="200" cy="200" r="190" fill="url(#ab-mono-bg)"/>
          <circle class="mono__ticks" cx="200" cy="200" r="176"/>
          <circle class="mono__ring" cx="200" cy="200" r="160" pathLength="1"/>
          <text class="mono__fill" x="200" y="204" text-anchor="middle" dominant-baseline="middle">ОИ</text>
          <text class="mono__t" x="200" y="204" text-anchor="middle" dominant-baseline="middle">ОИ</text>
          <g class="mono__orbit"><path d="M200 26C200.9 35.1 206.9 39.1 216 40 206.9 40.9 200.9 46.9 200 56 199.1 46.9 193.1 40.9 184 40 193.1 39.1 199.1 33.1 200 26Z"/></g>
        </svg>
      </div>
      <div class="chief__text">
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'lead.p-88d6' ); ?></p>
        <h2 class="h2" id="ld-t" data-split><?php blik_t( 'lead.h2-b4f0' ); ?></h2>
        <p class="chief__role"><?php blik_t( 'lead.p-744b' ); ?></p>
        <p class="chief__bio" data-in><span class="ph" title="Заглушка: короткая биография руководителя — опыт, чем занимался до ПКБ&nbsp;БЛИК+"><?php blik_t( 'lead.span-7a49' ); ?></span></p>
        <div class="btns" data-in>
          <button class="btn" type="button" data-modal-open="contact"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'lead.button-7e37' ); ?></button>
        </div>
        <p class="chief__note" data-in><?php blik_t( 'lead.p-8dc7' ); ?></p>
      </div>
    </div>
  </section>

  <!-- Реквизиты -->
  <section class="sec sec--tight wrap" id="requisites" aria-labelledby="rq-t">
    <div class="req">
      <div class="req__head">
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'requisites.p-d727' ); ?></p>
        <h2 class="h2" id="rq-t" data-split><?php blik_t( 'requisites.h2-7344' ); ?></h2>
        <p class="req__badge" data-in><?php blik_t( 'requisites.p-e671' ); ?></p>
        <p class="req__lead" data-in><?php blik_t( 'requisites.p-7988' ); ?></p>
        <p data-in><a class="more" href="#" data-soon="Карточка предприятия появится после согласования реквизитов"><span><?php blik_t( 'requisites.span-884f' ); ?></span><svg class="ico" aria-hidden="true"><use href="#i-down"/></svg></a></p>
      </div>
      <div class="req__box" data-in>
        <table class="req__table">
          <caption class="sr-only"><?php blik_t( 'requisites.caption-1dd4' ); ?></caption>
          <tbody>
            <tr><th scope="row"><?php blik_t( 'requisites.th-643f' ); ?></th><td><span class="ph" title="Заглушка: полное наименование юридического лица"><?php blik_t( 'requisites.span-4b3b' ); ?></span></td></tr>
            <tr><th scope="row"><?php blik_t( 'requisites.th-5598' ); ?></th><td><span class="ph" title="Заглушка: сокращённое наименование по уставу"><?php blik_t( 'requisites.span-e87f' ); ?></span></td></tr>
            <tr><th scope="row"><?php blik_t( 'requisites.th-79ff' ); ?></th><td><span class="ph" title="Заглушка: головная компания, в составе которой работает подразделение"><?php blik_t( 'requisites.span-727e' ); ?></span></td></tr>
            <tr><th scope="row"><?php blik_t( 'requisites.th-a86e' ); ?></th><td class="req__num"><span class="ph" title="Заглушка: ИНН"><?php blik_t( 'requisites.span-1c17' ); ?></span> / <span class="ph" title="Заглушка: КПП"><?php blik_t( 'requisites.span-262d' ); ?></span></td></tr>
            <tr><th scope="row"><?php blik_t( 'requisites.th-dffe' ); ?></th><td class="req__num"><span class="ph" title="Заглушка: ОГРН"><?php blik_t( 'requisites.span-1734' ); ?></span></td></tr>
            <tr><th scope="row"><?php blik_t( 'requisites.th-9524' ); ?></th><td><span class="ph" title="Заглушка: юридический адрес"><?php blik_t( 'requisites.span-3312' ); ?></span></td></tr>
            <tr><th scope="row"><?php blik_t( 'requisites.th-ac61' ); ?></th><td><span class="ph" title="Заглушка: банковские реквизиты — банк, БИК, расчётный и корреспондентский счета"><?php blik_t( 'requisites.span-6fa3' ); ?></span></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- Куда дальше -->
  <section class="sec wrap" aria-labelledby="nx-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'nx-t.p-e3b9' ); ?></p>
        <h2 class="h2" id="nx-t" data-sweep><?php blik_t( 'nx-t.h2-c29e' ); ?></h2>
      </div>
    </div>
    <nav class="next" aria-label="Связанные разделы" data-reveal>
      <span class="next__line" aria-hidden="true"><i></i></span>
      <a class="next__st" href="<?php echo esc_url( blik_url( 'approach' ) ); ?>" style="--i:0">
        <span class="next__dot" aria-hidden="true"></span>
        <small><?php blik_t( 's3.small-7341' ); ?></small>
        <b><?php blik_t( 's3.b-7d52' ); ?></b>
        <span class="next__p"><?php blik_t( 's3.span-dd08' ); ?></span>
        <span class="arrow" aria-hidden="true"><svg class="ico"><use href="#i-arrow-ur"/></svg></span>
      </a>
      <a class="next__st" href="<?php echo esc_url( blik_url( 'careers' ) ); ?>" style="--i:1">
        <span class="next__dot" aria-hidden="true"></span>
        <small><?php blik_t( 's3.small-f139' ); ?></small>
        <b><?php blik_t( 's3.b-d5fc' ); ?></b>
        <span class="next__p"><?php blik_t( 's3.span-8b8b' ); ?></span>
        <span class="arrow" aria-hidden="true"><svg class="ico"><use href="#i-arrow-ur"/></svg></span>
      </a>
      <a class="next__st" href="<?php echo esc_url( blik_url( 'contacts' ) ); ?>" style="--i:2">
        <span class="next__dot" aria-hidden="true"></span>
        <small><?php blik_t( 's3.small-dba0' ); ?></small>
        <b><?php blik_t( 's3.b-76c2' ); ?></b>
        <span class="next__p"><?php blik_t( 's3.span-368f' ); ?></span>
        <span class="arrow" aria-hidden="true"><svg class="ico"><use href="#i-arrow-ur"/></svg></span>
      </a>
    </nav>
  </section>

<?php blik_part( 'cta' ); ?>
</main>

<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/about.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
