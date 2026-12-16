<?php
/**
 * SEO (ARCHITECTURE.md, §4.5): блок «Поиск и соцсети» у страниц и проектов (мета _blik_seo),
 * blik_seo_head() — <title>, описание, canonical, robots, Open Graph, JSON-LD организации;
 * карта сайта wp-sitemap.xml (только страницы и проекты) и robots.txt.
 */

defined( 'ABSPATH' ) || exit;

// Заголовок, canonical и robots печатает только blik_seo_head() — без дублей от ядра.
remove_action( 'wp_head', '_wp_render_title_tag', 1 );
remove_action( 'wp_head', 'rel_canonical' );
remove_action( 'wp_head', 'wp_robots', 1 );
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
remove_action( 'template_redirect', 'wp_shortlink_header', 11 );

/** Типы записей с блоком «Поиск и соцсети». */
function blik_seo_post_types(): array {
	return array( 'page', 'blik_case', 'blik_journal' );
}

/** Настройки SEO записи (мета _blik_seo). */
function blik_seo_meta( int $post_id ): array {
	$meta = get_post_meta( $post_id, '_blik_seo', true );
	return array_merge(
		array(
			'title'       => '',
			'description' => '',
			'image'       => 0,
			'noindex'     => false,
		),
		is_array( $meta ) ? $meta : array()
	);
}

/** Текст без тегов и сущностей, в одну строку. */
function blik_seo_text( string $html, int $max = 0 ): string {
	$text = html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$text = trim( preg_replace( '/\s+/u', ' ', str_replace( "\u{00AD}", '', $text ) ) ?? '' );
	if ( $max > 0 && mb_strlen( $text ) > $max ) {
		$text = rtrim( mb_substr( $text, 0, $max - 1 ), " ,.;:—-\u{00A0}" ) . '…';
	}
	return $text;
}

/** Заголовок и описание по умолчанию: из макета (_blik_seo_default), для проекта — «Название — ПКБ БЛИК+». */
function blik_seo_defaults( WP_Post $post ): array {
	$brand = blik_brand();
	$def   = get_post_meta( $post->ID, '_blik_seo_default', true );
	$def   = is_array( $def ) ? $def : array();
	$title = blik_seo_text( (string) ( $def['title'] ?? '' ) );
	$desc  = blik_seo_text( (string) ( $def['description'] ?? '' ) );
	if ( 'blik_case' === $post->post_type ) {
		$title = blik_seo_text( $post->post_title ) . ' — ' . $brand;
		if ( '' === $desc ) {
			$desc = blik_seo_text( (string) blik_case_meta( $post->ID )['summary'], 160 );
		}
	}
	if ( 'blik_journal' === $post->post_type ) {
		$title = blik_seo_text( $post->post_title ) . ' — Журнал ' . $brand;
		if ( '' === $desc ) {
			$desc = blik_seo_text( (string) $post->post_excerpt, 160 );
		}
	}
	if ( '' === $title ) {
		$is_front = 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === $post->ID;
		$title    = $is_front ? $brand : blik_seo_text( $post->post_title ) . ' — ' . $brand;
	}
	return array(
		'title'       => $title,
		'description' => $desc,
	);
}

