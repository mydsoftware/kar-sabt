/**
 * Resetting the fields that hold many values - a list of items, the table builder - as part of
 * a section reset (avia-modal-reset.js). Both are replaced as a whole by the fresh copy's.
 *
 * Other scripts hang state off a list's items and the table's cells (Image Hotspots keeps a
 * marker per item, the custom element editor keeps data on the first item), and the scripts
 * that edit them keep hold of their outer element. So the outer element stays, the builder's
 * own item events are fired as items go and come, and that state is handed on.
 *
 * @since 8.2
 */
(function($)
{
	"use strict";

	$.AviaModal = $.AviaModal || {};

	/*
	 * What the custom element editor keeps on the first item of a list (avia-modal.js,
	 * fetch_ajax_content) - lost with that item unless handed to the new first one.
	 */
	var editor_data_keys = [ 'element_id', 'element_post_type', 'custom_is_item', 'custom_modal_title', 'custom_modal_subitem_title', 'custom_element_title', 'custom_element_tooltip', 'custom_element_shortcode_select' ];

	/**
	 * Copies nodes of the fresh copy - which lives in a document of its own - into this one.
	 *
	 * @param {jQuery} nodes
	 * @return {jQuery}
	 */
	function adopt( nodes )
	{
		return $( $.map( nodes.get(), function( node )
		{
			return document.importNode( node, true );
		}) );
	}

	/**
	 * @param {jQuery} item
	 * @return {object}
	 */
	function editor_data( item )
	{
		var data = {};

		$.each( editor_data_keys, function( i, key )
		{
			if( 'undefined' != typeof item.data( key ) )
			{
				data[ key ] = item.data( key );
			}
		});

		return data;
	}

	/**
	 * A list takes the fresh copy's items - and its template for a new item, which differs for
	 * an element based on a custom element.
	 *
	 * @param {jQuery} current
	 * @param {jQuery} fresh
	 * @return {Element[]}		the first item's shortcode store, to tell the preview
	 */
	function apply_list( current, fresh )
	{
		var group = current.find( '.avia-modal-group' ).first(),
			fresh_group = fresh.find( '.avia-modal-group' ).first(),
			old_items = group.children( '.avia-modal-group-element' ),
			handed_on = editor_data( old_items.first() ),
			items;

		if( ! group.length || ! fresh_group.length )
		{
			return [];
		}

		//	one by one and before they go, as the builder does - hotspots read the item on its way out
		old_items.each( function()
		{
			group.trigger( 'av-item-delete', [ $( this ) ] );
		});

		old_items.remove();

		items = adopt( fresh_group.children( '.avia-modal-group-element' ) ).appendTo( group );
		items.first().data( handed_on );

		items.each( function()
		{
			group.trigger( 'av-item-add', [ $( this ) ] );
		});

		current.find( 'script.avia-tmpl-modal-element' ).html( fresh.find( 'script.avia-tmpl-modal-element' ).html() );

		//	what saving an item fires, so the tab title preview follows
		items.first().trigger( 'update' );

		return items.find( 'textarea[data-name="text-shortcode"]' ).first().get();
	}

	/**
	 * The table takes the fresh copy's rows and cells. The table builder keeps hold of the
	 * table element itself, so only what is inside it is replaced - after closing an open cell
	 * editor, and with what the builder does to a table it loads.
	 *
	 * @param {jQuery} current
	 * @param {jQuery} fresh
	 * @return {Element[]}		a cell editor, to tell the preview
	 */
	function apply_table( current, fresh )
	{
		var table = current.find( '.avia-table' ).first(),
			fresh_table = fresh.find( '.avia-table' ).first();

		if( ! table.length || ! fresh_table.length )
		{
			return [];
		}

		current.find( '.avia-show-editor' ).removeClass( 'avia-show-editor' );

		table.empty().append( adopt( fresh_table.children() ) );
		table.find( 'textarea' ).attr( 'name', 'content' );

		if( $.fn.disableSelection )
		{
			table.find( '.avia-delete-row .avia-table-cell' ).disableSelection();
		}

		return table.find( 'textarea.avia-table-data-container' ).first().get();
	}

	$.AviaModal.field_appliers.register( 'modal_group', apply_list );
	$.AviaModal.field_appliers.register( 'table', apply_table );

})( jQuery );
