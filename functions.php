<?php
require_once __DIR__.'/activatezhk/validate-locked.php';
/**
 * Main theme entry file.
 *
 * ATTENTION: Please do not make any changes to this file. Use child theme or plugins to add customizations
 * ========================================================================================================
 *
 * @since 1.0
 * @since 7.0			split into several files in /includes/classes, /includes/config-enfold, /includes/helpers
 */
if (!defined('ABSPATH')) {
	exit;
}    // Exit if accessed directly


global $avia_config;

if (!is_array($avia_config)) {
	$avia_config = [];
}

/*
 * if you run a child theme and don't want to load the default functions.php file
 * set the global var below in you childthemes function.php to true:
 *
 * example:
 *
 * global $avia_config;
 *
 * $avia_config = [];
 * $avia_config['use_child_theme_functions_only'] = true;
 *
 *
 * The default functions.php file will then no longer be loaded. You need to make sure then
 * to include framework and functions that you want to use by yourself.
 *
 * This is only recommended for advanced users
 */
if (isset($avia_config['use_child_theme_functions_only'])) {
	return;
}


/**
 * With WP 5.8 block editor was introduced to widget page. This is not supported by Enfold.
 * Based on https://wordpress.org/plugins/classic-widgets/ we disable this feature.
 *
 * For users who need to use it we updated our widgets but preview is not supported properly.
 *
 * ACTIVATING THIS FEATURE IS NOT SUPPORTED and in trial beta !!
 * =============================================================
 *
 * @since 4.9			started to update widgets to support Block Widget editor - but this is only in trial BETA and preview is not supported properly !!
 */
if (!current_theme_supports('avia_enable_widgets_block_editor')) {
	// Disables the block editor from managing widgets in the Gutenberg plugin.
	add_filter('gutenberg_use_widgets_block_editor', '__return_false');

	// Disables the block editor from managing widgets.
	add_filter('use_widgets_block_editor', '__return_false');
}



/**
 * Load config files
 *
 * @since 7.0
 */
require_once('includes/config-enfold/init-exclude-plugin-configs.php');
require_once('includes/config-enfold/init-base-data.php');
require_once('includes/config-enfold/init-support.php');
require_once('includes/config-enfold/functions-wp-core.php');
require_once('includes/config-enfold/functions-framework.php');
require_once('includes/config-enfold/functions-enqueue.php');
require_once('includes/config-enfold/functions-alb.php');


/*
 * wpml multi site config file
 * needs to be loaded before the framework
 */
if (!current_theme_supports('avia_exclude_wpml')) {
	require_once('config-wpml/config.php');
}

/**
 * layerslider plugin - needs to be loaded before framework because we need to add data to the options array
 *
 * To be backwards compatible we still support  add_theme_support('deactivate_layerslider');
 * This will override the option setting "activation" of the bundled plugin !!
 *
 * @since 4.2.1
 */
require_once('config-layerslider/config.php');


/**
 * Needed by framework options page already - not only in frontend
 */
require_once('includes/classes/class-privacy-class.php'); 			// holds privacy managment shortcodes and functions


/**
 *	AVIA FRAMEWORK by Kriesi
 *  ========================
 *
 * this include calls a file that automatically includes all the files within the folder framework and therefore makes
 * all functions and classes available for later use
 */
/**
 * Must be included BEFORE the framework, not with the other admin includes further down.
 *
 * The framework builds the theme option arrays while this next file loads, so anything
 * that wants to add options has to have registered its filter by now - the same reason
 * config-layerslider/config.php is included above. By admin_init it is far too late.
 */
if( is_admin() )
{
	require_once('includes/admin/class-avia-news.php');					// "What's new" panel and install report - backend only
}

require_once 'framework/avia_framework.php';


/**
 * Init object so we can hook and add user defined image sizes
 */
$resp_images = Av_Responsive_Images();

/**
 * Get options and reinit responsive image object
 */
$resp_img_config = array(
	'default_jpeg_quality' => 100,						//	ensure best image quality - use filter avf_responsive_images_defaults to change
	'theme_images' => $avia_config['imgSize'],
	'readableImgSizes' => $avia_config['readableImgSize'],
	'no_lazy_loading_ids' => array()					//	add is's of images for permanently disable lazy loading attribute
);

$resp_images->reinit($resp_img_config);


avia_backend_add_thumbnail_size($avia_config);


if (!isset($content_width)) {
	/**
	 * @used_by ?????
	 */
	$content_width = $avia_config['imgSize']['featured']['width'];
}


/*
 *  load some frontend functions in folder include:
 */
