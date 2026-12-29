<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Kar-Sabt demo catalog extension point.
 *
 * Vendor-hosted demo packages have been removed. First-party demo packages
 * can be registered through the karsabt_demo_import_elements filter.
 *
 * @maintained_by MYD Software
 */

global $avia_elements;

$karsabt_demo_elements = apply_filters( 'karsabt_demo_import_elements', array() );

if ( is_array( $karsabt_demo_elements ) ) {
	$avia_elements = array_merge( (array) $avia_elements, $karsabt_demo_elements );
}
