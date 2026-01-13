<?php
/**
 * Deltra Child Theme Functions
 *
 * @package deltra-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Define child theme constants
define( 'DELTRA_CHILD_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'DELTRA_CHILD_DIR', get_stylesheet_directory() );
define( 'DELTRA_CHILD_URI', get_stylesheet_directory_uri() );
define( 'DELTRA_PARENT_VERSION', wp_get_theme()->parent()->get( 'Version' ) );
define( 'DELTRA_PARENT_DIR', get_template_directory() );
define( 'DELTRA_PARENT_URI', get_template_directory_uri() );

/**
 * Enqueue parent and child theme styles.
 *
 * @return void
 */
function deltra_child_enqueue_styles() {
	// Enqueue parent theme stylesheet
	wp_enqueue_style(
		'deltra-parent-style',
		DELTRA_PARENT_URI . '/style.css',
		array(),
		DELTRA_PARENT_VERSION,
		'all'
	);

	// Enqueue child theme stylesheet
	wp_enqueue_style(
		'deltra-child-style',
		get_stylesheet_uri(),
		array( 'deltra-parent-style' ),
		DELTRA_CHILD_VERSION,
		'all'
	);
}
add_action( 'wp_enqueue_scripts', 'deltra_child_enqueue_styles' );
