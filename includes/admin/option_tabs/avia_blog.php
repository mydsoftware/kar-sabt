<?php
/**
 * Blog Layout Tab
 * ===============
 *
 * @since 4.8.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

global $avia_config, $avia_pages, $avia_elements;

/**
 * This is only a temporary solution - will be moved to a class later
 */
$avia_config['social_icon_array'] = array(
						'500px SVG'				=> 'svg__five_100_px',
						'Behance SVG'			=> 'svg__behance',
						'Dribbble SVG'			=> 'svg__dribbble',
						'Facebook SVG'			=> 'svg__facebook',
						'Flickr SVG'			=> 'svg__flickr',
						'Instagram SVG'			=> 'svg__instagram',
						'LinkedIn SVG'			=> 'svg__linkedin',
						'Pinterest SVG'			=> 'svg__pinterest',
						'Reddit SVG'			=> 'svg__reddit',
						'Telegram SVG'			=> 'svg__telegram',
						'Skype SVG'				=> 'svg__skype',
						'Soundcloud SVG'		=> 'svg__soundcloud',
						'Tumblr SVG'			=> 'svg__tumblr',
						'Twitter SVG'			=> 'svg__twitter',
						'Square-X-Twitter SVG'	=> 'svg__square-x-twitter',
						'TikTok SVG'			=> 'svg__tiktok',
						'Threads SVG'			=> 'svg__threads',
						'Vimeo SVG'				=> 'svg__vimeo',
						'Vk SVG'				=> 'svg__vk',
						'Xing SVG'				=> 'svg__xing',
						'Yelp SVG'				=> 'svg__yelp',
						'YouTube SVG'			=> 'svg__youtube',
						'WhatsApp SVG'			=> 'svg__whatsapp',
						__( 'RSS SVG (leave link empty for the WordPress feed)', 'avia_framework' ) => 'svg__rss',
						__( 'Email SVG (link to your contact form)', 'avia_framework' ) => 'svg__mail',

						'500px'				=> 'five_100_px',
						'Behance'			=> 'behance',
						'Dribbble'			=> 'dribbble',
						'Facebook'			=> 'facebook',
						'Flickr'			=> 'flickr',
						'Instagram'			=> 'instagram',
						'LinkedIn'			=> 'linkedin',
						'Pinterest'			=> 'pinterest',
						'Reddit'			=> 'reddit',
						'Telegram'			=> 'telegram',
						'Skype'				=> 'skype',
						'Soundcloud'		=> 'soundcloud',
						'Tumblr'			=> 'tumblr',
						'Twitter'			=> 'twitter',
						'Square-X-Twitter'	=> 'square-x-twitter',
						'TikTok'			=> 'tiktok',
						'Threads'			=> 'threads',
						'Vimeo'				=> 'vimeo',
						'Vk'				=> 'vk',
						'Xing'				=> 'xing',
						'Yelp'				=> 'yelp',
						'YouTube'			=> 'youtube',
						'WhatsApp'			=> 'whatsapp',
						__( 'RSS (leave link empty for the WordPress feed)', 'avia_framework' ) => 'rss',
						__( 'Email (link to your contact form)', 'avia_framework' ) => 'mail'
					);

/**
 * @since ????
 * @param array $social_icon_array
 * @return array
 */
$avia_config['social_icon_array'] = apply_filters( 'avf_social_icons_options', $avia_config['social_icon_array'] );



$avia_config['social_share_array'] = array(
						'Facebook SVG'			=> 'svg__facebook',
						'Twitter SVG'			=> 'svg__twitter',
						'Square-X-Twitter SVG'	=> 'svg__square-x-twitter',
						'WhatsApp SVG'			=> 'svg__whatsapp',
						'Pinterest SVG'			=> 'svg__pinterest',
						'Reddit SVG'			=> 'svg__reddit',
						'LinkedIn SVG'			=> 'svg__linkedin',
						'Tumblr SVG'			=> 'svg__tumblr',
						'Vk SVG'				=> 'svg__vk',
						'Yelp SVG'				=> 'svg__yelp',
						__( 'Email SVG (link to your contact form)', 'avia_framework' ) => 'svg__mail',

						'Facebook'			=> 'facebook',
						'Twitter'			=> 'twitter',
						'Square-X-Twitter'	=> 'square-x-twitter',
						'WhatsApp'			=> 'whatsapp',
						'Pinterest'			=> 'pinterest',
						'Reddit'			=> 'reddit',
						'LinkedIn'			=> 'linkedin',
						'Tumblr'			=> 'tumblr',
						'Vk'				=> 'vk',
						'Yelp'				=> 'yelp',
						__( 'Email (link to your contact form)', 'avia_framework' ) => 'mail'
					);

