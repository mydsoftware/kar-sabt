<?php
/**
 * General Styling Tab
 * ===================
 *
 * @since 4.8.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;



$avia_elements[] = array(
			'slug'		=> 'customizer',
			'name'		=> __( 'Change the default styling of selected elements', 'avia_framework' ),
			'desc'		=> __( 'Empty or default values keep the theme styling.', 'avia_framework' ) . 
								'<br/><br/>',
			'id'		=> 'advanced_styling',
			'type'		=> 'styling_wizard',
			'order'		=> array(
								__( 'HTML Tags', 'avia_framework' ),
								__( 'Headings', 'avia_framework' ),
								__( 'Main Menu', 'avia_framework' ),
								__( 'Main Menu (Icon)', 'avia_framework' ),
								__( 'Cookie Consent Bar', 'avia_framework' ),
								__( 'Misc', 'avia_framework' )
							),
			'std'		=> '',
			'class'		=> '',
			'globalcss'	=> true,
			'elements'	=> $advanced
		);

