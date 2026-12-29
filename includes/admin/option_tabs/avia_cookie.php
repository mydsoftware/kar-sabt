<?php
/**
 * Privacy and Cookies Tab
 * =======================
 *
 * @author kriesi
 * @since 4.4
 * @since 4.8.2 in this file
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;



$avia_elements[] = array(
			'slug'          => 'cookie',
			'name'          => __( 'Privacy And Cookies','avia_framework' ),
			'desc'          => '',
			'id'            => 'avia_p_and_c',
			'type'          => 'heading',
			'std'           => '',
			'nodescription' => true
		);



//START TAB CONTAINER
$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_1',
			'nodescription'	=> true,
			'class'			=> 'avia_tab_container avia_set'
		);

// Start TAB
$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_2',
			'nodescription'	=> true,
			'class'			=> 'avia_tab avia_tab2',
			'name'			=> __( 'Privacy Policy', 'avia_framework' )
		);


$eu_msg  = __( 'If you have visitors from the EU, these options help you meet the GDPR.', 'avia_framework' ) . '<br />';
$eu_msg .= __( 'If you leave a message empty, this default text is used:', 'avia_framework' ) . '<br />';
$eu_msg .= '<p><strong>' . av_privacy_class::get_default_privacy_message() . '</strong></p>';

$avia_elements[] = array(
			'slug'		=> 'cookie',
			'name'		=> __( 'Privacy Policy','avia_framework' ),
			'desc'		=> $eu_msg,
			'id'		=> 'gdpr_overveiw',
			'type'		=> 'heading',
			'std'		=> '',
			'nodescription'	=> true
		);


$policy_page_wp = get_option( 'wp_page_for_privacy_policy' );

if( empty( $policy_page_wp ) )
{
	global $wp_version;

	//remove any beta tags from version string
	$clean_version = explode( '-', $wp_version );
	$clean_version = $clean_version[0];

	$notice_class = ' av-text-notice';
	$notice_msg = __( 'Set a privacy policy page to use these features:', 'avia_framework' ) . ' <a target="_blank" href="' . admin_url( 'privacy.php' ) . '">' . __( 'Set Privacy Policy', 'avia_framework' ) . '</a>';


	if(version_compare($clean_version, '4.9.6', '<' ))
	{
		$notice_class 	= ' av-text-notice av-notice-error';
		$notice_msg 	= __( 'These features need WordPress 4.9.6 or newer.', 'avia_framework' );
	}

	$avia_elements[] =	array(
				'slug'		=> 'cookie',
				'desc'		=> "<br><strong class='{$notice_class} av-prev-el-notice'>" . $notice_msg . '</strong>',
				'id'		=> 'privacy_activate',
				'type'		=> 'heading',
				'std'		=> '',
				'nodescription'	=> true
			);
}

else /******************************** PRIVACY PAGE ACTIVE *****************************************/
{

$desc = __( 'Shown below the form with a checkbox visitors must tick to send it. Leave empty to use the default text above.', 'avia_framework' );

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name' 	=> __( 'Append a privacy policy message to your comment form?', 'avia_framework' ),
			'desc' 	=> __( 'Check to add a consent checkbox for guests. They cannot comment without ticking it.', 'avia_framework' ),
			'id' 	=> 'privacy_message_commentform_active',
			'type' 	=> 'checkbox',
			'std'	=> false,
		);

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name' 	=> __( 'Message below comment form', 'avia_framework' ),
			'desc' 	=> $desc,
			'id' 	=> 'privacy_message',
			'type' 	=> 'textarea',
			'class' => 'av_small_textarea',
			'std' 	=> '',
			'required' => array( 'privacy_message_commentform_active', 'privacy_message_commentform_active' ),
		);

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name' 	=> __( 'Append a privacy policy message to Layout Builder contact forms?', 'avia_framework' ),
			'desc' 	=> __( 'Check to append a message to all of your contact forms.', 'avia_framework' ),
			'id' 	=> 'privacy_message_contactform_active',
			'type' 	=> 'checkbox',
			'std'	=> false,
		);

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name' 	=> __( 'Message below Layout Builder contact forms', 'avia_framework' ),
			'desc' 	=> $desc,
			'id' 	=> 'privacy_message_contact',
			'type' 	=> 'textarea',
			'class' => 'av_small_textarea',
			'std' 	=> '',
			'required' => array( 'privacy_message_contactform_active', 'privacy_message_contactform_active' ),
		);

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name' 	=> __( 'Append a privacy policy message to mailchimp contact forms?', 'avia_framework' ),
			'desc' 	=> __( 'Check to append a message to all of your mailchimp forms.', 'avia_framework' ),
			'id' 	=> 'privacy_message_mailchimp_active',
			'type' 	=> 'checkbox',
			'std'	=> false,
		);

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name' 	=> __( 'Message below mailchimp subscription forms', 'avia_framework' ),
			'desc' 	=> $desc,
			'id' 	=> 'privacy_message_mailchimp',
			'type' 	=> 'textarea',
			'class' => 'av_small_textarea',
			'std' 	=> '',
			'required' => array( 'privacy_message_mailchimp_active', 'privacy_message_mailchimp_active' ),
		);

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name' 	=> __( 'Append a privacy policy message to your login forms?', 'avia_framework' ),
			'desc' 	=> __( 'Check to append a message to the default login forms.', 'avia_framework' ),
			'id' 	=> 'privacy_message_login_active',
			'type' 	=> 'checkbox',
			'std'	=> false,
		);

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name' 	=> __( 'Message below login forms', 'avia_framework' ),
			'desc' 	=> $desc,
			'id' 	=> 'privacy_message_login',
			'type' 	=> 'textarea',
			'class' => 'av_small_textarea',
			'std' 	=> '',
			'required' => array( 'privacy_message_login_active', 'privacy_message_login_active' ),
		);

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name' 	=> __( 'Append a privacy policy message to your registration forms?', 'avia_framework' ),
			'desc' 	=> __( 'Check to append a message to the default registration forms.', 'avia_framework' ),
			'id' 	=> 'privacy_message_registration_active',
			'type' 	=> 'checkbox',
			'std'	=> false
		);

