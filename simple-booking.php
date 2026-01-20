<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://nothing.com
 * @since             1.0.0
 * @package           Simple_Booking
 *
 * @wordpress-plugin
 * Plugin Name:       booking system
 * Plugin URI:        https://nothing.com
 * Description:       a custom booking plugin
 * Version:           1.0.0
 * Author:            Soulayma Zai elamri
 * Author URI:        https://nothing.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       simple-booking
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'SIMPLE_BOOKING_VERSION', '1.0.0' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-simple-booking-activator.php
 */
function activate_simple_booking() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-simple-booking-activator.php';
	Simple_Booking_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-simple-booking-deactivator.php
 */
function deactivate_simple_booking() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-simple-booking-deactivator.php';
	Simple_Booking_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_simple_booking' );
register_deactivation_hook( __FILE__, 'deactivate_simple_booking' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-simple-booking.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_simple_booking() {

	$plugin = new Simple_Booking();
	$plugin->run();

}
run_simple_booking();
