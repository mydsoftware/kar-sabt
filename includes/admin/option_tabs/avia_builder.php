<?php
/**
 * Layout Builder Tab
 * ==================
 *
 * Ordered by how often a setting is actually changed, not by how big the feature is:
 * what you look at every time you open the builder comes first, one time setup comes
 * later, developer settings last behind their toggle.
 *
 * @since 4.8.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;


$avia_elements[] = array(
			'slug'          => 'builder',
			'name'          => __( 'Advanced Layout Builder Options','avia_framework' ),
			'desc'          => '',
			'id'            => 'avia_builder_general',
			'type'          => 'heading',
			'std'           => '',
			'nodescription' => true
		);


/* ------------------------------------------------------------------------------------
 *	Editing Experience
 * --------------------------------------------------------------------------------- */

$avia_elements[] = array(
			'slug'			=> 'builder',
			'name'			=> __( 'Editing Experience', 'avia_framework' ),
			'desc'			=> __( 'How the Layout Builder looks and behaves while you work on a page.', 'avia_framework' ),
			'id'			=> 'alb_header_editing',
			'type'			=> 'heading',
			'std'			=> '',
			'nodescription'	=> true
		);

$avia_elements[] = array(
			'slug'			=> 'builder',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_alb_editing',
			'nodescription'	=> true
		);


$desc  = __( 'Where the list of elements you can add is shown. The sidebar stays in reach while you scroll.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'builder',
			'name'		=> __( 'Position Of The Element Panel', 'avia_framework' ),
			'desc'		=> $desc,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/intro-to-layout-builder/#position-of-the-element-panel'
							],
			'id'		=> 'alb_element_panel_layout',
			'type'		=> 'select',
			'std'		=> 'sidebar',
			'no_first'	=> true,
			'subtype'	=> array(
								__( 'Sidebar at the side of the screen', 'avia_framework' )	=> 'sidebar',
								__( 'Toolbar across the top (classic)', 'avia_framework' )	=> 'toolbar',
							)
		);


$subtype = array(
				__( 'Collapsible sections', 'avia_framework' )						=> '',
				__( 'Show all options', 'avia_framework' )	=> 'section_headers',
			);

/**
 * @since 4.7.3.1
 * @param boolean
 * @return boolean
 */
if( false !== apply_filters( 'avf_show_option_toggles_advanced', false ) )
{
	$subtype[ __( 'Show all options without section headings', 'avia_framework' ) ] = 'no_section_headers';
}

$avia_elements[] = array(
			'slug'		=> 'builder',
			'name'		=> __( 'Options Toggles In Modal Popup', 'avia_framework' ),
			'desc'		=> __( 'Group element options into collapsible sections, or show them all at once.', 'avia_framework' ),
			'id'		=> 'alb_options_toggles',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> $subtype
		);


$avia_elements[] = array(
			'slug'		=> 'builder',
			'name'		=> __( 'Disable Advanced Layout Builder Preview In Backend', 'avia_framework' ),
			'desc'		=> __( 'Check to turn off the live preview of elements in the editor.', 'avia_framework' ),
			'id'		=> 'preview_disable',
			'type'		=> 'checkbox',
			'std'		=> '',
			'globalcss'	=> true,
		);


$avia_elements[] = array(
			'slug'			=> 'builder',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_alb_editing_close',
			'nodescription'	=> true
		);


/* ------------------------------------------------------------------------------------
 *	Permissions
 * --------------------------------------------------------------------------------- */

$avia_elements[] = array(
			'slug'			=> 'builder',
			'name'			=> __( 'Permissions', 'avia_framework' ),
			'desc'			=> __( 'Control who is allowed to change the structure of a layout.', 'avia_framework' ),
			'id'			=> 'alb_header_permissions',
			'type'			=> 'heading',
			'std'			=> '',
			'nodescription'	=> true
		);

$lock_alb_type = 'checkbox';

if( ! current_user_can( 'switch_themes' ) )
{
	$lock_alb_type = 'hidden';
}

$avia_elements[] = array(
			'slug'			=> 'builder',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_lock_alb',
			'nodescription'	=> true
		);

$avia_elements[] = array(
			'slug'		=> 'builder',
			'name'		=> __( 'Lock Advanced Layout Builder', 'avia_framework' ),
			'desc'		=> __( 'Prevents non-administrators from adding, moving, or deleting elements. They can still edit the content of existing elements.', 'avia_framework' ),
			'id'		=> 'lock_alb',
			'type'		=> $lock_alb_type,
			'std'		=> '',
			'globalcss'	=> true
		);


$avia_elements[] = array(
			'slug'		=> 'builder',
			'name'		=> __( 'Lock Advanced Layout Builder For Admins As Well', 'avia_framework' ),
			'desc'		=> __( 'Locks the layout for everyone, including administrators, to prevent accidental changes. Uncheck this to edit layouts again.', 'avia_framework' ),
			'id'		=> 'lock_alb_for_admins',
			'type'		=> $lock_alb_type,
			'std'		=> '',
			'required'	=> array( 'lock_alb', 'lock_alb' ),
			'globalcss'	=> true
		);

