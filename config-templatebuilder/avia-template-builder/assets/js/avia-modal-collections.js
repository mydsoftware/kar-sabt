/**
 * The "changed" dot for fields that hold many values: a list of items, and the table builder.
 *
 * A single field is compared as it is edited (avia-modal-defaults.js). A list or a table changes
 * in many more ways - items added, deleted, moved, edited in their own window, images appended,
 * hotspots dragged, rows and columns added - and several of them fire no event. So each is
 * compared as a whole, against the fresh copy the server hands over (Avia_Collection_Defaults),
 * whenever anything inside it changes.
 *
 * A list item is read the way its window shows it: a value it does not carry is its field's
 * default, a select value it has no option for is the option it shows, and values are compared
 * with the rules single fields use.
 *
 * @since 8.2
 */
(function($)
{
	"use strict";

	$.AviaModal = $.AviaModal || {};

	$.AviaModal.collection_marker = ( function()
	{
		/*
		 * Attribute syntax as WordPress reads it: double quoted, single quoted or bare.
		 */
		var attribute_pattern = /([\w-]+)\s*=\s*"([^"]*)"(?:\s|$)|([\w-]+)\s*=\s*'([^']*)'(?:\s|$)|([\w-]+)\s*=\s*([^\s'"]+)(?:\s|$)/g,
			shortcode_pattern = /^\s*\[([\w-]+)((?:[^\]'"]|'[^']*'|"[^"]*")*)\]([\s\S]*?)(?:\[\/\1\])?\s*$/;

		/**
		 * @param {string} text		an attribute string
		 * @return {object}			name => value
		 */
		function parse_attributes( text )
		{
			var attrs = {},
				match;

			attribute_pattern.lastIndex = 0;

			while( null !== ( match = attribute_pattern.exec( text ) ) )
			{
				if( match[1] )
				{
					attrs[ match[1] ] = match[2];
				}
				else if( match[3] )
				{
					attrs[ match[3] ] = match[4];
				}
				else if( match[5] )
				{
					attrs[ match[5] ] = match[6];
				}
			}

			return attrs;
		}

		/**
		 * One shortcode as the builder writes an item or a table cell: its name, attributes
		 * and content. Null for text that is not a shortcode.
		 *
		 * @param {string} text
		 * @return {object|null}		{ tag, attrs, content }
		 */
		function parse_shortcode( text )
		{
			var match = shortcode_pattern.exec( text || '' );

			if( ! match )
			{
				return null;
			}

			return { tag: match[1], attrs: parse_attributes( match[2] ), content: match[3] };
		}

		/**
		 * @param {*} a
		 * @param {*} b
		 * @return {boolean}		equal the loose way PHP compares a select value with its options
		 */
		function loosely_equal( a, b )
		{
			a = '' + a;
			b = '' + b;

			return a === b || ( '' !== $.trim( a ) && '' !== $.trim( b ) && isFinite( a ) && isFinite( b ) && Number( a ) === Number( b ) );
		}

		/**
		 * What a select shows for a value - mirrors Avia_Default_Comparator::rendered_select_value().
		 *
		 * @param {string} value
		 * @param {string[]} options
		 * @param {boolean} with_first
		 * @return {string}
		 */
		function shown_select_value( value, options, with_first )
		{
			var values = with_first ? [ '' ].concat( options ) : options,
				shown,
				i;

			if( ! values.length )
			{
				return value;
			}

			shown = values[0];

			for( i = 0; i < values.length; i ++ )
			{
				if( loosely_equal( value, values[ i ] ) )
				{
					shown = values[ i ];
				}
			}

			return '' + shown;
		}

		/**
		 * One item read the way its window shows it: one value per schema field.
		 *
		 * @param {object} item			attribute name => value, content under 'content'
		 * @param {object[]} schema		Avia_Collection_Defaults::item_schema()
		 * @return {string[]}
		 */
		function item_values( item, schema )
		{
			return $.map( schema, function( field )
			{
				var value = Object.prototype.hasOwnProperty.call( item, field.id ) ? item[ field.id ] : field.std;

				return [ field.options ? shown_select_value( value, field.options, field.with_first ) : value ];
			});
		}

		/**
		 * @param {object[]} items
		 * @param {object[]} fresh_items
		 * @param {object[]} schema
		 * @return {boolean}
		 */
		function items_differ( items, fresh_items, schema )
		{
			var differs = $.AviaModal.modified_marker.differs,
				i, j, a, b;

			if( items.length != fresh_items.length )
			{
				return true;
			}

			for( i = 0; i < items.length; i ++ )
			{
				a = item_values( items[ i ], schema );
				b = item_values( fresh_items[ i ], schema );

				for( j = 0; j < schema.length; j ++ )
				{
					if( differs( a[ j ], b[ j ], schema[ j ].cmp ) )
					{
						return true;
					}
				}
			}

			return false;
		}

		/**
		 * The items of a list as their shortcodes, stored with each item, hold them.
		 *
		 * @param {jQuery} container	the list's .avia-form-element-container
		 * @return {object[]}
		 */
		function live_items( container )
		{
			return container.find( '.avia-modal-group' ).first().children( '.avia-modal-group-element' ).map( function()
			{
				var parsed = parse_shortcode( $( this ).find( 'textarea[data-name="text-shortcode"]' ).first().val() ),
					item = parsed ? parsed.attrs : {};

				item.content = parsed ? parsed.content : '';

				return item;
			}).get();
		}

		/**
		 * A table cell's text: what its editor holds, or for a cell holding an element - a
		 * button row - that element's shortcode.
		 *
		 * @param {jQuery} cell
		 * @return {string}
		 */
		function cell_text( cell )
		{
			var editor = cell.children( 'textarea.avia-table-data-container' );

			if( editor.length )
			{
				return editor.val();
			}

			return cell.find( 'textarea[data-name="text-shortcode"]' ).first().val() || '';
		}

		/**
		 * The table as the builder shows it - the same shape Avia_Collection_Defaults::table() gives.
		 *
		 * @param {jQuery} container	the table's .avia-form-element-container
		 * @return {object}				{ cols: string[], rows: [ { style, cells: string[] } ] }
		 */
		function live_table( container )
		{
			var table = container.find( '.avia-table' ).first();

			return {
				cols: table.children( '.avia-table-col-style' ).find( 'select[name="column_style"]' ).map( function()
				{
					return $( this ).val() || '';
				}).get(),

				rows: table.children( '.avia-table-row' ).not( '.avia-table-col-style, .avia-template-row, .avia-delete-row' ).map( function()
				{
					var row = $( this );

					return {
						style: row.children( '.avia-table-cell-style' ).find( 'select[name="row_style"]' ).val() || '',
						cells: row.children( '.avia-table-cell' ).not( '.avia-table-cell-style, .avia-table-cell-delete' ).map( function()
						{
							return cell_text( $( this ) );
						}).get()
					};
				}).get()
			};
		}

		/**
		 * Two cell texts mean the same: equal text, or the same element with the same settings -
		 * the builder may write an element's shortcode with its attributes in another order.
		 *
		 * @param {string} a
		 * @param {string} b
		 * @return {boolean}
		 */
		function same_cell( a, b )
		{
			var tidy = function( text ) { return $.trim( ( '' + text ).replace( /\r\n?/g, '\n' ) ); },
				sa = parse_shortcode( a ),
				sb = parse_shortcode( b ),
				keys;

			if( tidy( a ) === tidy( b ) )
			{
				return true;
			}

			if( ! sa || ! sb || sa.tag !== sb.tag || tidy( sa.content ) !== tidy( sb.content ) )
			{
				return false;
			}

			delete sa.attrs.av_uid;
			delete sb.attrs.av_uid;
			keys = Object.keys( $.extend( {}, sa.attrs, sb.attrs ) );

			return $.grep( keys, function( key ) { return tidy( sa.attrs[ key ] || '' ) !== tidy( sb.attrs[ key ] || '' ); } ).length == 0;
		}

		/**
		 * @param {object} table
		 * @param {object} fresh
		 * @return {boolean}
		 */
		function tables_differ( table, fresh )
		{
			var i, j;

			if( table.cols.join( '\n' ) !== fresh.cols.join( '\n' ) || table.rows.length != fresh.rows.length )
			{
				return true;
			}

			for( i = 0; i < table.rows.length; i ++ )
			{
				if( table.rows[ i ].style !== fresh.rows[ i ].style || table.rows[ i ].cells.length != fresh.rows[ i ].cells.length )
				{
					return true;
				}

				for( j = 0; j < table.rows[ i ].cells.length; j ++ )
				{
					if( ! same_cell( table.rows[ i ].cells[ j ], fresh.rows[ i ].cells[ j ] ) )
					{
						return true;
					}
				}
			}

			return false;
		}

		/**
		 * @param {jQuery} container	a .avia-form-element-container[data-av-collection]
		 * @return {boolean}
		 */
		function differs_from_fresh( container )
		{
			//	attr, not data: jQuery would hand back its own parse
			if( 'table' === container.attr( 'data-av-collection' ) )
			{
				return tables_differ( live_table( container ), JSON.parse( container.attr( 'data-av-default-table' ) ) );
			}

			return items_differ( live_items( container ), JSON.parse( container.attr( 'data-av-default-items' ) ), JSON.parse( container.attr( 'data-av-item-schema' ) ) );
		}

		/**
		 * @param {jQuery} container	a .avia-form-element-container[data-av-collection]
		 */
		function update( container )
		{
			container.toggleClass( 'av-option-modified', differs_from_fresh( container ) );

			$.AviaModal.modified_marker.sync_tab( container.closest( '.avia-modal-tab-container-inner' ) );
		}

		/**
		 * Compares again once whatever is changing the list or table right now is done - a reset
		 * or an append changes many nodes in a row, and one comparison covers them all.
		 *
		 * @param {jQuery} container
		 */
		function schedule( container )
		{
			if( container.data( 'av-collection-pending' ) )
			{
				return;
			}

			container.data( 'av-collection-pending', true );

			setTimeout( function()
			{
				container.removeData( 'av-collection-pending' );
				update( container );
			}, 0 );
		}

		/**
		 * Follows every way a list or table changes: its events, and - for what fires none, like a
		 * dragged hotspot or appended images - the changes to its markup.
		 *
		 * @param {jQuery} container
		 */
		function watch( container )
		{
			var react = function() { schedule( container ); };

			container.on( 'change keyup av-update-preview-instant av-item-moved update', react );

			if( window.MutationObserver )
			{
				new MutationObserver( react ).observe( container[0], { childList: true, subtree: true, characterData: true } );
			}
		}

		return {
			parse_shortcode: parse_shortcode,
			shown_select_value: shown_select_value,
			items_differ: items_differ,
			tables_differ: tables_differ,
			update: update,

			/**
			 * Compares every list and table of a window once it is built, and keeps comparing.
			 *
			 * @param {jQuery} modal
			 */
			start: function( modal )
			{
				modal.find( '.avia-form-element-container[data-av-collection]' ).each( function()
				{
					var container = $( this );

					update( container );
					watch( container );
				});
			}
		};

	}() );

	$( document ).on( 'avia_modal_finished', function( e, modal_obj )
	{
		if( modal_obj && modal_obj.modal && modal_obj.modal.length )
		{
			$.AviaModal.collection_marker.start( modal_obj.modal );
		}
	});

})( jQuery );
