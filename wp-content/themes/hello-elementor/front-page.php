<?php
/**
 * Front page template.
 *
 * Uses the standard Hello Elementor header/footer pipeline so
 * theme (or Elementor Theme Builder) header and footer render correctly.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header();

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'single' ) ) {
	get_template_part( 'template-parts/single' );
}

get_footer();
