<?php
/**
 * Custom Elements Tab
 * ===================
 *
 * @since 4.8
 */
if ( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;


/**
 * Initially we limit the most settings to default. Might change in future versions.
 *
 * @since 4.8
 */
$advanced_class = current_theme_supports( 'show_advanced_custom_element_options' ) ? '' : 'avia-forced-hide-option';


$desc  = __( 'Build your own elements from existing ones, with fixed styling and content. Changing a custom element updates every place it is used.', 'avia_framework' );
$att1  = __( 'With a caching plugin, clear the cache after editing a custom element.', 'avia_framework' );

/**
 * @used_by				avia_WPML					10
 * @since 4.8
 * @param string $desc
 * @param string $context
 * @return string
 */
$desc = apply_filters( 'avf_theme_options_heading_desc', $desc, 'alb_element_templates_header' );

$avia_elements[] = array(
			'slug'		=> 'avia_element_templates',
			'name'		=> __( 'Custom Elements For Advanced Layout Builder', 'avia_framework' ),
			'desc'		=> $desc,
			'attention'	=> $att1,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/custom-element-templates/'
							],
			'id'		=> 'alb_element_templates_header',
			'type'		=> 'heading',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'		=> 'avia_element_templates',
			'name'		=> __( 'Custom Elements Management', 'avia_framework' ),
			'desc'		=> __( 'Who can create and edit custom elements.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/custom-element-templates/#overview-and-settings'
							],
			'id'		=> 'alb_element_templates',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'global'	=> true,
			'subtype'	=> array(
								__( 'Disabled', 'avia_framework' )				=> '',
								__( 'Editors and Admins', 'avia_framework' )	=> 'all',
								__( 'Admins only', 'avia_framework' )			=> 'admins_only'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'avia_element_templates',
			'id'		=> 'alb_element_templates_management_start',
			'type'		=> 'visual_group_start',
			'required'	=> array( 'alb_element_templates', '{contains_array}all;admins_only' ),
			'nodescription' => true
		);

if( current_theme_supports( 'show_advanced_custom_element_options' ) )
{
	$subtype = array(
					__( 'Hide locked options for all users', 'avia_framework' )		=> '',
					__( 'Hide locked options for non admins', 'avia_framework' )	=> 'hide_non_admin',
					__( 'Show locked options to all users', 'avia_framework' )		=> 'show_all',
				);
}
else
{
	$subtype = array(
					__( 'Hide locked options', 'avia_framework' )	=> '',
					__( 'Show locked options', 'avia_framework' )	=> 'show_all',
				);
}

$avia_elements[] = array(
			'slug'		=> 'avia_element_templates',
			'name'		=> __( 'Custom Elements Locked Options', 'avia_framework' ),
			'desc'		=> __( 'Locked options are hidden while editing. Showing them adds a checkbox that reveals their values.', 'avia_framework' ),
			'id'		=> 'alb_locked_modal_options',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'global'	=> true,
			'subtype'	=> $subtype
		);

$avia_elements[] = array(
			'slug'		=> 'avia_element_templates',
			'name'		=> __( 'Checkbox To Show Locked Options', 'avia_framework' ),
			'desc'		=> __( 'Whether that checkbox is checked when you open an element.', 'avia_framework' ),
			'id'		=> 'alb_show_locked_modal_options',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'global'	=> true,
			'class'		=> $advanced_class,
			'required'	=> array( 'alb_locked_modal_options', '{contains_array}hide_non_admin;show_all' ),
			'subtype'	=> array(
								__( 'Unchecked for all users', 'avia_framework' )		=> '',
								__( 'Unchecked for non admins only', 'avia_framework' )	=> 'hide_non_admin',
								__( 'Checked for all users', 'avia_framework' )			=> 'show_all',
							)
		);

$avia_elements[] =	array(
			'slug'		=> 'avia_element_templates',
			'name'		=> __( 'Show Advanced Options', 'avia_framework' ),
			'desc'		=> __( 'Options for advanced users.', 'avia_framework' ),
			'id'		=> 'custom_el_advanced_options',
			'type'		=> 'checkbox',
			'std'		=> false,
			'global'	=> true,
			'class'		=> $advanced_class,
			'required'	=> array( 'alb_element_templates', '{contains_array}all;admins_only' )
		);

$avia_elements[] = array(
			'slug'		=> 'avia_element_templates',
			'id'		=> 'alb_element_templates_advanced_start',
			'type'		=> 'visual_group_start',
			'required'	=> array( 'custom_el_advanced_options', 'custom_el_advanced_options' ),
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'		=> 'avia_element_templates',
			'name'		=> __( 'Custom Element Buttons', 'avia_framework' ),
			'desc'		=> __( 'Show your custom element buttons in one tab, or grouped into several tabs like the standard elements.', 'avia_framework' ),
			'id'		=> 'custom_el_shortcode_buttons',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'global'	=> true,
			'class'		=> $advanced_class,
			'subtype'	=> array(
								__( 'All buttons in a single tab', 'avia_framework' )	=> '',
								__( 'Group buttons like the standard elements', 'avia_framework' )	=> 'group',
							)
		);

$avia_elements[] = array(
			'slug'		=> 'avia_element_templates',
			'name'		=> __( 'Hierarchical Custom Elements', 'avia_framework' ),
			'desc'		=> __( 'Use a custom element as the base for another custom element.', 'avia_framework' ),
			'id'		=> 'custom_el_hierarchical_templates',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'global'	=> true,
			'class'		=> $advanced_class,
			'subtype'	=> array(
								__( 'Do not allow hierarchical custom elements', 'avia_framework' )		=> '',
								__( 'Allow use of hierarchical custom elements', 'avia_framework' )		=> 'hierarchical'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'avia_element_templates',
			'name'		=> __( 'Custom Elements For Subitems', 'avia_framework' ),
			'desc'		=> __( 'Use one template for all subitems of an element, or let each subitem use its own. Changing this only affects elements you edit and save afterwards.', 'avia_framework' ),
			'id'		=> 'custom_el_subitem_handling',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'global'	=> true,
			'class'		=> $advanced_class,
			'subtype'	=> array(
								__( 'Same template for all subitems', 'avia_framework' )		=> '',
								__( 'Choose a template for each subitem', 'avia_framework' )	=> 'individually',
								__( 'No templates for subitems', 'avia_framework' )	=> 'none'
							)
		);

$class = current_theme_supports( 'avia-custom-elements-cpt-screen' ) ? '' : 'hidden';

$desc  = __( 'Adds links to the WordPress list of custom elements in the dashboard menu and admin bar.', 'avia_framework' );
$att1  = __( 'Some settings do not work when you edit custom elements there. Reload the page after turning this on.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'avia_element_templates',
			'name'		=> __( 'Custom Post Type Screen (Developers Only)', 'avia_framework' ),
			'desc'		=> $desc,
			'attention'	=> $att1,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/custom-element-templates/#custom-post-type-screen'
							],
			'id'		=> 'custom_el_cpt_screen',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'global'	=> true,
			'class'		=> "{$advanced_class} {$class}",
			'subtype'	=> array(
								__( 'No links', 'avia_framework' )	=> '',
								__( 'Add links', 'avia_framework' )		=> 'allow_cpt_screen',
							)
		);


$avia_elements[] = array(
			'slug'			=> 'avia_element_templates',
			'id'			=> 'alb_element_templates_advanced_close',
			'type'			=> 'visual_group_end',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'			=> 'avia_element_templates',
			'id'			=> 'alb_element_templates_management_close',
			'type'			=> 'visual_group_end',
			'nodescription' => true
		);

