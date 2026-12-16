<?php
/**
 * Plugin Name: ПКБ БЛИК+ — управление сайтом
 * Description: Настройки, заявки, проекты, вакансии, тексты страниц, SEO и защита сайта ПКБ БЛИК+. Устройство — wordpress/ARCHITECTURE.md, §4.
 * Version:     1.0.0
 * Author:      ПКБ БЛИК+
 * Requires PHP: 8.3
 *
 * Загрузчик: подключает файлы плагина из папки pkb-blikplus/ по порядку.
 */

defined( 'ABSPATH' ) || exit;

define( 'BLIK_PLUGIN_VERSION', '1.0.0' );
define( 'BLIK_PLUGIN_DIR', __DIR__ . '/pkb-blikplus/' );
define( 'BLIK_PLUGIN_URL', WPMU_PLUGIN_URL . '/pkb-blikplus/' );

foreach (
	array(
		'helpers',        // настройки, телефон, группы, blik_kses, blik_typograph
		'settings',       // меню «ПКБ БЛИК+», страница «Настройки»
		'tracking',       // Яндекс Метрика, свой код в head и body
		'mail',           // SMTP и отправитель писем
		'leads',          // заявки: тип записи и приём с сайта
		'leads-notify',   // заявки: письмо, Telegram, webhook
		'leads-admin',    // заявки: список, карточка, CSV, виджет
		'leads-privacy',  // заявки: срок хранения, экспорт и удаление данных
		'content',        // проекты и вакансии
		'journal',        // журнал: записи о жизни компании
		'comments',       // записи и комментарии выключены
		'fields-admin',   // «Тексты страницы» и «Общие блоки»
		'fields-report',  // «Что заполнить» и счётчик заглушек
		'seo',            // заголовки, описания, Open Graph, карта сайта
		'security',       // защита и экран входа
		'dashboard',      // консоль и порядок меню
		'setup',          // команда wp blik setup
	) as $blik_file
) {
	require_once BLIK_PLUGIN_DIR . $blik_file . '.php';
}
unset( $blik_file );
