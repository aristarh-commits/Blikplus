<?php /* Вид «direction-infrastructure» — из site/directions/infrastructure.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/direction.css' ) ); ?>">
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/directions/infrastructure.css' ) ); ?>">
</head>
<body data-page="directions" class="dir" style="--beam: var(--c4)">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">

<!-- ============ Первый экран: глобус площадок ============ -->
<section class="phero dhero">
  <div class="phero__grid">
    <div class="phero__text">
      <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's1.a-01dd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-1b9e' ); ?></span></nav>
      <a class="dhero__grp" href="<?php echo esc_url( blik_url( 'directions' ) ); ?>"><?php blik_t( 's2.a-b451' ); ?></a>
      <h1 class="h1" data-split><?php blik_t( 's2.h1-edc4' ); ?></h1>
      <p class="lead" data-in><?php blik_t( 's2.p-444c' ); ?></p>
      <div class="btns" data-in><button class="btn" type="button" data-modal-open="contact" data-topic="task" data-message="ИТ‑инфраструктура: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's2.button-0407' ); ?></button><a class="btn btn--glass" href="#services"><?php blik_t( 's2.a-81a5' ); ?></a></div>
    </div>
    <div class="phero__art" data-reveal data-globe>
<svg class="globe" viewBox="0 0 540 540" aria-hidden="true">
<defs><radialGradient id="gbFill" cx=".36" cy=".3" r=".8"><stop offset="0" stop-color="#dce4de" stop-opacity=".13"/><stop offset=".55" stop-color="#dce4de" stop-opacity=".03"/><stop offset="1" stop-color="#dce4de" stop-opacity="0"/></radialGradient><radialGradient id="gbHalo"><stop offset=".6" stop-color="#dce4de" stop-opacity="0"/><stop offset=".72" stop-color="#dce4de" stop-opacity=".1"/><stop offset="1" stop-color="#dce4de" stop-opacity="0"/></radialGradient><clipPath id="gbClip"><circle cx="270" cy="258" r="178"/></clipPath></defs>
<circle class="gb-halo" cx="270" cy="258" r="253" fill="url(#gbHalo)"/>
<circle class="gb-body" cx="270" cy="258" r="178" fill="url(#gbFill)"/>
<g class="gb-par"><ellipse cx="270" cy="398.2" rx="102.1" ry="28.1"/><ellipse cx="270" cy="343.6" rx="154.2" ry="42.5"/><ellipse cx="270" cy="258" rx="178" ry="49.1"/><ellipse cx="270" cy="172.4" rx="154.2" ry="42.5"/><ellipse cx="270" cy="117.8" rx="102.1" ry="28.1"/></g>
<g class="gb-mers" clip-path="url(#gbClip)"><ellipse class="gb-mer" style="--d:0s;--s:1.000" cx="270" cy="258" rx="178" ry="178"/><ellipse class="gb-mer" style="--d:-2s;--s:0.866" cx="270" cy="258" rx="178" ry="178"/><ellipse class="gb-mer" style="--d:-4s;--s:0.500" cx="270" cy="258" rx="178" ry="178"/><ellipse class="gb-mer" style="--d:-6s;--s:0.000" cx="270" cy="258" rx="178" ry="178"/><ellipse class="gb-mer" style="--d:-8s;--s:0.500" cx="270" cy="258" rx="178" ry="178"/><ellipse class="gb-mer" style="--d:-10s;--s:0.866" cx="270" cy="258" rx="178" ry="178"/></g>
<path class="gb-rim draw" pathLength="1" d="M270 80a178 178 0 1 1 0 356a178 178 0 1 1 0 -356"/>
<g class="gb-orbit" transform="rotate(-14 270 258)"><path class="gb-orb" d="M26 258a244 62 0 1 0 488 0a244 62 0 1 0 -488 0"/><path class="pulse pulse--w gb-sat" pathLength="100" d="M26 258a244 62 0 1 0 488 0a244 62 0 1 0 -488 0"/></g>
<path class="gb-arc draw" pathLength="1" style="--i:0" d="M176 190Q237.8 122.9 322 150"/>
<path class="gb-arc draw" pathLength="1" style="--i:1" d="M322 150Q394.2 171.2 404 236"/>
<path class="gb-arc draw" pathLength="1" style="--i:2" d="M404 236Q409.4 291.2 346 330"/>
<path class="gb-arc draw" pathLength="1" style="--i:3" d="M346 330Q266.6 377.9 190 326"/>
<path class="gb-arc draw" pathLength="1" style="--i:4" d="M190 326Q139.3 258 176 190"/>
<path class="gb-arc draw" pathLength="1" style="--i:5" d="M322 150Q389.9 224.3 346 330"/>
<path class="gb-arc draw" pathLength="1" style="--i:6" d="M176 190Q193.2 197.7 262 246"/>
<path class="gb-arc draw" pathLength="1" style="--i:7" d="M262 246Q377 229.1 404 236"/>
<path class="pulse gb-p" pathLength="100" style="--d:0.0s" d="M176 190Q237.8 122.9 322 150"/>
<path class="pulse gb-p pulse--w" pathLength="100" style="--d:-0.9s" d="M322 150Q394.2 171.2 404 236"/>
<path class="pulse gb-p" pathLength="100" style="--d:-1.8s" d="M404 236Q409.4 291.2 346 330"/>
<path class="pulse gb-p pulse--w" pathLength="100" style="--d:-2.7s" d="M346 330Q266.6 377.9 190 326"/>
<path class="pulse gb-p" pathLength="100" style="--d:-3.6s" d="M190 326Q139.3 258 176 190"/>
<path class="pulse gb-p" pathLength="100" style="--d:-4.5s" d="M322 150Q389.9 224.3 346 330"/>
<path class="pulse gb-p pulse--w" pathLength="100" style="--d:-5.4s" d="M176 190Q193.2 197.7 262 246"/>
<path class="pulse gb-p" pathLength="100" style="--d:-6.3s" d="M262 246Q377 229.1 404 236"/>
<g class="gb-node" style="--d:0.00s"><circle class="gb-ring" cx="176" cy="190" r="7"/><circle class="gb-n" cx="176" cy="190" r="7"/><circle class="gb-c" cx="176" cy="190" r="2.6"/></g>
<text class="svg-t svg-t--b gb-lab" x="162" y="194" text-anchor="end">ОФИС</text>
<g class="gb-node" style="--d:1.10s"><circle class="gb-ring" cx="322" cy="150" r="7"/><circle class="gb-n" cx="322" cy="150" r="7"/><circle class="gb-c" cx="322" cy="150" r="2.6"/></g>
<text class="svg-t svg-t--b gb-lab" x="336" y="154" text-anchor="start">ЦОД</text>
<g class="gb-node" style="--d:2.20s"><circle class="gb-ring" cx="404" cy="236" r="7"/><circle class="gb-n" cx="404" cy="236" r="7"/><circle class="gb-c" cx="404" cy="236" r="2.6"/></g>
<text class="svg-t svg-t--b gb-lab" x="418" y="240" text-anchor="start">РЕЗЕРВ</text>
<g class="gb-node" style="--d:0.55s"><circle class="gb-ring" cx="346" cy="330" r="7"/><circle class="gb-n" cx="346" cy="330" r="7"/><circle class="gb-c" cx="346" cy="330" r="2.6"/></g>
<text class="svg-t svg-t--b gb-lab" x="360" y="334" text-anchor="start">ЦЕХ</text>
<g class="gb-node" style="--d:1.65s"><circle class="gb-ring" cx="190" cy="326" r="7"/><circle class="gb-n" cx="190" cy="326" r="7"/><circle class="gb-c" cx="190" cy="326" r="2.6"/></g>
<text class="svg-t svg-t--b gb-lab" x="176" y="330" text-anchor="end">СКЛАД</text>
<g class="gb-node gb-node--hub" style="--d:2.75s"><circle class="gb-ring" cx="262" cy="246" r="7"/><circle class="gb-n" cx="262" cy="246" r="5"/><circle class="gb-c" cx="262" cy="246" r="2"/></g>
<g class="gb-stat">
<path class="gb-div" d="M40 482H500"/>
<text class="svg-t" x="40" y="512">МОНИТОРИНГ · ПРИМЕР</text>
<path class="gb-ecg-b" d="M206 508h18l5-11 7 20 5-14 4 5h18l5-11 7 20 5-14 4 5h18"/><path class="gb-ecg" pathLength="100" d="M206 508h18l5-11 7 20 5-14 4 5h18l5-11 7 20 5-14 4 5h18"/>
<g class="gb-ok"><circle cx="350" cy="508" r="4"/><text class="svg-t" x="500" y="512" text-anchor="end">ВСЕ УЗЛЫ НА СВЯЗИ</text></g>
</g>
</svg>
    </div>
  </div>
  <div class="phero__foot" data-in>
    <div><?php blik_t( 's2.div-1244' ); ?></div>
    <div><?php blik_t( 's2.div-ee10' ); ?></div>
    <div><?php blik_t( 's2.div-86d2' ); ?></div>
    <div><?php blik_t( 's2.div-c00a' ); ?></div>
  </div>
</section>

<!-- ============ Фирменная сцена: мониторинг и восстановление ============ -->
<section class="sec wrap dscene beam-top" id="monitor" data-toc-title="Мониторинг и восстановление">
  <div class="shead">
    <div><p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'monitor.p-164c' ); ?></p><h2 class="h2" data-split><?php blik_t( 'monitor.h2-b66c' ); ?></h2></div>
    <p class="lead" data-in><?php blik_t( 'monitor.p-1f15' ); ?></p>
  </div>
  <div class="mon" data-mon data-s="0">
    <div class="mon__board glass" data-in>
      <div class="mon__top">
        <div class="mon__id"><span class="mon__live"><i></i><span role="status" data-mon-st><?php blik_t( 'monitor.span-022d' ); ?></span></span><b><?php blik_t( 'monitor.b-958a' ); ?></b></div>
        <div class="mon__clock"><small><?php blik_t( 'monitor.small-08f8' ); ?></small><b data-mon-clock><?php blik_t( 'monitor.b-4bac' ); ?></b></div>
        <button class="btn btn--sm mon__run" type="button" data-mon-run><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span data-mon-run-t><?php blik_t( 'monitor.span-5d01' ); ?></span></button>
      </div>
      <div class="mon__map" data-reveal>
<svg class="mon__svg mon__svg--d" viewBox="0 0 760 430" aria-hidden="true">
<g class="mn-site mn-site--off"><rect class="mn-site__r" x="24" y="112" width="176" height="124" rx="14"/><text class="svg-t mn-site__l" x="40" y="134">ОФИС</text></g>
<g class="mn-site mn-site--shop"><rect class="mn-site__r" x="24" y="272" width="176" height="136" rx="14"/><text class="svg-t mn-site__l" x="40" y="294">ЦЕХ</text></g>
<g class="mn-site mn-site--dc"><rect class="mn-site__r" x="264" y="112" width="226" height="296" rx="14"/><text class="svg-t mn-site__l" x="280" y="134">СЕРВЕРНАЯ</text></g>
<g class="mn-site mn-site--bk"><rect class="mn-site__r" x="560" y="112" width="176" height="296" rx="14"/><text class="svg-t mn-site__l" x="576" y="134">РЕЗЕРВНАЯ ПЛОЩАДКА</text></g>
<g class="mn-ws"><rect x="47" y="150" width="30" height="20" rx="3"/><path d="M62 170v6M55 176h14"/><rect x="97" y="150" width="30" height="20" rx="3"/><path d="M112 170v6M105 176h14"/><rect x="147" y="150" width="30" height="20" rx="3"/><path d="M162 170v6M155 176h14"/></g>
<g class="mn-ws"><rect x="58" y="318" width="36" height="26" rx="4"/><rect class="mn-scr" x="64" y="323" width="24" height="10" rx="1.5"/><rect x="126" y="318" width="36" height="26" rx="4"/><rect class="mn-scr" x="132" y="323" width="24" height="10" rx="1.5"/></g>
<g class="mn-lan"><path d="M62 176V188M112 176V188M162 176V188M62 188H200"/><path d="M76 344V372M144 344V372M76 372H200"/></g>
<path class="mn-link mn-link--u draw" pathLength="1" style="--i:0" d="M200 188H290"/>
<path class="mn-link mn-link--u draw" pathLength="1" style="--i:1" d="M200 372H272Q280 372 280 364V348"/>
<path class="mn-link  draw" pathLength="1" style="--i:2" d="M280 188V348M280 268H290M280 348H290"/>
<path class="mn-link  draw" pathLength="1" style="--i:3" d="M466 268H478M466 348H478M478 188V348"/>
<path class="mn-link mn-link--bk draw" pathLength="1" style="--i:4" d="M466 188H632"/>
<path class="mn-probe draw" pathLength="1" style="--i:0" d="M344 58V78Q344 86 336 86H120Q112 86 112 94V112"/>
<path class="mn-probe mn-probe--dc draw" pathLength="1" style="--i:1" d="M380 58V112"/>
<path class="mn-probe draw" pathLength="1" style="--i:2" d="M416 58V78Q416 86 424 86H640Q648 86 648 94V112"/>
<g class="mn-mon"><rect class="mn-mon__r" x="316" y="14" width="128" height="44" rx="10"/><circle class="mn-mon__dot" cx="336" cy="36" r="4"/><text class="svg-t svg-t--b" x="350" y="40">МОНИТОРИНГ</text></g>
<g class="mn-alert"><rect x="456" y="22" width="112" height="28" rx="14"/><text class="svg-t" x="512" y="40" text-anchor="middle">ОПОВЕЩЕНИЕ</text></g>
<g class="mn-srv mn-srv--acc"><rect class="mn-ring" x="284" y="156" width="188" height="64" rx="12"/><rect class="mn-box" x="290" y="162" width="176" height="52" rx="8"/><circle class="mn-led" cx="306" cy="188" r="4"/><text class="svg-t svg-t--b mn-name" x="320" y="186">УЧЁТ</text><text class="svg-t mn-st" data-s="0" x="320" y="200">РАБОТАЕТ</text><text class="svg-t mn-st" data-s="1" x="320" y="200">НЕТ ОТВЕТА</text><text class="svg-t mn-st" data-s="2" x="320" y="200">ВОССТАНОВЛЕНИЕ</text><text class="svg-t mn-st" data-s="3" x="320" y="200">ПРОВЕРЕН</text><path class="mn-hb" pathLength="100" d="M408 188h10l4-9 5 16 4-11 3 4h18"/><path class="mn-flat" d="M408 188h44"/><text class="svg-t svg-t--b mn-pct" x="454" y="188" text-anchor="end"><tspan data-mon-pct>0</tspan>&#160;%</text><path class="mn-ok" d="M424 188l6 6 12-12"/><rect class="mn-track" x="300" y="207" width="156" height="2" rx="1"/><rect class="mn-prog" x="300" y="207" width="156" height="2" rx="1"/></g>
<g class="mn-srv"><rect class="mn-box" x="290" y="242" width="176" height="52" rx="8"/><circle class="mn-led" cx="306" cy="268" r="4"/><text class="svg-t svg-t--b mn-name" x="320" y="266">ФАЙЛЫ</text><text class="svg-t mn-st0" x="320" y="280">РАБОТАЕТ</text><path class="mn-hb" pathLength="100" style="--d:-1.85s" d="M408 268h10l4-9 5 16 4-11 3 4h18"/></g>
<g class="mn-srv"><rect class="mn-box" x="290" y="322" width="176" height="52" rx="8"/><circle class="mn-led" cx="306" cy="348" r="4"/><text class="svg-t svg-t--b mn-name" x="320" y="346">ПОЧТА</text><text class="svg-t mn-st0" x="320" y="360">РАБОТАЕТ</text><path class="mn-hb" pathLength="100" style="--d:-1.85s" d="M408 348h10l4-9 5 16 4-11 3 4h18"/></g>
<g class="mn-stor"><path class="mn-stor__b" d="M632 166V212a40 7 0 0 0 80 0V166"/><path class="mn-stor__l" d="M632 181.333a40 7 0 0 0 80 0M632 196.667a40 7 0 0 0 80 0"/><ellipse class="mn-stor__t" cx="672" cy="166" rx="40" ry="7"/></g>
<text class="svg-t mn-stor__n" x="672" y="240" text-anchor="middle">КОПИИ</text>
<text class="svg-t mn-cap" x="576" y="268">КОПИЯ</text><text class="svg-t mn-cap" x="720" y="268" text-anchor="end">ПРОВЕРКА</text><g class="mn-copy mn-copy--src"><path class="mn-sep" d="M576 281H720"/><text class="svg-t mn-copy__n" x="576" y="302">НОЧНАЯ</text><path class="mn-chk" style="--i:0" d="M706 298l4 4 9-9"/></g><g class="mn-copy"><path class="mn-sep" d="M576 315H720"/><text class="svg-t mn-copy__n" x="576" y="336">НЕДЕЛЬНАЯ</text><path class="mn-chk" style="--i:1" d="M706 332l4 4 9-9"/></g><g class="mn-copy"><path class="mn-sep" d="M576 349H720"/><text class="svg-t mn-copy__n" x="576" y="370">МЕСЯЧНАЯ</text><path class="mn-chk" style="--i:2" d="M706 366l4 4 9-9"/></g>
<g class="mn-ps"><path class="pulse mn-p mn-p--u" pathLength="100" style="--d:0s" d="M200 188H290"/><path class="pulse mn-p mn-p--u mn-p--slow" pathLength="100" style="--d:-1.7s" d="M290 188H200"/><path class="pulse mn-p mn-p--u" pathLength="100" style="--d:-2.4s" d="M200 372H272Q280 372 280 364V196Q280 188 288 188H290"/><path class="pulse mn-p mn-p--bk" pathLength="100" style="--d:-0.5s" d="M466 188H632"/><path class="pulse mn-p pulse--w mn-p--pr" pathLength="100" style="--d:0s" d="M344 58V78Q344 86 336 86H120Q112 86 112 94V112"/><path class="pulse mn-p pulse--w mn-p--pr mn-p--dc" pathLength="100" style="--d:-1.2s" d="M380 58V112"/><path class="pulse mn-p pulse--w mn-p--pr" pathLength="100" style="--d:-2.6s" d="M416 58V78Q416 86 424 86H640Q648 86 648 94V112"/><path class="pulse mn-p mn-p--al" pathLength="100" style="--d:0s" d="M380 112V58"/><path class="pulse mn-p mn-p--al" pathLength="100" style="--d:-0.55s" d="M380 112V58"/><path class="pulse mn-p mn-p--rs" pathLength="100" style="--d:0s" d="M632 188H466"/><path class="pulse mn-p mn-p--rs" pathLength="100" style="--d:-0.6s" d="M632 188H466"/><path class="pulse mn-p mn-p--rs" pathLength="100" style="--d:-1.2s" d="M632 188H466"/></g>
</svg>
<svg class="mon__svg mon__svg--m" viewBox="0 0 360 624" aria-hidden="true">
<g class="mn-site mn-site--off"><rect class="mn-site__r" x="12" y="92" width="160" height="104" rx="14"/><text class="svg-t mn-site__l" x="26" y="114">ОФИС</text></g>
<g class="mn-site mn-site--shop"><rect class="mn-site__r" x="188" y="92" width="160" height="104" rx="14"/><text class="svg-t mn-site__l" x="202" y="114">ЦЕХ</text></g>
<g class="mn-site mn-site--dc"><rect class="mn-site__r" x="12" y="236" width="336" height="220" rx="14"/><text class="svg-t mn-site__l" x="26" y="258">СЕРВЕРНАЯ</text></g>
<g class="mn-site mn-site--bk"><rect class="mn-site__r" x="12" y="492" width="336" height="120" rx="14"/><text class="svg-t mn-site__l" x="26" y="514">РЕЗЕРВНАЯ ПЛОЩАДКА</text></g>
<g class="mn-ws"><rect x="31" y="128" width="30" height="20" rx="3"/><path d="M46 148v6M39 154h14"/><rect x="77" y="128" width="30" height="20" rx="3"/><path d="M92 148v6M85 154h14"/><rect x="123" y="128" width="30" height="20" rx="3"/><path d="M138 148v6M131 154h14"/></g>
<g class="mn-ws"><rect x="218" y="128" width="36" height="26" rx="4"/><rect class="mn-scr" x="224" y="133" width="24" height="10" rx="1.5"/><rect x="282" y="128" width="36" height="26" rx="4"/><rect class="mn-scr" x="288" y="133" width="24" height="10" rx="1.5"/></g>
<g class="mn-lan"><path d="M46 154V172M92 154V172M138 154V172M46 172H138"/><path d="M236 154V172M300 154V172M236 172H300"/></g>
<path class="mn-link mn-link--u draw" pathLength="1" style="--i:0" d="M138 172V276"/>
<path class="mn-link mn-link--u draw" pathLength="1" style="--i:1" d="M236 172V276"/>
<path class="mn-link  draw" pathLength="1" style="--i:2" d="M312 360H330M312 420H330M330 300V420"/>
<path class="mn-link mn-link--bk draw" pathLength="1" style="--i:3" d="M312 300H330V560H320"/>
<path class="mn-probe draw" pathLength="1" style="--i:0" d="M150 52V62Q150 70 142 70H100Q92 70 92 78V92"/>
<path class="mn-probe draw" pathLength="1" style="--i:1" d="M210 52V62Q210 70 218 70H260Q268 70 268 78V92"/>
<path class="mn-probe mn-probe--dc draw" pathLength="1" style="--i:2" d="M180 52V236"/>
<path class="mn-probe draw" pathLength="1" style="--i:3" d="M244 32H344Q354 32 354 42V520H348"/>
<g class="mn-mon"><rect class="mn-mon__r" x="116" y="12" width="128" height="40" rx="10"/><circle class="mn-mon__dot" cx="136" cy="32" r="4"/><text class="svg-t svg-t--b" x="150" y="36">МОНИТОРИНГ</text></g>
<g class="mn-alert"><rect x="8" y="18" width="100" height="28" rx="14"/><text class="svg-t" x="58" y="36" text-anchor="middle">ОПОВЕЩЕНИЕ</text></g>
<g class="mn-srv mn-srv--acc"><rect class="mn-ring" x="34" y="270" width="284" height="60" rx="12"/><rect class="mn-box" x="40" y="276" width="272" height="48" rx="8"/><circle class="mn-led" cx="56" cy="300" r="4"/><text class="svg-t svg-t--b mn-name" x="70" y="298">УЧЁТ</text><text class="svg-t mn-st" data-s="0" x="70" y="312">РАБОТАЕТ</text><text class="svg-t mn-st" data-s="1" x="70" y="312">НЕТ ОТВЕТА</text><text class="svg-t mn-st" data-s="2" x="70" y="312">ВОССТАНОВЛЕНИЕ</text><text class="svg-t mn-st" data-s="3" x="70" y="312">ПРОВЕРЕН</text><path class="mn-hb" pathLength="100" d="M254 300h10l4-9 5 16 4-11 3 4h18"/><path class="mn-flat" d="M254 300h44"/><text class="svg-t svg-t--b mn-pct" x="300" y="300" text-anchor="end"><tspan data-mon-pct>0</tspan>&#160;%</text><path class="mn-ok" d="M270 300l6 6 12-12"/><rect class="mn-track" x="50" y="317" width="252" height="2" rx="1"/><rect class="mn-prog" x="50" y="317" width="252" height="2" rx="1"/></g>
<g class="mn-srv"><rect class="mn-box" x="40" y="336" width="272" height="48" rx="8"/><circle class="mn-led" cx="56" cy="360" r="4"/><text class="svg-t svg-t--b mn-name" x="70" y="358">ФАЙЛЫ</text><text class="svg-t mn-st0" x="70" y="372">РАБОТАЕТ</text><path class="mn-hb" pathLength="100" style="--d:-1.85s" d="M254 360h10l4-9 5 16 4-11 3 4h18"/></g>
<g class="mn-srv"><rect class="mn-box" x="40" y="396" width="272" height="48" rx="8"/><circle class="mn-led" cx="56" cy="420" r="4"/><text class="svg-t svg-t--b mn-name" x="70" y="418">ПОЧТА</text><text class="svg-t mn-st0" x="70" y="432">РАБОТАЕТ</text><path class="mn-hb" pathLength="100" style="--d:-1.85s" d="M254 420h10l4-9 5 16 4-11 3 4h18"/></g>
<g class="mn-stor"><path class="mn-stor__b" d="M260 540V580a30 7 0 0 0 60 0V540"/><path class="mn-stor__l" d="M260 553.333a30 7 0 0 0 60 0M260 566.667a30 7 0 0 0 60 0"/><ellipse class="mn-stor__t" cx="290" cy="540" rx="30" ry="7"/></g>
<text class="svg-t mn-stor__n" x="290" y="606" text-anchor="middle">КОПИИ</text>
<text class="svg-t mn-cap" x="26" y="536">КОПИЯ</text><text class="svg-t mn-cap" x="234" y="536" text-anchor="end">ПРОВЕРКА</text><g class="mn-copy mn-copy--src"><path class="mn-sep" d="M26 544H234"/><text class="svg-t mn-copy__n" x="26" y="558">НОЧНАЯ</text><path class="mn-chk" style="--i:0" d="M220 554l4 4 9-9"/></g><g class="mn-copy"><path class="mn-sep" d="M26 566H234"/><text class="svg-t mn-copy__n" x="26" y="580">НЕДЕЛЬНАЯ</text><path class="mn-chk" style="--i:1" d="M220 576l4 4 9-9"/></g><g class="mn-copy"><path class="mn-sep" d="M26 588H234"/><text class="svg-t mn-copy__n" x="26" y="602">МЕСЯЧНАЯ</text><path class="mn-chk" style="--i:2" d="M220 598l4 4 9-9"/></g>
<g class="mn-ps"><path class="pulse mn-p mn-p--u" pathLength="100" style="--d:0s" d="M138 172V276"/><path class="pulse mn-p mn-p--u mn-p--slow" pathLength="100" style="--d:-1.7s" d="M236 276V172"/><path class="pulse mn-p mn-p--bk" pathLength="100" style="--d:-0.5s" d="M312 300H330V560H320"/><path class="pulse mn-p pulse--w mn-p--pr" pathLength="100" style="--d:0s" d="M150 52V62Q150 70 142 70H100Q92 70 92 78V92"/><path class="pulse mn-p pulse--w mn-p--pr" pathLength="100" style="--d:-2s" d="M210 52V62Q210 70 218 70H260Q268 70 268 78V92"/><path class="pulse mn-p pulse--w mn-p--pr mn-p--dc" pathLength="100" style="--d:-1.2s" d="M180 52V236"/><path class="pulse mn-p pulse--w mn-p--pr" pathLength="100" style="--d:-3s" d="M244 32H344Q354 32 354 42V520H348"/><path class="pulse mn-p mn-p--al" pathLength="100" style="--d:0s" d="M180 236V52"/><path class="pulse mn-p mn-p--al" pathLength="100" style="--d:-0.55s" d="M180 236V52"/><path class="pulse mn-p mn-p--rs" pathLength="100" style="--d:0s" d="M320 560H330V300H312"/><path class="pulse mn-p mn-p--rs" pathLength="100" style="--d:-0.6s" d="M320 560H330V300H312"/><path class="pulse mn-p mn-p--rs" pathLength="100" style="--d:-1.2s" d="M320 560H330V300H312"/></g>
</svg>
      </div>
      <div class="mon__logw">
        <p class="mon__logh"><span><?php blik_t( 'monitor.span-f2ee' ); ?></span><span><?php blik_t( 'monitor.span-8161' ); ?></span></p>
        <ol class="mon__log" data-mon-log aria-label="Журнал событий, пример"></ol>
      </div>
    </div>
    <div class="mon__side" data-in="right">
      <p class="mon__cap"><span><?php blik_t( 'monitor.span-c568' ); ?></span><span><?php blik_t( 'monitor.span-ae18' ); ?></span></p>
      <div class="mon__list" role="tablist" aria-label="Шаги сценария" aria-orientation="vertical">
        <button class="mon__row" type="button" role="tab" id="mt-0" aria-controls="mp-0" aria-selected="true" data-k="0"><b>01</b><span><?php blik_t( 'monitor.span-9b83' ); ?></span><i class="mon__dot" aria-hidden="true"></i></button>
        <button class="mon__row" type="button" role="tab" id="mt-1" aria-controls="mp-1" aria-selected="false" tabindex="-1" data-k="1"><b>02</b><span><?php blik_t( 'monitor.span-7dfc' ); ?></span><i class="mon__dot" aria-hidden="true"></i></button>
        <button class="mon__row" type="button" role="tab" id="mt-2" aria-controls="mp-2" aria-selected="false" tabindex="-1" data-k="2"><b>03</b><span><?php blik_t( 'monitor.span-9b4e' ); ?></span><i class="mon__dot" aria-hidden="true"></i></button>
        <button class="mon__row" type="button" role="tab" id="mt-3" aria-controls="mp-3" aria-selected="false" tabindex="-1" data-k="3"><b>04</b><span><?php blik_t( 'monitor.span-50aa' ); ?></span><i class="mon__dot" aria-hidden="true"></i></button>
      </div>
      <div class="mon__panel glass">
        <div class="mon__bar" aria-hidden="true"><i class="is-on"></i><i></i><i></i><i></i></div>
        <div role="tabpanel" id="mp-0" aria-labelledby="mt-0">
          <h3><?php blik_t( 'monitor.h3-8dda' ); ?></h3>
          <dl class="mon__cols">
            <div><dt><?php blik_t( 'monitor.dt-1aa8' ); ?></dt><dd><?php blik_t( 'monitor.dd-6758' ); ?></dd></div>
            <div><dt><?php blik_t( 'monitor.dt-7f8e' ); ?></dt><dd><?php blik_t( 'monitor.dd-5cf8' ); ?></dd></div>
          </dl>
        </div>
        <div role="tabpanel" id="mp-1" aria-labelledby="mt-1" hidden>
          <h3><?php blik_t( 'monitor.h3-ff0a' ); ?></h3>
          <dl class="mon__cols">
            <div><dt><?php blik_t( 'monitor.dt-1aa8-2' ); ?></dt><dd><?php blik_t( 'monitor.dd-6c48' ); ?></dd></div>
            <div><dt><?php blik_t( 'monitor.dt-7f8e-2' ); ?></dt><dd><?php blik_t( 'monitor.dd-b5a4' ); ?></dd></div>
          </dl>
        </div>
        <div role="tabpanel" id="mp-2" aria-labelledby="mt-2" hidden>
          <h3><?php blik_t( 'monitor.h3-7a3d' ); ?></h3>
          <dl class="mon__cols">
            <div><dt><?php blik_t( 'monitor.dt-1aa8-3' ); ?></dt><dd><?php blik_t( 'monitor.dd-28c8' ); ?></dd></div>
            <div><dt><?php blik_t( 'monitor.dt-7f8e-3' ); ?></dt><dd><?php blik_t( 'monitor.dd-2d2f' ); ?></dd></div>
          </dl>
        </div>
        <div role="tabpanel" id="mp-3" aria-labelledby="mt-3" hidden>
          <h3><?php blik_t( 'monitor.h3-278e' ); ?></h3>
          <dl class="mon__cols">
            <div><dt><?php blik_t( 'monitor.dt-1aa8-4' ); ?></dt><dd><?php blik_t( 'monitor.dd-862a' ); ?></dd></div>
            <div><dt><?php blik_t( 'monitor.dt-7f8e-4' ); ?></dt><dd><?php blik_t( 'monitor.dd-94f1' ); ?></dd></div>
          </dl>
        </div>
      </div>
    </div>
  </div>
  <div class="dscene__legend" data-in><span><?php blik_t( 'monitor.span-5458' ); ?></span><span><?php blik_t( 'monitor.span-2c7d' ); ?></span><span><?php blik_t( 'monitor.span-48d1' ); ?></span></div>
</section>

<!-- ============ Содержание ============ -->
<div class="wrap dinner">
  <div class="inner">
    <div>

      <section class="dblock dsvc" id="services" data-toc-title="Что делаем">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'services.p-81a5' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'services.h2-4aa5' ); ?></h2>
          <p data-in><?php blik_t( 'services.p-4e0a' ); ?></p>
        </div>
        <div class="dsvc__bar" data-in>
          <div class="chips" role="group" aria-label="Тип работ">
            <button class="chip" type="button" data-f="" aria-pressed="true"><?php blik_t( 'services.button-fd08' ); ?></button>
            <button class="chip" type="button" data-f="net" aria-pressed="false"><?php blik_t( 'services.button-3d97' ); ?></button>
            <button class="chip" type="button" data-f="srv" aria-pressed="false"><?php blik_t( 'services.button-3567' ); ?></button>
            <button class="chip" type="button" data-f="mon" aria-pressed="false"><?php blik_t( 'services.button-6e44' ); ?></button>
            <button class="chip" type="button" data-f="bk" aria-pressed="false"><?php blik_t( 'services.button-a8be' ); ?></button>
          </div>
          <p class="sr-only" aria-live="polite" data-live></p>
        </div>
        <div class="dsvc__grid" data-stagger>
          <article class="glass dsvc__i" data-spot data-in data-cat="net"><div class="dsvc__top"><span class="num-label">01</span><span class="dsvc__tag"><?php blik_t( 's3.span-cba4' ); ?></span></div><h3><?php blik_t( 's3.h3-943a' ); ?></h3><p><?php blik_t( 's3.p-4e8a' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="net"><div class="dsvc__top"><span class="num-label">02</span><span class="dsvc__tag"><?php blik_t( 's4.span-c739' ); ?></span></div><h3><?php blik_t( 's4.h3-ffc4' ); ?></h3><p><?php blik_t( 's4.p-efc5' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="srv"><div class="dsvc__top"><span class="num-label">03</span><span class="dsvc__tag"><?php blik_t( 's5.span-bd5e' ); ?></span></div><h3><?php blik_t( 's5.h3-63ef' ); ?></h3><p><?php blik_t( 's5.p-1975' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="srv"><div class="dsvc__top"><span class="num-label">04</span><span class="dsvc__tag"><?php blik_t( 's6.span-7341' ); ?></span></div><h3><?php blik_t( 's6.h3-1a28' ); ?></h3><p><?php blik_t( 's6.p-22c3' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="srv net"><div class="dsvc__top"><span class="num-label">05</span><span class="dsvc__tag"><?php blik_t( 's7.span-bd5e' ); ?></span></div><h3><?php blik_t( 's7.h3-202d' ); ?></h3><p><?php blik_t( 's7.p-0d1b' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="mon"><div class="dsvc__top"><span class="num-label">06</span><span class="dsvc__tag"><?php blik_t( 's8.span-6e44' ); ?></span></div><h3><?php blik_t( 's8.h3-91ef' ); ?></h3><p><?php blik_t( 's8.p-931f' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="mon"><div class="dsvc__top"><span class="num-label">07</span><span class="dsvc__tag"><?php blik_t( 's9.span-6e44' ); ?></span></div><h3><?php blik_t( 's9.h3-bd4a' ); ?></h3><p><?php blik_t( 's9.p-b08a' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="bk"><div class="dsvc__top"><span class="num-label">08</span><span class="dsvc__tag"><?php blik_t( 's10.span-6c0c' ); ?></span></div><h3><?php blik_t( 's10.h3-2b8e' ); ?></h3><p><?php blik_t( 's10.p-2481' ); ?></p></article>
          <article class="glass dsvc__i" data-spot data-in data-cat="bk mon"><div class="dsvc__top"><span class="num-label">09</span><span class="dsvc__tag"><?php blik_t( 's11.span-6c0c' ); ?></span></div><h3><?php blik_t( 's11.h3-581a' ); ?></h3><p><?php blik_t( 's11.p-45c4' ); ?></p></article>
        </div>
      </section>

      <section class="dblock" id="process" data-toc-title="Как идёт проект">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'process.p-5133' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'process.h2-1774' ); ?></h2>
          <p data-in><?php blik_t( 'process.p-48bd' ); ?></p>
        </div>
        <ol class="dsteps" data-reveal>
          <li style="--i:0"><small>01</small><h3><?php blik_t( 'process.h3-d499' ); ?></h3><p><?php blik_t( 'process.p-c7ce' ); ?></p><span class="res"><?php blik_t( 'process.span-e0f4' ); ?></span></li>
          <li style="--i:1"><small>02</small><h3><?php blik_t( 'process.h3-48b4' ); ?></h3><p><?php blik_t( 'process.p-73f2' ); ?></p><span class="res"><?php blik_t( 'process.span-8422' ); ?></span></li>
          <li style="--i:2"><small>03</small><h3><?php blik_t( 'process.h3-5eca' ); ?></h3><p><?php blik_t( 'process.p-33fd' ); ?></p><span class="res"><?php blik_t( 'process.span-e747' ); ?></span></li>
          <li style="--i:3"><small>04</small><h3><?php blik_t( 'process.h3-c001' ); ?></h3><p><?php blik_t( 'process.p-fd1e' ); ?></p><span class="res"><?php blik_t( 'process.span-4783' ); ?></span></li>
          <li style="--i:4"><small>05</small><h3><?php blik_t( 'process.h3-56cb' ); ?></h3><p><?php blik_t( 'process.p-10af' ); ?></p><span class="res"><?php blik_t( 'process.span-90e1' ); ?></span></li>
        </ol>
      </section>

      <section class="dblock" id="why" data-toc-title="Почему ПКБ&nbsp;БЛИК+">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'why.p-da23' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'why.h2-7e35' ); ?></h2>
        </div>
        <div class="dwhy">
          <div class="dwhy__nums" data-stagger>
            <div data-in><b><span class="ph" title="Заглушка: сколько площадок и серверов сопровождают инженеры команды"><?php blik_t( 'why.span-2002' ); ?></span></b><p><?php blik_t( 'why.p-3e78' ); ?></p></div>
            <div data-in><b><span class="ph" title="Заглушка: средний опыт инженеров в ИТ‑инфраструктуре, лет"><?php blik_t( 'why.span-2002-2' ); ?></span></b><p><?php blik_t( 'why.p-34d7' ); ?></p></div>
          </div>
          <ul class="dwhy__list" data-stagger>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-d3cc' ); ?></h3><p><?php blik_t( 'why.p-1386' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-5053' ); ?></h3><p><?php blik_t( 'why.p-5ce0' ); ?></p></div></li>
            <li data-in><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><div><h3><?php blik_t( 'why.h3-0f37' ); ?></h3><p><?php blik_t( 'why.p-e612' ); ?></p></div></li>
          </ul>
        </div>
      </section>

      <section class="dblock" id="related" data-toc-title="Смежные направления">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'related.p-e924' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'related.h2-dba6' ); ?></h2>
        </div>
        <div class="drel" data-stagger>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-security' ) ); ?>" data-spot data-in style="--beam: var(--c4)"><span class="drel__g"><?php blik_t( 'related.span-4790' ); ?></span><h3><?php blik_t( 'related.h3-34b5' ); ?></h3><p><?php blik_t( 'related.p-3688' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-industrial-automation' ) ); ?>" data-spot data-in style="--beam: var(--c1)"><span class="drel__g"><?php blik_t( 'related.span-1699' ); ?></span><h3><?php blik_t( 'related.h3-16fc' ); ?></h3><p><?php blik_t( 'related.p-77d7' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-business-apps' ) ); ?>" data-spot data-in style="--beam: var(--c2)"><span class="drel__g"><?php blik_t( 'related.span-2644' ); ?></span><h3><?php blik_t( 'related.h3-9256' ); ?></h3><p><?php blik_t( 'related.p-4675' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
          <a class="glass" href="<?php echo esc_url( blik_url( 'direction-consulting' ) ); ?>" data-spot data-in style="--beam: var(--c2)"><span class="drel__g"><?php blik_t( 'related.span-2644-2' ); ?></span><h3><?php blik_t( 'related.h3-3efd' ); ?></h3><p><?php blik_t( 'related.p-1250' ); ?></p><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></a>
        </div>
      </section>

      <section class="dblock" id="faq" data-toc-title="Частые вопросы">
        <div class="dhead">
          <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'faq.p-6cf6' ); ?></p>
          <h2 class="h2" data-split><?php blik_t( 'faq.h2-45c3' ); ?></h2>
        </div>
        <div class="acc" data-acc="single">
          <div class="acc__item is-open"><button class="acc__q" type="button"><?php blik_t( 'faq.button-1b8f' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-da0b' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-5785' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-e27a' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-4e8b' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-c032' ); ?></p></div></div></div>
          <div class="acc__item"><button class="acc__q" type="button"><?php blik_t( 'faq.button-c45c' ); ?><span class="x" aria-hidden="true"></span></button><div class="acc__a"><div><p><?php blik_t( 'faq.p-8349' ); ?></p></div></div></div>
        </div>
      </section>

    </div>
    <aside class="toc" data-toc aria-label="Содержание страницы">
      <h4><?php blik_t( 's12.h4-5f2f' ); ?></h4>
      <div data-toc-links></div>
      <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="task" data-message="ИТ‑инфраструктура: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 's12.button-7e37' ); ?></button>
    </aside>
  </div>
</div>

<?php blik_part( 'cta' ); ?>
</main>
<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/direction.js' ) ); ?>"></script>
<script src="<?php echo esc_url( blik_asset( 'js/pages/directions/infrastructure.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
