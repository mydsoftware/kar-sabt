/**
 * Copying one field's value from a fresh copy of its settings window into the open one - the
 * part of the section reset (avia-modal-reset.js) that knows the field types.
 *
 * Most fields are plain inputs, and copying their values by name is all it takes. The rest
 * draw their value somewhere besides their inputs - a colour swatch, a highlighted icon, an
 * image preview, an editor, a list swapped in for the chosen link type - and have that redrawn
 * the way their own widget would.
 *
 * Every applier returns the inputs whose value it changed and that still have to be told so;
 * the reset triggers 'change' on those once all fields are in place.
 *
 * @since 8.2
 */
(function($)
{
	"use strict";

	$.AviaModal = $.AviaModal || {};

	$.AviaModal.field_appliers = ( function()
	{
		/**
		 * The named inputs of a scope, grouped by name in document order. Inputs that only help
		 * the widget along (a filter box) are not values and are left out.
		 *
		 * @param {jQuery} scope
		 * @return {object}		name => [ element, ... ]
		 */
		function by_name( scope )
		{
			var groups = {};

			scope.find( 'input, select, textarea' ).not( '.avia_ignore_on_save' ).each( function()
			{
				if( this.name )
				{
					( groups[ this.name ] = groups[ this.name ] || [] ).push( this );
				}
			});

			return groups;
		}

		/**
		 * @param {*} value		what jQuery's val() returned
		 * @return {string}
		 */
		function as_text( value )
		{
			return ( null === value || 'undefined' == typeof value ) ? '' : '' + value;
		}

		/**
		 * Makes one input hold what its fresh counterpart holds.
		 *
		 * @param {Element} target		in the open window
		 * @param {Element} source		in the fresh copy
		 * @return {boolean}			whether its value changed
		 */
		function copy_input( target, source )
		{
			//	a synced spacing field keeps its followers disabled - not a value, but part of the state
			target.disabled = source.disabled;

			if( 'checkbox' == target.type || 'radio' == target.type )
			{
				if( target.checked === source.checked )
				{
					return false;
				}

				target.checked = source.checked;
				return true;
			}

			var value = $( source ).val();

			if( as_text( $( target ).val() ) === as_text( value ) )
			{
				return false;
			}

			$( target ).val( value );
			return true;
		}

		/**
		 * Copies every named input of the fresh scope into the input of the same name - and the
		 * same position among those of that name - in the open one.
		 *
		 * @param {jQuery} current
		 * @param {jQuery} fresh
		 * @return {Element[]}		the inputs that changed
		 */
		function copy_inputs( current, fresh )
		{
			var live = by_name( current ),
				changed = [];

			$.each( by_name( fresh ), function( name, sources )
			{
				var targets = live[ name ] || [],
					i;

				for( i = 0; i < sources.length && i < targets.length; i ++ )
				{
					if( copy_input( targets[ i ], sources[ i ] ) )
					{
						changed.push( targets[ i ] );
					}
				}
			});

			return changed;
		}

		/**
		 * Image, gallery, video and the like show a preview of what their hidden inputs hold,
		 * and hide their "remove" link when they hold nothing. Only the preview's contents and
		 * the links' classes are copied - never the wrapper, which other scripts add to (Image
		 * Hotspots puts its markers in there).
		 *
		 * @param {jQuery} current
		 * @param {jQuery} fresh
		 */
		function mirror_preview( current, fresh )
		{
			var previews = current.find( '.avia-builder-prev-img-container' ),
				fresh_previews = fresh.find( '.avia-builder-prev-img-container' ),
				removers = current.find( '[class*="avia-delete"]' ),
				fresh_removers = fresh.find( '[class*="avia-delete"]' );

			previews.each( function( i )
			{
				if( fresh_previews[ i ] )
				{
					this.innerHTML = fresh_previews[ i ].innerHTML;
				}
			});

			removers.each( function( i )
			{
				if( fresh_removers[ i ] )
				{
					this.className = fresh_removers[ i ].className;
				}
			});
		}

		/**
		 * Plain fields - and every field that draws a preview of its value.
		 *
		 * @param {jQuery} current
		 * @param {jQuery} fresh
		 * @return {Element[]}
		 */
		function apply_plain( current, fresh )
		{
			var changed = copy_inputs( current, fresh );

			mirror_preview( current, fresh );

			return changed;
		}

		/**
		 * A built colour picker shows its value in a swatch and in iris, which have to be told;
		 * one not built yet is only its text input. The value is written exactly as the fresh
		 * copy spells it, as iris may spell a colour its own way.
		 *
		 * @param {jQuery} current
		 * @param {jQuery} fresh
		 * @return {Element[]}
		 */
		function apply_colorpicker( current, fresh )
		{
			var input = current.find( 'input.av-colorpicker' ).first(),
				value = as_text( fresh.find( 'input.av-colorpicker' ).first().val() );

			if( ! input.length || input.val() === value )
			{
				return [];
			}

			if( input.hasClass( 'av-colorpicker-ready' ) )
			{
				if( '' === value )
				{
					current.find( '.wp-picker-clear' ).trigger( 'click' );
				}
				else
				{
					input.wpColorPicker( 'color', value );
				}
			}

			input.val( value );

			return [ input[0] ];
		}

		/**
		 * An icon is its number, its display character and its font in three hidden inputs, and
		 * the picker highlights the chosen one - found by number and font, as fontello fonts
		 * share their numbers.
		 *
		 * @param {jQuery} current
		 * @param {jQuery} fresh
		 * @return {Element[]}
		 */
		function apply_iconfont( current, fresh )
		{
			var changed = copy_inputs( current, fresh ),
				picker = current.find( '.avia_icon_select_container' ),
				inputs = picker.find( 'input[type=hidden]' ),
				icon = as_text( inputs.eq( 0 ).val() ),
				font = as_text( inputs.eq( 2 ).val() );

			$.AviaModal.fill_deferred_icons( picker );

			picker.find( '.avia-active-element' ).removeClass( 'avia-active-element' );

			picker.find( '.avia-attach-element-select' ).filter( function()
			{
				var item = $( this );

				return as_text( item.data( 'element-nr' ) ) === icon && as_text( item.data( 'element-font' ) ) === font;
			}).addClass( 'avia-active-element' );

			return changed;
		}

		/**
		 * The entry list the fresh copy would swap in for a link type, or null. The window
		 * carries one template per type, holding its own entry already chosen - printed ahead
		 * of the window's fields, so they are looked for in the whole fresh copy.
		 *
		 * @param {jQuery} fresh			the link field in the fresh copy
		 * @param {string} select_id		the link type select's id
		 * @param {string} type
		 * @return {jQuery|null}
		 */
		function fresh_entry_list( fresh, select_id, type )
		{
			var root = fresh.parents().last(),
				template = ( root.length ? root : fresh ).find( 'script' ).filter( function()
				{
					return this.id === 'avia-tmpl-' + select_id + '-' + type;
				}),
				doc = fresh[0].ownerDocument;

			if( ! template.length )
			{
				return null;
			}

			return $( doc.createElement( 'div' ) ).append( $.parseHTML( template.html(), doc, false ) );
		}

		/**
		 * A link is its type plus an entry from the list swapped in for that type. The type is
		 * changed through its own 'change', which swaps the list in and updates the fields that
		 * depend on it; then the entry is taken from the fresh copy's list for that type.
		 *
		 * @param {jQuery} current
		 * @param {jQuery} fresh
		 * @return {Element[]}
		 */
		function apply_linkpicker( current, fresh )
		{
			var type = current.find( '.template-container' ).prev( 'select' ),
				fresh_type = as_text( fresh.find( '.template-container' ).prev( 'select' ).val() ),
				list;

			if( ! type.length )
			{
				return apply_plain( current, fresh );
			}

			if( as_text( type.val() ) !== fresh_type )
			{
				type.val( fresh_type ).trigger( 'change' );
			}

			list = fresh_entry_list( fresh, type.attr( 'id' ), fresh_type );

			return list ? copy_inputs( current.find( '.template-container' ), list ) : [];
		}

		/**
		 * The visual editor keeps its own copy of the text and writes the textarea only on Save,
		 * so it is given the fresh text the way it gets text when switching to it - with
		 * paragraphs added, and list items kept tight so their indenting works. The preview and
		 * the dot learn of it from the event the editor itself sends while typing.
		 *
		 * @param {jQuery} current
		 * @param {jQuery} fresh
		 * @return {Element[]}
		 */
		function apply_tiny_mce( current, fresh )
		{
			var textarea = current.find( 'textarea' ).first(),
				value = as_text( fresh.find( 'textarea' ).first().val() ),
				editor = window.tinyMCE ? window.tinyMCE.get( textarea.attr( 'id' ) ) : null,
				html;

			textarea.val( value );

			if( ! editor || editor.isHidden() )
			{
				return [ textarea[0] ];
			}

			html = window.switchEditors.wpautop( value )
						.replace( />[.\s]+<li>/g, '><li>' )
						.replace( />[.\s]+<li /g, '><li ' )
						.replace( />[.\s]+<\/ul>/g, '></ul>' )
						.replace( />[.\s]+<\/ol>/g, '></ol>' )
						.replace( /<\/ul>[.\s]+<\/li>/g, '</ul></li>' )
						.replace( /<\/ol>[.\s]+<\/li>/g, '</ol></li>' );

			editor.setContent( html );
			textarea.trigger( 'av-update-preview-tinymce', window.switchEditors._wp_Nop( editor.getContent() ) );

			return [];
		}

		var appliers = {
			colorpicker:	apply_colorpicker,
			iconfont:		apply_iconfont,
			linkpicker:		apply_linkpicker,
			tiny_mce:		apply_tiny_mce
		};

		return {
			copy_inputs: copy_inputs,

			/**
			 * Adds the applier for a field type kept in a script of its own - lists and the table
			 * builder (avia-modal-collection-reset.js).
			 *
			 * @param {string} type				the field type, as in its container's avia-element-{type}
			 * @param {function} applier		( current, fresh ) => Element[]
			 */
			register: function( type, applier )
			{
				appliers[ type ] = applier;
			},

			/**
			 * Puts the fresh value of one field into the open window.
			 *
			 * @param {jQuery} current		the field's .avia-form-element-container in the open window
			 * @param {jQuery} fresh		its counterpart in the fresh copy
			 * @return {Element[]}			inputs to tell about their new value
			 */
			apply: function( current, fresh )
			{
				var applier = apply_plain;

				//	tested per type: a field's classes can hold other 'avia-element-' names before its type
				$.each( appliers, function( type, fn )
				{
					if( current.hasClass( 'avia-element-' + type ) )
					{
						applier = fn;
						return false;
					}
				});

				return applier( current, fresh );
			}
		};

	}() );

})( jQuery );
