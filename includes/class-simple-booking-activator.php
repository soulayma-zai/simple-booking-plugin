<?php

/**
 * Fired during plugin activation
 *
 * @link       https://nothing.com
 * @since      1.0.0
 *
 * @package    Simple_Booking
 * @subpackage Simple_Booking/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Simple_Booking
 * @subpackage Simple_Booking/includes
 * @author     Soulayma Zai elamri <zaielamrisoulayma@gmail.com>
 */
class Simple_Booking_Activator {

	/**
	 * Create the custom bookings table during plugin activation.
	 *
	 * Creates a table to store booking records with date, time, and customer information.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		global $wpdb;
		$charset_collate = $wpdb->get_charset_collate();
		$table_name = $wpdb->prefix . 'simple_bookings';

		$sql = "CREATE TABLE IF NOT EXISTS $table_name (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
			booking_date DATE NOT NULL,
			booking_time TIME NOT NULL,
			name VARCHAR(255) NOT NULL,
			email VARCHAR(255) NOT NULL,
			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
			UNIQUE KEY unique_slot (booking_date, booking_time)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}

}
