<?php
/**
 * General Styling Tab
 * ===================
 *
 * @since 4.8.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements, $avia_admin_values;


$avia_elements[] = array(
			'slug'		=> 'styling',
			'name'		=> __( 'Select A Predefined Color Scheme', 'avia_framework' ),
			'desc'		=> __( 'Start from a color scheme, then adjust its colors below.', 'avia_framework' ),
			'id'		=> 'color_scheme',
			'type'		=> 'link_controller',
			'std'		=> 'Blue',
			'class'		=> 'link_controller_list',
			'subtype'	=> $styles
		);

$avia_elements[] = array(
			'slug'	=> 'styling',
			'id' 	=> 'default_slideshow_target',
			'type' 	=> 'target',
			'std' 	=> "
					<style type='text/css'>

						#boxed .live_bg_wrap{ padding:0 23px;   border:1px solid #e1e1e1; background-position: top center;}
						#av-framed-box .live_bg_wrap{ padding:23px;   border:1px solid #e1e1e1; background-position: top center;}
						.live_bg_small{font-size:10px; color:#999;     height: 23px; display: block;}
						.live_bg_wrap{ padding: 0; background:#f8f8f8; overflow:hidden; background-position: top center;}
						.live_bg_wrap div{overflow:hidden; position:relative;}
						#avia_options_page .live_bg_wrap h3{margin: 0 0 5px 0 ; color:inherit; font-size:25px;}
						#avia_options_page .live_bg_wrap .main_h3{font-weight:bold; font-size:25px;  }
						.border{border:1px solid; border-bottom-style:none; border-bottom-width:0; padding:13px; width:100%;}
						#av-framed-box .border{}

						.live_header_color {position: relative;width: 100%;left: }
						.bg2{border:1px solid; margin:4px; display:block; float:right; padding:15px; }
						.content_p{display:block; float:left; width: 100%;}
						.live-socket_color{font-size:11px;}
						.live-footer_color a{text-decoration:none;}
						.live-socket_color a{text-decoration:none;  position:absolute; top:28%; right:13px;}

						#avia_preview .webfont_google_webfont{  font-weight:normal; }
						.webfont_default_font{  font-weight:normal; font-size:13px; line-height:1.7em;}

						div .link_controller_list a{ width:113px; font-size:13px;}
						.avia_half{width: 50%; float:left; min-height:210px;}
						.avia_half .bg2{float:none; margin-left:0;}
						.avia_half_2{border-left:none; padding-left:14px;}
						#av-framed-box #header_left  .avia_half { width: 179px; height:250px;}
						.live-slideshow_color{text-align:center;}
						.text_small_outside{position:relative; top:-15px; display:block; left: 10px;}

						#header_left .live-header_color{ float:left;  width:30%; min-height: 424px; border-bottom:1px solid; border-right: none;}
						#header_right .live-header_color{float:right; width:30%; min-height: 424px; border-bottom:1px solid; border-left:  none;}
						#header_left .live-header_color .bg2,
						#header_right .live-header_color .bg2,
						#header_right .av_header_block_1,
						#header_left .av_header_block_1{
							float:none;
							width:100%;
						}
						.av-sub-logo-area{overflow:hidden;}

						#boxed #header_left .live-header_color, #boxed #header_right .live-header_color{min-height: 424px; }
						#header_right .avia_half, #header_left .avia_half{min-height: 250px;}
						#boxed .live-socket_color{border-bottom:1px solid;}
						.av_header_block_1{width:70%; float:left;}
						.live-header_color .bg2{width:30%; margin: 15px 0 0 0;}
						#av-framed-box .live-socket_color.border{border-bottom-style:solid; border-bottom-width:1px;}
					</style>





					<small class='live_bg_small'>{$frontend_label}</small>

					<div id='avia_preview' class='live_bg_wrap webfont_default_font'>
					<div class='avprev-design-container'>
					<!--<small class='text_small_outside'>Next Event: in 10 hours 5 minutes.</small>-->


						<div class='live-header_color border'>
							<div class='av_header_block_1'>
								<h3 class='heading webfont_google_webfont'>عنوان ناحیه لوگو</h3>
								<span class='text'>آیتم فعال منو | </span>
								<span class='meta'>آیتم غیرفعال منو</span><br/>
								<a class='a_link' href='#'>پیوند متنی سفارشی</a>
								<a class='an_activelink' href='#'>پیوند هاور</a>
							</div>
							<div class='bg2'>پس‌زمینه برجسته + رنگ حاشیه</div>
						</div>

						<div class='av-sub-logo-area'>



						<div class='live-main_color border avia_half'>
							<h3 class='webfont_google_webfont main_h3 heading'>عنوان محتوای اصلی</h3>
								<p class='content_p'>این محتوای پیش‌فرض با یک عنوان پیش‌فرض است. رنگ فونت، عنوان‌ها و رنگ پیوندها را می‌توانید در زیر انتخاب کنید. <br/>
									<a class='a_link' href='#'>یک پیوند</a>
									<a class='an_activelink' href='#'>یک پیوند هاور</a>
									<span class='meta'>فونت ثانویه</span>

								</p>

								<div class='bg2'>پس‌زمینه برجسته + رنگ حاشیه</div>
						</div>



						<div class='live-alternate_color border avia_half avia_half_2'>
								<h3 class='webfont_google_webfont main_h3 heading'>ناحیه محتوای جایگزین</h3>
								<p class='content_p'>این محتوای یک ناحیه محتوای جایگزین است. رنگ فونت، عنوان‌ها و رنگ پیوندها را در زیر انتخاب کنید. <br/>
									<a class='a_link' href='#'>یک پیوند</a>
									<a class='an_activelink' href='#'>یک پیوند هاور</a>
									<span class='meta'>فونت ثانویه</span>

								</p>

								<div class='bg2'>پس‌زمینه برجسته + رنگ حاشیه</div>
						</div>

						<div class='live-footer_color border'>
							<h3 class='webfont_google_webfont heading'>عنوان نمونه (پاورقی)</h3>
							<p>این متنی روی پس‌زمینه پاورقی است</p>
							<a class='a_link' href='#'>پیوند | پیوند 2</a>
							<span class='meta'> | فونت ثانویه</span>

						</div>

						<div class='live-socket_color border'>متن سوکت <a class='a_link' href='#'>پیوند | پیوند 2</a>
													<span class='meta'> | فونت ثانویه</span>

						</div>
					</div>
					</div>
					</div>

					",
			'nodescription' => true
		);



//START TAB CONTAINER
$avia_elements[] = array(
				'slug'			=> 'styling',
				'type'			=> 'visual_group_start',
				'id'			=> 'avia_styling_colorset_start',
				'nodescription'	=> true,
				'class'			=> 'avia_tab_container avia_set'
			);


/**
 * Create color sets for #header, Main Content, Secondary Content, Footer, Socket, Slideshow
 */

