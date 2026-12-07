<?php
/*
 * Карьера: число открытых вакансий для первого экрана — «1 открыта», «3 открыты», «5 открыто», «пока нет».
 * Ссылка ведёт к списку #jobs; точка-сигнал гаснет, когда вакансий нет (.cr-count--none).
 * Разметка повторяет site/careers.html (метка wp:part vacancies-count).
 */
defined( 'ABSPATH' ) || exit;

$blik_n = count(
	get_posts(
		array(
			'post_type'   => 'blik_vacancy',
			'post_status' => 'publish',
			'numberposts' => -1,
			'fields'      => 'ids',
		)
	)
);

if ( $blik_n > 0 ) {
	$blik_a    = $blik_n % 10;
	$blik_b    = $blik_n % 100;
	$blik_word = ( 1 === $blik_a && 11 !== $blik_b ) ? 'открыта' : ( ( $blik_a >= 2 && $blik_a <= 4 && ( $blik_b < 12 || $blik_b > 14 ) ) ? 'открыты' : 'открыто' );
	$blik_text = $blik_n . ' ' . $blik_word;
} else {
	$blik_text = 'пока нет';
}

// на странице «Карьера» — якорь, с других страниц — полный адрес
$blik_href = '#jobs';
if ( function_exists( 'blik_current_view' ) && function_exists( 'blik_url' ) && 'careers' !== blik_current_view() ) {
	$blik_href = blik_url( 'careers#jobs' );
}
?>
<a class="cr-count<?php echo $blik_n > 0 ? '' : ' cr-count--none'; ?>" href="<?php echo esc_url( $blik_href ); ?>"><i aria-hidden="true"></i><?php echo esc_html( $blik_text ); ?></a><?php
