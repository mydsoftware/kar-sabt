<?php
/**
 * Decides whether a field in an element's settings window still holds its default.
 *
 * The answer drives the dot on an options section, and later its reset. It lives in
 * its own class rather than inside aviaShortcodeTemplate so it can be tested without
 * WordPress - it is pure string work - and so its browser twin in
 * assets/js/avia-modal-defaults.js has one obvious counterpart to stay in step with.
 *
 * @since 8.2
 */
if( ! defined( 'ABSPATH' ) )	{	exit;	}		// Don't load directly

if( ! class_exists( 'Avia_Default_Comparator', false ) )
{
	class Avia_Default_Comparator
	{
		/**
		 * Link picker values that mean "nothing picked". The widget writes its bare protocol
		 * placeholder rather than the empty string the element config declares.
		 *
		 * @since 8.2
		 * @var string[]
		 */
		const LINK_EMPTY = array( 'manually,', 'manually,http://', 'manually,https://' );

		/**
		 * Whitespace trimmed from both ends before comparing: ASCII whitespace and the no-break
		 * space. Spelled out rather than left to trim() or \s, because PHP and javascript each
		 * have their own idea of whitespace and the two sides of the comparison must agree -
		 * javascript's twin uses the same class (avia-modal-defaults.js).
		 *
		 * @since 8.2
		 * @var string
		 */
		const TRIM_PATTERN = '/^[\t\n\x0B\f\r \x{00A0}]+|[\t\n\x0B\f\r \x{00A0}]+$/u';

		/**
		 * Whether a saved field value differs from what a freshly inserted element carries.
		 *
		 * The interesting part is not the comparison but the per type normalising: several
		 * widgets write a value back in a shape their config default never has, and comparing
		 * those raw would mark an untouched element as changed.
		 *
		 * @since 8.2
		 * @param string $value			value read back out of the saved shortcode
		 * @param string $default		the element default for this field
		 * @param string $type			field type, e.g. 'multi_input'
		 * @return boolean
		 */
		static public function differs( $value, $default, $type )
		{
			if( 'tiny_mce' == $type )
			{
				return self::rich_text( $value ) !== self::rich_text( $default );
			}

			$value = self::normalise( $value );
			$default = self::normalise( $default );

			if( $value === $default )
			{
				return false;
			}

			switch( $type )
			{
				case 'checkbox':
					return self::checkbox_differs( $value, $default );

				case 'multi_input':
					return self::multi_input_differs( $value, $default );

				case 'linkpicker':
					return self::linkpicker_differs( $value, $default );
			}

			return true;
		}

		/**
		 * Brings a value into the form both sides compare: entities decoded, ends trimmed.
		 *
		 * Values read back out of a saved shortcode arrive entity-encoded (the extraction runs
		 * htmlentities over every attribute), while defaults come raw from the element config -
		 * so without decoding an umlaut, an ampersand or a quote counts as a change on the server
		 * although the browser, which reads decoded form values, sees none.
		 *
		 * @since 8.2
		 * @param mixed $text
		 * @return string
		 */
		static public function normalise( $text )
		{
			return self::trim_text( html_entity_decode( (string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		}

		/**
		 * Brings rich text into a form in which markup that means the same compares equal.
		 *
		 * The visual editor hands back its content with paragraphs, line breaks and spaces
		 * spelled differently from the plain text an element config declares, and differently
		 * again after a round trip through the editor. Only those spellings are unified; every
		 * other entity stays as it is - '&lt;b&gt;' is text, '<b>' is markup. The browser
		 * twin applies the same rules in the same order (avia-modal-defaults.js).
		 *
		 * Content is not entity-encoded on extraction - only attributes are - so rich text does
		 * not go through normalise().
		 *
		 * @since 8.2
		 * @param mixed $text
		 * @return string
		 */
		static public function rich_text( $text )
		{
			$text = str_replace( array( "\r\n", "\r" ), "\n", (string) $text );
			$text = str_ireplace( array( '<p>', '</p>' ), array( '', "\n\n" ), $text );
			$text = preg_replace( '/<br\s*\/?>\n?/i', "\n", $text );
			$text = str_replace( array( '&nbsp;', "\xC2\xA0", '&amp;' ), array( ' ', ' ', '&' ), $text );
			$text = preg_replace( '/[ \t]+/', ' ', $text );
			$text = preg_replace( '/[ \t]*\n[ \t]*/', "\n", $text );
			$text = preg_replace( '/\n{3,}/', "\n\n", $text );

			return self::trim_text( $text );
		}

		/**
		 * Trims ASCII whitespace and the no-break space from both ends (see TRIM_PATTERN).
		 *
		 * @since 8.2
		 * @param string $text
		 * @return string
		 */
		static public function trim_text( $text )
		{
			return (string) preg_replace( self::TRIM_PATTERN, '', (string) $text );
		}

		/**
		 * What a select actually shows for a value - and so what the window saves: the option
		 * matching the value, otherwise the first option. A select cannot display a value it
		 * has no option for, so the browser falls back to the first.
		 *
		 * Matches the way the select renderer does (aviaModalElements::create_select_option):
		 * loosely, so '1.10' shows option 1.1, and the last match wins, as it does in the
		 * browser when several options carry "selected". A select rendered 'with_first' starts
		 * with an extra empty option.
		 *
		 * Option lists built at render time (posts, menus, sidebars) arrive as a string key
		 * instead of an array and are left alone.
		 *
		 * @since 8.2
		 * @param mixed $value
		 * @param array|string $options		the field's 'subtype': label => value, optionally grouped
		 * @param boolean $with_first
		 * @return string
		 */
		static public function rendered_select_value( $value, $options, $with_first = false )
		{
			$values = is_array( $options ) ? self::option_values( $options ) : array();

			if( empty( $values ) )
			{
				return (string) $value;
			}

			if( $with_first )
			{
				array_unshift( $values, '' );
			}

			$shown = $values[0];

			foreach( $values as $option )
			{
				//	loose on purpose - see above
				if( $value == $option )
				{
					$shown = $option;
				}
			}

			return (string) $shown;
		}

		/**
		 * The values of a select's options in display order, option groups flattened, types
		 * kept (the renderer compares them loosely).
		 *
		 * @since 8.2
		 * @param array $options
		 * @return array
		 */
		static public function option_values( array $options )
		{
			$values = array();

			foreach( $options as $value )
			{
				if( is_array( $value ) )
				{
					$values = array_merge( $values, self::option_values( $value ) );
					continue;
				}

				$values[] = $value;
			}

			return $values;
		}

		/**
		 * A checked box saves its own field name, whatever its default says ('true', 'yes',
		 * 'active'), and an unchecked one saves nothing. So the only thing that can be compared
		 * is whether each side is on: empty or not. '0' counts as on - the renderer checks the box
		 * for any non-empty default.
		 *
		 * @since 8.2
		 * @param string $value			normalised saved value
		 * @param string $default		normalised default
		 * @return boolean
		 */
		static protected function checkbox_differs( $value, $default )
		{
			return ( '' === $value ) !== ( '' === $default );
		}

		/**
		 * One default stands for every sub value and is written back joined, so an untouched
		 * '0px' arrives as '0px,0px,0px,0px' and an untouched '' arrives as ',,,'. Unchanged
		 * means every part matches the default. A default that already contains a comma cannot
		 * be expanded this way and counts as changed once the plain comparison has failed.
		 *
		 * @since 8.2
		 * @param string $value			trimmed saved value
		 * @param string $default		trimmed default
		 * @return boolean
		 */
		static protected function multi_input_differs( $value, $default )
		{
			if( false !== strpos( $default, ',' ) )
			{
				return true;
			}

			foreach( explode( ',', $value ) as $part )
			{
				if( self::trim_text( $part ) !== $default )
				{
					return true;
				}
			}

			return false;
		}

		/**
		 * An empty default is matched by the link picker's "nothing picked" placeholders.
		 *
		 * @since 8.2
		 * @param string $value			trimmed saved value
		 * @param string $default		trimmed default
		 * @return boolean
		 */
		static protected function linkpicker_differs( $value, $default )
		{
			return ! ( '' === $default && in_array( $value, self::LINK_EMPTY, true ) );
		}
	}
}
