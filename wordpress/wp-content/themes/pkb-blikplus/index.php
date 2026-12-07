<?php
/* Запасной шаблон: записи блога на сайте не используются */
defined( 'ABSPATH' ) || exit;
if ( is_singular() ) {
	blik_render( '_plain' );
} else {
	status_header( 404 );
	nocache_headers();
	blik_render( '404' );
}
