<?php
/**
 * Import/Export/... Tab
 * =====================
 *
 * @since 4.8.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;



$warning = __( 'This overwrites your current settings and cannot be undone. Export them first, so you can go back.', 'avia_framework' );


if( is_child_theme() )
{
	$avia_elements[] = array(
				'slug'	=> 'upload',
				'name' 	=> __( 'Import Settings From Your Parent Theme', 'avia_framework' ),
				'desc' 	=> __( 'Copy the settings of your parent theme to this child theme.', 'avia_framework' ),
				'attention'	=> __( 'This overwrites your current child theme settings. Export them first, so you can go back.', 'avia_framework' ),
				'docu'		=> [
									'url'	=> 'https://kriesi.at/documentation/enfold/backup-theme-settings/#import-parent-theme-settings'
								],
				'id' 	=> 'parent_setting_import',
				'type' 	=> 'parent_setting_import'
			);
}

$desc  = __( 'Download a file with your theme settings, as a backup or to use on another site.', 'avia_framework' );
$att1  = __( 'Only admins can export. API keys and the Google Analytics code are left out, so enter them again after importing.', 'avia_framework' );

$avia_elements[] = array(
			'slug'	=> 'upload',
			'name' 	=> __( 'Export Theme Settings File', 'avia_framework' ),
			'desc' 	=> $desc,
			'attention'	=> $att1,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/backup-theme-settings/#what-the-settings-export-leaves-out'
							],
			'id' 	=> 'theme_settings_export',
			'type' 	=> 'theme_settings_export'
		);


$avia_elements[] = array(
			'slug'	=> 'upload',
			'name' 	=> __( 'Select Theme Options To Import', 'avia_framework' ),
			'desc' 	=> __( 'Check to import only some tabs of a settings file.', 'avia_framework' ),
			'docu'		=> [
							'url'	=> 'https://kriesi.at/documentation/enfold/backup-theme-settings/#import-theme-settings'
						],
			'id' 	=> 'upload_filter_checkbox',
			'type' 	=> 'checkbox',
			'std'	=> ''
		);

$avia_elements[] = array(
			'slug'		=> 'upload',
			'name'		=> __( 'Keep Quick CSS Content', 'avia_framework' ),
			'desc'		=> __( 'Keep your Quick CSS even if you import the tab that holds it.', 'avia_framework' ),
			'id'		=> 'upload_keep_quick_css',
			'type'		=> 'checkbox',
			'std'		=> '',
			'required'	=> array( 'upload_filter_checkbox', 'upload_filter_checkbox' ),
		);

$avia_elements[] = array(
			'slug'		=> 'upload',
			'name'		=> __( 'Select Theme Options Tabs For Import', 'avia_framework' ),
			'desc'		=> __( 'Leave empty to import all tabs.', 'avia_framework' ),
			'id'		=> 'upload_filter_tabs',
			'type'		=> 'select',
			'multiple'	=> '6',
			'std'		=> '',
			'no_first'	=> true,
			'subtype'	=> 'option_page_tabs',
			'required'	=> array( 'upload_filter_checkbox', 'upload_filter_checkbox' )
		);

$avia_elements[] = array(
			'slug'				=> 'upload',
			'name'				=> __( 'Import Theme Settings File', 'avia_framework' ),
			'desc'				=> __( 'Upload a settings file exported from Enfold.', 'avia_framework' ),
			'attention'			=> $warning,
			'id'				=> 'config_file_upload',
			'type'				=> 'file_upload',
			'capability_context'=> 'theme_settings',
			'std'				=> '',
			'title'				=> __( 'Upload Theme Settings File', 'avia_framework' ),
			'button'			=> __( 'Insert Settings File', 'avia_framework' ),
			'trigger'			=> 'av_config_file_insert',
			// 'fopen_check' 	=> 'true',
			'file_extension'	=> 'txt',
			'file_type'			=> 'text/plain'
		);

if( ! function_exists( 'avia_add_config_text_import_panel' ) )
{
	/**
	 * Adds the "Can't upload? Paste it manually" disclosure link and its (collapsed) textarea
	 * panel right inside the same avia_section as the "Import Theme Settings File" button, via the
	 * avf_file_upload_extra hook - keeping it there instead of a separate element means it inherits
	 * the section's own padding instead of sitting unstyled between sections.
	 *
	 * The panel itself (with its own description/textarea pair) is rendered here inside .avia_control,
	 * but this hook has no reach beyond that column, so it would only ever get half its row's width.
	 * avia_option_pages.js relocates it to a direct child of .avia_control_container on page load, so
	 * it gets the full row width to split 50/50 like any other option.
	 *
	 * @since 8.2
	 * @param string $output
	 * @param array $element
	 * @return string
	 */
	function avia_add_config_text_import_panel( $output, $element )
	{
		if( empty( $element['id'] ) || 'config_file_upload' !== $element['id'] )
		{
			return $output;
		}

		if( ! current_user_can( avia_file_upload_capability( 'theme_settings' ) ) )
		{
			return $output;
		}

		$output .= '<p class="avia_config_text_import_toggle_wrap">';
		$output .=		'<a href="#" class="avia_config_text_import_toggle" aria-expanded="false" aria-controls="avia_config_text_import_panel">';
		$output .=			__( 'Upload blocked? Paste the file contents instead', 'avia_framework' );
		$output .=		'</a>';
		$output .= '</p>';

		$output .= '<div id="avia_config_text_import_panel" class="avia_config_text_import_panel" style="display:none;">';
		$output .=		'<div class="avia_control_container">';
		$output .=			'<div class="avia_description">';
		$output .=				__( 'Some hosts block this upload. Open the exported file in a text editor, copy everything and paste it here.', 'avia_framework' );
		$output .=			'</div>';
		$output .=			'<div class="avia_control">';
		$output .=				'<textarea class="avia_config_text_import_field" rows="6" placeholder="' . esc_attr__( 'Paste the settings file contents here', 'avia_framework' ) . '"></textarea>';
		$output .=			'</div>';
		$output .=			'<div class="avia_clear"></div>';
		$output .=		'</div>';
		$output .=		'<span class="avia_style_wrap"><a href="#" class="avia_button avia_config_text_import_button">' . __( 'Import Pasted Settings', 'avia_framework' ) . '</a></span>';
		$output .=		'<span class="avia_loading avia_config_text_import_loading"></span>';
		$output .= '</div>';

		return $output;
	}

	add_filter( 'avf_file_upload_extra', 'avia_add_config_text_import_panel', 10, 2 );
}

