<?php
/**
 * Comprehensive RTL support for karsabt theme.
 *
 * Fixes RTL when site language is RTL but admin user profile is LTR,
 * loads missing RTL stylesheets (grid, shortcodes, ALB builder), and
 * ensures admin body gets the rtl class.
 *
 * @since 1.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'karsabt_is_rtl' ) ) {
	/**
	 * Whether RTL styles should be loaded (site or user locale).
	 *
	 * @return bool
	 */
	function karsabt_is_rtl() {
		static $cached = null;

		if ( null !== $cached ) {
			return $cached;
		}

		if ( is_rtl() ) {
			$cached = true;
			return true;
		}

		/**
		 * Allow forcing RTL from child theme / plugin.
		 */
		if ( true === apply_filters( 'karsabt_force_rtl', false ) ) {
			$cached = true;
			return true;
		}

		$locales = array_unique(
			array_filter(
				array(
					function_exists( 'determine_locale' ) ? determine_locale() : get_locale(),
					get_user_locale(),
					get_option( 'WPLANG' ),
					get_bloginfo( 'language' ),
				)
			)
		);

		if ( function_exists( 'wp_get_rtl_languages' ) ) {
			$rtl_languages = wp_get_rtl_languages();

			foreach ( $locales as $locale ) {
				if ( in_array( $locale, $rtl_languages, true ) ) {
					$cached = true;
					return true;
				}

				$prefix = strtok( $locale, '_' );
				if ( $prefix && in_array( $prefix, $rtl_languages, true ) ) {
					$cached = true;
					return true;
				}
			}
		}

		foreach ( $locales as $locale ) {
			if ( preg_match( '/^(fa|ar|he|ur|ps|sd|ug|yi)/i', $locale ) ) {
				$cached = true;
				return true;
			}
		}

		$cached = false;
		return false;
	}
}

if ( ! function_exists( 'karsabt_fix_rtl_locale' ) ) {
	/**
	 * Align WP locale text direction with site RTL language in admin.
	 */
	function karsabt_fix_rtl_locale() {
		if ( is_rtl() || ! karsabt_is_rtl() ) {
			return;
		}

		global $wp_locale;

		if ( $wp_locale instanceof WP_Locale ) {
			$wp_locale->text_direction = 'rtl';
		}
	}

	add_action( 'init', 'karsabt_fix_rtl_locale', 0 );
}

if ( ! function_exists( 'karsabt_force_admin_html_rtl' ) ) {
	/**
	 * Set dir="rtl" on admin <html> — required for WP block editor layout flip.
	 *
	 * @param string $output
	 * @return string
	 */
	function karsabt_force_admin_html_rtl( $output ) {
		if ( ! is_admin() || ! karsabt_is_rtl() ) {
			return $output;
		}

		if ( false !== strpos( $output, 'dir=' ) ) {
			return preg_replace( '/dir=["\']ltr["\']/', 'dir="rtl"', $output );
		}

		return $output . ' dir="rtl"';
	}

	add_filter( 'language_attributes', 'karsabt_force_admin_html_rtl', 999 );
}

if ( ! function_exists( 'karsabt_admin_footer_force_rtl' ) ) {
	/**
	 * Fallback: ensure dir=rtl on <html> in admin (block editor reads this).
	 */
	function karsabt_admin_footer_force_rtl() {
		if ( ! karsabt_is_rtl() ) {
			return;
		}
		?>
		<script>
		(function () {
			var html = document.documentElement;
			if (html && html.getAttribute('dir') !== 'rtl') {
				html.setAttribute('dir', 'rtl');
			}
			if (document.body) {
				document.body.classList.add('rtl', 'karsabt-force-rtl');
			}
		}());
		</script>
		<?php
	}

	add_action( 'admin_head', 'karsabt_admin_footer_force_rtl', 1 );
}

if ( ! function_exists( 'karsabt_admin_body_class_rtl' ) ) {
	/**
	 * Ensure rtl class is present on admin body for ALB CSS selectors.
	 *
	 * @param string $classes
	 * @return string
	 */
	function karsabt_admin_body_class_rtl( $classes ) {
		if ( karsabt_is_rtl() ) {
			if ( false === strpos( $classes, 'rtl' ) ) {
				$classes .= ' rtl';
			}
			if ( false === strpos( $classes, 'karsabt-force-rtl' ) ) {
				$classes .= ' karsabt-force-rtl';
			}
		}

		return $classes;
	}

	add_filter( 'admin_body_class', 'karsabt_admin_body_class_rtl', 999 );
}

