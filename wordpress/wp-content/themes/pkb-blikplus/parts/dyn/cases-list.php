<?php
/*
 * Проекты: карточки опубликованных записей «Проект» (blik_case) для сетки на странице «Проекты».
 * Разметка повторяет карточки a.pcard из site/cases.html (метка wp:part cases-list); карточка-приглашение
 * .pcard--ask остаётся в шаблоне страницы. Порядок — menu_order, затем дата (новые выше).
 * Мета _blik_case: group, summary (HTML), tags, cover, seed, client (HTML), featured, badge — ARCHITECTURE.md §4.3.
 */
defined( 'ABSPATH' ) || exit;

$blik_items = get_posts(
	array(
		'post_type'   => 'blik_case',
		'post_status' => 'publish',
		'numberposts' => -1,
		'orderby'     => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	)
);
if ( ! $blik_items ) {
	return;
}

$blik_groups = function_exists( 'blik_groups' ) ? blik_groups() : array(
	'g1' => 'Устройства и производство',
	'g2' => 'Бизнес и разработка',
	'g3' => 'Данные и ИИ',
	'g4' => 'Инфраструктура и защита',
);
// типы обложек и их группы — как window.BlikCover.TYPES в case.js
$blik_covers = array();
if ( function_exists( 'blik_cover_types' ) ) {
	foreach ( blik_cover_types() as $blik_type => $blik_info ) {
		$blik_covers[ $blik_type ] = $blik_info['g'];
	}
} else {
	$blik_covers = array(
		'electronics'           => 'g1',
		'industrial-automation' => 'g1',
		'mes'                   => 'g1',
		'consulting'            => 'g2',
		'business-apps'         => 'g2',
		'custom-development'    => 'g2',
		'analytics'             => 'g3',
		'ai'                    => 'g3',
		'infrastructure'        => 'g4',
		'security'              => 'g4',
	);
}
// обложка по умолчанию для группы, если тип не выбран
$blik_cover_of = array(
	'g1' => 'mes',
	'g2' => 'business-apps',
	'g3' => 'analytics',
	'g4' => 'infrastructure',
);
$blik_html = static function ( $html ): string {
	$html = is_scalar( $html ) ? (string) $html : '';
	return function_exists( 'blik_kses' ) ? blik_kses( $html ) : wp_kses_post( $html );
};

$blik_n = 0;
foreach ( $blik_items as $blik_post ) {
	$blik_m = get_post_meta( $blik_post->ID, '_blik_case', true );
	$blik_m = is_array( $blik_m ) ? $blik_m : array();

	$blik_cover = isset( $blik_m['cover'] ) && is_string( $blik_m['cover'] ) ? $blik_m['cover'] : '';
	$blik_group = isset( $blik_m['group'] ) && is_string( $blik_m['group'] ) ? $blik_m['group'] : '';
	if ( ! isset( $blik_groups[ $blik_group ] ) ) {
		$blik_group = $blik_covers[ $blik_cover ] ?? 'g1'; // группа не задана — берём по обложке
	}
	if ( ! isset( $blik_covers[ $blik_cover ] ) ) {
		$blik_cover = $blik_cover_of[ $blik_group ] ?? 'mes';
	}
	$blik_seed  = isset( $blik_m['seed'] ) && is_scalar( $blik_m['seed'] ) && '' !== trim( (string) $blik_m['seed'] ) ? trim( (string) $blik_m['seed'] ) : ( $blik_post->post_name ? $blik_post->post_name : (string) $blik_post->ID );
	$blik_feat  = ! empty( $blik_m['featured'] );
	$blik_badge = isset( $blik_m['badge'] ) && is_scalar( $blik_m['badge'] ) ? trim( (string) $blik_m['badge'] ) : '';
	$blik_sum   = $blik_html( $blik_m['summary'] ?? '' );
	$blik_cli   = $blik_html( $blik_m['client'] ?? '' );
	$blik_tags  = $blik_m['tags'] ?? array();
	if ( is_string( $blik_tags ) ) {
		$blik_tags = preg_split( '/\R|,/u', $blik_tags );
	}
	$blik_tags = array_values( array_filter( array_map( static fn( $t ) => is_scalar( $t ) ? trim( (string) $t ) : '', (array) $blik_tags ), 'strlen' ) );
	// заголовок: без тегов, сущности вроде &nbsp; остаются как есть (не кодируются второй раз)
	$blik_title = wp_kses( get_the_title( $blik_post ), array() );
	++$blik_n;
	?>

      <a class="pcard<?php echo $blik_feat ? ' pcard--feat' : ''; ?> glass" href="<?php echo esc_url( get_permalink( $blik_post ) ); ?>" data-spot data-group="<?php echo esc_attr( $blik_group ); ?>" style="--beam: var(--c<?php echo esc_attr( substr( $blik_group, 1 ) ); ?>)">
        <div class="pcard__cover" data-tilt="<?php echo $blik_feat ? '3' : '4'; ?>"><svg data-cover="<?php echo esc_attr( $blik_cover ); ?>" data-seed="<?php echo esc_attr( $blik_seed ); ?>"></svg><?php if ( '' !== $blik_badge ) : ?><span class="pcard__badge"><?php echo esc_html( $blik_badge ); ?></span><?php endif; ?></div>
        <div class="pcard__body">
          <p class="pcard__meta"><span class="num-label"><?php echo esc_html( sprintf( '%02d', $blik_n ) ); ?></span><span><?php echo esc_html( $blik_groups[ $blik_group ] ); ?></span></p>
          <h3><?php echo $blik_title; // phpcs:ignore WordPress.Security.EscapeOutput -- очищено wp_kses без тегов ?></h3>
<?php if ( '' !== $blik_sum ) : ?>
          <p><?php echo $blik_sum; // phpcs:ignore WordPress.Security.EscapeOutput -- blik_kses ?></p>
<?php endif; ?>
<?php if ( $blik_tags ) : ?>
          <ul class="pcard__tags"><?php foreach ( $blik_tags as $blik_tag ) : ?><li><?php echo esc_html( $blik_tag ); ?></li><?php endforeach; ?></ul>
<?php endif; ?>
          <p class="pcard__foot"><span><?php if ( '' !== $blik_cli ) : ?>Заказчик: <?php echo $blik_cli; // phpcs:ignore WordPress.Security.EscapeOutput -- blik_kses ?><?php endif; ?></span><?php if ( $blik_feat ) : ?><span class="pcard__go"><?php echo '' !== $blik_badge && false !== mb_stripos( $blik_badge, 'пример' ) ? 'Открыть пример' : 'Открыть проект'; ?><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span></span><?php else : ?><span class="arrow"><svg class="ico" aria-hidden="true"><use href="#i-arrow-ur"/></svg></span><?php endif; ?></p>
        </div>
      </a>
<?php
}
