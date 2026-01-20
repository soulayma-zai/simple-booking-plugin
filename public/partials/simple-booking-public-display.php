<?php

/**
 * Provide a public-facing view for the plugin
 *
 * This file is used to markup the public-facing aspects of the plugin.
 *
 * @link       https://nothing.com
 * @since      1.0.0
 *
 * @package    Simple_Booking
 * @subpackage Simple_Booking/public/partials
 */
?>

<div id="simple-booking-form" class="simple-booking-container">
	<form id="simple-booking-submit" method="post">
		<?php wp_nonce_field( 'simple_booking_nonce', 'simple_booking_nonce' ); ?>

		<div class="form-group">
			<label for="booking_date"><?php esc_html_e( 'Date', 'simple-booking' ); ?></label>
			<input type="date" id="booking_date" name="booking_date" required 
				min="<?php echo esc_attr( date( 'Y-m-d' ) ); ?>" />
		</div>

		<div class="form-group">
			<label for="booking_time"><?php esc_html_e( 'Time', 'simple-booking' ); ?></label>
			<select id="booking_time" name="booking_time" required>
				<option value=""><?php esc_html_e( 'Select a time', 'simple-booking' ); ?></option>
			</select>
		</div>

		<div class="form-group">
			<label for="booking_name"><?php esc_html_e( 'Name', 'simple-booking' ); ?></label>
			<input type="text" id="booking_name" name="booking_name" required />
		</div>

		<div class="form-group">
			<label for="booking_email"><?php esc_html_e( 'Email', 'simple-booking' ); ?></label>
			<input type="email" id="booking_email" name="booking_email" required />
		</div>

		<button type="submit" class="booking-submit-btn"><?php esc_html_e( 'Book Now', 'simple-booking' ); ?></button>
		<div id="booking-message"></div>
	</form>
</div>

