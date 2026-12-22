<?php
/**
 * Plugin Name:       Amani Ethiopian Date
 * Plugin URI:        https://github.com/Nahombehailu22/amani-ethiopian-date
 * Description:       A block that shows today's date, or a date you pick, in the Ethiopian calendar with Amharic (Ge'ez script) or English month names.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Nahom Behailu Geremew
 * Author URI:        https://profiles.wordpress.org/nahombehailu22/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       amani-ethiopian-date
 *
 * @package AmaniEthiopianDate
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AMANI_ETHIOPIAN_DATE_VERSION', '1.0.0' );
define( 'AMANI_ETHIOPIAN_DATE_DIR', plugin_dir_path( __FILE__ ) );

require_once AMANI_ETHIOPIAN_DATE_DIR . 'includes/class-amani-ethiopian-date-converter.php';
require_once AMANI_ETHIOPIAN_DATE_DIR . 'includes/functions.php';

/**
 * Registers the block from the built block.json.
 *
 * @return void
 */
function amani_ethiopian_date_register() {
	// Script translations are set up automatically from "textdomain" in block.json.
	register_block_type( AMANI_ETHIOPIAN_DATE_DIR . 'build/today' );
}
add_action( 'init', 'amani_ethiopian_date_register' );