if ( ! function_exists( 'karsabt_get_shortcode_rtl_styles_map' ) ) {
	/**
	 * Map of enqueued style handles to their RTL companion files.
	 *
	 * @return array<string, string>
	 */
	function karsabt_get_shortcode_rtl_styles_map() {
		return array(
			'avia-module-button'                    => 'avia-shortcodes/buttons/buttons-rtl.css',
			'avia-module-button-fullwidth'          => 'avia-shortcodes/buttons_fullwidth/buttons_fullwidth-rtl.css',
			'avia-module-buttonrow'               => 'avia-shortcodes/buttonrow/buttonrow-rtl.css',
			'avia-module-blog'                      => 'avia-shortcodes/blog/blog-rtl.css',
			'avia-module-catalogue'                 => 'avia-shortcodes/catalogue/catalogue-rtl.css',
			'avia-module-comments'                  => 'avia-shortcodes/comments/comments-rtl.css',
			'avia-module-contact'                   => 'avia-shortcodes/contact/contact-rtl.css',
			'avia-module-slideshow-contentpartner'  => 'avia-shortcodes/contentslider/contentslider-rtl.css',
			'avia-module-gallery'                   => 'avia-shortcodes/gallery/gallery-rtl.css',
			'avia-module-heading'                   => 'avia-shortcodes/heading/heading-rtl.css',
			'avia-module-icon'                      => 'avia-shortcodes/icon/icon-rtl.css',
			'avia-module-iconbox'                   => 'avia-shortcodes/iconbox/iconbox-rtl.css',
			'avia-module-iconlist'                  => 'avia-shortcodes/iconlist/iconlist-rtl.css',
			'avia-module-icongrid'                  => 'avia-shortcodes/icongrid/icongrid-rtl.css',
			'avia-module-magazine'                  => 'avia-shortcodes/magazine/magazine-rtl.css',
			'avia-module-masonry'                   => 'avia-shortcodes/masonry_entries/masonry_entries-rtl.css',
			'avia-module-notification'              => 'avia-shortcodes/notification/notification-rtl.css',
			'avia-module-numbers'                   => 'avia-shortcodes/numbers/numbers-rtl.css',
			'avia-module-postslider'                => 'avia-shortcodes/postslider/postslider-rtl.css',
			'avia-module-progress-bar'              => 'avia-shortcodes/progressbar/progressbar-rtl.css',
			'avia-module-promobox'                  => 'avia-shortcodes/promobox/promobox-rtl.css',
			'avia-sc-search'                        => 'avia-shortcodes/search/search-rtl.css',
			'avia-module-slideshow'                 => 'avia-shortcodes/slideshow/slideshow-rtl.css',
			'avia-module-tabsection'                => 'avia-shortcodes/tab_section/tab_section-rtl.css',
			'avia-module-table'                     => 'avia-shortcodes/table/table-rtl.css',
			'avia-module-tabs'                      => 'avia-shortcodes/tabs/tabs-rtl.css',
			'avia-module-team'                      => 'avia-shortcodes/team/team-rtl.css',
			'avia-module-testimonials'              => 'avia-shortcodes/testimonials/testimonials-rtl.css',
			'avia-module-timeline'                  => 'avia-shortcodes/timeline/timeline-rtl.css',
			'avia-module-toggles'                   => 'avia-shortcodes/toggles/toggles-rtl.css',
		);
	}
}

if ( ! function_exists( 'karsabt_enqueue_shortcode_rtl_styles' ) ) {
	/**
	 * Enqueue RTL companion CSS for any shortcode styles already loaded.
	 */
	function karsabt_enqueue_shortcode_rtl_styles() {
		if ( ! karsabt_is_rtl() ) {
			return;
		}

		$root = get_template_directory_uri() . '/config-templatebuilder/';
		$ver  = function_exists( 'avia_get_theme_version' ) ? avia_get_theme_version() : '1.0';

		foreach ( karsabt_get_shortcode_rtl_styles_map() as $handle => $path ) {
			$rtl_handle = $handle . '-rtl';

			if ( wp_style_is( $rtl_handle, 'enqueued' ) ) {
				continue;
			}

			if ( wp_style_is( $handle, 'enqueued' ) || wp_style_is( $handle, 'registered' ) ) {
				wp_enqueue_style( $rtl_handle, $root . $path, array( $handle ), $ver );
			}
		}
	}

	add_action( 'wp_enqueue_scripts', 'karsabt_enqueue_shortcode_rtl_styles', 99999 );
	add_action( 'admin_enqueue_scripts', 'karsabt_enqueue_shortcode_rtl_styles', 99999 );
	add_action( 'admin_print_scripts', 'karsabt_enqueue_shortcode_rtl_styles', 2001 );
}