/**
 * @since 4.8.4.1
 * @param array $avia_config['social_share_array']
 * @return array
 */
$avia_config['social_share_array'] = apply_filters( 'avf_social_share_array_options', $avia_config['social_share_array'] );


$avia_config['social_profile_array'] = array_diff( $avia_config['social_icon_array'], $avia_config['social_share_array'] );



$avia_elements[] = array(
			'slug'		=> 'blog',
			'name'		=> __( 'Blog Styling', 'avia_framework' ),
			'desc'		=> __( 'The overall look of your blog posts.', 'avia_framework' ),
			'id'		=> 'blog_global_style',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
							__( 'Default (Business)', 'avia_framework' )	=> '',
							__( 'Elegant', 'avia_framework' )				=> 'elegant-blog',
							__( 'Modern Business', 'avia_framework' )		=> 'elegant-blog modern-blog',
						)
		);

$avia_elements[] = array(
			'slug'		=> 'blog',
			'name'		=> __( 'Blog Layout', 'avia_framework' ),
			'desc'		=> __( 'Choose a ready-made layout for your blog page, or build your own with the Layout Builder.', 'avia_framework' ),
			'id'		=> 'blog_style',
			'type'		=> 'select',
			'std'		=> 'single-small',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
							__( 'Multi author (author picture beside each post)', 'avia_framework' )	=> 'multi-big',
							__( 'Single author, small featured image', 'avia_framework' )		=> 'single-small',
							__( 'Single author, large featured image', 'avia_framework' )			=> 'single-big',
							__( 'Grid Layout', 'avia_framework' )																					=> 'blog-grid',
							__( 'List: title and post info', 'avia_framework' )										=> 'bloglist-simple',
							__( 'List: title and icon', 'avia_framework' )													=> 'bloglist-compact',
							__( 'List: title, post info and excerpt', 'avia_framework' )								=> 'bloglist-excerpt',
							__( 'Custom (edit your blog page with the Layout Builder)', 'avia_framework' )	=> 'custom',
			)
		);


$avia_elements[] = array(
			'slug'          => 'blog',
			'type'          => 'visual_group_start',
			'id'            => 'avia_blog_post_options_start',
			'nodescription' => true
		);


$avia_elements[] =	array(
			'slug'		=> 'blog',
			'name'		=> __( 'Single Post Options', 'avia_framework' ),
			'desc'		=> __( 'Settings for the page of a single blog post.', 'avia_framework' ),
			'id'		=> 'blog_widgetdescription',
			'type'		=> 'heading',
			'nodescription'	=> true
		);

$avia_elements[] = array(
			'slug'		=> 'blog',
			'name'		=> __( 'Single Post Navigation', 'avia_framework' ),
			'desc'		=> __( 'Next and previous post links on single posts and portfolio items.', 'avia_framework' ),
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/blog-post/#single-post-navigation-and-swipe'
							],
			'id'		=> 'disable_post_nav',
			'type'		=> 'select',
			'no_first'	=> true,
			'std'		=> '',
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Show navigation', 'avia_framework' )	=> '',
								__( 'Hide navigation', 'avia_framework' )	=> 'disable_post_nav',
								__( 'Loop (last post links to the first)', 'avia_framework' )		=> 'loop_post_nav'
							)
		);

$desc  = __( 'Visitors can swipe to the next or previous post on touch screens.', 'avia_framework' );
$att1  = __( 'Beta feature. Swiping can conflict with sliders, and each swipe loads a new page.', 'avia_framework' );

$avia_elements[] = array(
			'slug'		=> 'blog',
			'name'		=> __( 'Single Post Swipe Support', 'avia_framework' ),
			'desc'		=> $desc,
			'attention'	=> $att1,
			'docu'		=> [
								'url'	=> 'https://kriesi.at/documentation/enfold/blog-post/#single-post-navigation-and-swipe'
							],
			'id'		=> 'post_nav_swipe',
			'type'		=> 'select',
			'no_first'	=> true,
			'std'		=> '',
			'globalcss'	=> true,
			'required'	=> array( 'disable_post_nav', '{not}disable_post_nav' ),
			'subtype'	=> array(
								__( 'Off', 'avia_framework' )	=> '',
								__( 'On', 'avia_framework' )	=> 'post_nav_swipe'
							)
		);

$avia_elements[] =	array(
			'slug'		=> 'blog',
			'name'		=> __( 'Single Post Style', 'avia_framework' ),
			'desc'		=> __( 'How the featured image and author are shown on a single post.', 'avia_framework' ),
			'id'		=> 'single_post_style',
			'type'		=> 'select',
			'std'		=> 'single-big',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Small featured image', 'avia_framework' )		=> 'single-small',
								__( 'Large featured image', 'avia_framework' )		=> 'single-big',
								__( 'Multi author (author picture beside each post)', 'avia_framework' )	=> 'multi-big'
							)
		);



