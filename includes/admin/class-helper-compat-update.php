<?php
namespace enfold\updates;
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
	 * Returns the main instance of \enfold\updates\helperCompatUpdate to prevent the need to use globals.
	 *
	 * @since 6.0
	 * @return \enfold\updates\helperCompatUpdate
	 */
	function avia_helperCompatUpdate()
	{
		return helperCompatUpdate::instance();
	}

	//	activate class
	avia_helperCompatUpdate();

}

