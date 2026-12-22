<?php
/**
 * PHPUnit bootstrap: loads only the converter, no WordPress needed.
 *
 * @package AmaniEthiopianDate
 */

define( 'AMANI_ETHIOPIAN_DATE_TESTING', true );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__, 2 ) . '/' );
}

require_once dirname( __DIR__, 2 ) . '/includes/class-amani-ethiopian-date-converter.php';
