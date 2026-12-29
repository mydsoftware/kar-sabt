/**
 * RTL sidebar panel chrome sync for karsabt ALB (karsabt 8+).
 *
 * When not in fullscreen the panel must clear the WP admin menu (160px / 36px folded).
 * karsabt core JS can reset --av-alb-chrome-start to 0 — this script keeps it correct.
 */
( function ()
{
	'use strict';

	var panelSelector = '.avia-fixed-controls.avia-alb-panel-side',
		handleSelector = '.avia-alb-panel-resize',
		topSelectors = [ '.interface-interface-skeleton__header', '#wpadminbar' ],
		menuSelectors = [ '#adminmenuwrap', '#adminmenuback', '#adminmenumain' ],
		syncTimer = null,
		settling = false,
		lastTop = null,
		lastStart = null,
		panelObserver = null;

	function isRtl()
	{
		return 'rtl' === ( document.documentElement.getAttribute( 'dir' ) || '' ).toLowerCase();
	}

	function isBlockEditor()
	{
		return document.body && document.body.classList.contains( 'block-editor-page' );
	}

	function isVisible( el )
	{
		if( ! el )
		{
			return false;
		}

		var rect = el.getBoundingClientRect(),
			style = window.getComputedStyle( el );

		if( rect.width <= 0 || rect.height <= 0 )
		{
			return false;
		}

		if( 'none' === style.display || 'hidden' === style.visibility )
		{
			return false;
		}

		return true;
	}

	function isFullscreenMode()
	{
		try
		{
			if( window.wp && wp.data && wp.data.select( 'core/preferences' ) &&
				'function' === typeof wp.data.select( 'core/preferences' ).get )
			{
				return !! wp.data.select( 'core/preferences' ).get( 'core/edit-post', 'fullscreenMode' );
			}

			if( window.wp && wp.data && wp.data.select( 'core/edit-post' ) &&
				'function' === typeof wp.data.select( 'core/edit-post' ).isFeatureActive )
			{
				return !! wp.data.select( 'core/edit-post' ).isFeatureActive( 'fullscreenMode' );
			}
		}
		catch( e )
		{
		}

		return document.body.classList.contains( 'is-fullscreen-mode' );
	}

	/**
	 * Distance from the viewport inline-start edge to the builder — equals admin menu width in RTL.
	 */
	function measureAdminMenuOffset()
	{
		var i, el, rect, found = 0;

		if( isFullscreenMode() )
		{
			return 0;
		}

		for( i = 0; i < menuSelectors.length; i++ )
		{
			el = document.querySelector( menuSelectors[i] );

			if( ! isVisible( el ) )
			{
				continue;
			}

			rect = el.getBoundingClientRect();

			if( isRtl() )
			{
				found = Math.max( found, Math.round( rect.width ) );
				found = Math.max( found, Math.round( window.innerWidth - rect.left ) );
			}
			else
			{
				found = Math.max( found, Math.round( rect.right ) );
			}
		}

		return found;
	}

	function measureFromSkeleton()
	{
		var skeleton = document.querySelector( '.interface-interface-skeleton' );

		if( ! skeleton || ! isBlockEditor() )
		{
			return null;
		}

		var rect = skeleton.getBoundingClientRect();

		if( rect.width <= 0 || rect.height <= 0 )
		{
			return null;
		}

		var top = Math.max( 0, Math.round( rect.top ) ),
			start;

		if( isRtl() )
		{
			start = Math.max( 0, Math.round( window.innerWidth - rect.right ) );
		}
		else
		{
			start = Math.max( 0, Math.round( rect.left ) );
		}

		return { top: top, start: start };
	}

	function measureTop()
	{
		var found = 0,
			i, el, rect,
			skeleton = measureFromSkeleton();

		if( skeleton && skeleton.top > 0 )
		{
			found = skeleton.top;
		}

		for( i = 0; i < topSelectors.length; i++ )
		{
			el = document.querySelector( topSelectors[i] );

			if( ! isVisible( el ) )
			{
				continue;
			}

			rect = el.getBoundingClientRect();

			if( rect.bottom > found )
			{
				found = rect.bottom;
			}
		}

		return Math.round( found );
	}

	function measureOffsets()
	{
		var menuOffset = measureAdminMenuOffset(),
			skeleton = measureFromSkeleton(),
			top, start;

		if( isFullscreenMode() )
		{
			if( skeleton )
			{
				top = skeleton.top;
				start = skeleton.start;
			}
			else
			{
				top = measureTop();
				start = 0;
			}
		}
		else if( skeleton )
		{
			top = skeleton.top;
			start = skeleton.start;
		}
		else
		{
			top = measureTop();
			start = menuOffset;
		}

		if( ! isFullscreenMode() && menuOffset > 0 )
		{
			start = Math.max( start, menuOffset );
		}

		return { top: top, start: start };
	}

	function applyOffsets( panel, top, start )
	{
		var handle = document.querySelector( handleSelector );

		panel.style.setProperty( '--av-alb-chrome-top', top + 'px' );
		panel.style.setProperty( '--av-alb-chrome-start', start + 'px' );

		if( handle )
		{
			handle.style.setProperty( '--av-alb-chrome-top', top + 'px' );
			handle.style.setProperty( '--av-alb-chrome-start', start + 'px' );
		}

		panel.classList.add( 'avia-alb-panel-ready' );

		window.requestAnimationFrame( function()
		{
			panel.classList.add( 'avia-alb-panel-animated' );
		} );
	}

	function syncPanelChrome( force )
	{
		var panel = document.querySelector( panelSelector ),
			offsets;

		if( ! panel )
		{
			return false;
		}

		offsets = measureOffsets();

		if( force || offsets.top !== lastTop || offsets.start !== lastStart )
		{
			lastTop = offsets.top;
			lastStart = offsets.start;
			applyOffsets( panel, offsets.top, offsets.start );
			return true;
		}

		return false;
	}

	function scheduleSync()
	{
		if( syncTimer )
		{
			window.cancelAnimationFrame( syncTimer );
		}

		syncTimer = window.requestAnimationFrame( function()
		{
			syncTimer = null;
			syncPanelChrome( true );
		} );
	}

	function settleSync()
	{
		var unchanged = 0,
			frames = 0,
			finished = false;

		if( settling )
		{
			return;
		}

		settling = true;

		function finish()
		{
			if( finished )
			{
				return;
			}

			finished = true;
			settling = false;
			syncPanelChrome( true );
		}

		setTimeout( finish, 3000 );

		function step()
		{
			if( finished )
			{
				return;
			}

			if( syncPanelChrome( true ) )
			{
				unchanged = 0;
			}
			else
			{
				unchanged++;
			}

			frames++;

			if( unchanged >= 15 || frames >= 120 )
			{
				finish();
				return;
			}

			window.requestAnimationFrame( step );
		}

		step();
	}

	function burstSync()
	{
		syncPanelChrome( true );
		settleSync();
		setTimeout( settleSync, 400 );
		setTimeout( settleSync, 900 );
		setTimeout( settleSync, 1800 );
	}

	function watchPanelStyle( panel )
	{
		if( ! panel || typeof MutationObserver === 'undefined' )
		{
			return;
		}

		if( panelObserver )
		{
			panelObserver.disconnect();
		}

		panelObserver = new MutationObserver( function()
		{
			if( isFullscreenMode() )
			{
				return;
			}

			var menuOffset = measureAdminMenuOffset(),
				current = parseFloat( panel.style.getPropertyValue( '--av-alb-chrome-start' ) ) || 0;

			if( menuOffset > 0 && current < menuOffset - 2 )
			{
				syncPanelChrome( true );
			}
		} );

		panelObserver.observe( panel, { attributes: true, attributeFilter: [ 'style' ] } );
	}

	function watchClassChanges( element )
	{
		if( ! element || typeof MutationObserver === 'undefined' )
		{
			return;
		}

		var lastClass = element.className;

		new MutationObserver( function ()
		{
			if( element.className === lastClass )
			{
				return;
			}

			lastClass = element.className;
			burstSync();
		} ).observe( element, { attributes: true, attributeFilter: [ 'class' ] } );
	}

	function watchFullscreenPreference()
	{
		if( ! window.wp || ! wp.data || 'function' !== typeof wp.data.subscribe )
		{
			return;
		}

		var lastFullscreen = isFullscreenMode();

		wp.data.subscribe( function ()
		{
			var now = isFullscreenMode();

			if( now === lastFullscreen )
			{
				return;
			}

			lastFullscreen = now;
			burstSync();
		} );
	}

	function init()
	{
		var panel;

		if( ! document.body || ! document.body.classList.contains( 'avia-alb-panel-sidebar' ) || ! isBlockEditor() )
		{
			return;
		}

		watchClassChanges( document.body );
		watchClassChanges( document.documentElement );
		watchFullscreenPreference();
		window.addEventListener( 'resize', scheduleSync );

		if( document.readyState === 'complete' )
		{
			burstSync();
		}
		else
		{
			window.addEventListener( 'load', burstSync );
		}

		var attempts = 0,
			waitForPanel = window.setInterval( function()
			{
				attempts++;
				panel = document.querySelector( panelSelector );

				if( panel )
				{
					window.clearInterval( waitForPanel );
					watchPanelStyle( panel );
					burstSync();
				}
				else if( attempts >= 50 )
				{
					window.clearInterval( waitForPanel );
				}
			}, 100 );

		/* Safety net while not fullscreen — catches late overwrites from karsabt core JS. */
		window.setInterval( function()
		{
			if( isFullscreenMode() )
			{
				return;
			}

			panel = document.querySelector( panelSelector );

			if( ! panel )
			{
				return;
			}

			var menuOffset = measureAdminMenuOffset(),
				current = parseFloat( panel.style.getPropertyValue( '--av-alb-chrome-start' ) ) || 0;

			if( menuOffset > 0 && current < menuOffset - 2 )
			{
				syncPanelChrome( true );
			}
		}, 800 );
	}

	if( document.readyState === 'loading' )
	{
		document.addEventListener( 'DOMContentLoaded', init );
	}
	else
	{
		init();
	}

}() );