$colorsets = $avia_config['color_sets'];
$iterator = 1;


foreach( $colorsets as $set_key => $set_value )
{
	$iterator ++;

	// START TAB
	$avia_elements[] = array(
				'slug'			=> 'styling',
				'name'			=> $set_value,
				'type'			=> 'visual_group_start',
				'id'			=> 'avia_styling_colorset_tab_' . $iterator . '_start',
				'class'			=> 'avia_tab avia_tab' . $iterator,
				'nodescription'	=> true
			);

	$avia_elements[] = array(
				'slug'		=> 'styling',
				'name'		=> $set_value .' '. __( 'Background Color', 'avia_framework' ),
				'desc'		=> __( 'Main background of this area.', 'avia_framework' ),
				'id'		=> "colorset-$set_key-bg",
				'type'		=> 'colorpicker',
				'std'		=> '#ffffff',
				'class'		=> 'av_2columns av_col_1',
				'target'	=> array( "default_slideshow_target::.live-$set_key::background-color" ),
				'globalcss'	=> true
			);

	$avia_elements[] = array(
				'slug'		=> 'styling',
				'name'		=> __( 'Alternate Background Color', 'avia_framework' ),
				'desc'		=> __( 'For menu hover, tables and similar.', 'avia_framework' ),
				'id'		=> "colorset-$set_key-bg2",
				'type'		=> 'colorpicker',
				'std'		=> '#f8f8f8',
				'class'		=> 'av_2columns av_col_2',
				'target'	=> array( "default_slideshow_target::.live-$set_key .bg2::background-color" ),
				'globalcss'	=> true
			);

	$avia_elements[] = array(
				'slug'		=> 'styling',
				'name'		=> __( 'Primary Color', 'avia_framework' ),
				'desc'		=> __( 'For links, dropcaps and other highlights.', 'avia_framework' ),
				'id'		=> "colorset-$set_key-primary",
				'type'		=> 'colorpicker',
				'std'		=> '#719430',
				'class'		=> 'av_2columns av_col_1',
				'target'	=> array( "default_slideshow_target::.live-$set_key .a_link, .live-$set_key-wrap-top::color,border-color" ),
				'globalcss'	=> true
			);

	$avia_elements[] = array(
				'slug'		=> 'styling',
				'name'		=> __( 'Highlight Color', 'avia_framework' ),
				'desc'		=> __( 'For link and button hover and similar.', 'avia_framework' ) . '<br/>',
				'id'		=> "colorset-$set_key-secondary",
				'type'		=> 'colorpicker',
				'std'		=> '#8bba34',
				'class'		=> 'av_2columns av_col_2',
				'target'	=> "default_slideshow_target::.live-$set_key .an_activelink::color",
				'globalcss'	=> true
			);


	$avia_elements[] = array(
				'slug'		=> 'styling',
				'name'		=> $set_value . ' ' . __( 'Font Color', 'avia_framework' ),
				'id'		=> "colorset-$set_key-color",
				'type'		=> 'colorpicker',
				'std'		=> '#000000',
				'class'		=> 'av_2columns av_col_1',
				'target'	=> array( "default_slideshow_target::.live-$set_key::color" ),
				'globalcss'	=> true
			);

	$avia_elements[] = array(
				'slug'		=> 'styling',
				'name'		=> $set_value . ' ' . __( 'Secondary Font Color', 'avia_framework' ),
				'id'		=> "colorset-$set_key-meta",
				'type'		=> 'colorpicker',
				'std'		=> '#969696',
				'class'		=> 'av_2columns av_col_2',
				'target'	=> array( "default_slideshow_target::.live-$set_key .meta::color" ),
				'globalcss'	=> true
			);

	$avia_elements[] = array(
				'slug'		=> 'styling',
				'name'		=> $set_value . ' ' . __( 'Heading Color', 'avia_framework' ),
				'id'		=> "colorset-$set_key-heading",
				'type'		=> 'colorpicker',
				'std'		=> '#000000',
				'class'		=> 'av_2columns av_col_1',
				'target'	=> array( "default_slideshow_target::.live-$set_key .heading::color" ),
				'globalcss'	=> true
			);

	$avia_elements[] = array(
				'slug'		=> 'styling',
				'name'		=> __( 'Border Colors', 'avia_framework' ),
				'id'		=> "colorset-$set_key-border",
				'type'		=> 'colorpicker',
				'std'		=> '#ebebeb',
				'class'		=> 'av_2columns av_col_2',
				'target'	=> array( "default_slideshow_target::.live-$set_key.border, .live-$set_key .bg2::border-color" ),
				'globalcss'	=> true
			);

	$avia_elements[] = array(
				'slug'			=> 'styling',
				'id'			=> 'hr_colorset_' . $set_key,
				'type'			=> 'hr',
				'nodescription'	=> true
			);


	$avia_elements[] = array(
				'slug'			=> 'styling',
				'name'			=> __( 'Background Image', 'avia_framework' ),
				'desc'			=> __( 'Choose a pattern or upload your own image.', 'avia_framework' ) . '<br/>',
				'id'			=> "colorset-$set_key-img",
				'type'			=> 'select',
				'std'			=> '',
				'no_first'		=> true,
				'class'			=> 'av_2columns av_col_1',
				'subtype'		=> array(
										__( 'No Background Image', 'avia_framework' )	=> '',
										__( 'Upload custom image', 'avia_framework' )	=> 'custom'
									),
				'target'		=> array( "default_slideshow_target::.live-$set_key::background-image" ),
				'folder'		=> 'images/background-images/',
				'folderlabel'	=> '',
				'group'			=> 'Select predefined pattern',
				'globalcss'		=> true
			);


	$avia_elements[] = array(
				'slug'		=> 'styling',
				'name'		=> __( 'Custom Background Image', 'avia_framework' ),
				'desc'		=> __( 'Upload a new image or choose one from your media library.', 'avia_framework' ) . '<br/>',
				'id'		=> "colorset-$set_key-customimage",
				'type'		=> 'upload',
				'std'		=> '',
				'class'		=> 'set_blank_on_hide av_2columns av_col_2',
				'label'		=> __( 'Use Image', 'avia_framework' ),
				'required'	=> array( "colorset-$set_key-img", 'custom' ),
				'target'	=> array( "default_slideshow_target::.live-$set_key::background-image" ),
				'globalcss'	=> true
			);


	$avia_elements[] = array(
				'slug'		=> 'styling',
				'name'		=> __( 'Position Of The Image', 'avia_framework' ),
				'desc'		=> '',
				'id'		=> "colorset-$set_key-pos",
				'type'		=> 'select',
				'std'		=> 'top left',
				'no_first'	=> true,
				'class'		=> 'av_2columns av_col_1',
				'required'	=> array( "colorset-$set_key-img", '{true}' ),
				'target'	=> array( "default_slideshow_target::.live-$set_key::background-position" ),
				'globalcss'	=> true,
				'subtype'	=> array(
									__( 'Top Left', 'avia_framework' )		=> 'top left',
									__( 'Top Center', 'avia_framework' )	=> 'top center',
									__(	'Top Right', 'avia_framework' )		=> 'top right',
									__( 'Bottom Left', 'avia_framework' )	=> 'bottom left',
									__( 'Bottom Center', 'avia_framework' )	=> 'bottom center',
									__(	'Bottom Right', 'avia_framework' )	=> 'bottom right',
									__(	'Center Left ', 'avia_framework' )	=> 'center left',
									__( 'Center Center', 'avia_framework' )	=> 'center center',
									__(	'Center Right', 'avia_framework' )	=> 'center right'
								)
			);

	$avia_elements[] = array(
				'slug'		=> 'styling',
				'name'		=> __( 'Repeat', 'avia_framework' ),
				'desc'		=> '',
				'id'		=> "colorset-$set_key-repeat",
				'type'		=> 'select',
				'std'		=> 'no-repeat',
				'class'		=> 'av_2columns av_col_2',
				'no_first'	=> true,
				'required'	=> array( "colorset-$set_key-img", '{true}' ),
				'globalcss'	=> true,
				'target'	=> array( "default_slideshow_target::.live-$set_key::background-repeat" ),
				'subtype'	=> array(
									__( 'No repeat', 'avia_framework' )			=> 'no-repeat',
									__( 'Repeat', 'avia_framework' )			=> 'repeat',
									__( 'Tile Horizontally', 'avia_framework' )	=> 'repeat-x',
									__( 'Tile Vertically', 'avia_framework' )	=> 'repeat-y',
//									__( 'Stretch Fullscreen', 'avia_framework' )=> 'fullscreen'
								)
			);

	$avia_elements[] = array(
				'slug'		=> 'styling',
				'name'		=> __( 'Attachment', 'avia_framework' ),
				'desc'		=> '',
				'id'		=> "colorset-$set_key-attach",
				'type'		=> 'select',
				'std'		=> 'scroll',
				'class'		=> 'av_2columns av_col_1',
				'no_first'	=> true,
				'required'	=> array( "colorset-$set_key-img", '{true}' ),
				'globalcss'	=> true,
				'target'	=> array( "default_slideshow_target::.live-$set_key::background-attachment" ),
				'subtype'	=> array(
									__( 'Scroll', 'avia_framework' )	=> 'scroll',
									__( 'Fixed', 'avia_framework' )		=> 'fixed'
								)
			);

	// END TAB
	$avia_elements[] = array(
				'slug'			=> 'styling',
				'type'			=> 'visual_group_end',
				'id'			=> 'avia_styling_colorset_tab_' . $iterator . '_end',
				'nodescription' => true
			);
}



