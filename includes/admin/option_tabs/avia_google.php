<?php
/**
 * Google Services Tab
 * ===================
 *
 * @since 4.8.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;



$avia_elements[] = array(
			'slug'	        => 'google',
			'type'          => 'visual_group_start',
			'id'            => 'avia_google_analytics_group_start',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'          => 'google',
			'name'          => __( 'Google Analytics', 'avia_framework' ),
			'desc'          => '',
			'id'            => 'avia_google_analytics_heading',
			'type'          => 'heading',
			'std'           => '',
			'nodescription' => true
		);

$desc  = __( 'Enter your Google Analytics measurement ID (G-XXXXXXX) or your full tracking code.', 'avia_framework' ) . ' ';
$desc .= sprintf( __( 'To let visitors opt out, add %s to your privacy policy.', 'avia_framework' ), '[av_privacy_google_tracking]' );

$avia_elements[] =	array(
			'slug'  => 'google',
			'name'  => __( 'Google Measurement ID (Google Analytics Tracking Code)', 'avia_framework' ),
			'desc'  => $desc,
			'docu'	=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/google-analytics/#enable-google-analytics-from-the-theme-options'
							],
			'id'    => 'analytics',
			'type'	=> 'textarea',
			'std'	=> '',
			'class' => 'av_small_textarea',
		);

$avia_elements[] = array(
			'slug'          => 'google',
			'type'          => 'visual_group_end',
			'id'            => 'avia_google_analytics_group_ens',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'	        => 'google',
			'type'          => 'visual_group_start',
			'id'            => 'avia_google_maps_group_start',
			'nodescription' => true
		);


$google_link = 'https://console.developers.google.com/flows/enableapi?apiid=maps_backend,geocoding_backend,directions_backend,distance_matrix_backend,elevation_backend,places_backend&keyType=CLIENT_SIDE&reusekey=true';


$avia_elements[] = array(
			'slug'		=> 'google',
			'name'		=> __( 'Google Maps', 'avia_framework' ),
			'desc'		=> __( 'Google Maps needs an API key for your site.', 'avia_framework' ) . "<br><a href='{$google_link}' target='_blank' rel='noopener noreferrer'>" . __( 'Register an API Key', 'avia_framework' ) . '</a>',
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/google-map/#how-to-register-a-google-maps-api-key'
							],
			'id'		=> 'avia_gmaps_heading',
			'type'		=> 'heading',
			'std'		=> '',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'		=> 'google',
			'name'		=> __( 'Enable Google Maps On Your Site', 'avia_framework' ),
			'desc'		=> __( 'When disabled, no Google Maps code is loaded on your site.', 'avia_framework' ),
			'id'		=> 'gmap_enabled',
			'type'		=> 'select',
			'std'		=> 'disable_gmap',
			'no_first'	=> true,
			'subtype'	=> array(
								__( 'Disable Google Maps', 'avia_framework' )	=> 'disable_gmap',
								__( 'Use Google Maps', 'avia_framework' )		=> ''
							)
		);


$avia_elements[] = array(
			'slug'           => 'google',
			'name'           => __( 'Google Maps API Key', 'avia_framework' ),
			'desc'           => '',
			'id'             => 'gmap_api',
			'type'           => 'verification_field',
			'std'            => '',
			'required'       => array( 'gmap_enabled', '' ),
			'ajax'           => 'av_maps_api_check',
			'js_callback'    => 'av_maps_js_api_check',
			'class'          => 'av_full_description',
			'button-label'   => __( 'Check API Key', 'avia_framework' ),
			'button-relabel' => __( 'Check API Key', 'avia_framework' )
		);

$avia_elements[] = array(
			'slug'      => 'google',
			'name'      => 'Last verify state - hidden - used for internal use only',
			'desc'      => '',
			'id'        => 'gmap_verify_state',
			'type'      => 'hidden',
			'std'       => ''
		);

$avia_elements[] = array(
			'slug'      => 'google',
			'name'      => 'Last verified keys - hidden - used for internal use only',
			'desc'      => '',
			'id'        => 'gmap_verified_key',
			'type'      => 'hidden',
			'std'       => '',
		);

$avia_elements[] = array(
			'slug'          => 'google',
			'type'          => 'visual_group_end',
			'id'            => 'avia_google_maps_group_end',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'	        => 'google',
			'type'          => 'visual_group_start',
			'id'            => 'avia_google_recaptcha_group_start',
			'class'         => 'av-verify-button-container',
			'nodescription' => true
		);


$recaptcha_admin = 'https://www.google.com/recaptcha/admin';

$recaptcha_desc  = __( 'Protects Enfold contact forms from spam. You turn it on for each form in the Contact Form element.', 'avia_framework' ) . ' ';
$recaptcha_desc .= sprintf( __( 'You need <a href="%s" target="_blank" rel="noopener noreferrer">API keys</a> for your site.', 'avia_framework' ), $recaptcha_admin );
$recaptcha_v3 = __( 'Version 3 falls back to the Version 2 checkbox when it is unsure, so you need Version 2 keys too.', 'avia_framework' );
$recaptcha_v3_att = __( 'Version 3 monitors visitor behaviour on every page and collects user data.', 'avia_framework' );
$recaptcha_score = __( '1.0 is very likely a human, 0.0 very likely a bot. Google recommends 0.5. Below this score, visitors must tick the Version 2 checkbox.', 'avia_framework' );

$avia_elements[] = array(
			'slug'          => 'google',
			'name'          => __( 'Google ReCAPTCHA','avia_framework' ),
			'desc'          => $recaptcha_desc,
			'docu'			=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/contact-form/#activate-google-captcha'
							],
			'id'            => 'avia_recaptcha',
			'type'          => 'heading',
			'std'           => '',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'     => 'google',
			'name'     => __( 'Select If You Want To Use Google reCAPTCHA', 'avia_framework' ),
			'desc'     => $recaptcha_v3,
			'attention' => $recaptcha_v3_att,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/contact-form/#choosing-the-type-of-captcha'
							],
			'id'       => 'avia_recaptcha_version',
			'type'     => 'select',
			'no_first' => true,
			'std'      => '',
			'subtype'  => array(
								__( 'Disable reCAPTCHA', 'avia_framework' )     => '',
								__( 'reCAPTCHA Version 2', 'avia_framework' )   => 'avia_recaptcha_v2',
								__( 'reCAPTCHA Version 3 (also needs Version 2 keys)', 'avia_framework' )   => 'avia_recaptcha_v3',
							)
		);

$avia_elements[] = array(
			'slug'     => 'google',
			'name'     => __( 'Site Key Version 2', 'avia_framework' ),
			'id'       => 'avia_recaptcha_pkey_v2',
			'type'     => 'text',
			'std'      => '',
			'required' => array( 'avia_recaptcha_version', '{contains_array}avia_recaptcha_v2;avia_recaptcha_v3' ),
		);

$avia_elements[] = array(
			'slug'     => 'google',
			'name'     => __( 'Secret Key Version 2', 'avia_framework' ),
			'id'       => 'avia_recaptcha_skey_v2',
			'type'     => 'text',
			'std'      => '',
			'required' => array( 'avia_recaptcha_version', '{contains_array}avia_recaptcha_v2;avia_recaptcha_v3' ),
		);

$avia_elements[] = array(
			'slug'			=> 'google',
			'name'			=> '',
			'desc'			=> '',
			'id'			=> 'avia_recaptcha_key_verify_v2',
			'type'			=> 'verification_field',
			'std'			=> '',
			'required'		=> array( 'avia_recaptcha_version','{contains_array}avia_recaptcha_v2;avia_recaptcha_v3' ),
			'force_callback' => true,
			'input_ids'		=> array( 'avia_recaptcha_version', 'avia_recaptcha_pkey_v2', 'avia_recaptcha_skey_v2', 'avia_recaptcha_pkey_v3', 'avia_recaptcha_skey_v3' ),
			'ajax'			=> 'av_recaptcha_api_check',
			'js_callback'	=> 'av_recaptcha_js_api_check',
			'class'			=> 'av_full_description',
			'button-label'   => __( 'Check reCAPTCHA API Keys Version 2', 'avia_framework' ),
			'button-relabel' => __( 'Check reCAPTCHA API Keys Version 2', 'avia_framework' )
		);

$avia_elements[] = array(
			'slug'		=> 'google',
			'name'		=> __( 'Site Key Version 3', 'avia_framework' ),
			'id'		=> 'avia_recaptcha_pkey_v3',
			'type'		=> 'text',
			'std'		=> '',
			'required'	=> array( 'avia_recaptcha_version', 'avia_recaptcha_v3' ),
		);

$avia_elements[] = array(
			'slug'		=> 'google',
			'name'		=> __( 'Secret Key Version 3', 'avia_framework' ),
			'id'		=> 'avia_recaptcha_skey_v3',
			'type'		=> 'text',
			'std'		=> '',
			'required'	=> array( 'avia_recaptcha_version', 'avia_recaptcha_v3' ),
		);

$numbers = array();
for( $i = 0; $i <= 10; $i++ )
{
	$numbers[ number_format_i18n( $i / 10.0, 1 ) ] = (string) $i;
}

$avia_elements[] = array(
			'slug'     => 'google',
			'name'     => __( 'Select Score For Human', 'avia_framework' ),
			'desc'     => $recaptcha_score,
			'id'       => 'avia_recaptcha_score',
			'type'     => 'select',
			'std'      => '5',
			'no_first' => true,
			'required' => array( 'avia_recaptcha_version', 'avia_recaptcha_v3' ),
			'subtype'  => $numbers
		);

/**
 * @used_by				av_google_recaptcha
 * @since 4.6.2
 */
