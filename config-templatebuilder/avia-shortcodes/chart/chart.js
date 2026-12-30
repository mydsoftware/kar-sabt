/*
 * ALB Shortcode chart implementation
 *
 * @since 5.3
 */
(function($)
{
	"use strict";

	$.fn.aviaChart = function( options )
	{
		if( ! this.length )
		{
			return;
		}

		return this.each( function()
		{
			var container = $( this ),
				config = container.data( 'chart_config' ),
				context = container.find( '.avia-chart').first(),
				chart = null;

			if( ! context.length || 'undefined' == typeof( config ) )
			{
				return;
			}

			/**
			 * jQuery returns the raw string when the attribute is no valid json - skip this chart only,
			 * an exception would stop all following charts on the page
			 *
			 * @since 8.3
			 */
			if( 'object' != typeof( config ) || null === config )
			{
				console.warn( 'Kar-Sabt Chart: invalid chart configuration - chart skipped', this );
				return;
			}

			try
			{
				chart = new Chart( context, config );
			}
			catch( e )
			{
				console.warn( 'Kar-Sabt Chart: chart could not be created', this, e );
			}
		});
	};

	$( function()
	{
		$('.avia-chart-container').aviaChart();
	});

}(jQuery));