if( ! current_theme_supports( 'avia_disable_reset_options' ) )
{
	$avia_elements[] = array(
				'slug'		=> 'upload',
				'name'		=> __( 'Theme Reset All Options Button', 'avia_framework' ),
				'desc'		=> __( 'Hide the reset button to prevent accidental resets.', 'avia_framework' ),
				'id'		=> 'reset_options_button',
				'type'		=> 'select',
				'std'		=> 'block_hide',
				'no_first'	=> true,
				'subtype'	=> array(
								__( 'Show the reset button', 'avia_framework' )			=> '',
								__( 'Hide and block the reset button', 'avia_framework' )	=> 'block_hide',
							)
			);

	$avia_elements[] = array(
				'slug'			=> 'upload',
				'type'			=> 'visual_group_start',
				'id'			=> 'avia_upload_reset_button_group_start',
				'nodescription'	=> true,
				'required'		=> array( 'reset_options_button', '' ),
			);

	$avia_elements[] = array(
				'slug'	=> 'upload',
				'name' 	=> __( 'Select Theme Options To Reset', 'avia_framework' ),
				'desc' 	=> __( 'Check to reset only some tabs.', 'avia_framework' ),
				'docu'		=> [
							'url'	=> 'https://kriesi.at/documentation/enfold/backup-theme-settings/#reset-selected-options-in-your-theme'
						],
				'id' 	=> 'reset_filter_checkbox',
				'type' 	=> 'checkbox',
				'std'	=> ''
			);

	$avia_elements[] = array(
				'slug'		=> 'upload',
				'name'		=> __( 'Keep Quick CSS Content', 'avia_framework' ),
				'desc'		=> __( 'Keep your Quick CSS even if you reset the tab that holds it.', 'avia_framework' ),
				'id'		=> 'reset_keep_quick_css',
				'type'		=> 'checkbox',
				'std'		=> '',
				'required'	=> array( 'reset_filter_checkbox', 'reset_filter_checkbox' ),
			);

	$avia_elements[] = array(
				'slug'		=> 'upload',
				'name'		=> __( 'Select Theme Options Tabs To Reset', 'avia_framework' ),
				'desc'		=> __( 'Leave empty to reset all tabs.', 'avia_framework' ),
				'id'		=> 'reset_filter_tabs',
				'type'		=> 'select',
				'multiple'	=> '6',
				'std'		=> '',
				'no_first'	=> true,
				'subtype'	=> 'option_page_tabs',
				'required'	=> array( 'reset_filter_checkbox', 'reset_filter_checkbox' ),
			);

	$avia_elements[] = array(
				'slug'		=> 'upload',
				'name'		=> __( 'Reset Selected Options', 'avia_framework' ),
				'desc'		=> __( 'Reset the selected options to their defaults.', 'avia_framework' ),
				'attention'	=> $warning,
				'id'		=> 'reset_selected_button',
				'type'		=> 'reset_selected_button',
				'required'	=> array( 'reset_filter_checkbox', 'reset_filter_checkbox' ),
			);

	$avia_elements[] = array(
				'slug'			=> 'upload',
				'type'			=> 'visual_group_end',
				'id'			=> 'avia_upload_reset_button_group_end',
				'nodescription'	=> true
		);

}