/** Картинка для соцсетей по умолчанию: og.png темы, иначе значок 512×512. */
function blik_seo_default_image(): array {
	if ( ! function_exists( 'get_template_directory' ) ) {
		return array();
	}
	foreach ( array( 'og.png' => array( 1200, 630 ), 'og.jpg' => array( 1200, 630 ), 'icon-512.png' => array( 512, 512 ) ) as $file => $size ) {
		$path = get_template_directory() . '/assets/img/' . $file;
		if ( file_exists( $path ) ) {
			$dims = @getimagesize( $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- размер необязателен.
			return array(
				'url'    => get_template_directory_uri() . '/assets/img/' . $file,
				'width'  => (int) ( $dims[0] ?? $size[0] ),
				'height' => (int) ( $dims[1] ?? $size[1] ),
			);
		}
	}
	return array();
}

/** Что печатать в <head> для текущего запроса. */
function blik_seo_data(): array {
	$brand = blik_brand();
	$data  = array(
		'title'       => $brand,
		'description' => '',
		'canonical'   => '',
		'noindex'     => ! get_option( 'blog_public' ),
		'image'       => blik_seo_default_image(),
		'type'        => 'website',
	);

	if ( is_404() ) {
		$entry           = function_exists( 'blik_manifest_entry' ) ? blik_manifest_entry( '404' ) : null;
		$data['title']   = blik_seo_text( (string) ( $entry['seo_title'] ?? '' ) );
		$data['title']   = '' !== $data['title'] ? $data['title'] : 'Страница не найдена — ' . $brand;
		$data['noindex'] = true;
		return $data;
	}

	$post = is_singular() ? get_queried_object() : null;
	if ( $post instanceof WP_Post ) {
		$seo  = blik_seo_meta( $post->ID );
		$def  = blik_seo_defaults( $post );
		$data = array_merge(
			$data,
			array(
				'title'       => '' !== trim( (string) $seo['title'] ) ? blik_seo_text( (string) $seo['title'] ) : $def['title'],
				'description' => '' !== trim( (string) $seo['description'] ) ? blik_seo_text( (string) $seo['description'] ) : $def['description'],
				'canonical'   => is_front_page() ? home_url( '/' ) : (string) get_permalink( $post ),
				'noindex'     => $data['noindex'] || ! empty( $seo['noindex'] ) || 'publish' !== $post->post_status,
				'type'        => in_array( $post->post_type, array( 'blik_case', 'blik_journal' ), true ) ? 'article' : 'website',
			)
		);
		if ( (int) $seo['image'] ) {
			$img = wp_get_attachment_image_src( (int) $seo['image'], 'full' );
			if ( $img ) {
				$data['image'] = array(
					'url'    => $img[0],
					'width'  => (int) $img[1],
					'height' => (int) $img[2],
				);
			}
		}
		return $data;
	}

	if ( is_front_page() || is_home() ) {
		$data['canonical']   = home_url( '/' );
		$data['description'] = blik_seo_text( (string) get_bloginfo( 'description' ) );
		return $data;
	}

	$data['title']   = blik_seo_text( wp_get_document_title() );
	$data['noindex'] = true; // поиск, архивы и прочие служебные адреса — не индексируем
	return $data;
}

/** Печать SEO-тегов. Тема вызывает её в <head> вместо своего <title>. */
function blik_seo_head(): void {
	$d     = blik_seo_data();
	$brand = blik_brand();

	echo '<title>' . esc_html( $d['title'] ) . "</title>\n";
	if ( '' !== $d['description'] ) {
		echo '<meta name="description" content="' . esc_attr( $d['description'] ) . "\">\n";
	}
	echo '<meta name="robots" content="' . esc_attr( $d['noindex'] ? 'noindex, follow' : 'index, follow, max-image-preview:large' ) . "\">\n";
	if ( '' !== $d['canonical'] && ! $d['noindex'] ) {
		echo '<link rel="canonical" href="' . esc_url( $d['canonical'] ) . "\">\n";
	}

	$og = array(
		'og:locale'    => 'ru_RU',
		'og:type'      => $d['type'],
		'og:site_name' => $brand,
		'og:title'     => $d['title'],
	);
	if ( '' !== $d['description'] ) {
		$og['og:description'] = $d['description'];
	}
	foreach ( $og as $property => $content ) {
		echo '<meta property="' . esc_attr( $property ) . '" content="' . esc_attr( $content ) . "\">\n";
	}
	if ( '' !== $d['canonical'] ) {
		echo '<meta property="og:url" content="' . esc_url( $d['canonical'] ) . "\">\n";
	}
	if ( ! empty( $d['image']['url'] ) ) {
		echo '<meta property="og:image" content="' . esc_url( $d['image']['url'] ) . "\">\n";
		if ( ! empty( $d['image']['width'] ) ) {
			echo '<meta property="og:image:width" content="' . (int) $d['image']['width'] . "\">\n";
			echo '<meta property="og:image:height" content="' . (int) $d['image']['height'] . "\">\n";
		}
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

	$org = array(
		'@context' => 'https://schema.org',
		'@type'    => 'Organization',
		'name'     => 'ПКБ БЛИК+',
		'url'      => home_url( '/' ),
	);
	if ( function_exists( 'get_template_directory' ) && file_exists( get_template_directory() . '/assets/img/icon-512.png' ) ) {
		$org['logo'] = get_template_directory_uri() . '/assets/img/icon-512.png';
	}
	$org['telephone'] = substr( blik_phone_href(), 4 );
	$org['email']     = (string) blik_opt( 'email' );
	echo '<script type="application/ld+json">' . wp_json_encode( $org, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n";
}

/* ---------- Блок «Поиск и соцсети» ---------- */

add_action(
	'add_meta_boxes',
	static function ( $post_type ) {
		if ( in_array( $post_type, blik_seo_post_types(), true ) ) {
			add_meta_box( 'blik_seo', 'Поиск и соцсети', 'blik_seo_box', $post_type, 'normal', 'default' );
		}
	}
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( $screen && in_array( $screen->post_type, blik_seo_post_types(), true ) ) {
			blik_admin_assets();
			wp_enqueue_media();
		}
	}
);

/** Блок «Поиск и соцсети». */
function blik_seo_box( WP_Post $post ): void {
	$seo   = blik_seo_meta( $post->ID );
	$def   = blik_seo_defaults( $post );
	$image = (int) $seo['image'] ? wp_get_attachment_image_url( (int) $seo['image'], 'medium' ) : '';
	$fallb = blik_seo_default_image();
	$url   = 'publish' === $post->post_status ? (string) get_permalink( $post ) : home_url( '/' );
	wp_nonce_field( 'blik_seo_' . $post->ID, 'blik_seo_nonce' );
	?>
	<div class="blik-seo" data-blik-seo>
		<div class="blik-seo__fields">
			<div class="blik-seo__field">
				<label for="blik-seo-title">Заголовок в поиске <span class="blik-counter" data-counter-for="blik-seo-title" data-max="60"></span></label>
				<input type="text" id="blik-seo-title" name="blik_seo[title]" class="widefat" value="<?php echo esc_attr( (string) $seo['title'] ); ?>" placeholder="<?php echo esc_attr( $def['title'] ); ?>" maxlength="200">
				<p class="blik-row__hint">Пусто — «<?php echo esc_html( $def['title'] ); ?>». Лучше до 60 знаков.</p>
			</div>
			<div class="blik-seo__field">
				<label for="blik-seo-desc">Описание <span class="blik-counter" data-counter-for="blik-seo-desc" data-max="160"></span></label>
				<textarea id="blik-seo-desc" name="blik_seo[description]" class="widefat blik-autogrow" rows="3" maxlength="400" placeholder="<?php echo esc_attr( $def['description'] ); ?>"><?php echo esc_textarea( (string) $seo['description'] ); ?></textarea>
				<p class="blik-row__hint">Две фразы о том, что найдёт человек на странице. Лучше до 160 знаков<?php echo '' !== $def['description'] ? '; пусто — текст из макета' : ''; ?>.</p>
			</div>
			<label class="blik-check"><input type="checkbox" name="blik_seo[noindex]" value="1" <?php checked( ! empty( $seo['noindex'] ) ); ?>> <span><b>Скрыть от поисковиков</b><br>страница не попадёт в Яндекс и Google и в карту сайта</span></label>
		</div>
		<div class="blik-seo__side">
			<div class="blik-snippet" aria-label="Так страница может выглядеть в поиске">
				<span class="blik-snippet__url"><?php echo esc_html( preg_replace( '#^https?://#', '', untrailingslashit( $url ) ) ); ?></span>
				<span class="blik-snippet__title" data-snippet-title data-default="<?php echo esc_attr( $def['title'] ); ?>"></span>
				<span class="blik-snippet__desc" data-snippet-desc data-default="<?php echo esc_attr( $def['description'] ); ?>"></span>
			</div>
			<div class="blik-ogimg" data-blik-ogimg>
				<span class="blik-ogimg__label">Картинка для соцсетей и мессенджеров</span>
				<div class="blik-ogimg__frame">
					<img src="<?php echo esc_url( $image ? $image : ( $fallb['url'] ?? '' ) ); ?>" alt="" data-ogimg-preview data-fallback="<?php echo esc_url( $fallb['url'] ?? '' ); ?>" <?php echo $image || ! empty( $fallb['url'] ) ? '' : 'hidden'; ?>>
					<span class="blik-ogimg__badge" data-ogimg-default <?php echo $image ? 'hidden' : ''; ?>>по умолчанию</span>
				</div>
				<input type="hidden" name="blik_seo[image]" value="<?php echo (int) $seo['image']; ?>" data-ogimg-id>
				<p class="blik-ogimg__btns"><button type="button" class="button" data-ogimg-pick>Выбрать картинку</button> <button type="button" class="button-link blik-link-danger" data-ogimg-clear <?php echo $image ? '' : 'hidden'; ?>>Убрать</button></p>
				<p class="blik-row__hint">1200×630 пикселей, JPG или PNG.</p>
			</div>
		</div>
	</div>
	<?php
}

add_action(
	'save_post',
	static function ( $post_id, $post ) {
		if ( ! in_array( $post->post_type, blik_seo_post_types(), true ) ) {
			return;
		}
		if ( ! isset( $_POST['blik_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['blik_seo_nonce'] ) ), 'blik_seo_' . $post_id ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$in    = isset( $_POST['blik_seo'] ) && is_array( $_POST['blik_seo'] ) ? wp_unslash( $_POST['blik_seo'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- очищается поштучно.
		$image = isset( $in['image'] ) ? absint( $in['image'] ) : 0;
		$meta  = array(
			'title'       => mb_substr( sanitize_text_field( (string) ( $in['title'] ?? '' ) ), 0, 200 ),
			'description' => mb_substr( sanitize_textarea_field( (string) ( $in['description'] ?? '' ) ), 0, 400 ),
			'image'       => ( $image && wp_attachment_is_image( $image ) ) ? $image : 0,
			'noindex'     => ! empty( $in['noindex'] ),
		);
		$meta['description'] = trim( preg_replace( '/\s+/u', ' ', $meta['description'] ) ?? '' );

		if ( '' === $meta['title'] && '' === $meta['description'] && ! $meta['image'] && ! $meta['noindex'] ) {
			delete_post_meta( (int) $post_id, '_blik_seo' );
		} else {
			update_post_meta( (int) $post_id, '_blik_seo', wp_slash( $meta ) );
		}
		// плоская метка для исключения из карты сайта
		if ( $meta['noindex'] ) {
			update_post_meta( (int) $post_id, '_blik_noindex', 1 );
		} else {
			delete_post_meta( (int) $post_id, '_blik_noindex' );
		}
	},
	10,
	2
);

/* ---------- Карта сайта и robots.txt ---------- */

add_filter(
	'wp_sitemaps_add_provider',
	static function ( $provider, $name ) {
		return in_array( $name, array( 'users', 'taxonomies' ), true ) ? false : $provider;
	},
	10,
	2
);

add_filter(
	'wp_sitemaps_post_types',
	static function ( $types ) {
		return array_intersect_key( $types, array_flip( array( 'page', 'blik_case', 'blik_journal' ) ) );
	}
);

add_filter(
	'wp_sitemaps_posts_query_args',
	static function ( $args ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery -- исключить страницы «скрыть от поисковиков».
			array(
				'key'     => '_blik_noindex',
				'compare' => 'NOT EXISTS',
			),
		);
		return $args;
	}
);

add_filter(
	'robots_txt',
	static function ( $output, $is_public ) {
		if ( ! $is_public ) {
			return "User-agent: *\nDisallow: /\n";
		}
		$out     = "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nDisallow: /?s=\nDisallow: /search/\n";
		$sitemap = function_exists( 'get_sitemap_url' ) ? get_sitemap_url( 'index' ) : false;
		if ( $sitemap ) {
			$out .= "\nSitemap: " . esc_url_raw( $sitemap ) . "\n";
		}
		return $out;
	},
	99,
	2
);