// START TAB
$avia_elements[] = array(
			'slug'			=> 'styling',
			'name'			=>__( 'Body Background', 'avia_framework' ),
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_styling_body_background_start',
			'nodescription' => true,
			'class'			=> 'avia_tab avia_tab2',
			'required'		=> array( 'color-body_style', '{contains}box' ),
			'inactive'		=> sprintf( __( 'These options need the boxed or framed layout. You can change this under %s.', 'avia_framework' ), "<a href='#goto_layout'>" . __( 'General Layout', 'avia_framework' ) . '</a>' )
		);

$avia_elements[] = array(
			'slug'		=> 'styling',
			'name'		=> __( 'Body Background Color', 'avia_framework' ),
			'desc'		=> __( 'The color around your boxed or framed content.', 'avia_framework' ),
			'id'		=> 'color-body_color',
			'type'		=> 'colorpicker',
			'std'		=> '#eeeeee',
/* 			'class'		=> 'av_2columns av_col_2', */
			'target'	=> array( 'default_slideshow_target::.live_bg_wrap::background-color' ),
			'globalcss'	=> true
		);

$avia_elements[] = array(
			'slug'			=> 'styling',
			'name'			=> __( 'Background Image', 'avia_framework' ),
			'desc'			=> __( 'Choose a pattern or upload your own image.', 'avia_framework' ) . '<br/><br/>',
			'id'			=> 'color-body_img',
			'type'			=> 'select',
			'std'			=> '',
			'no_first'		=> true,
			'class'			=> 'av_2columns av_col_1 set_blank_on_hide',
			'required'		=> array( 'color-body_style', 'boxed' ),
			'target'		=> array( 'default_slideshow_target::.live_bg_wrap::background-image' ),
			'subtype'		=> array(
									__( 'No Background Image', 'avia_framework' )	=> '',
									__( 'Upload custom image', 'avia_framework' )	=> 'custom'
								),
			'folder'		=> 'images/background-images/',
			'folderlabel'	=> '',
			'group'			=> 'Select predefined pattern',
			'globalcss'		=> true
		);