$avia_elements[] =	array(
			'slug'		=> 'cookie',
			'name'		=> __( 'Message below registration forms', 'avia_framework' ),
			'desc'		=> $desc,
			'id'		=> 'privacy_message_registration',
			'type'		=> 'textarea',
			'class'		=> 'av_small_textarea',
			'std'		=> '',
			'required'	=> array( 'privacy_message_registration_active', 'privacy_message_registration_active' ),
		);


// END TAB
$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_2',
			'nodescription' => true
		);

// Start TAB
$avia_elements[] = array(
			'slug'			=> 'cookie',
			'name'			=>	__( 'Privacy Shortcodes', 'avia_framework' ),
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_3',
			'nodescription' => true,
			'class'			=> 'avia_tab avia_tab2'
		);

$pp_id = get_option( 'wp_page_for_privacy_policy' );
$pp_url = admin_url( "post.php?post={$pp_id}&action=edit" );
$pp_title = get_the_title( $pp_id );

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name'	=> __( 'Shortcodes you can use in your Privacy Policy','avia_framework' ) . " - <a target='_blank' href='{$pp_url}'>({$pp_title})</a>",
			'desc'	=> __( 'Use these shortcodes in your privacy policy to let visitors change how your website behaves.', 'avia_framework' ) .
						'<ul>' .
						'<li><strong>[av_privacy_allow_cookies]</strong> - '	. __( 'Lets visitors refuse cookies and hide the message bar.', 'avia_framework' ) . '</li>' .
						'<li><strong>[av_privacy_accept_essential_cookies]</strong> - '	. __( 'Lets visitors refuse essential cookies too.', 'avia_framework' ) . '</li>' .
						'<li><strong>[av_privacy_google_tracking]</strong> - '	. __( 'Lets visitors turn off Google Analytics.', 'avia_framework' ) . '</li>' .
						'<li><strong>[av_privacy_google_webfonts]</strong> - '	. __( 'Lets visitors turn off Google Fonts.', 'avia_framework' ) . '</li>' .
						'<li><strong>[av_privacy_google_recaptcha]</strong> - '	. __( 'Lets visitors turn off Google reCAPTCHA.', 'avia_framework' ) . '</li>'.
						'<li><strong>[av_privacy_google_maps]</strong> - '		. __( 'Lets visitors turn off Google Maps.', 'avia_framework' ) . '</li>'.
						'<li><strong>[av_privacy_video_embeds]</strong> - '		. __( 'Lets visitors turn off embedded videos.', 'avia_framework' ) . '</li>' .
						'<li><strong>[av_privacy_custom_cookie cookie_name=""]</strong> - ' .__( 'Lets visitors refuse one of your additional custom cookies.', 'avia_framework' ) . '</li>' .
						'<li><strong>[av_privacy_link]</strong> - '				. __( 'Shows a link to your privacy policy page.', 'avia_framework' ) . '</li>' .
