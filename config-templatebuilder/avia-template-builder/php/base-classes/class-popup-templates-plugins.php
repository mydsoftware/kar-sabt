<?php
namespace aviaBuilder\base;

use AviaHelper;

/**
 * Base class implements modal popup templates related to integrated plugins.
 * Some functions have been moved from main class Avia_Popup_Templates
 *
 * @added_by Günter
 * @since 5.0
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

if( ! class_exists( __NAMESPACE__ . '\aviaPopupTemplatesPlugins', false ) )
{
	class aviaPopupTemplatesPlugins extends \aviaBuilder\base\aviaPopupTemplatesResponsive
	{

		/**
		 * @since 5.0
		 */
		protected function __construct()
		{
			parent::__construct();
		}

		/**
		 * @since 5.0
		 */
		public function __destruct()
		{
			parent::__destruct();
		}

		/**
		 * Geolocation Template - Creates a container to fetch long and lat from a given address
		 *
		 * @since 4.8.2
		 * @param array $element
		 * @return array
		 */
		protected function geolocation_toggle( array $element  )
		{
			$title = isset( $element['title'] ) ? $element['title'] : __( 'Marker Location', 'avia_framework' );

			$c = array(
						array(
							'name'		=> __( 'Street and Number', 'avia_framework' ),
							'desc'		=> __( 'For example Main Street 15.', 'avia_framework' ),
							'id'		=> 'geo_street',
							'type'		=> 'input',
							'std'		=> ''
						),

						array(
							'name'		=> __( 'Postal Code', 'avia_framework' ),
							'desc'		=> __( 'For example 12454.', 'avia_framework' ),
							'id'		=> 'geo_postalcode',
							'type'		=> 'input',
							'std'		=> ''
						),

						array(
							'name'		=> __( 'City', 'avia_framework' ),
							'desc'		=> __( 'For example Denver.', 'avia_framework' ),
							'id'		=> 'geo_city',
							'type'		=> 'input',
							'std'		=> ''
						),

						array(
							'name'		=> __( 'Country', 'avia_framework' ),
							'desc'		=> __( 'For example Canada.', 'avia_framework' ),
							'id'		=> 'geo_country',
							'type'		=> 'input',
							'std'		=> ''
						),

						array(
							'name'		=> __( 'Optional State', 'avia_framework' ),
							'desc'		=> __( 'Helps to find the right location.', 'avia_framework' ),
							'id'		=> 'geo_state',
							'type'		=> 'input',
							'std'		=> ''
						),

						array(
							'name'		=> __( 'Optional County', 'avia_framework' ),
							'desc'		=> __( 'Helps to find the right location.', 'avia_framework' ),
							'id'		=> 'geo_county',
							'type'		=> 'input',
							'std'		=> ''
						),

						array(
							'name'				=> __( 'Fetch Coordinates', 'avia_framework' ),
							'desc'				=> __( 'Gets the coordinates of the address above, so the map loads faster.', 'avia_framework' ),
							'title'				=> __( 'Fetch coordinates for address above', 'avia_framework' ),
							'title_active'		=> __( 'Fetching coordinates...', 'avia_framework' ),
							'type'				=> 'action_button',
							'container_class'	=> 'avia-geolocation_get_coordinates',
							'modal_on_load'		=> 'modal_btn_geolocation_get_coordinates'
						),

						array(
							'name'		=> __( 'Longitude', 'avia_framework' ),
							'desc'		=> __( 'Use a dot for decimals, for example 16.37366.', 'avia_framework' ),
							'id'		=> 'geo_lng',
							'type'		=> 'input',
							'std'		=> ''
						),

						array(
							'name'		=> __( 'Latitude', 'avia_framework' ),
							'desc'		=> __( 'Use a dot for decimals, for example 48.21475.', 'avia_framework' ),
							'id'		=> 'geo_lat',
							'type'		=> 'input',
							'std'		=> ''
						),
				);

			$template = array(
							array(
								'type'			=> 'template',
								'template_id'	=> 'toggle',
								'title'			=> $title,
								'content'		=> $c
							),
					);

			return $template;
		}

		/**
		 * Additional Leaflet Map and Leaflet Marker attributes
		 *
		 * @since 4.8.2
		 * @param array $element
		 * @return array
		 */
		protected function leaflet_attributes_toggle( array $element )
		{
			$id = isset( $element['id'] ) ? $element['id'] : 'add_attr';
			$name = isset( $element['name'] ) ? $element['name'] : __( 'Additional Attributes', 'avia_framework' );


			$desc  = __( 'Leaflet Map plugin settings that have no option here. Enter one per line as option="value".', 'avia_framework' );

			$c = array(
						array(
							'name'		=> $name,
							'desc'		=> $desc,
							'docu'		=> [
												'url'	=> 'https://kriesi.at/documentation/enfold/openstreetmaps-leaflet-maps/#additional-map-and-marker-attributes'
											],
							'id'		=> $id,
							'type'		=> 'textarea',
							'std'		=> '',
						)
				);

			$template = array(
								array(
									'type'			=> 'template',
									'template_id'	=> 'toggle',
									'title'			=> __( 'Additional Attributes', 'avia_framework' ),
									'content'		=> $c
								),
					);

			return $template;
		}

		/**
		 * Returns the image size toggle for WooCommerce Sliders and Grid
		 *
		 * @since 4.8
		 * @param array $element
		 * @return array
		 */
		protected function wc_image_size_toggle( array $element )
		{
			global $_wp_additional_image_sizes;

			$id = isset( $element['id'] ) ? $element['id'] : 'image_size';
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$sizes = array();
			$std = '';

			if( is_array( $_wp_additional_image_sizes ) )
			{
				if( array_key_exists( 'woocommerce_thumbnail', $_wp_additional_image_sizes ) )
				{
					$std = 'woocommerce_thumbnail';
					$key = sprintf( __( 'Use default - WooCommerce Thumbnail (%d*%d)', 'avia_framework' ), $_wp_additional_image_sizes['woocommerce_thumbnail']['width'], $_wp_additional_image_sizes['woocommerce_thumbnail']['height'] );
					$sizes[ $key ] = 'woocommerce_thumbnail';
				}
				else if( array_key_exists( 'shop_catalog', $_wp_additional_image_sizes ) )
				{
					$std = 'shop_catalog';
					$key = sprintf( __( 'Use default - Shop Catalog (%d*%d)', 'avia_framework' ), $_wp_additional_image_sizes['shop_catalog']['width'], $_wp_additional_image_sizes['shop_catalog']['height'] );
					$sizes[ $key ] = 'shop_catalog';
				}
			}

			if( empty( $sizes ) )
			{
				$sizes[ __( 'Use default', 'avia_framework' ) ] = '';
			}

			$sizes = array_merge( $sizes, AviaHelper::get_registered_image_sizes( array( $std ), false, true ) );

			$c = array(

						array(
							'name'		=> __( 'Select Image Size', 'avia_framework' ),
							'desc'		=> __( 'A larger size can look sharper in some layouts. Change the default in Appearance &gt; Customize &gt; WooCommerce &gt; Product Images.', 'avia_framework' ),
							'id'		=> $id,
							'type'		=> 'select',
							'std'		=> $std,
							'lockable'	=> $lockable,
							'subtype'	=>  $sizes
						)

				);

			$template = array(
							array(
								'type'			=> 'template',
								'template_id'	=> 'toggle',
								'title'			=> __( 'Image Size', 'avia_framework' ),
								'content'		=> $c
							),
					);


			return $template;
		}

		/**
		 *  Select boxes for WooCommerce Options for non product elements
		 *
		 * @since 4.5.7.1
		 * @param array $element
		 * @return array
		 */
		protected function wc_options_non_products( array $element )
		{
			$required = array( 'link', 'parent_in_array', implode( ',', get_object_taxonomies( 'product', 'names' ) ) );
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$sort = array(
							__( 'WooCommerce default', 'avia_framework' )	=> '',
							__( 'Sort alphabetically', 'avia_framework' )			=> 'title',
							__( 'Sort by most recent', 'avia_framework' )			=> 'date',
							__( 'Sort by price', 'avia_framework' )					=> 'price',
							__( 'Sort by popularity', 'avia_framework' )			=> 'popularity',
							__( 'Sort randomly', 'avia_framework' )					=> 'rand',
							__( 'Sort by menu order and name', 'avia_framework' )	=> 'menu_order',
							__( 'Sort by average rating', 'avia_framework' )		=> 'rating',
							__( 'Sort by relevance', 'avia_framework' )				=> 'relevance',
							__( 'Sort by Product ID', 'avia_framework' )			=> 'id'
						);

			/**
			 * @since 4.5.7.1
			 * @param array $sort
			 * @param array $element
			 * @return array
			 */
			$sort = apply_filters( 'avf_alb_wc_options_non_products_sort', $sort, $element );


			$template = array();

			$template[] = array(
								'name'		=> __( 'WooCommerce Out Of Stock Product Visibility', 'avia_framework' ),
								'desc'		=> __( 'Show or hide products that are out of stock.', 'avia_framework' ),
								'id'		=> 'wc_prod_visible',
								'type'		=> 'select',
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required,
								'subtype'	=> array(
													__( 'WooCommerce default', 'avia_framework' ) => '',
													__( 'Hide products out of stock', 'avia_framework' )	=> 'hide',
													__( 'Show products out of stock', 'avia_framework' )	=> 'show'
												)
							);

			$template[] = array(
								'name'		=> __( 'WooCommerce Hidden Products Visibility', 'avia_framework' ),
								'desc'		=> __( 'Show or hide products whose catalog visibility is set to hidden.', 'avia_framework' ),
								'id'		=> 'wc_prod_hidden',
								'type'		=> 'select',
								'std'		=> 'hide',
								'lockable'	=> $lockable,
								'required'	=> $required,
								'subtype'	=> array(
													__( 'Show all products', 'avia_framework' )			=> '',
													__( 'Hide hidden products', 'avia_framework' )		=> 'hide',
													__( 'Show hidden products only', 'avia_framework' )	=> 'show'
												)
							);

			$template[] = array(
								'name'		=> __( 'WooCommerce Featured Products Visibility', 'avia_framework' ),
								'desc'		=> __( 'Show or hide products marked as featured.', 'avia_framework' ),
								'id'		=> 'wc_prod_featured',
								'type'		=> 'select',
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required,
								'subtype'	=> array(
													__( 'Show all products', 'avia_framework' )				=> '',
													__( 'Hide featured products', 'avia_framework' )		=> 'hide',
													__( 'Show featured products only', 'avia_framework' )	=> 'show'
												)
							);

			$template[] = array(
								'name'		=> __( 'WooCommerce On Sale Products Visibility', 'avia_framework' ),
								'desc'		=> __( 'A variable product counts as on sale if one of its variations has a sale price.', 'avia_framework' ),
								'id'		=> 'wc_prod_sale',
								'type'		=> 'select',
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required,
								'subtype'	=> array(
													__( 'Show all products', 'avia_framework' )					=> '',
													__( 'Show sale products only', 'avia_framework' )			=> 'on_sale',
													__( 'Show not on sale products only', 'avia_framework' )	=> 'not_on_sale'
												)
							);

			$template[] = array(
								'name'		=> __( 'WooCommerce Sorting Options', 'avia_framework' ),
								'desc'		=> __( 'How the products are sorted.', 'avia_framework' ),
								'docu'		=> [
													'url'	=> 'https://kriesi.at/documentation/enfold/woocommerce-shop/#product-filter-and-sorting-options'
												],
								'id'		=> 'prod_order_by',
								'type'		=> 'select',
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required,
								'subtype'	=> $sort
							);

			$template[] = array(
								'name'		=> __( 'WooCommerce Sorting Order', 'avia_framework' ),
								'desc'		=> __( 'Sort ascending or descending.', 'avia_framework' ),
								'id'		=> 'prod_order',
								'type'		=> 'select',
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required,
								'subtype'	=> array(
													__( 'WooCommerce default', 'avia_framework' ) => '',
													__( 'Ascending', 'avia_framework' )			=> 'ASC',
													__( 'Descending', 'avia_framework' )		=> 'DESC'
												)
							);

			return $template;
		}


		/**
		 *  Select boxes for WooCommerce Options for product elements
		 *
		 * @since 4.5.7.1
		 * @param array $element
		 * @return array
		 */
		protected function wc_options_products( array $element )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$sort = array(
							__( 'WooCommerce default', 'avia_framework' )	=> '0',
							__( 'Sort alphabetically', 'avia_framework' )			=> 'title',
							__( 'Sort by most recent', 'avia_framework' )			=> 'date',
							__( 'Sort by price', 'avia_framework' )					=> 'price',
							__( 'Sort by popularity', 'avia_framework' )			=> 'popularity',
							__( 'Sort randomly', 'avia_framework' )					=> 'rand',
							__( 'Sort by menu order and name', 'avia_framework' )	=> 'menu_order',
							__( 'Sort by average rating', 'avia_framework' )		=> 'rating',
							__( 'Sort by relevance', 'avia_framework' )				=> 'relevance',
							__( 'Sort by Product ID', 'avia_framework' )			=> 'id'
						);

			$sort_std = '0';

			if( ! empty( $element['sort_dropdown'] ) )
			{
				$sort = array_merge( array( __( 'Let visitors choose from a dropdown', 'avia_framework' ) => 'dropdown' ), $sort );
				$sort_std = 'dropdown';
			}

			/**
			 * @since 4.5.7.1
			 * @param array $sort
			 * @param array $element
			 * @return array
			 */
			$sort = apply_filters( 'avf_alb_wc_options_non_products_sort', $sort, $element );

			$template = array();

			$template[] = array(
								'name'		=> __( 'WooCommerce Out Of Stock Product Visibility', 'avia_framework' ),
								'desc'		=> __( 'Show or hide products that are out of stock.', 'avia_framework' ),
								'id'		=> 'wc_prod_visible',
								'type'		=> 'select',
								'std'		=> '',
								'lockable'	=> $lockable,
								'subtype'	=> array(
													__( 'WooCommerce default', 'avia_framework' ) => '',
													__( 'Hide products out of stock', 'avia_framework' )	=> 'hide',
													__( 'Show products out of stock', 'avia_framework' )	=> 'show'
												)
							);


			$template[] = array(
								'name'		=> __( 'WooCommerce Hidden Products Visibility', 'avia_framework' ),
								'desc'		=> __( 'Show or hide products whose catalog visibility is set to hidden.', 'avia_framework' ),
								'id'		=> 'wc_prod_hidden',
								'type'		=> 'select',
								'std'		=> '',
								'lockable'	=> $lockable,
								'subtype'	=> array(
													__( 'Show all products', 'avia_framework' )			=> '',
													__( 'Hide hidden products', 'avia_framework' )		=> 'hide',
													__( 'Show hidden products only', 'avia_framework' )	=> 'show'
												)
							);

			$template[] = array(
								'name'		=> __( 'WooCommerce Featured Products Visibility', 'avia_framework' ),
								'desc'		=> __( 'Show or hide products marked as featured.', 'avia_framework' ),
								'id'		=> 'wc_prod_featured',
								'type'		=> 'select',
								'std'		=> '',
								'lockable'	=> $lockable,
								'subtype'	=> array(
													__( 'Show all products', 'avia_framework' )				=> '',
													__( 'Hide featured products', 'avia_framework' )		=> 'hide',
													__( 'Show featured products only', 'avia_framework' )	=> 'show'
												)
							);

			$template[] = array(
								'name'		=> __( 'WooCommerce On Sale Products Visibility', 'avia_framework' ),
								'desc'		=> __( 'A variable product counts as on sale if one of its variations has a sale price.', 'avia_framework' ),
								'id'		=> 'wc_prod_sale',
								'type'		=> 'select',
								'std'		=> '',
								'lockable'	=> $lockable,
								'subtype'	=> array(
													__( 'Show all products', 'avia_framework' )					=> '',
													__( 'Show sale products only', 'avia_framework' )			=> 'on_sale',
													__( 'Show not on sale products only', 'avia_framework' )	=> 'not_on_sale'
												)
							);

			$template[] = array(
								'name'		=> __( 'WooCommerce Sidebar Filters', 'avia_framework' ),
								'desc'		=> __( 'Lets visitors filter these products with the WooCommerce price, rating and attribute filters in the sidebar.', 'avia_framework' ),
								'attention'	=> __( 'The filters only appear on the shop page and on product category pages.', 'avia_framework' ),
								'docu'		=> [
													'url'	=> 'https://kriesi.at/documentation/enfold/woocommerce-shop/#product-filter-and-sorting-options'
												],
								'id'		=> 'wc_prod_additional_filter',
								'type'		=> 'select',
								'std'		=> '',
								'lockable'	=> $lockable,
								'subtype'	=> array(
													__( 'Ignore filters', 'avia_framework' )	=> '',
													__( 'Use filters', 'avia_framework' )		=> 'use_additional_filter'
												)
							);

			$template[] = array(
								'name'		=> __( 'WooCommerce Sorting Options', 'avia_framework' ),
								'desc'		=> __( 'How the products are sorted.', 'avia_framework' ),
								'docu'		=> [
													'url'	=> 'https://kriesi.at/documentation/enfold/woocommerce-shop/#product-filter-and-sorting-options'
												],
								'id'		=> 'sort',
								'type'		=> 'select',
								'std'		=> $sort_std,
								'lockable'	=> $lockable,
								'subtype'	=> $sort
							);

			$template[] = array(
								'name'		=> __( 'WooCommerce Sorting Order', 'avia_framework' ),
								'desc'		=> __( 'Sort ascending or descending.', 'avia_framework' ),
								'id'		=> 'prod_order',
								'type'		=> 'select',
								'std'		=> '',
								'lockable'	=> $lockable,
								'subtype'	=> array(
													__( 'WooCommerce default', 'avia_framework' ) => '',
													__( 'Ascending', 'avia_framework' )			=> 'ASC',
													__( 'Descending', 'avia_framework' )		=> 'DESC'
												)
							);

			return $template;
		}

		/**
		 * Select boxes for WooCommerce Options for product taxonomies selection
		 * Integrates a fallback for old elements
		 *
		 * @since 5.4.1
		 * @param array $element
		 * @return array
		 */
		protected function wc_select_product_taxonomies_toggle( array $element )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			/**
			 * @since 5.4.1
			 * @param array $taxonomies
			 * @return array
			 */
			$taxonomies = apply_filters( 'avf_select_product_taxonomies', array( 'product_cat', 'product_tag' ) );

			$c = array(
						array(
							'name'		=> __( 'Selectbox For Entries', 'avia_framework' ),
							'desc'		=> __( 'Choose products from categories only, or from categories and tags.', 'avia_framework' ),
							'id'		=> 'select_type',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'subtype'	=> array(
												__( 'Select from categories only', 'avia_framework' )	=> '',
												__( 'Extended selectbox', 'avia_framework' )			=> 'extended'
											)
						),

						array(
							'name'		=> __( 'Products To Display', 'avia_framework' ),
							'desc'		=> __( 'Shows products from the selected categories or tags.', 'avia_framework' ),
							'id'		=> 'categories',
							'type'		=> 'select',
							'taxonomy'	=> 'product_cat',
							'subtype'	=> 'cat',
							'multiple'	=> 6,
							'std'		=> '',
							'lockable'	=> $lockable,
							'required' 	=> array( 'select_type', 'equals', '' )
						),

						array(
							'name'		=> __( 'Products To Display', 'avia_framework' ),
							'desc'		=> __( 'Shows products from the selected categories or tags.', 'avia_framework' ),
							'id'		=> 'link',
							'type'		=> 'linkpicker',
							'fetchTMPL'	=> true,
							'multiple'	=> 6,
							'std'		=> '',
							'lockable'	=> $lockable,
							'posttype'	=> 'product',
							'taxtype'	=> $taxonomies,
							'subtype'	=> array( __( 'Display Entries from:', 'avia_framework' ) => 'taxonomy' ),
							'required' 	=> array( 'select_type', 'not', '' )
						),

						array(
							'name'		=> __( 'Multiple Categories/Terms Relation', 'avia_framework' ),
							'desc'		=> __( 'With AND, a product must be in all selected categories or tags. Default is OR.', 'avia_framework' ),
							'id'		=> 'term_rel',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> true,
							'subtype'	=> array(
												__( 'OR', 'avia_framework' )	=> '',
												__( 'AND', 'avia_framework' )	=> 'AND'
											)
						)

				);

			if( isset( $element['show_images'] ) && true === $element['show_images'] )
			{
				$c[] = array(
							'name' 	=> __( 'Product Images', 'avia_framework' ),
							'desc' 	=> __( 'Show the product images.', 'avia_framework' ),
							'id' 	=> 'show_images',
							'type' 	=> 'select',
							'std' 	=> 'yes',
							'lockable'	=> $lockable,
							'subtype'	=> array(
												__( 'yes', 'avia_framework' )	=> 'yes',
												__( 'no', 'avia_framework' )	=> 'no'
											)
						);
			}

			$template = array(
							array(
								'type'			=> 'template',
								'template_id'	=> 'toggle',
								'title'			=> __( 'Products', 'avia_framework' ),
								'content'		=> $c
							),
					);

			return $template;
		}

	}
}