$avia_elements[] = array(
			'slug'		=> 'styling',
			'name'		=> __( 'Custom Background Image', 'avia_framework' ),
			'desc'		=> __( 'Upload a new image or choose one from your media library.', 'avia_framework' ) . '<br/><br/>',
			'id'		=> 'color-body_customimage',
			'type'		=> 'upload',
			'std'		=> '',
			'class'		=> 'set_blank_on_hide av_2columns av_col_2',
			'label'		=> __( 'Use Image', 'avia_framework' ),
			'required'	=> array( 'color-body_img', 'custom' ),
			'target'	=> array( 'default_slideshow_target::.live_bg_wrap::background-image' ),
			'globalcss'	=> true
		);


$avia_elements[] = array(
			'slug'		=> 'styling',
			'name'		=> __( 'Position Of The Image', 'avia_framework' ),
			'desc'		=> '',
			'id'		=> 'color-body_pos',
			'type'		=> 'select',
			'std'		=> 'top left',
			'no_first'	=> true,
			'class'		=> 'av_2columns av_col_1',
			'required'	=> array( 'color-body_img', '{true}' ),
			'target'	=> array( 'default_slideshow_target::.live_bg_wrap::background-position' ),
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Top Left', 'avia_framework' )		=> 'top left',
								__( 'Top Center', 'avia_framework' )	=> 'top center',
								__(	'Top Right', 'avia_framework' )		=> 'top right',
								__( 'Bottom Left', 'avia_framework' )	=> 'bottom left',
								__( 'Bottom Center', 'avia_framework' )	=> 'bottom center',
								__(	'Bottom Right', 'avia_framework' )	=> 'bottom right',
								__(	'Center Left ', 'avia_framework' )	=> 'center left',
								__( 'Center Center', 'avia_framework' )	=> 'center center',
								__(	'Center Right', 'avia_framework' )	=> 'center right'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'styling',
			'name'		=> __( 'Repeat', 'avia_framework' ),
			'desc'		=> '',
			'id'		=> 'color-body_repeat',
			'type'		=> 'select',
			'std'		=> 'no-repeat',
			'class'		=> 'av_2columns av_col_2',
			'no_first'	=> true,
			'required'	=> array( 'color-body_img', '{true}' ),
			'target'	=> array( 'default_slideshow_target::.live_bg_wrap::background-repeat' ),
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'No repeat', 'avia_framework' )				=> 'no-repeat',
								__( 'Repeat', 'avia_framework' )				=> 'repeat',
								__( 'Tile Horizontally', 'avia_framework' )		=> 'repeat-x',
								__( 'Tile Vertically', 'avia_framework' )		=> 'repeat-y',
								__( 'Stretch Fullscreen', 'avia_framework' )	=> 'fullscreen'
							)
		);

