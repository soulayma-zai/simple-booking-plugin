<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://nothing.com
 * @since      1.0.0
 *
 * @package    Simple_Booking
 * @subpackage Simple_Booking/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Simple_Booking
 * @subpackage Simple_Booking/admin
 * @author     Soulayma Zai elamri <zaielamrisoulayma@gmail.com>
 */
class Simple_Booking_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Simple_Booking_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Simple_Booking_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/simple-booking-admin.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Simple_Booking_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Simple_Booking_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/simple-booking-admin.js', array( 'jquery' ), $this->version, false );

	}

	/**
	 * Add the admin menu and register settings.
	 *
	 * @since    1.0.0
	 */
	public function add_admin_menu() {
		add_menu_page(
			'Bookings',
			'Bookings',
			'manage_options',
			'simple-booking',
			array( $this, 'display_admin_page' ),
			'dashicons-calendar-alt',
			6
		);
	}

	/**
	 * Register plugin settings.
	 *
	 * @since    1.0.0
	 */
	public function register_settings() {
		register_setting( 'simple_booking_settings', 'simple_booking_working_days' );
		register_setting( 'simple_booking_settings', 'simple_booking_start_time' );
		register_setting( 'simple_booking_settings', 'simple_booking_end_time' );
		register_setting( 'simple_booking_settings', 'simple_booking_slot_duration' );
	}

	/**
	 * Display the admin settings page.
	 *
	 * @since    1.0.0
	 */
	public function display_admin_page() {
		include plugin_dir_path( dirname( __FILE__ ) ) . 'admin/partials/simple-booking-admin-display.php';
	}

}