$avia_elements[] =	array(
			'slug'		=> 'blog',
			'name'		=> __( 'Related Entries', 'avia_framework' ),
			'desc'		=> __( 'Related posts are found by tags, so posts without tags show none.', 'avia_framework' ),
			'id'		=> 'single_post_related_entries',
			'type'		=> 'select',
			'std'		=> 'av-related-style-tooltip',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
							__( 'Thumbnails, title on hover', 'avia_framework' )	=> 'av-related-style-tooltip',
							__( 'Thumbnails and titles', 'avia_framework' )			=> 'av-related-style-full',
							__( 'Hide related entries', 'avia_framework' )							=> 'disabled'
						)
		);

$avia_elements[] =	array(
			'slug'		=> 'blog',
			'name'		=> __( 'Blog Meta Elements', 'avia_framework' ),
			'desc'		=> __( 'Choose which post details to show.', 'avia_framework' ),
			'id'		=> 'blog_hide_meta_elements',
			'type'		=> 'heading',
			'nodescription'	=> true
		);


$avia_elements[] = array(
			'slug'		=> 'blog',
			'name'		=> __( 'Blog Post Author', 'avia_framework' ),
			'desc'		=> __( 'Check to display', 'avia_framework' ),
			'id'		=> 'blog-meta-author',
			'type'		=> 'checkbox',
			'std'		=> 'true',
			'class'		=> 'av_3col av_col_1',
			'globalcss'	=> true
		);


$avia_elements[] = array(
			'slug'		=> 'blog',
			'name'		=> __( 'Blog Post Comment Count', 'avia_framework' ),
			'desc'		=> __( 'Check to display', 'avia_framework' ),
			'id'		=> 'blog-meta-comments',
			'type'		=> 'checkbox',
			'std'		=> 'true',
			'class'		=> 'av_3col av_col_2',
			'globalcss'	=> true
		);

$avia_elements[] = array(
			'slug'		=> 'blog',
			'name'		=> __( 'Blog Post Category', 'avia_framework' ),
			'desc'		=> __( 'Check to display', 'avia_framework' ),
			'id'		=> 'blog-meta-category',
			'type'		=> 'checkbox',
			'std'		=> 'true',
			'class'		=> 'av_3col av_col_3',
			'globalcss'	=> true
		);

$avia_elements[] = array(
			'slug'		=> 'blog',
			'name'		=> __( 'Blog Post Date', 'avia_framework' ),
			'desc'		=> __( 'Check to display', 'avia_framework' ),
			'id'		=> 'blog-meta-date',
			'type'		=> 'checkbox',
			'std'		=> 'true',
			'class'		=> 'av_3col av_col_1',
			'globalcss'	=> true
		);


$avia_elements[] = array(
			'slug'		=> 'blog',
			'name'		=> __( 'Blog Post Allowed HTML Tags', 'avia_framework' ),
			'desc'		=> __( 'Check to display', 'avia_framework' ),
			'id'		=> 'blog-meta-html-info',
			'type'		=> 'checkbox',
			'std'		=> 'true',
			'class'		=> 'av_3col av_col_2',
			'globalcss'	=> true
		);

$avia_elements[] = array(
			'slug'		=> 'blog',
			'name'		=> __( 'Blog Post Tags', 'avia_framework' ),
			'desc'		=> __( 'Check to display', 'avia_framework' ),
			'id'		=> 'blog-meta-tag',
			'type'		=> 'checkbox',
			'std'		=> 'true',
			'class'		=> 'av_3col av_col_3',
			'globalcss'	=> true
		);


$avia_elements[] = array(
			'slug'          => 'blog',
			'type'          => 'visual_group_end',
			'id'            => 'avia_blog_post_options_end',
			'nodescription' => true
		);

$avia_elements[] = array(
			'slug'          => 'blog',
			'type'          => 'visual_group_start',
			'id'            => 'avia_share_links_start',
			'nodescription' => true
		);



$desc = __( 'Check to display', 'avia_framework' );
$link = __( 'Link', 'avia_framework' );
$icon_info = __( 'Use the SVG icons. The old icon font may be removed in a future version.', 'avia_framework' );

