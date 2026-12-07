<?php /* Вид «careers» — из site/careers.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
<link rel="stylesheet" href="<?php echo esc_url( blik_asset( 'css/pages/careers.css' ) ); ?>">
</head>
<body data-page="careers">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>

<main id="main">
  <!-- Первый экран: пропуск в команду -->
  <section class="phero cr-hero" aria-labelledby="cr-t">
    <div class="phero__grid">
      <div class="phero__text">
        <nav class="crumbs" aria-label="Хлебные крошки"><a href="<?php echo esc_url( blik_url( 'index' ) ); ?>"><?php blik_t( 's1.a-ffdd' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><a href="<?php echo esc_url( blik_url( 'about' ) ); ?>"><?php blik_t( 's1.a-e764' ); ?></a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php blik_t( 's1.span-f139' ); ?></span></nav>
        <h1 class="h1" id="cr-t" data-split><?php blik_t( 'cr-t.h1-a3fa' ); ?></h1>
        <p class="lead" data-in style="--i:4"><?php blik_t( 'cr-t.p-6889' ); ?></p>
        <div class="btns" data-in style="--i:6">
          <a class="btn" href="#join" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'cr-t.a-4236' ); ?></a>
          <a class="btn btn--glass" href="#roles"><?php blik_t( 'cr-t.a-73c2' ); ?><svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>
      </div>

      <div class="phero__art">
        <div class="pass" data-tilt="7" aria-hidden="true">
          <span class="pass__strap"></span>
          <div class="pass__card">
            <span class="pass__clip"></span>
            <div class="pass__top"><img src="<?php echo esc_url( blik_asset( 'img/logo-ondark.svg' ) ); ?>" alt="ПКБ&nbsp;БЛИК+" width="120" height="32"><small>пропуск в&nbsp;команду</small></div>
            <div class="pass__photo"><i></i><i></i><svg class="spark"><use href="#i-spark"/></svg></div>
            <p class="pass__name">Ваше имя</p>
            <p class="pass__role"><small>Роль</small><span class="pass__rv" data-pass-role>Схемотехник</span></p>
            <div class="pass__spec"><span class="pass__mk"></span></div>
            <div class="pass__ends"><span>железо</span><span>данные</span></div>
            <i class="pass__glint"></i>
          </div>
        </div>
      </div>
    </div>
    <div class="phero__foot" data-in="fade" style="--i:8">
      <div><?php blik_t( 'cr-t.div-ba5c' ); ?></div>
      <div><?php blik_t( 'cr-t.div-1a42' ); ?></div>
      <div><b><?php blik_t( 'cr-t.b-13ce' ); ?></b><?php blik_part( 'vacancies-count' ); ?></div>
      <div><b><?php blik_t( 'cr-t.b-80fd' ); ?></b><span class="ph" title="Заглушка: офис, удалённо или гибрид; город"><?php blik_t( 'cr-t.span-727e' ); ?></span></div>
    </div>
  </section>

  <!-- Фирменная сцена: спектр ролей -->
  <section class="sec wrap" id="roles" aria-labelledby="rl-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.p-73c2' ); ?></p>
        <h2 class="h2" id="rl-t" data-split><?php blik_t( 'roles.h2-5fcc' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'roles.p-34b1' ); ?></p>
    </div>
    <div class="tuner" data-tuner>
      <div class="tuner__axis" aria-hidden="true"><span class="tuner__end">Железо</span><span class="tuner__hint">основной спектр · наведите или выберите роль</span><span class="tuner__end tuner__end--r">Данные</span></div>
      <div class="tuner__line" aria-hidden="true"></div>
      <div class="tuner__carrier" aria-hidden="true"><span>Сквозные роли&nbsp;— на&nbsp;всём спектре</span></div>
      <svg class="tuner__arcs" aria-hidden="true"></svg>
      <div class="tuner__needle" aria-hidden="true"><i></i></div>
      <ol class="tuner__roles">
        <li class="tuner__sep" aria-hidden="true">Основной спектр: от&nbsp;железа к&nbsp;данным</li>
        <li class="role" data-id="r1" data-near="r2 r3 r12" style="--x: 0.0556; --beam: var(--c1)">
          <button class="role__btn" type="button" id="rb-r1" aria-expanded="false" aria-controls="rd-r1"><span class="role__dot" aria-hidden="true"></span><span class="role__name"><?php blik_t( 'roles.span-4c30' ); ?></span></button>
          <div class="role__desc" id="rd-r1" role="region" aria-labelledby="rb-r1"><div class="rd">
            <div class="rd__head"><p class="rd__grp"><?php blik_t( 'roles.p-1699' ); ?></p><h3 class="rd__t"><?php blik_t( 'roles.h3-4c30' ); ?></h3></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-e429' ); ?></h4><p><?php blik_t( 'roles.p-b9e3' ); ?></p></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-a629' ); ?></h4><div class="chips"><button class="chip" type="button" data-go="r2" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4ffa' ); ?></button><button class="chip" type="button" data-go="r3" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4aca' ); ?></button><button class="chip" type="button" data-go="r12" style="--beam: var(--c4)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-3b48' ); ?></button></div></div>
          </div></div>
        </li>
        <li class="role" data-id="r2" data-near="r1 r3 r5 r11" style="--x: 0.1667; --beam: var(--c1)">
          <button class="role__btn" type="button" id="rb-r2" aria-expanded="false" aria-controls="rd-r2"><span class="role__dot" aria-hidden="true"></span><span class="role__name"><?php blik_t( 'roles.span-4ffa' ); ?></span></button>
          <div class="role__desc" id="rd-r2" role="region" aria-labelledby="rb-r2"><div class="rd">
            <div class="rd__head"><p class="rd__grp"><?php blik_t( 'roles.p-1699-2' ); ?></p><h3 class="rd__t"><?php blik_t( 'roles.h3-4bd7' ); ?></h3></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-e429-2' ); ?></h4><p><?php blik_t( 'roles.p-6b45' ); ?></p></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-a629-2' ); ?></h4><div class="chips"><button class="chip" type="button" data-go="r1" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4c30' ); ?></button><button class="chip" type="button" data-go="r3" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4aca-2' ); ?></button><button class="chip" type="button" data-go="r5" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-e294' ); ?></button><button class="chip" type="button" data-go="r11" style="--beam: var(--c4)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4056' ); ?></button></div></div>
          </div></div>
        </li>
        <li class="role" data-id="r3" data-near="r2 r1 r4 r10" style="--x: 0.2778; --beam: var(--c1)">
          <button class="role__btn" type="button" id="rb-r3" aria-expanded="false" aria-controls="rd-r3"><span class="role__dot" aria-hidden="true"></span><span class="role__name"><?php blik_t( 'roles.span-4aca' ); ?></span></button>
          <div class="role__desc" id="rd-r3" role="region" aria-labelledby="rb-r3"><div class="rd">
            <div class="rd__head"><p class="rd__grp"><?php blik_t( 'roles.p-1699-3' ); ?></p><h3 class="rd__t"><?php blik_t( 'roles.h3-e0a4' ); ?></h3></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-e429-3' ); ?></h4><p><?php blik_t( 'roles.p-f50e' ); ?></p></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-a629-3' ); ?></h4><div class="chips"><button class="chip" type="button" data-go="r2" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4ffa-2' ); ?></button><button class="chip" type="button" data-go="r1" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4c30-2' ); ?></button><button class="chip" type="button" data-go="r4" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-f13d' ); ?></button><button class="chip" type="button" data-go="r10" style="--beam: var(--c4)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-bece' ); ?></button></div></div>
          </div></div>
        </li>
        <li class="role" data-id="r4" data-near="r3 r5 r8" style="--x: 0.3889; --beam: var(--c2)">
          <button class="role__btn" type="button" id="rb-r4" aria-expanded="false" aria-controls="rd-r4"><span class="role__dot" aria-hidden="true"></span><span class="role__name"><?php blik_t( 'roles.span-f13d' ); ?></span></button>
          <div class="role__desc" id="rd-r4" role="region" aria-labelledby="rb-r4"><div class="rd">
            <div class="rd__head"><p class="rd__grp"><?php blik_t( 'roles.p-2644' ); ?></p><h3 class="rd__t"><?php blik_t( 'roles.h3-98da' ); ?></h3></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-e429-4' ); ?></h4><p><?php blik_t( 'roles.p-4124' ); ?></p></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-a629-4' ); ?></h4><div class="chips"><button class="chip" type="button" data-go="r3" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4aca-3' ); ?></button><button class="chip" type="button" data-go="r5" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-e294-2' ); ?></button><button class="chip" type="button" data-go="r8" style="--beam: var(--c3)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4e3e' ); ?></button></div></div>
          </div></div>
        </li>
        <li class="role" data-id="r5" data-near="r2 r4 r6 r7 r10" style="--x: 0.5000; --beam: var(--c2)">
          <button class="role__btn" type="button" id="rb-r5" aria-expanded="false" aria-controls="rd-r5"><span class="role__dot" aria-hidden="true"></span><span class="role__name"><?php blik_t( 'roles.span-e294' ); ?></span></button>
          <div class="role__desc" id="rd-r5" role="region" aria-labelledby="rb-r5"><div class="rd">
            <div class="rd__head"><p class="rd__grp"><?php blik_t( 'roles.p-2644-2' ); ?></p><h3 class="rd__t"><?php blik_t( 'roles.h3-56a8' ); ?></h3></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-e429-5' ); ?></h4><p><?php blik_t( 'roles.p-dff1' ); ?></p></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-a629-5' ); ?></h4><div class="chips"><button class="chip" type="button" data-go="r2" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4ffa-3' ); ?></button><button class="chip" type="button" data-go="r4" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-f13d-2' ); ?></button><button class="chip" type="button" data-go="r6" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-a64b' ); ?></button><button class="chip" type="button" data-go="r7" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-330a' ); ?></button><button class="chip" type="button" data-go="r10" style="--beam: var(--c4)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-bece-2' ); ?></button></div></div>
          </div></div>
        </li>
        <li class="role" data-id="r6" data-near="r5 r7 r8" style="--x: 0.6111; --beam: var(--c2)">
          <button class="role__btn" type="button" id="rb-r6" aria-expanded="false" aria-controls="rd-r6"><span class="role__dot" aria-hidden="true"></span><span class="role__name"><?php blik_t( 'roles.span-a64b' ); ?></span></button>
          <div class="role__desc" id="rd-r6" role="region" aria-labelledby="rb-r6"><div class="rd">
            <div class="rd__head"><p class="rd__grp"><?php blik_t( 'roles.p-2644-3' ); ?></p><h3 class="rd__t"><?php blik_t( 'roles.h3-e63f' ); ?></h3></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-e429-6' ); ?></h4><p><?php blik_t( 'roles.p-2de6' ); ?></p></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-a629-6' ); ?></h4><div class="chips"><button class="chip" type="button" data-go="r5" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-e294-3' ); ?></button><button class="chip" type="button" data-go="r7" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-330a-2' ); ?></button><button class="chip" type="button" data-go="r8" style="--beam: var(--c3)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4e3e-2' ); ?></button></div></div>
          </div></div>
        </li>
        <li class="role" data-id="r7" data-near="r5 r6 r11" style="--x: 0.7222; --beam: var(--c2)">
          <button class="role__btn" type="button" id="rb-r7" aria-expanded="false" aria-controls="rd-r7"><span class="role__dot" aria-hidden="true"></span><span class="role__name"><?php blik_t( 'roles.span-330a' ); ?></span></button>
          <div class="role__desc" id="rd-r7" role="region" aria-labelledby="rb-r7"><div class="rd">
            <div class="rd__head"><p class="rd__grp"><?php blik_t( 'roles.p-2644-4' ); ?></p><h3 class="rd__t"><?php blik_t( 'roles.h3-c1a7' ); ?></h3></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-e429-7' ); ?></h4><p><?php blik_t( 'roles.p-f0d9' ); ?></p></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-a629-7' ); ?></h4><div class="chips"><button class="chip" type="button" data-go="r5" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-e294-4' ); ?></button><button class="chip" type="button" data-go="r6" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-a64b-2' ); ?></button><button class="chip" type="button" data-go="r11" style="--beam: var(--c4)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4056-2' ); ?></button></div></div>
          </div></div>
        </li>
        <li class="role" data-id="r8" data-near="r4 r5 r9" style="--x: 0.8333; --beam: var(--c3)">
          <button class="role__btn" type="button" id="rb-r8" aria-expanded="false" aria-controls="rd-r8"><span class="role__dot" aria-hidden="true"></span><span class="role__name"><?php blik_t( 'roles.span-4e3e' ); ?></span></button>
          <div class="role__desc" id="rd-r8" role="region" aria-labelledby="rb-r8"><div class="rd">
            <div class="rd__head"><p class="rd__grp"><?php blik_t( 'roles.p-44e3' ); ?></p><h3 class="rd__t"><?php blik_t( 'roles.h3-4e3e' ); ?></h3></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-e429-8' ); ?></h4><p><?php blik_t( 'roles.p-dcc3' ); ?></p></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-a629-8' ); ?></h4><div class="chips"><button class="chip" type="button" data-go="r4" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-f13d-3' ); ?></button><button class="chip" type="button" data-go="r5" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-e294-5' ); ?></button><button class="chip" type="button" data-go="r9" style="--beam: var(--c3)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-debe' ); ?></button></div></div>
          </div></div>
        </li>
        <li class="role" data-id="r9" data-near="r8 r5 r10" style="--x: 0.9444; --beam: var(--c3)">
          <button class="role__btn" type="button" id="rb-r9" aria-expanded="false" aria-controls="rd-r9"><span class="role__dot" aria-hidden="true"></span><span class="role__name"><?php blik_t( 'roles.span-debe' ); ?></span></button>
          <div class="role__desc" id="rd-r9" role="region" aria-labelledby="rb-r9"><div class="rd">
            <div class="rd__head"><p class="rd__grp"><?php blik_t( 'roles.p-44e3-2' ); ?></p><h3 class="rd__t"><?php blik_t( 'roles.h3-debe' ); ?></h3></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-e429-9' ); ?></h4><p><?php blik_t( 'roles.p-e140' ); ?></p></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-a629-9' ); ?></h4><div class="chips"><button class="chip" type="button" data-go="r8" style="--beam: var(--c3)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4e3e-3' ); ?></button><button class="chip" type="button" data-go="r5" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-e294-6' ); ?></button><button class="chip" type="button" data-go="r10" style="--beam: var(--c4)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-bece-3' ); ?></button></div></div>
          </div></div>
        </li>
        <li class="tuner__sep" aria-hidden="true">Сквозные роли&nbsp;— на&nbsp;всём спектре</li>
        <li class="role role--c" data-id="r10" data-near="r5 r9 r11 r3" style="--x: 0.2500; --beam: var(--c4)">
          <button class="role__btn" type="button" id="rb-r10" aria-expanded="false" aria-controls="rd-r10"><span class="role__dot" aria-hidden="true"></span><span class="role__name"><?php blik_t( 'roles.span-bece' ); ?></span></button>
          <div class="role__desc" id="rd-r10" role="region" aria-labelledby="rb-r10"><div class="rd">
            <div class="rd__head"><p class="rd__grp"><?php blik_t( 'roles.p-4790' ); ?></p><h3 class="rd__t"><?php blik_t( 'roles.h3-51c5' ); ?></h3></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-e429-10' ); ?></h4><p><?php blik_t( 'roles.p-7350' ); ?></p></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-a629-10' ); ?></h4><div class="chips"><button class="chip" type="button" data-go="r5" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-e294-7' ); ?></button><button class="chip" type="button" data-go="r9" style="--beam: var(--c3)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-debe-2' ); ?></button><button class="chip" type="button" data-go="r11" style="--beam: var(--c4)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4056-3' ); ?></button><button class="chip" type="button" data-go="r3" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4aca-4' ); ?></button></div></div>
          </div></div>
        </li>
        <li class="role role--c" data-id="r11" data-near="r10 r2 r7" style="--x: 0.5000; --beam: var(--c4)">
          <button class="role__btn" type="button" id="rb-r11" aria-expanded="false" aria-controls="rd-r11"><span class="role__dot" aria-hidden="true"></span><span class="role__name"><?php blik_t( 'roles.span-4056' ); ?></span></button>
          <div class="role__desc" id="rd-r11" role="region" aria-labelledby="rb-r11"><div class="rd">
            <div class="rd__head"><p class="rd__grp"><?php blik_t( 'roles.p-4790-2' ); ?></p><h3 class="rd__t"><?php blik_t( 'roles.h3-c85a' ); ?></h3></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-e429-11' ); ?></h4><p><?php blik_t( 'roles.p-45a8' ); ?></p></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-a629-11' ); ?></h4><div class="chips"><button class="chip" type="button" data-go="r10" style="--beam: var(--c4)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-bece-4' ); ?></button><button class="chip" type="button" data-go="r2" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-4ffa-4' ); ?></button><button class="chip" type="button" data-go="r7" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'roles.button-330a-3' ); ?></button></div></div>
          </div></div>
        </li>
        <li class="role role--c role--pm" data-id="r12" data-near="r1 r2 r3 r4 r5 r6 r7 r8 r9 r10 r11" style="--x: 0.7500; --beam: var(--c4)">
          <button class="role__btn" type="button" id="rb-r12" aria-expanded="false" aria-controls="rd-r12"><span class="role__dot" aria-hidden="true"></span><span class="role__name"><?php blik_t( 'roles.span-3b48' ); ?></span></button>
          <div class="role__desc" id="rd-r12" role="region" aria-labelledby="rb-r12"><div class="rd">
            <div class="rd__head"><p class="rd__grp"><?php blik_t( 'roles.p-9125' ); ?></p><h3 class="rd__t"><?php blik_t( 'roles.h3-3b48' ); ?></h3></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-e429-12' ); ?></h4><p><?php blik_t( 'roles.p-efc1' ); ?></p></div>
            <div class="rd__col"><h4><?php blik_t( 'roles.h4-a629-12' ); ?></h4><div class="chips"><span class="rd__all"><?php blik_t( 'roles.span-5ad9' ); ?></span></div></div>
          </div></div>
        </li>
      </ol>
    </div>
  </section>

  <!-- Открытые вакансии: карточки настроены на свою частоту спектра; список и пустое состояние — динамический блок темы -->
  <section class="sec wrap jobs-sec" id="jobs" aria-labelledby="jb-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'jobs.p-b844' ); ?></p>
        <h2 class="h2" id="jb-t" data-split><?php blik_t( 'jobs.h2-3809' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'jobs.p-2618' ); ?></p>
    </div>
    <?php blik_part( 'vacancies' ); ?>
  </section>

  <!-- Отбор: световые ступени -->
  <section class="sec sec--alt wrap" id="hiring" aria-labelledby="hr-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'hiring.p-8782' ); ?></p>
        <h2 class="h2" id="hr-t" data-sweep><?php blik_t( 'hiring.h2-579e' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'hiring.p-947f' ); ?></p>
    </div>
    <ol class="stairs" data-reveal>
      <li class="stair" style="--i:0"><svg class="spark stair__sp" aria-hidden="true"><use href="#i-spark"/></svg><span class="stair__n">01</span><h3><?php blik_t( 'hiring.h3-ef04' ); ?></h3><p><?php blik_t( 'hiring.p-303b' ); ?></p><span class="stair__t"><?php blik_t( 'hiring.span-957d' ); ?></span></li>
      <li class="stair" style="--i:1"><svg class="spark stair__sp" aria-hidden="true"><use href="#i-spark"/></svg><span class="stair__n">02</span><h3><?php blik_t( 'hiring.h3-8016' ); ?></h3><p><?php blik_t( 'hiring.p-a86c' ); ?></p><span class="stair__t"><?php blik_t( 'hiring.span-957d-2' ); ?></span></li>
      <li class="stair" style="--i:2"><svg class="spark stair__sp" aria-hidden="true"><use href="#i-spark"/></svg><span class="stair__n">03</span><h3><?php blik_t( 'hiring.h3-3c45' ); ?></h3><p><?php blik_t( 'hiring.p-f750' ); ?></p><span class="stair__t"><?php blik_t( 'hiring.span-957d-3' ); ?></span></li>
      <li class="stair" style="--i:3"><svg class="spark stair__sp" aria-hidden="true"><use href="#i-spark"/></svg><span class="stair__n">04</span><h3><?php blik_t( 'hiring.h3-68fe' ); ?></h3><p><?php blik_t( 'hiring.p-6579' ); ?></p><span class="stair__t"><?php blik_t( 'hiring.span-957d-4' ); ?></span></li>
      <li class="stair" style="--i:4"><svg class="spark stair__sp" aria-hidden="true"><use href="#i-spark"/></svg><span class="stair__n">05</span><h3><?php blik_t( 'hiring.h3-5287' ); ?></h3><p><?php blik_t( 'hiring.p-5e94' ); ?></p><span class="stair__t"><?php blik_t( 'hiring.span-957d-5' ); ?></span></li>
    </ol>
  </section>

  <!-- Что важно / что даём: обмен сигналами -->
  <section class="sec wrap" id="values" aria-labelledby="vl-t">
    <div class="shead">
      <div>
        <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'values.p-605d' ); ?></p>
        <h2 class="h2" id="vl-t" data-split><?php blik_t( 'values.h2-4e61' ); ?></h2>
      </div>
      <p class="lead" data-in><?php blik_t( 'values.p-3af0' ); ?></p>
    </div>
    <div class="xchg">
      <div class="xchg__head" aria-hidden="true"><span class="xchg__h xchg__h--you"><i></i>От&nbsp;вас</span><span class="xchg__h xchg__h--we"><i></i>От&nbsp;нас</span></div>
      <div class="xchg__cols">
        <div class="xchg__col xchg__col--you">
          <h3 class="xchg__title"><?php blik_t( 'values.h3-247b' ); ?></h3>
          <ul>
            <li class="xcell" data-in style="--i:0"><b><?php blik_t( 'values.b-510d' ); ?></b><p><?php blik_t( 'values.p-409b' ); ?></p></li>
            <li class="xcell" data-in style="--i:1"><b><?php blik_t( 'values.b-0ef4' ); ?></b><p><?php blik_t( 'values.p-651e' ); ?></p></li>
            <li class="xcell" data-in style="--i:2"><b><?php blik_t( 'values.b-d8ca' ); ?></b><p><?php blik_t( 'values.p-e282' ); ?></p></li>
            <li class="xcell" data-in style="--i:3"><b><?php blik_t( 'values.b-f3e5' ); ?></b><p><?php blik_t( 'values.p-4d7f' ); ?></p></li>
          </ul>
        </div>
        <div class="xchg__wires" aria-hidden="true">
          <span class="xw" style="--r:0"><i></i><i></i></span>
          <span class="xw" style="--r:1"><i></i><i></i></span>
          <span class="xw" style="--r:2"><i></i><i></i></span>
          <span class="xw" style="--r:3"><i></i><i></i></span>
        </div>
        <div class="xchg__col xchg__col--we">
          <h3 class="xchg__title"><?php blik_t( 'values.h3-7240' ); ?></h3>
          <ul>
            <li class="xcell" data-in style="--i:0"><b><?php blik_t( 'values.b-acb6' ); ?></b><p><?php blik_t( 'values.p-0850' ); ?></p></li>
            <li class="xcell" data-in style="--i:1"><b><?php blik_t( 'values.b-5eca' ); ?></b><p><?php blik_t( 'values.p-9ae0' ); ?></p></li>
            <li class="xcell" data-in style="--i:2"><b><?php blik_t( 'values.b-7435' ); ?></b><p><?php blik_t( 'values.p-23a7' ); ?></p></li>
            <li class="xcell" data-in style="--i:3"><b><?php blik_t( 'values.b-ade7' ); ?></b><p><span class="ph" title="Заглушка: условия работы — оформление, оплата, формат, график"><?php blik_t( 'values.span-3738' ); ?></span></p></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Отклик: свой блок вместо общей заявки -->
  <section class="join" id="join" aria-labelledby="jn-t">
    <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.p-ef04' ); ?></p>
    <h2 id="jn-t" data-sweep><?php blik_t( 'join.h2-a943' ); ?></h2>
    <p class="join__lead"><?php blik_t( 'join.p-1eba' ); ?></p>
    <form class="join__form" data-join>
      <fieldset class="join__roles">
        <legend class="sr-only"><?php blik_t( 'join.legend-ab51' ); ?></legend>
        <div class="chips"><button class="chip" type="button" aria-pressed="false" data-role="r1" data-label="Схемотехник" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-4c30' ); ?></button><button class="chip" type="button" aria-pressed="false" data-role="r2" data-label="Разработчик встроенного ПО" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-4ffa' ); ?></button><button class="chip" type="button" aria-pressed="false" data-role="r3" data-label="Инженер АСУ ТП" style="--beam: var(--c1)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-4aca' ); ?></button><button class="chip" type="button" aria-pressed="false" data-role="r4" data-label="Разработчик MES и 1С" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-f13d' ); ?></button><button class="chip" type="button" aria-pressed="false" data-role="r5" data-label="Бэкенд‑разработчик" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-e294' ); ?></button><button class="chip" type="button" aria-pressed="false" data-role="r6" data-label="Фронтенд‑разработчик" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-a64b' ); ?></button><button class="chip" type="button" aria-pressed="false" data-role="r7" data-label="Мобильный разработчик" style="--beam: var(--c2)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-330a' ); ?></button><button class="chip" type="button" aria-pressed="false" data-role="r8" data-label="Аналитик данных" style="--beam: var(--c3)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-4e3e' ); ?></button><button class="chip" type="button" aria-pressed="false" data-role="r9" data-label="ML‑инженер" style="--beam: var(--c3)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-debe' ); ?></button><button class="chip" type="button" aria-pressed="false" data-role="r10" data-label="DevOps‑инженер и системный администратор" style="--beam: var(--c4)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-bece' ); ?></button><button class="chip" type="button" aria-pressed="false" data-role="r11" data-label="Специалист по информационной безопасности" style="--beam: var(--c4)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-4056' ); ?></button><button class="chip" type="button" aria-pressed="false" data-role="r12" data-label="Руководитель проектов" style="--beam: var(--c4)"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-3b48' ); ?></button><button class="chip" type="button" aria-pressed="true" data-role="other" data-label="другое"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-8f96' ); ?></button></div>
      </fieldset>
      <div class="ask__form join__row">
        <input name="about" aria-label="Пара слов о себе или ссылка на резюме" placeholder="О себе или ссылка на резюме">
        <button class="btn" type="submit" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'join.button-4236' ); ?></button>
      </div>
    </form>
  </section>
</main>

<?php blik_part( 'footer' ); ?>
<script src="<?php echo esc_url( blik_asset( 'js/pages/careers.js' ) ); ?>"></script>
<?php wp_footer(); ?>
</body>
</html>
