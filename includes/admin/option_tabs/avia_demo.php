<?php
/**
 * Demo Import Tab
 * ===============
 *
 * @since 4.8.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;




$avia_elements[] = array(
						'slug'			=> 'demo',
						'name'			=> __( 'Download And Import Demo Files', 'avia_framework' ),
						'desc'			=> __( 'Import a demo to see how its pages are built.', 'avia_framework' ),
						'attention'		=> __( 'Importing replaces your theme settings and adds content. Use a fresh WordPress install if you can.', 'avia_framework' ),
						'docu'			=> [
												'url'	=> 'https://kriesi.at/documentation/enfold/import-demos/#how-to-import-a-theme-demo'
											],
						'id'			=> 'demoimportdescription',
						'std'			=> '',
						'type'			=> 'heading',
						'nodescription'	=> true
					);


include( AVIA_BASE . 'includes/admin/register-demo-import.php' );



