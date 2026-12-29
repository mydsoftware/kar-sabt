<?php
/**
 * Performance Tab
 * ===============
 *
 * @since 4.8.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;



$avia_elements[] = array(
			'slug'			=> 'performance',
			'name'			=> __( 'Website Performance And Optimization', 'avia_framework' ),
			'desc'			=> __( 'Settings that help your site load faster.', 'avia_framework' ) . '<br>',
			'id'			=> 'performance_header',
			'type'			=> 'heading',
			'std'			=> '',
			'nodescription' => true
		);



$avia_elements[] = array(
			'slug'			=> 'performance',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_performance_compression_start',
			'class'			=> 'avia_tab_container avia_set',
			'nodescription'	=> true
		);

$desc  = __( 'Load smaller CSS and JavaScript files to speed up your site.', 'avia_framework' );
$att1  = __( 'Merging can cause problems on some servers and while you are still editing CSS or scripts.', 'avia_framework' );

// $desc .= '<strong>' . __( 'Starting with Enfold 5.2:', 'avia_framework' ) . ' </strong>';
// $desc .= __( 'Minified versions of all theme css and js files have been added which are also used when you choose file merging. If you make changes to a core theme files and cannot provide a correct minimized file and use merging please delete the .min file and we will minify the original file for you on the fly.', 'avia_framework' );

$avia_elements[] = array(
			'slug'			=> 'performance',
			'name'			=> __( 'File Compression', 'avia_framework' ),
			'desc'			=> $desc,
			'attention'		=> $att1,
			'docu'			=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/optimization/#css-and-js-merging'
							],
			'id'			=> 'performance_header_file_compression',
			'type'			=> 'heading',
			'std'			=> '',
			'nodescription'	=> true
		);



$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'CSS File Compression And Merging', 'avia_framework' ),
			'desc'		=> __( 'Minified files are the best choice for most sites.', 'avia_framework' ),
			'id'		=> 'merge_css',
			'type'		=> 'select',
			'std'		=> 'minified_only',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Original files (not minified)', 'avia_framework' )								=> 'none',
								__( 'Minified files (recommended)', 'avia_framework' )								=> 'minified_only',
								__( 'Merge and compress all files', 'avia_framework' )								=> 'avia',
//								__( 'Compress advanced template builder CSS files (level 1)', 'avia_framework' )	=> 'avia-module',
//								__( 'Compress all theme and plugin CSS files (level 3)', 'avia_framework' )			=> 'all'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Javascript File Compression And Merging', 'avia_framework' ),
			'desc'		=> __( 'Minified files are the best choice for most sites.', 'avia_framework' ),
			'id'		=> 'merge_js',
			'type'		=> 'select',
			'std'		=> 'minified_only',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Original files (not minified)', 'avia_framework' )								=> 'none',
								__( 'Minified files (recommended)', 'avia_framework' )								=> 'minified_only',
								__( 'Merge and compress all files', 'avia_framework' )								=> 'avia',
//								__( 'Compress advanced template builder javascript files (level 1)', 'avia_framework' )	=> 'avia-module',
//								__( 'Compress all theme and plugin files (level 3)', 'avia_framework' )					=> 'all'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Show Advanced Options', 'avia_framework' ),
			'desc'		=> __( 'Extra options to fix problems with file merging and loading.', 'avia_framework' ),
			'id'		=> 'merge_show_advanced',
			'type'		=> 'checkbox',
			'std'		=> false,
			'globalcss'	=> true
		);

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Old Browser Support', 'avia_framework' ),
			'desc'		=> __( 'Load extra CSS rules that only older browsers need. Leave this off for modern sites.', 'avia_framework' ),
			'id'		=> 'old_browser_support',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'required'	=> array( 'merge_show_advanced', '{contains_array}merge_show_advanced' ),
			'globalcss'	=> true,
			'subtype'	=> array(
									__( 'Only modern browsers', 'avia_framework' )	=> '',
									__( 'Support old browsers', 'avia_framework' )	=> 'old_browser_support',
								)
		);

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'SSL Check For Merged Files', 'avia_framework' ),
			'desc'		=> __( 'Skip the SSL check if merged files are not created, for example with a self-signed certificate.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/optimization/#ssl-check-for-merged-files'
							],
			'id'		=> 'merge_disable_ssl',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'required'	=> array( 'merge_show_advanced', '{contains_array}merge_show_advanced' ),
			'globalcss'	=> true,
			'subtype'	=> array(
									__( 'Check SSL (default)', 'avia_framework' )		=> '',
									__( 'Skip SSL check', 'avia_framework' )			=> 'disable_ssl',
								)
		);

$desc  = __( 'Adds a timestamp to merged files so visitors always get your latest changes.', 'avia_framework' );
$att1  = __( 'Change this only if the folder wp-content/uploads/dynamic_avia keeps filling up with new files.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Unique Timestamps For Merged Files', 'avia_framework' ),
			'desc'		=> $desc,
			'attention'	=> $att1,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/optimization/#unique-timestamps-for-merged-files'
							],
			'id'		=> 'merge_disable_unique_timestamp',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'required'	=> array( 'merge_show_advanced', '{contains_array}merge_show_advanced' ),
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Add timestamps (default)', 'avia_framework' )			=> '',
								__( 'No timestamps', 'avia_framework' )					=> 'disable_unique_timestamp',
								__( 'Add timestamps and fix cache bug', 'avia_framework' )	=> 'fix_wp_bug',
								__( 'No timestamps and fix cache bug', 'avia_framework' )	=> 'disable_unique_timestamp fix_wp_bug'

							)
		);

$desc  = __( 'Removes version numbers from file links. Speed test tools sometimes suggest this.', 'avia_framework' );
$att1  = __( 'After a theme update, visitors may see a broken layout until their browser cache clears.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Remove Query String From Static Resources', 'avia_framework' ),
			'desc'		=> $desc,
			'attention'	=> $att1,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/optimization/#remove-query-strings-from-static-resources'
							],
			'id'		=> 'remove_query_string_from_resources',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'required'	=> array( 'merge_show_advanced', '{contains_array}merge_show_advanced' ),
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Leave query strings', 'avia_framework' )	=> '',
								__( 'Remove query strings', 'avia_framework' )	=> 'remove_query_string_from_resources',
							)
		);

$desc  = __( 'Load your uploaded fonts from a CDN instead of your own server.', 'avia_framework' );
$att1  = __( 'With a CDN you must add the font rules to your site yourself.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Custom Font Loading Source', 'avia_framework' ),
			'desc'		=> $desc,
			'attention'	=> $att1,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/optimization/#custom-font-loading-and-display'
							],
			'id'		=> 'custom_font_source',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'required'	=> array( 'merge_show_advanced', '{contains_array}merge_show_advanced' ),
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Load from local server', 'avia_framework' )	=> '',
								__( 'Load from CDN server', 'avia_framework' )		=> 'cdn'
							)
		);


$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Custom Font Display Behaviour', 'avia_framework' ),
			'desc'		=> __( 'How text and icons show while your uploaded fonts are loading.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/optimization/#custom-font-loading-and-display'
							],

			'id'		=> 'custom_font_display',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'required'	=> array( 'merge_show_advanced', '{contains_array}merge_show_advanced' ),
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'auto (= default)', 'avia_framework' )	=> '',
								__( 'block', 'avia_framework' )				=> 'block',
								__( 'swap', 'avia_framework' )				=> 'swap',
								__( 'fallback', 'avia_framework' )			=> 'fallback',
								__( 'optional', 'avia_framework' )			=> 'optional'
							)
		);

$avia_elements[] = array(
			'slug'			=> 'performance',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_performance_compression_end',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'			=> 'performance',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_performance_disable_elements_start',
			'nodescription'	=> true
		);


$avia_elements[] = array(
			'slug'			=> 'performance',
			'name'			=> __( 'Disable Template Builder Elements', 'avia_framework' ),
			'desc'			=> __( 'Turn off any elements you do not use to load less CSS and JavaScript on your site.', 'avia_framework' ) . '<br>',
			'id'			=> 'performance_header_disable_alb_elemets',
			'type'			=> 'heading',
			'std'			=> '',
			'nodescription'	=> true
		);

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Disabling Of Template Builder Elements', 'avia_framework' ),
			'desc'		=> __( 'By default, only the elements used on your pages are loaded. Change this only if you run into trouble.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/optimization/#loading-of-layout-builder-elements'
							],
			'id'		=> 'disable_alb_elements',
			'type'		=> 'select',
			'std'		=> 'auto',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Always load all elements', 'avia_framework' ) => 'load_all',
								__( 'Load only used elements (recommended)', 'avia_framework' ) => 'auto',
								__( 'Manually manage loaded elements', 'avia_framework' ) => 'manually',
							)
		);


$avia_elements[] = array(
			'slug'			=> 'performance',
			'id'			=> 'alb_disabled',
			'type'			=> 'template_builder_element_loader',
			'std'			=> '',
			'required'		=> array( 'disable_alb_elements', 'manually' ),
			'nodescription'	=> true,
		);

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Scan Widgets For Theme Shortcodes', 'avia_framework' ),
			'desc'		=> __( 'Turn on only if you use theme shortcodes in widgets but not in pages or posts.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/optimization/#loading-of-layout-builder-elements'
							],
			'id'		=> 'scan_widgets_for_alb_elements',
			'type'		=> 'select',
			'std'		=> '',
			'required'	=> array( 'disable_alb_elements', 'auto' ),
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Do not scan widgets', 'avia_framework' )	=> '',
								__( 'Scan widgets', 'avia_framework' )			=> 'scan_widgets'
							)
		);


$avia_elements[] = array(
			'slug'			=> 'performance',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_performance_disable_elements_end',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'			=> 'performance',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_performance_disable_features_start',
			'nodescription'	=> true
		);


$avia_elements[] = array(
			'slug'			=> 'performance',
			'name'			=> __( 'Disable Features', 'avia_framework' ),
			'desc'			=> __( 'Turn off features your site does not use.', 'avia_framework' ) . '<br>',
			'id'			=> 'performance_header_2' ,
			'type'			=> 'heading',
			'std'			=> '',
			'nodescription' => true
		);


$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Self-Hosted Video And Audio Player', 'avia_framework' ),
			'desc'		=> __( 'Loads the player only on pages that need it. Some plugins need it on every page.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/optimization/#disable-features'
							],
			'id'		=> 'disable_mediaelement',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Load only when needed (recommended)', 'avia_framework' )		=> '',
								__( 'Turn off the player', 'avia_framework' )						=> 'disable_mediaelement',
								__( 'Always load (WordPress default)', 'avia_framework' )			=> 'force_mediaelement',
							)
		);


$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Disable Mobile CSS Animations', 'avia_framework' ),
			'desc'		=> __( 'On phones and tablets, turn off parallax backgrounds and show animated elements right away.', 'avia_framework' ),
			'id'		=> 'disable_mobile_css_animations',
			'type'		=> 'checkbox',
			'std'		=> '',
			'globalcss'	=> true
		 );


$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Disable External Video Features', 'avia_framework' ),
			'desc'		=> __( 'Check if your site does not use YouTube or Vimeo videos.', 'avia_framework' ),
			'id'		=> 'disable_video',
			'type'		=> 'checkbox',
			'std'		=> '',
			'globalcss'	=> true
		 );


$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Disable The Blog', 'avia_framework' ),
			'desc'		=> __( 'Check if your site has no blog.', 'avia_framework' ),
			'attention'	=> __( 'This also removes the Blog and Comments elements and the default category pages, which some plugins rely on.', 'avia_framework' ),
			'id'		=> 'disable_blog',
			'type'		=> 'checkbox',
			'std'		=> '',
			'globalcss'	=> true
		);



$avia_elements[] = array(
			'slug'			=> 'performance',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_performance_disable_features_end',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'			=> 'performance',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_performance_disable_wp_defaults_start',
			'nodescription'	=> true
		);



$avia_elements[] = array(
			'slug'			=> 'performance',
			'name'			=> __( 'Change WordPress Defaults', 'avia_framework' ),
			'desc'			=> __( 'Turn off WordPress scripts and styles most sites do not need.', 'avia_framework' ) . '<br>',
			'id'			=> 'performance_header_wp_defaults',
			'type'			=> 'heading',
			'std'			=> '',
			'nodescription'	=> true
		);

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Disable Emoji/Smiley Support', 'avia_framework' ),
			'desc'		=> __( 'Stops WordPress loading its emoji script. Modern browsers still show emojis.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/optimization/#wordpress-defaults'
							],
			'id'		=> 'disable_emoji',
			'type'		=> 'checkbox',
			'std'		=> '',
			'globalcss'	=> true
		);

if( avia_count_active_plugins() > 0 )
{
	$avia_elements[] = array(
				'slug'		=> 'performance',
				'name'		=> __( 'Disable jQuery Migrate', 'avia_framework' ),
				'desc'		=> __( 'Removes an old jQuery compatibility script. Check first that your plugins do not need it.', 'avia_framework' ),
				'id'		=> 'disable_jq_migrate',
				'type'		=> 'checkbox',
				'std'		=> '',
				'globalcss'	=> true
			);

	$avia_elements[] = array(
				'slug'		=> 'performance',
				'name'		=> __( 'Load jQuery In Your Footer', 'avia_framework' ),
				'desc'		=> __( 'Load jQuery in the footer to speed up rendering. May conflict with some plugins.', 'avia_framework' ),
				'id'		=> 'jquery_in_footer',
				'type'		=> 'checkbox',
				'std'		=> '',
				'globalcss'	=> true
			);
}

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Load Google Fonts In Footer', 'avia_framework' ),
			'desc'		=> __( 'Pages show faster, but text may flicker briefly while fonts load.', 'avia_framework' ),
			'id'		=> 'gfonts_in_footer',
			'type'		=> 'checkbox',
			'std'		=> '',
			'globalcss'	=> true
		);

$avia_elements[] = array(
			'slug'			=> 'performance',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_performance_disable_wp_defaults_end',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'			=> 'performance',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_performance_disable_responsive_img_start',
			'nodescription'	=> true
		);


$avia_elements[] = array(
			'slug'			=> 'performance',
			'name'			=> __( 'Responsive Images And Lazy Loading', 'avia_framework' ),
//			'desc'			=> __( 'Responsive images are supported using the logic provided by WP.', 'avia_framework' ) . '<br />',
			'id'			=> 'performance_header_4',
			'type'			=> 'heading',
			'nodescription' => true
		);

$desc  = __( 'Load images only when visitors scroll to them.', 'avia_framework' );
$att1  = __( 'Turning this off overrides the lazy loading setting of every element.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Lazy Loading', 'avia_framework' ),
			'desc'		=> $desc,
			'attention'	=> $att1,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/image/#lazy-loading-of-images'
							],
			'id'		=> 'lazy_loading',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Enable lazy loading', 'avia_framework' )	=> '',
								__( 'Disable lazy loading', 'avia_framework' )	=> 'no_lazy_loading_all',
							)
		);

$desc  = __( 'Serve smaller image files to smaller screens.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Responsive Images', 'avia_framework' ),
			'desc'		=> $desc,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/image/#responsive-images'
							],
			'id'		=> 'responsive_images',
			'type'		=> 'checkbox',
			'std'		=> 'responsive_images',
			'globalcss'	=> true
		);


$desc  = __( 'Also serve smaller image files in the lightbox.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Responsive Images For Lightbox', 'avia_framework' ),
			'desc'		=> $desc,
			'id'		=> 'responsive_images_lightbox',
			'type'		=> 'checkbox',
			'std'		=> '',
			'required'	=> array( 'responsive_images', 'responsive_images' ),
			'globalcss'	=> true
		);


$avia_elements[] = array(
			'slug'			=> 'performance',
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_performance_images_thumbs_start',
			'class'			=> 'visual-set-no-top-border',
			'nodescription' => true,
			'required'		=> array( 'responsive_images', '{contains_array}responsive_images' )
		);

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Image Thumbnails Info', 'avia_framework' ),
			'desc'		=> __( 'Show all image sizes your site creates, grouped by shape.', 'avia_framework' ),
			'id'		=> 'responsive_images_thumbs',
			'type'		=> 'checkbox',
			'std'		=> false
		);

$desc  = __( 'Need more image sizes? A plugin can add them.', 'avia_framework' );

$avia_elements[] = array(
			'slug'			=> 'performance',
			'name'			=> __( 'Responsive Images Thumbnails Overview:', 'avia_framework' ),
			'desc'			=> $desc,
			'docu'			=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/image/#responsive-images'
							],
			'id'			=> 'performance_header_responsive_img',
			'type'			=> 'heading',
			'nodescription'	=> true,
			'required'		=> array( 'responsive_images_thumbs', '{contains_array}responsive_images_thumbs' )
		);

$avia_elements[] = array(
			'slug'			=> 'performance',
			'type'			=> 'responsive_images_overview',
			'id'			=> 'responsive_images_overview',
			'nodescription'	=> true,
			'required'		=> array( 'responsive_images_thumbs', '{contains_array}responsive_images_thumbs' )
		);

$avia_elements[] = array(
			'slug'			=> 'performance',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_performance_images_thumbs_end',
			'nodescription'	=> true
		);


$avia_elements[] = array(
			'slug'			=> 'performance',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_performance_disable_responsive_img_end',
			'nodescription'	=> true
		);


$avia_elements[] = array(
			'slug'			=> 'performance',
			'name'			=> __( 'Image Optimization', 'avia_framework' ),
			'desc'			=> __( 'An image optimization plugin makes your images smaller. If yours is not detected, ignore this.', 'avia_framework' ),
			'id'			=> 'image_optimisation_check',
			'type'			=> 'plugin_check',
			'nodescription'	=> true,

			'no_found'		=> __( 'No image optimization plugin found. We recommend one of these:', 'avia_framework' ),
			'found'			=> __( 'Image optimization plugin found. Nothing left to do.', 'avia_framework' ),
			'too_many'		=> __( 'Several image optimization plugins are active. Use only one.', 'avia_framework' ),

			'plugins' => array(
							'Optimus - WordPress Image Optimizer' => array(
											'download'	=> 'optimus',
											'file'		=> 'optimus/optimus.php',
											'desc'		=> '<ul>
																<li>استفاده آسان با گزینه‌های اندک</li>
																<li>کاهش خوب حجم با حفظ کیفیت ظاهری تصاویر</li>
																<li>امتیازهای بسیار خوب Google PageSpeed</li>
																<li>نسخه رایگان از قبل خوب کار می‌کند، نسخه پریمیوم حتی بهتر و نسبتاً ارزان است</li>
															</ul>'
										),


							'ShortPixel Image Optimizer' => array(
											'pic'	=> 'gif',
											'download'	=> 'shortpixel-image-optimiser',
											'file'		=> 'shortpixel-image-optimiser/wp-shortpixel.php',
											'desc'		=> '<ul>
																<li>تنظیم دقیق به دلیل گزینه‌های بیشتر امکان‌پذیر است</li>
																<li>اگر کیفیت تصویر اهمیت ندارد، اجازه می‌دهد حجم فایل را به‌شدت کاهش دهید</li>
																<li>امتیازهای خوب Google PageSpeed</li>
																<li>نسخه رایگان برای بیشتر سایت‌های کوچک‌تر کافی خواهد بود.</li>
															</ul>'
										),

							'WP Smush - Image Optimization' => array(
											'download'	=> 'resmushit-image-optimizer',
											'file'		=> 'wp-smushit/wp-smush.php'
										),
							'Imagify Image Optimizer' => array(
											'download'	=> 'imagify',
											'file'		=> 'imagify/imagify.php'
										),
							'Compress JPEG & PNG images (TinyPNG)' => array(
											'download'	=> 'tiny-compress-images',
											'file'		=> 'tiny-compress-images/tiny-compress-images.php'
										),
							'Kraken.io Image Optimizer' => array(
											'download'	=> 'kraken-image-optimizer',
											'file'		=> 'kraken-image-optimizer/kraken.php'
										),
							'EWWW Image Optimizer' => array(
											'download'	=> 'ewww-image-optimizer',
											'file'		=> 'ewww-image-optimizer/ewww-image-optimizer.php'
										),
							'EWWW Image Optimizer Cloud' => array(
											'download'	=> 'ewww-image-optimizer-cloud',
											'file'		=> 'ewww-image-optimizer-cloud/ewww-image-optimizer-cloud.php'
										),
							'CheetahO Image Optimizer' => array(
											'download'	=> 'cheetaho-image-optimizer',
											'file'		=> 'cheetaho-image-optimizer/cheetaho.php'
										),
							'Zara 4 Image Compression' => array(
											'download'	=> 'zara-4',
											'file'		=> 'zara-4/zara-4.php'
										),
							'ImageRecycle pdf & image compression' => array(
											'download'	=> 'imagerecycle-pdf-image-compression',
											'file'		=> 'imagerecycle-pdf-image-compression/wp-image-recycle.php'
										),
							'Prizm Image' => array(
											'download'	=> false,
											'file'		=> 'prizm-image/wp-prizmimage.php'
										),
							'CW Image Optimizer' => array(
											'download'	=> false,
											'file'		=> 'cw-image-optimizer/cw-image-optimizer.php'
										),
							'Imsanity' => array(
											'download' => 'imsanity',
											'file' => 'imsanity/imsanity.php'
										),
							'Way2enjoy Image Optimizer and Resize Image – WordPress Image Compression' => array(
											'download'	=> 'way2enjoy-compress-images',
											'file'		=> 'way2enjoy-compress-images/way2enjoy.php'
										),
							'JPG, PNG Compression and Optimization' => array(
											'download'	=> 'wp-image-compression',
											'file'		=> 'wp-image-compression/wp-image-compression.php'
										),
							'Highcompress Image Compressor' => array(
											'download'	=> 'high-compress',
											'file'		=> 'high-compress/highcompress.php'
										),
							'Image Optimizer by 10web – Image Optimizer and Compression plugin' => array(
											'download'	=> 'image-optimizer-wd',
											'file'		=> 'image-optimizer-wd/io-wd.php'
										),
							'Ultimate Image Optimization Helpers' => array(
											'download'	=> 'ultimate-image-optimization-helpers',
											'file'		=> 'ultimate-image-optimization-helpers/ultimate-image-optimization-helpers.php'
										),
							'Pixpie – Intelligent Image Compression' => array(
											'download'	=> 'wp-pixpie',
											'file'		=> 'wp-pixpie/wp-pixpie-plugin.php'
										),
							'Resize Image After Upload' => array(
											'download'	=> 'resize-image-after-upload',
											'file'		=> 'resize-image-after-upload/resize-image-after-upload.php'
										),
							'TP Image Optimizer' => array(
											'download'	=> 'tp-image-optimizer',
											'file'		=> 'tp-image-optimizer/tp-image-optimizer.php'
										)
					)

		);



$avia_elements[] = array(
			'slug'			=> 'performance',
			'name'			=> __( 'Caching Plugins', 'avia_framework' ),
			'desc'			=> __( 'A caching plugin makes your site much faster. If yours or your host’s caching is not detected, ignore this.', 'avia_framework' ),
			'id'			=> 'performance_cache_plugins',
			'type'			=> 'plugin_check',
			'nodescription'	=> true,

			'no_found'		=>__( 'No caching plugin found. We recommend one of these:', 'avia_framework' ),
			'found'			=>__( 'Caching plugin found. Nothing left to do.', 'avia_framework' ),
			'too_many'		=>__( 'Several caching plugins are active. Use only one.', 'avia_framework' ),

			'plugins' => array(
							'WP Super Cache' => array(
											'download'	=> 'wp-super-cache',
											'file'		=> 'wp-super-cache/wp-cache.php',
											'desc'		=> '<ul>
																<li>افزونه کش همه‌جانبه عالی</li>
																<li>راه‌اندازی آسان (معمولاً نیازی به تغییر تنظیمات پیش‌فرض نیست)</li>
															</ul>'
										),
							'Comet Cache' => array(
											'download'	=> 'comet-cache',
											'file'		=> 'comet-cache/comet-cache.php',
											'desc'		=> '<ul>
																<li>آماده به کار، بدون نیاز به راه‌اندازی</li>
																<li>نسخه پریمیوم موجود است</li>
															</ul>'
										),
							'W3 Total Cache' => array(
											'download'	=> 'w3-total-cache',
											'file'		=> 'w3-total-cache/w3-total-cache.php',
											'desc'		=> '<ul>
																<li>سریع</li>
																<li>استفاده آسان</li>
															</ul>'
										),


							'Comet Cache Pro' => array(
											'download'	=> 'comet-cache',
											'file'		=> 'comet-cache-pro/comet-cache-pro.php'
										),
							'Wot Cache' => array(
											'download'	=> false,
											'file'		=> 'wot-cache/wot-cache.php'
										),
							'WP Rocket' => array(
											'download'	=> false,
											'file'		=> 'wp-rocket/wp-rocket.php'
										),
							'WP Fastest Cache' => array(
											'download'	=> 'wp-fastest-cache',
											'file'		=> 'wp-fastest-cache/wpFastestCache.php'
										),
							'Simple Cache' => array(
											'download' => 'simple-cache',
											'file' => 'simple-cache/simple-cache.php'
										),
							'Cachify' => array(
											'download'	=> 'cachify',
											'file'		=> 'cachify/cachify.php'
										),
							'Hyper Cache' => array(
											'download'	=> 'hyper-cache',
											'file'		=> 'hyper-cache/plugin.php'
										),
							'Cache Enabler' => array(
											'download'	=> 'cache-enabler',
											'file'		=> 'cache-enabler/cache-enabler.php'
										),
							'Autoptimize' => array(
											'download'	=> 'autoptimize',
											'file'		=> 'autoptimize/autoptimize.php'
										),
							'Cache Control' => array(
											'download'	=> 'cache-control',
											'file'		=> 'cache-control/cache-control.php'
										),
							'Fast Velocity Minify' => array(
											'download'	=> 'fast-velocity-minify',
											'file'		=> 'fast-velocity-minify/fvm.php'
										),
							'Gator Cache' => array(
											'download'	=> 'gator-cache',
											'file'		=> 'gator-cache/gator-cache.php'
										),
							'Breeze' => array(
											'download'	=> 'breeze',
											'file'		=> 'breeze/breeze.php'
										),
							'Super Static Cache' => array(
											'download'	=> 'super-static-cache',
											'file'		=> 'super-static-cache/super-static-cache.php'
										),
							'YASAKANI Cache' => array(
											'download'	=> 'yasakani-cache',
											'file'		=> 'yasakani-cache/yasakani-cache.php.php'
										),
							'Lite Speed Cache' => array(
											'download'	=> 'litespeed-cache',
											'file'		=> 'litespeed-cache/litespeed-cache.php'
										),
							'Hummingbird Page Speed Optimization' => array(
											'download'	=> 'hummingbird-performance',
											'file'		=> 'hummingbird-performance/wp-hummingbird.php'
										),
							'Powered Cache' => array(
											'download'	=> 'powered-cache',
											'file'		=> 'powered-cache/powered-cache.php'
										),
							'Page Speed Optimization' => array(
											'download'	=> 'above-the-fold-optimization',
											'file'		=> 'above-the-fold-optimization/abovethefold.php'
										),
							'Varnish Caching' => array(
											'download'	=> 'vcaching',
											'file'		=> 'vcaching/vcaching.php'
										),
							'Borlabs Cache' => array(
											'download'	=> false,
											'file'		=> 'borlabs-cache/borlabs-cache.php'
										),
						)

		);

$avia_elements[] = array(
			'slug'		=> 'performance',
			'name'		=> __( 'Delete Old CSS And JS Files?', 'avia_framework' ),
			'desc'		=> __( 'Delete outdated merged files automatically.', 'avia_framework' ),
			'attention'	=> __( 'Do not use this with a caching plugin. Cached pages may still need the old files.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/optimization/#delete-old-css-and-js-files'
							],
			'id'		=> 'delete_assets_after_save',
			'type'		=> 'checkbox',
			'std'		=> '',
			'globalcss'	=> true
		);