$avia_elements[] = array(
			'slug'		=> 'styling',
			'name'		=> __( 'Attachment', 'avia_framework' ),
			'desc'		=> '',
			'id'		=> 'color-body_attach',
			'type'		=> 'select',
			'std'		=> 'scroll',
			'class'		=> 'av_2columns av_col_1',
			'no_first'	=> true,
			'required'	=> array( 'color-body_img', '{true}' ),
			'target'	=> array( 'default_slideshow_target::.live_bg_wrap::background-attachment' ),
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Scroll', 'avia_framework' )	=> 'scroll',
								__( 'Fixed', 'avia_framework' )		=> 'fixed'
							)
		);

// END TAB
$avia_elements[] = array(
			'slug'			=> 'styling',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_styling_body_background_end',
			'nodescription' => true
		);



// START TAB
$avia_elements[] = array(
			'slug'			=> 'styling',
			'name'			=> __( 'Fonts', 'avia_framework' ),
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_styling_fonts_start',
			'class'			=> 'avia_tab avia_tab2',
			'nodescription'	=> true
		);

//	Link to typography examples
$href = 'https://fonts.google.com/share?selection.family=Advent+Pro|Alice|Allerta|Arvo|Arimo|Antic|Audiowide|Bad+Script|Baumans|Bangers|Barlow|Bitter|Cabin|Cardo|Carme|Caveat|Coda|Codystar|Cormorant+Garamond|Comfortaa|Coustard|Gruppo|Damion|Dancing+Script|Dosis|EB+Garamond|Exo|Finger+Paint|Fira+Sans|Fjord+One|Flamenco|Great+Vibes|Heebo|Herr+Von+Muellerhoff|IBM+Plex+Serif|Inconsolata|Josefin+Sans|Josefin+Slab|Kameron|Karla|Kreon|Lato|Lobster|Lora|League+Script|Mate+SC|Marck+Script|Mako|Megrim|Merienda|Merriweather|Metrophobic|Molengo|Montserrat|Mulish|Nixie+One|Nobile|News+Cycle|Open+Sans|Orbitron|Oregano|Oswald|Pacifico|Parisienne|Petit+Formal+Script|Pinyon+Script|Playfair+Display|Podkova|Poiret+One|Poly|Press+Start+2P|PT+Sans|Quattrocento|Questrial|Quicksand|Raleway|Righteous|Roboto|Sacramento|Salsa|Signika+Negative|Source+Sans+3|Source+Serif+4|Sunshiney|Special+Elite|Tangerine|Tenor+Sans|Varela+Round|Work+Sans|Yellowtail&sort=alpha';

