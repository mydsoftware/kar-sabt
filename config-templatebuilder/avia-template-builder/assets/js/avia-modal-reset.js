/**
 * Resetting one section of an element's settings window to its defaults.
 *
 * The "changed" dot of a section (avia-modal-defaults.js) doubles as its reset control: under
 * the pointer it turns into a red ×, and a click puts every field of that section back to what
 * a freshly inserted element shows - or a fresh copy of the custom element it is based on, or
 * for one item of a list a newly added item. Nothing is kept until the window is saved;
 * closing it discards the reset like any other edit.
 *
 * The first reset in a window asks the server for that window rendered from a fresh copy
 * (Avia_Fresh_Shortcode) and keeps it; every reset copies its fields from there
 * (avia-modal-appliers.js).
 *
 * Loaded after avia-modal.js, which creates $.AviaModal and calls attach() for every section.
 *
 * @since 8.2
 */
(function($)
{
	"use strict";

	$.AviaModal = $.AviaModal || {};

	/**
	 * Holding back the work a window does after every change - the preview, the check which
	 * sections have visible fields - while many fields change at once, and doing it once when
	 * they are done. Whatever holds back calls defer() first and returns when it says so.
	 */
	$.AviaModal.batch = {

		/**
		 * @param {jQuery} modal
		 */
		begin: function( modal )
		{
			modal.data( 'av-batch', [] );
		},

		/**
		 * @param {jQuery} modal
		 * @param {function} task		run once when the batch ends, however often it is deferred
		 * @return {boolean}			true when a batch is open and the task was deferred
		 */
		defer: function( modal, task )
		{
			var queue = modal.data( 'av-batch' );

			if( ! queue )
			{
				return false;
			}

			if( -1 == $.inArray( task, queue ) )
			{
				queue.push( task );
			}

			return true;
		},

		/**
		 * @param {jQuery} modal
		 */
		end: function( modal )
		{
			var queue = modal.data( 'av-batch' ) || [];

			modal.removeData( 'av-batch' );

			$.each( queue, function( i, task )
			{
				task();
			});
		}
	};

	/**
	 * The open window rendered from a fresh copy, fetched once per window.
	 */
	$.AviaModal.fresh_window = ( function()
	{
		/**
		 * Parsed into a document of its own, so nothing in it runs or loads, and its ids - the
		 * same as the open window's - cannot be mistaken for the real ones.
		 *
		 * @param {string} response
		 * @return {jQuery}
		 */
		function parse( response )
		{
			var doc = document.implementation.createHTMLDocument( '' );

			return $( doc.createElement( 'div' ) ).append( $.parseHTML( response, doc, false ) );
		}

		/**
		 * WordPress answers '0' when the session is gone and '-1' when the nonce has expired;
		 * the window answers nothing when it cannot build a fresh copy.
		 *
		 * @param {*} response
		 * @return {boolean}
		 */
		function is_window( response )
		{
			return 'string' == typeof response && -1 == $.inArray( $.trim( response ), [ '', '0', '-1' ] );
		}

		return {

			/**
			 * @param {object} modal_obj		the window's $.AviaModal instance
			 * @return {Promise}				resolves with the fresh copy's content
			 */
			get: function( modal_obj )
			{
				var cached = modal_obj.modal.data( 'av-fresh-window' ),
					deferred;

				if( cached )
				{
					return cached;
				}

				deferred = $.Deferred();

				/*
				 * Not through the window's own fetch: its handlers close the window when anything
				 * goes wrong, and a failed reset should leave it open with everything as it was.
				 */
				$.ajax({
					type: 'POST',
					url: ajaxurl,
					data: modal_obj.fetch_data( $.extend( {}, modal_obj.options.ajax_param, { fresh: 1 } ), false ),
					success: function( response )
					{
						if( is_window( response ) )
						{
							deferred.resolve( parse( response ) );
						}
						else
						{
							deferred.reject();
						}
					},
					error: function()
					{
						deferred.reject();
					}
				});

				cached = deferred.promise();
				modal_obj.modal.data( 'av-fresh-window', cached );

				//	asked again on the next reset
				cached.fail( function()
				{
					modal_obj.modal.removeData( 'av-fresh-window' );
				});

				return cached;
			}
		};

	}() );

	$.AviaModal.section_reset = ( function()
	{
		/*
		 * The Mailchimp list builds its fields from the account's list over the API, which a
		 * fresh copy cannot stand in for.
		 */
		var not_resettable = '.avia-element-mailchimp_list';

		/**
		 * @param {jQuery} section		one .avia-modal-toggle-container-inner
		 * @return {boolean}
		 */
		function is_resettable( section )
		{
			return 0 == section.find( not_resettable ).length;
		}

		/**
		 * The fields a reset puts back: those the "changed" dot watches, single values and lists
		 * and tables alike. That leaves out what is not the user's to change - locked values,
		 * hidden bookkeeping, the custom element selector - exactly as the dot does.
		 *
		 * @param {jQuery} section
		 * @return {jQuery}
		 */
		function fields_of( section )
		{
			return section.find( '.avia-form-element-container[data-av-default], .avia-form-element-container[data-av-collection]' );
		}

		/**
		 * Brings a field's dot in line with its value.
		 *
		 * @param {jQuery} field
		 */
		function refresh_dot( field )
		{
			if( field.is( '[data-av-collection]' ) )
			{
				$.AviaModal.collection_marker.update( field );
			}
			else
			{
				$.AviaModal.modified_marker.update( field );
			}
		}

		/**
		 * The fresh copy's fields by id.
		 *
		 * @param {jQuery} fresh
		 * @return {object}
		 */
		function fields_by_id( fresh )
		{
			var map = {};

			fresh.find( '.avia-form-element-container[id]' ).each( function()
			{
				map[ this.id ] = $( this );
			});

			return map;
		}

		/**
		 * Copies every field of the section from the fresh copy, then lets the window catch up
		 * once: the fields that changed are told so - which updates the fields depending on
		 * them - and the preview and dots follow.
		 *
		 * A field the fresh copy does not have - one depending on posts or filters - is left
		 * as it is, and keeps its dot.
		 *
		 * @param {jQuery} section
		 * @param {jQuery} fresh
		 */
		function reset_fields( section, fresh )
		{
			var modal = section.closest( '.avia-modal' ),
				fields = fields_of( section ),
				counterparts = fields_by_id( fresh ),
				changed = [];

			$.AviaModal.batch.begin( modal );

			fields.each( function()
			{
				if( counterparts[ this.id ] )
				{
					changed = changed.concat( $.AviaModal.field_appliers.apply( $( this ), counterparts[ this.id ] ) );
				}
			});

			$.each( changed, function( i, input )
			{
				$( input ).trigger( 'change' );
			});

			$.AviaModal.batch.end( modal );

			fields.each( function()
			{
				refresh_dot( $( this ) );
			});
		}

		/**
		 * @param {jQuery} section		one .avia-modal-toggle-container-inner
		 * @param {jQuery} dot			its title's dot, busy while the fresh copy loads
		 */
		function run( section, dot )
		{
			var modal = section.closest( '.avia-modal' ),
				modal_obj = modal.data( 'avia_modal_object' );

			if( ! modal_obj || dot.hasClass( 'av-section-reset-busy' ) )
			{
				return;
			}

			dot.addClass( 'av-section-reset-busy' );

			//	not busy any more before anything else runs - a failing field must not leave the control dead
			$.AviaModal.fresh_window.get( modal_obj )
				.always( function()
				{
					dot.removeClass( 'av-section-reset-busy' );
				})
				.done( function( fresh )
				{
					//	closed while it loaded
					if( $.contains( document, modal[0] ) )
					{
						reset_fields( section, fresh );
					}
				})
				.fail( function()
				{
					new $.AviaModalNotification( { mode: 'error', msg: avia_modal_L10n.reset_failed } );
				});
		}

		return {
			is_resettable: is_resettable,
			run: run,

			/**
			 * Makes a section's dot its reset control - or leaves it a plain marker, with the hint
			 * saying why it is there, for a section that cannot be reset.
			 *
			 * Bound on the dot itself, not delegated: the title around it opens and closes the
			 * section on click, and must not see this one.
			 *
			 * @param {jQuery} dot			the section title's .av-option-modified-dot
			 * @param {jQuery} section		the section it belongs to
			 */
			attach: function( dot, section )
			{
				if( ! is_resettable( section ) )
				{
					dot.attr( 'data-avia-tooltip-instant', avia_modal_L10n.modified_hint );
					return;
				}

				dot.addClass( 'av-section-reset' ).attr( 'data-avia-tooltip-instant', avia_modal_L10n.reset_section_hint );

				dot.on( 'click', function( e )
				{
					e.preventDefault();
					e.stopPropagation();

					run( section, dot );
				});
			}
		};

	}() );

})( jQuery );
