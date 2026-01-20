<?php

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://nothing.com
 * @since      1.0.0
 *
 * @package    Simple_Booking
 * @subpackage Simple_Booking/admin/partials
 */
?>

<div class="wrap">
	<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

	<form action="options.php" method="post">
		<?php settings_fields( 'simple_booking_settings' ); ?>

		<table class="form-table">
			<tr>
				<th scope="row">
					<label><?php esc_html_e( 'Working Days', 'simple-booking' ); ?></label>
				</th>
				<td>
					<?php
					$days = array( 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday' );
					$working_days = get_option( 'simple_booking_working_days', array() );
					?>
					<?php foreach ( $days as $day_num => $day_name ) : ?>
						<label>
							<input type="checkbox" name="simple_booking_working_days[]" value="<?php echo esc_attr( $day_num ); ?>" 
								<?php checked( in_array( $day_num, $working_days, true ), true ); ?> />
							<?php echo esc_html( $day_name ); ?>
						</label><br />
					<?php endforeach; ?>
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="simple_booking_start_time"><?php esc_html_e( 'Start Time', 'simple-booking' ); ?></label>
				</th>
				<td>
					<input type="time" id="simple_booking_start_time" name="simple_booking_start_time" 
						value="<?php echo esc_attr( get_option( 'simple_booking_start_time', '09:00' ) ); ?>" />
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="simple_booking_end_time"><?php esc_html_e( 'End Time', 'simple-booking' ); ?></label>
				</th>
				<td>
					<input type="time" id="simple_booking_end_time" name="simple_booking_end_time" 
						value="<?php echo esc_attr( get_option( 'simple_booking_end_time', '17:00' ) ); ?>" />
				</td>
			</tr>

			<tr>
				<th scope="row">
					<label for="simple_booking_slot_duration"><?php esc_html_e( 'Slot Duration (minutes)', 'simple-booking' ); ?></label>
				</th>
				<td>
					<input type="number" id="simple_booking_slot_duration" name="simple_booking_slot_duration" 
						value="<?php echo esc_attr( get_option( 'simple_booking_slot_duration', '30' ) ); ?>" min="15" step="15" />
				</td>
			</tr>
		</table>

		<?php submit_button(); ?>
	</form>
</div>

