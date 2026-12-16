<?php
/* Запись журнала: сцена первого экрана по мете _blik_scene (метка wp:part journal-scene в site/journal/<slug>.html) */
defined( 'ABSPATH' ) || exit;
blik_journal_scene_html( (int) get_queried_object_id() );
