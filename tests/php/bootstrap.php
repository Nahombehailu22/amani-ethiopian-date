<?php
/**
 * PHPUnit bootstrap: loads only the converter, no WordPress needed.
 *
 * @package EthiopianDateBlock
 */

define( 'ETHIOPIAN_DATE_BLOCK_TESTING', true );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__, 2 ) . '/' );
}

require_once dirname( __DIR__, 2 ) . '/includes/class-ethiopian-date-block-converter.php';
