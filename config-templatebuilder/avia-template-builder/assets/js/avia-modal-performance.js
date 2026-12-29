/**
 * Keeping an element's settings window responsive while options change.
 *
 * Previews: the element preview and the divider preview ask the server for a fresh rendering
 * on every 'change'. One click can fire many: an option that shows other fields makes the
 * window fire 'change' on every checkbox and select in them. Each used to send its own request
 * - eleven for the column's "Custom Margins" - which queued on the server and redrew the
 * preview over and over for seconds. Calls arriving together now send one request, and an
 * answer that arrives after a newer request was sent is ignored, so a late one cannot
 * overwrite the latest preview.
 *
 * Pickers: colour pickers and large icon sets are built only once they are shown. They used to
 * be found by watching every class and style change in the window and then asking each unbuilt
 * picker whether it was visible - and every such question made the browser recalculate the
 * styles of the whole page, on each hover, tooltip or dot. The browser now reports when one
 * comes into view instead.
 *
 * Block editor: a selected block keeps its toolbar in place by measuring it on every frame.
 * Cheap while nothing moves - but after every change in the settings window each of those
 * frames first recalculated the styles of the whole page. The selection is cleared while a
 * settings window opens; the window covers the editor anyway.
 *
 * @since 8.3
 */
(function($)
{
	"use strict";

	$.AviaModal = $.AviaModal || {};

	$.AviaModal.preview_requests = {

		/**
		 * A function that runs the task once, a moment after the last of a burst of calls. The
		 * events of one click arrive within the same moment, so a click still updates at once.
		 *
		 * @param {function} task
		 * @param {number} [wait]		milliseconds of quiet before the task runs
		 * @return {function}
		 */
		coalesce: function( task, wait )
		{
			var timer = false;

			return function()
			{
				clearTimeout( timer );
				timer = setTimeout( task, 'undefined' == typeof wait ? 50 : wait );
			};
		},

		/**
		 * Numbers requests, so an answer can tell whether a newer request was sent after it.
		 *
		 * @return {object}		next() starts a request and returns its number; is_latest( number )
		 */
		sequence: function()
		{
			var latest = 0;

			return {
				next: function()
				{
					return ++latest;
				},

				is_latest: function( number )
				{
					return number === latest;
				}
			};
		}
	};

	/**
	 * Runs the callback once for each element, the first time it is shown - opened section,
	 * selected tab, revealed by another option - and within reach of the screen. No checks on
	 * every change: the browser reports it.
	 *
	 * @since 8.2.2
	 * @param {jQuery} elements
	 * @param {function} callback		( jQuery element )
	 * @return {IntersectionObserver|null}	to disconnect when the window closes; null when every
	 *										element was handled at once (old browsers)
	 */
	$.AviaModal.when_shown = function( elements, callback )
	{
		var observer;

		if( ! window.IntersectionObserver )
		{
			elements.each( function()
			{
				callback( $( this ) );
			});

			return null;
		}

		observer = new IntersectionObserver( function( entries )
		{
			$.each( entries, function( i, entry )
			{
				if( entry.isIntersecting )
				{
					observer.unobserve( entry.target );
					callback( $( entry.target ) );
				}
			});
		}, { rootMargin: '200px 0px' } );

		elements.each( function()
		{
			observer.observe( this );
		});

		return observer;
	};

	/**
	 * Clears the block editor's block selection, which stops its per-frame toolbar measuring.
	 * Nothing to do on the classic editor.
	 */
	$( document ).on( 'avia_modal_finished', function()
	{
		var editor = window.wp && window.wp.data ? window.wp.data.dispatch( 'core/block-editor' ) : null;

		if( editor && 'function' == typeof editor.clearSelectedBlock )
		{
			editor.clearSelectedBlock();
		}
	});

})( jQuery );
