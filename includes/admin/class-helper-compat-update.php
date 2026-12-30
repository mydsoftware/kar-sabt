<?php
namespace karsabt\updates;
/**
 * This file holds all hooks to keep options, .... compatible between theme versions
 *
 * @since 6.0				moved from helper-compat-update.php and modified to class
 */
if( ! defined( 'ABSPATH' ) ) {  exit;  }    // Exit if accessed directly


if( ! class_exists( __NAMESPACE__ . '\helperCompatUpdate', false ) )
{
	class helperCompatUpdate
	{



	}

	/**
	 * Returns the main instance of \karsabt\updates\helperCompatUpdate to prevent the need to use globals.
	 *
	 * @since 6.0
	 * @return \karsabt\updates\helperCompatUpdate
	 */
	function karsabt_helperCompatUpdate()
	{
		return helperCompatUpdate::instance();
	}

	// Activate only when the singleton implementation is available in this distribution.
	if ( method_exists( helperCompatUpdate::class, 'instance' ) )
	{
		karsabt_helperCompatUpdate();
	}

}

