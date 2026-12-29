<?php
/**
 * The plain rules behind Enfold's handling of markup from writers WordPress does not trust with raw
 * HTML (see Avia_Content_Trust): which wrapper tags are refused, which attributes carry script, what
 * a saved template may be called, and how a value is made safe inside an HTML attribute.
 *
 * Only decisions live here - strings in, strings or booleans out - so the rules are tested without
 * WordPress. Everything that needs WordPress (its HTML filter, capabilities, posts) is in
 * Avia_Content_Trust.
 *
 * @since 8.3.1
 */
if( ! defined( 'ABSPATH' ) )	{	exit;	}		// Don't load directly

if( ! class_exists( 'Avia_Html_Policy', false ) )
{
	class Avia_Html_Policy
	{
		/**
		 * Wrapper tags refused for untrusted content even on pages stored before the fix. They wrap
		 * nothing (they are void elements), so no legitimate Code Block uses them, and each one can
		 * take over the page: <base> redirects every relative link and script, <meta> can redirect
		 * the visitor, <link> pulls in foreign resources.
		 *
		 * @since 8.3.1
		 * @var string[]
		 */
		const DISPLAY_BLOCKED_WRAPPERS = array( 'base', 'link', 'meta' );

		/**
		 * The rule the "Save Entry As Template" dialog has always applied in the browser
		 * (avia-template-saving.js): letters, digits, space, dash and underscore, 3 to 40 characters.
		 *
		 * @since 8.3.1
		 * @var string
		 */
		const TEMPLATE_NAME_PATTERN = '/^[a-zA-Z0-9_ -]{3,40}\z/';

		/**
		 * A syntactically valid HTML or custom element name: "div", "h2", "my-widget".
		 *
		 * @since 8.3.1
		 * @param string $tag
		 * @return boolean
		 */
		static public function is_tag_name( $tag )
		{
			return is_string( $tag ) && 1 === preg_match( '/^[a-z][a-z0-9]*(-[a-z0-9]+)*\z/i', $tag );
		}

		/**
		 * A custom element (web component) - its name must contain a hyphen.
		 *
		 * @since 8.3.1
		 * @param string $tag
		 * @return boolean
		 */
		static public function is_custom_element( $tag )
		{
			return self::is_tag_name( $tag ) && false !== strpos( $tag, '-' );
		}

		/**
		 * Wrapper tags refused for untrusted content at display time.
		 *
		 * @since 8.3.1
		 * @param string $tag
		 * @return boolean
		 */
		static public function is_display_blocked_wrapper( $tag )
		{
			return in_array( strtolower( trim( (string) $tag ) ), self::DISPLAY_BLOCKED_WRAPPERS, true );
		}

		/**
		 * Attributes that run script on their own: every on* event handler, and srcdoc (a whole
		 * HTML document inside an iframe attribute). Case does not matter to the browser, so it
		 * does not matter here.
		 *
		 * @since 8.3.1
		 * @param string $name
		 * @return boolean
		 */
		static public function is_script_attribute( $name )
		{
			$name = strtolower( trim( (string) $name ) );

			return 0 === strpos( $name, 'on' ) || 'srcdoc' === $name;
		}

		/**
		 * Inline styles that can run script in old browsers (expression()) or load a script URL.
		 * The value is expected with entities already decoded.
		 *
		 * @since 8.3.1
		 * @param string $style
		 * @return boolean
		 */
		static public function is_unsafe_style( $style )
		{
			$compact = strtolower( preg_replace( '/[\s\\\\]+/', '', (string) $style ) );

			return false !== strpos( $compact, 'expression(' ) || false !== strpos( $compact, 'javascript:' ) || false !== strpos( $compact, 'vbscript:' );
		}

		/**
		 * Does a new template name follow the save dialog's rule?
		 *
		 * @since 8.3.1
		 * @param string $name
		 * @return boolean
		 */
		static public function is_valid_template_name( $name )
		{
			return is_string( $name ) && 1 === preg_match( self::TEMPLATE_NAME_PATTERN, $name );
		}

		/**
		 * A template name from an import file, made to follow the rule instead of being dropped:
		 * every other character becomes a dash. Length is left alone - shortening could make two
		 * imported templates collide.
		 *
		 * @since 8.3.1
		 * @param string $name
		 * @return string
		 */
		static public function importable_template_name( $name )
		{
			return preg_replace( '/[^a-zA-Z0-9_ -]/', '-', (string) $name );
		}

		/**
		 * Could this value carry markup? Values without "<" or "&" are plain text and are left
		 * alone, so addresses with "&t=30" or "5 & up" are not touched by an HTML filter.
		 *
		 * @since 8.3.1
		 * @param string $value
		 * @return boolean
		 */
		static public function may_contain_markup( $value )
		{
			return false !== strpbrk( (string) $value, '<&' );
		}

		/**
		 * Make text safe inside any HTML attribute without changing what a reader sees: the four
		 * characters that can end an attribute or open a tag become entities, which the browser
		 * turns back into the same characters on screen.
		 *
		 * @since 8.3.1
		 * @param string $value
		 * @return string
		 */
		static public function encode_attribute_breakers( $value )
		{
			return str_replace( array( "'", '"', '<', '>' ), array( '&#039;', '&quot;', '&lt;', '&gt;' ), (string) $value );
		}

		/**
		 * Make an address safe inside a quoted shortcode or HTML attribute: quotes, angle brackets
		 * and whitespace become their percent encoding, which is what a browser sends anyway.
		 *
		 * @since 8.3.1
		 * @param string $url
		 * @return string
		 */
		static public function encode_url_breakers( $url )
		{
			return preg_replace_callback( '/[\'"<>\s\[\]]/', function( $m )
			{
				return rawurlencode( $m[0] );
			}, (string) $url );
		}
	}
}