$avia_elements[] = array(
			'slug'	=> 'upload',
			'name' 	=> __( 'Export Layout Builder Templates', 'avia_framework' ),
			'desc' 	=> __( 'Download your saved Layout Builder templates to use on another site.', 'avia_framework' ),
			'id' 	=> 'alb_templates_export',
			'type' 	=> 'alb_templates_export'
		);

$avia_elements[] = array(
			'slug'				=> 'upload',
			'name'				=> __( 'Import Layout Builder Templates File', 'avia_framework' ),
			'desc'				=> __( 'Adds the templates to your existing ones. A template with a name you already use gets a number added.', 'avia_framework' ),
			'docu'				=> [
										'url'	=> 'https://kriesi.at/documentation/enfold/backup-theme-settings/#layout-builder-templates-export-and-import'
									],
			'id'				=> 'alb_templates_upload',
			'type'				=> 'file_upload',
			'capability_context'=> 'alb_templates',
			'std'				=> '',
			'title'				=> __( 'Upload Layout Builder Templates File', 'avia_framework' ),
			'button'			=> __( 'Insert Layout Builder Templates File', 'avia_framework' ),
			'trigger'			=> 'av_alb_templates_file_insert',
			// 'fopen_check' 	=> 'true',
			'file_extension'	=> 'txt',
			'file_type'			=> 'text/plain',
		);


$desc  = __( 'Upload SVG icon sets or Fontello icon fonts as zip files. Delete sets you do not use, so pages load faster.', 'avia_framework' );
$att1  = __( 'If you turn off the Entypo Fontello font, its icons are replaced with SVG icons. Check your layout afterwards.', 'avia_framework' );


$avia_elements[] = array(
			'slug'				=> 'upload',
			'name'				=> __( 'SVG Iconset and Iconfont Manager', 'avia_framework' ),
			'desc'				=> $desc,
			'attention'			=> $att1,
			'docu'				=> [
										'url'	=> 'https://kriesi.at/documentation/enfold/svg-icon-sets/#svg-iconset-and-iconfont-manager'
									],
			'id'				=> 'iconfont_upload',
			'type'				=> 'file_upload',
			'std'				=> '',
			'title'				=> __( 'Upload/Select SVG or Fontello Font Zip', 'avia_framework' ),
			'button'			=> __( 'Insert Zip File', 'avia_framework' ),
			'trigger'			=> 'av_fontello_zip_insert',
			// 'fopen_check' 	=> 'true',
			'file_extension'	=> 'zip', //used to check if user can upload this file type
			'file_type'			=> 'application/octet-stream, application/zip', //used for javascript gallery to display file types
		);

$desc  = __( 'Upload font zip files, for example from Google Fonts. Delete fonts you do not use, so pages load faster.', 'avia_framework' );

$avia_elements[] = array(
			'slug'				=> 'upload',
			'name'				=> __( 'Custom Type Fonts Manager', 'avia_framework' ),
			'desc'				=> $desc,
			'docu'				=> [
										'url'	=> 'https://kriesi.at/documentation/enfold/typography/#how-to-upload-custom-fonts'
									],
			'id'				=> 'typefont_upload',
			'type'				=> 'file_upload',
			'std'				=> '',
			'title'				=> __( 'Upload/Select Font Zip File', 'avia_framework' ),
			'button'			=> __( 'Insert Zip File', 'avia_framework' ),
			'trigger'			=> 'av_typefont_zip_insert',
			// 'fopen_check' 	=> 'true',
			'file_extension'	=> 'zip', //used to check if user can upload this file type
			'file_type'			=> 'application/octet-stream, application/zip', //used for javascript gallery to display file types
		);

