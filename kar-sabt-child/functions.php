<?php
/**
 * Kar-Sabt child theme bootstrap.
 *
 * @package MYD_KarSabt_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'MYD_KARSABT_CHILD_VERSION' ) ) {
	define( 'MYD_KARSABT_CHILD_VERSION', '0.1.0' );
}

/**
 * Load product presentation assets after the parent theme styles.
 *
 * @return void
 */
function myd_karsabt_child_enqueue_assets() {
	$directory = get_stylesheet_directory();
	$uri       = get_stylesheet_directory_uri();

	$site_css = $directory . '/assets/css/site.css';

	if ( is_readable( $site_css ) ) {
		wp_enqueue_style(
			'myd-karsabt-child-site',
			$uri . '/assets/css/site.css',
			array(),
			(string) filemtime( $site_css ),
			'all'
		);
	}

	if ( is_rtl() ) {
		$rtl_css = $directory . '/assets/css/rtl.css';

		if ( is_readable( $rtl_css ) ) {
			wp_enqueue_style(
				'myd-karsabt-child-rtl',
				$uri . '/assets/css/rtl.css',
				array( 'myd-karsabt-child-site' ),
				(string) filemtime( $rtl_css ),
				'all'
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'myd_karsabt_child_enqueue_assets', 110 );
