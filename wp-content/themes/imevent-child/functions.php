<?php
/**
 * Setup imevent Child Theme's textdomain.
 *
 * Declare textdomain for this child theme.
 * Translations can be filed in the /languages/ directory.
 */
function imevent_child_theme_setup() {
	load_child_theme_textdomain( 'imevent-child', get_stylesheet_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'imevent_child_theme_setup' );


add_action( 'wp_enqueue_scripts', 'imevent_child_scripts', 11);
function imevent_child_scripts() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri(). '/style.css' );
}



