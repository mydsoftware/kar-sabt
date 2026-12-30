<?php
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

/**
 * Contains translateable js strings for backend
 *
 * Will be encoded as global variable - '_js' is replaced with '_L10n'
 */

$strings['avia_modal_js']  = array(
				'ajax_error'		=> __( 'Error loading content. Please reload the page and try again.', 'avia_framework' ),
				'login_error'		=> __( 'You are no longer logged in. Please reload the page and try again.', 'avia_framework' ),
				'timeout'			=> __( 'Your session timed out. Please reload the page and try again.', 'avia_framework' ),
				'error'				=> __( 'An error occurred', 'avia_framework' ),
				'attention'			=> __( 'Attention!', 'avia_framework' ),
				'success'			=> __( 'All right!', 'avia_framework' ),
				'save'				=> __( 'Save', 'avia_framework' ),
				'close'				=> __( 'Close', 'avia_framework' ),
				'connection_error'	=> __( 'Could not connect to the server.', 'avia_framework' ),
				'modified_hint'		=> __( 'This section holds values that differ from the element defaults', 'avia_framework' ),
				'reset_section_hint'	=> esc_html__( 'Reset this section to its default values', 'avia_framework' ),
				'reset_failed'		=> __( 'The section could not be reset. Please try again.', 'avia_framework' ),

				//	shortcode specific
				'select_layout'		=> __( 'Select a cell layout', 'avia_framework' ),
				'no_layout'			=> __( 'The current number of cells does not allow any layout variations', 'avia_framework' ),
				'add_one_cell'		=> __( 'You need to add at least one cell', 'avia_framework' ),
				'remove_one_cell'	=> __( 'You need to remove at least one cell', 'avia_framework' ),

				'gmap_api_text'		=> __( 'Google Maps needs a valid Google Maps API key.', 'avia_framework' ) . '<br/><br/>'.
									   __( 'How to create and enter the key:', 'avia_framework' ) . ' ' .
									   "<a target='_blank' href='" . admin_url( 'admin.php?page=avia#goto_google' ) . "'>" . __( 'Kar-Sabt Google Settings', 'avia_framework' ) . '</a>',

				'gmap_api_wrong'	=> __( 'Your Google API key seems to be set up incorrectly.', 'avia_framework' ) . '<br/><br/>'.
									   __( 'It is probably limited to the wrong domain, or the domain is entered incorrectly.', 'avia_framework' ) . ' <br><br>' .
									   __( 'Check your API key', 'avia_framework' ) . " <a target='_blank' href='https://console.developers.google.com/apis/credentials' rel='noopener noreferrer'>" . __( 'here', 'avia_framework' ) . '</a><br><br>'.
									   __( 'Allowed domain:', 'avia_framework' ) . ' <br><strong>'. trailingslashit( get_site_url() ) . '*</strong>',

				'toomanyrequests'	=> __( 'Too many requests. Please wait a few seconds and try again.', 'avia_framework' ),
				'notfound'			=> __( 'Google could not find this address. Please enter it manually.', 'avia_framework' ),
				'insertaddress' 	=> __( 'Please enter a valid address in the fields above.', 'avia_framework' ),

				'alb_same_element'	=> __( 'You cannot use the element you are editing as its own template. Your selection has been reset.', 'avia_framework' ),
				/**
				 * Limitation to alb option values: Some character break the ALB in backend and frontend.
				 * We offer plugin https://github.com/KriesiMedia/enfold-library/tree/master/integration%20plugins/Enfold/Special%20Character%20Translation as a workaround
				 *
				 * A comma separated list of characters you want to check from being entered in input="text" and textarea in modal popup
				 */
				'alb_critical_modal_charecters'	=> implode( ',', Avia_Builder()->critical_modal_charecters() ),

				'noPermission'		=> __( 'Sorry, you are not allowed to do this.', 'avia_framework' ),
				'noTemplate'		=> __( 'Error: Template does not exist.', 'avia_framework' ),
				'deleteTemplate'	=> __( 'Delete this custom element permanently? This cannot be undone.', 'avia_framework' ),
				'notDeletedTempl'	=> __( 'Custom element was not deleted.', 'avia_framework' ),

				'leafletNotActive'	=> __( 'Leaflet is not active, so the coordinates cannot be found.', 'avia_framework' ),
				'leafletResults'	=> __( 'Search Results for address:', 'avia_framework' ),
				'leafletNotFound'	=> __( 'No results found. Please check your input, for example the spelling of street and city.', 'avia_framework' ),
				'leafletNoAddress'	=> __( 'Please enter at least a city to fetch the coordinates.', 'avia_framework' ),
			);


$strings['avia_history_js']  = array(
				'undo_label' => __( 'Undo', 'avia_framework' ),
				'redo_label' => __( 'Redo', 'avia_framework' ),
			);


$strings['avia_template_save_js']  = array(
				'no_content' => __( 'Add at least one element to save this as a template', 'avia_framework' ),
				'chose_name' => __( 'Choose Template Name', 'avia_framework' ),
				'chose_save' => __( 'Save Element as Template: Choose a Name', 'avia_framework' ),
				'chars'      => __( 'Allowed Characters: Whitespace', 'avia_framework' ),
				'save_msg'   => __( 'Template Name must have at least 3 characters', 'avia_framework' ),
				'not_found'  => __( 'Could not load the template. Try reloading the page.', 'avia_framework' ),
			);
