<?php
/**
 * One Click Accessibility Plugin Tab
 * ==================================
 *
 * @since 4.8.7
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;

$desc  = __( 'Make your site more accessible for people with disabilities.', 'avia_framework' );

$att_resp = __( 'You are responsible for making your layout and content meet the rules that apply to your site. Not every theme feature supports every accessibility need.', 'avia_framework' );

$att1  = '<strong>' . __( 'Enfold does not guarantee that your site meets accessibility laws.', 'avia_framework' ) . '</strong> ';
$att1 .= $att_resp;

$avia_elements[] = array(
			'slug'		=> 'accessibility',
			'name'		=> __( 'Accessibility Support', 'avia_framework' ),
			'desc'		=> $desc,
			'attention'	=> $att1,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/accessibility/#accessibility-conformance-level'
							],
			'id'		=> 'accessibility_header',
			'type'		=> 'heading',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'			=> 'accessibility',
			'type'			=> 'visual_group_start',
			'id'			=> 'accessibility_theme_start',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'			=> 'accessibility',
			'name'			=> __( 'Accessibility Conformance Level', 'avia_framework' ),
			'desc'			=> __( 'Higher levels may change how your layout looks.', 'avia_framework' ),
			'id'			=> 'accessibility_conformance_option',
			'type'			=> 'select',
			'std'			=> '',
			'no_first'		=> true,
			'global'		=> true,
			'subtype'		=> array(
									__( 'Disabled', 'avia_framework' )		=> '',
									__( 'A (Lowest)', 'avia_framework' )	=> 'a_level',
									__( 'AA (Midrange)', 'avia_framework' )	=> 'aa_level',
									__( 'AAA (Highest)', 'avia_framework' )	=> 'aaa_level',
								)
		);

$avia_elements[] = array(
			'slug'			=> 'accessibility',
			'type'			=> 'visual_group_end',
			'id'			=> 'accessibility_theme_close',
			'nodescription' => true
		);



$desc  = __( 'Free plugins that add more accessibility features to your site.', 'avia_framework' );

$att1  = '<strong>' . __( 'These plugins do not guarantee that your site meets accessibility laws.', 'avia_framework' ) . '</strong> ';
$att1 .= $att_resp;

$avia_elements[] = array(
			'slug'		=> 'accessibility',
			'name'		=> __( '3rd Party Accessibility Support', 'avia_framework' ),
			'desc'		=> $desc,
			'attention'	=> $att1,
			'id'		=> 'accessibility_header_extern',
			'type'		=> 'heading',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'			=> 'accessibility',
			'type'			=> 'visual_group_start',
			'id'			=> 'accessibility_container_start',
			'nodescription' => true
		);


$desc  = __( 'Plugin found. Please keep it up to date.', 'avia_framework' ) . '<br /><br />';

$desc1  = '<ul>';
$desc1 .=	'<li>' . __( 'Simple to use with only a few options', 'avia_framework' ) . '</li>';
$desc1 .= '</ul>';

$desc_opt_wp_a  = '<ul>';
$desc_opt_wp_a .=	'<li>' . sprintf( __( '<a href="%s" rel="noopener noreferrer" target="_blank">Settings</a>', 'avia_framework' ), admin_url( 'admin.php/options-general.php?page=wp-accessibility%2Fwp-accessibility.php' ) ) . '</li>';
$desc_opt_wp_a .= '</ul>';

$avia_elements[] = array(
			'slug'			=> 'accessibility',
			'name'			=> __( 'Accessibility Plugin', 'avia_framework' ),
			'desc'			=> __( 'You can download and activate the plugin here.', 'avia_framework' ),
			'id'			=> 'accessibility_plugin_check',
			'type'			=> 'plugin_check',
			'nodescription'	=> true,
			'recommend_count'	=> -1,
			'no_found'		=> __( 'Plugin not found.', 'avia_framework' ),
			'found'			=> $desc,
			'too_many'		=>__( 'Several accessibility plugins are active. Use only one.', 'avia_framework' ),
			'plugins'		=> array(
						'WP Accessibility'	=> array(
												'download'		=> 'wp-accessibility',
												'file'			=> 'wp-accessibility/wp-accessibility.php',
												'desc'			=> $desc1,
												'target'		=> '',
												'desc_active'	=> $desc_opt_wp_a
									)
						)
		);

$avia_elements[] = array(
			'slug'			=> 'accessibility',
			'type'			=> 'visual_group_end',
			'id'			=> 'accessibility_container_close',
			'nodescription' => true
		);