if ( ! function_exists( 'karsabt_enqueue_admin_builder_rtl' ) ) {
	/**
	 * Ensure ALB builder RTL styles load in admin when site is RTL.
	 */
	function karsabt_enqueue_admin_builder_rtl() {
		if ( ! is_admin() || ! karsabt_is_rtl() ) {
			return;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( ! $screen instanceof WP_Screen || ! in_array( $screen->base, array( 'post', 'page', 'site-editor' ), true ) ) {
			return;
		}

		$template_url = get_template_directory_uri();
		$ver          = function_exists( 'avia_get_theme_version' ) ? avia_get_theme_version() : '1.0';

		if ( class_exists( 'Avia_Builder', false ) ) {
			$builder = Avia_Builder();

			if ( $builder && isset( $builder->paths['assetsURL'] ) ) {
				$assets = $builder->paths['assetsURL'];

				wp_enqueue_style( 'avia-modal-style-rtl', $assets . 'css/avia-modal-rtl.css', array(), $ver );
				wp_enqueue_style( 'avia-builder-style', $assets . 'css/avia-builder.css', array(), $ver );
				wp_enqueue_style( 'avia-builder-rtl-style', $assets . 'css/avia-builder-rtl.css', array( 'avia-builder-style' ), $ver );
				wp_enqueue_style( 'avia-custom-elements-style', $assets . 'css/avia-custom-elements.css', array(), $ver );
				wp_enqueue_style( 'avia-custom-elements-rtl-style', $assets . 'css/avia-custom-elements-rtl.css', array( 'avia-custom-elements-style' ), $ver );
				wp_enqueue_style( 'avia_gutenberg_css', "{$template_url}/config-gutenberg/css/avia_gutenberg.css", array( 'avia-builder-style' ), $ver );
				wp_enqueue_style( 'avia_gutenberg_rtl_css', "{$template_url}/config-gutenberg/css/avia_gutenberg-rtl.css", array( 'avia_gutenberg_css' ), $ver );
			}
		}

		wp_enqueue_style(
			'karsabt-alb-rtl-fix',
			"{$template_url}/css/karsabt-alb-rtl-fix.css",
			array( 'avia-builder-rtl-style', 'avia_gutenberg_rtl_css' ),
			$ver . '.rtl15'
		);

		if ( $screen->is_block_editor() ) {
			wp_enqueue_script(
				'karsabt-alb-panel-rtl',
				"{$template_url}/js/karsabt-alb-panel-rtl.js",
				array( 'avia_element_js' ),
				$ver . '.6',
				true
			);
		}
	}

	add_action( 'admin_enqueue_scripts', 'karsabt_enqueue_admin_builder_rtl', 99999 );
	add_action( 'admin_print_styles', 'karsabt_enqueue_admin_builder_rtl', 99999 );
}

if ( ! function_exists( 'karsabt_preview_window_css_files_rtl' ) ) {
	/**
	 * Add grid-rtl and shortcode RTL files to ALB preview iframe.
	 *
	 * @param array $css
	 * @return array
	 */
	function karsabt_preview_window_css_files_rtl( $css ) {
		if ( ! karsabt_is_rtl() || ! is_array( $css ) ) {
			return $css;
		}

		$template_url = get_template_directory_uri();
		$min_css      = function_exists( 'avia_minify_extension' ) ? avia_minify_extension( 'css' ) : '';

		$css[ "{$template_url}/css/grid-rtl{$min_css}.css" ] = 1;

		$root = $template_url . '/config-templatebuilder/';

		foreach ( karsabt_get_shortcode_rtl_styles_map() as $path ) {
			$css[ $root . $path ] = 1;
		}

		return $css;
	}

	add_filter( 'avf_preview_window_css_files', 'karsabt_preview_window_css_files_rtl', 20 );
}

if ( ! function_exists( 'karsabt_enqueue_woocommerce_rtl_styles' ) ) {
	/**
	 * Load WooCommerce RTL stylesheet (mirrored rules for shop/single product).
	 */
	function karsabt_enqueue_woocommerce_rtl_styles() {
		if ( ! karsabt_is_rtl() || is_admin() ) {
			return;
		}

		if ( ! wp_style_is( 'avia-woocommerce-css', 'enqueued' ) ) {
			return;
		}

		$template_url = get_template_directory_uri();
		$min_css      = function_exists( 'avia_minify_extension' ) ? avia_minify_extension( 'css' ) : '';
		$ver          = function_exists( 'avia_get_theme_version' ) ? avia_get_theme_version() : '1.0';

		wp_enqueue_style(
			'avia-woocommerce-rtl-css',
			"{$template_url}/config-woocommerce/woocommerce-mod-rtl{$min_css}.css",
			array( 'avia-woocommerce-css' ),
			$ver,
			'all'
		);
	}

	add_action( 'wp_enqueue_scripts', 'karsabt_enqueue_woocommerce_rtl_styles', 99 );
}

if ( ! function_exists( 'karsabt_enqueue_frontend_rtl_fix' ) ) {
	/**
	 * Extra frontend RTL overrides.
	 */
	function karsabt_enqueue_frontend_rtl_fix() {
		if ( ! karsabt_is_rtl() || is_admin() ) {
			return;
		}

		$template_url = get_template_directory_uri();
		$ver          = function_exists( 'avia_get_theme_version' ) ? avia_get_theme_version() : '1.0';

		$deps = array( 'avia-layout', 'avia-rtl' );
		if ( wp_style_is( 'avia-woocommerce-rtl-css', 'enqueued' ) || wp_style_is( 'avia-woocommerce-rtl-css', 'registered' ) ) {
			$deps[] = 'avia-woocommerce-rtl-css';
		} elseif ( wp_style_is( 'avia-woocommerce-css', 'enqueued' ) ) {
			$deps[] = 'avia-woocommerce-css';
		}

		wp_enqueue_style( 'karsabt-rtl-fix', "{$template_url}/css/karsabt-rtl-fix.css", $deps, $ver, 'all' );
	}

	add_action( 'wp_enqueue_scripts', 'karsabt_enqueue_frontend_rtl_fix', 100 );
}

if ( ! function_exists( 'karsabt_replace_admin_styles_with_rtl' ) ) {
	/**
	 * Theme options CSS is physical (left/right), and the RTL copies are either
	 * queued before the LTR files or never queued (modern admin CSS). Swap those
	 * stylesheets for their RTL twins, then load the options-page overrides.
	 *
	 * Runs after page-specific styles are registered and before they are printed.
	 */
	function karsabt_replace_admin_styles_with_rtl() {
		if ( ! is_admin() || ! karsabt_is_rtl() ) {
			return;
		}

		$styles = wp_styles();
		$map    = array(
			'/avia_admin.css'         => '/avia_admin-rtl.css',
			'/avia_admin.min.css'     => '/avia_admin-rtl.min.css',
			'/avia_sidebar.css'       => '/avia_sidebar-rtl.css',
			'/avia_sidebar.min.css'   => '/avia_sidebar-rtl.min.css',
			'/avia_admin_modern.css'  => '/avia_admin_modern-rtl.css',
			'/avia_admin_modern.min.css' => '/avia_admin_modern-rtl.min.css',
			'/avia_global_admin.css'  => '/avia_global_admin-rtl.css',
			'/avia_global_admin.min.css' => '/avia_global_admin-rtl.min.css',
		);

		$rewritten = false;

		foreach ( $styles->registered as $style ) {
			if ( empty( $style->src ) ) {
				continue;
			}

			foreach ( $map as $from => $to ) {
				if ( substr( $style->src, -strlen( $from ) ) !== $from ) {
					continue;
				}

				$style->src = substr( $style->src, 0, -strlen( $from ) ) . $to;
				$style->ver = $style->ver . '.rtl';
				$rewritten  = true;
				break;
			}
		}

		if ( $rewritten ) {
			/*
			 * The folder loader also queues the RTL files themselves, ahead of the
			 * LTR copies. Drop only those duplicates. Other RTL styles (builder, etc.)
			 * stay in the queue.
			 */
			foreach ( array( 'avia_admin-rtl', 'avia_admin-rtl.min', 'avia_sidebar-rtl', 'avia_sidebar-rtl.min' ) as $handle ) {
				wp_dequeue_style( $handle );
			}
		}

		$ver = function_exists( 'avia_get_theme_version' ) ? avia_get_theme_version() : '1.0';

		wp_enqueue_style(
			'karsabt-admin-options-rtl',
			get_template_directory_uri() . '/css/karsabt-admin-options-rtl.css',
			array(),
			$ver . '.rtl2'
		);
	}

	add_action( 'admin_print_styles', 'karsabt_replace_admin_styles_with_rtl', 19 );
}
