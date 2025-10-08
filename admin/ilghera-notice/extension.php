<?php
/**
 * ilGhera Notice class extension
 *
 * @author ilGhera
 * @package ilghera-notice/ 
 * @since 1.0.1
 */

/* The extension */
class WPRB_Notice extends Ilghera_Notice {

    /**
     * The construct
     */
    public function __construct() {

        $this->products[] = array(
            'name'   => 'ilGhera Restaurant Booking for WordPress - Premium',
            'slug'   => 'wp-restaurant-booking-premium',
            'sign'   => 'wprb',
            'domain' => 'wp-restaurant-booking',
        );

        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );

        $this->check_license();

    }

}
new WPRB_Notice();

