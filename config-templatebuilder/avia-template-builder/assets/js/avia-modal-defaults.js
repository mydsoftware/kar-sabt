/**
 * "Changed from default" dots in the element settings window.
 *
 * Lifted out of avia-modal.js so it can be tested on its own and so the section reset
 * can be built next to it. Loaded after avia-modal.js, which creates $.AviaModal; every
 * caller there runs when a window opens, long after this file has run.
 *
 * Its PHP twin is Avia_Default_Comparator (php/class-default-comparator.php). The shared
 * cases in tests/fixtures/default-compare-cases.json keep the two in step.
 *
 * @since 8.2
 */
(function($)
{
	"use strict";

	$.AviaModal = $.AviaModal || {};

	/**
	 * Live "changed from default" marker.
	 *
	 * The server marks the fields that differ when it builds the modal, but it only
	 * ever sees the saved shortcode. This keeps the marker honest while the user is
	 * still editing, so a toggle picks up its dot the moment a value stops matching
	 * the default - and loses it again when the value is put back.
	 *
	 * Only fields the server decided are comparable carry data-av-default, so this
	 * never has to guess which fields take part.
	 */
	$.AviaModal.modified_marker = ( function()
	{
		/*
		 * With nothing picked a link picker still writes its bare protocol placeholder,
		 * which is not the empty string the element config declares as the default.
		 */
		var link_empty = [ 'manually,', 'manually,http://', 'manually,https://' ];

		/**
		 * Several inputs sharing one field name are joined the same way the shortcode
		 * itself joins them, so both sides of the comparison speak one language.
		 *
		 * @param {string|array} value
		 * @return {string}
		 */
		function collapse( value )
		{
			if( $.isArray( value ) )
			{
				return value.join( ',' );
			}

			return ( null === value || 'undefined' == typeof value ) ? '' : '' + value;
		}

		/**
		 * Whitespace trimmed from both ends: ASCII whitespace and the no-break space - the same
		 * class as Avia_Default_Comparator::TRIM_PATTERN. Not $.trim(): javascript's idea of
		 * whitespace is wider than PHP's, and the two sides of the comparison must agree.
		 *
		 * @param {string} text
		 * @return {string}
		 */
		function trim_value( text )
		{
			return text.replace( /^[\t\n\v\f\r \u00a0]+|[\t\n\v\f\r \u00a0]+$/g, '' );
		}

		/**
		 * Rich text in a form in which markup that means the same compares equal: paragraphs,
		 * line breaks, no-break spaces and '&amp;' unified, every other entity left alone.
		 * Mirrors Avia_Default_Comparator::rich_text() - same rules, same order.
		 *
		 * @param {string} text
		 * @return {string}
		 */
		function rich_text( text )
		{
			text = text.replace( /\r\n?/g, '\n' )
						.replace( /<p>/gi, '' )
						.replace( /<\/p>/gi, '\n\n' )
						.replace( /<br\s*\/?>\n?/gi, '\n' )
						.replace( /&nbsp;|\u00a0/g, ' ' )
						.replace( /&amp;/g, '&' )
						.replace( /[ \t]+/g, ' ' )
						.replace( /[ \t]*\n[ \t]*/g, '\n' )
						.replace( /\n{3,}/g, '\n\n' );

			return trim_value( text );
		}

		/**
		 * A checked box saves its own field name whatever its default says, so only "on or
		 * off" can be compared.
		 *
		 * @param {string} value	trimmed
		 * @param {string} def		trimmed
		 * @return {boolean}
		 */
		function checkbox_differs( value, def )
		{
			return ( '' === value ) !== ( '' === def );
		}

		/**
		 * One default stands for every part of a joined value ('0px' for '0px,0px,0px,0px').
		 *
		 * @param {string} value	trimmed
		 * @param {string} def		trimmed
		 * @return {boolean}
		 */
		function multi_input_differs( value, def )
		{
			var parts = value.split( ',' ),
				i;

			//	a default already holding a comma cannot stand in for each part
			if( -1 != def.indexOf( ',' ) )
			{
				return true;
			}

			for( i = 0; i < parts.length; i ++ )
			{
				if( trim_value( parts[ i ] ) !== def )
				{
					return true;
				}
			}

			return false;
		}

		/**
		 * An empty default is matched by the link picker's "nothing picked" placeholders.
		 *
		 * @param {string} value	trimmed
		 * @param {string} def		trimmed
		 * @return {boolean}
		 */
		function linkpicker_differs( value, def )
		{
			return ! ( '' === def && -1 != $.inArray( value, link_empty ) );
		}

		/**
		 * Mirrors Avia_Default_Comparator::differs() (php/class-default-comparator.php). The
		 * cases in tests/fixtures/default-compare-cases.json hold both sides to one table.
		 *
		 * @param {string|array} value		what the form holds right now
		 * @param {string} def				the element default, from data-av-default
		 * @param {string} cmp				data-av-cmp, set only for types needing it
		 * @return {boolean}
		 */
		function differs( value, def, cmp )
		{
			if( 'tiny_mce' === cmp )
			{
				return rich_text( collapse( value ) ) !== rich_text( collapse( def ) );
			}

			value = trim_value( collapse( value ) );
			def = trim_value( collapse( def ) );

			if( value === def )
			{
				return false;
			}

			switch( cmp )
			{
				case 'checkbox':
					return checkbox_differs( value, def );

				case 'multi_input':
					return multi_input_differs( value, def );

				case 'linkpicker':
					return linkpicker_differs( value, def );
			}

			return true;
		}

		/**
		 * The name a field's own inputs carry, e.g. 'aviaTBsize' - its container is named after it.
		 *
		 * @param {jQuery} container	one .avia-form-element-container
		 * @return {string}
		 */
		function field_name( container )
		{
			return ( container.attr( 'id' ) || '' ).replace( /-form-container$/, '' );
		}

		/**
		 * An icon is its number and its font together - every fontello font numbers its icons
		 * from the same start. The font sits in its own input beside the icon, named 'font'
		 * behind the same 'aviaTB' prefix as the field (one per nested window). Mirrors
		 * Avia_Default_Marker::icon_font_differs().
		 *
		 * @param {jQuery} container	one .avia-form-element-container
		 * @return {boolean}
		 */
		function icon_font_differs( container )
		{
			var def = container.attr( 'data-av-default-font' ),
				font_name = field_name( container ).match( /^(?:aviaTB)*/ )[0] + 'font',
				font;

			if( 'undefined' == typeof def )
			{
				return false;
			}

			font = container.find( 'input' ).filter( function()
			{
				return this.name === font_name;
			}).val();

			return differs( font, def, '' );
		}

		/**
		 * The inputs holding a field's value. When some are named after the field, only those:
		 * an image keeps its attachment id, a spacing field its "link all" box and an icon its
		 * font in inputs of their own, and none of those is the value the default describes.
		 * A field whose inputs all carry other names falls back to everything saved inside it.
		 * Helper inputs that only mirror a locked value never count.
		 *
		 * @param {jQuery} container	one .avia-form-element-container
		 * @return {jQuery}
		 */
		function field_inputs( container )
		{
			var name = field_name( container ),
				inputs = container.find( 'input, select, textarea' ).not( '.avia_ignore_on_save, .avia-fake-input' ),
				own = inputs.filter( function()
				{
					return this.name === name || this.name === name + '[]';
				});

			return own.length ? own : inputs;
		}

		/**
		 * Reads a field the way the save routine would: unchecked boxes and disabled
		 * inputs drop out on their own.
		 *
		 * @param {jQuery} container	one .avia-form-element-container
		 * @return {string|array}
		 */
		function read( container )
		{
			var found = field_inputs( container ).serializeArray(),
				out = [],
				i;

			for( i = 0; i < found.length; i ++ )
			{
				out.push( found[ i ].value );
			}

			return 1 == out.length ? out[0] : out;
		}

		/**
		 * The default as the window shows it. A link picker whose default names only a type
		 * ('page') shows the first entry of that type's list, which only the list the window
		 * rendered knows - it depends on the site's pages, their order and the language plugin.
		 * The server cannot tell, so link pickers are checked again once the window is built.
		 *
		 * @param {jQuery} container	one .avia-form-element-container[data-av-default]
		 * @return {string}
		 */
		function shown_default( container )
		{
			//	attr, not data: jQuery would turn '0' or 'false' into another type
			var def = container.attr( 'data-av-default' ),
				templates = container.find( '.template-container' ),
				list = templates.find( 'select' ).first(),
				first;

			if( 'linkpicker' !== container.attr( 'data-av-cmp' ) || '' === def || -1 != def.indexOf( ',' ) )
			{
				return def;
			}

			//	another type chosen: differs anyway - and a multiple list shows nothing by default
			if( templates.prev( 'select' ).val() !== def || ! list.length || list.prop( 'multiple' ) )
			{
				return def;
			}

			first = list.find( 'option' ).first();

			return first.length ? def + ',' + first.val() : def;
		}

		/**
		 * Brings one tab title in line with the fields it holds.
		 *
		 * @param {jQuery} tab		one .avia-modal-tab-container-inner
		 */
		function sync_tab( tab )
		{
			var title = tab.data( 'av-tab-title' );

			if( title && title.length )
			{
				title.toggleClass( 'av-tab-modified', tab.find( '.av-option-modified' ).length > 0 );
			}
		}

		/**
		 * @param {jQuery} container	one .avia-form-element-container[data-av-default]
		 * @param {string} [value]		the field's value when its inputs do not hold it yet - the
		 *								visual editor writes its textarea only on Save
		 */
		function update( container, value )
		{
			var current = 'undefined' == typeof value ? read( container ) : value,
				changed = differs( current, shown_default( container ), container.attr( 'data-av-cmp' ) ) || icon_font_differs( container );

			container.toggleClass( 'av-option-modified', changed );

			//	a toggle follows its contents through css, a tab title has to be told
			sync_tab( container.closest( '.avia-modal-tab-container-inner' ) );
		}

		return {
			differs: differs,
			update: update,
			sync_tab: sync_tab,

			/**
			 * Delegated so fields arriving later - a toggle opening, a repeater row -
			 * are covered without rebinding.
			 *
			 * The visual editor leaves its textarea alone until Save, but announces every
			 * edit to the preview with the content exactly as Save will write it - so the
			 * marker listens to that too.
			 *
			 * @param {jQuery} modal
			 */
			watch: function( modal )
			{
				modal.on( 'av-update-preview-tinymce.aviaModified', '.avia-form-element-container[data-av-default] textarea', function( e, content )
				{
					update( $( this ).closest( '.avia-form-element-container[data-av-default]' ), content );
				});

				modal.on( 'change.aviaModified input.aviaModified', '.avia-form-element-container[data-av-default] input, .avia-form-element-container[data-av-default] select, .avia-form-element-container[data-av-default] textarea', function()
				{
					var container = $( this ).closest( '.avia-form-element-container[data-av-default]' );

					if( ! container.length )
					{
						return;
					}

					/*
					 * A field that swaps in part of itself on change - the link picker's entry
					 * list - does so in a handler on body, which runs after this one. Read it
					 * once that is done.
					 */
					if( container.hasClass( 'avia-attach-templating' ) )
					{
						setTimeout( function(){ update( container ); }, 0 );
						return;
					}

					update( container );
				});
			},

			/**
			 * Checks the fields again whose default only the built window can resolve - the
			 * server's verdict on them may be wrong (see shown_default()). Their entry lists are
			 * put in place on 'avia_modal_finished', so this runs after that.
			 *
			 * @param {jQuery} modal
			 */
			recheck_window_resolved: function( modal )
			{
				modal.find( '.avia-form-element-container[data-av-cmp="linkpicker"]' ).each( function()
				{
					update( $( this ) );
				});
			}
		};

	}() );

	$( document ).on( 'avia_modal_finished', function( e, modal_obj )
	{
		if( modal_obj && modal_obj.modal && modal_obj.modal.length )
		{
			$.AviaModal.modified_marker.watch( modal_obj.modal );

			//	bound on document, so this runs after the handlers on body that build the link lists
			$.AviaModal.modified_marker.recheck_window_resolved( modal_obj.modal );
		}
	});

})( jQuery );