if( current_theme_supports( 'avia_recaptcha_show_legal_information' ) )
{
	$desc  = __( 'Show the Google badge or a text note below the submit button.', 'avia_framework' );
	$att1  = __( 'Google requires the badge or the text note when you use Version 3.', 'avia_framework' );

	$avia_elements[] = array(
				'slug'     => 'google',
				'name'     => __( 'Google Legal Information', 'avia_framework' ),
				'desc'     => $desc,
				'attention' => $att1,
				'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/contact-form/#display-default-google-captcha-badge'
							],
				'id'       => 'avia_recaptcha_badge',
				'type'     => 'select',
				'no_first' => true,
				'std'      => 'contact_only_message',
				'required' => array( 'avia_recaptcha_version', 'avia_recaptcha_v3' ),
				'subtype'  => array(
									__( 'Show default Google badge on all pages', 'avia_framework' )				=> '',
									__( 'Show a message string on contact form page instead', 'avia_framework' )	=> 'message',
									__( 'Show message string on contact form page only, hide badge on other pages', 'avia_framework' ) => 'contact_only_message',
									__( 'Hide badge and string completely on every page', 'avia_framework' )		=> 'hide'
								),
			);
}
else
{
	$desc = __( 'By default, a Google privacy note shows below your contact forms.', 'avia_framework' );

	$avia_elements[] =	array(
				'slug'		=> 'google',
				'name'		=> '',
				'desc'		=> $desc,
				'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/contact-form/#display-default-google-captcha-badge'
							],
				'id'		=> 'avia_recaptcha_legal_description',
				'type'		=> 'heading',
				'std'		=> '',
				'nodescription' => true
			);

	$avia_elements[] = array(
				'slug'      => 'google',
				'name'      => 'Google Legal Information - hidden - uses default value',
				'desc'      => '',
				'id'        => 'avia_recaptcha_badge',
				'type'      => 'hidden',
				'std'       => 'contact_only_message'
			);
}

