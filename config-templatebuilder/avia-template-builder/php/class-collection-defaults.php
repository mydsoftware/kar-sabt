<?php
/**
 * What the browser needs to tell whether a list of items or the table builder still holds what
 * a fresh element holds - the "changed" dot for fields that are not one value but many.
 *
 * Lists and tables change in the browser in many ways (items added, moved, edited in their own
 * window, images appended, hotspots dragged), so the comparison runs there, on every change
 * (avia-modal-collections.js). This hands it the fresh side, in plain arrays:
 *
 *  - for a list: its fresh items as they are written, and a schema of the item fields - so the
 *    browser can read an item the way its window shows it, whether it was ever saved or not
 *  - for the table: the fresh table as the table builder shows it
 *
 * Pure array work, tested without WordPress.
 *
 * @since 8.2
 */
if( ! defined( 'ABSPATH' ) )	{	exit;	}		// Don't load directly

if( ! class_exists( 'Avia_Collection_Defaults', false ) )
{
	class Avia_Collection_Defaults
	{
		/**
		 * The fields of a list item that take part in the comparison: the ones the dot compares
		 * on a settings window (Avia_Default_Marker::is_comparable()), with their default, their
		 * compare type and, for a select, the option values it can show.
		 *
		 * An icon's font is its own attribute beside the icon, so it gets an entry of its own.
		 *
		 * @since 8.2
		 * @param array $subelements		the item window's field definitions
		 * @return array[]					[ 'id', 'cmp', 'std', optional 'options', 'with_first' ]
		 */
		static public function item_schema( array $subelements )
		{
			$schema = array();

			foreach( $subelements as $field )
			{
				$std = isset( $field['std'] ) ? $field['std'] : '';
				$field['std'] = $std;

				if( ! Avia_Default_Marker::is_comparable( $field, $std ) )
				{
					continue;
				}

				$schema[] = self::schema_entry( $field );

				if( 'iconfont' == $field['type'] )
				{
					$schema[] = array(
									'id'	=> 'font',
									'cmp'	=> '',
									'std'	=> isset( $field['std_font'] ) ? (string) $field['std_font'] : ''
								);
				}
			}

			return $schema;
		}

		/**
		 * The fresh list's items as written: each item's attributes, its content under 'content'.
		 *
		 * @since 8.2
		 * @param array $children			the fresh element's content, as ShortcodeHelper::shortcode2array() parses it
		 * @param string $item_shortcode	the list's item shortcode
		 * @return array[]
		 */
		static public function items( array $children, $item_shortcode )
		{
			$items = array();

			foreach( $children as $child )
			{
				if( ! isset( $child['shortcode'] ) || $child['shortcode'] != $item_shortcode )
				{
					continue;
				}

				$item = is_array( $child['attr'] ) ? $child['attr'] : array();
				$item['content'] = isset( $child['raw_content'] ) ? (string) $child['raw_content'] : '';

				$items[] = array_map( 'strval', $item );
			}

			return $items;
		}

		/**
		 * The fresh table as the table builder shows it: the style of each column and of each
		 * row, and the text of every cell. With no rows, the builder shows three by three empty
		 * cells, and so does this. A style that is not one of the options shows the first.
		 *
		 * @since 8.2
		 * @param array $rows				the fresh table's av_row entries, parsed
		 * @param array $row_options		the row style select's options
		 * @param array $col_options		the column style select's options
		 * @return array					[ 'cols' => string[], 'rows' => [ [ 'style' => string, 'cells' => string[] ] ] ]
		 */
		static public function table( array $rows, array $row_options, array $col_options )
		{
			$rows = array_values( array_filter( $rows, array( __CLASS__, 'is_row' ) ) );

			if( empty( $rows ) )
			{
				return self::empty_table( 3, 3, $row_options, $col_options );
			}

			$table = array( 'cols' => array(), 'rows' => array() );

			foreach( $rows as $index => $row )
			{
				$cells = is_array( $row['content'] ) ? $row['content'] : array();
				$texts = array();

				foreach( $cells as $cell )
				{
					$texts[] = stripslashes( isset( $cell['raw_content'] ) ? (string) $cell['raw_content'] : '' );

					if( 0 == $index )
					{
						$table['cols'][] = Avia_Default_Comparator::rendered_select_value( self::attribute( $cell, 'col_style' ), $col_options );
					}
				}

				$table['rows'][] = array(
										'style'	=> Avia_Default_Comparator::rendered_select_value( self::attribute( $row, 'row_style' ), $row_options ),
										'cells'	=> $texts
									);
			}

			return $table;
		}

		/**
		 * @since 8.2
		 * @param array $field
		 * @return array
		 */
		static protected function schema_entry( array $field )
		{
			$entry = array(
							'id'	=> (string) $field['id'],
							'cmp'	=> Avia_Default_Marker::compare_type( $field['type'] ),
							'std'	=> (string) $field['std']
						);

			if( 'select' == $field['type'] && empty( $field['multiple'] ) && isset( $field['subtype'] ) && is_array( $field['subtype'] ) )
			{
				$entry['options'] = array_map( 'strval', Avia_Default_Comparator::option_values( $field['subtype'] ) );
				$entry['with_first'] = isset( $field['with_first'] );
			}

			return $entry;
		}

		/**
		 * @since 8.2
		 * @param int $rows
		 * @param int $columns
		 * @param array $row_options
		 * @param array $col_options
		 * @return array
		 */
		static protected function empty_table( $rows, $columns, array $row_options, array $col_options )
		{
			$empty_row = array(
							'style'	=> Avia_Default_Comparator::rendered_select_value( '', $row_options ),
							'cells'	=> array_fill( 0, $columns, '' )
						);

			return array(
						'cols'	=> array_fill( 0, $columns, Avia_Default_Comparator::rendered_select_value( '', $col_options ) ),
						'rows'	=> array_fill( 0, $rows, $empty_row )
					);
		}

		/**
		 * @since 8.2
		 * @param mixed $entry
		 * @return boolean
		 */
		static protected function is_row( $entry )
		{
			return is_array( $entry ) && isset( $entry['shortcode'] ) && 'av_row' == $entry['shortcode'];
		}

		/**
		 * @since 8.2
		 * @param array $entry
		 * @param string $name
		 * @return string
		 */
		static protected function attribute( array $entry, $name )
		{
			return isset( $entry['attr'][ $name ] ) ? (string) $entry['attr'][ $name ] : '';
		}
	}
}
