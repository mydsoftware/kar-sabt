<?php
/**
 * Which language a site runs in and which plugins it has switched on - sent along with the
 * news check so news about plugin compatibility can later reach the sites it concerns.
 *
 * Kept free of WordPress calls so it can be tested: aviaNews gathers the raw values, this
 * class only shapes them.
 *
 * Plugins travel as slugs plus the plugin's name, no version. The slug is the plugin's
 * folder - the same name wordpress.org uses - and the name is what makes a premium or a
 * custom plugin recognisable, which no lookup table on our side could.
 *
 * @since 8.3.1
 */
namespace enfold\news;

if( ! defined( 'ABSPATH' ) ) { exit; }		// Exit if accessed directly

if( ! class_exists( __NAMESPACE__ . '\aviaNewsSiteProfile', false ) )
{
	class aviaNewsSiteProfile
	{
		/**
		 * At most this many plugins are listed - the total is sent separately
		 *
		 * @since 8.3.1
		 * @var int
		 */
		const MAX_PLUGINS = 150;

		/**
		 * Upper bound for the encoded header. Well below the 8 KB per header that Apache and
		 * most proxies accept, since the same request carries other headers too.
		 *
		 * @since 8.3.1
		 * @var int
		 */
		const MAX_BYTES = 6000;

		/**
		 * Plugin names are cut to this many characters
		 *
		 * @since 8.3.1
		 * @var int
		 */
		const MAX_NAME = 60;

		/**
		 * The X-Enfold-Plugins header value: base64 of {"n": total, "p": [[slug, name], ...]}.
		 *
		 * Base64 because names are free text in any script, and a comma, a line break or a
		 * non-ascii byte in a raw header is the kind of thing a proxy mangles or refuses.
		 *
		 * @since 8.3.1
		 * @param array $files				active plugin files, e.g. 'woocommerce/woocommerce.php'
		 * @param array $names				file => plugin name, where known
		 * @return string
		 */
		static public function plugins_header( array $files, array $names )
		{
			$list = array();

			foreach( $files as $file )
			{
				$slug = is_string( $file ) ? self::slug( $file ) : '';

				if( '' !== $slug )
				{
					$name = isset( $names[ $file ] ) && is_string( $names[ $file ] ) ? $names[ $file ] : '';
					$list[ $slug ] = array( $slug, self::short_name( $name ) );
				}
			}

			ksort( $list, SORT_STRING );

			$total = count( $list );
			$list = array_slice( array_values( $list ), 0, self::MAX_PLUGINS );

			do
			{
				$header = base64_encode( (string) wp_json_encode( array( 'n' => $total, 'p' => $list ) ) );
				array_pop( $list );
			}
			while( strlen( $header ) > self::MAX_BYTES && ! empty( $list ) );

			return $header;
		}

		/**
		 * 'woocommerce/woocommerce.php' => 'woocommerce', a single file plugin 'hello.php' => 'hello'
		 *
		 * @since 8.3.1
		 * @param string $file
		 * @return string					'' when it does not look like a plugin file
		 */
		static public function slug( $file )
		{
			$file = str_replace( '\\', '/', trim( $file ) );
			$parts = explode( '/', $file );
			$slug = count( $parts ) > 1 ? $parts[0] : preg_replace( '/\.php$/i', '', $file );
			$slug = strtolower( (string) $slug );

			return preg_match( '/^[a-z0-9][a-z0-9._-]{0,63}$/D', $slug ) ? $slug : '';
		}

		/**
		 * @since 8.3.1
		 * @param string $name
		 * @return string
		 */
		static public function short_name( $name )
		{
			$name = trim( wp_strip_all_tags( $name ) );

			return function_exists( 'mb_substr' ) ? mb_substr( $name, 0, self::MAX_NAME, 'UTF-8' ) : substr( $name, 0, self::MAX_NAME );
		}

		/**
		 * The site language as stored, not as filtered for the current request - multilingual
		 * plugins switch get_locale() per page, which would make one site report a different
		 * language on every check.
		 *
		 * @since 8.3.1
		 * @param string $site_option			WPLANG of the (main) site
		 * @param string $network_option		WPLANG of the network, '' on a single site
		 * @param string $constant				the old WPLANG constant from wp-config.php, if any
		 * @return string
		 */
		static public function locale( $site_option, $network_option = '', $constant = '' )
		{
			foreach( array( $site_option, $network_option, $constant ) as $value )
			{
				if( is_string( $value ) && '' !== trim( $value ) )
				{
					return trim( $value );
				}
			}

			//	WordPress stores nothing for its default language
			return 'en_US';
		}
	}
}
