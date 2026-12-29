<?php
namespace aviaBuilder\traits;

/**
 * Helper to add the "reveal text" animation to ALB elements:
 *		- av_heading
 *		- av_textblock
 *
 * The element supplies two things: the options, and which of its containers is the box
 * that scrolls into view and which one holds the text to be split.
 *
 * @author		Kriesi
 * @since 8.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

if( ! trait_exists( __NAMESPACE__ . '\scTextReveal' ) )
{
	trait scTextReveal
	{
		/**
		 * Option ids this trait owns. Merged into the element defaults.
		 *
		 * @since 8.2
		 * @return array
		 */
		protected function reveal_defaults()
		{
			return array(
						'reveal'			=> '',
						'reveal_speed'		=> 'medium'
					);
		}

		/**
		 * The options, ready to be dropped into a modal toggle.
		 *
		 * @since 8.2
		 * @param string $what				what the animated text is called in the option description
		 * @return array
		 */
		protected function reveal_options( $what = '' )
		{
			if( '' == $what )
			{
				$what = __( 'text', 'avia_framework' );
			}

			return array(
						array(
							'name'		=> __( 'Reveal Text', 'avia_framework' ),
							'desc'		=> sprintf( __( 'Animate the %s in, one word or one letter at a time, as soon as it scrolls into view. Visitors who asked their system for reduced motion always get it without animation.', 'avia_framework' ), $what ),
							'id'		=> 'reveal',
							'type'		=> 'select',
							'std'		=> '',
							'lockable'	=> true,
							'subtype'	=> array(
												__( 'No animation', 'avia_framework' )				=> '',
												__( 'Fade in word by word', 'avia_framework' )		=> 'word-fade',
												__( 'Fade in letter by letter', 'avia_framework' )	=> 'char-fade',
												__( 'Rise up word by word', 'avia_framework' )		=> 'word-rise',
												__( 'Rise up letter by letter', 'avia_framework' )	=> 'char-rise',
												__( 'Blur in word by word', 'avia_framework' )		=> 'word-blur',
												__( 'Blur in letter by letter', 'avia_framework' )	=> 'char-blur'
											)
						),

						array(
							'name'		=> __( 'Animation Speed', 'avia_framework' ),
							'desc'		=> __( 'How long each word or letter takes to arrive. They follow each other with a matching delay, so a slower animation also staggers further apart.', 'avia_framework' ),
							'id'		=> 'reveal_speed',
							'type'		=> 'select',
							'std'		=> 'medium',
							'lockable'	=> true,
							'required'	=> array( 'reveal', 'not', '' ),
							'subtype'	=> array(
								__( '0.4s (very fast)', 'avia_framework' )	=> 'very-fast',
								__( '0.6s (fast)', 'avia_framework' )		=> 'fast',
								__( '1s (medium)', 'avia_framework' )		=> 'medium',
								__( '1.4s (slow)', 'avia_framework' )		=> 'slow',
								__( '2.5s (very slow)', 'avia_framework' )	=> 'very-slow'
							)
						)
				);
		}

		/**
		 * Tells if this element asked to be animated in.
		 *
		 * @since 8.2
		 * @param array $atts
		 * @return bool
		 */
		protected function is_reveal_active( array $atts )
		{
			return ! empty( $atts['reveal'] ) && false !== strpos( $atts['reveal'], '-' );
		}

		/**
		 * Adds the classes and custom properties the animation needs.
		 *
		 * The option value carries both halves of the choice - what is animated and how - as
		 * in "word-fade", so one select covers what would otherwise be two.
		 *
		 * @since 8.2
		 * @param array $atts
		 * @param \aviaElementStylingResponsive $element_styling
		 * @param string $container			styling container of the box that scrolls into view
		 * @param string $target			styling container of the element holding the text
		 * @return void
		 */
		protected function add_reveal_styles( array $atts, $element_styling, $container = 'container', $target = 'container' )
		{
			if( ! $this->is_reveal_active( $atts ) )
			{
				return;
			}

			$parts = explode( '-', $atts['reveal'] );

			$element_styling->add_classes( $container, array(
											'av-reveal',
											'av-reveal-' . $parts[0],		//	word | char
											'av-reveal-' . $parts[1],		//	fade | rise | blur
											'av-reveal-speed-' . $atts['reveal_speed']
										) );

			$element_styling->add_classes( $target, 'av-reveal-target' );
		}

		/**
		 * Loads the stylesheet and the script that split the text and animate it in.
		 *
		 * Called while the element renders, because only there we know that something on
		 * this page actually uses the animation.
		 *
		 * @since 8.2
		 * @return void
		 */
		protected function enqueue_reveal_assets()
		{
			$ver = \Avia_Builder()->get_theme_version();
			$min_js = avia_minify_extension( 'js' );
			$min_css = avia_minify_extension( 'css' );
			$template_url = get_template_directory_uri();

			wp_enqueue_style( 'avia-text-reveal', "{$template_url}/css/avia-snippet-text-reveal{$min_css}.css", array( 'avia-layout' ), $ver );
			wp_enqueue_script( 'avia-text-reveal', "{$template_url}/js/avia-snippet-text-reveal{$min_js}.js", array(), $ver, true );
		}
	}
}