$google_webfont  = '<a href="' . $href . '" target="_blank" rel="noopener noreferrer">' . __( 'Google Fonts', 'avia_framework' ) . '</a>';

$desc = sprintf( __( 'Use an uploaded font, a web safe font (fast, but not on every device) or one of the %s.', 'avia_framework' ), $google_webfont );

$avia_elements[] = array(
			'slug'		=> 'styling',
			'name'		=> __( 'Heading Font', 'avia_framework' ),
			'desc'		=> $desc,
			'docu'		=> [
							'url'	=> 'https://kriesi.at/documentation/enfold/typography/#general-font-options'
						],
			'id'		=> 'google_webfont',
			'type'		=> 'select',
			'no_first'	=> true,
			'class'		=> 'av_2columns av_col_1',
			'onchange'	=> 'avia_add_google_font',
			'std'		=> 'Open Sans',
			'globalcss'	=> true,
			'subtype'	=> apply_filters( 'avf_heading_font_select_options_list', AviaSuperobject()->type_fonts()->get_font_select_options_list() )
		);



$avia_elements[] = array(
			'slug'		=> 'styling',
			'name'		=> __( 'Font For Your Body Text', 'avia_framework' ),
			'desc'		=> $desc . '<br/>',
			'docu'		=> [
							'url'	=> 'https://kriesi.at/documentation/enfold/typography/#general-font-options'
						],
			'id'		=> 'default_font',
			'type'		=> 'select',
			'no_first'	=> true,
			'class'		=> 'av_2columns av_col_2',
			'onchange'	=> 'avia_add_google_font',
			'std'		=> 'Helvetica-Neue,Helvetica-websave',
			'globalcss'	=> true,
			'subtype'	=> apply_filters( 'avf_content_font_select_options_list', AviaSuperobject()->type_fonts()->get_font_select_options_list() )
		);

