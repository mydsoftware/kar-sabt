<?php
/**
 * Leaflet Open Street Maps Tab
 * ============================
 *
 * @since 4.8.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;


$desc  = __( 'Show maps from OpenStreetMap without an API key or account.', 'avia_framework' ) . ' ';
$desc .= __( 'The map script is stored on your server. Only map data is loaded from OpenStreetMap servers.', 'avia_framework' ) . ' ';
$desc .= sprintf( '<a href="https://wiki.osmfoundation.org/wiki/Privacy_Policy" target="_blank" rel="noopener noreferrer">%s</a>', __( 'OpenStreetMap Privacy Policy', 'avia_framework' ) );



$avia_elements[] = array(
			'slug'		=> 'leaflet_maps',
			'name'		=> __( 'OpenStreetMaps (OSM) And Leaflet', 'avia_framework' ),
			'desc'		=> $desc,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/openstreetmaps-leaflet-maps/#openstreetmaps-theme-options'
							],
			'id'		=> 'Leaflet_maps_header',
			'type'		=> 'heading',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'		=> 'leaflet_maps',
			'name'		=> __( 'OpenStreetMaps and Leaflet', 'avia_framework' ),
			'id'		=> 'leaflet_maps_enable_feature',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'global'	=> true,
			'subtype'	=> array(
								__( 'Disabled', 'avia_framework' )	=> '',
								__( 'Enable', 'avia_framework' )	=> 'enabled',
							)
		);


$avia_elements[] = array(
			'slug'			=> 'leaflet_maps',
			'type'			=> 'visual_group_start',
			'id'			=> 'Leaflet_maps_container_start',
			'required'		=> array( 'leaflet_maps_enable_feature', '{contains_array}enabled' ),
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'		=> 'leaflet_maps',
			'name'		=> __( 'Leaflet Map Plugin', 'avia_framework' ),
			'desc'		=> __( 'The free Leaflet Map plugin is needed for the maps.', 'avia_framework' ) . ' ' . __( 'You can download and activate the plugin here.', 'avia_framework' ),
			'id'		=> 'leaflet_maps_plugin_check',
			'type'		=> 'plugin_check',
			'nodescription'	=> true,
			'no_found'	=> __( 'Plugin not found.', 'avia_framework' ),
			'found'		=> __( 'Plugin found. Please keep it up to date.', 'avia_framework' ) . ' <a href="' . admin_url( 'admin.php?page=leaflet-map' ) . '" rel="noopener noreferrer">' . __( 'Plugin Settings', 'avia_framework' ) . '</a>',
			'plugins'	=> array(
						'Leaflet Map' => array(
										'download'	=> 'leaflet-map',
										'file'		=> 'leaflet-map/leaflet-map.php',
							)
						)
		);

$desc  = __( 'Where the map script and styles are loaded from. Change this only if maps do not show, for example after a plugin update.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'leaflet_maps',
			'name'		=> __( 'Change Leaflet Library Files Location', 'avia_framework' ),
			'desc'		=> $desc,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/openstreetmaps-leaflet-maps/#maps-do-not-show'
							],
			'id'		=> 'leaflet_maps_settings_header',
			'type'		=> 'heading',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'		=> 'leaflet_maps',
			'name'		=> __( 'Leaflet Javascript Library js File', 'avia_framework' ),
			'id'		=> 'leaflet_maps_js_file',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'global'	=> true,
			'subtype'	=> array(
								__( 'Use theme bundled library', 'avia_framework' )					=> '',
								__( 'Use plugin default library', 'avia_framework' )				=> 'default',
								__( 'Use URL from plugin settings', 'avia_framework' )		=> 'custom',
							)
		);

$avia_elements[] = array(
			'slug'		=> 'leaflet_maps',
			'name'		=> __( 'Leaflet Javascript Library css File', 'avia_framework' ),
			'id'		=> 'leaflet_maps_css_file',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'global'	=> true,
			'subtype'	=> array(
								__( 'Use theme bundled library', 'avia_framework' )					=> '',
								__( 'Use plugin default library', 'avia_framework' )				=> 'default',
								__( 'Use URL from plugin settings', 'avia_framework' )		=> 'custom',
							)
		);

$avia_elements[] = array(
			'slug'			=> 'leaflet_maps',
			'type'			=> 'visual_group_end',
			'id'			=> 'Leaflet_maps_container_close',
			'nodescription' => true
		);


