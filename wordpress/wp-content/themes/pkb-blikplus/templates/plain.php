<?php
/* Обычная страница, созданная в админке: шапка и подвал сайта, заголовок и содержимое из редактора */
defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<?php blik_part( 'head' ); ?>
</head>
<body data-page="page">
<?php wp_body_open(); ?>
<?php blik_part( 'header' ); ?>
<main id="main">
	<section class="phero" aria-labelledby="pg-t">
		<nav class="crumbs" aria-label="Хлебные крошки" data-in="fade"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Главная</a><svg class="spark" aria-hidden="true"><use href="#i-spark"/></svg><span><?php echo esc_html( get_the_title() ); ?></span></nav>
		<h1 class="h1" id="pg-t" data-split><?php echo esc_html( get_the_title() ); ?></h1>
	</section>
	<section class="sec wrap">
		<div class="prose">
			<?php
			while ( have_posts() ) {
				the_post();
				the_content();
			}
			?>
		</div>
	</section>
</main>
<?php blik_part( 'cta' ); ?>
<?php blik_part( 'footer' ); ?>
<?php wp_footer(); ?>
</body>
</html>