//						'<li><strong>[av_privacy_google_webfonts]</strong> - '. __( ' allows a user to disable the use of google webfonts', 'avia_framework' ) . '</li>' .
						'</ul><br>' .
						__( 'To change the default text, use [shortcode]Your text[/shortcode].', 'avia_framework' ) .
						 '<br /><br />' .
						'<ul>' .
						'<li><strong>[av_privacy_cookie_info id="" class=""]</strong> - ' . __( 'Lists the cookies currently stored for your site.', 'avia_framework' ) . '</li>' .
						'<li><strong>[av_privacy_accept_button wrapper_class="" id="" class=""]your button text[/av_privacy_accept_button]</strong> - ' . __( 'Button to accept cookies.', 'avia_framework' ) . '</li>' .
						'<li><strong>[av_privacy_accept_all_button wrapper_class="" id="" class=""]your button text[/av_privacy_accept_all_button]</strong> - ' . __( 'Button to accept all cookies and services.', 'avia_framework' ) . '</li>' .
						'<li><strong>[av_privacy_do_not_accept_button wrapper_class="" id="" class=""]your button text[/av_privacy_do_not_accept_button]</strong> - ' . __( 'Button to refuse cookies.', 'avia_framework' ) . '</li>' .
						'<li><strong>[av_privacy_modal_popup_button wrapper_class="" id="" class=""]your button text[/av_privacy_modal_popup_button]</strong> - ' . __( 'Button that opens the privacy popup. Needs cookie consent messages turned on.', 'avia_framework' ) . '</li>' .
						'</ul><br>',
			'docu'	=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/privacy-cookies/#shortcodes'
							],
			'id'	=> 'gdpr_shortcodes',
			'type'	=> 'heading',
			'std'	=> '',
			'nodescription'	=> true
		);

}


$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_3',
			'nodescription' => true
		);


// Start TAB
$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_4',
			'nodescription' => true,
			'class'			=> 'avia_tab avia_tab2',
			'name'			=>	__( 'Cookie Handling', 'avia_framework' )
		);


$cookie_desc  = __( 'EU law requires you to tell visitors that your site uses cookies. Use a message bar or a popup for this.', 'avia_framework' ) . ' ';
$cookie_desc .= __( 'You can also use the message bar for a one-time notice not related to cookies.', 'avia_framework' );

$cookie_att = __( 'If you use a caching plugin, clear its cache after changing these settings.', 'avia_framework' );

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name'	=> __( 'Cookie Handling and Cookie Consent Messages', 'avia_framework' ),
			'desc'	=> $cookie_desc,
			'attention'	=> $cookie_att,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/privacy-cookies/#cookie-handling-and-cookie-consent-messages'
							],
			'type'	=> 'heading',
			'id'	=> 'cookie_overlay_description',
//			'class'	=> 'avia_heading_boxed',
			'std'	=> '',
			'nodescription'	=> true
		);


/***************************************************************************************************/
/**
 * Cookie Consent section
 *
 * @author tinabillinger
 * @since 4.3
 * @since 4.5.7.2 extended by Günter
 */

$avia_elements[] = array(
			'slug'	=> 'cookie',
			'name'	=> __( 'Enable Cookie Consent Messages', 'avia_framework' ),
			'desc'	=> __( 'Needed for the message bar and the popup.', 'avia_framework' ),
			'id'	=> 'cookie_consent',
			'type'	=> 'select',
			'std'	=> '',
			'no_first'	=> true,
			'subtype'	=> array(
								__( 'Disable cookie consent messages', 'avia_framework' )		=> '',
								__( 'Enable cookie consent messages', 'avia_framework' )		=> 'cookie_consent'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'cookie',
			'name'		=> __( 'Default Cookie Behaviour', 'avia_framework' ),
			'desc'		=> __( 'How cookies and external services are handled for new visitors.', 'avia_framework' ),
			'attention'	=> __( 'You are responsible for meeting the privacy laws that apply to your site.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/privacy-cookies/#default-cookie-and-services-option-settings'
							],
			'id'		=> 'cookie_default_settings',
			'type'		=> 'select',
			'required'	=> array( 'cookie_consent', '{contains_array}cookie_consent;cookie__consent_no_bar' ),
			'std'		=> '',
			'no_first'	=> true,
			'subtype'	=> array(
								__( 'All accepted on first page load, visitors can opt out', 'avia_framework' )	=> '',
								__( 'Visitors must accept, all preselected', 'avia_framework' )				=> 'can_opt_out',
								__( 'Visitors must accept, only essential cookies preselected', 'avia_framework' )		=> 'needs_opt_in',
								__( 'Essential cookies accepted on first page load, visitors must opt in to the rest', 'avia_framework' )	=> 'essential_only',
							)
		);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_5',
			'nodescription'	=> true,
			'required'		=> array( 'cookie_consent', '{contains_array}cookie_consent;message_bar' ),
		);

