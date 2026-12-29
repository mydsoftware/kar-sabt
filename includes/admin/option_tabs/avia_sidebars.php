<?php
/**
 * Sidebar Settings Tab
 * ====================
 *
 * @since 4.8.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;



$avia_elements[] = array(
			'slug'		=> 'sidebars',
			'name'		=> __( 'Sidebar On Archive Pages', 'avia_framework' ),
			'desc'		=> __( 'For category, tag and other archive pages.', 'avia_framework' ),
			'id'		=> 'archive_layout',
			'type'		=> 'select',
			'std'		=> 'sidebar_right',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'left sidebar', 'avia_framework' )	=> 'sidebar_left',
								__( 'right sidebar', 'avia_framework' )	=> 'sidebar_right',
								__( 'no sidebar', 'avia_framework' )	=> 'fullsize'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'sidebars',
			'name'		=> __( 'Sidebar On Blog Page', 'avia_framework' ),
			'desc'		=> __( 'For the page that lists your blog posts.', 'avia_framework' ),
			'id'		=> 'blog_layout',
			'type'		=> 'select',
			'std'		=> 'sidebar_right',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'left sidebar', 'avia_framework' )	=> 'sidebar_left',
								__( 'right sidebar', 'avia_framework' )	=> 'sidebar_right',
								__( 'no sidebar', 'avia_framework' )	=> 'fullsize'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'sidebars',
			'name'		=> __( 'Sidebar On Single Post Entries', 'avia_framework' ),
			'desc'		=> __( 'For single blog posts.', 'avia_framework' ),
			'id'		=> 'single_layout',
			'type'		=> 'select',
			'std'		=> 'sidebar_right',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'left sidebar', 'avia_framework' )	=> 'sidebar_left',
								__( 'right sidebar', 'avia_framework' )	=> 'sidebar_right',
								__( 'no sidebar', 'avia_framework' )	=> 'fullsize'
							)
		);


$avia_elements[] = array(
			'slug'		=> 'sidebars',
			'name'		=> __( 'Sidebar On Pages', 'avia_framework' ),
			'desc'		=> __( 'Default for pages. Each page can override this.', 'avia_framework' ),
			'id'		=> 'page_layout',
			'type'		=> 'select',
			'std'		=> 'sidebar_right',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'left sidebar', 'avia_framework' )	=> 'sidebar_left',
								__( 'right sidebar', 'avia_framework' )	=> 'sidebar_right',
								__( 'no sidebar', 'avia_framework' )	=> 'fullsize'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'sidebars',
			'name'		=> __( 'Separate Sidebars For Blog And Archive Pages', 'avia_framework' ),
			'desc'		=> __( 'Archive pages can use their own widget area instead of the blog sidebar.', 'avia_framework' ),
			'id'		=> 'archive_sidebar',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Show Blog Sidebar on Archive Pages', 'avia_framework' )				=> '',
								__( 'Show separate Archive Sidebar on Archive Pages', 'avia_framework' )	=> 'archive_sidebar_separate'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'sidebars',
			'name'		=> __( 'Sidebar On Smartphones', 'avia_framework' ),
			'desc'		=> __( 'Show the sidebar on phones, below the content.', 'avia_framework' ),
			'docu'		=> [
							'url'	=> 'https://kriesi.at/documentation/enfold/sidebar/#show-or-hide-sidebar-on-mobile-devices'
						],
			'id'		=> 'smartphones_sidebar',
			'type'		=> 'checkbox',
			'std'		=> '',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Hide sidebar on smartphones', 'avia_framework' )	=> '',
								__( 'Show sidebar on smartphones', 'avia_framework' )	=> 'smartphones_sidebar_visible'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'sidebars',
			'name'		=> __( 'Page Sidebar Navigation', 'avia_framework' ),
			'desc'		=> __( 'Automatically list the subpages of a page in its sidebar.', 'avia_framework' ),
			'id'		=> 'page_nesting_nav',
			'type'		=> 'checkbox',
			'std'		=> 'true',
			'no_first'	=> true,
			'globalcss'	=> true
	);

$avia_elements[] = array(
			'slug'		=> 'sidebars',
			'name'		=> __( 'Sidebar Separator Styling', 'avia_framework' ),
			'desc'		=> __( 'How the sidebar is separated from the content.', 'avia_framework' ),
			'id'		=> 'sidebar_styling',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'With Border', 'avia_framework' )	=> '',
								__( 'No Border', 'avia_framework' )		=> 'no_sidebar_border',
								__( 'Shadow', 'avia_framework' )		=> 'sidebar_shadow',
							)
		);

$avia_elements[] = array(
			'slug'		=> 'sidebars',
			'name'		=> __( 'Left Sidebar Text Alignment', 'avia_framework' ),
			'desc'		=> __( 'Text alignment in the left sidebar.', 'avia_framework' ),
			'id'		=> 'sidebar_left_textalign',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Right', 'avia_framework' )	=> '',
								__( 'Left', 'avia_framework' )	=> 'align_left',
							)
		);


$avia_elements[] = array(
			'slug'			=> 'sidebars',
			'name'			=> __( 'Create New Sidebar Widget Areas', 'avia_framework' ),
			'desc'			=> sprintf( __( 'Add your own widget areas on the %s. Then choose one for each page while editing it.', 'avia_framework' ), "<a target='_blank' href='" . admin_url( 'widgets.php' ) . "'>" . __( 'Widgets Page', 'avia_framework' ) . '</a>' ),
			'id'			=> 'sidebars_widgetdescription',
			'type'			=> 'heading',
			'std'			=> '',
			'nodescription'	=> true
			);

