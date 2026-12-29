<?php
/**
 * Theme Options - Frontpage Settings Tab
 * ======================================
 *
 * @since 4.8.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;



$avia_elements[] = array(
			'slug'		=> 'avia',
			'name'		=> __( 'Frontpage Settings', 'avia_framework' ),
			'desc'		=> __( 'The page shown as your homepage. Leave empty to show the blog.', 'avia_framework' ),
			'attention'	=> __( 'No pages to choose from? Publish a page first.', 'avia_framework' ),
			'id'		=> 'frontpage',
			'type'		=> 'select',
			'subtype'	=> 'page'
		);

$avia_elements[] = array(
			'slug'		=> 'avia',
			'name'		=> __( 'Where Do You Want To Display The Blog', 'avia_framework' ),
			'desc'		=> __( 'The page that lists your blog posts. Leave empty for no blog page.', 'avia_framework' ),
			'attention'	=> __( 'No pages to choose from? Publish a page first.', 'avia_framework' ),
			'id'		=> 'blogpage',
			'type'		=> 'select',
			'subtype'	=> 'page',
			'required'	=> array( 'frontpage', '{true}' )
		);

$avia_elements[] = array(
			'slug'		=> 'avia',
			'desc'		=> '<strong class="av-text-notice av-prev-el-notice">' . sprintf( __( 'Your blog is turned off. You can turn it on under %s.', 'avia_framework' ), '<a target="_blank" href="' . admin_url( 'admin.php?page=avia#goto_performance' ) .'">' . __( 'Performance', 'avia_framework' ) . '</a>' ) . '</strong>',
			'id'		=> 'avia_avia_widgetdescription',
			'std'		=> '',
			'type'		=> 'heading',
			'required'	=> array( 'disable_blog', '{true}' ),
			'nodescription'	=> true
		);

$desc  = __( 'Upload a new image or choose one from your media library. Leave empty to use the theme logo.', 'avia_framework' );
$info  = __( 'Recommended size: up to 340 x 156 px. For a larger logo, increase the header size.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'avia',
			'name'		=> __( 'Logo', 'avia_framework' ),
			'desc'		=> $desc,
			'info'		=> $info,
			'docu'		=> [
							'url'	=> 'https://kriesi.at/documentation/enfold/logo/#overview'
						],
			'id'		=> 'logo',
			'type'		=> 'upload',
			'label'		=> __( 'Use Image as logo', 'avia_framework' )
		);


$avia_elements[] =	array(
			'slug'		=> 'avia',
			'name'		=> __( 'Transparency Options', 'avia_framework' ),
			'desc'		=> __( 'Logo and menu colors for pages with a transparent header.', 'avia_framework' ),
			'id'		=> 'avia_transparency_options',
			'type'		=> 'checkbox',
			'std'		=> false,
			'global'	=> true
		);

$avia_elements[] = array(
			'slug'			=> 'avia',
			'name'			=> __( 'Transparency Options', 'avia_framework' ),
			'id'			=> 'avia_transparency_options_start',
			'type'			=> 'visual_group_start',
			'required'		=> array( 'avia_transparency_options', 'avia_transparency_options' ),
			'nodescription' => true
		);


$avia_elements[] = array(
			'slug'			=> 'avia',
			'name'			=> __( 'What Is Header Transparency', 'avia_framework' ),
			'desc'			=> __( 'A transparent header lets the page content show through behind it. Set the logo and menu colors for it here.', 'avia_framework' ),
			'id'			=> 'transparency_description',
			'type'			=> 'heading',
			'std'			=> '',
			'nodescription'	=> true,
			'docu'			=> [
								'url'	=> get_template_directory_uri() . '/images/framework-helper/header_transparency.jpg',
								'title'	=> __( 'Show example screenshot', 'avia_framework' )
							]
		);

$desc  = __( 'Upload a new image or choose one from your media library. Leave empty to use the main logo.', 'avia_framework' );

$avia_elements[] =	array(
			'slug'	=> 'avia',
			'name' 	=> __( 'Transparency Logo', 'avia_framework' ),
			'desc' 	=> $desc,
			'docu'	=> [
							'url'	=> 'https://kriesi.at/documentation/enfold/logo/#transparency-logo'
						],
			'id' 	=> 'header_replacement_logo',
			'type' 	=> 'upload',
			'label'	=> __( 'Use Image as logo', 'avia_framework' )
		);

$avia_elements[] =	array(
			'slug'		=> 'avia',
			'name'		=> __( 'Transparency Menu Color', 'avia_framework' ),
			'desc'		=> __( 'Leave empty to use the default.', 'avia_framework' ),
			'id'		=> 'header_replacement_menu',
			'type'		=> 'colorpicker',
			'std'		=> '',
			'globalcss'	=> true
		);

$avia_elements[] =	array(
			'slug'		=> 'avia',
			'name'		=> __( 'Transparency Menu Color On Hover', 'avia_framework' ),
			'desc'		=> __( 'Leave empty to use the default.', 'avia_framework' ),
			'id'		=> 'header_replacement_menu_hover',
			'type'		=> 'colorpicker',
			'std'		=> '',
			'globalcss'	=> true
		);



$avia_elements[] = array(
			'slug'			=> 'avia',
			'id'			=> 'avia_transparency_options_close',
			'type'			=> 'visual_group_end',
			'nodescription' => true
		);



$desc  = __( 'The small icon shown in browser tabs. Use an .ico, .png or .gif file.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'avia',
			'name'		=> __( 'Favicon', 'avia_framework' ),
			'desc'		=> $desc,
			'id'		=> 'favicon',
			'type'		=> 'upload',
			'label'		=> __( 'Use Image as Favicon', 'avia_framework' ),
			'docu'		=> [
							'url'	=> 'https://en.wikipedia.org/wiki/Favicon'
						]
		);


$avia_elements[] = array(
			'slug'          => 'avia',
			'type'          => 'visual_group_start',
			'id'            => 'avia_preload_start',
			'nodescription' => true
		);



$avia_elements[] = array(
			'slug'		=> 'avia',
			'name'		=> __( 'Page Preloading', 'avia_framework' ),
			'desc'		=> __( 'Show a loading animation until the page is ready.', 'avia_framework' ),
			'id'		=> 'preloader',
			'type'		=> 'checkbox',
			'std'		=> false,
			'globalcss'	=> true
		);

$avia_elements[] = array(
			'slug'		=> 'avia',
			'name'		=> __( 'Page Transitions', 'avia_framework' ),
			'desc'		=> __( 'Fade between pages. Turn off if it conflicts with a plugin.', 'avia_framework' ),
			'id'		=> 'preloader_transitions',
			'type'		=> 'checkbox',
			'std'		=> 'preloader_transitions',
			'required'	=> array( 'preloader', 'preloader' ),
			'globalcss'	=> true
		);

$avia_elements[] = array(
			'slug'		=> 'avia',
			'name'		=> __( 'Custom Logo For Preloader', 'avia_framework' ),
			'desc'		=> __( 'Upload a new image or choose one from your media library. Leave empty for none.', 'avia_framework' ),
			'id'		=> 'preloader_logo',
			'type'		=> 'upload',
			'required'	=> array( 'preloader','preloader' ),
			'label'		=> __( 'Use Image as logo', 'avia_framework' )
		);


$avia_elements[] = array(
			'slug'          => 'avia',
			'type'          => 'visual_group_end',
			'id'            => 'avia_preload_end',
			'nodescription' => true
		);



$avia_elements[] = array(
			'slug'          => 'avia',
			'type'          => 'visual_group_start',
			'id'            => 'avia_lightbox_start',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'		=> 'avia',
			'name'		=> __( 'Lightbox Modal Window', 'avia_framework' ),
			'desc'		=> __( 'Open linked images in the theme lightbox. Uncheck if you use a lightbox plugin.', 'avia_framework' ),
			'id'		=> 'lightbox_active',
			'type'		=> 'checkbox',
			'std'		=> 'true',
			'globalcss'	=> true,
		);

$avia_elements[] = array(
			'slug'          => 'avia',
			'type'          => 'visual_group_end',
			'id'            => 'avia_lightbox_end',
			'nodescription' => true
		);


$desc1  = __( 'To turn this off completely, first set the page below to &quot;Select Page&quot;. Otherwise the page stays marked as special in your page list.', 'avia_framework' );

/**
 * Error 404 page section
 *
 * @author tinabillinger
 * @since 4.3
 */
