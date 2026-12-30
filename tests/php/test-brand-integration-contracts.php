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

$events_css = kar_sabt_read( 'config-events-calendar/event-mod.css' );
$events_min_css = kar_sabt_read( 'config-events-calendar/event-mod.min.css' );
kar_sabt_assert( strpos( $events_css, 'tribe-theme-kar-sabt' ) !== false, 'Events Calendar readable CSS uses the Kar-Sabt theme class' );
kar_sabt_assert( strpos( $events_min_css, 'tribe-theme-kar-sabt' ) !== false, 'Events Calendar minified CSS uses the Kar-Sabt theme class' );

echo "All Kar-Sabt static integration-contract checks passed.\n";