$avia_elements[] = array(
			'slug'	=> 'cookie',
			'name'	=> __( 'Cookie Consent Message Bar', 'avia_framework' ),
			'desc'	=> __( 'Set the text and buttons for your cookie message bar. Editing the message or button labels shows the bar to visitors again.', 'avia_framework' ),
			'id'	=> 'consent_msg_bar_headline',
			'type'	=> 'heading',
//			'class'	=> 'avia_heading_boxed',
			'std'	=> '',
			'nodescription'	=> true
		);

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name' 	=> __( 'Message', 'avia_framework' ),
			'desc' 	=> __( 'Tell visitors that your site uses cookies.', 'avia_framework' ),
			'id' 	=> 'cookie_content',
			'type' 	=> 'textarea',
			'std'   => __( 'This site uses cookies. By continuing to browse the site, you are agreeing to our use of cookies.', 'avia_framework' )
		);


$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name'	=> __( 'Message Bar Position', 'avia_framework' ),
			'id'	=> 'cookie_position',
			'type'	=> 'select',
			'std'	=> 'bottom',
			'no_first'	=> true,
			'subtype'	=> array(
							__( 'Top', 'avia_framework' )					=> 'top',
							__( 'Bottom', 'avia_framework' )				=> 'bottom',
							__( 'Top Left Corner', 'avia_framework' )		=> 'top-left',
							__( 'Top Right Corner', 'avia_framework' )		=> 'top-right',
							__( 'Bottom Left Corner', 'avia_framework' )	=> 'bottom-left',
							__( 'Bottom Right Corner', 'avia_framework' )	=> 'bottom-right',
						)
				);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_6',
//			'class'			=> 'avia_boxed_visual_group',
			'nodescription'	=> true,
		);

$avia_elements[] = array(
			'slug'	=> 'cookie',
			'name'	=> __( 'Buttons', 'avia_framework' ),
			'desc'	=> __( 'Add, remove and edit items.', 'avia_framework' ),
			'type'	=> 'heading',
			'std'	=> '',
			'nodescription' => true
		);


$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_6',
			'nodescription'	=> true,
		);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_7',
//			'class'			=> 'avia_boxed_visual_group',
			'nodescription'	=> true,
		);

$avia_elements[] =	array(
			'slug'			=> 'cookie',
			'id' 			=> 'msg_bar_buttons',
			'type' 			=> 'group',
			'linktext' 		=> '+',
			'deletetext' 	=> '×',
			'blank' 		=> true,
			'nodescription' => true,
			'std'			=> array(
									array(
										'msg_bar_button_label'		=> __( 'Accept settings', 'avia_framework' ),
										'msg_bar_button_action'		=> '',
										'msg_bar_button_tooltip'	=> __( 'Allow to use cookies, you can modify used cookies in settings', 'avia_framework' )
										),
									array(
										'msg_bar_button_label'		=> __( 'Hide notification only', 'avia_framework' ),
										'msg_bar_button_action'		=> 'hide_notification',
										'msg_bar_button_tooltip'	=> __( 'Do not allow to use cookies - some functionality on our site might not work as expected.', 'avia_framework' )
										),
									array(
										'msg_bar_button_label'		=> __( 'Settings', 'avia_framework' ),
										'msg_bar_button_action'		=> 'info_modal',
										'msg_bar_button_tooltip'	=> __( 'Get more info about cookies and select which one you want to allow or not.', 'avia_framework' ),
										),
									),
			'subelements' 	=> array(
									array(
										'slug'	=> 'cookie',
										'name' 	=> __( 'Button Label', 'avia_framework' ),
										'desc' 	=> '',
										'id' 	=> 'msg_bar_button_label',
										'type' 	=> 'text',
										'class' => 'av_3columns av_col_1'
										),

									array(
										'slug'	=> 'cookie',
										'name' 	=> __( 'Button Action', 'avia_framework' ),
										'desc' 	=> '',
										'id' 	=> 'msg_bar_button_action',
										'type' 	=> 'select',
										'class' => 'av_3columns av_col_2',
										'no_first'	=> true,
										'subtype'	=> array(
												__( 'Accept settings and dismiss notification', 'avia_framework' )	=> '',
												__( 'Accept all cookies and services, dismiss notification', 'avia_framework' )	=> 'select_all',
												__( 'Do not accept and hide notification', 'avia_framework' )		=> 'hide_notification',
												__( 'Open info modal on privacy and cookies', 'avia_framework' )	=> 'info_modal',
												__( 'Link to another page', 'avia_framework' )						=> 'link',
											)
										),

									array(
										'slug'	=> 'cookie',
										'name' 	=> __( 'Button Link', 'avia_framework' ),
										'desc' 	=> '',
										'id' 	=> 'msg_bar_button_link',
										'type' 	=> 'text',
										'class' => 'av_3columns av_col_3',
										'required' => array( 'msg_bar_button_action', '{contains}link' )
										),

									array(
										'slug'	=> 'cookie',
										'name' 	=> __( 'Button Tooltip', 'avia_framework' ),
										'desc' 	=> __( 'Shown when visitors hover over the button.', 'avia_framework' ),
										'id' 	=> 'msg_bar_button_tooltip',
										'type' 	=> 'text',
										'class' => ''
										),
								)
						);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_7',
			'nodescription'	=> true,
	);