$avia_elements[] = array(
			'slug'          => 'avia',
			'type'          => 'visual_group_start',
			'id'            => 'avia_404_start',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'		=> 'avia',
			'name'		=> __( 'Custom Error 404 Page', 'avia_framework' ),
			'desc'		=> __( 'Show one of your pages when a page is not found. That page is hidden from menus and search.', 'avia_framework' ),
			'attention'	=> $desc1,
			'id'		=> 'error404_custom',
			'type'		=> 'select',
			'no_first'	=> true,
			'std'		=> '',
			'subtype'	=> array(
						__( 'Off (default)', 'avia_framework' )				=> '',
						__( 'Show selected page without redirect', 'avia_framework' )	=> 'error404_custom',
						__( 'Redirect to selected page', 'avia_framework' )					=> 'error404_redirect'
				)
		);

$avia_elements[] = array(
			'slug'		=> 'avia',
			'name'		=> __( 'Select Your Custom Error 404 Page', 'avia_framework' ),
			'desc'		=> __( 'If you use a caching plugin, exclude this page from caching.', 'avia_framework' ),
			'id'		=> 'error404_page',
			'type'		=> 'select',
			'subtype'	=> 'page',
			'required'	=> array( 'error404_custom', '{contains_array}error404_custom;error404_redirect' )
		);