require_once('includes/admin/register-portfolio.php');			// register custom post types for portfolio entries
require_once('includes/admin/register-ai-review.php');			// register custom post types for AI review summaries
require_once('includes/admin/register-widget-area.php');			// register sidebar widgets for the sidebar and footer
require_once('includes/loop-comments.php');						// necessary to display the comments properly
require_once('includes/helpers/helper-template-logic.php'); 		// holds the template logic so the theme knows which templates to use
require_once('includes/classes/class-social-media-icons.php');	// holds some helper functions necessary for twitter and facebook buttons
require_once('includes/helpers/helper-post-format.php'); 			// holds actions and filter necessary for post formats
require_once('includes/helpers/helper-markup.php'); 				// holds the markup logic (schema.org and html5)
require_once('includes/helpers/helper-assets.php'); 				// holds asset managment functions
require_once('includes/helpers/helper-ai-review.php'); 			// AI review summary helper
require_once('includes/helpers/helper-rtl.php');					// comprehensive RTL support (ALB, frontend, admin)
require_once('includes/classes/class-avia-custom-pages.php'); 	// holds management functions for custom pages like 404, maintenance, footer page
require_once('includes/classes/class-responsive-typo.php');		// management for responsive typos in theme options page

if (current_theme_supports('avia_conditionals_for_mega_menu')) {
	require_once('includes/classes/class-conditional-mega-menu.php');  // holds the walker for the responsive mega menu (must be activated by user)
}

require_once('includes/classes/class-responsive-mega-menu.php'); 	// holds the walker for the responsive mega menu

//require_once( 'config-gutenberg/class-avia-gutenberg.php' );		//	gutenberg - might be necessary to move when part of WP core

require_once('config-templatebuilder/config.php');				// Advanced Layout Builder plugin

if (function_exists('Avia_Builder')) {
	//adds the plugin initalization scripts that add styles and functions
	require_once('config-gutenberg/class-avia-gutenberg.php');		//	gutenberg - might be necessary to move when part of WP core
}

if (!current_theme_supports('avia_exclude_bbPress')) {
	require_once('config-bbpress/config.php');					// compatibility with  bbpress forum plugin
}



if (!current_theme_supports('avia_exclude_GFForms')) {
	require_once('config-gravityforms/config.php');				// compatibility with gravityforms plugin
}

if (!current_theme_supports('avia_exclude_wp_accessibility')) {
	require_once('config-wp-accessibility/class-avia-wp-accessibility.php');		//compatibility with "WP Accessibility" plugin
}

require_once('config-woocommerce/class-avia-wc-notices.php');	//the product elements use it even when the WooCommerce layer is switched off

if (!current_theme_supports('avia_exclude_WooCommerce')) {
	require_once('config-woocommerce/woo-loader.php');			//compatibility with woocommerce plugin
}

if (!current_theme_supports('avia_exclude_wpSEO')) {
	require_once('config-wordpress-seo/config.php');				//compatibility with Yoast WordPress SEO plugin
}

if (!current_theme_supports('avia_exclude_rank_math')) {
	require_once('config-rank-math/config.php');				//compatibility with Rank Math SEO plugin
}

if (!current_theme_supports('avia_exclude_menu_exchange')) {
	require_once('config-menu-exchange/config.php');				//compatibility with Zen Menu Logic and Themify_Conditional_Menus plugin
}

if (!current_theme_supports('avia_exclude_relevanssi')) {
	require_once('config-relevanssi/class-avia-relevanssi.php');	//compatibility with relevanssi plugin
}

if (!current_theme_supports('deactivate_tribe_events_calendar')) {
	require_once('config-events-calendar/config.php');			//compatibility with the Events Calendar plugin
}

if (!current_theme_supports('avia_exclude_instagram_feed')) {
	require_once('config-instagram-feed/class-avia-instagram-feed.php');		//compatibility with Smash Balloon Instagram Feed plugin
}

if (!current_theme_supports('avia_exclude_leaflet_map')) {
	require_once('config-leaflet-maps/class-avia-leaflet-maps.php');				//compatibility with Leflet Maps plugin
}

if (!current_theme_supports('avia_exclude_lottie-animations')) {
	require_once('config-lottie-animations/class-avia-lottie-animations.php');	//support for lottie animations
}

if (current_theme_supports('avia_include_cookiebot')) {
	require_once('config-cookiebot/class-avia-cookiebot.php');					//cookiebot support - must be activated by user explicit as only in BETA
}

if (!current_theme_supports('avia_exclude_acf'))			//	support for ACF - Advanced custom fields plugin
{
	require_once('config-acf/class-avia-acf.php');
}

/**
 * Optional "AI Builder" feature module.
 *
 * Loaded only when the self-contained config-ai-builder/ folder is present (child
 * theme first, then parent theme). This is the single seam that lets the module be
 * dropped into the theme without editing the theme again - it ships nothing by
 * default. The module also carries a plugin header, so it can alternatively live in
 * /plugins or /mu-plugins (self-booting and defining AVIA_AI_CONNECTOR_BOOTED to avoid a
 * double load here).
 */
/*
if (!defined('AVIA_AI_CONNECTOR_BOOTED')) {
	$avia_ai_builder_file = get_stylesheet_directory() . '/config-ai-builder/config.php';

	if (!is_readable($avia_ai_builder_file)) {
		$avia_ai_builder_file = get_template_directory() . '/config-ai-builder/config.php';
	}

	if (is_readable($avia_ai_builder_file)) {
		require_once($avia_ai_builder_file);
	}

	unset($avia_ai_builder_file);
}
*/

// if(is_admin())
require_once('includes/admin/class-helper-compat-update.php');			// include helper functions for new versions