$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_5',
			'nodescription'	=> true,
			'required'		=> array( 'cookie_consent', '{contains_array}cookie_consent;message_bar' ),
	);


$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_8',
			'nodescription'	=> true,
			'required'		=> array( 'cookie_consent', '{contains_array}cookie_consent;cookie__consent_no_bar;message_bar' )
		);

$desc  = __( 'A popup that explains your privacy policy and lets visitors opt in or out of cookies and services.', 'avia_framework' );

$avia_elements[] = array(
			'slug'	=> 'cookie',
			'name'	=> __( 'Modal Popup Window', 'avia_framework' ),
			'desc'	=> $desc,
			'docu'	=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/privacy-cookies/#enable-cookie-consent-message-bar-or-modal-window'
							],
			'id'	=> 'modal_popup_window_headline',
			'type'	=> 'heading',
			'std'	=> '',
			'nodescription'	=> true
		);

$avia_elements[] = array(
			'slug'	=> 'cookie',
			'name'	=> __( 'Display Modal Popup Actions', 'avia_framework' ),
			'desc'	=> __( 'Choose how the cookie popup appears. Some laws require showing it on the first visit. Visitors who decline are asked again in each new tab or window.', 'avia_framework' ),
			'id'	=> 'modal_popup_window_action',
			'type'	=> 'select',
			'std'	=> '',
			'no_first'	=> true,
			'subtype'	=> array(
							__( 'Open with a button only', 'avia_framework' )		=> '',
							__( 'Open immediately on pageload', 'avia_framework' )	=> 'page_load',
						)
			);


$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_9',
//			'class'			=> 'avia_boxed_visual_group',
			'nodescription'	=> true,
		);


$avia_elements[] =	array(
			'slug'			=> 'cookie',
			'id' 			=> 'modal_popup_window_buttons',
			'type' 			=> 'group',
			'linktext' 		=> '+',
			'deletetext' 	=> '×',
			'blank' 		=> true,
			'nodescription' => true,
			'std'			=> array(
									array(
										'modal_popup_button_label'		=> __( 'Accept settings', 'avia_framework' ),
										'modal_popup_button_action'		=> '',
										'modal_popup_button_tooltip'	=> __( 'Allow to use cookies, you always can modify used cookies and services', 'avia_framework' )
										),
									array(
										'modal_popup_button_label'		=> __( 'Hide notification only', 'avia_framework' ),
										'modal_popup_button_action'		=> 'hide_notification',
										'modal_popup_button_tooltip'	=> __( 'Do not allow to use cookies or services - some functionality on our site might not work as expected.', 'avia_framework' )
										)
									),
			'subelements' 	=> array(

									array(
										'slug'	=> 'cookie',
										'name' 	=> __( 'Button Label', 'avia_framework' ),
										'desc' 	=> '',
										'id' 	=> 'modal_popup_button_label',
										'type' 	=> 'text',
										'std'	=> '',
										'class' => 'av_3columns av_col_1'
										),

									array(
										'slug'		=> 'cookie',
										'name'		=> __( 'Button Action', 'avia_framework' ),
										'desc'		=> '',
										'id'		=> 'modal_popup_button_action',
										'type'		=> 'select',
										'class'		=> 'av_3columns av_col_2',
										'no_first'	=> true,
										'std'		=> '',
										'subtype'	=> array(
														__( 'Accept settings and dismiss notification', 'avia_framework' )	=> '',
														__( 'Accept all cookies and services, dismiss notification', 'avia_framework' )	=> 'select_all',
														__( 'Do not accept and hide notification', 'avia_framework' )		=> 'hide_notification',
														__( 'Link to another page', 'avia_framework' )						=> 'link',
													)
										),

									array(
										'slug'		=> 'cookie',
										'name'		=> __( 'Button Link', 'avia_framework' ),
										'desc'		=> '',
										'id'		=> 'modal_popup_button_link',
										'type'		=> 'text',
										'std'		=> '',
										'class'		=> 'av_3columns av_col_3',
										'required'	=> array( 'modal_popup_button_action', '{contains}link' )
										),

									array(
										'slug'	=> 'cookie',
										'name' 	=> __( 'Button Tooltip', 'avia_framework' ),
										'desc' 	=> __( 'Shown when visitors hover over the button.', 'avia_framework' ),
										'id' 	=> 'modal_popup_button_tooltip',
										'type' 	=> 'text',
										'std'	=> '',
										'class' => ''
										),
								)
		);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_9',
			'nodescription'	=> true,
		);

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name'	=> __( 'Modal Window Custom Content', 'avia_framework' ),
			'desc'	=> __( 'Check to write your own popup content instead of the default.', 'avia_framework' ),
			'id'	=> 'cookie_info_custom_content',
			'type'	=> 'checkbox',
			'std'	=> false
		);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_10',
			'nodescription'	=> true,
			'required'		=> array( 'cookie_info_custom_content', 'cookie_info_custom_content' )
		);

