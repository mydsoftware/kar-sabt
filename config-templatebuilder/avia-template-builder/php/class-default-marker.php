<?php
/**
 * Marks the fields of an element's settings window that differ from their default.
 *
 * Decides which fields take part, what their default really is, and whether they differ -
 * then leaves the answer on the field ('av_modified', 'av_default') for the renderer to turn
 * into the dot. The comparison itself is Avia_Default_Comparator's job; this class owns the
 * questions around it. Both work on plain arrays and strings, so both are tested without
 * WordPress.
 *
 * @since 8.2
 */
if( ! defined( 'ABSPATH' ) )	{	exit;	}		// Don't load directly

if( ! class_exists( 'Avia_Default_Marker', false ) )
{
	class Avia_Default_Marker
	{
		/**
		 * Field ids that are bookkeeping rather than settings a user changes: the element's
		 * unique id, and the custom element template selectors (comparing those put a dot on
		 * the Customize tab of every element based on a custom element).
		 *
		 * @since 8.2
		 * @var string[]
		 */
		const NEVER_COMPARED_IDS = array( 'av_uid', 'element_template', 'one_element_template', 'select_element_template' );

		/**
		 * Field types whose value only ever changes through javascript bookkeeping.
		 *
		 * @since 8.2
		 * @var string[]
		 */
		const NEVER_COMPARED_TYPES = array( 'hidden' );

		/**
		 * Types whose saved value needs normalising before it can be compared. The browser has
		 * no element config, so it is told the type - only for these, keeping the common case
		 * to a single short attribute.
		 *
		 * @since 8.2
		 * @var string[]
		 */
		const NORMALISED_TYPES = array( 'checkbox', 'multi_input', 'linkpicker', 'tiny_mce' );

		/**
		 * Compare one field and leave the result on it.
		 *
		 * Must run after locked values have been resolved: a locked field shows the template's
		 * value, not its own, so comparing it would mark something the user cannot change.
		 *
		 * @since 8.2
		 * @param array $element		the field, with 'std' already holding the saved value
		 * @param mixed $default		what a freshly inserted element holds in this field
		 */
		static public function mark( array &$element, $default )
		{
			if( ! self::is_comparable( $element, $default ) )
			{
				return;
			}

			$value = self::shown_value( $element, $element['std'] );
			$default = self::shown_value( $element, $default );
			$type = isset( $element['type'] ) ? $element['type'] : '';

			$element['av_modified'] = Avia_Default_Comparator::differs( $value, $default, $type ) || self::icon_font_differs( $element );

			//	travels to the browser, so the marker can follow edits without asking the server
			$element['av_default'] = Avia_Default_Comparator::trim_text( $default );
		}

		/**
		 * What a freshly inserted element holds in a field, before the saved value replaces it.
		 *
		 * An element based on a custom element starts from the custom element's settings. What
		 * one of them does not carry, the window fills the way it fills any missing attribute:
		 * an unchecked box, or the element default.
		 *
		 * @since 8.2
		 * @param array $element				the field, 'std' still holding the element default
		 * @param array|null $template_attr		the custom element's settings, null for none
		 * @return mixed
		 */
		static public function fresh_default( array $element, $template_attr = null )
		{
			$std = isset( $element['std'] ) ? $element['std'] : '';

			if( ! is_array( $template_attr ) || ! isset( $element['id'] ) )
			{
				return $std;
			}

			if( array_key_exists( $element['id'], $template_attr ) )
			{
				return $template_attr[ $element['id'] ];
			}

			return ( isset( $element['type'] ) && 'checkbox' == $element['type'] ) ? '' : $std;
		}

		/**
		 * Whether a field takes part in the comparison at all.
		 *
		 * @since 8.2
		 * @param array $element
		 * @param mixed $default
		 * @return boolean
		 */
		static public function is_comparable( array $element, $default )
		{
			$id = isset( $element['id'] ) ? (string) $element['id'] : '';
			$type = isset( $element['type'] ) ? $element['type'] : '';

			if( '' === $id || isset( $element['subelements'] ) || isset( $element['locked_value'] ) )
			{
				return false;
			}

			if( in_array( $id, self::NEVER_COMPARED_IDS, true ) || in_array( $type, self::NEVER_COMPARED_TYPES, true ) )
			{
				return false;
			}

			//	lock checkboxes of the custom element editor, and inputs that only mirror a locked value
			if( self::ends_with( $id, '__locked' ) || self::ends_with( $id, '_fakeArg' ) )
			{
				return false;
			}

			return isset( $element['std'] ) && ! is_array( $element['std'] ) && ! is_array( $default );
		}

		/**
		 * What the window really shows for a value. A select given a value it has no option for
		 * shows its first option - and saves that - so that is what counts, on both sides: the
		 * default of a config ('std' => '#ffffff' among 'theme-color', 'white'), and the value
		 * of a freshly inserted element, which carries that same unmatched default.
		 *
		 * @since 8.2
		 * @param array $element
		 * @param mixed $value
		 * @return string
		 */
		static public function shown_value( array $element, $value )
		{
			$type = isset( $element['type'] ) ? $element['type'] : '';

			if( 'select' == $type && empty( $element['multiple'] ) && isset( $element['subtype'] ) )
			{
				return Avia_Default_Comparator::rendered_select_value( $value, $element['subtype'], isset( $element['with_first'] ) );
			}

			return (string) $value;
		}

		/**
		 * The compare type the browser needs for a field, or '' when a plain comparison will do.
		 *
		 * @since 8.2
		 * @param string $type
		 * @return string
		 */
		static public function compare_type( $type )
		{
			return in_array( $type, self::NORMALISED_TYPES, true ) ? $type : '';
		}

		/**
		 * An icon is its number and its font together: every fontello font numbers its icons
		 * from the same start, so the first icon of an uploaded font shares its number with the
		 * default icon of another. The caller resolves the default font ('av_default_font') -
		 * that needs the installed fonts - and the saved font comes with the shortcode.
		 *
		 * @since 8.2
		 * @param array $element
		 * @return boolean
		 */
		static protected function icon_font_differs( array $element )
		{
			if( ! isset( $element['av_default_font'] ) )
			{
				return false;
			}

			$saved = isset( $element['shortcode_data']['font'] ) ? $element['shortcode_data']['font'] : $element['av_default_font'];

			return Avia_Default_Comparator::differs( $saved, $element['av_default_font'], '' );
		}

		/**
		 * @since 8.2
		 * @param string $haystack
		 * @param string $needle
		 * @return boolean
		 */
		static protected function ends_with( $haystack, $needle )
		{
			return '' !== $needle && substr( $haystack, - strlen( $needle ) ) === $needle;
		}
	}
}
