<?php
/**
 * Standalone smoke test for the Kar-Sabt Core plugin bootstrap.
 *
 * Run: php tests/php/test-core-bootstrap.php
 */

define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['kar_sabt_test_hooks'] = array();
$GLOBALS['kar_sabt_loaded_textdomains'] = array();

function add_action( $hook, $callback ) {
	$GLOBALS['kar_sabt_test_hooks'][ $hook ][] = $callback;
}

function plugin_basename( $file ) {
	return 'myd-site-core/' . basename( $file );
}

function load_plugin_textdomain( $domain, $deprecated = false, $path = '' ) {
	$GLOBALS['kar_sabt_loaded_textdomains'][] = array(
		'domain' => $domain,
		'path'   => $path,
	);
	return true;
}

require dirname( __DIR__, 2 ) . '/myd-site-core/myd-site-core.php';

function kar_sabt_assert( $condition, $message ) {
	if ( ! $condition ) {
		fwrite( STDERR, "FAIL: {$message}\n" );
		exit( 1 );
	}
}

kar_sabt_assert( defined( 'KAR_SABT_CORE_VERSION' ), 'Canonical version constant is defined.' );
kar_sabt_assert( '0.1.0' === KAR_SABT_CORE_VERSION, 'Canonical version constant has expected value.' );
kar_sabt_assert( defined( 'KAR_SABT_CORE_FILE' ), 'Canonical plugin file constant is defined.' );
kar_sabt_assert( realpath( __DIR__ . '/../../myd-site-core/myd-site-core.php' ) === realpath( KAR_SABT_CORE_FILE ), 'Canonical plugin file points to the plugin entry file.' );
kar_sabt_assert( defined( 'MYD_SITE_CORE_VERSION' ) && MYD_SITE_CORE_VERSION === KAR_SABT_CORE_VERSION, 'Legacy version alias remains compatible.' );
kar_sabt_assert( defined( 'MYD_SITE_CORE_FILE' ) && MYD_SITE_CORE_FILE === KAR_SABT_CORE_FILE, 'Legacy file alias remains compatible.' );
kar_sabt_assert( class_exists( 'KAR_SABT_Core', false ), 'Bootstrap class is declared.' );
kar_sabt_assert( isset( $GLOBALS['kar_sabt_test_hooks']['plugins_loaded'] ), 'Plugin registers the plugins_loaded hook.' );
kar_sabt_assert( 1 === count( $GLOBALS['kar_sabt_test_hooks']['plugins_loaded'] ), 'Plugin registers exactly one textdomain callback.' );

call_user_func( $GLOBALS['kar_sabt_test_hooks']['plugins_loaded'][0] );

kar_sabt_assert( 1 === count( $GLOBALS['kar_sabt_loaded_textdomains'] ), 'Textdomain callback executes.' );
$loaded = $GLOBALS['kar_sabt_loaded_textdomains'][0];
kar_sabt_assert( 'kar-sabt-core' === $loaded['domain'], 'Expected textdomain is loaded.' );
kar_sabt_assert( 'myd-site-core/languages' === $loaded['path'], 'Textdomain path is derived from the plugin basename.' );

echo "Kar-Sabt Core bootstrap smoke test: PASS\n";
