<?php
/**
 * Who may put raw HTML and script into builder content, and what happens to content from those who may not.
 *
 * Enfold follows WordPress's own rule: a user with the "unfiltered_html" capability (single site:
 * administrators and editors; multisite: super admins) may publish anything. Everyone else gets their
 * content cleaned by WordPress's HTML filter - which WordPress already does to their normal post text,
 * but which the Layout Builder's own copy of the page skipped until 8.3.1.
 *
 *	- At save:    content from untrusted users is cleaned the moment they save it (clean_for_current_user()).
 *	- At display: a narrow safety net for content stored before the fix - Code Block wrappers and manual
 *	              links of untrusted posts lose event handlers and script links (wrapper_for_display(),
 *	              harden_injected()). Content itself is not filtered at display, so pages that untrusted
 *	              site admins built before the update keep working until they are saved again.
 *
 * The rules themselves (tag names, script attributes, template names) live in Avia_Html_Policy.
 *
 * @since 8.3.1
 */
if( ! defined( 'ABSPATH' ) )	{	exit;	}		// Don't load directly

if( ! class_exists( 'Avia_Content_Trust', false ) )
{
	class Avia_Content_Trust
	{
		/**
		 * The Code Block shortcode, same pattern as avia_sc_codeblock::code_block_extraction() so both agree
		 * on where a block starts, what its attributes are and where its body ends.
		 *
		 * @since 8.3.1
		 * @var string
		 */
		const CODEBLOCK_PATTERN = '/\[(\[?)(av_codeblock)(?![\w-])([^\]\/]*(?:\/(?!\])[^\]\/]*)*?)(?:(\/)\]|\](?:([^\[]*+(?:\[(?!\/\2\])[^\[]*+)*+)\[\/\2\])?)(\]?)/s';

		/**
		 * User meta flag: the user's last save had markup removed, show them a notice.
		 *
		 * @since 8.3.1
		 * @var string
		 */
		const NOTICE_META = '_avia_content_cleaned_notice';

		/**
		 * @since 8.3.1
		 * @var Avia_Content_Trust
		 */
		static protected $instance = null;

		/**
		 * Posts whose builder content is being rendered, innermost last.
		 *
		 * @since 8.3.1
		 * @var int[]
		 */
		protected $sources = array();

		/**
		 * @since 8.3.1
		 * @var array				post id => boolean
		 */
		protected $post_cache = array();

		/**
		 * @since 8.3.1
		 * @return Avia_Content_Trust
		 */
		static public function instance()
		{
			if( is_null( Avia_Content_Trust::$instance ) )
			{
				Avia_Content_Trust::$instance = new Avia_Content_Trust();
			}

			return Avia_Content_Trust::$instance;
		}

		/**
		 * @since 8.3.1
		 */
		protected function __construct()
		{
			add_action( 'admin_notices', array( $this, 'handler_admin_notices' ) );
			add_action( 'enqueue_block_editor_assets', array( $this, 'handler_block_editor_notice' ) );
			add_action( 'wp_ajax_avia_content_cleaned_notice', array( $this, 'handler_ajax_cleaned_notice' ) );

			//	display-time safety net for shortcode settings of untrusted content - before shortcodes run
			add_filter( 'avia_builder_precompile', array( $this, 'handler_disarm_attribute_quotes' ), 1, 1 );
			add_filter( 'the_content', array( $this, 'handler_disarm_attribute_quotes' ), 5, 1 );
		}

		/**
		 * May this user publish raw HTML and script?
		 *
		 * @since 8.3.1
		 * @param WP_User|int|null $user			null = the current user
		 * @return boolean
		 */
		public function user_is_trusted( $user = null )
		{
			if( is_null( $user ) )
			{
				$user = wp_get_current_user();
			}
			else if( ! $user instanceof WP_User )
			{
				$user = get_userdata( (int) $user );
			}

			$trusted = $user instanceof WP_User && $user->exists() && user_can( $user, 'unfiltered_html' );

			/**
			 * Widen or narrow who counts as trusted with raw HTML in builder content - e.g. trust a
			 * multisite's site administrators the way a single site trusts its administrators:
			 *
			 *		add_filter( 'avf_trust_unfiltered_html', function( $trusted, $user ) {
			 *			return $trusted || ( $user instanceof WP_User && user_can( $user, 'manage_options' ) );
			 *		}, 10, 2 );
			 *
			 * @since 8.3.1
			 * @param boolean $trusted
			 * @param WP_User|false $user
			 * @return boolean
			 */
			return (bool) apply_filters( 'avf_trust_unfiltered_html', $trusted, $user );
		}

		/**
		 * Is a post's content trusted? Both its author and the last person who saved it must be trusted,
		 * so neither handing a page to an untrusted author nor changing the author field raises trust.
		 *
		 * @since 8.3.1
		 * @param WP_Post|int $post
		 * @return boolean
		 */
		public function post_is_trusted( $post )
		{
			$post = get_post( $post );

			if( ! $post instanceof WP_Post )
			{
				return false;
			}

			if( ! isset( $this->post_cache[ $post->ID ] ) )
			{
				$last = get_post_meta( $post->ID, '_edit_last', true );

				$this->post_cache[ $post->ID ] = $this->user_is_trusted( (int) $post->post_author ) && ( empty( $last ) || $this->user_is_trusted( (int) $last ) );
			}

			return $this->post_cache[ $post->ID ];
		}

		/**
		 * Start rendering the builder content of a post.
		 *
		 * @since 8.3.1
		 * @param int $post_id
		 */
		public function push_source( $post_id )
		{
			$this->sources[] = (int) $post_id;
		}

		/**
		 * Done rendering the innermost post.
		 *
		 * @since 8.3.1
		 */
		public function pop_source()
		{
			array_pop( $this->sources );
		}

		/**
		 * Is the content being rendered right now trusted? Content outside any post - widgets, theme
		 * options, menus - is written by administrators and counts as trusted.
		 *
		 * @since 8.3.1
		 * @return boolean
		 */
		public function current_is_trusted()
		{
			$post_id = ! empty( $this->sources ) ? end( $this->sources ) : get_the_ID();

			return empty( $post_id ) ? true : $this->post_is_trusted( $post_id );
		}

		/**
		 * Clean builder content the current user is saving, if WordPress does not trust them with raw HTML.
		 *
		 * @since 8.3.1
		 * @param string $content
		 * @param boolean $slashed				true for values straight from $_POST
		 * @return string
		 */
		public function clean_for_current_user( $content, $slashed = false )
		{
			if( ! is_string( $content ) || '' === $content || $this->user_is_trusted() )
			{
				return $content;
			}

			$raw = $slashed ? wp_unslash( $content ) : $content;
			$clean = $this->clean_builder_content( $raw );

			if( $clean !== $raw )
			{
				$this->remember_notice();
			}

			return $slashed ? wp_slash( $clean ) : $clean;
		}

		/**
		 * What an untrusted user's builder content looks like once cleaned: WordPress's post HTML filter,
		 * plus the two places it cannot see because they are shortcode attributes rather than HTML -
		 * Code Block wrappers and manual links. Code Blocks that show their code as text keep it.
		 *
		 * @since 8.3.1
		 * @param string $content
		 * @return string
		 */
		public function clean_builder_content( $content )
		{
			$kept = array();

			$content = $this->protect_escaped_code_blocks( $content, $kept );
			$content = $this->clean_code_block_wrappers( $content, 'save' );
			$content = $this->clean_manual_links( $content );
			$content = $this->disarm_attribute_quotes( $content );
			$content = wp_kses_post( $content );

			return strtr( $content, $kept );
		}

		/**
		 * Display-time safety net for content another post contributes to the page (custom layouts,
		 * post content element): if that post is not trusted, its wrappers and links get the same
		 * treatment as untrusted content of the page itself.
		 *
		 * @since 8.3.1
		 * @param string $content
		 * @param WP_Post|int $source_post
		 * @return string
		 */
		public function harden_injected( $content, $source_post )
		{
			if( ! is_string( $content ) || '' === $content || $this->post_is_trusted( $source_post ) )
			{
				return $content;
			}

			return $this->disarm_attribute_quotes( $this->clean_manual_links( $this->clean_code_block_wrappers( $content, 'display' ) ) );
		}

		/**
		 * Filter callback: disarm quotes in the shortcode settings of the content about to be rendered, if that
		 * content is not trusted.
		 *
		 * @since 8.3.1
		 * @param string $content
		 * @return string
		 */
		public function handler_disarm_attribute_quotes( $content )
		{
			if( ! is_string( $content ) || false === strpos( $content, '="' ) || $this->current_is_trusted() )
			{
				return $content;
			}

			return $this->disarm_attribute_quotes( $content );
		}

		/**
		 * Most element settings end up inside single-quoted HTML attributes (class='...', href='...'). A straight
		 * single quote inside a setting would end that attribute and let the rest of the setting become an event
		 * handler. The builder never writes straight single quotes into settings (it turns them into typographic
		 * ones), so the only way one gets there is a shortcode written by hand - in a double-quoted setting.
		 * Those quotes become &#039;, which browsers show as the same apostrophe but which cannot end an attribute.
		 *
		 * Single-quoted settings cannot contain a single quote, and their double quotes are legitimate (HTML inside
		 * a setting), so they are left alone; double-quoted HTML attributes are escaped where they are printed.
		 *
		 * @since 8.3.1
		 * @param string $content
		 * @return string
		 */
		public function disarm_attribute_quotes( $content )
		{
			if( ! is_string( $content ) || false === strpos( $content, '="' ) || false === strpos( $content, '[' ) )
			{
				return $content;
			}

			return preg_replace_callback( '/\[(\[?)([\w-]+)(\s[^\]\/]*(?:\/(?!\])[^\]\/]*)*?)(\/?)\]/', function( $m )
			{
				if( ! shortcode_exists( $m[2] ) || false === strpos( $m[3], "'" ) )
				{
					return $m[0];
				}

				$atts = preg_replace_callback( '/([\w-]+)(\s*=\s*)"([^"]*)"/', function( $a )
				{
					return $a[1] . $a[2] . '"' . str_replace( "'", '&#039;', $a[3] ) . '"';
				}, $m[3] );

				return '[' . $m[1] . $m[2] . $atts . $m[4] . ']';
			}, $content );
		}

		/**
		 * An address entered by a writer (a manual link, a portfolio "custom link"), ready to go inside an HTML
		 * attribute. Characters that would end the attribute are always encoded. If the content it belongs to is
		 * not trusted, script links (javascript: and similar) are removed as well; trusted content keeps them, so
		 * administrators' print buttons and menu triggers keep working.
		 *
		 * @since 8.3.1
		 * @param string $url
		 * @param WP_Post|int|null $post				the post the address belongs to - null: the content being rendered
		 * @return string
		 */
		public function url_for_output( $url, $post = null )
		{
			$trusted = is_null( $post ) ? $this->current_is_trusted() : $this->post_is_trusted( $post );

			return $trusted ? Avia_Html_Policy::encode_attribute_breakers( $url ) : esc_url( $url );
		}

		/**
		 * The Code Block wrapper as it is printed: unchanged for trusted content, cleaned for untrusted.
		 *
		 * @since 8.3.1
		 * @param string $tag
		 * @param string $attributes
		 * @return array					[ tag, attributes ] - tag '' means: no wrapper
		 */
		public function wrapper_for_display( $tag, $attributes )
		{
			if( $this->current_is_trusted() )
			{
				return array( $tag, $attributes );
			}

			return $this->clean_wrapper( $tag, $attributes, 'display' );
		}

		/**
		 * Clean one Code Block wrapper.
		 *
		 *	'save'     the strict rule for new content: any tag WordPress lets untrusted users use in posts (or a
		 *	           custom element), with the attributes WordPress allows on it.
		 *	'display'  the narrow rule for content stored before the fix: any tag but <base>, <link>, <meta>;
		 *	           every attribute but event handlers, srcdoc, script styles and script links.
		 *
		 * @since 8.3.1
		 * @param string $tag
		 * @param string $attributes
		 * @param string $mode				'save' | 'display'
		 * @return array					[ tag, attributes ]
		 */
		public function clean_wrapper( $tag, $attributes, $mode )
		{
			$tag = strtolower( trim( (string) $tag ) );

			if( ! Avia_Html_Policy::is_tag_name( $tag ) )
			{
				return array( '', '' );
			}

			if( 'save' == $mode )
			{
				$allowed = wp_kses_allowed_html( 'post' );

				if( ! isset( $allowed[ $tag ] ) && ! Avia_Html_Policy::is_custom_element( $tag ) )
				{
					return array( '', '' );
				}

				$rules = isset( $allowed[ $tag ] ) ? $allowed[ $tag ] : $allowed['div'];
				$probe = wp_kses( "<{$tag} " . trim( (string) $attributes ) . '>', array( $tag => $rules ) );
				$attributes = preg_match( '/^<[a-z0-9-]+\s*(.*?)\s*\/?>$/is', $probe, $m ) ? $m[1] : '';
			}
			else if( Avia_Html_Policy::is_display_blocked_wrapper( $tag ) )
			{
				return array( '', '' );
			}

			return array( $tag, $this->clean_attributes( $attributes ) );
		}

		/**
		 * Rebuild an attribute string without anything that runs script.
		 *
		 * @since 8.3.1
		 * @param string $attributes
		 * @return string
		 */
		protected function clean_attributes( $attributes )
		{
			$out = array();

			foreach( wp_kses_hair( (string) $attributes, wp_allowed_protocols() ) as $attr )
			{
				$name = strtolower( $attr['name'] );

				if( Avia_Html_Policy::is_script_attribute( $name ) || ! preg_match( '/^[a-z_:][a-z0-9_.:-]*\z/', $name ) )
				{
					continue;
				}

				if( 'y' == $attr['vless'] )
				{
					$out[] = $name;
					continue;
				}

				$value = wp_kses_decode_entities( html_entity_decode( $attr['value'], ENT_QUOTES, 'UTF-8' ) );

				if( 'style' == $name && Avia_Html_Policy::is_unsafe_style( $value ) )
				{
					continue;
				}

				if( in_array( $name, wp_kses_uri_attributes(), true ) )
				{
					$value = wp_kses_bad_protocol( $value, wp_allowed_protocols() );
				}

				$out[] = $name . '="' . esc_attr( $value ) . '"';
			}

			return implode( ' ', $out );
		}

		/**
		 * Clean the wrapper settings of every Code Block in builder content.
		 *
		 * @since 8.3.1
		 * @param string $content
		 * @param string $mode				'save' | 'display'
		 * @return string
		 */
		public function clean_code_block_wrappers( $content, $mode )
		{
			if( false === strpos( $content, '[av_codeblock' ) )
			{
				return $content;
			}

			return preg_replace_callback( self::CODEBLOCK_PATTERN, function( $m ) use ( $mode )
			{
				$atts = shortcode_parse_atts( $m[3] );

				if( ! is_array( $atts ) || empty( $atts['wrapper_element'] ) )
				{
					return $m[0];
				}

				$given = isset( $atts['wrapper_element_attributes'] ) ? $atts['wrapper_element_attributes'] : '';
				list( $tag, $attributes ) = $this->clean_wrapper( $atts['wrapper_element'], $given, $mode );

				$new_atts = $this->replace_shortcode_attribute( $m[3], 'wrapper_element', $tag );
				$new_atts = $this->replace_shortcode_attribute( $new_atts, 'wrapper_element_attributes', $attributes );

				return str_replace( '[' . $m[1] . $m[2] . $m[3], '[' . $m[1] . $m[2] . $new_atts, $m[0] );
			}, $content );
		}

		/**
		 * Neutralise manual links ("manually,<address>") in shortcode attributes: script protocols are
		 * removed and characters that could end the attribute are percent-encoded. Ordinary addresses,
		 * mail and phone links are unchanged.
		 *
		 * @since 8.3.1
		 * @param string $content
		 * @return string
		 */
		public function clean_manual_links( $content )
		{
			if( false === strpos( $content, 'manually,' ) )
			{
				return $content;
			}

			return preg_replace_callback( '/(=\s*)(["\'])manually,(.*?)\2/s', function( $m )
			{
				$url = wp_kses_bad_protocol( wp_kses_decode_entities( $m[3] ), wp_allowed_protocols() );

				return $m[1] . $m[2] . 'manually,' . Avia_Html_Policy::encode_url_breakers( $url ) . $m[2];
			}, $content );
		}

		/**
		 * Swap the bodies of Code Blocks that show code as text (snippet mode, escape-HTML mode) for
		 * placeholders, so the HTML filter cannot eat the example code. They are escaped at display anyway.
		 *
		 * @since 8.3.1
		 * @param string $content
		 * @param array $kept				filled with placeholder => body
		 * @return string
		 */
		protected function protect_escaped_code_blocks( $content, array &$kept )
		{
			if( false === strpos( $content, '[av_codeblock' ) )
			{
				return $content;
			}

			$salt = wp_generate_password( 12, false );

			return preg_replace_callback( self::CODEBLOCK_PATTERN, function( $m ) use ( &$kept, $salt )
			{
				$atts = shortcode_parse_atts( $m[3] );
				$body = isset( $m[5] ) ? $m[5] : '';

				$escaped = is_array( $atts ) && ( ( isset( $atts['codeblock_type'] ) && 'snippet' == $atts['codeblock_type'] ) || ! empty( $atts['escape_html'] ) );

				if( ! $escaped || '' === $body )
				{
					return $m[0];
				}

				$key = '%%avia-kept-' . $salt . '-' . count( $kept ) . '%%';
				$kept[ $key ] = $body;

				return '[' . $m[1] . $m[2] . $m[3] . ']' . $key . '[/' . $m[2] . ']' . ( isset( $m[6] ) ? $m[6] : '' );
			}, $content );
		}

		/**
		 * Set one attribute in a shortcode attribute string, single-quoted the way the builder writes them.
		 * The value never contains a straight single quote or square bracket (esc_attr() and the tag rule
		 * see to that), so it cannot end the attribute or the shortcode.
		 *
		 * @since 8.3.1
		 * @param string $atts
		 * @param string $name
		 * @param string $value
		 * @return string
		 */
		protected function replace_shortcode_attribute( $atts, $name, $value )
		{
			$value = str_replace( array( "'", '[', ']' ), array( '&#039;', '&#91;', '&#93;' ), $value );
			$pattern = '/(\s)' . preg_quote( $name, '/' ) . '\s*=\s*("[^"]*"|\'[^\']*\'|[^\s\'"\]]+)/';

			if( preg_match( $pattern, $atts ) )
			{
				return preg_replace_callback( $pattern, function( $m ) use ( $name, $value )
				{
					return $m[1] . $name . "='" . $value . "'";
				}, $atts, 1 );
			}

			return '' === $value ? $atts : rtrim( $atts ) . " {$name}='{$value}'";
		}

		/**
		 * Remember to tell the user that their save had markup removed.
		 *
		 * @since 8.3.1
		 */
		protected function remember_notice()
		{
			$user_id = get_current_user_id();

			if( $user_id )
			{
				update_user_meta( $user_id, self::NOTICE_META, time() );
			}
		}

		/**
		 * Tell a user, once, after a save that had markup removed - so a missing script is never a mystery.
		 *
		 * @since 8.3.1
		 */
		public function handler_admin_notices()
		{
			$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

			//	the block editor does not show these notices - handler_block_editor_notice() covers it
			if( $screen instanceof WP_Screen && $screen->is_block_editor() )
			{
				return;
			}

			$msg = $this->take_notice();

			if( '' != $msg )
			{
				echo '<div class="notice notice-warning is-dismissible"><p>' . esc_html( $msg ) . '</p></div>';
			}
		}

		/**
		 * The same notice in the block editor, through its own notice area. The block editor saves in the
		 * background and then loads the edit page unseen, so the page asks for the notice itself - when it
		 * opens and after every save - instead of having it printed into the page.
		 *
		 * @since 8.3.1
		 */
		public function handler_block_editor_notice()
		{
			if( $this->user_is_trusted() )
			{
				return;
			}

			$url = add_query_arg( array(
							'action'		=> 'avia_content_cleaned_notice',
							'_ajax_nonce'	=> wp_create_nonce( 'avia_content_cleaned_notice' )
						), admin_url( 'admin-ajax.php' ) );

			$script  = '( function( wp ) {';
			$script .=		'var url = ' . wp_json_encode( $url ) . ', saving = false;';
			$script .=		'var ask = function() {';
			$script .=			'window.fetch( url, { credentials: "same-origin" } ).then( function( r ) { return r.json(); } ).then( function( res ) {';
			$script .=				'if( res && res.message ) { wp.data.dispatch( "core/notices" ).createWarningNotice( res.message, { id: "avia-content-cleaned", isDismissible: true } ); }';
			$script .=			'} ).catch( function() {} );';
			$script .=		'};';
			$script .=		'wp.domReady( function() {';
			$script .=			'ask();';
			$script .=			'wp.data.subscribe( function() {';
			$script .=				'var edit = wp.data.select( "core/edit-post" ), now = !! ( edit && edit.isSavingMetaBoxes && edit.isSavingMetaBoxes() );';
			$script .=				'if( saving && ! now ) { ask(); }';
			$script .=				'saving = now;';
			$script .=			'} );';
			$script .=		'} );';
			$script .= '} )( window.wp );';

			wp_add_inline_script( 'wp-edit-post', $script );
		}

		/**
		 * Ajax: the pending notice for the block editor, used up by this request.
		 *
		 * @since 8.3.1
		 */
		public function handler_ajax_cleaned_notice()
		{
			check_ajax_referer( 'avia_content_cleaned_notice' );

			wp_send_json( array( 'message' => $this->take_notice() ) );
		}

		/**
		 * The pending notice for the current user, if any - shown once, then forgotten.
		 *
		 * @since 8.3.1
		 * @return string
		 */
		protected function take_notice()
		{
			$user_id = get_current_user_id();

			if( ! $user_id || ! get_user_meta( $user_id, self::NOTICE_META, true ) )
			{
				return '';
			}

			delete_user_meta( $user_id, self::NOTICE_META );

			return __( 'Some code was removed when you saved: your user role may not publish scripts, iframes or other raw HTML in the Layout Builder. WordPress removes the same code from normal posts by users with your role. Ask an administrator to add it for you.', 'avia_framework' );
		}

		/**
		 * The notice shown in the Code Block window for users whose scripts will be removed.
		 *
		 * @since 8.3.1
		 * @return string				empty for trusted users
		 */
		public function code_block_notice()
		{
			if( $this->user_is_trusted() )
			{
				return '';
			}

			return __( 'Your user role may not publish raw HTML: scripts, iframes, event handlers and similar code are removed when you save. Code shown as a snippet or with HTML escaped is kept as text.', 'avia_framework' );
		}
	}

	/**
	 * Returns the main instance of Avia_Content_Trust
	 *
	 * @since 8.3.1
	 * @return Avia_Content_Trust
	 */
	function Avia_Content_Trust()
	{
		return Avia_Content_Trust::instance();
	}
}