/**
 *  register custom functions that are not related to the framework but necessary for the theme to run
 */
require_once('includes/config-enfold/functions-enfold.php');


/**
 * disable loading of file when option is not selected
 */
if (!empty(avia_get_option('old_browser_support'))) {
	require_once('includes/config-enfold/functions-legacy-browser.php');
}

/**
 * Enable Enfold Advanced Layout Builder on the default WooCommerce shop page.
 * Default WooCommerce product listing is then replaced by ALB content (add a Product Grid).
 */
add_theme_support( 'avia_custom_shop_page' );

/**
 * Allow Aparat embed code (script/iframe) in taxonomy descriptions.
 *
 * Blog categories: archive.php echoes term_description() raw on frontend.
 * Product categories: WooCommerce runs wp_kses_post() on output and strips <script>.
 */
add_action( 'admin_init', function() {
	if ( ! current_user_can( 'unfiltered_html' ) ) {
		return;
	}

	remove_filter( 'pre_term_description', 'wp_filter_kses' );
});

/**
 * Allow Enfold Advanced Layout Builder on the default WooCommerce shop page.
 * Without this, both editors are disabled on that page.
 */
add_theme_support( 'avia_custom_shop_page' );

add_action( 'woocommerce_init', function() {
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_taxonomy_archive_description', 11 );
	add_action( 'woocommerce_before_shop_loop', 'enfold_wc_taxonomy_description_with_embeds', 11 );
});

/**
 * Output product taxonomy description without wp_kses_post (same as blog categories).
 */
function enfold_wc_taxonomy_description_with_embeds() {
	if ( ! is_product_taxonomy() || absint( get_query_var( 'paged' ) ) ) {
		return;
	}

	$term = get_queried_object();

	if ( ! $term || empty( $term->description ) ) {
		return;
	}

	$description = apply_filters( 'woocommerce_taxonomy_archive_description_raw', $term->description, $term );

	if ( empty( $description ) ) {
		return;
	}

	echo '<div class="term-description">' . wc_format_content( $description ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

add_action( 'init', function() {
	wp_oembed_add_provider(
		'#https?://(www\.)?aparat\.com/v/.*#i',
		'https://www.aparat.com/oembed',
		true
	);
});

/**
 * Build Aparat iframe HTML for Enfold video element and WordPress oEmbed.
 *
 * @param string $url Aparat video or embed URL.
 * @return string iframe HTML or empty string.
 */
function enfold_get_aparat_embed_html( $url ) {
	if ( preg_match( '#aparat\.com/v/([^/\?&]+)#i', $url, $matches ) ) {
		$hash = $matches[1];
	} elseif ( preg_match( '#aparat\.com/video/video/embed/videohash/([^/\?&]+)#i', $url, $matches ) ) {
		$hash = $matches[1];
	} else {
		return '';
	}

	$response = wp_remote_get(
		add_query_arg(
			array(
				'url'    => 'https://www.aparat.com/v/' . $hash,
				'format' => 'json',
			),
			'https://www.aparat.com/oembed'
		),
		array( 'timeout' => 10 )
	);

	if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
		$data = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( ! empty( $data['html'] ) && false !== stripos( $data['html'], '<iframe' ) ) {
			return $data['html'];
		}
	}

	$embed_url = 'https://www.aparat.com/video/video/embed/videohash/' . rawurlencode( $hash ) . '/vt/frame';

	return sprintf(
		'<iframe width="640" height="360" src="%s" frameborder="0" allowfullscreen="true" webkitallowfullscreen="true" mozallowfullscreen="true"></iframe>',
		esc_url( $embed_url )
	);
}

add_filter( 'pre_oembed_result', function( $result, $url, $args ) {
	if ( null !== $result || false === stripos( $url, 'aparat.com' ) ) {
		return $result;
	}

	$html = enfold_get_aparat_embed_html( $url );

	return $html ? $html : $result;
}, 10, 3 );

/**
 * Enfold ALB video element uses lazy-load JS that can block Aparat embeds.
 * Output the iframe directly on the frontend instead.
 */
add_filter( 'avf_sc_video_output', function( $output, $atts, $content, $shortcodename, $meta, $video_html_raw ) {
	if ( is_admin() || empty( $atts['src'] ) || false === stripos( $atts['src'], 'aparat.com' ) ) {
		return $output;
	}

	$html = ( ! empty( $video_html_raw ) && false !== stripos( $video_html_raw, '<iframe' ) )
		? $video_html_raw
		: enfold_get_aparat_embed_html( $atts['src'] );

	if ( empty( $html ) ) {
		return $output;
	}

	$format       = ! empty( $atts['format'] ) ? $atts['format'] : '16:9';
	$format_class = 'avia-video-' . str_replace( ':', '-', $format );
	$custom_id    = ! empty( $meta['custom_el_id'] ) ? $meta['custom_el_id'] : '';

	return sprintf(
		'<div %1$s class="avia-video %2$s avia-video-aparat avia-video-load-always">%3$s</div>',
		$custom_id,
		esc_attr( $format_class ),
		$html
	);
}, 10, 6 );