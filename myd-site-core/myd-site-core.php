<?php
/**
 * Plugin Name: MYD Site Core
 * Plugin URI: https://github.com/mydsoftware/enfold
 * Description: هسته قابلیت‌های مستقل از قالب برای پروژه MYD.
 * Version: 0.1.0
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Author: MYD Software
 * Text Domain: myd-site-core
 * Domain Path: /languages
 *
 * @package MYD_Site_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'MYD_SITE_CORE_VERSION' ) ) {
	define( 'MYD_SITE_CORE_VERSION', '0.1.0' );
}

if ( ! defined( 'MYD_SITE_CORE_FILE' ) ) {
	define( 'MYD_SITE_CORE_FILE', __FILE__ );
}

/**
 * Plugin bootstrap.
 *
 * Keep business rules and content types here rather than in the parent theme.
 */
final class MYD_Site_Core {

	/**
	 * Register plugin initialization hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'plugins_loaded', array( __CLASS__, 'load_textdomain' ) );
	}

	/**
	 * Load translations.
	 *
	 * @return void
	 */
	public static function load_textdomain() {
		load_plugin_textdomain(
			'myd-site-core',
			false,
			dirname( plugin_basename( MYD_SITE_CORE_FILE ) ) . '/languages'
		);
	}
}

MYD_Site_Core::init();
