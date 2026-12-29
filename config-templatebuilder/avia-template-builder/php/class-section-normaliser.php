<?php
/**
 * Gives every tab of an element's settings window its fields inside a section.
 *
 * Most tabs group their fields into sections (collapsible "toggles"); some hold them loose.
 * A tab with loose fields gets one section of its own, titled like the tab, so every window
 * has the same layout and every field sits in a section that can carry the "changed" dot and
 * its reset.
 *
 * Works on the plain element definition array - no WordPress - so it is tested on its own.
 *
 * @since 8.2
 */
if( ! defined( 'ABSPATH' ) )	{	exit;	}		// Don't load directly

if( ! class_exists( 'Avia_Section_Normaliser', false ) )
{
	class Avia_Section_Normaliser
	{
		/**
		 * Entries that open a nesting level; each is closed by the same type with '_close'.
		 *
		 * @since 8.2
		 * @var string[]
		 */
		const OPENERS = array( 'tab_container', 'tab', 'toggle_container', 'toggle', 'icon_switcher_container', 'icon_switcher' );

		/**
		 * Entries that show something but hold no setting: a tab of only these needs no section.
		 *
		 * @since 8.2
		 * @var string[]
		 */
		const NOT_FIELDS = array( 'hidden', 'heading', 'hr', 'close_div', 'condition', 'condition_end', 'divider_preview' );

		/**
		 * Wraps the loose fields of every tab into one section named like the tab.
		 *
		 * Per tab: already holding a section - left alone; holding a section container with no
		 * section in it - a section is added inside that container; anything else - a container
		 * and a section are put around the whole tab, headings included. Safe to run twice.
		 *
		 * @since 8.2
		 * @param array $elements		a settings window's element definitions, templates expanded
		 * @return array
		 */
		static public function wrap_loose_tabs( array $elements )
		{
			$elements = array_values( $elements );
			$wrapped = array();
			$count = count( $elements );

			for( $i = 0; $i < $count; $i++ )
			{
				$wrapped[] = $elements[ $i ];

				$close = 'tab' == self::type( $elements[ $i ] ) ? self::matching_close( $elements, $i ) : false;

				if( false === $close )
				{
					continue;
				}

				$body = array_slice( $elements, $i + 1, $close - $i - 1 );
				$wrapped = array_merge( $wrapped, self::wrapped_tab_body( $body, $elements[ $i ] ) );

				//	the loop adds the tab_close next
				$i = $close - 1;
			}

			return $wrapped;
		}

		/**
		 * One tab's entries, between its tab and tab_close, with the loose fields in a section.
		 *
		 * @since 8.2
		 * @param array $body
		 * @param array $tab
		 * @return array
		 */
		static protected function wrapped_tab_body( array $body, array $tab )
		{
			if( ! self::has_fields( $body ) || self::contains_type( $body, 'toggle' ) )
			{
				return $body;
			}

			$name = isset( $tab['name'] ) ? $tab['name'] : '';
			$container = self::top_level_index( $body, 'toggle_container' );

			if( false === $container )
			{
				return array_merge( array( self::entry( 'toggle_container' ), self::section( $name ) ), $body, array( self::entry( 'toggle_close' ), self::entry( 'toggle_container_close' ) ) );
			}

			$container_close = self::matching_close( $body, $container );

			if( false === $container_close )
			{
				return $body;
			}

			return array_merge(
						array_slice( $body, 0, $container + 1 ),
						array( self::section( $name ) ),
						array_slice( $body, $container + 1, $container_close - $container - 1 ),
						array( self::entry( 'toggle_close' ) ),
						array_slice( $body, $container_close )
					);
		}

		/**
		 * The section that takes the tab's name.
		 *
		 * @since 8.2
		 * @param string $name
		 * @return array
		 */
		static protected function section( $name )
		{
			$section = self::entry( 'toggle' );
			$section['name'] = $name;
			$section['desc'] = '';

			return $section;
		}

		/**
		 * A structural entry. 'nodescription' keeps the renderer from wrapping it into a field
		 * container - which would open and close two divs around it and break the nesting of
		 * everything after it.
		 *
		 * @since 8.2
		 * @param string $type
		 * @return array
		 */
		static protected function entry( $type )
		{
			return array(
						'type'			=> $type,
						'nodescription'	=> true
					);
		}

		/**
		 * Index of the entry closing the one at $open, or false when it is never closed.
		 *
		 * @since 8.2
		 * @param array $elements
		 * @param int $open
		 * @return int|false
		 */
		static protected function matching_close( array $elements, $open )
		{
			$type = self::type( $elements[ $open ] );
			$depth = 0;
			$count = count( $elements );

			for( $i = $open; $i < $count; $i++ )
			{
				$current = self::type( $elements[ $i ] );

				if( $current == $type )
				{
					$depth++;
				}
				else if( $current == $type . '_close' && 0 == --$depth )
				{
					return $i;
				}
			}

			return false;
		}

		/**
		 * Index of the first entry of that type outside any nesting, or false.
		 *
		 * @since 8.2
		 * @param array $elements
		 * @param string $type
		 * @return int|false
		 */
		static protected function top_level_index( array $elements, $type )
		{
			$depth = 0;

			foreach( $elements as $index => $element )
			{
				$current = self::type( $element );

				if( 0 == $depth && $current == $type )
				{
					return $index;
				}

				if( in_array( $current, self::OPENERS, true ) )
				{
					$depth++;
				}
				else if( self::is_closer( $current ) )
				{
					$depth--;
				}
			}

			return false;
		}

		/**
		 * @since 8.2
		 * @param array $elements
		 * @param string $type
		 * @return boolean
		 */
		static protected function contains_type( array $elements, $type )
		{
			foreach( $elements as $element )
			{
				if( self::type( $element ) == $type )
				{
					return true;
				}
			}

			return false;
		}

		/**
		 * Whether anything among the entries holds a setting or a control.
		 *
		 * @since 8.2
		 * @param array $elements
		 * @return boolean
		 */
		static protected function has_fields( array $elements )
		{
			foreach( $elements as $element )
			{
				$type = self::type( $element );

				if( '' != $type && ! in_array( $type, self::NOT_FIELDS, true ) && ! in_array( $type, self::OPENERS, true ) && ! self::is_closer( $type ) )
				{
					return true;
				}
			}

			return false;
		}

		/**
		 * @since 8.2
		 * @param string $type
		 * @return boolean
		 */
		static protected function is_closer( $type )
		{
			return in_array( preg_replace( '/_close$/', '', $type ), self::OPENERS, true ) && '_close' == substr( $type, -6 );
		}

		/**
		 * @since 8.2
		 * @param mixed $element
		 * @return string
		 */
		static protected function type( $element )
		{
			return is_array( $element ) && isset( $element['type'] ) ? (string) $element['type'] : '';
		}
	}
}
