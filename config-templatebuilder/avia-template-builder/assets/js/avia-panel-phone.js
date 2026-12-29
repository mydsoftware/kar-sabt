/**
 * Folds the element sidebar to its top row on phones.
 *
 * On a phone the panel cannot sit beside the page, so it lies over it - and open, it covers half
 * the screen. Most visits on a phone are to change something already on the page, a link or a
 * text, which needs the canvas and not the list of elements. So the list stays folded until the
 * elements button opens it, and folds again as soon as an element has been added - the way the
 * block editor's inserter behaves on a small screen.
 *
 * Only the state lives here. Every rule that uses it sits inside the stylesheet's 782px media
 * query, so the class is set at every width without a wider screen noticing, and turning a tablet
 * across the breakpoint needs nothing from this file. A phone always starts folded: the state is
 * not remembered.
 *
 * @since 8.3.1
 */

(function( $ )
{
	'use strict';

	var panel_selector = '.avia-fixed-controls.avia-alb-panel-side',
		row_selector = '.avia-alb-panel-row',
		titles_selector = '.avia-tab-title-container',
		search_selector = '.avia-alb-panel-filter',
		folded_class = 'avia-alb-panel-folded',
		toggle_class = 'avia-alb-panel-toggle',
		//	what aria-controls points at - the headings and their sections
		titles_id = 'avia-alb-panel-elements',
		phone_query = '(max-width: 782px)';

	$( function()
	{
		var panel = document.querySelector( panel_selector ),
			row = panel ? panel.querySelector( row_selector ) : null,
			titles = panel ? panel.querySelector( titles_selector ) : null;

		if( ! row || ! titles )
		{
			return;
		}

		if( ! titles.id )
		{
			titles.id = titles_id;
		}

		var toggle = build_toggle( titles.id );

		row.appendChild( toggle );

		set_folded( panel, toggle, true );
		bind( panel, row, toggle );
	});

	function translate( key, fallback )
	{
		if( window.AviaBuilderPanelL10n && AviaBuilderPanelL10n[ key ] )
		{
			return AviaBuilderPanelL10n[ key ];
		}

		return fallback;
	}

	function build_toggle( controls_id )
	{
		var toggle = document.createElement( 'button' );

		toggle.type = 'button';
		toggle.className = toggle_class;
		toggle.textContent = translate( 'elements', 'Elements' );
		toggle.setAttribute( 'aria-controls', controls_id );

		return toggle;
	}

	function is_folded( panel )
	{
		return panel.classList.contains( folded_class );
	}

	function set_folded( panel, toggle, folded )
	{
		panel.classList.toggle( folded_class, folded );
		toggle.setAttribute( 'aria-expanded', folded ? 'false' : 'true' );
		toggle.setAttribute( 'aria-label', folded ? translate( 'show_elements', 'Show elements' ) : translate( 'hide_elements', 'Hide elements' ) );
	}

	/**
	 * Folds the panel and, when that hid whatever had focus, hands it to the elements button - the
	 * element button just tapped is gone from the screen, and focus left on it would be lost.
	 */
	function fold( panel, toggle )
	{
		var active = document.activeElement,
			had_focus = active && active !== toggle && panel.contains( active ) && ! active.matches( search_selector );

		set_folded( panel, toggle, true );

		if( had_focus && window.matchMedia( phone_query ).matches )
		{
			toggle.focus();
		}
	}

	function bind( panel, row, toggle )
	{
		toggle.addEventListener( 'click', function( event )
		{
			event.preventDefault();
			set_folded( panel, toggle, ! is_folded( panel ) );
		});

		/*
		 * Typing a search into a folded panel would filter a list nobody can see, so the first
		 * character opens it. Focusing the field does not: on a phone the keyboard already takes half
		 * the screen, and the list should only take the rest once there is something to show.
		 *
		 * Listened for on the row, so it does not matter which script added the field first.
		 */
		row.addEventListener( 'input', function( event )
		{
			if( event.target.matches( search_selector ) && '' !== event.target.value && is_folded( panel ) )
			{
				set_folded( panel, toggle, false );
			}
		});

		/*
		 * Escape inside the search field only clears the search - the field stops the key there - so
		 * this is Escape anywhere else in the open panel.
		 */
		panel.addEventListener( 'keydown', function( event )
		{
			if( 'Escape' !== event.key || is_folded( panel ) || ! window.matchMedia( phone_query ).matches )
			{
				return;
			}

			set_folded( panel, toggle, true );
			toggle.focus();
		});

		/*
		 * The builder says when something arrived on the canvas - from the panel, from a template, or
		 * the page's own content when it first loads. A jQuery event, so it is listened for through
		 * jQuery: addEventListener never sees one.
		 */
		$( document.body ).on( 'av-element-to-editor', function()
		{
			fold( panel, toggle );
		});
	}

})( jQuery );
