<?php
/*
 * Карьера: открытые вакансии (blik_vacancy) — карточки с раскрытием «Задачи и условия» и кнопкой отклика;
 * если вакансий нет — спокойная карточка «Сейчас открытых вакансий нет» с отправкой резюме.
 * Разметка повторяет site/careers.html (метка wp:part vacancies), поведение — assets/js/pages/careers.js.
 * Мета _blik_vacancy: group (g1…g4/all), format, employment, salary, summary, duties, requirements, conditions
 * (три последних — по пункту в строке) — ARCHITECTURE.md §4.3. Порядок — menu_order, затем дата.
 */
defined( 'ABSPATH' ) || exit;

$blik_items = get_posts(
	array(
		'post_type'   => 'blik_vacancy',
		'post_status' => 'publish',
		'numberposts' => -1,
		'orderby'     => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	)
);

if ( ! $blik_items ) :
	?>
<div class="jobs__empty" data-in>
      <div class="radar" aria-hidden="true"><i></i><i></i><i></i><svg class="spark"><use href="#i-spark"/></svg></div>
      <div class="jobs__etext">
        <h3>Сейчас открытых вакансий нет</h3>
        <p>Пришлите резюме&nbsp;— сохраним и&nbsp;напишем, когда появится подходящая роль.</p>
      </div>
      <button class="btn" type="button" data-modal-open="contact" data-topic="career" data-message="Хочу в команду ПКБ&nbsp;БЛИК+. Резюме: "><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg>Отправить резюме</button>
    </div>
	<?php
	return;
endif;

$blik_groups = function_exists( 'blik_groups' ) ? blik_groups() : array(
	'g1' => 'Устройства и производство',
	'g2' => 'Бизнес и разработка',
	'g3' => 'Данные и ИИ',
	'g4' => 'Инфраструктура и защита',
);
$blik_html = static function ( $html ): string {
	$html = is_scalar( $html ) ? trim( (string) $html ) : '';
	return function_exists( 'blik_kses' ) ? blik_kses( $html ) : wp_kses_post( $html );
};
// многострочное поле → пункты списка: по строке на пункт, пустые строки пропускаем, маркеры «- », «• » в начале убираем
$blik_lines = static function ( $value ) use ( $blik_html ): array {
	$rows = is_array( $value ) ? $value : preg_split( '/\R/u', is_scalar( $value ) ? (string) $value : '' );
	$out  = array();
	foreach ( (array) $rows as $row ) {
		$row = is_scalar( $row ) ? trim( (string) $row ) : '';
		$row = trim( (string) preg_replace( '/^(?:[-–—•*·]\s+)/u', '', $row ) );
		if ( '' !== $row ) {
			$row = $blik_html( $row );
			if ( '' !== trim( wp_strip_all_tags( $row ) ) ) {
				$out[] = $row;
			}
		}
	}
	return $out;
};
// заголовок для атрибутов (текст заявки): без тегов и сущностей, неразрывные пробелы → обычные
$blik_plain = static function ( string $html ): string {
	$text = html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$text = str_replace( "\u{00A0}", ' ', $text );
	return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
};
$blik_cols = array(
	'duties'       => array( 'job__col--do', 'Что делать' ),
	'requirements' => array( 'job__col--need', 'Что важно' ),
	'conditions'   => array( 'job__col--give', 'Что предлагаем' ),
);
?>
<div class="jobs" data-stagger>
<?php
foreach ( $blik_items as $blik_post ) :
	$blik_m = get_post_meta( $blik_post->ID, '_blik_vacancy', true );
	$blik_m = is_array( $blik_m ) ? $blik_m : array();

	$blik_group = isset( $blik_m['group'] ) && is_string( $blik_m['group'] ) && isset( $blik_groups[ $blik_m['group'] ] ) ? $blik_m['group'] : 'all';
	$blik_gname = 'all' === $blik_group ? 'Через весь спектр' : $blik_groups[ $blik_group ];
	$blik_beam  = 'all' === $blik_group ? 'c1' : 'c' . substr( $blik_group, 1 );
	$blik_id    = 'job-' . $blik_post->ID;
	$blik_raw   = get_the_title( $blik_post );
	$blik_title = wp_kses( $blik_raw, array() ); // сущности вроде &nbsp; остаются как есть
	$blik_name  = $blik_plain( $blik_raw );

	$blik_meta = array();
	foreach ( array( 'format', 'employment', 'salary' ) as $blik_k ) {
		$blik_v = $blik_html( $blik_m[ $blik_k ] ?? '' );
		if ( '' !== $blik_v ) {
			$blik_meta[ $blik_k ] = $blik_v;
		}
	}
	$blik_sum  = $blik_html( $blik_m['summary'] ?? '' );
	$blik_list = array();
	foreach ( $blik_cols as $blik_k => $blik_col ) {
		$blik_rows = $blik_lines( $blik_m[ $blik_k ] ?? '' );
		if ( $blik_rows ) {
			$blik_list[ $blik_k ] = $blik_rows;
		}
	}
	?>
      <article class="job glass" id="<?php echo esc_attr( $blik_id ); ?>" data-spot data-in data-group="<?php echo esc_attr( $blik_group ); ?>" style="--beam: var(--<?php echo esc_attr( $blik_beam ); ?>)">
        <span class="job__tune" aria-hidden="true"></span>
        <div class="job__top"><p class="job__grp"><i aria-hidden="true"></i><?php echo esc_html( $blik_gname ); ?></p></div>
        <div class="job__name">
          <h3 class="job__t" id="<?php echo esc_attr( $blik_id ); ?>-t"><?php echo $blik_title; // phpcs:ignore WordPress.Security.EscapeOutput -- очищено wp_kses без тегов ?></h3>
