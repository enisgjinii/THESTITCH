<?php
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="site-wrap">
	<header class="site-header">
		<h1 class="site-title"><?php bloginfo( 'name' ); ?></h1>
	</header>

	<main class="site-content">
		<?php
		if ( have_posts() ) {
			while ( have_posts() ) {
				the_post();
				the_content();
			}
		}
		?>
	</main>

	<footer class="site-footer">
		<?php bloginfo( 'name' ); ?>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
