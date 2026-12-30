<?php
/**
 * Static integration-contract checks for Kar-Sabt branding changes.
 *
 * These checks do not replace a real WordPress/plugin runtime test.
 */

$root = dirname( __DIR__, 2 );

function kar_sabt_assert( $condition, $message )
{
	if ( ! $condition )
	{
		fwrite( STDERR, "FAIL: {$message}\n" );
		exit( 1 );
	}

	echo "PASS: {$message}\n";
}

function kar_sabt_read( $relative_path )
{
	$path = dirname( __DIR__, 2 ) . '/' . $relative_path;
	kar_sabt_assert( is_readable( $path ), "Readable file: {$relative_path}" );
	return file_get_contents( $path );
}

$font_dir = $root . '/config-templatebuilder/avia-template-builder/assets/fonts/entypo-fontello-karsabt';
foreach ( array( 'entypo-fontello-karsabt.woff2', 'entypo-fontello-karsabt.woff', 'entypo-fontello-karsabt.ttf', 'entypo-fontello-karsabt.eot' ) as $font_file )
{
	kar_sabt_assert( is_readable( $font_dir . '/' . $font_file ), "Kar-Sabt font asset exists: {$font_file}" );
}


$admin_pages = kar_sabt_read( 'framework/php/class-adminpages.php' );
kar_sabt_assert( strpos( $admin_pages, 'b7677bae843960b2c0cf3b152f0c' ) === false, 'Undefined obfuscated callback removed from admin bootstrap' );

$builder = kar_sabt_read( 'config-templatebuilder/avia-template-builder/php/class-template-builder.php' );
kar_sabt_assert( strpos( $builder, 'entypo-fontello-karsabt' ) !== false, 'Template Builder references the Kar-Sabt font family' );

$cookiebot = kar_sabt_read( 'config-cookiebot/class-avia-cookiebot.php' );
kar_sabt_assert( strpos( $cookiebot, 'namespace karsabt\\Cookiebot;' ) !== false, 'Cookiebot integration uses the Kar-Sabt namespace' );
kar_sabt_assert( strpos( $cookiebot, 'class Avia_Cookiebot' ) !== false, 'Cookiebot Avia class identifier remains compatible' );

$theme_loader = kar_sabt_read( 'functions.php' );
kar_sabt_assert( strpos( $theme_loader, "current_theme_supports('avia_include_cookiebot')" ) !== false, 'Cookiebot integration remains opt-in through the existing Avia theme-support contract' );
kar_sabt_assert( strpos( $theme_loader, "config-cookiebot/class-avia-cookiebot.php" ) !== false, 'Theme loader includes the Cookiebot integration file' );

$gutenberg = kar_sabt_read( 'config-gutenberg/class-avia-gutenberg.php' );
kar_sabt_assert( strpos( $gutenberg, 'is_readable( $custom_block_script ) && is_readable( $custom_block_style )' ) !== false, 'Gutenberg custom block registration is guarded against missing assets' );
kar_sabt_assert( strpos( $gutenberg, "'enfold/custom-text-block'" ) !== false, 'Legacy Gutenberg block name remains intact pending a real migration' );

$layer_slider = kar_sabt_read( 'config-layerslider/config.php' );
kar_sabt_assert( strpos( $layer_slider, "LS_Config::forceSettings( 'Kar-Sabt'" ) !== false, 'LayerSlider forced-settings attribution uses Kar-Sabt' );

$layer_slider_config = kar_sabt_read( 'config-layerslider/LayerSlider/assets/classes/class.ls.config.php' );
kar_sabt_assert( strpos( $layer_slider_config, 'self::$forcedBy[ $key ] = $name;' ) !== false, 'LayerSlider theme label is used as forced-settings attribution, not as an option key' );



$layer_slider = kar_sabt_read( 'config-layerslider/config.php' );
kar_sabt_assert( strpos( $layer_slider, "LS_Config::forceSettings( 'Kar-Sabt'" ) !== false, 'LayerSlider receives the Kar-Sabt theme identity' );

$font_dir = dirname( __DIR__, 2 ) . '/config-templatebuilder/avia-template-builder/assets/fonts/entypo-fontello-karsabt';
foreach( array( 'entypo-fontello-karsabt.woff2', 'entypo-fontello-karsabt.woff', 'entypo-fontello-karsabt.ttf', 'entypo-fontello-karsabt.eot' ) as $font_file )
{
	kar_sabt_assert( file_exists( $font_dir . '/' . $font_file ), 'Kar-Sabt font asset exists: ' . $font_file );
}

$events_config = kar_sabt_read( 'config-events-calendar/config.php' );
kar_sabt_assert( strpos( $events_config, 'function karsabt_events_calendar_theme_classes' ) !== false, 'Events Calendar theme class compatibility helper exists' );
kar_sabt_assert( strpos( $events_config, "add_filter( 'body_class', 'karsabt_events_calendar_body_class_filter'" ) !== false, 'Events Calendar theme body class filter is registered' );

$events_css = kar_sabt_read( 'config-events-calendar/event-mod.css' );
$events_min_css = kar_sabt_read( 'config-events-calendar/event-mod.min.css' );
kar_sabt_assert( strpos( $events_css, 'tribe-theme-kar-sabt' ) !== false, 'Events Calendar readable CSS uses the Kar-Sabt theme class' );
kar_sabt_assert( strpos( $events_min_css, 'tribe-theme-kar-sabt' ) !== false, 'Events Calendar minified CSS uses the Kar-Sabt theme class' );
kar_sabt_assert( strpos( $events_css, 'tribe-theme-parent-kar-sabt' ) !== false, 'Events Calendar CSS supports Kar-Sabt child themes' );

$dynamic_css = kar_sabt_read( 'css/dynamic-css.php' );
kar_sabt_assert( strpos( $dynamic_css, '\\karsabt\\styling\\Responsive_Typo()' ) !== false, 'Dynamic CSS calls the migrated responsive typography namespace' );
kar_sabt_assert( strpos( $dynamic_css, '--karsabt-' ) !== false && strpos( $dynamic_css, '--enfold-' ) !== false, 'Dynamic CSS emits Kar-Sabt variables with legacy custom-property aliases' );

$product_image = kar_sabt_read( 'shortcodes/spiderfly-woocommerce/product_image.php' );
kar_sabt_assert( strpos( $product_image, 'get_template_directory_uri()' ) !== false, 'Sale badge image URL follows the active parent theme directory' );
kar_sabt_assert( strpos( $product_image, '/wp-content/themes/enfold/' ) === false, 'Sale badge image URL has no hard-coded legacy theme path' );

echo "All Kar-Sabt static integration-contract checks passed.\n";