$avia_elements[] = array(
			'slug'          => 'avia',
			'type'          => 'visual_group_end',
			'id'            => 'avia_404_end',
			'nodescription' => true
		);


/**
 * Maintenance mode section
 *
 * @author tinabillinger
 * @since 4.3
 */

$avia_elements[] = array(
			'slug'          => 'avia',
			'type'          => 'visual_group_start',
			'id'            => 'avia_maintain_start',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'		=> 'avia',
			'name'		=> __( 'Maintenance Mode', 'avia_framework' ),
			'desc'		=> __( 'Show all visitors one page while you work on the site. That page is hidden from menus and search.', 'avia_framework' ),
			'attention'	=> $desc1,
			'id'		=> 'maintenance_mode',
			'type'		=> 'select',
			'no_first'	=> true,
			'std'		=> '',
			'subtype'	=> array(
						__( 'Off (default)', 'avia_framework' )											=> '',
						__( 'Show selected page without redirect', 'avia_framework' )	=> 'maintenance_mode',
						__( 'Redirect to selected page', 'avia_framework' )					=> 'maintenance_mode_redirect'
				)
		);

$avia_elements[] =	array(
			'slug'		=> 'avia',
			'name'		=> __( 'Select Your Maintenance Mode Page', 'avia_framework' ),
			'info'		=> __( 'Logged-in administrators, editors and authors still see the normal site.', 'avia_framework' ),
			'id'		=> 'maintenance_page',
			'type'		=> 'select',
			'subtype'	=> 'page',
			'required'	=> array( 'maintenance_mode', '{contains_array}maintenance_mode;maintenance_mode_redirect' ),
		);

$avia_elements[] = array(
			'slug'          => 'avia',
			'type'          => 'visual_group_end',
			'id'            => 'avia_maintain_end',
			'nodescription' => true
		);


/**
 * Disable block editor section - since WP 5.0
 *
 * @author Guenter
 * @since 4.5.2
 */
global $wp_version;

if( version_compare( $wp_version, '5.0', '>=' ) )
{
	$avia_elements[] = array(
				'slug'			=> 'avia',
				'type'			=> 'visual_group_start',
				'id'			=> 'avia_block_editor_start',
				'nodescription'	=> true
			);

	$avia_elements[] = array(
				'slug'		=> 'avia',
				'name'		=> __( 'Select Your Editor', 'avia_framework' ),
				'desc'		=> __( 'Use the built-in classic editor instead of the block editor. No plugin needed.', 'avia_framework' ),
				'id'		=> 'enable_wp_classic_editor',
				'type'		=> 'select',
				'std'		=> '',
				'no_first'	=> true,
				'globalcss'	=> true,
				'subtype'	=> array(
								__( 'Use Block Editor (default)', 'avia_framework' )	=> '',
								__( 'Use WP Classic Editor', 'avia_framework' )	=> 'enable_wp_classic_editor'
							)
			);

	/**
	 * As a first step we ignore the option by default - as a beta user may activate it
	 * @since 4.5.2
	 */
	if( current_theme_supports( 'avia_gutenberg_post_type_support' ) )
	{
		$avia_elements[] = array(
					'slug'				=> 'avia',
					'name'				=> __( 'Disable Block Editor For Selected Post Types', 'avia_framework' ),
					'desc'				=> __( 'Use the classic editor for these post types.', 'avia_framework' ),
					'id'				=> 'disable_block_editor_post_type',
					'type'				=> 'select',
					'subtype'			=> 'post_type',
					'features'			=> array( 'editor' ),
					'multiple'			=> true,
					'option_none_text'	=> __( 'Block editor for all post types (default)', 'avia_framework' ),
					'option_all_text'	=> __( 'Classic editor for all listed post types', 'avia_framework' ),
					'required'			=> array( 'enable_wp_classic_editor', 'enable_wp_classic_editor' ),
					'globalcss'			=> true,
				);
	}

	$avia_elements[] = array(
					'slug'			=> 'avia',
					'type'			=> 'visual_group_end',
					'id'			=> 'avia_block_editor_end',
					'nodescription'	=> true
				);
}
