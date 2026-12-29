<?php
/**
 * The shortcode of a fresh copy of what a settings window edits - what the section reset puts
 * back. The same thing the "changed" dot compares against (Avia_Default_Marker::fresh_default()):
 *
 *  - an element based on a custom element: that custom element as inserted from the panel
 *  - one item of a list: a newly added item
 *  - anything else: the element as inserted from the panel
 *
 * @since 8.2
 */
if( ! defined( 'ABSPATH' ) )	{	exit;	}		// Don't load directly

if( ! class_exists( 'Avia_Fresh_Shortcode', false ) )
{
	class Avia_Fresh_Shortcode
	{
		/**
		 * @since 8.2
		 * @param aviaShortcodeTemplate $sc
		 * @param string $shortcode				the shortcode the window was opened with, unslashed
		 * @param boolean $is_item_window
		 * @return string|null					null when no fresh copy can be built
		 */
		static public function for_window( aviaShortcodeTemplate $sc, $shortcode, $is_item_window )
		{
			//	building an element may parse shortcodes, which collects into this global - the window's own parse must find it untouched
			$had_extracted = array_key_exists( 'extracted_shortcode', $_POST );
			$extracted = $had_extracted ? $_POST['extracted_shortcode'] : null;

			$fresh = self::build( $sc, $shortcode, $is_item_window );

			if( $had_extracted )
			{
				$_POST['extracted_shortcode'] = $extracted;
			}
			else
			{
				unset( $_POST['extracted_shortcode'] );
			}

			return $fresh;
		}

		/**
		 * @since 8.2
		 * @param aviaShortcodeTemplate $sc
		 * @param string $shortcode
		 * @param boolean $is_item_window
		 * @return string|null
		 */
		static protected function build( aviaShortcodeTemplate $sc, $shortcode, $is_item_window )
		{
			$templates_info = Avia_Element_Templates()->load_shortcode_templates( $shortcode );
			$source = Avia_Element_Templates()->template_source( $templates_info );

			if( is_array( $source ) )
			{
				return self::custom_element( $source, $templates_info );
			}

			return $is_item_window ? self::new_item( $sc ) : self::new_element( $sc );
		}

		/**
		 * A custom element as the panel inserts it: its settings, pointing back at it.
		 *
		 * @since 8.2
		 * @param array $source				Avia_Element_Templates()->template_source()
		 * @param array $templates_info
		 * @return string
		 */
		static protected function custom_element( array $source, array $templates_info )
		{
			//	an item custom element keeps its item as the first entry of its content
			$item = ( $source['template_sc'] != $source['shortcode'] && isset( $source['content'][0] ) ) ? $source['content'][0] : $source;

			$args = $source['template_attr'];
			unset( $args['content'] );
			$args['element_template'] = $templates_info['template_id'];

			$content = isset( $item['raw_content'] ) ? $item['raw_content'] : null;

			return ShortcodeHelper::create_shortcode_by_array( $templates_info['shortcode'], $content, $args );
		}

		/**
		 * The element as the panel inserts it.
		 *
		 * @since 8.2
		 * @param aviaShortcodeTemplate $sc
		 * @return string|null
		 */
		static protected function new_element( aviaShortcodeTemplate $sc )
		{
			$fresh = $sc->prepare_editor_element( false, array(), true, 'shortcode_only' );

			if( is_string( $fresh ) )
			{
				return $fresh;
			}

			//	elements that render their own canvas markup hand back their parameters instead
			if( is_array( $fresh ) && isset( $fresh['args'] ) )
			{
				$content = isset( $fresh['content'] ) ? $fresh['content'] : null;

				return ShortcodeHelper::create_shortcode_by_array( $sc->config['shortcode'], $content, $fresh['args'] );
			}

			return null;
		}

		/**
		 * A list item as "Add" creates it - built the way the list builds its template for a
		 * new item (aviaModalBase::modal_group_sub()).
		 *
		 * @since 8.2
		 * @param aviaShortcodeTemplate $sc
		 * @return string|null
		 */
		static protected function new_item( aviaShortcodeTemplate $sc )
		{
			$subelements = self::item_fields( $sc );

			if( empty( $subelements ) || empty( $sc->config['shortcode_nested'][0] ) )
			{
				return null;
			}

			$args = array();
			$content = null;

			foreach( $subelements as $subelement )
			{
				if( ! isset( $subelement['id'] ) )
				{
					continue;
				}

				$std = isset( $subelement['std'] ) ? $subelement['std'] : '';

				if( 'content' == $subelement['id'] )
				{
					$content = $std;
				}
				else
				{
					$args[ $subelement['id'] ] = $std;
				}
			}

			if( method_exists( $sc, 'get_defaults_subelements_for_modal' ) )
			{
				$args = $sc->get_defaults_subelements_for_modal( $args, $subelements );
			}

			return ShortcodeHelper::create_shortcode_by_array( $sc->config['shortcode_nested'][0], $content, $args );
		}

		/**
		 * The fields of the element's list items - the same list popup_editor() opens an item with.
		 *
		 * @since 8.2
		 * @param aviaShortcodeTemplate $sc
		 * @return array
		 */
		static protected function item_fields( aviaShortcodeTemplate $sc )
		{
			foreach( $sc->elements as $element )
			{
				if( isset( $element['subelements'] ) )
				{
					return $element['subelements'];
				}
			}

			return array();
		}
	}
}
