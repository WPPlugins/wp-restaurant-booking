<?php
/**
 * Premium features presentation
 *
 * @author ilGhera
 * @package wp-restaurant-booking/admin
 *
 * @since 1.2.5
 */

?>
<div class="wprb-premium-upsell">

	<div class="wprb-premium-header">
		<span class="dashicons dashicons-star-filled"></span>
		<h2><?php esc_html_e( 'Unlock the Premium version', 'wp-restaurant-booking' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Get more control over your restaurant bookings with these additional features.', 'wp-restaurant-booking' ); ?></p>
	</div>

	<div class="wprb-premium-features">

		<div class="wprb-feature">
			<span class="dashicons dashicons-palmtree"></span>
			<h3><?php esc_html_e( 'Outdoor seats', 'wp-restaurant-booking' ); ?></h3>
			<p><?php esc_html_e( 'Manage outdoor seating separately from indoor seating, with its own availability calculated independently.', 'wp-restaurant-booking' ); ?></p>
		</div>

		<div class="wprb-feature">
			<span class="dashicons dashicons-clock"></span>
			<h3><?php esc_html_e( 'Last minute tables', 'wp-restaurant-booking' ); ?></h3>
			<p><?php esc_html_e( 'Make tables available only for a limited time window, to fill the seats that would otherwise stay empty.', 'wp-restaurant-booking' ); ?></p>
		</div>

		<div class="wprb-feature">
			<span class="dashicons dashicons-building"></span>
			<h3><?php esc_html_e( 'Rooms and tables', 'wp-restaurant-booking' ); ?></h3>
			<p><?php esc_html_e( 'Set up multiple rooms, each with its own number of tables, and assign a table to every reservation.', 'wp-restaurant-booking' ); ?></p>
		</div>

		<div class="wprb-feature">
			<span class="dashicons dashicons-email-alt"></span>
			<h3><?php esc_html_e( 'HTML email templates', 'wp-restaurant-booking' ); ?></h3>
			<p><?php esc_html_e( 'Send confirmation and notification emails in HTML, with a custom header and footer, instead of plain text.', 'wp-restaurant-booking' ); ?></p>
		</div>

		<div class="wprb-feature">
			<span class="dashicons dashicons-media-code"></span>
			<h3><?php esc_html_e( 'Inline booking form', 'wp-restaurant-booking' ); ?></h3>
			<p><?php esc_html_e( 'Use the [booking-form] shortcode to place the reservation form directly on a page, without the popup button.', 'wp-restaurant-booking' ); ?></p>
		</div>

	</div>

	<div class="wprb-premium-cta">
		<a href="<?php echo esc_url( wprb_ilghera_url( 'wp-restaurant-booking-premium', 'settings' ) ); ?>" target="_blank" class="button button-primary button-hero">
			<?php esc_html_e( 'Get Premium', 'wp-restaurant-booking' ); ?>
		</a>
		<p class="description">
			<?php esc_html_e( 'Annual license with updates and support included.', 'wp-restaurant-booking' ); ?>
		</p>
	</div>

</div>