$desc  = __( 'Write the tabs of your popup. Add the privacy shortcodes to give visitors on/off switches.', 'avia_framework' );
$att1  = sprintf( __( 'To let visitors refuse essential cookies and keep the message bar hidden on return visits, add both %1$s and %2$s.', 'avia_framework' ), '[av_privacy_allow_cookies]', '[av_privacy_accept_essential_cookies]' );


$avia_elements[] = array(
			'slug'	=> 'cookie',
			'name'	=> __( 'Modal Popup Window Content', 'avia_framework' ),
			'desc'	=> $desc,
			'attention'	=> $att1,
			'docu'	=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/privacy-cookies/#shortcodes'
							],
			'id'	=> 'modal_popup_window_content_headline',
			'type'	=> 'heading',
			'std'	=> '',
			'nodescription'	=> true
		);

$avia_elements[] = array(
			'slug'	=> 'cookie',
			'name' 	=> __( 'Main Heading', 'avia_framework' ),
			'desc' 	=> '',
			'id' 	=> 'cookie_info_content_heading',
			'type' 	=> 'text',
			'std'	=> 'Cookie and Privacy Settings'
		);


$contents = av_privacy_helper()->get_default_modal_popup_content( 'no_filter' );

$avia_elements[] =	array(
			'slug'			=> 'cookie',
			'id' 			=> 'cookie_info_content',
			'type' 			=> 'group',
			'linktext' 		=> '+',
			'deletetext' 	=> '×',
			'blank' 		=> true,
			'nodescription' => true,
			'std'			=> $contents,
			'subelements' 	=> array(
									array(
										'slug'	=> 'cookie',
										'name' 	=> __( 'Tab Label', 'avia_framework' ),
										'desc' 	=> '',
										'id' 	=> 'label',
										'type' 	=> 'text',
										'std'	=> '',
										'class' => 'av_2columns av_col_1'
									),
									array(
										'slug'	=> 'cookie',
										'name' 	=> __( 'Tab Content', 'avia_framework' ),
										'desc' 	=> '',
										'id' 	=> 'content',
										'type' 	=> 'textarea',
										'std'	=> '',
										'class' => 'av_2columns av_col_2'
									)
								)
		);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_10',
			'nodescription' => true,
			'required'		=> array( 'cookie_info_custom_content', 'cookie_info_custom_content' )
		);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_8',
			'nodescription'	=> true,
			'required'		=> array( 'cookie_consent', '{contains_array}cookie_consent;cookie__consent_no_bar;message_bar' )
		);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_11',
			'nodescription'	=> true,
			'required'		=> array( 'cookie_consent', '{contains_array}cookie_consent' )
		);


$avia_elements[] = array(
			'slug'	=> 'cookie',
			'name'	=> __( 'Advanced Options', 'avia_framework' ),
			'desc'	=> '',
			'id'	=> 'cookie_advanced_options_headline',
			'type'	=> 'heading',
			'std'	=> '',
//			'class' => 'avia_boxed_visual_group',
			'nodescription'	=> true
		);

