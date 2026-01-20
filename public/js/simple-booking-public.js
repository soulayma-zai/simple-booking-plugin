(function( $ ) {
	'use strict';

	$(function() {
		var $form = $('#simple-booking-submit');
		var $dateInput = $('#booking_date');
		var $timeSelect = $('#booking_time');
		var $message = $('#booking-message');

		// Fetch available slots when date changes
		$dateInput.on('change', function() {
			var date = $(this).val();
			if (!date) {
				$timeSelect.html('<option value="">' + 'Select a time' + '</option>');
				return;
			}

			$.ajax({
				url: simpleBookingData.ajaxurl,
				type: 'POST',
				data: {
					action: 'get_available_slots',
					nonce: simpleBookingData.nonce,
					date: date
				},
				success: function(response) {
					$timeSelect.html('<option value="">' + 'Select a time' + '</option>');
					if (response.success && response.data.slots.length > 0) {
						response.data.slots.forEach(function(slot) {
							$timeSelect.append('<option value="' + slot + '">' + slot + '</option>');
						});
					} else {
						$timeSelect.append('<option value="" disabled>' + 'No available slots' + '</option>');
					}
				},
				error: function() {
					$message.html('<p style="color: red;">Error loading slots</p>');
				}
			});
		});

		// Submit booking form
		$form.on('submit', function(e) {
			e.preventDefault();

			var date = $('#booking_date').val();
			var time = $('#booking_time').val();
			var name = $('#booking_name').val();
			var email = $('#booking_email').val();

			$.ajax({
				url: simpleBookingData.ajaxurl,
				type: 'POST',
				data: {
					action: 'submit_booking',
					nonce: simpleBookingData.nonce,
					date: date,
					time: time,
					name: name,
					email: email
				},
				success: function(response) {
					if (response.success) {
						$message.html('<p style="color: green;">' + response.data.message + '</p>');
						$form[0].reset();
						$timeSelect.html('<option value="">' + 'Select a time' + '</option>');
					} else {
						$message.html('<p style="color: red;">' + response.data.message + '</p>');
					}
				},
				error: function() {
					$message.html('<p style="color: red;">Error submitting booking</p>');
				}
			});
		});
	});

})( jQuery );