// END TAB
$avia_elements[] = array(
			'slug'			=> 'styling',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_styling_fonts_end',
			'nodescription' => true
		);



// START TAB
$avia_elements[] = array(
			'slug'			=> 'styling',
			'name'			=> __( 'Typography', 'avia_framework' ),
			'type'			=> 'visual_group_start',
			'id'			=> 'avia_styling_typo_start',
			'class'			=> 'avia_tab avia_tab2',
			'nodescription'	=> true
		);

$desc  = __( 'Change the theme font sizes, weights, line heights and margins per screen size. For advanced users.', 'avia_framework' );
$info  = __( 'Medium: 768 to 989px (tablet landscape). Small: 480 to 767px (tablet portrait). Very small: below 480px (phone).', 'avia_framework' );

$avia_elements[] = array(
			'slug'			=> 'styling',
			'name'			=> __( 'Advanced Options: Customize Typography Settings', 'avia_framework' ),
			'desc'			=> $desc,
			'info'			=> $info,
			'docu'			=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/typography/#advanced-typography-settings'
							],
			'id'			=> 'styling_header_typo',
			'type'			=> 'heading',
			'nodescription' => true
		);

$typo_placeholder = __( 'default or valid CSS', 'avia_framework' );
$typo_input_type = ! current_theme_supports( 'avia_options_extended_typography' ) ? 'select' : 'text';

