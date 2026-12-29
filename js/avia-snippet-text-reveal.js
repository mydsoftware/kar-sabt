// -------------------------------------------------------------------------------------------
//
// AVIA - reveal text as it scrolls into view
//
// Splits the text into words or letters and hands the timing to css: every unit carries its
// own index, and the stylesheet turns that index into a transition delay. Javascript only
// decides WHEN the animation starts, never how it runs.
//
// The trigger is a position on the screen, not a share of the element: a block taller than the
// window can never become "50% visible", and would wait forever for a threshold like that.
//
// @since 8.2
//
// -------------------------------------------------------------------------------------------

var aviaJS = aviaJS || {};

(function()
{
	"use strict";

	var CONTAINER_CLASS = 'av-reveal',
		TARGET_SELECTOR = '.av-reveal-target',
		ACTIVE_CLASS = 'av-reveal-active',
		READY_ATTRIBUTE = 'data-av-reveal-ready',
		/**
		 * Fallback for the trigger point, should the stylesheet not be loaded. Matches the
		 * point the theme's other fade in animations use.
		 */
		DEFAULT_START = 20,

		/**
		 * Beyond this many characters the text is animated word by word even when it asked
		 * for letters. Letter by letter over a paragraph is thousands of elements for an
		 * effect the eye cannot follow anyway.
		 */
		MAX_CHARS_FOR_LETTERS = 150,

		/**
		 * Class an author can add to an element to animate it on phones as well, when the
		 * theme option to switch mobile animations off is on. Same name the rest of the
		 * theme already uses.
		 */
		FORCE_CLASS = 'animate-all-devices',

		/**
		 * Elements inside the text that are left alone instead of being split apart: the icon
		 * of the elegant heading style is a single glyph and means nothing once it is cut up.
		 */
		KEEP_WHOLE = '.heading-char',

		/**
		 * Carries the un-split text for assistive technology, visually hidden. Not
		 * "screen-reader-text": that class is set to display:none elsewhere in the theme,
		 * which would hide this from screen readers along with everyone else.
		 */
		SR_TEXT_CLASS = 'av-reveal-sr-text',

		/**
		 * One observer per start position, shared by every element that asked for it.
		 */
		observers = {},

		/**
		 * Does the visitor want animations at all?
		 *
		 * @returns {boolean}
		 */
		motionAllowed = function()
		{
			return ! ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches );
		},

		/**
		 * Is the theme option that switches animations off on phones in effect here?
		 *
		 * @returns {boolean}
		 */
		mobileAnimationsOff = function()
		{
			return document.documentElement.classList.contains( 'avia_mobile' ) &&
					document.body.classList.contains( 'avia-mobile-no-animations' );
		},

		/**
		 * Everything that can stop an element from animating, in one place.
		 *
		 * @param {HTMLElement} container
		 * @returns {boolean}
		 */
		animationWanted = function( container )
		{
			if( ! motionAllowed() )
			{
				return false;
			}

			if( container.classList.contains( FORCE_CLASS ) )
			{
				return true;
			}

			return ! mobileAnimationsOff();
		},

		/**
		 * How the text is taken apart - what the element asked for, unless it is long enough
		 * that letters would be a bad trade.
		 *
		 * @param {HTMLElement} container
		 * @param {HTMLElement} target
		 * @returns {string}				'word' | 'char'
		 */
		splitMode = function( container, target )
		{
			if( ! container.classList.contains( CONTAINER_CLASS + '-char' ) )
			{
				return 'word';
			}

			return ( target.textContent || '' ).trim().length > MAX_CHARS_FOR_LETTERS ? 'word' : 'char';
		},

		/**
		 * How far up the screen the text has to travel before it starts, as a percentage of
		 * the window height. Comes from the stylesheet, so a site can move the trigger
		 * without touching javascript.
		 *
		 * @param {HTMLElement} container
		 * @returns {number}				0 - 100
		 */
		startPosition = function( container )
		{
			var value = parseFloat( window.getComputedStyle( container ).getPropertyValue( '--av-reveal-start' ) );

			if( isNaN( value ) )
			{
				return DEFAULT_START;
			}

			return Math.min( Math.max( value, 0 ), 100 );
		},

		/**
		 * Keeps the text readable for assistive technology.
		 *
		 * Every unit the splitter creates is hidden from screen readers, because text read
		 * out letter by letter is worse than no animation at all. A visually hidden copy of
		 * the original text is read instead - the screen-reader-text pattern, rather than
		 * aria-label plus role="text", because that role is invalid on the h1-h6 elements a
		 * heading can render as.
		 *
		 * Runs after the split, not before: the copy it reads from has to include the units'
		 * own text, which does not exist until the target has been taken apart.
		 *
		 * @param {HTMLElement} target
		 * @returns {void}
		 */
		markAccessible = function( target )
		{
			var copy,
				breaks,
				text,
				hidden,
				i;

			if( target.querySelector( '.' + SR_TEXT_CLASS ) )
			{
				return;
			}

			copy = target.cloneNode( true );
			breaks = copy.querySelectorAll( 'br' );

			//	a <br> contributes no text of its own, so without this the words on either
			//	side of it are announced as one run-on word
			for( i = 0; i < breaks.length; i++ )
			{
				breaks[ i ].parentNode.replaceChild( document.createTextNode( ' ' ), breaks[ i ] );
			}

			text = ( copy.textContent || '' ).replace( /\s+/g, ' ' ).trim();

			if( '' === text )
			{
				return;
			}

			hidden = document.createElement( 'span' );
			hidden.className = SR_TEXT_CLASS;
			hidden.textContent = text;

			target.appendChild( hidden );
		},

		/**
		 * Builds one animated unit: an outer box that can clip, and an inner box that moves.
		 *
		 * @param {string} text
		 * @param {number} index
		 * @returns {HTMLElement}
		 */
		createUnit = function( text, index )
		{
			var unit = document.createElement( 'span' ),
				inner = document.createElement( 'span' );

			unit.className = 'av-reveal-unit';
			unit.setAttribute( 'aria-hidden', 'true' );
			unit.style.setProperty( '--av-reveal-i', index );

			inner.textContent = text;
			unit.appendChild( inner );

			return unit;
		},

		/**
		 * Groups the units of one word, so a word is never broken across two lines.
		 *
		 * @returns {HTMLElement}
		 */
		createGroup = function()
		{
			var group = document.createElement( 'span' );

			group.className = 'av-reveal-group';
			group.setAttribute( 'aria-hidden', 'true' );

			return group;
		},

		/**
		 * Turns one word into units - one per word, or one per letter.
		 *
		 * @param {string} word
		 * @param {string} mode				'word' | 'char'
		 * @param {object} counter			carries the running index across all words
		 * @returns {HTMLElement}
		 */
		splitWord = function( word, mode, counter )
		{
			var group,
				i;

			if( 'word' === mode )
			{
				return createUnit( word, counter.index++ );
			}

			group = createGroup();

			for( i = 0; i < word.length; i++ )
			{
				group.appendChild( createUnit( word.charAt( i ), counter.index++ ) );
			}

			return group;
		},

		/**
		 * Replaces one text node with the units built from it, keeping the spaces between
		 * them as plain text so the line still breaks where it always did.
		 *
		 * @param {Text} node
		 * @param {string} mode
		 * @param {object} counter
		 * @returns {void}
		 */
		splitTextNode = function( node, mode, counter )
		{
			var tokens = ( node.nodeValue || '' ).split( /(\s+)/ ),
				fragment = document.createDocumentFragment(),
				i;

			for( i = 0; i < tokens.length; i++ )
			{
				if( '' === tokens[ i ] )
				{
					continue;
				}

				if( /^\s+$/.test( tokens[ i ] ) )
				{
					fragment.appendChild( document.createTextNode( tokens[ i ] ) );
					continue;
				}

				fragment.appendChild( splitWord( tokens[ i ], mode, counter ) );
			}

			node.parentNode.replaceChild( fragment, node );
		},

		/**
		 * Walks the element and splits every piece of text it finds.
		 *
		 * Elements are walked into rather than replaced, so a link or a bold word inside the
		 * text keeps working - only the text below them is taken apart.
		 *
		 * @param {Node} node
		 * @param {string} mode
		 * @param {object} counter
		 * @returns {void}
		 */
		walk = function( node, mode, counter )
		{
			var children,
				i;

			if( node.nodeType === 3 )
			{
				if( ( node.nodeValue || '' ).trim() )
				{
					splitTextNode( node, mode, counter );
				}

				return;
			}

			if( node.nodeType !== 1 )
			{
				return;
			}

			if( node.matches && node.matches( KEEP_WHOLE ) )
			{
				return;
			}

			//	a static copy: the walk replaces nodes as it goes
			children = [].slice.call( node.childNodes );

			for( i = 0; i < children.length; i++ )
			{
				walk( children[ i ], mode, counter );
			}
		},

		/**
		 * Splits the text of one element, once.
		 *
		 * @param {HTMLElement} target
		 * @param {string} mode
		 * @returns {void}
		 */
		splitTarget = function( target, mode )
		{
			walk( target, mode, { index: 0 } );

			markAccessible( target );
		},

		/**
		 * The observer for a given start position, created on first use.
		 *
		 * @param {number} start
		 * @returns {IntersectionObserver}
		 */
		getObserver = function( start )
		{
			var key = String( start );

			if( ! observers[ key ] )
			{
				observers[ key ] = new window.IntersectionObserver( function( entries, observer )
				{
					entries.forEach( function( entry )
					{
						if( ! entry.isIntersecting )
						{
							return;
						}

						entry.target.classList.add( ACTIVE_CLASS );
						observer.unobserve( entry.target );
					});
				}, {
					threshold: 0,
					/**
					 * The top is opened up as far as it goes on purpose. An observer only
					 * reports a CHANGE, so a visitor who jumps past the text in one go -
					 * an anchor link, a restored scroll position, a fast fling - never
					 * produces a frame where it is on screen, and the text would stay
					 * hidden for good. Reaching above the screen means "already passed"
					 * counts as reached, and it animates whether or not anyone saw it.
					 */
					rootMargin: '99999px 0px -' + start + '% 0px'
				});
			}

			return observers[ key ];
		},

		/**
		 * Reveals the text straight away, without splitting or waiting for a scroll.
		 *
		 * Used when the visitor asked for reduced motion, and whenever the browser cannot
		 * tell us what is on screen - text that never animates still has to be read.
		 *
		 * @param {HTMLElement} container
		 * @returns {void}
		 */
		revealNow = function( container )
		{
			container.classList.add( ACTIVE_CLASS );
			container.setAttribute( READY_ATTRIBUTE, '' );
		},

		/**
		 * Prepares one element and starts watching for it to scroll in.
		 *
		 * @param {HTMLElement} container
		 * @returns {void}
		 */
		prepare = function( container )
		{
			var target = container.querySelector( TARGET_SELECTOR );

			if( ! target || container.hasAttribute( READY_ATTRIBUTE ) )
			{
				return;
			}

			if( ! animationWanted( container ) || 'undefined' === typeof window.IntersectionObserver )
			{
				revealNow( container );
				return;
			}

			splitTarget( target, splitMode( container, target ) );

			//	only now may the text be shown: the units are in place and start hidden
			container.setAttribute( READY_ATTRIBUTE, '' );

			getObserver( startPosition( container ) ).observe( container );
		};

	/**
	 * Prepares every element in a container that asked to be animated in.
	 *
	 * @since 8.2
	 * @param {HTMLElement|Document} [root]		defaults to the whole document
	 * @returns {void}
	 */
	aviaJS.aviaTextReveal = function( root )
	{
		var scope = root && root.querySelectorAll ? root : document,
			found = scope.querySelectorAll( '.' + CONTAINER_CLASS ),
			i;

		for( i = 0; i < found.length; i++ )
		{
			try
			{
				prepare( found[ i ] );
			}
			catch( e )
			{
				//	text that cannot be split is still text that has to be read
				revealNow( found[ i ] );

				if( window.console && window.console.warn )
				{
					window.console.warn( 'Avia text reveal: showing the text unanimated.', e );
				}
			}
		}
	};

	//	runs while the page is still parsing, so the text is never painted unsplit
	aviaJS.aviaTextReveal();

}());
