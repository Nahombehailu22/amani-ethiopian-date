<?php
/**
 * Plugin Name:       Ethiopian Date Block
 * Plugin URI:        https://github.com/Nahombehailu22/ethiopian-date-block
 * Description:       A block that shows today's date, or a date you pick, in the Ethiopian calendar with Amharic (Ge'ez script) or English month names.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Nahom Behailu Geremew
 * Author URI:        https://profiles.wordpress.org/nahombehailu22/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       ethiopian-date-block
 *
 * @package EthiopianDateBlock
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ETHIOPIAN_DATE_BLOCK_VERSION', '1.0.0' );
define( 'ETHIOPIAN_DATE_BLOCK_DIR', plugin_dir_path( __FILE__ ) );

require_once ETHIOPIAN_DATE_BLOCK_DIR . 'includes/class-ethiopian-date-block-converter.php';
require_once ETHIOPIAN_DATE_BLOCK_DIR . 'includes/functions.php';

/**
 * Registers the block from the built block.json.
 *
 * @return void
 */
function ethiopian_date_block_register() {
	// Script translations are set up automatically from "textdomain" in block.json.
	register_block_type( ETHIOPIAN_DATE_BLOCK_DIR . 'build/today' );
}
add_action( 'init', 'ethiopian_date_block_register' );