$avia_elements[] = array(
			'slug'			=> 'builder',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_lock_alb_close',
			'nodescription'	=> true
		);


/* ------------------------------------------------------------------------------------
 *	Features
 * --------------------------------------------------------------------------------- */

$avia_elements[] = array(
			'slug'			=> 'builder',
			'name'			=> __( 'Features', 'avia_framework' ),
			'desc'			=> __( 'Turn on the larger Layout Builder features and choose which post types may use the builder. These are usually set once.', 'avia_framework' ),
			'id'			=> 'alb_header_features',
			'type'			=> 'heading',
			'std'			=> '',
			'nodescription'	=> true
		);

$avia_elements[] = array(
			'slug'			=> 'builder',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_alb_dynamic_content_group',
			'nodescription'	=> true
		);


$desc  = __( 'Use post data and custom fields in elements, and build reusable layouts for post types.', 'avia_framework' );
$att1  = __( 'Reload the page after turning this on. With a caching plugin, clear the cache after editing a custom layout.', 'avia_framework' );


$avia_elements[] = array(
			'slug'		=> 'builder',
			'name'		=> __( 'Custom Layout And Dynamic Content', 'avia_framework' ),
			'desc'		=> $desc,
			'attention'	=> $att1,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/custom-layout-and-dynamic-content/'
							],
			'id'		=> 'alb_dynamic_content',
			'type'		=> 'select',
			'std'		=> 'alb_dynamic_content alb_custom_layout',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Disabled', 'avia_framework' )													=> '',
								__( 'Dynamic content only', 'avia_framework' )										=> 'alb_dynamic_content',
								__( 'Custom layout (admins only) and dynamic content', 'avia_framework' )			=> 'alb_dynamic_content alb_custom_layout',
								__( 'Custom layout (admins and editors) and dynamic content', 'avia_framework' )	=> 'alb_dynamic_content alb_custom_layout editors',
							)
		);

$numbers = array(
			__( 'Default (100)', 'avia_framework' )	=> '',
			__( 'All', 'avia_framework' )				=> 0,
			__( 'Skip all', 'avia_framework' )			=> 'skip',
			'10'										=> 10
		);

for( $i = 50; $i <= 900; $i += 50 )
{
	$numbers[ $i ] = $i;
}

$desc  = __( 'On large sites, a lower limit makes the editor load faster.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'builder',
			'name'		=> __( 'Limit Number Of WP Default Custom Fields', 'avia_framework' ),
			'desc'		=> $desc,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/custom-layout-and-dynamic-content/#loading-wp-custom-fields-in-backend'
							],
			'id'		=> 'alb_dynamic_limit_cf',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'globalcss'	=> true,
			'required'	=> array( 'alb_dynamic_content', '{contains}alb_dynamic_content' ),
			'subtype'	=> $numbers
		);


$desc  = __( 'Enter one post type per line to use the Layout Builder with it.', 'avia_framework' );
$att1  = __( 'Post types from plugins may need changes to their templates to display correctly.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'builder',
			'name'		=> __( 'Activate Your Custom Post Types For Layout Builder', 'avia_framework' ),
			'desc'		=> $desc,
			'attention'	=> $att1,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/custom-layout-and-dynamic-content/#theme-options-for-dynamic-content-and-post-types'
							],
			'id'		=> 'alb_active_post_types',
			'type'		=> 'textarea',
			'std'		=> '',
			'globalcss'	=> true
		);


$avia_elements[] = array(
			'slug'			=> 'builder',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_alb_dynamic_content_group_close',
			'nodescription'	=> true
		);


/* ------------------------------------------------------------------------------------
 *	Developer Settings
 * --------------------------------------------------------------------------------- */

$avia_elements[] = array(
			'slug'			=> 'builder',
			'name'			=> __( 'Developer Settings', 'avia_framework' ),
			'desc'			=> __( 'Settings for developers and advanced users. Leave the option below unchecked if you do not need them.', 'avia_framework' ),
			'id'			=> 'alb_header_developer',
			'type'			=> 'heading',
			'std'			=> '',
			'nodescription'	=> true
		);

$avia_elements[] =	array(
			'slug'	=> 'builder',
			'name'	=> __( 'Show Advanced Options', 'avia_framework' ),
			'desc'	=> __( 'Options for developers and advanced users.', 'avia_framework' ),
			'id'	=> 'avia_alb_show_advanced_options',
			'type'	=> 'checkbox',
			'std'	=> false
		);

$avia_elements[] = array(
			'slug'			=> 'builder',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_alb_developers',
			'nodescription'	=> true,
			'required'		=> array( 'avia_alb_show_advanced_options', '{contains_array}avia_alb_show_advanced_options' )
		);

