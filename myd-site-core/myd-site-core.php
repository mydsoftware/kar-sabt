<?php
/**
 * Plugin Name: Kar-Sabt Core
 * Description: هسته قابلیت‌های مستقل از قالب برای پلتفرم کارثبت.
 * Version: 0.1.0
 * Requires PHP: 7.4
 * Author: MYD Software
 * Text Domain: kar-sabt-core
 * Domain Path: /languages
 *
 * @package KAR_SABT_Core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * Canonical constants use the Kar-Sabt prefix. Keep the former MYD_SITE
 * constants as aliases so existing integrations do not break.
 */
if ( ! defined( 'KAR_SABT_CORE_VERSION' ) ) {
	define(
		'KAR_SABT_CORE_VERSION',
		defined( 'MYD_SITE_CORE_VERSION' ) ? MYD_SITE_CORE_VERSION : '0.1.0'
	);
}

if ( ! defined( 'KAR_SABT_CORE_FILE' ) ) {
	define(
		'KAR_SABT_CORE_FILE',
		defined( 'MYD_SITE_CORE_FILE' ) ? MYD_SITE_CORE_FILE : __FILE__
	);
}

if ( ! defined( 'MYD_SITE_CORE_VERSION' ) ) {
	define( 'MYD_SITE_CORE_VERSION', KAR_SABT_CORE_VERSION );
}

if ( ! defined( 'MYD_SITE_CORE_FILE' ) ) {
	define( 'MYD_SITE_CORE_FILE', KAR_SABT_CORE_FILE );
}

/**
 * Plugin bootstrap.
 *
 * Keep business rules and content types here rather than in the parent theme.
 */
final class KAR_SABT_Core {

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
			'kar-sabt-core',
			false,
			dirname( plugin_basename( KAR_SABT_CORE_FILE ) ) . '/languages'
		);
	}
}

KAR_SABT_Core::init();
