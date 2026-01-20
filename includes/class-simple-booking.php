<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://nothing.com
 * @since      1.0.0
 *
 * @package    Simple_Booking
 * @subpackage Simple_Booking/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Simple_Booking
 * @subpackage Simple_Booking/includes
 * @author     Soulayma Zai elamri <zaielamrisoulayma@gmail.com>
 */
class Simple_Booking {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Simple_Booking_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'SIMPLE_BOOKING_VERSION' ) ) {
			$this->version = SIMPLE_BOOKING_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->plugin_name = 'simple-booking';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();
		$this->define_ajax_hooks();

	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - Simple_Booking_Loader. Orchestrates the hooks of the plugin.
	 * - Simple_Booking_i18n. Defines internationalization functionality.
	 * - Simple_Booking_Admin. Defines all hooks for the admin area.
	 * - Simple_Booking_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-simple-booking-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-simple-booking-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-simple-booking-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-simple-booking-public.php';

		$this->loader = new Simple_Booking_Loader();

	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the Simple_Booking_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {

		$plugin_i18n = new Simple_Booking_i18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {

		$plugin_admin = new Simple_Booking_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_admin_menu' );
		$this->loader->add_action( 'admin_init', $plugin_admin, 'register_settings' );

	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {

		$plugin_public = new Simple_Booking_Public( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
		$this->loader->add_action( 'init', $plugin_public, 'register_shortcode' );

	}

	/**
	 * Register all AJAX hooks for the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_ajax_hooks() {
		$this->loader->add_action( 'wp_ajax_get_available_slots', $this, 'ajax_get_available_slots' );
		$this->loader->add_action( 'wp_ajax_nopriv_get_available_slots', $this, 'ajax_get_available_slots' );
		$this->loader->add_action( 'wp_ajax_submit_booking', $this, 'ajax_submit_booking' );
		$this->loader->add_action( 'wp_ajax_nopriv_submit_booking', $this, 'ajax_submit_booking' );
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    Simple_Booking_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}

	/**
	 * Check if a time slot is available for booking.
	 *
	 * @since     1.0.0
	 * @param     string    $date    Date in YYYY-MM-DD format.
	 * @param     string    $time    Time in HH:MM:SS format.
	 * @return    bool               True if slot is available, false otherwise.
	 */
	public function check_availability( $date, $time ) {
		global $wpdb;
		$table_name = $wpdb->prefix . 'simple_bookings';

		$existing = $wpdb->get_row( $wpdb->prepare(
			"SELECT id FROM $table_name WHERE booking_date = %s AND booking_time = %s",
			$date,
			$time
		) );

		return $existing === null;
	}

	/**
	 * Insert a new booking into the database.
	 *
	 * @since     1.0.0
	 * @param     string    $date     Date in YYYY-MM-DD format.
	 * @param     string    $time     Time in HH:MM:SS format.
	 * @param     string    $name     Customer name.
	 * @param     string    $email    Customer email.
	 * @return    bool               True on success, false on failure.
	 */
	public function insert_booking( $date, $time, $name, $email ) {
		// Check availability first
		if ( ! $this->check_availability( $date, $time ) ) {
			return false;
		}

		global $wpdb;
		$table_name = $wpdb->prefix . 'simple_bookings';

		$result = $wpdb->insert(
			$table_name,
			array(
				'booking_date' => $date,
				'booking_time' => $time,
				'name'         => sanitize_text_field( $name ),
				'email'        => sanitize_email( $email ),
			),
			array( '%s', '%s', '%s', '%s' )
		);

		return $result !== false;
	}

	/**
	 * Get the available time slots for a given date.
	 *
	 * @since     1.0.0
	 * @param     string    $date    Date in YYYY-MM-DD format.
	 * @return    array             Array of available times in HH:MM format.
	 */
	public function get_available_slots( $date ) {
		// Get settings
		$working_days = get_option( 'simple_booking_working_days', array() );
		$start_time = get_option( 'simple_booking_start_time', '09:00' );
		$end_time = get_option( 'simple_booking_end_time', '17:00' );
		$slot_duration = (int) get_option( 'simple_booking_slot_duration', 30 );

		// Check if date is a working day
		$day_of_week = date( 'N', strtotime( $date ) ); // 1 = Monday, 7 = Sunday
		if ( ! in_array( $day_of_week, $working_days, true ) ) {
			return array();
		}

		// Generate all possible slots
		$all_slots = array();
		$current = new DateTime( $date . ' ' . $start_time );
		$end = new DateTime( $date . ' ' . $end_time );

		while ( $current < $end ) {
			$all_slots[] = $current->format( 'H:i:s' );
			$current->modify( '+' . $slot_duration . ' minutes' );
		}

		// Get booked slots
		global $wpdb;
		$table_name = $wpdb->prefix . 'simple_bookings';
		$booked = $wpdb->get_col( $wpdb->prepare(
			"SELECT booking_time FROM $table_name WHERE booking_date = %s",
			$date
		) );

		// Return only available slots
		$available = array();
		foreach ( $all_slots as $slot ) {
			if ( ! in_array( $slot, $booked, true ) ) {
				$available[] = $slot;
			}
		}

		return $available;
	}

	/**
	 * AJAX handler to fetch available slots for a given date.
	 *
	 * @since    1.0.0
	 */
	public function ajax_get_available_slots() {
		check_ajax_referer( 'simple_booking_nonce', 'nonce' );

		$date = isset( $_POST['date'] ) ? sanitize_text_field( wp_unslash( $_POST['date'] ) ) : '';

		if ( empty( $date ) ) {
			wp_send_json_error( array( 'message' => 'Invalid date' ) );
		}

		$slots = $this->get_available_slots( $date );

		wp_send_json_success( array( 'slots' => $slots ) );
	}

	/**
	 * AJAX handler to submit a booking.
	 *
	 * @since    1.0.0
	 */
	public function ajax_submit_booking() {
		check_ajax_referer( 'simple_booking_nonce', 'nonce' );

		$date  = isset( $_POST['date'] ) ? sanitize_text_field( wp_unslash( $_POST['date'] ) ) : '';
		$time  = isset( $_POST['time'] ) ? sanitize_text_field( wp_unslash( $_POST['time'] ) ) : '';
		$name  = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';

		if ( empty( $date ) || empty( $time ) || empty( $name ) || empty( $email ) ) {
			wp_send_json_error( array( 'message' => 'All fields are required' ) );
		}

		$result = $this->insert_booking( $date, $time, $name, $email );

		if ( $result ) {
			wp_send_json_success( array( 'message' => 'Booking confirmed!' ) );
		} else {
			wp_send_json_error( array( 'message' => 'This time slot is no longer available' ) );
		}
	}

}
