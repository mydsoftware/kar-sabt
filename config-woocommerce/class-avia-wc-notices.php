<?php
/**
 * Clears WooCommerce's stored shop notices without crashing where there is no shop session.
 *
 * WooCommerce keeps notices ("Product added to your cart") in the visitor's session. Requests
 * that never start one - the WordPress REST API, WP-CLI, cron - leave WC()->session empty, and
 * wc_clear_notices() then fails with a fatal error. WooCommerce guards its own reading and printing
 * of notices this way, but not clearing.
 *
 * @since 8.3.2
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly

if( ! class_exists( 'Avia_WC_Notices', false ) )
{
	class Avia_WC_Notices
	{
		/**
		 * Clear the stored notices when this request has a shop session.
		 *
		 * @since 8.3.2
		 * @return boolean				true when the notices were cleared
		 */
		static public function clear()
		{
			if( ! function_exists( 'wc_clear_notices' ) || ! function_exists( 'WC' ) )
			{
				return false;
			}

			if( ! self::has_session( WC() ) )
			{
				return false;
			}

			wc_clear_notices();

			return true;
		}

		/**
		 * Whether the WooCommerce main object carries a session to clear notices from.
		 *
		 * @since 8.3.2
		 * @param object|null $woocommerce			WC()
		 * @return boolean
		 */
		static public function has_session( $woocommerce )
		{
			return is_object( $woocommerce ) && isset( $woocommerce->session ) && is_object( $woocommerce->session );
		}
	}
}
