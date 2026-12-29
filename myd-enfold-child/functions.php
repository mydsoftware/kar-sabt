<?php
/**
 * MYD Enfold Child Theme bootstrap.
 *
 * @package MYD_Enfold_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'MYD_ENFOLD_CHILD_VERSION' ) ) {
	define( 'MYD_ENFOLD_CHILD_VERSION', '0.1.0' );
}

/**
 * Load MYD presentation assets after Enfold frontend styles.
 *
 * Enfold registers the avia-style handle for the active child stylesheet.
 * The additional files are deliberately isolated from the parent theme.
 *
 * @return void
 */
function myd_enfold_child_enqueue_assets() {
	$directory = get_stylesheet_directory();
	$uri       = get_stylesheet_directory_uri();

	$site_css = $directory . '/assets/css/site.css';

	if ( is_readable( $site_css ) ) {
		wp_enqueue_style(
			'myd-enfold-child-site',
			$uri . '/assets/css/site.css',
			array( 'avia-style', 'avia-layout', 'avia-scs' ),
			(string) filemtime( $site_css ),
			'all'
		);
	}

	if ( is_rtl() ) {
		$rtl_css = $directory . '/assets/css/rtl.css';

		if ( is_readable( $rtl_css ) ) {
			wp_enqueue_style(
				'myd-enfold-child-rtl',
				$uri . '/assets/css/rtl.css',
				array( 'myd-enfold-child-site' ),
				(string) filemtime( $rtl_css ),
				'all'
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'myd_enfold_child_enqueue_assets', 110 );