if( ! empty( $avia_config['social_share_array'] ) )
{
	$avia_elements[] =	array(
				'slug'		=> 'blog',
				'name'		=> __( 'Share Links At The Bottom Of Your Blog Post', 'avia_framework' ),
				'desc'		=> __( 'Check the networks to show as share buttons below your posts.', 'avia_framework' ),
				'attention'	=> $icon_info,
				'id'		=> 'blog_social_share',
				'type'		=> 'heading',
				'nodescription'	=> true
			);

	$count = 0;

	foreach( $avia_config['social_share_array'] as $name => $id )
	{
		$classind = ( $count % 3 ) + 1;

		if( strlen( $name ) > 25 )
		{
			if( 'mail' == $id )
			{
				$name = __( 'E-Mail', 'avia_framework' );
			}
			else if( 'svg__mail' == $id )
			{
				$name = __( 'E-Mail SVG', 'avia_framework' );
			}
			else
			{
				$name = ucfirst( $id ) . ' ' . $link;
			}
		}

		$avia_elements[] = array(
					'slug'		=> 'blog',
					'name'		=> $name,
					'desc'		=> $desc,
					'id'		=> 'share_' . $id,
					'type'		=> 'checkbox',
					'std'		=> '',
					'class'		=> 'av_3col av_col_' . $classind,
					'globalcss'	=> true
				);

		$count++;
	}
}

if( ! empty( $avia_config['social_profile_array'] ) )
{
	$prof_desc  = sprintf( __( 'Show links to your %s social profiles %s below your posts. Profiles without a link are skipped.', 'avia_framework' ), '<a href="#goto_social" target="_blank">', '</a>' );

	$avia_elements[] =	array(
				'slug'		=> 'blog',
				'name'		=> __( 'Profile Links At The Bottom Of Your Blog Post', 'avia_framework' ),
				'desc'		=> $prof_desc,
				'attention'	=> $icon_info,
				'id'		=> 'blog_social_profile',
				'type'		=> 'heading',
				'nodescription'	=> true
			);

	$count = 0;

	foreach( $avia_config['social_profile_array'] as $name => $id )
	{
		$classind = ( $count % 3 ) + 1;

		if( strlen( $name  ) > 25 )
		{
			if( 'svg__rss' == $id )
			{
				$name = __( 'RSS SVG', 'avia_framework' );
			}
			else if( 'rss' == $id )
			{
				$name = __( 'RSS', 'avia_framework' );
			}
			else if( 'mail' == $id )
			{
				$name = __( 'E-Mail', 'avia_framework' );
			}
			else if( 'svg__mail' == $id )
			{
				$name = __( 'E-Mail SVG', 'avia_framework' );
			}
			else
			{
				$name = $id;
			}

			$name = strtoupper( $name ) . ' ' . $link;
		}

		$avia_elements[] = array(
					'slug'		=> 'blog',
					'name'		=> $name,
					'desc'		=> $desc,
					'id'		=> 'share_' . $id,
					'type'		=> 'checkbox',
					'std'		=> '',
					'class'		=> 'av_3col av_col_' . $classind,
					'globalcss'	=> true
				);

		$count++;
	}

}


$avia_elements[] =	array(
			'slug'		=> 'blog',
			'name'		=> __( 'Share Button Bar Style', 'avia_framework' ),
			'desc'		=> '',
			'id'		=> 'single_post_share_buttons_style',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Rectangular', 'avia_framework' )			=> '',
								__( 'Rectangular minimal', 'avia_framework' )	=> 'minimal',
								__( 'Block square', 'avia_framework' )			=> 'av-social-sharing-box-square',
								__( 'Rounded rectangular', 'avia_framework' )	=> 'av-social-sharing-box-rounded',
								__( 'Buttons', 'avia_framework' )				=> 'av-social-sharing-box-buttons',
								__( 'Circle', 'avia_framework' )				=> 'av-social-sharing-box-circle',
								__( 'Icon', 'avia_framework' )					=> 'av-social-sharing-box-icon',
								__( 'Icon simple', 'avia_framework' )			=> 'av-social-sharing-box-icon-simple',
						)
		);

$avia_elements[] =	array(
			'slug'		=> 'blog',
			'name'		=> __( 'Share Button Bar Alignment', 'avia_framework' ),
			'desc'		=> '',
			'id'		=> 'single_post_share_buttons_alignment',
			'type'		=> 'select',
			'std'		=> '',
			'no_first'	=> true,
			'required'	=> array( 'single_post_share_buttons_style', '{contains_array}av-social-sharing-box-square;av-social-sharing-box-circle;av-social-sharing-box-icon;av-social-sharing-box-icon-simple' ),
			'globalcss'	=> true,
			'subtype'	=> array(
								__( 'Left', 'avia_framework' )		=> '',
								__( 'Centered', 'avia_framework' )	=> 'av-social-sharing-center',
								__( 'Right', 'avia_framework' )		=> 'av-social-sharing-right',
						)
		);

$avia_elements[] = array(
			'slug'          => 'blog',
			'type'          => 'visual_group_end',
			'id'            => 'avia_share_links_end',
			'nodescription' => true
		);