$avia_elements[] = array(
			'slug'           => 'google',
			'name'           => '',
			'desc'           => '',
			'id'             => 'avia_recaptcha_key_verify_v3',
			'type'           => 'verification_field',
			'std'            => '',
			'required'       => array( 'avia_recaptcha_version', 'avia_recaptcha_v3' ),
			'force_callback' => true,
			'input_ids'		 => array( 'avia_recaptcha_version', 'avia_recaptcha_pkey_v2', 'avia_recaptcha_skey_v2', 'avia_recaptcha_pkey_v3', 'avia_recaptcha_skey_v3' ),
			'ajax'           => 'av_recaptcha_api_check',
			'js_callback'    => 'av_recaptcha_js_api_check',
			'class'          => 'av_full_description',
			'button-label'   => __( 'Check reCAPTCHA API Keys Version 3', 'avia_framework' ),
			'button-relabel' => __( 'Check reCAPTCHA API Keys Version 3', 'avia_framework' )
		);

$avia_elements[] = array(
			'slug'      => 'google',
			'name'      => 'Last verified keys - hidden - used for internal use only',
			'desc'      => '',
			'id'        => 'recaptcha_verified_keys_v2',
			'type'      => 'hidden',
			'std'       => ''
		);

$avia_elements[] = array(
			'slug'      => 'google',
			'name'      => 'Last verified keys - hidden - used for internal use only',
			'desc'      => '',
			'id'        => 'recaptcha_verified_keys_v3',
			'type'      => 'hidden',
			'std'       => ''
		);

$avia_elements[] = array(
			'slug'          => 'google',
			'type'          => 'visual_group_end',
			'id'            => 'avia_google_recaptcha_group_end',
			'nodescription' => true
		);

