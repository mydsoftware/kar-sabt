/**
 * Phone track - on phones the item sliders become one scrolling row.
 *
 * The sliders group their items into slides on the server: a slide is a wrapper holding as many
 * items as the element has columns. That grouping is fixed in the html, so on a narrow screen css
 * can only wrap those items onto more rows - which is why five products end up as 2 + 2 + 1 rows
 * inside a single slide, and a swipe jumps all five at once.
 *
 * Below the phone breakpoint we take the element over instead: the wrappers are removed from the
 * layout with display:contents (css), so every item becomes a sibling in one row that the browser
 * scrolls and snaps natively, and the arrows scroll it by one screenful.
 *
 * A slider that is already running when the viewport narrows - a window being resized, a phone
 * being turned - is frozen rather than taken apart: it has no working way to be stopped, and it
 * does not need one, because a frozen slider writes nothing. Widening again thaws it and hands
 * the element back. An element claimed before any slider started keeps its track at every width,
 * laid out from its own column count, since starting a slider there would mean waiting out the
 * image preloader with the element already emptied.
 *
 * @since 8.2
 */
( function( $ )
{
	'use strict';

	var QUERY = '(max-width: 767px)',
		SLIDERS = '.avia-content-slider-active',
		CLAIMED = 'av-phone-track';

	function is_phone()
	{
		return 'function' === typeof window.matchMedia && window.matchMedia( QUERY ).matches;
	}

	function reduced_motion()
	{
		return 'function' === typeof window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	}

	function is_rtl( track )
	{
		return 'rtl' === window.getComputedStyle( track ).direction;
	}

	function track_items( track )
	{
		return track.querySelectorAll( '.slide-entry, .products .product' );
	}

	/**
	 * Is the item completely inside the visible part of the track?
	 *
	 * Asking the items is the only reliable measure here: the scrollable width holds trailing space
	 * an item never reaches, so comparing against it keeps the next arrow lit at the end of the row,
	 * and it says nothing about which direction the page is written in.
	 */
	function fully_visible( track, item )
	{
		if( ! item )
		{
			return true;
		}

		var visible = track.getBoundingClientRect(),
			rect = item.getBoundingClientRect();

		return rect.left >= visible.left - 1 && rect.right <= visible.right + 1;
	}

	/**
	 * The arrows are hidden by css until these classes say otherwise - the slider adds them when it
	 * starts up, so a claimed element has to do it itself.
	 */
	function update_arrows( $container, track )
	{
		var items = track_items( track ),
			$arrows = $container.find( '.avia-slideshow-arrows' );

		$arrows.toggleClass( 'av-visible-prev', items.length > 0 && ! fully_visible( track, items[0] ) );
		$arrows.toggleClass( 'av-visible-next', items.length > 0 && ! fully_visible( track, items[ items.length - 1 ] ) );
	}

	/**
	 * Scrolls the track itself instead of asking for behavior:'smooth'.
	 *
	 * A smooth scroll requested from script is ignored outright in some browsers once the element
	 * snaps, and is not supported at all in older ones - both of which leave the arrows dead. An
	 * own animation behaves the same everywhere. Snapping is suspended while it runs, or it fights
	 * the animation for every frame; the position it ends on is a snap point anyway.
	 */
	function animate_scroll( track, target )
	{
		var start = track.scrollLeft,
			distance = target - start,
			duration = 350,
			began = null;

		if( reduced_motion() || ! window.requestAnimationFrame )
		{
			track.scrollLeft = target;
			return;
		}

		track.style.scrollSnapType = 'none';

		window.requestAnimationFrame( function step( now )
		{
			began = began || now;

			var progress = Math.min( 1, ( now - began ) / duration );

			//	ease out, so it settles rather than stops
			track.scrollLeft = start + distance * ( 1 - Math.pow( 1 - progress, 3 ) );

			if( progress < 1 )
			{
				window.requestAnimationFrame( step );
			}
			else
			{
				track.style.scrollSnapType = '';
			}
		} );
	}

	/**
	 * Where the track would have to stand for this item to sit at its leading edge.
	 */
	function position_of( track, item )
	{
		return track.scrollLeft + ( item.getBoundingClientRect().left - track.getBoundingClientRect().left );
	}

	function scroll_page( track, direction )
	{
		var items = track_items( track ),
			step = track.clientWidth * direction * ( is_rtl( track ) ? -1 : 1 ),
			target = track.scrollLeft + step,
			positions = [];

		//	stop at the first and the last item rather than at the edge of the scrollable area - the
		//	area is wider than the items reach, and scrolling into that space only snaps back.
		//	taking both ends from the items keeps this right when the page runs right to left, where
		//	the scroll position counts down from zero
		Array.prototype.forEach.call( items, function( item )
		{
			positions.push( position_of( track, item ) );
		} );

		if( positions.length )
		{
			target = Math.max( Math.min.apply( null, positions ), Math.min( Math.max.apply( null, positions ), target ) );
		}

		animate_scroll( track, target );
	}

	/**
	 * How many items one screen of the track shows at the current width - taken from the items,
	 * the column count lives in css and changes with the breakpoints.
	 *
	 * @since 8.3
	 */
	function per_screen( track )
	{
		var items = track_items( track ),
			first,
			gap = 0;

		if( ! items.length )
		{
			return 1;
		}

		first = items[0].getBoundingClientRect();

		if( first.width <= 0 )
		{
			return 1;
		}

		if( items.length > 1 )
		{
			gap = Math.max( 0, Math.abs( items[1].getBoundingClientRect().left - first.left ) - first.width );
		}

		return Math.max( 1, Math.round( ( track.clientWidth + gap ) / ( first.width + gap ) ) );
	}

	function page_count( track )
	{
		return Math.ceil( track_items( track ).length / per_screen( track ) );
	}

	/**
	 * The screen the track shows - the last one as soon as the last item is in view, the row can
	 * not move a full screen further there.
	 *
	 * Otherwise the item nearest to the leading edge decides. Not the first fully visible one: while
	 * the row moves between two items none of them is fully visible, and the dots would jump back
	 * to the first one for the length of every move.
	 *
	 * @since 8.3
	 */
	function current_page( track )
	{
		var items = track_items( track ),
			pages = page_count( track ),
			visible = track.getBoundingClientRect(),
			rtl = is_rtl( track ),
			nearest = 0,
			distance = Infinity,
			i,
			rect,
			d;

		if( ! items.length )
		{
			return 0;
		}

		if( fully_visible( track, items[ items.length - 1 ] ) )
		{
			return pages - 1;
		}

		for( i = 0; i < items.length; i++ )
		{
			rect = items[ i ].getBoundingClientRect();
			d = rtl ? Math.abs( rect.right - visible.right ) : Math.abs( rect.left - visible.left );

			if( d < distance )
			{
				distance = d;
				nearest = i;
			}
		}

		return Math.min( pages - 1, Math.round( nearest / per_screen( track ) ) );
	}

	/**
	 * @since 8.3
	 */
	function goto_page( track, page )
	{
		var items = track_items( track ),
			index = Math.min( items.length - 1, page * per_screen( track ) ),
			positions = [],
			target;

		if( index < 0 )
		{
			return;
		}

		Array.prototype.forEach.call( items, function( item )
		{
			positions.push( position_of( track, item ) );
		} );

		//	same limits as scroll_page()
		target = Math.max( Math.min.apply( null, positions ), Math.min( Math.max.apply( null, positions ), position_of( track, items[ index ] ) ) );

		animate_scroll( track, target );
	}

	/**
	 * The dots the server built count its slides, which is not what a swipe moves on a phone - and an
	 * element whose items fitted on one slide has none at all. A claimed element gets dots of its own,
	 * one per screen, when the element is set to show dots. They use the classes of the slider dots,
	 * so the element's dot colors apply to them.
	 *
	 * @since 8.3
	 */
	function wants_dots( $container )
	{
		return $container.hasClass( 'av-slideshow-ui' ) && ! $container.hasClass( 'av-no-slider-navigation' ) && ! $container.hasClass( 'av-control-hidden' );
	}

	function build_dots( $container, track )
	{
		var pages = wants_dots( $container ) ? page_count( track ) : 0,
			$dots = $container.find( '.av-track-dots' ),
			html = '',
			i;

		if( pages < 2 )
		{
			$dots.remove();
			return;
		}

		if( $dots.length && $dots.children().length === pages )
		{
			update_dots( $container, track );
			return;
		}

		for( i = 1; i <= pages; i++ )
		{
			html += '<a href="#' + i + '">' + i + '</a>';
		}

		$dots.remove();
		$( '<div class="avia-slideshow-dots avia-slideshow-controls av-track-dots">' + html + '</div>' ).insertAfter( track );

		update_dots( $container, track );
	}

	function update_dots( $container, track )
	{
		var $links = $container.find( '.av-track-dots a' );

		if( $links.length )
		{
			$links.removeClass( 'active' ).eq( current_page( track ) ).addClass( 'active' );
		}
	}

	/**
	 * Autorotation for a claimed element - the slider it replaces is frozen, so it would otherwise
	 * never move on a phone. Follows the element's own settings and the slider's rules: any user
	 * navigation stops it for good, hover pauses it when the element says so.
	 * Not started for visitors who asked for reduced motion.
	 *
	 * @since 8.3
	 * @param {jQuery} $container
	 * @param {Element} track
	 * @param {Object|undefined} instance		the frozen slider, if one had started
	 */
	function start_autoplay( $container, track, instance )
	{
		var options = $container.data( 'slideshow-options' ),
			timer = null,
			paused = false,
			touching = false,
			release_timer = null,
			endless,
			wrapped = false;

		if( ! options || 'object' !== typeof options || true !== options.autoplay || reduced_motion() )
		{
			return;
		}

		//	a slider that ran before the element was claimed knows whether a visitor stopped it already -
		//	its own stop sets this option, the timer object is kept after a stop and says nothing
		if( instance && instance.options && false === instance.options.autoplay )
		{
			return;
		}

		endless = 'endless' === options.loop_autoplay;

		function stop()
		{
			window.clearInterval( timer );
			window.clearTimeout( release_timer );
			$container.off( '.avphonetrackplay' );
			$( track ).off( '.avphonetrackplay' );
			track.removeEventListener( 'scroll', on_scroll );
			$container.removeData( 'avTrackAutoplay' );
		}

		function user_stop()
		{
			stop();

			//	handing the element back must not restart a rotation the visitor stopped
			if( instance )
			{
				instance.av_track_was_playing = false;

				if( instance.options )
				{
					instance.options.autoplay = false;
				}
			}
		}

		/**
		 * Only a sideways move by the visitor stops it, like a swipe stops the slider - a finger that
		 * lands on the row while scrolling the page down must not. Momentum keeps the row moving a
		 * little after the finger lifts, so the touch counts a moment longer.
		 */
		function on_scroll()
		{
			if( touching )
			{
				user_stop();
			}
		}

		function touch_start()
		{
			window.clearTimeout( release_timer );
			touching = true;
		}

		function touch_end()
		{
			window.clearTimeout( release_timer );
			release_timer = window.setTimeout( function(){ touching = false; }, 600 );
		}

		function on_wheel( event )
		{
			var e = event.originalEvent || event;

			if( Math.abs( e.deltaX || 0 ) > Math.abs( e.deltaY || 0 ) )
			{
				user_stop();
			}
		}

		function on_keydown( event )
		{
			if( /^(ArrowLeft|ArrowRight|Home|End|PageUp|PageDown)$/.test( event.key ) )
			{
				user_stop();
			}
		}

		function tick()
		{
			if( paused || touching || document.hidden || page_count( track ) < 2 )
			{
				return;
			}

			if( current_page( track ) < page_count( track ) - 1 )
			{
				scroll_page( track, 1 );
				return;
			}

			//	at the end of the row - same rules as the slider: once stops here, endless starts over
			//	and with the stopper set only for one more round
			if( ! endless || ( options.autoplay_stopper && wrapped ) )
			{
				stop();
				return;
			}

			wrapped = true;
			goto_page( track, 0 );
		}

		$( track ).on( 'pointerdown.avphonetrackplay touchstart.avphonetrackplay', touch_start );
		$( track ).on( 'pointerup.avphonetrackplay pointercancel.avphonetrackplay touchend.avphonetrackplay touchcancel.avphonetrackplay', touch_end );
		$( track ).on( 'wheel.avphonetrackplay', on_wheel );
		$( track ).on( 'keydown.avphonetrackplay', on_keydown );
		track.addEventListener( 'scroll', on_scroll, { passive: true } );

		$container.on( 'click.avphonetrackplay', '.prev-slide, .next-slide, .av-track-dots a', user_stop );

		if( options.hoverpause )
		{
			$container.on( 'mouseenter.avphonetrackplay', function(){ paused = true; } );
			$container.on( 'mouseleave.avphonetrackplay', function(){ paused = false; } );
		}

		timer = window.setInterval( tick, Math.max( 1, parseFloat( options.interval ) || 5 ) * 1000 );

		$container.data( 'avTrackAutoplay', stop );
	}

	function stop_autoplay( $container )
	{
		var stop = $container.data( 'avTrackAutoplay' );

		if( 'function' === typeof stop )
		{
			stop();
		}
	}

	function bind( $container, track )
	{
		var frame = null;

		$container.on( 'click.avphonetrack', '.prev-slide, .next-slide', function( event )
		{
			event.preventDefault();
			scroll_page( track, $( this ).hasClass( 'next-slide' ) ? 1 : -1 );
		} );

		//	@since 8.3
		$container.on( 'click.avphonetrack', '.av-track-dots a', function( event )
		{
			event.preventDefault();
			goto_page( track, $( this ).index() );
		} );

		track.addEventListener( 'scroll', function()
		{
			if( frame )
			{
				return;
			}

			frame = window.requestAnimationFrame( function()
			{
				frame = null;
				update_arrows( $container, track );
				update_dots( $container, track );
			} );
		}, { passive: true } );

		$( window ).on( 'debouncedresize.avphonetrack', function()
		{
			update_arrows( $container, track );

			//	a turned phone shows a different number of items per screen
			if( $container.hasClass( CLAIMED ) )
			{
				build_dots( $container, track );
			}
		} );
	}

	/**
	 * Freezes a slider that is running while its element becomes a track.
	 *
	 * Nothing is unbound - the slider has no way to be taken apart, and taking it apart is not
	 * needed here. Its own guard flag stops it navigating, which is what would otherwise write
	 * inline visibility onto wrappers that no longer generate a box, and the autoplay timer is
	 * stopped so it is not ticking against a frozen slider. Both are undone in resume_slider().
	 */
	function freeze_slider( instance )
	{
		if( ! instance )
		{
			return;
		}

		instance.isAnimating = true;

		//	whether it was rotating at this moment, which is not the same as whether autoplay is on:
		//	a visitor who worked the arrows has already stopped it, and it must stay stopped
		instance.av_track_was_playing = !! instance.slideshow;

		if( instance.slideshow && 'function' === typeof instance.slideshow.destroy )
		{
			instance.slideshow.destroy();
		}
	}

	function resume_slider( instance, track )
	{
		if( ! instance )
		{
			return;
		}

		instance.isAnimating = false;

		//	while frozen it kept measuring slides that had no box, and wrote the nothing it found
		//	onto the container - which only stayed invisible because the track css outranked it
		track.style.height = '';

		if( 'function' === typeof instance._setSize )
		{
			instance._setSize( true );
		}

		if( instance.av_track_was_playing && 'function' === typeof instance._startSlideshow )
		{
			instance._startSlideshow();
		}
	}

	/**
	 * @param {jQuery} $container		one slider element
	 */
	function claim( $container )
	{
		var track = $container.find( '.avia-content-slider-inner' ).first()[0];

		if( ! track || $container.hasClass( CLAIMED ) )
		{
			return;
		}

		//	how many items the element shows per screen above the phone breakpoint - the slides the
		//	server built are the only place that number exists in the markup, and they are about to
		//	stop being slides. the element stays claimed after a rotation to landscape, so without
		//	this it would have no idea how wide to make its items there.
		//	it goes into its own property: an inline value would otherwise outrank the breakpoints
		var per_slide = $container.find( '.slide-entry-wrap' ).first().children().length;

		if( per_slide > 0 )
		{
			track.style.setProperty( '--av-track-cols-default', per_slide );
		}

		var instance = $container.data( 'aviaSlider' );

		freeze_slider( instance );

		//	dropping the active class is what keeps the slider out: it is both the init selector and
		//	the hook the css uses to stack the wrappers on top of each other
		$container.removeClass( 'avia-content-slider-active' ).addClass( CLAIMED );

		//	a scrollable region needs to be reachable for people who scroll with the keyboard
		track.setAttribute( 'tabindex', '0' );

		//	display:contents drops list semantics in some browsers - the product slides are real lists
		$( track ).find( 'ul.products' ).attr( 'role', 'list' );

		//	an element that fitted its items on one slide was rendered without arrows - it keeps its
		//	scrollbar, since nothing else would tell a visitor with a mouse that the row goes on
		$container.toggleClass( 'av-track-no-arrows', 0 === $container.find( '.avia-slideshow-arrows a' ).length );

		bind( $container, track );
		update_arrows( $container, track );

		//	@since 8.3
		build_dots( $container, track );
		start_autoplay( $container, track, instance );
	}

	/**
	 * Hands the element back to the slider it was taken from.
	 *
	 * Only an element that had a slider is handed back. One that was claimed before any slider
	 * started keeps its track at every width - it is laid out from the element's own column count
	 * up there, which looks like the slider minus the animation, and starting a slider on it would
	 * mean waiting out the image preloader with the element already emptied.
	 */
	function release( $container )
	{
		var track = $container.find( '.avia-content-slider-inner' ).first()[0],
			instance = $container.data( 'aviaSlider' );

		if( ! track || ! instance || ! $container.hasClass( CLAIMED ) )
		{
			return;
		}

		$container.off( '.avphonetrack' );

		//	@since 8.3 - the slider brings its own rotation and dots back
		stop_autoplay( $container );
		$container.find( '.av-track-dots' ).remove();

		track.removeAttribute( 'tabindex' );
		track.scrollLeft = 0;

		$container.removeClass( CLAIMED ).addClass( 'avia-content-slider-active' );

		resume_slider( instance, track );
	}

	function claim_all( context )
	{
		if( ! is_phone() )
		{
			return;
		}

		$( SLIDERS, context || document ).each( function()
		{
			claim( $( this ) );
		} );
	}

	/**
	 * Every element this script looks after, claimed or not - the claim takes the class the
	 * elements are found by, so they have to be remembered rather than looked up again.
	 */
	var managed = $();

	function watch( context )
	{
		managed = managed.add( $( SLIDERS, context || document ) );
	}

	var on_phone = is_phone();

	function follow_viewport()
	{
		var phone = is_phone();

		if( phone === on_phone )
		{
			return;
		}

		on_phone = phone;

		managed.each( function()
		{
			var $container = $( this );

			if( phone )
			{
				claim( $container );
			}
			else
			{
				release( $container );
			}
		} );
	}

	//	the scripts sit in the footer, so the markup is here and the elements can be claimed before
	//	any ready handler - including the one that starts the sliders - gets to run
	watch( document );
	claim_all( document );

	//	both, because neither is reliable on its own: a media query change is the precise signal but
	//	goes undelivered in some browsers when the viewport is emulated rather than really resized,
	//	and a resize is delivered everywhere but also fires while scrolling on a phone. following it
	//	costs nothing when the answer has not changed
	if( 'function' === typeof window.matchMedia )
	{
		var phone_query = window.matchMedia( QUERY );

		if( 'function' === typeof phone_query.addEventListener )
		{
			phone_query.addEventListener( 'change', follow_viewport );
		}
		else if( 'function' === typeof phone_query.addListener )
		{
			//	older browsers, safari below 14 among them
			phone_query.addListener( follow_viewport );
		}
	}

	$( window ).on( 'resize.avphonetrack orientationchange.avphonetrack', follow_viewport );

	//	should the order ever change, or a slider be started for content loaded later
	if( $.fn.aviaSlider )
	{
		var start_slider = $.fn.aviaSlider;

		$.fn.aviaSlider = function()
		{
			var $unclaimed = this.not( '.' + CLAIMED );

			return $unclaimed.length ? start_slider.apply( $unclaimed, arguments ) : this;
		};
	}

	$( function()
	{
		if( ! $.avia_utilities || 'function' !== typeof $.avia_utilities.activate_shortcode_scripts )
		{
			return;
		}

		var activate = $.avia_utilities.activate_shortcode_scripts;

		$.avia_utilities.activate_shortcode_scripts = function( container )
		{
			watch( container );
			claim_all( container );

			return activate.apply( this, arguments );
		};
	} );

} )( jQuery );