//	loop through all typo elements
foreach( $avia_admin_values['customize-typo-elements'] as $typo_element => $base_opt_key )
{
	$chk_id = "styling_typo_chk_{$typo_element}";
	$requ = array( $chk_id, "{contains_array}{$chk_id}" );;
	$typo_el_rules = $avia_admin_values['customize-typo-elements-rules'][ $typo_element ];

	switch( $typo_element )
	{
		case 'content-font':
			$desc = __( 'Body text, for example in blog posts', 'avia_framework' );
			break;
		case 'h1':
			$desc = __( 'H1 headings', 'avia_framework' );
			break;
		case 'h2':
			$desc = __( 'H2 headings', 'avia_framework' );
			break;
		case 'h3':
			$desc = __( 'H3 headings', 'avia_framework' );
			break;
		case 'h4':
			$desc = __( 'H4 headings', 'avia_framework' );
			break;
		case 'h5':
			$desc = __( 'H5 headings', 'avia_framework' );
			break;
		case 'h6':
			$desc = __( 'H6 headings', 'avia_framework' );
			break;
	}



	$avia_elements[] = array(
						'slug'		=> 'styling',
						'desc'		=> $desc,
						'id'		=> $chk_id,
						'type'		=> 'checkbox',
						'std'		=> false
					);

	//	loop through all css rules
	foreach( $typo_el_rules as $rule )
	{
		$iterator = 1;

		//	loop through all media sizes
		foreach( $avia_admin_values['responsive-sizes'] as $desc => $media )
		{
			$media_key = empty( $media ) ? '' : "-{$media}";
			$theme_def = isset( $avia_admin_values['default-typo-elements-rules'][ $typo_element ][ $rule ] ) ? $avia_admin_values['default-typo-elements-rules'][ $typo_element ][ $rule ] : '';

			switch( $rule )
			{
				case 'font-size':
					$heading_desc = '' == $theme_def ? __( 'Font Size:', 'avia_framework' ) : sprintf( __( 'Font Size (default %s):', 'avia_framework' ), $theme_def );
					$type = $typo_input_type;
					$subtype = $avia_admin_values['font-size'];

					if( 'content-font' == $typo_element )
					{
						$id_input = "typo-{$base_opt_key}{$media_key}";
					}
					else
					{
						$id_input = "typo-{$rule}-{$base_opt_key}{$media_key}";
					}
					break;
				case 'font-weight':
					$heading_desc = '' == $theme_def ? __( 'Font Weight:', 'avia_framework' ) : sprintf( __( 'Font Weight (default %s):', 'avia_framework' ), $theme_def );
					$type = 'select';
					$subtype = $avia_admin_values['font-weight'];
					$id_input = "typo-{$rule}-{$base_opt_key}{$media_key}";
					break;
				case 'line-height':
					$heading_desc = '' == $theme_def ? __( 'Line Height:', 'avia_framework' ) : sprintf( __( 'Line Height (default %s):', 'avia_framework' ), $theme_def );
					$type = $typo_input_type;
					$subtype = $avia_admin_values['line-height'];
					$id_input = "typo-{$rule}-{$base_opt_key}{$media_key}";
					break;
				case 'margin':
					$heading_desc = '' == $theme_def ? __( 'Margin (e.g. 0 0 10px 0 ):', 'avia_framework' ) : sprintf( __( 'Margin (default %s):', 'avia_framework' ), $theme_def );
					$type = 'text';
					$id_input = "typo-{$rule}-{$base_opt_key}{$media_key}";
					break;
			}

			if( 1 == $iterator )
			{
				$avia_elements[] = array(
						'slug'			=> 'styling',
						'desc'			=> $heading_desc,
						'id'			=> "head_{$id_input}",
						'type'			=> 'heading',
						'std'			=> '',
						'nodescription' => true,
						'class'			=> 'av-no-border',
						'required'		=> $requ
					);
			}

			if( 'select' == $type )
			{
				$avia_elements[] = array(
							'slug'		=> 'styling',
							'name'		=> $desc,
							'id'		=> $id_input,
							'type'		=> $type,
							'std'		=> '',
							'no_first'	=> true,
							'class'		=> "av_4columns av_col_{$iterator} av_no_desc",
							'required'	=> $requ,
							'globalcss'	=> true,
							'subtype'	=> $subtype
						);
			}
			else if( 'text' == $type )
			{
				$avia_elements[] = array(
							'slug'			=> 'styling',
							'name'			=> $desc,
							'id'			=> $id_input,
							'type'			=> $type,
							'std'			=> '',
							'class'			=> "av_4columns av_col_{$iterator} av_no_desc",
							'placeholder'	=> $typo_placeholder,
							'required'		=> $requ,
							'globalcss'		=> true
						);
			}

			$iterator++;
		}
	}
}


// END TAB
$avia_elements[] = array(
			'slug'			=> 'styling',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_styling_typo_end',
			'nodescription' => true
		);



// END TAB CONTAINER
$avia_elements[] = array(
			'slug'			=> 'styling',
			'type'			=> 'visual_group_end',
			'id'			=> 'avia_styling_colorset_end',
			'nodescription' => true
		);





$avia_elements[] = array(
			'slug'	=> 'styling',
			'name'	=> __( 'Quick CSS', 'avia_framework' ),
			'desc'	=> sprintf( __( 'Add small CSS changes for your whole site. For larger changes, use a %s.', 'avia_framework' ), "<a target='_blank' href='https://kriesi.at/documentation/enfold/child-theme/' rel='noopener noreferrer'>" . __( 'child theme', 'avia_framework' ) . '</a>' ),
			'id'	=> 'quick_css',
			'type'	=> 'textarea',
			'std'	=> ''
		);


$avia_elements[] = array(
			'slug'		=> 'styling',
			'name'		=> __( 'Show Custom Styles In Backend Block Editor', 'avia_framework' ),
			'desc'		=> __( 'Show your theme styles while editing in the block editor.', 'avia_framework' ),
			'id'		=> 'block_editor_theme_support',
			'type'		=> 'select',
			'required'	=> array( 'enable_wp_classic_editor', '' ),
			'std'		=> '',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Show Theme Custom Styles (default)', 'avia_framework' )			=> '',
								__( 'Use Block Editor Default Styles', 'avia_framework' )	=> 'no_theme_support',
							)
				);