$avia_elements[] =	array(
			'slug'	=> 'cookie',
			'name'	=> __( 'Show Advanced Options', 'avia_framework' ),
			'desc'	=> __( 'Extra options, for example to use the message bar for simple notices.', 'avia_framework' ),
			'id'	=> 'cookie_show_advanced_options',
			'type'	=> 'checkbox',
			'std'	=> false,
		);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_12',
			'nodescription' => true,
			'required'		=> array( 'cookie_show_advanced_options', '{contains_array}cookie_show_advanced_options' )
		);

$desc  = __( 'Use the message bar with cookie handling, or only for a one-time notice. The bar shows again when you change its text or buttons.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'cookie',
			'name'		=> __( 'Select Use Of The Message Bar', 'avia_framework' ),
			'desc'		=> $desc,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/privacy-cookies/#enable-cookie-consent-message-bar-or-modal-window'
							],
			'id'		=> 'cookie_message_bar_only',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'required'	=> array( 'cookie_show_advanced_options', '{contains_array}cookie_show_advanced_options' ),
			'subtype'	=> array(
								__( 'Display message bar and use cookie logic', 'avia_framework' )			=> '',
								__( 'Use as a simple message bar without cookie logic', 'avia_framework' )	=> 'cookie_message_bar_only bottom',
							)
		);

//
//if( current_theme_supports( 'avia_gdpr_permanent_hide_message_bar' ) )
//{
//	$avia_elements[] = array(
//				'slug'	=> 'cookie',
//				'name'	=> __( 'Hide Message Bar permanently', 'avia_framework' ),
//				'desc'	=> __( 'Select if you want to use the implemented cookie logic and allow visitors to opt in or opt out of cookies and services but only want to provide a custom settings page.', 'avia_framework' ),
//				'id'	=> 'cookie_consent_no_bar',
//				'type'	=> 'select',
//				'std'	=> '',
//				'no_first'	=> true,
//				'subtype'	=> array(
//									__( 'Display message bar', 'avia_framework' )		=> '',
//									__( 'Hide Message Bar permanently', 'avia_framework' )	=> 'cookie_consent_no_bar',
//								)
//			);
//
//	$requ_cookie_consent_no_bar = array( 'cookie_consent_no_bar', '' );
//}


$avia_elements[] = array(
			'slug'		=> 'cookie',
			'name'		=> __( 'Show Reopen Badge', 'avia_framework' ),
			'desc'		=> __( 'A small icon that lets visitors reopen the message bar.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/privacy-cookies/#cookie-badge'
							],
			'id'		=> 'cookie_consent_badge',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
//			'required'	=> array( 'cookie_consent_no_bar', '' ),
			'subtype'	=> array(
								__( 'Disable badge', 'avia_framework' )		=> '',
								__( 'Bottom Left Corner', 'avia_framework' )	=> 'left bottom',
								__( 'Bottom Right Corner', 'avia_framework' )	=> 'right bottom'
							)
		);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_14',
			'nodescription' => true,
			'required'		=> array( 'cookie_message_bar_only', '' )
		);

$desc  = __( 'Reload the page after visitors accept or refuse cookies. Usually only needed when you use external services.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'cookie',
			'name'		=> __( 'Auto Reload Page', 'avia_framework' ),
			'desc'		=> $desc,
			'id'		=> 'cookie_auto_reload',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'subtype'	=> array(
								__( 'No auto reload required', 'avia_framework' )								=> '',
								__( 'Auto reload on &quot;Accept Settings ...&quot; only', 'avia_framework' )	=> 'reload_accept',
								__( 'Auto reload on &quot;Do not accept ...&quot; only', 'avia_framework' )		=> 'reload_no_accept',
								__( 'Auto reload on both buttons', 'avia_framework' )							=> 'reload_both'
							)
		);

$avia_elements[] = array(
			'slug'	=> 'cookie',
			'name' 	=> __( 'Refuse Cookie Warning', 'avia_framework' ),
			'desc' 	=> __( 'Alert shown when visitors refuse cookies. Mention that the bar shows again in each new tab or window. Leave empty for no alert.', 'avia_framework' ),
			'id' 	=> 'cookie_refuse_button_alert',
			'type' 	=> 'textarea',
			'std'   => __( 'When refusing all cookies this site might not be able to work as expected. Please check our settings page and opt out for cookies or functions you do not want to use and accept cookies. You will be shown this message every time you open a new window or a new tab.\n\nAre you sure you want to continue?', 'avia_framework' )
		);


$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_cookie_group_start_15',
			'nodescription'	=> true,
		);