$avia_elements[] = array(
			'slug'		=> 'builder',
			'name'		=> __( 'Hide Advanced Layout Builder Developer Options', 'avia_framework' ),
			'desc'		=> __( 'Hide developer options such as custom IDs and CSS classes, found on the Advanced tab of each element.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/intro-to-layout-builder/#developer-options'
							],
			'id'		=> 'alb_developer_options',
			'type'		=> 'checkbox',
			'std'		=> '',
			'globalcss'	=> true,
			'required'	=> array( 'avia_alb_show_advanced_options', '{contains_array}avia_alb_show_advanced_options' )
		);

$avia_elements[] = array(
			'slug'		=> 'builder',
			'name'		=> __( 'Typography Input Fields', 'avia_framework' ),
			'desc'		=> __( 'Replace the font-size dropdowns with text fields so you can enter custom units. For advanced users.', 'avia_framework' ),
			'id'		=> 'alb_developer_ext_typo',
			'type'		=> 'checkbox',
			'std'		=> '',
			'globalcss'	=> true,
			'required'	=> array( 'avia_alb_show_advanced_options', '{contains_array}avia_alb_show_advanced_options' )
		);

$avia_elements[] = array(
			'slug'		=> 'builder',
			'name'		=> __( 'Custom Color Palette', 'avia_framework' ),
			'desc'		=> __( 'Check to set your own colors for the color picker in element settings.', 'avia_framework' ),
			'id'		=> 'alb_use_custom_colors',
			'type'		=> 'checkbox',
			'std'		=> '',
			'globalcss'	=> true,
			'required'	=> array( 'avia_alb_show_advanced_options', '{contains_array}avia_alb_show_advanced_options' )
		);

$desc  = __( 'One color per line, up to 22, for example #efefef or rgba(0,0,0,0.3).', 'avia_framework' ) . '<br />';
$desc .= __( 'Default palette:', 'avia_framework' ) . '<br /><br />' . implode( '<br />', $avia_config['default_alb_color_palette'] );

$avia_elements[] = array(
			'slug'		=> 'builder',
			'name'		=> __( 'Enter Your Custom Color Palette', 'avia_framework' ),
			'desc'		=> $desc,
			'id'		=> 'alb_custom_color_palette',
			'type'		=> 'textarea',
			'std'		=> '',
			'required'	=> array( 'alb_use_custom_colors', 'alb_use_custom_colors' ),
			'globalcss'	=> true
		);

$avia_elements[] = array(
			'slug'		=> 'builder',
			'name'		=> __( 'Debug Mode (Backend Only)', 'avia_framework' ),
			'desc'		=> __( 'Shows the page code below the editor, for developers.', 'avia_framework' ),
			'attention'	=> __( 'Editing the code there can break your layout.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/intro-to-layout-builder/#debug-mode'
							],
			'id'		=> 'alb_developer_debug_mode',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'globalcss'	=> true,
			'required'	=> array( 'avia_alb_show_advanced_options', '{contains_array}avia_alb_show_advanced_options' ),
			'subtype'	=> array(
								__( 'Disable debug mode (recommended)', 'avia_framework' )	=> '',
								__( 'Enable for admins only', 'avia_framework' )			=> 'debug-admins',
								__( 'Enable for all users', 'avia_framework' )				=> 'debug'
						)
		);

$avia_elements[] = array(
			'slug'			=> 'builder',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_alb_developers_close',
			'nodescription'	=> true,
			'required'		=> array( 'avia_alb_show_advanced_options', '{contains_array}avia_alb_show_advanced_options' ),
		);

//
//	Removed - let's wait if we get more reports
//	===========================================
//
//
//$avia_elements[] = array(
//			'slug'			=> 'builder',
//			'type'			=> 'visual_group_start',
//			'id'			=> 'avia_alb_post_css',
//			'nodescription'	=> true
//		);
//
//$desc  = __( 'By default we add styling rules for ALB elements on a page/post/.. to a css file for this page/post/.. ( located in default WP uploads folder ../uploads/avia_posts_css/ ) - started with 4.8.4.', 'avia_framework' );
//$desc .= '<br />';
//$desc .= __( 'In rare cases if you use a cache plugin and encounter problems in layout we can add these rules to html &lt;style&gt;...&lt;/style&gt; tags instead.', 'avia_framework' );
//
//$avia_elements[] = array(
//			'slug'		=> 'builder',
//			'name'		=> __( 'CSS Styles Handling', 'avia_framework' ),
//			'desc'		=> $desc,
//			'id'		=> 'post_css_file_handling',
//			'type'		=> 'select',
//			'std'		=> '',
//			'no_first'	=> true,
//			'globalcss'	=> true,
//			'subtype'	=> array(
//								__( 'Use CSS files (recommended)', 'avia_framework' )	=> '',
//								__( 'Add to html style tags', 'avia_framework' )		=> 'html_style_tag',
//							)
//		);
//
//$avia_elements[] = array(
//			'slug'			=> 'builder',
//			'type'			=> 'visual_group_end',
//			'id'			=> 'avia_alb_post_css_close',
//			'nodescription'	=> true
//		);
