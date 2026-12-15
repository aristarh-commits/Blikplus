<?php /* Схема «было / стало» решения «plan-fact-shift» — из site/cases/plan-fact-shift.html
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit;
if ( 'plan-fact-shift' !== get_post_field( 'post_name', get_queried_object_id() ) ) {
	return;
} ?>
        <section class="ex-sec" id="scheme" data-toc-title="Схема решения" aria-labelledby="scheme-t">
          <div class="ex-sec__h"><small aria-hidden="true"></small><h2 id="scheme-t">Схема решения</h2></div>
          <div class="sc" data-scheme data-view="before">
            <div class="sc__bar">
              <p class="sc__state"><span data-s="before">Было: <em>данные переносят вручную</em></span><span data-s="after">Стало: <em>без ручного ввода</em></span></p>
              <div class="seg" role="group" aria-label="Показать схему">
                <button type="button" data-state="before" aria-pressed="true">Было</button>
                <button type="button" data-state="after" aria-pressed="false">Стало</button>
              </div>
            </div>
            <div class="sc__stage" data-scheme-stage role="img" aria-label="Схема: было — линия, журнал мастера, Excel и 1С связаны ручным переносом с разрывами; стало — датчики и контроллеры передают выпуск в MES, MES — в 1С, сменное задание идёт обратно, план и факт выводятся на экран смены"></div>
          </div>
          <ul class="sc-notes" data-note="before" aria-live="polite">
            <li><b>Три переписывания</b>Журнал → Excel → 1С. Каждый шаг&nbsp;— вручную, в&nbsp;конце смены.</li>
            <li><b>Разрывы</b>Ошибку в&nbsp;сводке видно только при сверке остатков.</li>
            <li><b>План на&nbsp;бумаге</b>Сменное задание печатают и&nbsp;отдают мастеру.</li>
          </ul>
          <ul class="sc-notes" data-note="after" hidden aria-live="polite">
            <li><b>Сигналы линии</b>Счётчики и&nbsp;состояние снимает АСУ&nbsp;ТП, без журнала.</li>
            <li><b>MES считает факт</b>Выпуск и&nbsp;простои по&nbsp;партиям уходят в&nbsp;1С сами.</li>
            <li><b>План&nbsp;— обратно</b>Сменное задание из&nbsp;1С приходит на&nbsp;экран смены и&nbsp;в&nbsp;контроллеры.</li>
          </ul>
        </section>
        