<?php if ( $blik_meta ) : ?>
          <ul class="job__meta"><?php foreach ( $blik_meta as $blik_k => $blik_v ) : ?><li<?php echo 'salary' === $blik_k ? ' class="job__pay"' : ''; ?>><?php echo $blik_v; // phpcs:ignore WordPress.Security.EscapeOutput -- blik_kses ?></li><?php endforeach; ?></ul>
<?php endif; ?>
        </div>
<?php if ( '' !== $blik_sum ) : ?>
        <p class="job__sum"><?php echo $blik_sum; // phpcs:ignore WordPress.Security.EscapeOutput -- blik_kses ?></p>
<?php endif; ?>
        <div class="job__acts">
          <button class="btn btn--sm" type="button" data-modal-open="contact" data-topic="career" data-message="<?php echo esc_attr( 'Отклик на вакансию: ' . $blik_name ); ?>" data-vacancy="<?php echo esc_attr( $blik_name ); ?>"><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg>Откликнуться</button>
<?php if ( $blik_list ) : ?>
          <button class="btn btn--glass btn--sm job__more" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $blik_id ); ?>-d"><span>Задачи и&nbsp;условия</span><i class="job__x" aria-hidden="true"></i></button>
<?php endif; ?>
        </div>
<?php if ( $blik_list ) : ?>
        <div class="job__d" id="<?php echo esc_attr( $blik_id ); ?>-d" inert>
          <div class="job__dw">
<?php foreach ( $blik_list as $blik_k => $blik_rows ) : ?>
            <div class="job__col <?php echo esc_attr( $blik_cols[ $blik_k ][0] ); ?>"><h4><i aria-hidden="true"></i><?php echo esc_html( $blik_cols[ $blik_k ][1] ); ?></h4><ul><?php foreach ( $blik_rows as $blik_row ) : ?><li><?php echo $blik_row; // phpcs:ignore WordPress.Security.EscapeOutput -- blik_kses ?></li><?php endforeach; ?></ul></div>
<?php endforeach; ?>
          </div>
        </div>
<?php endif; ?>
      </article>
<?php endforeach; ?>
    </div>
