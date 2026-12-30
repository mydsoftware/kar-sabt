<?php
/**
 * Contact Form
 *
 * Displays a customizable contact form
 *
 * This class does not support post css files
 * ==========================================
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly


if ( ! class_exists( 'avia_sc_contact', false ) )
{
	class avia_sc_contact extends aviaShortcodeTemplate
	{
		/**
		 * Create the config array for the shortcode button
		 */
		protected function shortcode_insert_button()
		{
			$this->config['version']		= '1.0';
			$this->config['self_closing']	= 'no';
			$this->config['base_element']	= 'yes';

			$this->config['name']			= __( 'Contact Form', 'avia_framework' );
			$this->config['tab']			= __( 'Content Elements', 'avia_framework' );
			$this->config['icon']			= AviaBuilder::$path['iconsURL'] . 'sc-contact.svg';
			$this->config['order']			= 36;
			$this->config['target']			= 'avia-target-insert';
			$this->config['shortcode']		= 'av_contact';
			$this->config['shortcode_nested'] = array( 'av_contact_field' );
			//	the canvas names the field labels so one is told from the next - see editor_element_items()
			$this->config['alb_items']		= array( 'tag' => 'av_contact_field', 'attr' => 'label' );
			$this->config['tooltip']		= __( 'Creates a customizable contact form', 'avia_framework' );
			$this->config['preview']		= 'large';
			$this->config['disabling_allowed'] = true;

			$this->config['id_name']		= 'id';
			$this->config['id_show']		= 'yes';
			$this->config['aria_label']		= 'yes';
			$this->config['aria_label_def']	= __( 'Contact Form', 'avia_framework' );
			$this->config['alb_desc_id']	= 'alb_description';
			$this->config['name_item']		= __( 'Contact Form Item', 'avia_framework' );
			$this->config['tooltip_item']	= __( 'A Contact Form Element Item', 'avia_framework' );
		}

		protected function extra_assets()
		{
			$ver = Avia_Builder()->get_theme_version();
			$min_js = avia_minify_extension( 'js' );
			$min_css = avia_minify_extension( 'css' );

			//load css
			wp_enqueue_style( 'avia-module-contact', AviaBuilder::$path['pluginUrlRoot'] . "avia-shortcodes/contact/contact{$min_css}.css", array( 'avia-layout' ), $ver );

            if( is_rtl() )
            {
                wp_enqueue_style( 'avia-module-contact-rtl', AviaBuilder::$path['pluginUrlRoot'] . "avia-shortcodes/contact/contact-rtl.css", array( 'avia-module-contact' ), $ver );
            }

				//load js
			wp_enqueue_script( 'avia-module-contact', AviaBuilder::$path['pluginUrlRoot'] . "avia-shortcodes/contact/contact{$min_js}.js", array( 'avia-shortcodes' ), $ver, true );
		}

		/**
		 * Popup Elements
		 *
		 * If this function is defined in a child class the element automatically gets an edit button, that, when pressed
		 * opens a modal window that allows to edit the element properties
		 *
		 * @return void
		 */
		protected function popup_elements()
		{

			$this->elements = apply_filters( 'avf_sc_contact_popup_elements',  array(

				array(
						'type' 	=> 'tab_container',
						'nodescription' => true
					),

				array(
						'type' 	=> 'tab',
						'name'  => __( 'Content', 'avia_framework' ),
						'nodescription' => true
					),

					array(
							'type'			=> 'template',
							'template_id'	=> 'toggle_container',
							'templates_include'	=> array(
													$this->popup_key( 'content_frontend' ),
													$this->popup_key( 'content_security' ),
													$this->popup_key( 'content_backend' )
												),
							'nodescription' => true
						),

				array(
						'type' 	=> 'tab_close',
						'nodescription' => true
					),

				array(
						'type' 	=> 'tab',
						'name'  => __( 'Styling', 'avia_framework' ),
						'nodescription' => true
					),

					array(
								'type'			=> 'template',
								'template_id'	=> $this->popup_key( 'styling_general' ),
								'nodescription' => true
							),

				array(
						'type' 	=> 'tab_close',
						'nodescription' => true
					),

				array(
						'type' 	=> 'tab',
						'name'  => __( 'Advanced', 'avia_framework' ),
						'nodescription' => true
					),

					array(
							'type' 	=> 'toggle_container',
							'nodescription' => true
						),

						array(
								'type'			=> 'template',
								'template_id'	=> $this->popup_key( 'advanced_heading' ),
								'nodescription' => true
							),

						array(
								'type'			=> 'template',
								'template_id'	=> 'screen_options_toggle',
								'lockable'		=> true
							),

						array(
								'type'			=> 'template',
								'template_id'	=> 'developer_options_toggle',
								'args'			=> array( 'sc' => $this  )
							),

					array(
							'type' 	=> 'toggle_container_close',
							'nodescription' => true
						),

				array(
						'type' 	=> 'tab_close',
						'nodescription' => true

					),

				array(
						'type'			=> 'template',
						'template_id'	=> 'element_template_selection_tab',
						'args'			=> array( 'sc' => $this )
					),

				array(
						'type' 	=> 'tab_container_close',
						'nodescription' => true
					)

				));

		}

		/**
		 * Create and register templates for easier maintainance
		 *
		 * @since 4.6.4
		 */
		protected function register_dynamic_templates()
		{
			$this->register_modal_group_templates();

			/**
			 * Content Tab
			 * ===========
			 */

			$desc_cache = __( 'If you use a cache plugin, exclude the page with this form from caching.', 'avia_framework' );

			$desc = __( 'Add, remove and edit items.', 'avia_framework' );
			$att1 = __( 'Keep the E-Mail field if you use an autoresponder.', 'avia_framework' );

			$default_from = parse_url( home_url() );
			$default_from = ( ! empty( $default_from['host'] ) ) ? "no-reply@{$default_from['host']}" : 'no-reply@wp-message.com';

			$captcha_desc = __( 'Only needed if you get spam. A hidden spam protection is always active.', 'avia_framework' );
			$captcha_att  = __( 'Google reCAPTCHA and Cloudflare Turnstile must first be activated in the theme options.', 'avia_framework' );


			$c = array(

						array(
							'name'		=> __( 'Cache Information', 'avia_framework' ),
							'desc'		=> $desc_cache,
							'type'		=> 'heading'
						),

						array(
							'name'		=> __( 'Form Title', 'avia_framework' ),
							'desc'		=> __( 'Shown above the form.', 'avia_framework' ),
							'id'		=> 'title',
							'type'		=> 'input',
							'std'		=> __( 'Send us mail', 'avia_framework' ),
							'lockable'	=> true
						),

						array(
							'name'			=> __( 'Add/Edit Contact Form Elements', 'avia_framework' ),
							'desc'			=> $desc,
							'attention'		=> $att1,
							'id'			=> 'content',
							'type'			=> 'modal_group',
							'modal_title'	=> __( 'Edit Form Element', 'avia_framework' ),
							'tmpl_set_default'	=> false,
							'std'			=> array(
													array(
															'label'	=> __( 'Name', 'avia_framework' ),
															'type'	=> 'text',
															'check'	=> 'is_empty'
														),
													array(
															'label'	=> __( 'E-Mail', 'avia_framework' ),
															'type'	=> 'text',
															'check'	=> 'is_email'
														),
													array(
															'label'	=> __( 'Subject', 'avia_framework' ),
															'type'	=> 'text',
															'check'	=> 'is_empty'
														),
													array(
															'label'	=> __( 'Message', 'avia_framework' ),
															'type'	=> 'textarea',
															'check'	=> 'is_empty'
														),
													),
							'editable_item'	=> true,
							'lockable'		=> true,
							'subelements' 	=> $this->create_modal()
						),

						array(
							'name'		=> __( 'Submit Button Label', 'avia_framework' ),
							'id'		=> 'button',
							'type'		=> 'input',
							'std'		=> __( 'Submit', 'avia_framework' ),
							'lockable'	=> true
						),

						array(
							'name'		=> __( 'Submit Action', 'avia_framework' ),
							'id'		=> 'on_send',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> true,
							'subtype'	=> array(
												__( 'Show a message on the same page', 'avia_framework' )	=> '',
												__( 'Go to another page', 'avia_framework' )			=> 'redirect',
											)
						),

						array(
							'name'		=> __( 'Message Sent Label', 'avia_framework' ),
							'desc'		=> __( 'Shown after the message is sent.', 'avia_framework' ),
							'id'		=> 'sent',
							'type'		=> 'input',
							'std'		=> __( 'Your message has been sent!', 'avia_framework' ),
							'lockable'	=> true,
							'required'	=> array( 'on_send', 'not', 'redirect' )
						),

						array(
							'name'		=> __( 'Redirect', 'avia_framework' ),
							'desc'		=> __( 'The page visitors go to after sending.', 'avia_framework' ),
							'id'		=> 'link',
							'type'		=> 'linkpicker',
							'fetchTMPL'	=> true,
							'std'		=> '',
							'lockable'	=> true,
							'required'	=> array( 'on_send', 'equals', 'redirect' ),
							'subtype'	=> array(
												__( 'Set Manually', 'avia_framework' ) => 'manually',
												__( 'Single Entry', 'avia_framework' ) => 'single'
											)
						),

						array(
							'name'		=> __( 'Display Fields With Error', 'avia_framework' ),
							'desc'		=> __( 'On error, show a box that lists the fields to fix.', 'avia_framework' ),
							'id'		=> 'with_errors',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> true,
							'subtype'	=> array(
												__( 'No', 'avia_framework' )	=> '',
												__( 'Yes', 'avia_framework' )	=> 'yes'
											)
						)

				);

			$template = array(
							array(
								'type'			=> 'template',
								'template_id'	=> 'toggle',
								'title'			=> __( 'Frontend', 'avia_framework' ),
								'content'		=> $c
							),
				);

			AviaPopupTemplates()->register_dynamic_template( $this->popup_key( 'content_frontend' ), $template );

			$c = array(
						array(
							'name'		=> __( 'Contact Form Captcha', 'avia_framework' ),
							'desc'		=> $captcha_desc,
							'attention'	=> $captcha_att,
							'docu'		=> [
												'url'	=> 'https://kriesi.at/documentation/enfold/contact-form/#captcha-in-the-contact-form'
											],
							'id'		=> 'captcha',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> true,
							'subtype'	=> array(
												__( 'Don\'t display Captcha', 'avia_framework' )								=> '',
												__( 'Use Kar-Sabt Numeric Captcha', 'avia_framework' )							=> 'active',
												__( 'Use Google reCAPTCHA V2 if activated', 'avia_framework' )					=> 'recaptcha_v2',
												__( 'Use Google reCAPTCHA V3 if activated (fallback is V2)', 'avia_framework' )	=> 'recaptcha_v3',
												__( 'Use Cloudflare Turnstile if activated', 'avia_framework' )					=> 'turnstile'
											)
							),

						array(
							'name'		=> __( 'reCAPTCHA V2 Theme Color', 'avia_framework' ),
							'id'		=> 'captcha_theme',
							'type'		=> 'select',
							'std'		=> 'light',
							'lockable'	=> true,
							'required'	=> array( 'captcha', 'parent_in_array', 'recaptcha_v2,recaptcha_v3' ),
							'subtype'	=> array(
												__( 'Light', 'avia_framework' )		=> 'light',
												__( 'Dark', 'avia_framework' )		=> 'dark'
											)
							),

						array(
							'name'		=> __( 'reCAPTCHA V2 Theme Size', 'avia_framework' ),
							'id'		=> 'captcha_size',
							'type'		=> 'select',
							'std'		=> 'normal',
							'required'	=> array( 'captcha', 'parent_in_array', 'recaptcha_v2,recaptcha_v3'),
							'lockable'	=> true,
							'subtype'	=> array(
												__( 'Normal', 'avia_framework' )		=> 'normal',
												__( 'Compact', 'avia_framework' )		=> 'compact'
											)
							),

						array(
								'name'		=> __( 'Select Score For Human', 'avia_framework' ),
								'id'		=> 'captcha_score',
								'desc'		=> __( 'From 0.0 (likely a bot) to 1.0 (likely a human). Google recommends 0.5.', 'avia_framework' ),
								'docu'		=> [
													'url'	=> 'https://kriesi.at/documentation/enfold/contact-form/#captcha-in-the-contact-form'
												],
								'type'		=> 'select',
								'std'		=> '0.5',
								'lockable'	=> true,
								'required'	=> array( 'captcha', 'equals', 'recaptcha_v3' ),
								'subtype'	=> AviaHtmlHelper::number_array( 0, 1, 0.1, array( __( 'Default', 'avia_framework' ) => '' ) )
							),

				);

			$template = array(
							array(
								'type'			=> 'template',
								'template_id'	=> 'toggle',
								'title'			=> __( 'Security', 'avia_framework' ),
								'content'		=> $c
							),
				);

			AviaPopupTemplates()->register_dynamic_template( $this->popup_key( 'content_security' ), $template );

			$c = array(
						array(
							'name'		=> __( 'Your E-Mail Address', 'avia_framework' ),
							'desc'		=> __( 'Where messages are sent. Separate several addresses with commas.', 'avia_framework' ) . ' (' . __( 'Default:', 'avia_framework' ) . ' '. get_option( 'admin_email' ) . ')',
							'id'		=> 'email',
							'type'		=> 'input',
							'std'		=> get_option( 'admin_email' ),
							'lockable'	=> true,
							'container_class'	=> 'avia-element-fullwidth'
						),

						array(
							'name'		=> __( 'Your From Address', 'avia_framework' ),
							'desc'		=> sprintf( __( "Leave empty to use the visitor's e-mail address or %s.", 'avia_framework' ), $default_from ),
							'id'		=> 'from_email',
							'type'		=> 'input',
							'std'		=> '',
							'lockable'	=> true
						),

						array(
							'name'		=> __( 'E-Mail Subject', 'avia_framework' ),
							'desc'		=> __( 'Leave empty to use', 'avia_framework' ) . ': <small>' . __( 'New Message', 'avia_framework' ) . ' (' . __( 'sent by contact form at', 'avia_framework' ) . ' ' . get_option( 'blogname' ) . ')</small>',
							'id'		=> 'subject',
							'type'		=> 'input',
							'std'		=> '',
							'lockable'	=> true
						),

						array(
							'name'		=> __( 'Autoresponder From E-Mail Address', 'avia_framework' ),
							'desc'		=> __( 'Sender address of the autoresponder.', 'avia_framework' ) . ' (' .__( 'Default:', 'avia_framework' ) . ' ' . get_option( 'admin_email' ) . ')',
							'id'		=> 'autoresponder_email',
							'type'		=> 'input',
							'std'		=> get_option( 'admin_email' ),
							'lockable'	=> true
						),

						array(
							'name'		=> __( 'Autoresponder Reply To E-Mail Address', 'avia_framework' ),
							'desc'		=> __( 'Separate several addresses with commas. Leave empty if not needed.', 'avia_framework' ),
							'id'		=> 'autoresponder_reply_to',
							'type'		=> 'input',
							'std'		=> '',
							'lockable'	=> true,
							'container_class'	=> 'avia-element-fullwidth'
						),

						array(
							'name'		=> __( 'Autoresponder Subject', 'avia_framework' ),
							'desc'		=> __( 'Leave empty to use the default subject.', 'avia_framework' ),
							'id'		=> 'autoresponder_subject',
							'type'		=> 'input',
							'std'		=> '',
							'lockable'	=> true,
							'container_class'	=> 'avia-element-fullwidth'
						),

		 				array(
							'name'		=> __( 'Autorespond Text', 'avia_framework' ),
							'desc'		=> __( 'Sent to the visitor after the form is submitted. Leave empty to send no reply.', 'avia_framework' ),
							'id'		=> 'autorespond',
							'type'		=> 'textarea',
							'std'		=> '',
							'lockable'	=> true
						),

						array(
							'name'		=> __( 'Autorespond Text After Form Labels', 'avia_framework' ),
							'desc'		=> __( "Added below the copy of the visitor's message.", 'avia_framework' ),
							'id'		=> 'autorespond_after',
							'type'		=> 'textarea',
							'std'		=> '',
							'required'	=> array( 'autorespond', 'not', '' ),
							'lockable'	=> true
						)
				);

			$template = array(
							array(
								'type'			=> 'template',
								'template_id'	=> 'toggle',
								'title'			=> __( 'Backend', 'avia_framework' ),
								'content'		=> $c
							),
				);

			AviaPopupTemplates()->register_dynamic_template( $this->popup_key( 'content_backend' ), $template );

			/**
			 * Styling Tab
			 * ===========
			 */

			$c = array(
						array(
							'name'		=> __( 'Hide Form Labels', 'avia_framework' ),
							'desc'		=> __( 'Check to show the labels inside the fields instead of above them.', 'avia_framework' ),
							'id'		=> 'hide_labels',
							'type'		=> 'checkbox',
							'std'		=> '',
							'lockable'	=> true
						),

						array(
							'name'		=> __( 'Label/Send Button Alignment', 'avia_framework' ),
							'id'		=> 'form_align',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> true,
							'subtype'	=> array(
												__( 'Default', 'avia_framework' )	=> '',
												__( 'Centered', 'avia_framework' )	=> 'centered'
											),
						),

						array(
							'name'		=> __( 'Form Color Scheme', 'avia_framework' ),
							'id'		=> 'color',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> true,
							'subtype'	=> array(
												__( 'Default', 'avia_framework' )			=> '',
												__( 'Light transparent', 'avia_framework' )	=> 'av-custom-form-color av-light-form',
												__( 'Dark transparent', 'avia_framework' )	=> 'av-custom-form-color av-dark-form'
											),
						),

				);

			AviaPopupTemplates()->register_dynamic_template( $this->popup_key( 'styling_general' ), $c );

			/**
			 * Advanced Tab
			 * ============
			 */

			$c = array(
						array(
								'type'				=> 'template',
								'template_id'		=> 'heading_tag',
								'theme_default'		=> 'h3',
								'context'			=> __CLASS__,
								'lockable'			=> true
							),

				);

			$template = array(
							array(
								'type'			=> 'template',
								'template_id'	=> 'toggle',
								'title'			=> __( 'Heading Tag', 'avia_framework' ),
								'content'		=> $c
							),
				);

			AviaPopupTemplates()->register_dynamic_template( $this->popup_key( 'advanced_heading' ), $template );

		}

		/**
		 * Creates the modal popup for a single entry
		 *
		 * @since 4.6.4
		 * @return array
		 */
		protected function create_modal()
		{
			$elements = array(

				array(
						'type' 	=> 'tab_container',
						'nodescription' => true
					),

				array(
						'type' 	=> 'tab',
						'name'  => __( 'Content', 'avia_framework' ),
						'nodescription' => true
					),

					array(
							'type'			=> 'template',
							'template_id'	=> $this->popup_key( 'modal_content_element' )
						),

				array(
						'type' 	=> 'tab_close',
						'nodescription' => true
					),

				array(
						'type' 	=> 'tab',
						'name'  => __( 'Styling', 'avia_framework' ),
						'nodescription' => true
					),

					array(
							'type'			=> 'template',
							'template_id'	=> $this->popup_key( 'modal_styling_width' )
						),

				array(
						'type' 	=> 'tab_close',
						'nodescription' => true
					),

				array(
						'type'			=> 'template',
						'template_id'	=> 'element_template_selection_tab',
						'args'			=> array(
												'sc'			=> $this,
												'modal_group'	=> true
											)
					),

				array(
						'type' 	=> 'tab_container_close',
						'nodescription' => true
					)

				);

			return $elements;
		}

		/**
		 * Register all templates for the modal group popup
		 *
		 * @since 4.6.4
		 */
		protected function register_modal_group_templates()
		{
			/**
			 * Content Tab
			 * ===========
			 */

			$desc  = __( 'Separate options with commas, for example: Option 1, Option 2, Option 3', 'avia_framework' );
			$desc .= '<br/><small>';
			$desc .=	__( 'To use a comma inside an option, type two commas.', 'avia_framework' );
			$desc .= '</small>';

			$desc1 = __( 'Not all e-mail systems support umlauts or special characters in addresses.', 'avia_framework' );

			$c = array(

						array(
							'name'		=> __( 'Form Element Type', 'avia_framework' ),
							'desc'		=> '',
							'id'		=> 'type',
							'type'		=> 'select',
							'std'		=> 'text',
							'lockable'	=> true,
							'subtype'	=> array(
												__( 'Form Element: Text Input', 'avia_framework' )			=> 'text',
												__( 'Form Element: Text Area', 'avia_framework' )			=> 'textarea',
												__( 'Form Element: Select Element', 'avia_framework' )		=> 'select',
												__( 'Form Element: Checkbox', 'avia_framework' )			=> 'checkbox',
												__( 'Form Element: Datepicker', 'avia_framework' )			=> 'datepicker',
												__( 'Custom HTML: Add a Description', 'avia_framework' )	=> 'html',
												__( 'Other Element: Separator Headline', 'avia_framework' )	=> 'headline',
												__( 'Other Element: Empty Line', 'avia_framework' )			=> 'empty_line'
											)
						),

						array(
							'name'		=> __( 'Form Element Label', 'avia_framework' ),
							'desc'		=> '',
							'id'		=> 'label',
							'type'		=> 'input',
							'std'		=> '',
							'lockable'	=> true,
							'required'	=> array( 'type', 'not', 'empty_line' )
						),

						array(
							'name'		=> __( 'Form Element Options', 'avia_framework' ) ,
							'desc'		=> $desc,
							'id'		=> 'options',
							'type'		=> 'input',
							'std'		=> '',
							'lockable'	=> true,
							'required'	=> array( 'type', 'equals', 'select' )
						),

						array(
							'name'		=> __( 'Multiple Answers', 'avia_framework' ),
							'desc'		=> __( 'Check to allow more than one answer.', 'avia_framework' ) ,
							'id'		=> 'multi_select',
							'type'		=> 'checkbox',
							'std'		=> '',
							'required'	=> array( 'type', 'equals', 'select' ),
							'lockable'	=> true
						),

						array(
							'name'		=> __( 'Date Only In Future', 'avia_framework' ),
							'desc'		=> __( 'Check to allow only today and later dates. The first form on the page sets this for all forms.', 'avia_framework' ) ,
							'id'		=> 'date_limit',
							'type'		=> 'checkbox',
							'std'		=> '',
							'required'	=> array( 'type', 'equals', 'datepicker' ),
							'lockable'	=> true
						),

						array(
							'name'		=> __( 'Preselect Checkbox', 'avia_framework' ),
							'desc'		=> __( 'Check to tick the checkbox by default.', 'avia_framework' ) ,
							'id'		=> 'av_contact_preselect',
							'type'		=> 'checkbox',
							'std'		=> '',
							'lockable'	=> true,
							'required'	=> array( 'type', 'equals', 'checkbox' )
						),

						array(
							'name'		=> __( 'Add Description', 'avia_framework' ) ,
							'id'		=> 'content',
							'type'		=> 'tiny_mce',
							'std'		=> '',
							'lockable'	=> true,
							'required'	=> array( 'type', 'equals', 'html' )
						),

						array(
							'name'		=> __( 'Form Element Validation', 'avia_framework' ),
							'desc'		=> $desc1,
							'id'		=> 'check',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> true,
							'required'	=> array( 'type', 'parent_not_in_array', 'html,headline,empty_line' ),
							'subtype'	=> array(
												__( 'No Validation', 'avia_framework' )									=> '',
												__( 'Is not empty', 'avia_framework' )									=> 'is_empty',
												__( 'Valid E-Mail address', 'avia_framework' )							=> 'is_email',
												__( 'Valid E-Mail address with German Umlaut', 'avia_framework' )		=> 'is_ext_email',
												__( 'Valid E-Mail address, extended characterset', 'avia_framework' )	=> 'is_special_email',
												__( 'Valid Phone Number', 'avia_framework' )							=> 'is_phone',
												__( 'Valid Number', 'avia_framework' )									=> 'is_number',
												__( 'Valid Positive Number including 0', 'avia_framework' )				=> 'is_positiv_number'
											)
						),

						array(
							'name'		=> __( 'Use This Element', 'avia_framework' ),
							'id'		=> 'element_display',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> true,
							'required'	=> array( 'type', 'parent_in_array', 'headline,empty_line' ),
							'subtype'	=> array(
												__( 'Form and e-mail', 'avia_framework' )	=> '',
												__( 'Form only', 'avia_framework' )		=> 'frontend',
												__( 'E-mail only', 'avia_framework' )			=> 'e-mail',
									)
						)
				);

			AviaPopupTemplates()->register_dynamic_template( $this->popup_key( 'modal_content_element' ), $c );

			/**
			 * Styling Tab
			 * ===========
			 */

			$c = array(
						array(
							'name'		=> __( 'Form Element Width', 'avia_framework' ),
							'desc'		=> __( 'Narrower fields can sit side by side.', 'avia_framework' ),
							'id'		=> 'width',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> true,
							'required'	=> array( 'type', 'parent_not_in_array', 'html,headline,empty_line' ),
							'subtype'	=> array(
												__( 'Fullwidth', 'avia_framework' )	=> '',
												'1/2'								=> 'element_half',
												'1/3'								=> 'element_third' ,
												'2/3'								=> 'element_two_third',
												'1/4'								=> 'element_fourth',
												'3/4'								=> 'element_three_fourth'
											)
						),

						array(
							'name'		=> __( 'Heading Type', 'avia_framework' ),
							'id'		=> 'headline_tag',
							'type'		=> 'select',
							'std'		=> 'h3',
							'lockable'	=> true,
							'required'	=> array( 'type', 'equals', 'headline' ),
							'subtype'	=> array( 'H1' => 'h1', 'H2' => 'h2', 'H3' => 'h3', 'H4' => 'h4', 'H5' => 'h5', 'H6' => 'h6' )
						),
				);

			AviaPopupTemplates()->register_dynamic_template( $this->popup_key( 'modal_styling_width' ), $c );

		}

		/**
		 * Editor Sub Element - this function defines the visual appearance of an element that is displayed within a modal window and on click opens its own modal window
		 * Works in the same way as Editor Element
		 *
		 * @param array $params			holds the default values for $content and $args.
		 * @return array				usually holds an innerHtml key that holds item specific markup.
		 */
		public function editor_sub_element( $params )
		{
			$default = array();
			$locked = array();
			$attr = $params['args'];
			Avia_Element_Templates()->set_locked_attributes( $attr, $this, $this->config['shortcode_nested'][0], $default, $locked );

			$template = $this->update_template_lockable( 'label', __( 'Element', 'avia_framework' ) . ': {{label}}', $locked );

			$params['innerHtml']  = '';
			$params['innerHtml'] .= "<div class='avia_title_container' data-update_element_template='yes'>";
			$params['innerHtml'] .=		'<div ' . $this->class_by_arguments_lockable( 'check' ,$attr, $locked ) . '>';
			$params['innerHtml'] .=			"<span {$template} >" . __( 'Element', 'avia_framework' ) . ": {$attr['label']}</span>";
			$params['innerHtml'] .=			"<span class='av-required-indicator'> *</span>";
			$params['innerHtml'] .=		'</div>';
			$params['innerHtml'] .=	'</div>';

			return $params;
		}



		/**
		 * Frontend Shortcode Handler
		 *
		 * @param array $atts array of attributes
		 * @param string $content text within enclosing form of shortcode element
		 * @param string $shortcodename the shortcode found, when == callback name
		 * @return string $output returns the modified html string
		 */
		public function shortcode_handler( $atts, $content = '', $shortcodename = '', $meta = '' )
		{
			$default = apply_filters( 'avf_sc_contact_default_atts', array(

						'email'				=> get_option( 'admin_email' ),
						'from_email'		=> '',
						'button'			=> __( 'Submit', 'avia_framework' ),
						'autoresponder_email'	=> '',
						'autoresponder_subject'	=> '',
						'autoresponder_reply_to' => '',
						'autorespond'		=> '',
						'autorespond_after'	=> '',
						'captcha'			=> '',
						'captcha_theme'		=> 'light',
						'captcha_size'		=> 'normal',
						'captcha_score'		=> '',
						'subject'			=> '',
						'on_send'			=> '',
						'with_errors'		=> '',
						'link'				=> '',
						'sent'				=> __( 'Your message has been sent!', 'avia_framework' ),
						'title'				=> __( 'Send us mail', 'avia_framework' ),
						'color'				=> '',
						'hide_labels'		=> '',
						'form_align'		=> ''
					));


			$locked = array();
			Avia_Element_Templates()->set_locked_attributes( $atts, $this, $shortcodename, $default, $locked, $content );
			Avia_Element_Templates()->add_template_class( $meta, $atts, $default );
			$meta = aviaShortcodeTemplate::set_frontend_developer_heading_tag( $atts, $meta );

			extract( AviaHelper::av_mobile_sizes( $atts ) ); //return $av_font_classes, $av_title_font_classes and $av_display_classes

			$atts = shortcode_atts( $default, $atts, $this->config['shortcode'] );

			/**
			 * For backwards comp. only - can be removed in future versions
			 * In this case set default value in shortcode_atts to get_option('admin_email')
			 *
			 * @since 4.4.2
			 */
			if( empty( $atts['autoresponder_email'] ) )
			{
				$atts['autoresponder_email'] = $atts['email'];
			}

			/**
			 * For backwards comp. only - can be removed in future versions
			 *
			 * @since 4.6.2
			 */
			if( empty( $atts['captcha_theme'] ) )
			{
				$atts['captcha_theme'] = 'light';
			}

			if( empty( $atts['autoresponder_subject'] ) )
			{
				$atts['autoresponder_subject'] = __( 'Thank you for your Message!', 'avia_framework' );
			}

			extract( $atts );

			$post_id  = function_exists( 'avia_get_the_id' ) ? avia_get_the_id() : get_the_ID();
			$redirect = ! empty( $on_send ) ? AviaHelper::get_url( $link ) : '';

			if( ! empty( $form_align ) )
			{
				$meta['el_class'] .= ' av-centered-form ';
			}

			if( $with_errors == 'yes' )
			{
				$meta['el_class'] .= ' av-show-form-errors ';
			}

			$default_heading = ! empty( $meta['heading_tag'] ) ? $meta['heading_tag'] : 'h3';
			$args = array(
						'heading'		=> $default_heading,
						'extra_class'	=> $meta['heading_class']
					);

			$extra_args = array( $this, $atts, $content, 'title' );

			/**
			 * @since 4.5.7.2
			 * @return array
			 */
			$args = apply_filters( 'avf_customize_heading_settings', $args, __CLASS__, $extra_args );

			$heading = ! empty( $args['heading'] ) ? $args['heading'] : $default_heading;
			$css = ! empty( $args['extra_class'] ) ? $args['extra_class'] : $meta['heading_class'];


			$form_args = array(
							'heading' 				=> $title ? "<{$heading} class='{$css}'>{$title}</{$heading}>" : '',
							'success' 				=> "<{$heading} class='avia-form-success {$css}'>{$sent}</{$heading}>",
							'submit'  				=> $button,
							'myemail' 				=> $email,
							'myfrom'				=> $from_email,
							'action'  				=> get_permalink( $post_id ),
							'myblogname' 			=> get_option( 'blogname' ),
							'autoresponder' 		=> $autorespond,
							'autoresponder_after'	=> $autorespond_after,
							'autoresponder_subject' => $autoresponder_subject,
							'autoresponder_email' 	=> $autoresponder_email,
							'autoresponder_reply_to' => $autoresponder_reply_to,
							'subject'				=> $subject,
							'form_class' 			=> $meta['el_class'] . ' ' . $color . ' ' . $av_display_classes,
							'multiform'  			=> true, //allows creation of multiple forms without id collision
							'label_first'  			=> true,
							'redirect'				=> $redirect,
							'placeholder'			=> $hide_labels,
							'numeric_names'			=> true,
							'el-id'					=> $meta['custom_el_id'],
							'aria_label'			=> $meta['aria_label'],
							'captcha'				=> ''
						);

			if( trim( $form_args['myemail'] ) == '')
			{
				$form_args['myemail'] = get_option('admin_email');
			}

			$content = str_replace( "\,", '&#44;', $content );
			$content = ShortcodeHelper::shortcode2array( $content, 1 );

			foreach( $content as $key => &$item )
			{
				$item_def = $this->get_default_modal_group_args();
				Avia_Element_Templates()->set_locked_attributes( $item['attr'], $this, $this->config['shortcode_nested'][0], $item_def, $locked, $item['content'] );
			}

			unset( $item );

			//form fields passed by the user
			$form_fields = $this->helper_array2form_fields( $content );

			//fake username field that is not visible. if the field has a value a spam bot tried to send the form
			$elements['avia_username'] = array(
											'type'	=> 'decoy',
											'label'	=> '',
											'check'	=> 'must_empty'
										);

			//captcha field for the user to verify that he is real
			$google = in_array( $captcha, array( 'recaptcha_v2', 'recaptcha_v3' ) );
			$turnstile = ( 'turnstile' == $captcha );

			if( 'active' == $captcha || ( $google && Avia_Google_reCAPTCHA()->is_loading_prohibited() ) || ( $turnstile && Avia_Turnstile()->is_loading_prohibited() ) )
			{
				$form_args['captcha'] = 'active';
				$elements['avia_age'] = array(
											'type'	=> 'captcha',
											'check'	=> 'captcha',
											'label'	=> __( 'Please prove that you are human by solving the equation', 'avia_framework' )
										);
			}
			else if( $google )
			{
				$form_args['captcha'] = $captcha;
				$elements['avia_age'] = array(
											'type'				=> 'grecaptcha',
											'container_class'	=> '',
											'custom_class'		=> '',
											'context'			=> 'av_contact_form',
											'token_input'		=> 'av_recaptcha_token',
											'version'			=> 'avia_' . $captcha,
											'theme'				=> $captcha_theme,
											'size'				=> $captcha_size,
											'score'				=> $captcha_score,
											'text_to_preview'	=> Avia_Builder()->in_text_to_preview_mode()
										);
			}
			else if( $turnstile )
			{
				$form_args['captcha'] = $captcha;
				$elements['avia_age'] = array(
											'type'				=> 'turnstile',
											'container_class'	=> '',
											'custom_class'		=> '',
											'context'			=> 'av_contact_form',
											'token_input'		=> 'cf-turnstile-response'
										);
			}

			//merge all fields
			$form_fields = apply_filters( 'avia_contact_form_elements', array_merge( $form_fields, $elements ) );
			$form_fields = apply_filters( 'avf_sc_contact_form_elements', $form_fields, $atts );
			$form_args   = apply_filters( 'avia_contact_form_args', $form_args, $post_id );

			$contact_form = new avia_form( $form_args );
			$contact_form->create_elements( $form_fields );
			$output = $contact_form->display_form( true );

			return $output;
		}

		/**
		 * Converts the shortcode sub array into the format necessary for the contact form
		 *
		 * @param array $base
		 * @return array
		 */
		protected function helper_array2form_fields( $base )
		{
			$form_fields = array();
			$labels = array();

			if( is_array( $base ) )
			{
				foreach( $base as $key => $field )
				{
					$sanizited_id = trim( strtolower( $field['attr']['label'] ) );

					$labels[ $sanizited_id ] = empty( $labels[ $sanizited_id ] ) ? 1 : $labels[ $sanizited_id ] + 1;
					if( $labels[ $sanizited_id ] > 1 )
					{
						$sanizited_id = $sanizited_id . '_' . $labels[ $sanizited_id ];
					}

					$form_fields[ $sanizited_id ] = $field['attr'];
					if( ! empty( $field['content'] ) )
					{
						$form_fields[ $sanizited_id ]['content'] = ShortcodeHelper::avia_apply_autop( $field['content'] );
					}
				}
			}

			return $form_fields;
		}

	}
}
