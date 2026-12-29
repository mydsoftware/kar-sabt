<?php
/**
 * Shop Options Tab
 * ================
 *
 * @since 4.8.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;


$avia_elements[] = array(
			'slug'		=> 'shop',
			'name'		=> __( 'Header Shopping Cart Icon', 'avia_framework' ),
			'desc'		=> __( 'Where the cart icon appears.', 'avia_framework' ),
			'id'		=> 'cart_icon',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'subtype'	=> array(
								__( 'Floating at the side, once the cart has products', 'avia_framework' ) => '',
								__( 'Always floating at the side', 'avia_framework' )			=> 'always_display',
								__( 'Always in the main menu', 'avia_framework' )		=> 'always_display_menu',
								__( 'Hide', 'avia_framework' )							=> 'no_cart'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'shop',
			'name'		=> __( 'Header Account Icon', 'avia_framework' ),
			'desc'		=> __( 'An icon linking to the customer account or login page.', 'avia_framework' ),
			'id'		=> 'shop_account_icon',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'required'	=> array( 'header_position', '{contains}header_top' ),
			'subtype'	=> array(
								__( 'Do not show', 'avia_framework' )			=> '',
								__( 'Show in main menu', 'avia_framework' )	=> 'main_menu_end',
							)
		);

$avia_elements[] = array(
			'slug'		=> 'shop',
			'name'		=> __( 'Added To Cart Message For Layout Builder Products', 'avia_framework' ),
			'desc'		=> __( 'For product pages built with the Layout Builder.', 'avia_framework' ),
			'id'		=> 'add_to_cart_message',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'subtype'	=> array(
								__( 'Never show', 'avia_framework' )		=> '',
								__( 'Show only on errors', 'avia_framework' )	=> 'display_errors',
								__( 'Always show', 'avia_framework' )			=> 'display_all'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'shop',
			'name'		=> __( 'Product Layout On Overview Pages', 'avia_framework' ),
			'desc'		=> __( 'How products look on shop and category pages.', 'avia_framework' ),
			'id'		=> 'product_layout',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'subtype'	=> array(
								__( 'Default', 'avia_framework' )								=> '',
								__( 'Default without buttons', 'avia_framework' )				=> 'no_button',
								__( 'Minimal (no borders or buttons)', 'avia_framework' )		=> 'minimal',
								__( 'Minimal Overlay with centered text', 'avia_framework' )	=> 'minimal-overlay',
							)
		);

$avia_elements[] = array(
			'slug'		=> 'shop',
			'name'		=> __( 'Product Gallery', 'avia_framework' ),
			'desc'		=> __( 'The image gallery on single product pages.', 'avia_framework' ),
			'id'		=> 'product_gallery',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'subtype'	=> array(
								__( 'Enfold gallery (default)', 'avia_framework' )	=> '',
								__( 'WooCommerce gallery', 'avia_framework' )	=> 'wc_30_gallery',
							)
		);

$avia_elements[] = array(
			'slug'		=> 'shop',
			'name'		=> __( 'Main Shop Page Banner', 'avia_framework' ),
			'desc'		=> __( 'A full-width banner with a description on the shop page.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/woocommerce-shop/#shop-page-banner'
							],
			'id'		=> 'shop_banner',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'subtype'	=> array(
								__( 'No banner', 'avia_framework' )												=> '',
								__( 'Background image with parallax effect', 'avia_framework' )						=> 'av-active-shop-banner',
								__( 'Background image that scrolls', 'avia_framework' )						=> 'av-active-shop-banner av-scroll',
								__( 'Responsive image, description below', 'avia_framework' )	=> 'av-active-shop-banner av-responsive'
							)
		);

$avia_elements[] = array(
			'slug'			=> 'shop',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_shop_banner_start',
			'class'			=> '',
			'required'		=> array( 'shop_banner', '{contains}av-active-shop-banner' ),
			'nodescription'	=> true
		);


$avia_elements[] = array(
			'slug'		=> 'shop',
			'name'		=> __( 'Shop Page Banner Location', 'avia_framework' ),
			'desc'		=> __( 'Where the banner appears.', 'avia_framework' ),
			'id'		=> 'shop_banner_location',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'required'	=> array( 'header_title_bar', '{not}hidden_title_bar' ),
			'subtype'	=> array(
								__( 'Above the title and breadcrumbs', 'avia_framework' )	=> '',
								__( 'Below the title and breadcrumbs', 'avia_framework' )	=> 'av-shop-banner-below',
							)
		);

$avia_elements[] = array(
			'slug'		=> 'shop',
			'name'		=> __( 'Shop Banner Image', 'avia_framework' ),
			'desc'		=> __( 'Upload a new image or choose one from your media library.', 'avia_framework' ),
			'id'		=> 'shop_banner_image',
			'type'		=> 'upload',
			'required'	=> array( 'shop_banner', '{contains}av-active-shop-banner' ),
			'label'		=> __( 'Use Image as banner', 'avia_framework' )
		);

$avia_elements[] = array(
			'slug'		=> 'shop',
			'name'		=> __( 'Shop Banner Image Color Overlay', 'avia_framework' ),
			'desc'		=> __( 'Leave empty for no color.', 'avia_framework' ),
			'id'		=> 'shop_banner_overlay_color',
			'type'		=> 'colorpicker',
			'std'		=> '#000000',
			'required'	=> array( 'shop_banner', '{contains}av-active-shop-banner' ),
			'class'		=> 'av_2columns av_col_1'
		);

$avia_elements[] =	array(
			'slug'		=> 'shop',
			'name'		=> __( 'Overlay Opacity', 'avia_framework' ),
			'desc'		=> __( 'Used for background images only.', 'avia_framework' ),
			'id'		=> 'shop_banner_overlay_opacity',
			'type'		=> 'select',
			'std'		=> '0.5',
			'no_first'	=> true,
			'required'	=> array( 'shop_banner', '{contains}av-active-shop-banner' ),
			'class'		=> 'av_2columns av_col_2',
			'subtype'	=> array(
								'0.1'	=> '0.1',
								'0.2'	=> '0.2',
								'0.3'	=> '0.3',
								'0.4'	=> '0.4',
								'0.5'	=> '0.5',
								'0.6'	=> '0.6',
								'0.7'	=> '0.7',
								'0.8'	=> '0.8',
								'0.9'	=> '0.9',
								'1'		=> '1'
							)
		);


$avia_elements[] =	array(
			'slug'		=> 'shop',
			'name'		=> __( 'Shop Description', 'avia_framework' ),
			'desc'		=> __( 'A short description or welcome note for your shop page.', 'avia_framework' ),
			'id'		=> 'shop_banner_message',
			'type'		=> 'textarea',
			'std'		=> '',
			'required'	=> array( 'shop_banner', '{contains}av-active-shop-banner' ),
			'class'		=> 'av_2columns av_col_1',
		);

$avia_elements[] =	array(
			'slug'		=> 'shop',
			'name'		=> __( 'Shop Description Color', 'avia_framework' ),
			'desc'		=> __( 'Leave empty to use the default.', 'avia_framework' ),
			'id'		=> 'shop_banner_message_color',
			'type'		=> 'colorpicker',
			'std'		=> '#ffffff',
			'required'	=> array( 'shop_banner', '{contains}av-active-shop-banner' ),
			'class'		=> 'av_2columns av_col_2'
		);

$avia_elements[] =	array(
			'slug'		=> 'shop',
			'name'		=> __( 'Enable Banner For Product Category Pages', 'avia_framework' ),
			'desc'		=> __( 'Show the banner on product category pages too. You can also set a banner for each category.', 'avia_framework' ),
			'id'		=> 'shop_banner_global',
			'type'		=> 'checkbox',
			'std'		=> false,
			'required'	=> array( 'shop_banner', '{contains}av-active-shop-banner' )
		);

$avia_elements[] = array(
			'slug'			=> 'shop',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_shop_banner_end',
			'required'		=> array( 'shop_banner', '{contains}av-active-shop-banner' ),
			'nodescription' => true
		);
