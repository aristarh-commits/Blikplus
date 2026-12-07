<?php
/* Страница: свой вид из site/ или обычная страница с содержимым из редактора */
defined( 'ABSPATH' ) || exit;
$blik_view = blik_view_of_post( get_queried_object_id() );
blik_render( $blik_view ? $blik_view : '_plain' );