$desc  = __( 'Add cookies set by plugins so visitors can refuse them. Enter the exact name and path shown in your browser developer tools.', 'avia_framework' ) . ' ';
$desc .= sprintf( __( 'Add a switch for a cookie with %s.', 'avia_framework' ), '<strong>[av_privacy_custom_cookie cookie_name=""]</strong>' );
$att1  = __( 'Only cookies of your own domain can be removed, and browsers may still prevent this.', 'avia_framework' );

$avia_elements[] = array(
			'slug'	=> 'cookie',
			'name'	=> __( 'Additional Custom Cookies', 'avia_framework' ),
			'desc'	=> $desc,
			'attention'	=> $att1,
			'docu'	=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/privacy-cookies/#additional-custom-cookies'
							],
			'id'	=> 'cookie_custom_cookies_headline',
			'type'	=> 'heading',
			'std'	=> '',
			'nodescription'	=> true
		);

$avia_elements[] =	array(
			'slug'			=> 'cookie',
			'id'			=> 'custom_cookies',
			'type'			=> 'group',
			'linktext'		=> '+',
			'deletetext'	=> '×',
			'blank'			=> true,
			'nodescription'	=> true,
			'std'			=> array(
									array(
										'cookie_name'			=> '',
										'cookie_path'			=> '',
										'cookie_content'		=> '',
										'cookie_info_desc'		=> '',
										'cookie_compare_action'	=> ''
									)
								),
			'subelements'	=> array(
									array(
										'slug'	=> 'cookie',
										'name' 	=> __( 'Cookie Name', 'avia_framework' ),
										'desc' 	=> '',
										'id' 	=> 'cookie_name',
										'type' 	=> 'text',
										'std'	=> '',
										'class' => 'av_2columns av_col_1'
										),
									array(
										'slug'	=> 'cookie',
										'name' 	=> __( 'Cookie Path', 'avia_framework' ),
										'desc' 	=> '',
										'id' 	=> 'cookie_path',
										'type' 	=> 'text',
										'std'	=> '',
										'class' => 'av_2columns av_col_2'
										),
									array(
										'slug'	=> 'cookie',
										'name' 	=> __( 'Description For Toggle', 'avia_framework' ),
										'desc' 	=> '',
										'id' 	=> 'cookie_content',
										'type' 	=> 'text',
										'std'	=> '',
										'class' => 'av_2columns av_col_1'
										),
									array(
										'slug'	=> 'cookie',
										'name' 	=> __( 'Description For Cookie Info List', 'avia_framework' ),
										'desc' 	=> '',
										'id' 	=> 'cookie_info_desc',
										'type' 	=> 'text',
										'std'	=> '',
										'class' => 'av_2columns av_col_2'
										),
									array(
										'slug'	=> 'cookie',
										'name'	=> __( 'Compare Action', 'avia_framework' ),
										'desc'	=> __( 'How the cookie name is matched. Use "Contains" with care: it removes every cookie that includes the name.', 'avia_framework' ),
										'id'	=> 'cookie_compare_action',
										'type'	=> 'select',
										'std'	=> '',
										'no_first'	=> true,
										'subtype'	=> array(
														__( 'Exact match', 'avia_framework' )			=> '',
														__( 'Starts with', 'avia_framework' )	=> 'starts_with',
														__( 'Contains', 'avia_framework' )		=> 'contains'
													)
										)
								)
		);


$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_15',
			'nodescription'	=> true,
		);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_14',
			'nodescription' => true,
			'required'		=> array( 'cookie_message_bar_only', '' )
		);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_12',
			'nodescription'	=> true,
			'required'		=> array( 'cookie_show_advanced_options', '{contains_array}cookie_show_advanced_options' )
		);

$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_11',
			'nodescription'	=> true,
			'required'		=> array( 'cookie_consent', '{contains_array}cookie_consent' )
		);

/**
 * Kept outside of every conditional group above (e.g. the cookie consent message bar options) so it
 * always renders at the bottom of this tab, instead of being pushed around by sections that only
 * show up once a visitor-facing cookie feature above it is enabled.
 */
$avia_elements[] = array(
			'slug'		=> 'cookie',
			'name'		=> __( 'Use Privacy-Enhanced Video URLs', 'avia_framework' ),
			'desc'		=> __( 'Check to load YouTube and Vimeo videos in their privacy mode, so fewer cookies are set before a video plays.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/privacy-cookies/#privacyenhanced-video-urls'
							],
			'id'		=> 'privacy_enhanced_video',
			'type'		=> 'checkbox',
			'std'		=> ''
		);


//END TAB
$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_4',
			'nodescription' => true
		);

//END TAB CONTAINER
$avia_elements[] = array(
			'slug'			=> 'cookie',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_cookie_group_end_1',
			'nodescription' => true
		);
