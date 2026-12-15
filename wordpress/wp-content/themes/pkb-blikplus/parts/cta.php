<?php /* Общий блок «cta»
 * СГЕНЕРИРОВАНО wordpress/tools/build-theme.mjs из site/ — не правьте руками. */ defined( 'ABSPATH' ) || exit; ?>
<section class="ask" id="ask" aria-labelledby="ask-t">
  <p class="eyebrow"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'cta.p-ca87', '_global' ); ?></p>
  <h2 id="ask-t" data-sweep><?php blik_t( 'cta.h2-f3a6', '_global' ); ?></h2>
  <p><?php blik_t( 'cta.p-cbda', '_global' ); ?></p>
  <form class="ask__form" data-ask>
    <input class="ym-disable-keys" aria-label="Опишите задачу" placeholder="Например: хотим видеть выпуск по сменам в 1С">
    <button class="btn" type="submit" data-magnetic><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><?php blik_t( 'cta.button-3f75', '_global' ); ?></button>
  </form>
  <div class="ask__contacts"><a href="<?php echo esc_attr( blik_phone_href() ); ?>"><?php echo esc_html( blik_opt( 'phone' ) ); ?></a><a href="mailto:<?php echo esc_attr( blik_opt( 'email' ) ); ?>"><?php echo esc_html( blik_opt( 'email' ) ); ?></a></div>
</section>
