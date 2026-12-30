<?php
/**
 * Class defines option templates for ALB elements
 * These templates replace an element in the options array.
 * Nested templates are supported.
 *
 * Basic structure, not all arguments are supported by every template element (example):
 *
 *			array(
 *						'type'					=> 'template',
 *						'template_id'			=> 'date_query',
 *						'required'				=> ! isset() | array()     //	used for all elements
 *						'template_required'		=> array(
 *														0	=> array( 'slide_type', 'is_empty_or', 'entry-based' )
 *													),
 *						'content'				=> ! isset() | array( array of elements - can be templates also )
 *						'templates_include'		=> ! isset() | array( list of needed subtemplates ),
 *						'subtype'				=> mixed					//	allows to change subtype e.g. for select boxes
 *						'args'					=> mixed					//	e.g. shortcode class
 *
 *					),
 *
 * Also allows to store HTML code snippets (can be used in editor elements like e.g. 'element stretches/fullwidth').
 *
 * @added_by Günter
 * @since 4.5.7.1
 * @since 4.6.4			supports dynamic added templates
 * @since 4.8.4			moved basic methods to base class
 */

if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

if( ! class_exists( 'Avia_Popup_Templates', false ) )
{

	class Avia_Popup_Templates extends aviaBuilder\base\aviaPopupTemplatesPlugins
	{
		/**
		 * Holds the instance of this class
		 *
		 * @since 4.5.7.1
		 * @var Avia_Popup_Templates
		 */
		static private $_instance = null;

		/**
		 * Return the instance of this class
		 *
		 * @since 4.5.7.1
		 * @return Avia_Popup_Templates
		 */
		static public function instance()
		{
			if( is_null( Avia_Popup_Templates::$_instance ) )
			{
				Avia_Popup_Templates::$_instance = new Avia_Popup_Templates();
			}

			return Avia_Popup_Templates::$_instance;
		}

		/**
		 * @since 4.5.7.1
		 */
		protected function __construct()
		{
			parent::__construct();

			$this->set_predefined_html_templates();

			/**
			 * Allow 3-rd party to register own templates
			 *
			 * @since 4.6.4
			 * @param Avia_Popup_Templates $this
			 */
			do_action( 'ava_popup_register_dynamic_templates', $this );
		}

		/**
		 * @since 4.6.4
		 */
		public function __destruct()
		{
			parent::__destruct();
		}



		/**
		 * Returns a toggle container section.
		 * Content is filled from
		 *		- 'content'
		 *		- 'templates_include'
		 *
		 * @since 4.6.4
		 * @param array $element
		 * @return array|false
		 */
		protected function toggle_container( array $element )
		{
			$title = ! empty( $element['title'] ) ? $element['title'] : __( 'Click to view content', 'avia_framework' );
			$open = array(
						'type'          => 'toggle_container',
						'nodescription' => true
					);

			$close = array(
						'type'          => 'toggle_container_close',
						'nodescription' => true
					);

			$content = false;
			if( ! empty( $element['content'] ) )
			{
				$content = $element['content'];
			}
			else if( ! empty( $element['templates_include'] ) )
			{
				$content = $this->get_templates_to_include( $element );
			}

			if( empty( $content ) )
			{
				return false;
			}

			$result = array_merge( array( $open ), $content, array( $close ) );
			return $result;
		}

		/**
		 * Returns a toggle section.
		 * Content is filled from
		 *		- 'content'
		 *		- 'templates_include'
		 *
		 * @since 4.6.4
		 * @param array $element
		 * @return array|false
		 */
		protected function toggle( array $element )
		{
			$title = ! empty( $element['title'] ) ? $element['title'] : __( 'Click to view content', 'avia_framework' );
			$class = ! empty( $element['container_class'] ) ? $element['container_class'] : '';

			$required = ! empty( $element['required'] ) ? $element['required'] : array();

			$open = array(
						'type'				=> 'toggle',
						'name'				=> $title,
						'nodescription'		=> true,
						'container_class'	=> $class,
						'required'			=> $required
					);

			$close = array(
						'type'          => 'toggle_close',
						'nodescription' => true,
					);

			$content = false;
			if( ! empty( $element['content'] ) )
			{
				$content = $element['content'];
			}
			else if( ! empty( $element['templates_include'] ) )
			{
				$content = $this->get_templates_to_include( $element );
			}

			if( empty( $content ) )
			{
				return false;
			}

			$result = array_merge( array( $open ), $content, array( $close ) );
			return $result;
		}

		/**
		 * Returns a screen options toggle section.
		 *
		 * @since 4.6.4
		 * @param array $element
		 * @return array
		 */
		protected function screen_options_toggle( array $element )
		{

			$screen = $this->screen_options_tab( $element, false );

			$template = array(
							array(
								'type'          => 'template',
								'template_id'	=> 'toggle',
								'title'			=> __( 'Responsive', 'avia_framework' ),
								'content'		=> $screen,
								'nodescription'	=> true
							)
						);

			return $template;
		}

		/**
		 * Returns a screen options toggle for columns.
		 *
		 * @since 4.6.4
		 * @param array $element
		 * @return array
		 */
		protected function columns_visibility_toggle( array $element )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;
			$allow_order = isset( $element['allow_order'] ) ? $element['allow_order'] : true;

			$desc  = __( 'Columns can only be hidden on mobile devices, where they use the full screen width.', 'avia_framework' );

			$c = array(

						array(
							'name'		=> __( 'Element Visibility', 'avia_framework' ),
							'desc'		=> $desc,
							'type'		=> 'heading',
							'description_class' => 'av-builder-note av-neutral',
						),

						array(
							'name'		=> __( 'Mobile display', 'avia_framework' ),
							'id'		=> 'mobile_display',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'subtype'	=> array(
											__( 'Always display', 'avia_framework' )			=> '',
											__( 'Hide on mobile devices', 'avia_framework' )	=> 'av-hide-on-mobile',
										)
						)
				);

			if( true === $allow_order )
			{
				$c[] = array(
							'name'		=> __( 'Mobile Breakpoint Position', 'avia_framework' ),
							'desc'		=> __( 'Position of this column when columns switch to full width. Only used when &quot;Column Behaviour&quot; is set to individual.', 'avia_framework' ),
							'id'		=> 'mobile_col_pos',
							'type'		=> 'select',
							'std'		=> 0,
							'lockable'	=> $lockable,
							'required'	=> array( 'mobile_display', 'equals', '' ),
							'subtype'	=> array(
											__( 'Position 1', 'avia_framework' )	=> 0,
											__( 'Position 2', 'avia_framework' )	=> 1,
											__( 'Position 3', 'avia_framework' )	=> 2,
											__( 'Position 4', 'avia_framework' )	=> 3,
											__( 'Position 5', 'avia_framework' )	=> 4,
											__( 'Position 6', 'avia_framework' )	=> 5
										)
						);
			}

			$template = array(
							array(
								'type'			=> 'template',
								'template_id'	=> 'toggle',
								'title'			=> __( 'Responsive', 'avia_framework' ),
								'content'		=> $c
							),
					);

			return $template;
		}

		/**
		 * Returns a developer options toggle section.
		 *
		 * @since 4.6.4
		 * @param array $element
		 * @return array
		 */
		protected function developer_options_toggle( array $element )
		{
			$dev = array();
			$shortcode = isset( $element['args']['sc'] ) && $element['args']['sc'] instanceof aviaShortcodeTemplate ? $element['args']['sc'] : null;
			if( is_null( $shortcode ) )
			{
				return $dev;
			}

			$nested = isset( $element['args']['nested'] ) ? $element['args']['nested'] : '';
			$visible = $shortcode->get_developer_elements( $dev, $nested );
			if( empty( $dev ) )
			{
				return $dev;
			}

			$template = array(
							array(
								'type'          => 'template',
								'template_id'	=> 'toggle',
								'title'			=> __( 'Developer Settings', 'avia_framework' ),
								'content'		=> $dev,
								'nodescription'	=> true,
								'container_class'	=> $visible
							)
						);

			return $template;
		}

		/**
		 * Element Disabled In Performance Tab Template
		 *
		 * @since 4.6.4
		 * @param array $element
		 * @return array
		 */
		protected function element_disabled( array $element )
		{
			$default = __( 'This element is turned off in Kar-Sabt &raquo; Performance.', 'avia_framework' );
			$anchor = ! empty( $element['args']['anchor'] ) ? trim( $element['args']['anchor'] ) : 'goto_performance';

			$desc  = ! empty( $element['args']['desc'] ) ? trim( $element['args']['desc'] ) : $default;
			$desc .= '<br/><br/><a target="_blank" href="' . admin_url( 'admin.php?page=avia#' . $anchor ) . '">' . __( 'Enable it here', 'avia_framework' ) . '</a><br/><br/>';

			$template = array(
							array(
								'name' 	=> __( 'Element disabled', 'avia_framework' ),
								'desc' 	=> $desc,
								'type' 	=> 'heading',
								'description_class' => 'av-builder-note av-error',
							)

				);

			return $template;
		}

		/**
		 * Video Template
		 *
		 * @since 4.6.4
		 * @param array $element
		 * @return array
		 */
		protected function avia_builder_post_type_option( array $element )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$desc = __( 'Leave empty to use all post types.', 'avia_framework' );
			$att1 = __( 'Selected categories are ignored unless you also select their post type.', 'avia_framework' );

			$required = isset( $element['required'] ) && is_array( $element['required'] ) ? $element['required'] : array();

			$template = array(
							array(
								'name'		=> __( 'Select Post Type', 'avia_framework' ),
								'desc'		=> $desc,
								'attention'	=> $att1,
								'id'		=> 'post_type',
								'type'		=> 'select',
								'std'		=> '',
								'multiple'	=> 6,
								'lockable'	=> $lockable,
								'required'	=> $required,
								'subtype'	=> AviaHtmlHelper::get_registered_post_type_array()
							)
				);

			return $template;
		}


		/**
		 * Linkpicker Template
		 *
		 * @since 4.6.4
		 * @param array $element
		 * @return array
		 */
		protected function linkpicker_toggle( array $element )
		{
			$id = isset( $element['id'] ) ? $element['id'] : 'link';
			$name = ! empty( $element['name'] ) ? $element['name'] : __( 'Text Link?', 'avia_framework' );
			$desc = ! empty( $element['desc'] ) ? $element['desc'] : __( 'Where the element links to.', 'avia_framework' );
			$std = ! empty( $element['std'] ) ? $element['std'] : '';
			$required = ! empty( $element['required'] ) ? $element['required'] : array();
			$link_required = ! empty( $element['link_required'] ) ? $element['link_required'] : array( $id, 'not_empty_and', 'lightbox' );
			$target_id = isset( $element['target_id'] ) ? $element['target_id'] : 'linktarget';
			$target_std = isset( $element['target_std'] ) ? $element['target_std'] : '';
			$title_attr = isset( $element['title_attr'] ) && true === $element['title_attr'];
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;
			$dynamic = isset( $element['dynamic'] ) ? $element['dynamic'] : false;
			$dynamic_id = isset( $element['dynamic_id'] ) ? $element['dynamic_id'] : "{$id}_dynamic";
			$dynamic_clear = isset( $element['dynamic_clear'] ) ? $element['dynamic_clear'] : false;

			/**
			 * @used_by				avia_ACF::handler_avf_dynamic_dropdown_array()			10
			 * @since 6.0
			 * @param array $dynamic
			 * @param string $context
			 * @param array $element
			 * @return array
			 */
			$dynamic = apply_filters( 'avf_dynamic_dropdown_array', [ 'wp_custom_field' ], __METHOD__, $element );

			$subtype = array();
			if( isset( $element['subtype'] ) && is_array( $element['subtype'] ) )
			{
				$subtype = $element['subtype'];
			}
			else
			{
				$subtype_keys = ! empty( $element['subtypes'] ) ? $element['subtypes'] : array( 'no', 'manually', 'single', 'taxonomy' );

				foreach( $subtype_keys as $key )
				{
					switch( $key )
					{
						case 'no':
							$subtype[ __( 'No Link', 'avia_framework' ) ] = '';
							break;
						case 'default':
							$subtype[ __( 'Use Default Link', 'avia_framework' ) ] = 'default';
							break;
						case 'manually':
							$subtype[ __( 'Set Manually', 'avia_framework' ) ] = 'manually';
							break;
						case 'single':
							$subtype[ __( 'Single Entry', 'avia_framework' ) ] = 'single';
							break;
						case 'taxonomy':
							$subtype[ __( 'Taxonomy Overview Page', 'avia_framework' ) ] = 'taxonomy';
							break;
						case 'lightbox':
							$subtype[ __( 'Open in Lightbox', 'avia_framework' ) ] = 'lightbox';
							break;
						default:
							break;
					}
				}
			}

			$c = array(
						array(
							'name'		=> $name,
							'desc'		=> $desc,
							'id'		=> $id,
							'type'		=> 'linkpicker',
							'std'		=> $std,
							'fetchTMPL'	=> true,
							'lockable'	=> $lockable,
							'required'	=> $required,
							'subtype'	=> $subtype
						)
				);

			if( is_array( $dynamic ) )
			{
				$desc  = __( 'A custom field that holds the link. Leave empty to use the setting above.', 'avia_framework' );

				$c[] = array(
							'name'				=> __( 'Custom Field Link', 'avia_framework' ),
							'desc'				=> $desc,
							'docu'				=> [
														'url'	=> 'https://kriesi.at/documentation/enfold/custom-layout-and-dynamic-content/#custom-field-link-formats'
													],
							'id'				=> $dynamic_id,
							'type'				=> 'input',
							'std'				=> '',
							'container_class'	=> 'avia-link-element-dynamic',
							'lockable'			=> true,
							'tmpl_set_default'	=> false,
							'dynamic'			=> $dynamic,
							'dynamic_clear'		=> $dynamic_clear
						);
			}

			if( ! isset( $element['no_target'] ) || true !== $element['no_target'] )
			{
				$c[] = array(
							'name'		=> __( 'Open In New Window', 'avia_framework' ),
							'desc'		=> __( 'Where the link opens.', 'avia_framework' ),
							'info'		=> __( 'Options like nofollow can be turned on in Kar-Sabt &raquo; SEO Support.', 'avia_framework' ),
							'id'		=> $target_id,
							'type'		=> 'select',
							'std'		=> $target_std,
							'lockable'	=> $lockable,
							'required'	=> $link_required,
							'subtype'	=> AviaHtmlHelper::linking_options(),
						);
			}

			if( $title_attr )
			{
				$c[] = array(
							'name'		=> __( 'Custom Title Attribute', 'avia_framework' ),
							'desc'		=> __( 'Shown as a tooltip on hover and read by screen readers. Leave empty to use the default.', 'avia_framework' ),
							'id'		=> 'title_attr',
							'type'		=> 'input',
							'std'		=> '',
							'lockable'	=> $lockable,
							'required'	=> $link_required,
							'dynamic'	=> []
						);
			}

			if( isset( $element['no_toggle'] ) && true === $element['no_toggle'] )
			{
				$template = $c;
			}
			else
			{
				$template = array(
								array(
									'type'			=> 'template',
									'template_id'	=> 'toggle',
									'title'			=> __( 'Link Settings', 'avia_framework' ),
									'content'		=> $c
								),
					);
			}

			return $template;
		}

		/**
		 * File Download Template
		 *
		 * @since 5.7
		 * @param array $element
		 * @return array
		 */
		protected function file_download( array $element )
		{
			$id = ! empty( $element['id'] ) ? $element['id'] :'download_file';
			$required = ! empty( $element['required'] ) ? $element['required'] : array();
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$desc  = __( 'Choose a file from your media library or enter a link to a file.', 'avia_framework' );


			$template[] = array(
								'name'		=> __( 'Select A File For Download', 'avia_framework' ),
								'desc'		=> $desc,
								'id'		=> $id,
								'type'		=> 'file_download',
								'title'		=> __( 'Select File For Download', 'avia_framework' ),
								'button'	=> __( 'Use File', 'avia_framework' ),
								'std'		=> 'https://',
								'lockable'	=> $lockable,
								'required'	=> $required,
							);

			return $template;
		}


		/**
		 * Custom field image template to replace content of image element
		 *
		 * @since 6.0
		 * @param array $element
		 * @return array
		 */
		protected function custom_field_image( array $element )
		{
			$desc_def = __( 'A custom field with an image ID that replaces the image above. You still need to select an image above as a fallback.', 'avia_framework' );

			$id = ! empty( $element['id'] ) ? $element['id'] :'src_dynamic';
			$desc = ! empty( $element['desc'] ) ? $element['desc'] : $desc_def;
			$required = ! empty( $element['required'] ) ? $element['required'] : array();
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			/**
			 * @used_by				avia_ACF::handler_avf_dynamic_dropdown_array()			10
			 * @since 6.0
			 * @param array $dynamic
			 * @param string $context
			 * @param array $element
			 * @return array
			 */
			$dynamic = apply_filters( 'avf_dynamic_dropdown_array', [ 'wp_custom_field' ], __METHOD__, $element );

			$template = array(

							array(
								'name'				=> __( 'Custom Field Image', 'avia_framework' ),
								'desc'				=> $desc,
								'docu'				=> [
															'url'	=> 'https://kriesi.at/documentation/enfold/custom-layout-and-dynamic-content/#replace-images-using-custom-fields'
														],
								'id'				=> $id,
								'type'				=> 'input',
								'std'				=> '',
								'container_class'	=> 'avia-image-element-dynamic',
								'lockable'			=> $lockable,
								'tmpl_set_default'	=> false,
								'required'			=> $required,
								'dynamic'			=> $dynamic,
								'dynamic_clear'		=> true
							)

					);


			return $template;
		}

		/**
		 * Custom field gallery template to replace content of image element
		 *
		 * @since 6.0
		 * @param array $element
		 * @return array
		 */
		protected function custom_field_gallery( array $element )
		{
			$id = ! empty( $element['id'] ) ? $element['id'] :'ids_dynamic';
			$required = ! empty( $element['required'] ) ? $element['required'] : array();
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			/**
			 * @used_by				avia_ACF::handler_avf_dynamic_dropdown_array()			10
			 * @since 6.0
			 * @param array $dynamic
			 * @param string $context
			 * @param array $element
			 * @return array
			 */
			$dynamic = apply_filters( 'avf_dynamic_dropdown_array', [ 'wp_custom_field' ], __METHOD__, $element );

			$template = array(

							array(
								'name'				=> __( 'Custom Field Gallery Images', 'avia_framework' ),
								'desc'				=> __( 'A custom field with image IDs separated by commas, for example 1025,2550. Leave empty to use the images above.', 'avia_framework' ),
								'docu'				=> [
															'url'	=> 'https://kriesi.at/documentation/enfold/custom-layout-and-dynamic-content/#replace-gallery-images-using-custom-fields'
														],
								'id'				=> $id,
								'type'				=> 'input',
								'std'				=> '',
								'container_class'	=> 'avia-image-element-dynamic',
								'lockable'			=> $lockable,
								'tmpl_set_default'	=> false,
								'required'			=> $required,
								'dynamic'			=> $dynamic,
								'dynamic_clear'		=> true
							)

					);


			return $template;
		}

		/**
		 * Video Template
		 *
		 * @since 4.6.4
		 * @param array $element
		 * @return array
		 */
		protected function video( array $element )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$text = '';

			// if self hosted is disabled
			if( avia_get_option( 'disable_mediaelement' ) == 'disable_mediaelement' )
			{
				$text  = __( 'Enter a link to a video, for example on YouTube or Vimeo.', 'avia_framework' ) . ' ';
				$text .= __( 'Self-hosted videos are turned off in Kar-Sabt &raquo; Performance.', 'avia_framework' );
			}
			// if youtube/vimeo is disabled
			else if( avia_get_option( 'disable_video' ) == 'disable_video' )
			{
				$text  = __( 'Upload a new video or choose one from your media library.', 'avia_framework' ) . ' ';
				$text .= __( 'YouTube, Vimeo and other video services are turned off in Kar-Sabt &raquo; Performance.', 'avia_framework' );
			}
			// all video enabled
			else
			{
				$text = __( 'Upload a video, choose one from your media library or enter a link.', 'avia_framework' );
			}


			$template = array();
			$id = ! empty( $element['id'] ) ? $element['id'] :'video';
			$required = ! empty( $element['required'] ) ? $element['required'] : array();

			$template[] = array(
								'name'		=> __( 'Choose Video', 'avia_framework' ),
								'desc'		=> $text,
								'docu'		=> [
													'url'	=> 'https://kriesi.at/documentation/enfold/video/#video-sources-and-formats'
												],
								'id'		=> $id,
								'type'		=> 'video',
								'title'		=> __( 'Select Video', 'avia_framework' ),
								'button'	=> __( 'Use Video', 'avia_framework' ),
								'std'		=> 'https://',
								'lockable'	=> $lockable,
								'required'	=> $required,
							);

			if( ! empty( $element['args']['html_5_urls'] ) )
			{
				$desc = __( 'Optional: the same video in another format (mp4, ogv or webm) for browsers that cannot play the first one.', 'avia_framework' );

				for( $i = 1; $i <= 2; $i++ )
				{
					$element = $template[0];

					$element['id'] = "{$id}_{$i}";
					$element['name'] =  __( 'Choose Another Video (HTML5 Only)', 'avia_framework' );
					$element['desc'] = $desc;

					$template[] = $element;
				}
			}

			return $template;
		}

		/**
		 * Slideshow Video Player Settings Template
		 *
		 * @since 4.6.4
		 * @param array $element
		 * @return array
		 */
		protected function slideshow_player( array $element )
		{
			$required = ! empty( $element['required'] ) ? $element['required'] : array();
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$template = array(
							array(
								'name'		=> __( 'Disable Autoplay', 'avia_framework' ),
								'desc'		=> __( 'Check to stop the video from playing automatically. Autoplayed videos are muted.', 'avia_framework' ),
								'id'		=> 'video_autoplay',
								'type'		=> 'checkbox',
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required
							),

							array(
								'name'	=> __( 'Hide Video Controls', 'avia_framework' ),
								'desc'		=> __( 'Check to hide the player controls of YouTube and self-hosted videos.', 'avia_framework' ),
								'id'		=> 'video_controls',
								'type'		=> 'checkbox',
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required,
							),

							array(
								'name'		=> __( 'Mute Video Player', 'avia_framework' ),
								'desc'		=> __( 'Check to mute the video.', 'avia_framework' ),
								'id'		=> 'video_mute',
								'type'		=> 'checkbox',
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required,
							),

							array(
								'name'		=> __( 'Loop Video Player', 'avia_framework' ),
								'desc'		=> __( 'Check to replay the video instead of moving to the next slide.', 'avia_framework' ),
								'id'		=> 'video_loop',
								'type'		=> 'checkbox',
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required,
							)
				);

			return $template;
		}

		/**
		 * Slideshow Fallback Image Template
		 *
		 * @since 4.6.4
		 * @param array $element
		 * @return array
		 */
		protected function slideshow_fallback_image( array $element )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$template = array(

							array(
								'name'		=> __( 'Choose a preview/fallback image', 'avia_framework' ),
								'desc'		=> __( 'Upload a new image or choose one from your media library.', 'avia_framework' ) . ' ' . __( 'Shown instead of the video on most mobile devices and while lazy loading.', 'avia_framework' ),
								'id'		=> 'mobile_image',
								'type'		=> 'image',
								'fetch'		=> 'id',
								'title'		=> __( 'Choose Image', 'avia_framework' ),
								'button'	=> __( 'Choose Image','avia_framework' ),
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> array( 'slide_type', 'equals', 'video' ),
							),

							array(
								'name'		=> __( 'Mobile Fallback Image Link', 'avia_framework' ),
								'desc'		=> __( 'Optional link to a YouTube or Vimeo video that opens in a lightbox when the image is tapped. Self-hosted videos open in a new window.', 'avia_framework' ),
								'id'		=> 'fallback_link',
								'type'		=> 'input',
								'std'		=> 'https://',
								'lockable'	=> $lockable,
								'required'	=> array( 'mobile_image', 'not', '' ),
							)
					);

			return $template;
		}

		/**
		 * Slideshow Overlay Template
		 *
		 * @since 4.6.4
		 * @param array $element
		 * @return array
		 */
		protected function slideshow_overlay( array $element )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;


			$template = array(
							array(
								'name'		=> __( 'Enable Overlay?', 'avia_framework' ),
								'desc'		=> __( 'Check to show a transparent color or pattern over the image or video.', 'avia_framework' ),
								'attention'	=> __( 'Video player controls cannot be used while the overlay is on.', 'avia_framework' ),
								'id'		=> 'overlay_enable',
								'type'		=> 'checkbox',
								'std'		=> '',
								'lockable'	=> $lockable
							),

							array(
								'name'		=> __( 'Overlay Opacity', 'avia_framework' ),
								'desc'		=> __( '0.1 is barely visible, 1.0 is opaque.', 'avia_framework' ),
								'id'		=> 'overlay_opacity',
								'type'		=> 'select',
								'std'		=> '0.5',
								'lockable'	=> $lockable,
								'required'	=> array( 'overlay_enable', 'not', '' ),
								'subtype'	=> array(
													__( '0.1', 'avia_framework' )	=> '0.1',
													__( '0.2', 'avia_framework' )	=> '0.2',
													__( '0.3', 'avia_framework' )	=> '0.3',
													__( '0.4', 'avia_framework'	)	=> '0.4',
													__( '0.5', 'avia_framework' )	=> '0.5',
													__( '0.6', 'avia_framework' )	=> '0.6',
													__( '0.7', 'avia_framework' )	=> '0.7',
													__( '0.8', 'avia_framework' )	=> '0.8',
													__( '0.9', 'avia_framework' )	=> '0.9',
													__( '1.0', 'avia_framework' )	=> '1',
												)
							),

							array(
								'name'		=> __( 'Overlay Color', 'avia_framework' ),
								'desc'		=> __( 'Leave empty for no color.', 'avia_framework' ),
								'id'		=> 'overlay_color',
								'type'		=> 'colorpicker',
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> array( 'overlay_enable', 'not', '' )
							),

							array(
								'name'		=> __( 'Background Image', 'avia_framework'),
								'desc'		=> __( 'Choose a pattern or upload your own image.', 'avia_framework' ),
								'id'		=> 'overlay_pattern',
								'type'		=> 'select',
								'folder'	=> 'images/background-images/',
								'folderlabel'	=> '',
								'group'		=> 'Select predefined pattern',
								'exclude'	=> array( 'fullsize-', 'gradient' ),
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> array( 'overlay_enable', 'not', '' ),
								'subtype'	=> array(
													__( 'No Background Image', 'avia_framework')	=> '',
													__( 'Upload custom image', 'avia_framework')	=> 'custom'
												)
							),

							array(
								'name'		=> __( 'Custom Pattern', 'avia_framework' ),
								'desc'		=> __( 'Upload an image that repeats seamlessly.', 'avia_framework' ),
								'id'		=> 'overlay_custom_pattern',
								'type'		=> 'image',
								'fetch'		=> 'url',
								'secondary_img' => true,
								'title'		=> __( 'Insert Pattern', 'avia_framework' ),
								'button'	=> __( 'Insert', 'avia_framework' ),
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> array( 'overlay_pattern', 'equals', 'custom' )
							)

				);

			return $template;
		}

		/**
		 * Slideshow Buttons Link Template
		 *
		 * @since 4.6.4
		 * @param array $element
		 * @return array
		 */
		protected function slideshow_button_links( array $element )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$template = array(

					array(
							'name'		=> __( 'Apply A Link Or Buttons To The Slide', 'avia_framework' ),
							'desc'		=> __( 'Link the whole image or add buttons to the caption.', 'avia_framework' ),
							'id'		=> 'link_apply',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'subtype'	=> array(
												__( 'No Link for this slide', 'avia_framework' )	=> '',
												__( 'Apply Link to Image', 'avia_framework' )		=> 'image',
												__( 'Attach one button', 'avia_framework' )			=> 'button',
												__( 'Attach two buttons', 'avia_framework' )		=> 'button button-two'
											)
					),

					array(
							'type'			=> 'template',
							'template_id'	=> 'linkpicker_toggle',
							'name'			=> __( 'Image Link', 'avia_framework' ),
							'desc'			=> __( 'Where the element links to.', 'avia_framework' ),
							'subtypes'		=> array( 'lightbox', 'manually', 'single', 'taxonomy' ),
							'target_id'		=> 'link_target',
							'lockable'		=> true,
							'required'		=> array( 'link_apply', 'equals', 'image' ),
							'no_toggle'		=> true
						),

					array(
							'name'		=> __( 'Button 1 Label', 'avia_framework' ),
							'id'		=> 'button_label',
							'type'		=> 'input',
							'std'		=> 'Click me',
							'container_class' => 'av_half av_half_first',
							'lockable'	=> $lockable,
							'required'	=> array( 'link_apply', 'contains', 'button' )
					),

					array(
							'type'			=> 'template',
							'template_id'	=> 'named_colors',
							'name'			=> __( 'Button 1 Color', 'avia_framework' ),
							'id'			=> 'button_color',
							'std'			=> 'light',
							'container_class' => 'av_half',
							'lockable'		=> $lockable,
							'required'		=> array( 'link_apply', 'contains', 'button' )
					),

					array(
							'name'		=> __( 'Button 1 Link', 'avia_framework' ),
							'desc'		=> __( 'Where the element links to.', 'avia_framework' ),
							'id'		=> 'link1',
							'type'		=> 'linkpicker',
							'std'		=> '',
							'fetchTMPL'	=> true,
							'container_class' => 'av_half av_half_first',
							'lockable'	=> $lockable,
							'required'	=> array( 'link_apply', 'contains', 'button' ),
							'subtype'	=> array(
												__( 'Set Manually', 'avia_framework' )				=> 'manually',
												__( 'Single Entry', 'avia_framework' )				=> 'single',
												__( 'Taxonomy Overview Page', 'avia_framework' )	=> 'taxonomy',
											)
					),

					array(
							'name'		=> __( 'Button 1 Link Target', 'avia_framework' ),
							'desc'		=> __( 'Where the link opens.', 'avia_framework' ),
							'info'		=> __( 'Options like nofollow can be turned on in Kar-Sabt &raquo; SEO Support.', 'avia_framework' ),
							'id'		=> 'link_target1',
							'type'		=> 'select',
							'std'		=> '',
							'container_class' => 'av_half',
							'lockable'	=> $lockable,
							'required'	=> array( 'link_apply', 'contains', 'button' ),
							'subtype'	=> AviaHtmlHelper::linking_options()
					),

					array(
							'name'		=> __( 'Button 2 Label', 'avia_framework' ),
							'id'		=> 'button_label2',
							'type'		=> 'input',
							'std'		=> 'Click me',
							'container_class' => 'av_half av_half_first',
							'lockable'	=> $lockable,
							'required'	=> array( 'link_apply', 'contains',' button-two' )
					),

					array(
							'type'			=> 'template',
							'template_id'	=> 'named_colors',
							'name'			=> __( 'Button 2 Color', 'avia_framework' ),
							'id'			=> 'button_color2',
							'std'			=> 'light',
							'container_class' => 'av_half',
							'lockable'		=> $lockable,
							'required'		=> array( 'link_apply', 'contains', 'button-two' )
					),

					array(
							'name'		=> __( 'Button 2 Link', 'avia_framework' ),
							'desc'		=> __( 'Where the element links to.', 'avia_framework' ),
							'id'		=> 'link2',
							'type'		=> 'linkpicker',
							'fetchTMPL'	=> true,
							'std'		=> '',
							'container_class' => 'av_half av_half_first',
							'lockable'	=> $lockable,
							'required'	=> array( 'link_apply', 'contains','button-two' ),
							'subtype'	=> array(
												__( 'Set Manually', 'avia_framework' )				=> 'manually',
												__( 'Single Entry', 'avia_framework' )				=> 'single',
												__( 'Taxonomy Overview Page',  'avia_framework' )	=> 'taxonomy',
											),

					),

					array(
							'name'		=> __( 'Button 2 Link Target', 'avia_framework' ),
							'desc'		=> __( 'Where the link opens.', 'avia_framework' ),
							'info'		=> __( 'Options like nofollow can be turned on in Kar-Sabt &raquo; SEO Support.', 'avia_framework' ),
							'id'		=> 'link_target2',
							'type'		=> 'select',
							'std'		=> '',
							'container_class' => 'av_half',
							'lockable'	=> $lockable,
							'required'	=> array( 'link_apply', 'contains', 'button-two' ),
							'subtype'	=> AviaHtmlHelper::linking_options()
					)

				);

			return $template;
		}

		/**
		 * Button Color Template
		 *
		 * @since 4.7.5.1
		 * @param array $element
		 * @return array
		 */
		protected function button_colors( array $element )
		{
			$color_id = isset( $element['color_id'] ) ? $element['color_id'] : 'color';
			$custom_id = isset( $element['custom_id'] ) && is_string( $element['custom_id'] ) ? $element['custom_id'] : 'custom';
			$required = isset( $element['required'] ) ? $element['required'] : array();
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			if( isset( $element['ids'] ) && is_array( $element['ids'] ) )
			{
				$ids = $element['ids'];

				if( ! isset( $ids['bg']['gradient'] ) )
				{
					$ids['bg']['gradient'] = $custom_id . '_grad';
				}
			}
			else
			{
				$ids = array(
						'bg'		=> array(
										'color'		=> $color_id . '_bg',
										'custom'	=> 'custom',
										'custom_id'	=> $custom_id . '_bg',
										'gradient'	=> $custom_id . '_grad'
									),
						'bg_hover'	=> array(
										'color'		=> $color_id . '_bg_hover',
										'custom'	=> 'custom',
										'custom_id'	=> $custom_id . '_bg_hover',
									),
						'font'		=> array(
										'color'		=> $color_id . '_font',
										'custom'	=> 'custom',
										'custom_id'	=> $custom_id . '_font',
									),
						'font_hover' => array(
										'color'		=> $color_id . '_font_hover',
										'custom'	=> 'custom',
										'custom_id'	=> $custom_id . '_font_hover',
									),
						);
			}

			if( isset( $element['name'] ) && is_array( $element['name'] ) )
			{
				$name = $element['name'];
			}
			else
			{
				$name = array(
							'bg'			=> array(
													'default'	=> __( 'Button Background Color', 'avia_framework' ),
													'custom'	=> __( 'Custom Button Background Color', 'avia_framework' ),
											),
							'bg_hover'		=> array(
													'default'	=> __( 'Button Background Color On Hover', 'avia_framework' ),
													'custom'	=> __( 'Custom Button Background Color On Hover', 'avia_framework' ),
											),
							'font'			=> array(
													'default'	=> __( 'Button Font Color', 'avia_framework' ),
													'custom'	=> __( 'Custom Button Font Color', 'avia_framework' ),
											),
							'font_hover'	=> array(
													'default'	=> __( 'Button Font Color On Hover', 'avia_framework' ),
													'custom'	=> __( 'Custom Button Font Color On Hover', 'avia_framework' )
											)
						);
			}

			if( isset( $element['desc'] ) && is_array( $element['desc'] ) )
			{
				$desc = $element['desc'];
			}
			else
			{
				$desc = array(
							'bg'			=>	'',
							'bg_hover'		=>	__( 'Translucent and theme colors may not work well with custom borders.', 'avia_framework' ),
							'font'			=>	'',
							'font_hover'	=>	''
						);
			}

			if( isset( $element['std'] ) && is_array( $element['std'] ) )
			{
				$std = $element['std'];
			}
			else
			{
				$std = array(
							'bg'				=>	'theme-color',
							'bg_hover'			=>	'theme-color-highlight',
							'font'				=>	'#ffffff',
							'font_hover'		=>	'#ffffff',
							'custom_bg'			=>	'#444444',
							'custom_bg_hover'	=>	'#444444',
							'custom_font'		=>	'#ffffff',
							'custom_font_hover'	=>	'#ffffff'
						);
			}

			if( isset( $element['translucent'] ) && is_array( $element['translucent'] ) )
			{
				$translucent = $element['translucent'];
			}
			else
			{
				$translucent = array(
									'bg'			=>	'',
									'bg_hover'		=>	'',
									'font'			=>	array(),
									'font_hover'	=>	array()
								);
			}

			$template = array(

					array(
						'type'			=> 'template',
						'template_id'	=> 'named_colors',
						'id'			=> $ids['bg']['color'],
						'name'			=> $name['bg']['default'],
						'desc'			=> $desc['bg'],
						'std'			=> $std['bg'],
						'translucent'	=> $translucent['bg'],
						'custom'		=> $ids['bg']['custom'],
						'gradient'		=> $ids['bg']['gradient'],
						'lockable'		=> $lockable,
						'required'		=> $required
					),

					array(
						'type'			=> 'template',
						'template_id'	=> 'gradient_colors',
						'id'			=> $ids['bg']['gradient'],
						'lockable'		=> $lockable,
						'hover'			=> true,
						'required'		=> array( $ids['bg']['color'], 'equals', $ids['bg']['gradient'] )
					),

					array(
						'name'		=> $name['bg']['custom'],
						'desc'		=> $desc['bg'],
						'id'		=> $ids['bg']['custom_id'],
						'type'		=> 'colorpicker',
						'std'		=> $std['custom_bg'],
						'lockable'	=> $lockable,
						'required'	=> array( $ids['bg']['color'], 'equals', $ids['bg']['custom'] )
					),

					array(
						'type'			=> 'template',
						'template_id'	=> 'named_colors',
						'id'			=> $ids['bg_hover']['color'],
						'name'			=> $name['bg_hover']['default'],
						'desc'			=> $desc['bg_hover'],
						'std'			=> $std['bg_hover'],
						'translucent'	=> $translucent['bg_hover'],
						'custom'		=> $ids['bg_hover']['custom'],
						'lockable'		=> $lockable,
//						'required'		=> $required,
						'required'		=> array( $ids['bg']['color'], 'not', $ids['bg']['gradient'] )
					),

					array(
						'name'		=> $name['bg_hover']['custom'],
						'desc'		=> $desc['bg_hover'],
						'id'		=> $ids['bg_hover']['custom_id'],
						'type'		=> 'colorpicker',
						'std'		=> $std['custom_bg_hover'],
						'lockable'	=> $lockable,
						'required'	=> array( $ids['bg_hover']['color'], 'equals', $ids['bg_hover']['custom'] )
					),

					array(
						'type'			=> 'template',
						'template_id'	=> 'named_colors',
						'id'			=> $ids['font']['color'],
						'name'			=> $name['font']['default'],
						'desc'			=> $desc['font'],
						'std'			=> $std['font'],
						'translucent'	=> $translucent['font'],
						'custom'		=> $ids['font']['custom'],
						'lockable'		=> $lockable,
						'required'		=> $required
					),

					array(
						'name'		=> $name['font']['custom'],
						'desc'		=> $desc['font'],
						'id'		=> $ids['font']['custom_id'],
						'type'		=> 'colorpicker',
						'std'		=> $std['font'],
						'lockable'	=> $lockable,
						'required'	=> array( $ids['font']['color'], 'equals', $ids['font']['custom'] )
					),

					array(
						'type'			=> 'template',
						'template_id'	=> 'named_colors',
						'id'			=> $ids['font_hover']['color'],
						'name'			=> $name['font_hover']['default'],
						'desc'			=> $desc['font_hover'],
						'std'			=> $std['font_hover'],
						'translucent'	=> array(),
						'no_theme_col'	=> true,
						'custom'		=> $ids['font_hover']['custom'],
						'lockable'		=> $lockable,
						'required'		=> $required
					),

					array(
						'name'		=> $name['font_hover']['custom'],
						'desc'		=> $desc['font_hover'],
						'id'		=> $ids['font_hover']['custom_id'],
						'type'		=> 'colorpicker',
						'std'		=> $std['font_hover'],
						'lockable'	=> $lockable,
						'required'	=> array( $ids['font_hover']['color'], 'equals', $ids['font_hover']['custom'] )
					)

				);

			return $template;
		}

		/**
		 * Named Color Template
		 *
		 * @since 4.5.6.1
		 * @param array $element
		 * @return array
		 */
		protected function named_colors( array $element )
		{
			$name = isset( $element['name'] ) ? $element['name'] : __( 'Button Color', 'avia_framework' );
			$desc = isset( $element['desc'] ) ? $element['desc'] : '';
			$id = isset( $element['id'] ) ? $element['id'] : 'color';
			$std = isset( $element['std'] ) ? $element['std'] : 'theme-color';
			$required = isset( $element['required'] ) ? $element['required'] : array();
			$container_class  = isset( $element['container_class'] ) ? $element['container_class'] : '';
			$theme_col_key = isset( $element['theme-col-key'] ) ? $element['theme-col-key'] : 'theme-color';
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			if( isset( $element['translucent'] ) && is_array( $element['translucent'] ) )
			{
				$translucent = $element['translucent'];
			}
			else
			{
				$translucent = array(
									__( 'Light Transparent', 'avia_framework' )	=> 'light',
									__( 'Dark Transparent', 'avia_framework' )	=> 'dark',
								);
			}

			$colored = array(
							__( 'Theme Color', 'avia_framework' )			=> $theme_col_key,
							__( 'Theme Color Highlight', 'avia_framework' )	=> 'theme-color-highlight',
							__( 'Theme Color Subtle', 'avia_framework' )	=> 'theme-color-subtle',
							__( 'White', 'avia_framework' )		=> 'white',
							__( 'Blue', 'avia_framework' )		=> 'blue',
							__( 'Red',  'avia_framework' )		=> 'red',
							__( 'Green', 'avia_framework' )		=> 'green',
							__( 'Orange', 'avia_framework' )	=> 'orange',
							__( 'Aqua', 'avia_framework' )		=> 'aqua',
							__( 'Teal', 'avia_framework' )		=> 'teal',
							__( 'Purple', 'avia_framework' )	=> 'purple',
							__( 'Pink', 'avia_framework' )		=> 'pink',
							__( 'Silver', 'avia_framework' )	=> 'silver',
							__( 'Grey', 'avia_framework' )		=> 'grey',
							__( 'Black', 'avia_framework' )		=> 'black',
						);

			if( ! empty( $element['no_alternate'] ) )
			{
				array_splice( $colored, 1, 2 );
			}
			else if( ! empty( $element['no_theme_col'] ) )
			{
				array_splice( $colored, 0, 3 );
			}

			if( ! empty( $element['custom'] ) )
			{
				$val = true === $element['custom'] ? 'custom' : $element['custom'];
				$colored[ __( 'Custom Color', 'avia_framework' ) ] = $val;
			}

			if( ! empty( $element['gradient'] ) )
			{
				$val = true === $element['gradient'] ? 'gradient' : $element['gradient'];
				$colored[ __( 'Gradient Color', 'avia_framework' ) ] = $val;
			}

			$e = array(
						'name'		=> $name,
						'desc'		=> $desc,
						'id'		=> $id,
						'type'		=> 'select',
						'std'		=> $std,
						'container_class' => $container_class,
						'required'	=> $required,
						'lockable'	=> $lockable,
						'subtype'	=> array()
				);

			$subtype = array();

			if( ! empty( $translucent ) )
			{
				$subtype[ __( 'Translucent Buttons', 'avia_framework' ) ] = $translucent;
				$subtype[ __( 'Colored Buttons', 'avia_framework' ) ] = $colored;
			}
			else
			{
				$subtype = $colored;
			}

			/**
			 * @since 4.8
			 * @param array $subtype
			 * @param array $element
			 * @return array
			 */
			$e['subtype'] = apply_filters( 'avf_alb_popup_templates_named_colors', $subtype, $element );

			$template = array( $e );

			return $template;
		}

		/**
		 * Hover Opacity Template
		 *
		 * @since 4.5.6.1
		 * @param array $element
		 * @return array
		 */
		protected function hover_opacity( array $element )
		{
			if( ! isset( $element['name'] ) )
			{
				$element['name'] = __( 'Opacity On Hover', 'avia_framework' );
			}

			if( ! isset( $element['desc'] ) )
			{
				$element['desc'] = __( 'Opacity of the element on hover. A gradient background or some effects may override it.', 'avia_framework' );
			}

			return $this->opacity( $element );
		}

		/**
		 * Opacity on Hover Template
		 *
		 * @since 4.5.6.1
		 * @param array $element
		 * @return array
		 */
		protected function opacity( array $element )
		{
			$id = isset( $element['id'] ) ? $element['id'] : 'hover_opacity';
			$name = isset( $element['name'] ) ? $element['name'] : __( 'Opacity', 'avia_framework' );
			$desc  = isset( $element['desc'] ) ? $element['desc'] : __( 'Opacity of the element. Other settings may override it.', 'avia_framework' );
			$std = isset( $element['std'] ) ? $element['std'] : '';
			$required = isset( $element['required'] ) ? $element['required'] : array();
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;
			$container_class = isset( $element['container_class'] ) ? $element['container_class'] : '';

			$opacity = array(
						'name'		=> $name,
						'desc'		=> $desc,
						'id'		=> $id,
						'type'		=> 'select',
						'std'		=> $std,
						'lockable'	=> $lockable,
						'required'	=> $required,
						'subtype'	=> \AviaHtmlHelper::number_array( 0.0, 1, 0.1, array( __( 'Theme default', 'avia_framework' ) => '' ) )
					);

			if( ! empty( $container_class ) )
			{
				$opacity['container_class'] = $container_class;
			}

			$template = array( $opacity );

			return $template;
		}

		/**
		 * Slideshow Transition Options
		 *
		 * @since 5.0
		 * @param array $element
		 * @return array
		 */
		protected function slideshow_transition( array $element )
		{
			$def_desc = '';

			$transitions = array(
							'slide'		=> __( 'Slide sideways', 'avia_framework' ),
							'slide_up'	=> __( 'Slide up/down', 'avia_framework' ),
							'fade'		=> __( 'Fade', 'avia_framework' )
						);

			$std_id = isset( $element['std_id'] ) ? $element['std_id'] : 'animation';
			$desc = isset( $element['desc'] ) ? $element['desc'] : $def_desc;

			$custom_trans = isset( $element['custom_trans'] ) ? $element['custom_trans'] : null;
			$select_trans = isset( $element['select_trans'] ) ? $element['select_trans'] : array();
			$std_trans = isset( $element['std_trans'] ) ? $element['std_trans'] : 'slide';

			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;
			$required = isset( $element['required'] ) ? $element['required'] : array();

			$duration = AviaHtmlHelper::number_array( 100, 7000, 100, array( __( 'Use Default', 'avia_framework' ) => '' ), ' ms', '', '', array( '8000' => '8000', '9000' => '9000', '10000' => '10000', '15000' => '15000' ) );


			if( is_array( $custom_trans ) )
			{
				$sel_trans = $custom_trans;
			}
			else
			{
				if( false !== $select_trans )
				{
					if( empty( $select_trans ) )
					{
						$sel_trans = array_flip( $transitions );
					}
					else
					{
						$sel_trans = array();

						foreach ( $select_trans as $key )
						{
							if( isset( $transitions[ $key ] ) )
							{
								$sel_trans[ $transitions[ $key ] ] = $key;
							}
							else
							{
								$sel_trans[ $key ] = $key;
							}
						}
					}
				}
			}

			$template = array();

			if( false !== $select_trans )
			{
				$template[] = array(
								'name'		=> __( 'Slideshow Transition', 'avia_framework' ),
								'desc'		=> $desc,
								'id'		=> $std_id,
								'type'		=> 'select',
								'std'		=> $std_trans,
								'lockable'	=> $lockable,
								'required'	=> $required,
								'subtype'	=> $sel_trans
							);
			}

			$template[] = array(
							'name'		=> __( 'Transition Speed', 'avia_framework' ),
							'desc'		=> __( 'How long the transition takes.', 'avia_framework' ),
							'id'		=> 'transition_speed',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'required'	=> $required,
							'subtype'	=> $duration
						);

			return $template;
		}



		/**
		 * Autorotation Options
		 * Older implementation in various elements - added for backwards compatibility.
		 * Recomended is to use autorotation() for newer elements or later implementation of this feature.
		 *
		 * @since 5.0
		 * @param array $element
		 * @return array
		 */
		protected function slideshow_rotation( array $element )
		{
			$def_name = __( 'Slideshow Autorotation', 'avia_framework' );
			$def_desc = __( 'Moves to the next slide automatically.', 'avia_framework' );

			$def_extra_int = array( '15' => '15', '20' => '20', '30' => '30', '40' => '40', '60' => '60', '100' => '100' );
			$def_intervals = AviaHtmlHelper::number_array( 1, 10, 1, array(), ' sec.', '', '', $def_extra_int );

			$id = isset( $element['id'] ) ? $element['id'] : 'autoplay';
			$stop_id = isset( $element['stop_id'] ) ? $element['stop_id'] : false;
			$manual_stop_id = isset( $element['manual_stop_id'] ) ? $element['manual_stop_id'] : 'manual_stopper';

			$std = isset( $element['std'] ) ? $element['std'] : null;
			$std_interval = isset( $element['std_interval'] ) ? $element['std_interval'] : '5';
			$std_hide_arrows = isset( $element['std_hide_arrows'] ) ? $element['std_hide_arrows'] : '';

			$name = isset( $element['name'] ) ? $element['name'] : $def_name;
			$desc = isset( $element['desc'] ) ? $element['desc'] : $def_desc;
			$intervals = isset( $element['intervals'] ) ? $element['intervals'] : $def_intervals;
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;
			$required = isset( $element['required'] ) ? $element['required'] : array();
			$required_manual = isset( $element['required_manual'] ) ? $element['required_manual'] : array();

			$select_vals = array(
							'yes'	=> 'true',
							'no'	=> 'false'
					);

			if( isset( $element['select_vals'] ) )
			{
				$change = explode( ',', $element['select_vals'] );

				if( ! empty( $change[0] ) )
				{
					$select_vals['yes'] = $change[0];
				}

				if( ! empty( $change[1] ) )
				{
					$select_vals['no'] = $change[1];
				}
			}

			if( is_null( $std ) )
			{
				$std = $select_vals['no'];
			}


			$template = array(

						array(
								'name'		=> $name,
								'desc'		=> $desc,
								'id'		=> $id,
								'type'		=> 'select',
								'std'		=> $std,
								'required'	=> $required,
								'lockable'	=> $lockable,
								'subtype'	=> array(
													__( 'Yes', 'avia_framework' )	=> $select_vals['yes'],
													__( 'No', 'avia_framework' )	=> $select_vals['no']
												)
						),

						array(
								'name'		=> __( 'Slider Autorotation Duration', 'avia_framework' ),
								'desc'		=> __( 'How long each slide is shown.', 'avia_framework' ),
								'id'		=> 'interval',
								'type'		=> 'select',
								'std'		=> $std_interval,
								'required'	=> array( $id, 'equals', $select_vals['yes'] ),
								'lockable'	=> $lockable,
								'subtype'	=> $intervals
						)

				);

			if( false !== $stop_id )
			{
				$template[] = array(
									'name'		=> __( 'Stop Autorotation With Last Slide/Image', 'avia_framework' ),
									'desc'		=> __( 'Check to stop autorotation at the last slide.', 'avia_framework' ),
									'id'		=> $stop_id,
									'type'		=> 'checkbox',
									'std'		=> '',
									'lockable'	=> $lockable,
									'required'	=> array( $id, 'equals', $select_vals['yes'] )
								);
			}

			if( false !== $manual_stop_id )
			{
				$template[] = array(
									'name'		=> __( 'Disable Manual Rotation', 'avia_framework' ),
									'desc'		=> __( 'Check to stop at the first and last slide when visitors browse manually. This also hides the matching arrow.', 'avia_framework' ),
									'id'		=> $manual_stop_id,
									'type'		=> 'checkbox',
									'std'		=> $std_hide_arrows,
									'lockable'	=> $lockable,
									'required'	=> $required_manual
								);
			}

			return $template;
		}

		/**
		 * Slideshow Controls Options
		 *
		 * @since 5.0
		 * @param array $element
		 * @return array
		 */
		protected function slideshow_controls( array $element )
		{
			$def_name = __( 'Slider Control Styling', 'avia_framework' );
			$def_desc = __( 'If you hide the controls, visitors cannot change slides, so set autorotation in Advanced &raquo; Animation.', 'avia_framework' );

			$std_style = isset( $element['std_style'] ) ? $element['std_style'] : 'av-control-default';
			$std_nav = isset( $element['std_nav'] ) ? $element['std_nav'] : 'av-navigate-arrows av-navigate-dots';

			$name = isset( $element['name'] ) ? $element['name'] : $def_name;
			$desc = isset( $element['desc'] ) ? $element['desc'] : $def_desc;

			$include = isset( $element['include'] ) ? $element['include'] : array( 'arrows', 'dots' );
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;
			$required = isset( $element['required'] ) ? $element['required'] : array();


			$sub_nav = array();
			$sub_visibility = array(
								__( 'Visible on hover only', 'avia_framework' )	=> '',
							);

			if( in_array( 'arrows', $include ) )
			{
				$sub_nav[ __( 'Navigation arrows', 'avia_framework' ) ] = 'av-navigate-arrows';
				$sub_visibility[ __( 'Navigation arrows always visible', 'avia_framework' ) ] = 'av-nav-arrows-visible';
			}

			if( in_array( 'dots', $include ) )
			{
				$sub_nav[ __( 'Navigation dots', 'avia_framework' ) ] = 'av-navigate-dots';
				$sub_visibility[ __( 'Navigation dots always visible', 'avia_framework' ) ] = 'av-nav-dots-visible';
			}

			if( in_array( 'dots', $include ) &&  in_array( 'arrows', $include ) )
			{
				$sub_nav[ __( 'Navigation arrows and dots', 'avia_framework' ) ] = 'av-navigate-arrows av-navigate-dots';
				$sub_visibility[ __( 'Navigation arrows and dots always visible', 'avia_framework' ) ] = 'av-nav-arrows-visible av-nav-dots-visible';
			}

			$template = array(

						array(
							'name'		=> $name,
							'desc'		=> $desc,
							'id'		=> 'control_layout',
							'type'		=> 'select',
							'std'		=> $std_style,
							'lockable'	=> $lockable,
							'required' 	=> $required,
							'subtype'	=> array(
												__( 'Default', 'avia_framework' )						=> 'av-control-default',
												__( 'Minimal White', 'avia_framework' )					=> 'av-control-minimal',
												__( 'Minimal Black', 'avia_framework' )					=> 'av-control-minimal av-control-minimal-dark',
												__( 'Hidden, no user interaction', 'avia_framework' )	=> 'av-control-hidden'
											)
						),

						array(
							'name'		=> __( 'Slider Navigation Elements', 'avia_framework' ),
							'desc'		=> __( 'How visitors move between slides.', 'avia_framework' ),
							'id'		=> 'slider_navigation',
							'type'		=> 'select',
							'std'		=> $std_nav,
							'lockable'	=> $lockable,
							'required' 	=> array( 'control_layout', 'not', 'av-control-hidden' ),
							'subtype'	=> $sub_nav
						),

						array(
							'name'		=> __( 'Desktop Display Behaviour', 'avia_framework' ),
							'desc'		=> __( 'By default the navigation shows on hover only.', 'avia_framework' ),
							'id'		=> 'nav_visibility_desktop',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'required' 	=> array( 'control_layout', 'not', 'av-control-hidden' ),
							'subtype'	=> $sub_visibility
						)

				);

			return $template;
		}

		/**
		 * Slideshow Controls Options for small nav elements.
		 * A fallback to support old elements Content Slider and Logoslider
		 *
		 * @since 5.0
		 * @param array $element
		 * @return array
		 */
		protected function slideshow_controls_small( array $element )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;
			$required = isset( $element['required'] ) ? $element['required'] : array();

			$template = array(

						array(
							'name'		=> __( 'Slider Controls', 'avia_framework' ),
							'desc'		=> __( 'If you hide the controls, visitors cannot change slides, so set autorotation in Advanced &raquo; Animation.', 'avia_framework' ),
							'id'		=> 'navigation',
							'type'		=> 'select',
							'std'		=> 'arrows',
							'lockable'	=> $lockable,
							'required' 	=> $required,
							'subtype'	=> array(
												__( 'Arrow control buttons', 'avia_framework' )					=> 'arrows',
												__( 'Dot control buttons', 'avia_framework' )					=> 'dots',
												__( 'No controls, disable user interaction', 'avia_framework' )	=> 'no'
											)
						),

						array(
							'name'		=> __( 'Slider Control Styling', 'avia_framework' ),
							'id'		=> 'control_layout',
							'type'		=> 'select',
							'std'		=> 'av-control-default',
							'lockable'	=> $lockable,
							'required' 	=> array( 'navigation', 'not', 'no' ),
							'subtype'	=> array(
												__( 'Default', 'avia_framework' )		=> 'av-control-default',
												__( 'Minimal White', 'avia_framework' )	=> 'av-control-minimal',
												__( 'Minimal Black', 'avia_framework' )	=> 'av-control-minimal av-control-minimal-dark'
											)
						),

						array(
							'name'		=> __( 'Desktop Display Behaviour', 'avia_framework' ),
							'desc'		=> __( 'By default the navigation is always visible.', 'avia_framework' ),
							'id'		=> 'nav_visibility_desktop',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'required' 	=> array( 'navigation', 'not', 'no' ),
							'subtype'	=> array(
												__( 'Always visible', 'avia_framework' )		=> '',
												__( 'Visible on hover only', 'avia_framework' )	=> 'onhover'
											)
						)

			);

			return $template;
		}

		/**
		 * Slideshow Controls Options
		 *
		 * @since 5.0
		 * @param array $element
		 * @return array
		 */
		protected function slideshow_navigation_colors( array $element )
		{
			$required = isset( $element['required'] ) ? (array) $element['required'] : array( 'control_layout', 'equals', 'av-control-default' );
			$include = isset( $element['include'] ) ? (array) $element['include'] : array( 'arrows', 'dots' );
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;


			$template = array();

			if( in_array( 'arrows', $include ) )
			{
				$template[] = array(
								'name'		=> __( 'Navigation Arrows Color', 'avia_framework' ),
								'desc'		=> __( 'Leave empty to use the default.', 'avia_framework' ),
								'id'		=> 'nav_arrow_color',
								'type'		=> 'colorpicker',
								'rgba'		=> true,
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required
							);

				$template[] = array(
								'name'		=> __( 'Navigation Arrows Background Color', 'avia_framework' ),
								'desc'		=> __( 'Leave empty to use the default.', 'avia_framework' ),
								'id'		=> 'nav_arrow_bg_color',
								'type'		=> 'colorpicker',
								'rgba'		=> true,
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required
							);
			}

			if( in_array( 'dots', $include ) )
			{
				$template[] = array(
								'name'		=> __( 'Navigation Dots Color', 'avia_framework' ),
								'desc'		=> __( 'Leave empty to use the default.', 'avia_framework' ),
								'id'		=> 'nav_dots_color',
								'type'		=> 'colorpicker',
								'rgba'		=> true,
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required
							);

				$template[] = array(
								'name'		=> __( 'Active Navigation Dot Color', 'avia_framework' ),
								'desc'		=> __( 'Leave empty to use the default.', 'avia_framework' ),
								'id'		=> 'nav_dot_active_color',
								'type'		=> 'colorpicker',
								'rgba'		=> true,
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required
							);
			}

			return $template;
		}

		/**
		 * Masonry Captions Template
		 *
		 * @since 4.5.6.1
		 * @param array $element
		 * @return array
		 */
		protected function masonry_captions( array $element )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$template = array(

					array(
						'name'		=> __( 'Element Title and Excerpt', 'avia_framework' ),
						'id'		=> 'caption_elements',
						'type'		=> 'select',
						'std'		=> 'title excerpt',
						'lockable'	=> $lockable,
						'subtype'	=> array(
											__( 'Display Title and Excerpt', 'avia_framework' )	=> 'title excerpt',
											__( 'Display Title', 'avia_framework' )				=> 'title',
											__( 'Display Excerpt', 'avia_framework' )			=> 'excerpt',
											__( 'Display Neither', 'avia_framework' )			=> 'none',
										)
					),

					array(
						'name'		=> __( 'Element Title and Excerpt Styling', 'avia_framework' ),
						'id'		=> 'caption_styling',
						'type'		=> 'select',
						'std'		=> '',
						'lockable'	=> $lockable,
						'required'	=> array( 'caption_elements', 'not', 'none' ),
						'subtype'	=> array(
											__( 'At the bottom of the image (default)', 'avia_framework' )	=> '',
											__( 'Centered over the image', 'avia_framework' )						=> 'overlay',
										)
					),

					array(
						'name'		=> __( 'Element Title and Excerpt display settings', 'avia_framework' ),
						'id'		=> 'caption_display',
						'type'		=> 'select',
						'std'		=> 'always',
						'lockable'	=> $lockable,
						'required'	=> array( 'caption_elements', 'not', 'none' ),
						'subtype'	=> array(
											__( 'Always Display', 'avia_framework' )			=> 'always',
											__( 'Display on mouse hover', 'avia_framework' )	=> 'on-hover',
											__( 'Hide on mouse hover', 'avia_framework' )		=> 'on-hover-hide',
										)
					)
				);

			return $template;
		}


		/**
		 * Background Image Position Template
		 *
		 * @since 4.5.6.1
		 * @param array $element
		 * @return array
		 */
		protected function background_image_position( array $element )
		{
			$id_pos = isset( $element['args']['id_pos'] ) ? trim(  $element['args']['id_pos'] ) : 'background_position';
			$id_repeat = isset( $element['args']['id_repeat'] ) ? trim(  $element['args']['id_repeat'] ) : 'background_repeat';
			$required = isset( $element['required'] ) ? $element['required'] : array( 'src', 'not','' );
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$template = array();

			$template[] = array(
							'name'		=> __( 'Background Image Position', 'avia_framework' ),
							'id'		=> $id_pos,
							'type'		=> 'select',
							'std'		=> 'top left',
							'lockable'	=> $lockable,
							'required'	=> $required,
							'subtype'	=> array(
											__( 'Top Left', 'avia_framework' )		=> 'top left',
											__( 'Top Center', 'avia_framework' )	=> 'top center',
											__( 'Top Right', 'avia_framework' )		=> 'top right',
											__( 'Bottom Left', 'avia_framework' )	=> 'bottom left',
											__( 'Bottom Center', 'avia_framework' )	=> 'bottom center',
											__( 'Bottom Right', 'avia_framework' )	=> 'bottom right',
											__( 'Center Left', 'avia_framework' )	=> 'center left',
											__( 'Center Center', 'avia_framework' )	=> 'center center',
											__( 'Center Right', 'avia_framework' )	=> 'center right'
										)
					);

			$sub = array(
						__( 'No Repeat', 'avia_framework' )						=> 'no-repeat',
						__( 'Repeat', 'avia_framework' )						=> 'repeat',
						__( 'Tile horizontally', 'avia_framework' )	=> 'repeat-x',
						__( 'Tile vertically', 'avia_framework' )	=> 'repeat-y',
						__( 'Stretch to cover the element', 'avia_framework' )				=> 'stretch',
						__( 'Scale to show the whole image', 'avia_framework' )	=> 'contain'
					);

			if( ! empty( $element['args']['repeat_remove'] ) )
			{
				foreach( $sub as $key => $value )
				{
					if( in_array( $value, $element['args']['repeat_remove'] ) )
					{
						unset( $sub[ $key ] );
					}
				}
			}

			$template[] = array(
							'name'		=> __( 'Background Repeat', 'avia_framework' ),
							'id'		=> $id_repeat,
							'type'		=> 'select',
							'std'		=> 'no-repeat',
							'lockable'	=> $lockable,
							'required'	=> $required,
							'subtype'	=> $sub
				);

			return $template;
		}

		/**
		 * Exclude when element is queried in page/post/custom post type post Template
		 *
		 * @since 5.3
		 * @param array $element
		 * @return array
		 */
		protected function page_element_filter( array $element )
		{
			$id = isset( $element['id'] ) ? $element['id'] : 'page_element_filter';
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$template = array(

					array(
							'name' 		=> __( 'Page Element Filter', 'avia_framework' ),
							'desc' 		=> __( 'Skip the entry of the page being viewed, for example in a list of related posts.', 'avia_framework' ),
							'id' 		=> $id,
							'type' 		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'subtype'	=> array(
												__( 'Display all entries', 'avia_framework' )		=> '',
												__( 'Skip the current entry', 'avia_framework' )	=> 'skip_current',
											)
						)

				);

			return $template;
		}

		/**
		 * Date Query Template
		 *
		 * @since 4.5.6.1
		 * @param array $element
		 * @return array
		 */
		protected function date_query( array $element )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;
			$period = isset( $element['period'] ) ? $element['period'] : false;

			$subtype = array(
							__( 'Display all entries', 'avia_framework' )			=> '',
							__( 'Filter entries by date', 'avia_framework' )		=> 'date_filter'
						);

			if( true === $period )
			{
				$subtype[ __( 'Filter entries by time period', 'avia_framework' ) ] = 'period_filter';
			}

			$template = array(

					array(
							'name' 		=> __( 'Filter Entries By Date', 'avia_framework' ),
							'desc' 		=> __( 'Show only entries from a date range or a recent period.', 'avia_framework' ),
							'id' 		=> 'date_filter',
							'type' 		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'subtype'	=> $subtype
						),

					array(
							'name'		=> __( 'Start Date', 'avia_framework' ),
							'desc'		=> __( 'Pick a start date.', 'avia_framework' ),
							'id'		=> 'date_filter_start',
							'type'		=> 'datepicker',
							'std'		=> '',
							'container_class'	=> 'av_third av_third_first',
							'lockable'	=> $lockable,
							'required'	=> array( 'date_filter', 'equals', 'date_filter' ),
							'dp_params'	=> array(
												'dateFormat'        => 'yy/mm/dd',
												'changeMonth'		=> true,
												'changeYear'		=> true,
												'container_class'	=> 'select_dates_30'
											)
						),

					array(
							'name'		=> __( 'End Date', 'avia_framework' ),
							'desc'		=> __( 'Pick the end date. Leave empty to display all entries after the start date.', 'avia_framework' ),
							'id'		=> 'date_filter_end',
							'type'		=> 'datepicker',
							'std'		=> '',
							'container_class'	=> 'av_2_third',
							'lockable'	=> $lockable,
							'required'	=> array( 'date_filter', 'equals', 'date_filter' ),
							'dp_params'	=> array(
												'dateFormat'        => 'yy/mm/dd',
												'changeMonth'		=> true,
												'changeYear'		=> true,
												'container_class'	=> 'select_dates_30'
											)
						),

					array(
							'name'			=> __( 'Date Format','avia_framework' ),
							'id'			=> 'date_filter_format',
							'container_class'	=> 'avia-hidden',
							'type'			=> 'input',
							'std'			=> 'yy/mm/dd'
						),

				);

				if( true === $period )
				{
					$template[] = array(
										'name'			=> __( 'Unit Before','avia_framework' ),
										'desc'			=> __( 'Number of periods before today. Defaults to 1.', 'avia_framework' ),
										'id'			=> 'period_filter_unit_1',
										'type'			=> 'input',
										'std'			=> '1',
										'container_class'	=> 'av_third av_third_first',
										'lockable'		=> $lockable,
										'required'		=> array( 'date_filter', 'equals', 'period_filter' ),
									);

					$template[] = array(
										'name'			=> __( 'Period Before','avia_framework' ),
										'desc'			=> __( 'Show entries from this period before today.', 'avia_framework' ),
										'attention'		=> __( 'Exclude this page from caching, or the list may be out of date.', 'avia_framework' ),
										'id'			=> 'period_filter_unit_2',
										'type'			=> 'select',
										'std'			=> 'year',
										'container_class'	=> 'av_2_third',
										'lockable'		=> $lockable,
										'required'		=> array( 'date_filter', 'equals', 'period_filter' ),
										'subtype'		=> array(
																__( 'Days', 'avia_framework' )		=> 'day',
																__( 'Weeks', 'avia_framework' )		=> 'week',
																__( 'Months', 'avia_framework' )	=> 'month',
																__( 'Years', 'avia_framework' )		=> 'year'
															)
									);
				}

				if( ! empty ( $element['template_required'][0] ) )
				{
					$template[0]['required'] = $element['template_required'][0];
				}

			return $template;
		}

		/**
		 * Returns a complete tab for element template selection
		 * (Supports element and item elements)
		 *
		 * @since 4.8
		 * @param array $element
		 * @return array
		 */
		protected function element_template_selection_tab( array $element )
		{
			$template = array();

			if( ! Avia_Element_Templates()->element_templates_enabled() )
			{
				return $template;
			}

			$shortcode = isset( $element['args']['sc'] ) && $element['args']['sc'] instanceof aviaShortcodeTemplate ? $element['args']['sc'] : null;
			if( is_null( $shortcode ) )
			{
				return $template;
			}

			if( ! Avia_Element_Templates()->is_editable_base_element( $shortcode ) )
			{
				return $template;
			}

			$modal_group = isset( $element['args']['modal_group'] ) && ( true === $element['args']['modal_group'] );

			$check = '';
			$check_opt = avia_get_option( 'alb_show_locked_modal_options' );

			if( ! current_theme_supports( 'show_advanced_custom_element_options' ) )
			{
				if( avia_get_option( 'alb_locked_modal_options', '' ) != '' )
				{
					$check = 'show_locked_options_fakeArg';
				}
			}
			else
			{
				if( $check_opt != '' )
				{
					if( ! current_user_can( 'manage_options' ) )
					{
						$check = ( 'show_all' == $check_opt ) ? 'show_locked_options_fakeArg' : '';
					}
					else
					{
						$check = 'show_locked_options_fakeArg';
					}
				}
			}

			$template[] = array(
								'type'          => 'tab',
								'name'          => __( 'Customize', 'avia_framework' ),
								'class'			=> 'el-template-container',
								'nodescription' => true
							);

			$desc = __( 'Base this element on a custom element. Its locked settings are used here and follow any later changes.', 'avia_framework' );


			if( isset( $element['args']['reload_msg'] ) && true === $element['args']['reload_msg'] )
			{
				$desc .= '<br /><br />';
				$desc .= '<strong class="avia-reload-message" style="color: #fe6d4e;">';
				$desc .=	__( 'Save and reopen this element to see the new custom element in the editor.', 'avia_framework' );
				$desc .= '</strong>';
			}

			$template[] = array(
								'name'				=> __( 'Select a Custom Element to lock values', 'avia_framework' ),
								'desc'				=> $desc,
								'attention'			=> __( 'Clear your cache after you change a custom element.', 'avia_framework' ),
								'docu'				=> [
															'url'	=> 'https://kriesi.at/documentation/enfold/custom-element-templates/#the-customize-tab'
														],
								'id'				=> 'element_template',
								'type'				=> 'select',
								'std'				=> '',
								'container_class'	=> 'avia-element-template-select',
								'data'				=> array(
															'template_selector'	=> 'element',
														),
								'subtype'			=> 'element_templates',
								'additional'		=> array(
															'shortcode'		=> $shortcode,
															'modal_group'	=> $modal_group
														),
								'tmpl_set_default'	=> false
							);

			$template[] = array(
//								'desc'				=> __( 'Store the ID of the custom element if one custom element for subitems is selected in theme options (internal use only)', 'avia_framework' ),
								'id'				=> 'one_element_template',
								'type'				=> 'hidden',
								'std'				=> '',
								'tmpl_set_default'	=> false
							);

			$template[] = array(
								'name'				=> __( 'Basic Custom Element Information', 'avia_framework' ),
								'title'				=> __( 'Edit Name And Tooltip', 'avia_framework' ),
								'type'				=> 'action_button',
								'container_class'	=> 'avia-element-edit-cpt-button',
								'modal_on_load'		=> 'modal_btn_edit_custom_element_cpt'
							);

			$template[] = array(
								'name'				=> __( 'Save as a new custom element template', 'avia_framework' ),
								'desc'				=> __( 'Creates a custom element from these settings. You can then lock the options you want.', 'avia_framework' ),
								'title'				=> __( 'Save As New Custom Element', 'avia_framework' ),
								'type'				=> 'action_button',
								'container_class'	=> 'avia-element-new-from-alb-button',
								'modal_on_load'		=> 'modal_btn_new_custom_element_from_alb'
							);

			$template[] = array(
								'name'				=> __( 'Show Locked Options', 'avia_framework' ),
								'desc'				=> __( 'Check to show locked options and their values.', 'avia_framework' ),
								'id'				=> 'show_locked_options_fakeArg',
								'type'				=> 'checkbox',
								'std'				=> '',
								'std_fakeArg'		=> $check,
								'container_class'	=> 'avia-element-show-locked-options-container',
								'class'				=> 'avia-element-show-locked-options avia-fake-input',
								'tmpl_set_default'	=> false
							);


			$template[] = array(
								'type'          => 'tab_close',
								'nodescription'	=> true
							);

			return $template;

		}

		/**
		 * Complete Screen Options Tab with several content options
		 *
		 * @since 4.5.7.1
		 * @param array $element
		 * @param boolean $all				for backwards comp prior 4.6.4
		 * @return array
		 */
		protected function screen_options_tab( array $element, $all = true )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$template = array();

			/**
			 * This is the default template when missing
			 */
			$sub_templates =  array( 'screen_options_visibility' );

			if( isset( $element['templates_include'] ) && ! empty( $element['templates_include']  ) )
			{
				$sub_templates = (array) $element['templates_include'];
			}

			if( true === $all )
			{
				$template[] = array(
								'type'          => 'tab',		//	new --->  toggle
								'name'          => __( 'Responsive', 'avia_framework' ),
								'nodescription' => true
							);
			}

			foreach( $sub_templates as $sub_template )
			{
				if( false !== $this->template_exists( $sub_template ) )
				{
					$temp = array(
									'type'          => 'template',
									'template_id'   => $sub_template,
									'lockable'		=> $lockable,
								);

					if( isset( $element['subtype'][ $sub_template ] ) && is_array( $element['subtype'][ $sub_template ] ) )
					{
						$temp['subtype'] = $element['subtype'][ $sub_template ];
					}

					$template[] = $temp;
				}
			}

			if(  true === $all )
			{
				$template[] = array(
								'type'          => 'tab_close',
								'nodescription' => true
							);
			}

			return $template;
		}

		/**
		 * Select boxes for Title Font Sizes
		 *
		 * @since 4.5.7.1
		 * @deprecated 5.1				replace with font_sizes_icon_switcher
		 * @param array $element
		 * @return array
		 */
		protected function font_sizes_title( array $element )
		{
			_deprecated_function( 'Avia_Popup_Templates::font_sizes_title', '5.1', 'Replace with Avia_Popup_Templates::font_sizes_icon_switcher' );

			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$subtype = AviaHtmlHelper::number_array( 10, 120, 1, array( __( 'Default', 'avia_framework' ) => '', __( 'Hidden', 'avia_framework' ) => 'hidden' ), 'px' );

			if( isset( $element['subtype'] ) && is_array( $element['subtype'] ) )
			{
				$subtype = $element['subtype'];
			}

			$template = array(

							array(
									'name'		=> __( 'Font Size (wider than 990px)', 'avia_framework' ),
									'id'		=> 'av-desktop-font-size-title',
									'type'		=> 'select',
									'std'		=> '',
									'lockable'	=> $lockable,
									'subtype'	=> $subtype
								),

							array(
									'name'		=> __( 'Font Size (768px to 989px)', 'avia_framework' ),
									'id'		=> 'av-medium-font-size-title',
									'type'		=> 'select',
									'std'		=> '',
									'lockable'	=> $lockable,
									'subtype'	=> $subtype
								),

							array(
									'name'		=> __( 'Font Size (480px to 767px)', 'avia_framework' ),
									'id'		=> 'av-small-font-size-title',
									'type'		=> 'select',
									'std'		=> '',
									'lockable'	=> $lockable,
									'subtype'	=> $subtype
								),

							array(
									'name'		=> __( 'Font Size (479px and smaller)', 'avia_framework' ),
									'id'		=> 'av-mini-font-size-title',
									'type'		=> 'select',
									'std'		=> '',
									'lockable'	=> $lockable,
									'subtype'	=> $subtype
								)

						);

			return $template;
		}

		/**
		 * Select boxes for Content Font Sizes
		 *
		 * @since 4.5.7.1
		 * @deprecated 5.1				replace with font_sizes_icon_switcher
		 * @param array $element
		 * @return array
		 */
		protected function font_sizes_content( array $element )
		{
			_deprecated_function( 'Avia_Popup_Templates::font_sizes_content', '5.1', 'Replace with Avia_Popup_Templates::font_sizes_icon_switcher' );

			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$subtype = AviaHtmlHelper::number_array( 10, 120, 1, array( __( 'Default', 'avia_framework' ) => '', __( 'Hidden', 'avia_framework' ) => 'hidden' ), 'px' );

			if( isset( $element['subtype'] ) && is_array( $element['subtype'] ) )
			{
				$subtype = $element['subtype'];
			}

			$template = array(

							array(
									'name'		=> __( 'Font Size (wider than 990px)', 'avia_framework' ),
									'id'		=> 'av-desktop-font-size',
									'type'		=> 'select',
									'std'		=> '',
									'lockable'	=> $lockable,
									'subtype'	=> $subtype
								),

							array(
									'name'		=> __( 'Font Size (768px to 989px)', 'avia_framework' ),
									'id'		=> 'av-medium-font-size',
									'type'		=> 'select',
									'std'		=> '',
									'lockable'	=> $lockable,
									'subtype'	=> $subtype
								),

							array(
									'name'		=> __( 'Font Size (480px to 767px)', 'avia_framework' ),
									'id'		=> 'av-small-font-size',
									'type'		=> 'select',
									'std'		=> '',
									'lockable'	=> $lockable,
									'subtype'	=> $subtype
								),

							array(
									'name'		=> __( 'Font Size (479px and smaller)', 'avia_framework' ),
									'id'		=> 'av-mini-font-size',
									'type'		=> 'select',
									'std'		=> '',
									'lockable'	=> $lockable,
									'subtype'	=> $subtype
								)
						);

			return $template;
		}

		/**
		 * Select boxes for Heading Font Size
		 *
		 * @since 4.5.7.1
		 * @deprecated 5.1				replace with font_sizes_icon_switcher
		 * @param array $element
		 * @return array
		 */
		protected function heading_font_size( array $element )
		{
			_deprecated_function( 'Avia_Popup_Templates::heading_font_size', '5.1', 'Replace with Avia_Popup_Templates::font_sizes_icon_switcher' );

			$title = array(
							array(
									'name'		=> __( 'Heading Font Size', 'avia_framework' ),
									'desc'		=> __( 'Set the font size for the heading, based on the device screensize.', 'avia_framework' ),
									'type'		=> 'heading',
									'description_class' => 'av-builder-note av-neutral',
								)
							);

			$fonts = $this->font_sizes_title( $element );
			$template = array_merge( $title, $fonts );

			return $template;
		}

		/**
		 * Select boxes for Content Font Size
		 *
		 * @since 4.5.7.1
		 * @deprecated 5.1				replace with font_sizes_icon_switcher
		 * @param array $element
		 * @return array
		 */
		protected function content_font_size( array $element )
		{
			_deprecated_function( 'Avia_Popup_Templates::content_font_size', '5.1', 'Replace with Avia_Popup_Templates::font_sizes_icon_switcher' );

			$title = array(
							array(
									'name'		=> __( 'Content Font Size', 'avia_framework' ),
									'desc'		=> __( 'Set the font size for the content, based on the device screensize.', 'avia_framework' ),
									'type'		=> 'heading',
									'description_class' => 'av-builder-note av-neutral',
								)
						);

			$fonts = $this->font_sizes_content( $element );
			$template = array_merge( $title, $fonts );

			return $template;
		}

		/**
		 * Select boxes for Subheading Font Size
		 *
		 * @since 4.5.7.1
		 * @deprecated 5.1				replace with font_sizes_icon_switcher
		 * @param array $element
		 * @return array
		 */
		protected function subheading_font_size( array $element )
		{
			_deprecated_function( 'Avia_Popup_Templates::subheading_font_size', '5.1', 'Replace with Avia_Popup_Templates::font_sizes_icon_switcher' );

			$template = $this->content_font_size( $element );

			$title = array(
							array(
								'name'		=> __( 'Subheading Font Size', 'avia_framework' ),
								'desc'		=> __( 'Set the font size for the subheading, based on the device screensize.', 'avia_framework' ),
								'type'		=> 'heading',
								'description_class'	=> 'av-builder-note av-neutral',
							)
						);


			$fonts = $this->font_sizes_content( $element );
			$template = array_merge( $title, $fonts );

			return $template;
		}

		/**
		 * Select boxes for Number Font Size (countdown)
		 *
		 * @since 4.5.7.1
		 * @deprecated 5.1				replace with font_sizes_icon_switcher
		 * @param array $element
		 * @return array
		 */
		protected function number_font_size( array $element )
		{
			_deprecated_function( 'Avia_Popup_Templates::number_font_size', '5.1', 'Replace with Avia_Popup_Templates::font_sizes_icon_switcher' );

			$title = array(
							array(
									'name'		=> __( 'Number Font Size', 'avia_framework' ),
									'desc'		=> __( 'Set the font size for the number, based on the device screensize.', 'avia_framework' ),
									'type'		=> 'heading',
									'description_class' => 'av-builder-note av-neutral',
							)
						);

			$fonts = $this->font_sizes_title( $element );
			$template = array_merge( $title, $fonts );

			return $template;
		}

		/**
		 * Select boxes for Text Font Size (countdown)
		 *
		 * @since 4.5.7.1
		 * @deprecated 5.1				replace with font_sizes_icon_switcher
		 * @param array $element
		 * @return array
		 */
		protected function text_font_size( array $element )
		{
			_deprecated_function( 'Avia_Popup_Templates::text_font_size', '5.1', 'Replace with Avia_Popup_Templates::font_sizes_icon_switcher' );

			$title = array(
							array(
									'name'		=> __( 'Text Font Size', 'avia_framework' ),
									'desc'		=> __( 'Set the font size for the text, based on the device screensize.', 'avia_framework' ),
									'type'		=> 'heading',
									'description_class' => 'av-builder-note av-neutral',
							)
						);

			$fonts = $this->font_sizes_content( $element );
			$template = array_merge( $title, $fonts );

			return $template;
		}

		/**
		 * Select boxes for Columns ( 1 - 4 )
		 *
		 * @since 4.5.7.1
		 * @deprecated 5.1				replace with columns_count_icon_switcher
		 * @param array $element
		 * @return array
		 */
		protected function column_count( array $element )
		{
			_deprecated_function( 'Avia_Popup_Templates::column_count', '5.1', 'Replace with Avia_Popup_Templates::columns_count_icon_switcher' );

			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$subtype = AviaHtmlHelper::number_array( 1, 4, 1, array( __( 'Default', 'avia_framework' ) => '' ) );

			$template = array(

							array(
									'name'		=> __( 'Columns (768px to 989px)', 'avia_framework' ),
									'id'		=> 'av-medium-columns',
									'type'		=> 'select',
									'std'		=> '',
									'lockable'	=> $lockable,
									'subtype'	=> $subtype,
								),

							array(
									'name'		=> __( 'Columns (480px to 767px)', 'avia_framework' ),
									'id'		=> 'av-small-columns',
									'type'		=> 'select',
									'std'		=> '',
									'lockable'	=> $lockable,
									'subtype'	=> $subtype,
								),

							array(
									'name'		=> __( 'Columns (479px and smaller)', 'avia_framework' ),
									'id'		=> 'av-mini-columns',
									'type'		=> 'select',
									'std'		=> '',
									'lockable'	=> $lockable,
									'subtype'	=> $subtype,
								),

				);

			return $template;
		}

		/**
		 * Select box for <h. > tag and inputfield for custom class
		 *
		 * @since 4.5.7.2
		 * @param array $element
		 * @return array
		 */
		protected function heading_tag( array $element )
		{
			$def_name = __( 'Heading Tag (Theme Default is &lt;%s&gt;)', 'avia_framework' );
			$def_desc = '';
			$def_desc_css = __( 'Other tags may need your own CSS class and styles.', 'avia_framework' );

			$setting = Avia_Builder()->get_developer_settings( 'heading_tags' );
			$class = in_array( $setting, array( 'deactivate', 'hide' ) ) ? 'avia-hidden' : '';

			$allowed = array(
							__( 'Theme default', 'avia_framework' )	=> '',
							'H1'	=> 'h1',
							'H2'	=> 'h2',
							'H3'	=> 'h3',
							'H4'	=> 'h4',
							'H5'	=> 'h5',
							'H6'	=> 'h6',
							'P'		=> 'p',
							'DIV'	=> 'div',
							'SPAN'	=> 'span'
						);


			$name = isset( $element['name'] ) ? $element['name'] : $def_name;
			$desc = isset( $element['desc'] ) ? $element['desc'] : $def_desc;
			$desc_css = isset( $element['desc_css'] ) ? $element['desc_css'] : $def_desc_css;
			$rendered_subtype = isset( $element['subtype'] ) ? $element['subtype'] : $allowed;
			$default = isset( $element['theme_default'] ) ? $element['theme_default'] : array_keys( $rendered_subtype )[0];
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;



			/**
			 * Filter possible tags for element
			 *
			 * @since 4.5.7.2
			 * @param array $rendered_subtype
			 * @param array $element
			 * @return array
			 */
			$subtype = apply_filters( 'avf_alb_element_heading_tags', $rendered_subtype, $element );
			if( ! is_array( $subtype ) || empty( $subtype ) )
			{
				$subtype = $rendered_subtype;
			}

			$std = isset( $element['std'] ) ? $element['std'] : '';
			if( ! in_array( $std, $subtype ) )
			{
				$std = ( 1 == count( $subtype ) ) ? array_values( $subtype )[0] : array_values( $subtype )[1];
			}

			$template = array();

			$templ = array(
							'name'				=> sprintf( $name, $default ),
							'desc'				=> trim( $desc . ' ' . $desc_css ),
							'docu'				=> [
														'url'	=> 'https://kriesi.at/documentation/enfold/intro-to-layout-builder/#custom-heading-tags-for-alb-elements'
													],
							'id'				=> 'heading_tag',
							'type'				=> 'select',
							'std'				=> $std,
							'container_class'	=> $class,
							'lockable'			=> $lockable,
							'subtype'			=> $subtype,
						);

			if( isset( $element['required'] ) && is_array( $element['required'] ) )
			{
				$templ['required'] = $element['required'];
			}

			$template[] = $templ;

			$templ = array(
							'name'				=> __( 'Custom CSS Class For Heading Tag', 'avia_framework' ),
							'desc'				=> __( 'Add your own CSS class names, separated by spaces.', 'avia_framework' ),
							'id'				=> 'heading_class',
							'type'				=> 'input',
							'std'				=> '',
							'container_class'	=> $class,
							'lockable'			=> $lockable,
						);

			if( isset( $element['required'] ) && is_array( $element['required'] ) )
			{
				$templ['required'] = $element['required'];
			}

			$template[] = $templ;

			return $template;
		}

		/**
		 * Returns a text alignment selectbox
		 *
		 * @since 4.8.8
		 * @param array $element
		 * @return array
		 */
		protected function text_alignment( array $element )
		{
			$id = isset( $element['id'] ) ? $element['id'] : 'text_align';
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : true;
			$required = isset( $element['required'] ) ? $element['required'] : array();

			$template = array(

							array(
								'name'		=> __( 'Text Alignment', 'avia_framework' ),
								'id'		=> $id,
								'type'		=> 'select',
								'std'		=> '',
								'lockable'	=> $lockable,
								'required'	=> $required,
								'subtype'	=> array(
													__( 'Default', 'avia_framework' )	=> '',
													__( 'Left', 'avia_framework' )		=> 'left',
													__( 'Right', 'avia_framework' )		=> 'right',
													__( 'Center', 'avia_framework' )	=> 'center',
													__( 'Justify', 'avia_framework' )	=> 'justify',
												)
							)

					);

			return $template;
		}

		/**
		 * Lazy Load Template
		 *
		 * @since 4.7.6.3
		 * @deprecated 4.7.6.4
		 * @param array $element
		 * @return array
		 */
		protected function lazy_loading( array $element )
		{
			_deprecated_function( 'Avia_Popup_Templates::lazy_loading', '4.7.6.4', 'Avia_Popup_Templates::lazy_loading_toggle' );

			$element['no_toggle'] = true;

			return $this->lazy_loading_toggle( $element );
		}

		/**
		 * Lazy Load and Responsive Image Template
		 *
		 * @since 4.7.6.4
		 * @since 4.8.6.3				added support for responsive image handling
		 * @param array $element
		 * @return array
		 */
		protected function lazy_loading_toggle( array $element )
		{
			$desc  = __( 'Loads images only when they scroll into view.', 'avia_framework' );
			$att1  = __( 'Can conflict with animations. Check your page after you turn it on.', 'avia_framework' );

			$id = isset( $element['id'] ) && ! empty( $element['id'] ) ? $element['id'] : 'lazy_loading';
			$std = isset( $element['std'] ) && in_array( $element['std'] , array( 'disabled', 'enabled' ) ) ? $element['std'] : 'disabled';
			$required = isset( $element['required'] ) && is_array( $element['required'] ) ? $element['required'] : array();
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$class = current_theme_supports( 'avia_show_alb_responsive_image_option' ) ? '' : 'avia-hidden';

			$c = array(
						array(
							'name'		=> __( 'Responsive Images', 'avia_framework' ),
							'desc'		=> __( 'Turn off responsive images for this element only.', 'avia_framework' ),
							'docu'		=> [
												'url'	=> 'https://kriesi.at/documentation/enfold/image/#responsive-images'
											],
							'id'		=> 'img_scrset',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'container_class'	=> $class,
							'required'	=> $required,
							'subtype'	=> array(
												__( 'Use theme setting for responsive images', 'avia_framework' )		=> '',
												__( 'Do not use responsive images for this element', 'avia_framework' )	=> 'disabled'
											)
						),

						array(
							'name'		=> __( 'Lazy Loading Of Images', 'avia_framework' ),
							'desc'		=> $desc,
							'attention'	=> $att1,
							'docu'		=> [
												'url'	=> 'https://kriesi.at/documentation/enfold/image/#lazy-loading-of-images'
											],
							'id'		=> $id,
							'type'		=> 'select',
							'std'		=> $std,
							'lockable'	=> $lockable,
							'required'	=> $required,
							'subtype'	=> array(
												__( 'Do not use lazy loading', 'avia_framework' )	=> 'disabled',
												__( 'Enable lazy loading', 'avia_framework' )		=> 'enabled'
											)
						)
				);

			if( isset( $element['no_toggle'] ) && true === $element['no_toggle'] )
			{
				$template = $c;
			}
			else
			{
				$template = array(
								array(
									'type'			=> 'template',
									'template_id'	=> 'toggle',
									'title'			=> __( 'Performance', 'avia_framework' ),
									'content'		=> $c
								),
					);
			}

			return $template;
		}

		/**
		 * Returns the selectbox for image sizes
		 *
		 * @since 4.8.6.3
		 * @param array $element
		 * @return array
		 */
		protected function image_size_select( array $element )
		{
			$multi = isset( $element['multi'] ) ? $element['multi'] : false;

			if( true === $multi )
			{
				$def_desc = __( 'Choose a size that exists for your images.', 'avia_framework' );
				$def_name = __( 'Image Size', 'avia_framework' );
			}
			else
			{
				$def_desc = __( 'Choose a size that exists for your image.', 'avia_framework' );
				$def_name = __( 'Image Size', 'avia_framework' );
			}

			$id = isset( $element['id'] ) && ! empty( $element['id'] ) ? $element['id'] : 'image_size';
			$std = isset( $element['std'] ) ? $element['std'] : '';
			$required = isset( $element['required'] ) && is_array( $element['required'] ) ? $element['required'] : array();
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;
			$show_std = isset( $element['show_std'] ) ? $element['show_std'] : true;

			$desc = isset( $element['desc'] ) ? $element['desc'] : $def_desc ;
			$name = isset( $element['name'] ) ? $element['name'] : $def_name ;

			if( empty( $element['method'] ) )
			{
				$element['method'] = '';
			}

			switch( $element['method'] )
			{
				case 'fallback_media':
					$subtype = AviaHelper::get_registered_img_sizes_media();
					break;
				default:
					$subtype = AviaHelper::get_registered_image_sizes();
					break;
			}

			if( true === $show_std )
			{
				$desc .= '<br />';
				$select = array_flip( $subtype );
				$def = __( 'Theme default is:', 'avia_framework' ) . ' ';

				if( '' == $std )
				{
					$desc .= '<strong>' . $def . __( 'Selected size from media library.', 'avia_framework' ) . '</strong>';
				}
				else
				{
					if( isset( $select[ $std ] ) )
					{
						$desc .= '<strong>' . $def . $select[ $std ] . '</strong>';
					}
				}
			}

			$template = array(

							array(
								'name'		=> $name,
								'desc'		=> $desc,
								'id'		=> $id,
								'type'		=> 'select',
								'std'		=> $std,
								'lockable'	=> $lockable,
								'required'	=> $required,
								'subtype'	=> $subtype
							)
					);

			return $template;
		}

		/**
		 * Returns an image hover effect selectbox
		 *
		 * @since 5.0
		 * @param array $element
		 * @return array
		 */
		protected function image_hover( array $element )
		{
			$id = isset( $element['id'] ) && ! empty( $element['id'] ) ? $element['id'] : 'image_hover';
			$std = isset( $element['std'] ) ? $element['std'] : '';
			$required = isset( $element['required'] ) && is_array( $element['required'] ) ? $element['required'] : array();
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$template = array(
							array(
								'name'		=> __( 'Image Hover Effect', 'avia_framework' ),
								'desc'		=> __( 'Effect shown when the mouse is over the image.', 'avia_framework' ),
								'id'		=> $id,
								'type'		=> 'select',
								'std'		=> $std,
								'lockable'	=> $lockable,
								'subtype'	=> array(
													__( 'Slightly fade in effect', 'avia_framework' )	=> 'active',
													__( 'Fade out effect', 'avia_framework' )			=> 'fade_out',
													__( 'Greyscale effect', 'avia_framework' )			=> 'grayscale',
													__( 'Desaturation effect', 'avia_framework' )		=> 'desaturation',
													__( 'Blur on hover effect', 'avia_framework' )		=> 'bluronhover',
													__( 'No effect', 'avia_framework' )					=> ''
												)
							)
						);

			return $template;
		}

		/**
		 * Adds theme defined html templates for ALB
		 *
		 * @since 4.6.4
		 */
		protected function set_predefined_html_templates()
		{
			$c  = '';

			$c .=	'<div class="avia-flex-element">';
			$c .=		__( 'This element will stretch across the whole screen by default.', 'avia_framework' ) . '<br/>';
			$c .=		__( 'Inside a color section or column it only uses the available space.', 'avia_framework' );
			$c .=		'<div class="avia-flex-element-2nd">' . __( 'Currently:', 'avia_framework' );
			$c .=			'<span class="avia-flex-element-stretched">&laquo; ' . __( 'Stretch fullwidth', 'avia_framework') . ' &raquo;</span>';
			$c .=			'<span class="avia-flex-element-content">| ' . __( 'Adjust to content width', 'avia_framework' ) . ' |</span>';
			$c .=		'</div>';
			$c .=	'</div>';

			$this->html_templates['alb_element_fullwidth_stretch'] = $c;
		}

		/**
		 * Image Copyright Content Template
		 *
		 * @since 5.3
		 * @since 5.4					split into content and styling toggle
		 * @param array $element
		 * @return array
		 */
		protected function image_copyright_toggle( array $element )
		{
			$desc_default = __( 'Shows the copyright info from the media library.', 'avia_framework' );


//			$id = isset( $element['id'] ) && ! empty( $element['id'] ) ? $element['id'] : 'lazy_loading';
//			$std = isset( $element['std'] ) && in_array( $element['std'] , array( 'disabled', 'enabled' ) ) ? $element['std'] : 'disabled';

			$desc = isset( $element['desc'] ) ? $element['desc'] : $desc_default;
			$required = isset( $element['required'] ) && is_array( $element['required'] ) ? $element['required'] : array();
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;


			$c = array(
						array(
							'name'		=> __( 'Image Copyright Info', 'avia_framework' ),
							'desc'		=> $desc,
							'id'		=> 'img_copyright',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'required'	=> $required,
							'subtype'	=> array(
												__( 'No copyright info', 'avia_framework' )				=> '',
												__( 'Show on left bottom of image', 'avia_framework' )	=> 'left',
												__( 'Show on right bottom of image', 'avia_framework' )	=> 'right'
											)
						)

				);

			if( isset( $element['no_toggle'] ) && true === $element['no_toggle'] )
			{
				$template = $c;
			}
			else
			{
				$template = array(
								array(
									'type'			=> 'template',
									'template_id'	=> 'toggle',
									'title'			=> __( 'Image Copyright', 'avia_framework' ),
									'content'		=> $c
								),
					);
			}

			return $template;
		}

		/**
		 * Image Copyright Styling Template
		 *
		 * @since 5.4
		 * @param array $element
		 * @return array
		 */
		protected function image_copyright_styling_toggle( array $element )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : false;

			$c = array(

					array(
						'name'			=> __( 'Copyright Text Font Sizes', 'avia_framework' ),
						'desc'			=> __( 'Leave empty to use the default size.', 'avia_framework' ),
						'type'			=> 'template',
						'template_id'	=> 'font_sizes_icon_switcher',
						'lockable'		=> $lockable,
						'textfield'		=> true,
						'required'		=> array( 'img_copyright', 'not', '' ),
						'subtype'		=> array(
											'default'	=> AviaHtmlHelper::number_array( 8, 100, 1, array( __( 'Use Default', 'avia_framework' ) => '' ), 'px' ),
											'desktop'	=> AviaHtmlHelper::number_array( 8, 100, 1, array( __( 'Use Default', 'avia_framework' ) => '' ), 'px' ),
											'medium'	=> AviaHtmlHelper::number_array( 8, 60, 1, array( __( 'Use Default', 'avia_framework' ) => '', __( 'Hidden', 'avia_framework' ) => 'hidden' ), 'px' ),
											'small'		=> AviaHtmlHelper::number_array( 8, 60, 1, array( __( 'Use Default', 'avia_framework' ) => '', __( 'Hidden', 'avia_framework' ) => 'hidden' ), 'px' ),
											'mini'		=> AviaHtmlHelper::number_array( 8, 60, 1, array( __( 'Use Default', 'avia_framework' ) => '', __( 'Hidden', 'avia_framework' ) => 'hidden' ), 'px' )
										),
						'id_sizes'		=> array(
											'default'	=> 'img_copyright_font',
											'desktop'	=> 'av-desktop-font-img_copyright_font',
											'medium'	=> 'av-medium-font-img_copyright_font',
											'small'		=> 'av-small-font-img_copyright_font',
											'mini'		=> 'av-mini-font-img_copyright_font'
										)
					),

					array(
						'name'		=> __( 'Copyright Text Color', 'avia_framework' ),
						'desc'		=> __( 'Leave empty to use the default.', 'avia_framework' ),
						'id'		=> 'img_copyright_color',
						'type'		=> 'colorpicker',
						'rgba'		=> true,
						'std'		=> '',
						'lockable'	=> $lockable,
						'required'	=> array( 'img_copyright', 'not', '' )
					),

					array(
						'name'		=> __( 'Copyright Background Color', 'avia_framework' ),
						'desc'		=> __( 'Leave empty for no color.', 'avia_framework' ),
						'id'		=> 'img_copyright_bg',
						'type'		=> 'colorpicker',
						'rgba'		=> true,
						'std'		=> '',
						'lockable'	=> $lockable,
						'required'	=> array( 'img_copyright', 'not', '' )
					)

				);


			if( isset( $element['no_toggle'] ) && true === $element['no_toggle'] )
			{
				$template = $c;
			}
			else
			{
				$template = array(
								array(
									'type'			=> 'template',
									'template_id'	=> 'toggle',
									'title'			=> __( 'Image Copyright', 'avia_framework' ),
									'content'		=> $c
								),
					);
			}

			return $template;
		}

		/**
		 * Fold / Unfold Behaviour
		 *
		 * @since 5.6
		 * @param array $element
		 * @return array
		 */
		protected function fold_unfold_container_toggle( array $element )
		{
			$desc  = __( 'Show only the top part of the content with a link to unfold the rest.', 'avia_framework' );
			$att1  = __( 'Does not work inside another folded element.', 'avia_framework' );

			$add_desc = isset( $element['add_desc'] ) ? $element['add_desc'] : '';
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : true;
			$required = isset( $element['required'] ) && is_array( $element['required'] ) ? $element['required'] : array();


			$c = array(

						array(
							'name'		=> __( 'Fold Behaviour', 'avia_framework' ),
							'desc'		=> $desc . $add_desc,
							'attention'	=> $att1,
							'docu'		=> [
												'url'	=> 'https://kriesi.at/documentation/enfold/intro-to-layout-builder/#fold-and-unfold-content'
											],
							'id'		=> 'fold_type',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'required'	=> $required,
							'subtype'	=> array(
											__( 'Show complete container/text', 'avia_framework' )	=> '',
											__( 'Fold to container height', 'avia_framework' )		=> 'avia-fold-unfold-section',
										)
						),

						array(
							'name'		=> __( 'Fold Container Height', 'avia_framework' ),
							'desc'		=> __( 'Height of the folded content. Default is 80px.', 'avia_framework' ),
							'id'		=> 'fold_height',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'required'	=> array( 'fold_type', 'not', '' ),
							'subtype'	=> AviaHtmlHelper::number_array( 20, 500, 1, array( __( 'Use Default', 'avia_framework' ) => '' ), 'px' ),
						),

						array(
							'name'		=> __( 'Read More Text', 'avia_framework' ),
							'id'		=> 'fold_more',
							'type'		=> 'input',
							'std'		=> __( 'Read more', 'avia_framework' ),
							'lockable'	=> $lockable,
							'required'	=> array( 'fold_type', 'not', '' )
						),

						array(
							'name'		=> __( 'Read Less Text', 'avia_framework' ),
							'id'		=> 'fold_less',
							'type'		=> 'input',
							'std'		=> __( 'Read less', 'avia_framework' ),
							'lockable'	=> $lockable,
							'required'	=> array( 'fold_type', 'not', '' )
						),

						array(
							'name'		=> __( 'Fold Text Layout', 'avia_framework' ),
							'id'		=> 'fold_text_style',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'required'	=> array( 'fold_type', 'not', '' ),
							'subtype'	=> array(
											__( 'Plain text', 'avia_framework' )		=> '',
											__( 'Small button', 'avia_framework' )		=> 'avia-size-small',
											__( 'Medium button', 'avia_framework' )		=> 'avia-size-medium',
											__( 'Large button', 'avia_framework' )		=> 'avia-size-large',
											__( 'X-Large button', 'avia_framework' )	=> 'avia-size-x-large'
										)
						),

						array(
							'name'		=> __( 'Fold Button/Text Alignment', 'avia_framework' ),
							'id'		=> 'fold_btn_align',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'subtype'	=> array(
												__( 'Align Left', 'avia_framework' )	=> '',
												__( 'Align Center', 'avia_framework' )	=> 'align-center',
												__( 'Align Right', 'avia_framework' )	=> 'align-right',
											),
							'required'	=> array( 'fold_type', 'not', '' )
						)

					);

			$template = array(
							array(
								'type'			=> 'template',
								'template_id'	=> 'toggle',
								'title'			=> __( 'Fold / Unfold', 'avia_framework' ),
								'content'		=> $c
							)
					);


			return $template;
		}

		/**
		 * Fold / Unfold Stylings
		 * Based on fold_unfold_container_toggle()
		 *
		 * @since 5.6
		 * @param array $element
		 * @return array
		 */
		protected function fold_styling_toggle( array $element )
		{
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : true;
			$toggle = isset( $element['toggle'] ) ? $element['toggle'] : true;

			$c = array(

						array(
							'name'		=> __( 'Fold Overlay Color', 'avia_framework' ),
							'desc'		=> __( 'Use the background color around the element, as a hex value like #ffffff.', 'avia_framework' ) . ' ' . __( 'Leave empty to use the default.', 'avia_framework' ),
							'id'		=> 'fold_overlay_color',
							'type'		=> 'colorpicker',
							'std'		=> '',
							'lockable'	=> $lockable,
							'required'	=> array( 'fold_type', 'not', '' )
						),

						array(
							'name'		=> __( 'Fold Text Color', 'avia_framework' ),
							'desc'		=> __( 'Leave empty to use the default.', 'avia_framework' ),
							'id'		=> 'fold_text_color',
							'type'		=> 'colorpicker',
							'std'		=> '',
							'lockable'	=> $lockable,
							'required'	=> array( 'fold_text_style', 'equals', '' )
						),

						array(
							'type'			=> 'template',
							'template_id'	=> 'named_colors',
							'id'			=> 'fold_btn_color',
							'custom'		=> true,
							'lockable'		=> true,
							'required'		=> array( 'fold_text_style', 'not', '' )
						),

						array(
							'name'		=> __( 'Custom Background Color', 'avia_framework' ),
							'desc'		=> __( 'Leave empty to use the default.', 'avia_framework' ),
							'id'		=> 'fold_btn_bg_color',
							'type'		=> 'colorpicker',
							'std'		=> '',
							'rgba'		=> true,
							'lockable'	=> true,
							'required'	=> array( 'fold_btn_color', 'equals', 'custom' )
						),

						array(
							'name'		=> __( 'Custom Font Color', 'avia_framework' ),
							'desc'		=> __( 'Leave empty to use the default.', 'avia_framework' ),
							'id'		=> 'fold_btn_font_color',
							'type'		=> 'colorpicker',
							'std'		=> '',
							'rgba'		=> true,
							'lockable'	=> true,
							'required'	=> array( 'fold_btn_color', 'equals', 'custom')
						),

						array(
							'type'			=> 'template',
							'template_id'	=> 'font_sizes_icon_switcher',
							'name'			=> __( 'Fold Text Font Sizes', 'avia_framework' ),
							'lockable'		=> $lockable,
							'textfield'		=> true,
							'required'		=> array( 'fold_type', 'not', '' ),
							'subtype'		=> array(
												'default'	=> AviaHtmlHelper::number_array( 8, 40, 1, array( __( 'Use Default', 'avia_framework' ) => '' ), 'px' ),
												'desktop'	=> AviaHtmlHelper::number_array( 8, 40, 1, array( __( 'Use Default', 'avia_framework' ) => '' ), 'px' ),
												'medium'	=> AviaHtmlHelper::number_array( 8, 40, 1, array( __( 'Use Default', 'avia_framework' ) => '' ), 'px' ),
												'small'		=> AviaHtmlHelper::number_array( 8, 40, 1, array( __( 'Use Default', 'avia_framework' ) => '' ), 'px' ),
												'mini'		=> AviaHtmlHelper::number_array( 8, 40, 1, array( __( 'Use Default', 'avia_framework' ) => '' ), 'px' )
											),
							'id_sizes'		=> array(
												'default'	=> 'size-btn-text',
												'desktop'	=> 'av-desktop-font-size-btn-text',
												'medium'	=> 'av-medium-font-size-btn-text',
												'small'		=> 'av-small-font-size-btn-text',
												'mini'		=> 'av-mini-font-size-btn-text'
											)
							)

					);

			if( ! $toggle )
			{
				return $c;
			}

			$template = array(
							array(
								'type'			=> 'template',
								'template_id'	=> 'toggle',
								'title'			=> __( 'Fold / Unfold Stylings', 'avia_framework' ),
								'content'		=> $c
							)
					);

			return $template;
		}

		/**
		 * Fold / Unfold Colors
		 * Based on fold_unfold_container_toggle()
		 *
		 * @since 5.6
		 * @param array $element
		 * @return array
		 */
		protected function fold_animation_toggle( array $element )
		{
			$required = isset( $element['required'] ) ? $element['required'] : [ 'fold_type', 'not', '' ];
			$lockable = isset( $element['lockable'] ) ? $element['lockable'] : true;
			$toggle = isset( $element['toggle'] ) ? $element['toggle'] : true;

			$c = array(
						array(
							'name'		=> __( 'Fold Animation Duration', 'avia_framework' ),
							'id'		=> 'fold_timer',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> $lockable,
							'required'	=> $required,
							'subtype'	=> AviaHtmlHelper::number_array( 0.2, 5, 0.1, array( __( 'Default (approx. 0.7 sec.)', 'avia_framework' ) => '' ), ' sec.' )
						),

						array(
							'name'		=> __( 'Fold Overlay Stacking Order', 'avia_framework' ),
							'desc'		=> __( 'Enter a higher number if another element covers the fold overlay. Default is 500.', 'avia_framework' ),
							'id'		=> 'z_index_fold',
							'type'		=> 'input_number',
							'std'		=> '',
							'lockable'	=> $lockable,
							'required'	=> $required
						)

					);

			if( ! $toggle )
			{
				return $c;
			}

			$template = array(
							array(
								'type'			=> 'template',
								'template_id'	=> 'toggle',
								'title'			=> __( 'Fold/Unfold Animation', 'avia_framework' ),
								'content'		=> $c
							)
					);

			return $template;
		}
	}

	/**
	 * Returns the main instance of Avia_Popup_Templates to prevent the need to use globals
	 *
	 * @since 4.3.2
	 * @return Avia_Popup_Templates
	 */
	function AviaPopupTemplates()
	{
		return Avia_Popup_Templates::instance();
	}

}		//	end Avia_Popup_Templates

