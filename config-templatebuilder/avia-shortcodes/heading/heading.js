// -------------------------------------------------------------------------------------------
//
// AVIA Special Heading - fit to container width
//
// Enlarges a heading until it fills the width of its container. The font size can only be
// calculated once the text has been laid out with the actual font, so it is measured here
// instead of being written into the stylesheet.
//
// The heading is hidden by css until the first pass has run (see heading.css), and this file
// is loaded in the footer, so the fitted size is in place before the first paint.
//
// Reads and writes are kept apart on purpose: all headings are prepared, then all of them are
// measured, then all of them are resized. That way a page full of fitted headings costs the
// same two layout calculations as a single one.
//
// @since 8.2
//
// -------------------------------------------------------------------------------------------

var aviaJS = aviaJS || {};

(function()
{
	"use strict";

	var CONTAINER_CLASS = 'av-fit-width',
		DONE_CLASS = 'av-fit-done',
		HEADING_SELECTOR = '.av-special-heading-tag',
		MIN_FALLBACK = 10,
		MAX_FALLBACK = 1100,

		/**
		 * Tolerance in px. Below that a further pass is not worth a layout calculation.
		 */
		TOLERANCE = 0.5,

		/**
		 * Scaling a font is very nearly, but not exactly, linear. Aiming a px short of the
		 * container keeps the rounding of the font renderer from pushing the last glyph
		 * over the edge, at a cost no one can see.
		 */
		SAFETY = 1,

		/**
		 * How often a heading may be measured and resized before we settle for what we got.
		 * Two passes are the normal case, the cap only catches a font whose metrics do not
		 * scale evenly.
		 */
		MAX_PASSES = 4,

		/**
		 * Every heading we watch. A heading stays on the page for its lifetime, so entries
		 * are added but never removed.
		 */
		items = [],

		frame = null,

		/**
		 * Reads a numeric custom property from a computed style.
		 *
		 * @param {CSSStyleDeclaration} styles
		 * @param {string} property
		 * @param {number} fallback
		 * @returns {number}
		 */
		readNumber = function( styles, property, fallback )
		{
			var value = parseFloat( styles.getPropertyValue( property ) );

			return isNaN( value ) ? fallback : value;
		},

		/**
		 * Tells if the option is active for the viewport we are currently at.
		 *
		 * The breakpoints live in the generated css (--av-fit-active), so they are not
		 * repeated here.
		 *
		 * @param {CSSStyleDeclaration} styles		computed styles of the container
		 * @returns {boolean}
		 */
		isActive = function( styles )
		{
			return '1' === styles.getPropertyValue( '--av-fit-active' ).trim();
		},

		/**
		 * The width the heading may use, without the padding of its container.
		 *
		 * @param {HTMLElement} container
		 * @param {CSSStyleDeclaration} styles
		 * @returns {number}
		 */
		availableWidth = function( container, styles )
		{
			var width = container.getBoundingClientRect().width,
				left = parseFloat( styles.paddingLeft ) || 0,
				right = parseFloat( styles.paddingRight ) || 0;

			return Math.max( 0, width - left - right );
		},

		/**
		 * The font size that makes a text of naturalWidth fill availableWidth.
		 *
		 * Scaling text is linear, so a single division gets us there - the caller repeats
		 * the pass to even out the rounding of the font renderer.
		 *
		 * @param {number} available
		 * @param {number} natural			width the text occupies at currentSize
		 * @param {number} currentSize
		 * @param {number} min
		 * @param {number} max
		 * @returns {number}
		 */
		calculateFitSize = function( available, natural, currentSize, min, max )
		{
			if( available <= 0 || natural <= 0 || currentSize <= 0 )
			{
				return currentSize;
			}

			return Math.min( Math.max( min, available / natural * currentSize ), max );
		},

		/**
		 * Puts the heading into the state we can measure it in: one line, only as wide as
		 * the text itself.
		 *
		 * @param {HTMLElement} heading
		 * @returns {void}
		 */
		prepareForMeasuring = function( heading )
		{
			heading.style.whiteSpace = 'nowrap';
			heading.style.width = 'max-content';
			heading.style.maxWidth = 'none';
		},

		/**
		 * Writes the calculated size and hands the layout back to the stylesheet.
		 *
		 * A heading that hit its minimum size is allowed to wrap again - at that point the
		 * text no longer fits on one line and wrapping reads better than an overflow.
		 *
		 * @param {HTMLElement} heading
		 * @param {number} size
		 * @param {number} min
		 * @returns {void}
		 */
		applyFitSize = function( heading, size, min )
		{
			heading.style.fontSize = size + 'px';
			heading.style.whiteSpace = size <= min ? 'normal' : 'nowrap';
			heading.style.width = '';
			heading.style.maxWidth = '';
		},

		/**
		 * Removes everything we ever wrote, so the size from the stylesheet applies again.
		 *
		 * @param {HTMLElement} heading
		 * @returns {void}
		 */
		clearFitSize = function( heading )
		{
			heading.style.fontSize = '';
			heading.style.whiteSpace = '';
			heading.style.width = '';
			heading.style.maxWidth = '';
		},

		/**
		 * Collects what the container tells us about a heading, and returns the ones that
		 * have to be resized.
		 *
		 * Headings the option is switched off for at this viewport are reset here, headings
		 * without a measurable container - inside a closed tab or toggle - are skipped and
		 * picked up again by the resize handler.
		 *
		 * @returns {Array}
		 */
		readSettings = function()
		{
			var pending = [];

			items.forEach( function( item )
			{
				var styles = window.getComputedStyle( item.container );

				item.available = availableWidth( item.container, styles );
				item.width = item.available;
				item.min = readNumber( styles, '--av-fit-min', MIN_FALLBACK );
				item.max = readNumber( styles, '--av-fit-max', MAX_FALLBACK );
				item.active = isActive( styles );

				if( item.active && item.available > 0 )
				{
					pending.push( item );
				}
			});

			return pending;
		},

		/**
		 * Resets every heading the option is not active for.
		 *
		 * @returns {void}
		 */
		clearInactive = function()
		{
			items.forEach( function( item )
			{
				if( ! item.active )
				{
					clearFitSize( item.heading );
				}
			});
		},

		/**
		 * Measures the width the text occupies on a single line at its current font size.
		 *
		 * @param {Array} pending
		 * @returns {void}
		 */
		measureAll = function( pending )
		{
			pending.forEach( function( item )
			{
				item.currentSize = parseFloat( window.getComputedStyle( item.heading ).fontSize );
				item.natural = item.heading.getBoundingClientRect().width;
			});
		},

		/**
		 * Applies the calculated size and returns whether a further pass could improve it.
		 *
		 * @param {Array} pending
		 * @returns {boolean}
		 */
		resizeAll = function( pending )
		{
			var again = false;

			pending.forEach( function( item )
			{
				var target = Math.max( 0, item.available - SAFETY ),
					size = calculateFitSize( target, item.natural, item.currentSize, item.min, item.max );

				applyFitSize( item.heading, size, item.min );

				if( Math.abs( target - item.natural ) > TOLERANCE && size > item.min && size < item.max )
				{
					again = true;
				}
			});

			return again;
		},

		/**
		 * One complete measure and resize pass over all headings.
		 *
		 * @returns {boolean}				true when another pass could improve the result
		 */
		runPass = function()
		{
			var pending = readSettings();

			clearInactive();

			if( 0 === pending.length )
			{
				return false;
			}

			pending.forEach( function( item )
			{
				prepareForMeasuring( item.heading );
			});

			measureAll( pending );

			return resizeAll( pending );
		},

		/**
		 * Reveals every heading we have taken over.
		 *
		 * A heading we could not measure is revealed as well - being visible at the wrong
		 * size beats staying invisible.
		 *
		 * @returns {void}
		 */
		reveal = function()
		{
			items.forEach( function( item )
			{
				item.container.classList.add( DONE_CLASS );
			});
		},

		/**
		 * Fits all headings and reveals them.
		 *
		 * @returns {void}
		 */
		fitAll = function()
		{
			var passes = 0;

			frame = null;

			try
			{
				//	each pass measures what the last one did, so the loop ends as soon as a
				//	heading came out the size it was asked for
				while( passes < MAX_PASSES && runPass() )
				{
					passes++;
				}
			}
			finally
			{
				reveal();
			}
		},

		/**
		 * Queues a run for the next animation frame.
		 *
		 * @returns {void}
		 */
		scheduleFit = function()
		{
			if( null !== frame )
			{
				return;
			}

			frame = window.requestAnimationFrame( fitAll );
		},

		/**
		 * Reacts to a container that changed its width.
		 *
		 * Every resize we do ourselves changes the height of the container as well, so only
		 * a new width is worth a new pass.
		 *
		 * @param {object} item
		 * @returns {void}
		 */
		onContainerResize = function( item )
		{
			var current = availableWidth( item.container, window.getComputedStyle( item.container ) );

			if( Math.abs( current - item.width ) > TOLERANCE )
			{
				scheduleFit();
			}
		},

		/**
		 * Watches one heading for the changes that invalidate its size: its container gets
		 * resized, or the text is replaced (dynamic content, translation plugins).
		 *
		 * @param {object} item
		 * @returns {void}
		 */
		observe = function( item )
		{
			//	the observers are kept on the item on purpose - an observer nothing points
			//	at can be collected by the browser and would stop reporting
			if( 'undefined' !== typeof window.ResizeObserver )
			{
				item.resizeObserver = new window.ResizeObserver( function()
				{
					onContainerResize( item );
				});

				item.resizeObserver.observe( item.container );
			}

			if( 'undefined' !== typeof window.MutationObserver )
			{
				item.textObserver = new window.MutationObserver( scheduleFit );

				item.textObserver.observe( item.heading, {
										subtree: true,
										childList: true,
										characterData: true
									});
			}
		},

		/**
		 * Registers a container, unless it is already known.
		 *
		 * @param {HTMLElement} container
		 * @returns {void}
		 */
		add = function( container )
		{
			var heading = container.querySelector( HEADING_SELECTOR ),
				item;

			if( ! heading || container.aviaFitTextItem )
			{
				return;
			}

			item = {
					container: container,
					heading: heading,
					width: 0
				};

			container.aviaFitTextItem = item;
			items.push( item );

			observe( item );
		};

	/**
	 * Turns whatever a caller passes for a container into something to search in.
	 *
	 * @param {string|HTMLElement|Document|jQuery} [container]
	 * @returns {HTMLElement|Document}
	 */
	function searchRoot( container )
	{
		if( ! container )
		{
			return document;
		}

		if( 'string' === typeof container )
		{
			return document.querySelector( container ) || document;
		}

		//	a jQuery object hands out its first element
		if( ! container.querySelectorAll && container[0] )
		{
			return container[0];
		}

		return container.querySelectorAll ? container : document;
	}

	/**
	 * Registers all headings found in a container and fits them.
	 *
	 * @since 8.2
	 * @param {string|HTMLElement|Document|jQuery} [container]		defaults to the whole document
	 * @returns {void}
	 */
	aviaJS.aviaFitText = function( container )
	{
		var found = searchRoot( container ).querySelectorAll( '.' + CONTAINER_CLASS ),
			i;

		for( i = 0; i < found.length; i++ )
		{
			add( found[ i ] );
		}

		fitAll();
	};

	/**
	 * The size that makes a text fill the width it is given.
	 *
	 * Public because it is the one part of the fitting that can be reasoned about
	 * without a browser, and because a second element that wants to stretch its text
	 * should use the same arithmetic.
	 *
	 * @since 8.2
	 */
	aviaJS.aviaFitText.calculateSize = calculateFitSize;

	//	runs while the page is still parsing, so the fitted size is painted right away
	aviaJS.aviaFitText();

	//	webfonts change the width of the text - refit once they are in
	if( document.fonts && document.fonts.ready )
	{
		document.fonts.ready.then( scheduleFit );
	}

	/**
	 * jQuery is only needed to reach the theme: the entry point the shortcode
	 * initialisation calls, and two events jQuery alone can hear. Everything above
	 * runs without it.
	 */
	if( window.jQuery )
	{
		window.jQuery.fn.aviaFitText = function()
		{
			this.each( function()
			{
				add( this );
			});

			fitAll();

			return this;
		};

		window.jQuery( window ).on( 'debouncedresize av-height-change', scheduleFit );
	}

}());
