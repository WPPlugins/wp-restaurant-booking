<?php
if ( ! function_exists( 'wprb_ilghera_url' ) ) {

	/**
	 * Indirizzo di una pagina prodotto su ilghera.com: lingua dell'utente e tracciamento.
	 *
	 * @param string $slug     lo slug del prodotto, uguale nelle due lingue.
	 * @param string $campaign utm_campaign: settings (upgrade) o license (rinnovo).
	 *
	 * @return string
	 */
	function wprb_ilghera_url( $slug, $campaign = 'settings' ) {

		$locale = function_exists( 'get_user_locale' ) ? get_user_locale() : get_locale();
		$path   = ( 0 === strpos( $locale, 'it' ) ) ? 'it/prodotto' : 'product';

		return add_query_arg(
			array(
				'utm_source'   => 'wp-plugin',
				'utm_medium'   => 'wp-restaurant-booking',
				'utm_campaign' => $campaign,
			),
			'https://www.ilghera.com/' . $path . '/' . $slug . '/'
		);
	}
}

/**
 * Admin class
 *
 * @author ilGhera
 * @package wp-restaurant-booking/admin
 *
 * @since 1.2.0
 */
class WPRB_Admin {

    /**
     * The hours saved for every day of the week
     *
     * @var array 
     */
    public $saved_hours;

	/**
	 * Class constructor
	 *
	 * @param bool $init if true execute the hooks.
	 */
	public function __construct( $init = false ) {

		$this->saved_hours = get_option( 'wprb-hours' );

		if ( $init ) {

			add_action( 'admin_init', array( $this, 'save_reservations_settings' ) );
			add_action( 'admin_init', array( $this, 'save_closing_days_settings' ) );
			add_action( 'admin_init', array( $this, 'save_rooms_tables_settings' ) );
			add_action( 'admin_init', array( $this, 'save_notifications_settings' ) );
			add_action( 'admin_enqueue_scripts', array( $this, 'wprb_admin_scripts' ) );
			add_action( 'admin_menu', array( $this, 'register_wprb_admin' ) );
			add_action( 'wp_ajax_wprb-add-hours', array( $this, 'hours_element_callback' ) );
			add_action( 'wp_ajax_wprb-add-closing-period', array( $this, 'closing_period_element_callback' ) );
			add_action( 'wp_ajax_wprb-add-room-tables', array( $this, 'room_tables_element_callback' ) );

		}

	}

	/**
	 * Back-end scripts and style
	 */
	public function wprb_admin_scripts() {

		/*css*/
		wp_enqueue_style( 'wprb-dashicons', WPRB_URI . 'css/wprb-dashicons.css' );

		$admin_page = get_current_screen();

		$pages = array( 'rb-for-wp_page_wprb-settings', 'edit-reservation', 'reservation' );

		if ( in_array( $admin_page->id, $pages ) ) {

			/*css*/
			wp_enqueue_style( 'chosen-style', WPRB_URI . '/vendor/harvesthq/chosen/chosen.min.css' );
			wp_enqueue_style( 'modal-style', WPRB_URI . 'css/jquery.modal.min.css' );

			/*js*/
			wp_enqueue_script( 'chosen', WPRB_URI . '/vendor/harvesthq/chosen/chosen.jquery.min.js' );
			wp_enqueue_script( 'modal-js', WPRB_URI . 'js/jquery.modal.min.js', array( 'jquery' ), '0.9.0', true );

			/*Nonce*/
			$add_hours_nonce          = wp_create_nonce( 'wprb-add-hours' );
			$add_closing_period_nonce = wp_create_nonce( 'wprb-add-closing-period' );
			$add_room_tables_nonce    = wp_create_nonce( 'wprb-add-room-tables' );

		}

		if ( 'rb-for-wp_page_wprb-settings' === $admin_page->id ) {

			/*css*/
			wp_enqueue_style( 'wprb-admin-style', WPRB_URI . 'css/wprb-admin.css' );
			wp_enqueue_style( 'tzcheckbox-style', WPRB_URI . 'js/tzCheckbox/jquery.tzCheckbox/jquery.tzCheckbox.css' );
			wp_enqueue_style( 'wp-color-picker' );

			/*js*/
			wp_enqueue_script( 'wprb-admin-js', WPRB_URI . 'js/wprb-admin.js', array( 'jquery' ), '1.0', true );
			wp_enqueue_script( 'tzcheckbox', WPRB_URI . 'js/tzCheckbox/jquery.tzCheckbox/jquery.tzCheckbox.js', array( 'jquery' ) );
			wp_enqueue_script( 'wp-color-picker' );

			/*Pass data to the script file*/
			wp_localize_script(
				'wprb-admin-js',
				'wprbSettings',
				array(
					'addHoursNonce'         => $add_hours_nonce,
					'addClosingPeriodNonce' => $add_closing_period_nonce,
					'addRoomTablesNonce'    => $add_room_tables_nonce,
				)
			);

		}

		if ( 'plugins' === $admin_page->id ) {

			/*css*/
			wp_enqueue_style( 'wprb-plugins-style', WPRB_URI . 'css/wprb-plugins.css' );
		
		}

	}

	/**
	 * Add Reservations Manager user role
	 */
	public static function add_user_role() {

		$wp_roles = wp_roles();

		if ( $wp_roles && ! isset( $wp_roles->roles['wprb_manager'] ) ) {

			add_role(
				'wprb_manager',
				__( 'Reservations Manager', 'wp-restaurant-booking' ),
				array(
					'moderate_comments'      => 1,
					'manage_categories'      => 1,
					'manage_links'           => 1,
					'upload_files'           => 1,
					'unfiltered_html'        => 1,
					'edit_posts'             => 1,
					'edit_others_posts'      => 1,
					'edit_published_posts'   => 1,
					'publish_posts'          => 1,
					'edit_pages'             => 1,
					'read'                   => 1,
					'level_7'                => 1,
					'level_6'                => 1,
					'level_5'                => 1,
					'level_4'                => 1,
					'level_3'                => 1,
					'level_2'                => 1,
					'level_1'                => 1,
					'level_0'                => 1,
					'edit_others_pages'      => 1,
					'edit_published_pages'   => 1,
					'publish_pages'          => 1,
					'delete_pages'           => 1,
					'delete_others_pages'    => 1,
					'delete_published_pages' => 1,
					'delete_posts'           => 1,
					'delete_others_posts'    => 1,
					'delete_published_posts' => 1,
					'delete_private_posts'   => 1,
					'edit_private_posts'     => 1,
					'read_private_posts'     => 1,
					'delete_private_pages'   => 1,
					'edit_private_pages'     => 1,
					'read_private_pages'     => 1,
					'wprb_edit_reservations' => 1,
				)
			);

			/*Add cap to admin*/
			$wp_roles->add_cap( 'administrator', 'wprb_edit_reservations' );

		}

	}

	/**
	 * Get the unread reservations
	 *
	 * @return int
	 */
	public function get_unread_reservations() {

		$args = array(
			'post_type'      => 'reservation',
			'posts_per_page' => 150,
			'post_status'    => 'publish',
			'meta_query'     => array(
				array(
					'key'     => 'wprb-status',
					'value'   => 'received',
					'compare' => '=',
				),
			),
		);

		$reservations = get_posts( $args );

		return count( $reservations );

	}

	/**
	 * Add all plugin admin pages and menu items
	 */
	public function register_wprb_admin() {

		$unread_reservations = $this->get_unread_reservations();
		$bouble_count = '<span class="wprb update-plugins count-' . $unread_reservations . '" title="' . $unread_reservations . '""><span class="update-count">' . $unread_reservations . '</span></span>';

		$menu_label = sprintf( 'RB for WP %s', $bouble_count );

		/*Main menu item*/
		$hook = add_menu_page( 'ilGhera Restaurant Booking for WordPress', $menu_label, 'wprb_edit_reservations', 'edit.php?post_type=reservation', null, 'dashicons-food', 59 );

		/*Reservations*/
		add_submenu_page( 'edit.php?post_type=reservation', __( 'All reservations', 'wp-restaurant-booking' ), __( 'All reservations', 'wp-restaurant-booking' ), 'wprb_edit_reservations', 'edit.php?post_type=reservation' );

		/*New Reservation*/
		add_submenu_page( 'edit.php?post_type=reservation', __( 'Add New', 'wp-restaurant-booking' ), __( 'Add New', 'wp-restaurant-booking' ), 'wprb_edit_reservations', 'post-new.php?post_type=reservation' );

		/*Options*/
		add_submenu_page( 'edit.php?post_type=reservation', __( 'Settings', 'wp-restaurant-booking' ), __( 'Settings', 'wp-restaurant-booking' ), 'wprb_edit_reservations', 'wprb-settings', array( $this, 'wprb_settings' ) );

	}

	/**
	 * The days of the week
	 *
	 * @return array
	 */
	public static function week() {

		return array(
			'mon' => __( 'monday', 'wp-restaurant-booking' ),
			'tue' => __( 'tuesday', 'wp-restaurant-booking' ),
			'wed' => __( 'wednesday', 'wp-restaurant-booking' ),
			'thu' => __( 'thursday', 'wp-restaurant-booking' ),
			'fri' => __( 'friday', 'wp-restaurant-booking' ),
			'sat' => __( 'saturday', 'wp-restaurant-booking' ),
			'sun' => __( 'sunday', 'wp-restaurant-booking' ),
		);

	}

	/**
	 * Return a single hours element as ajax callback
	 */
	public function hours_element_callback() {

		if ( isset( $_POST['number'], $_POST['wprb-add-hours-nonce'] ) && wp_verify_nonce( wp_unslash( $_POST['wprb-add-hours-nonce'] ), 'wprb-add-hours' ) ) {

			$day    = sanitize_text_field( wp_unslash( $_POST['day'] ) );
			$number = sanitize_text_field( wp_unslash( $_POST['number'] ) );

			$this->hours_element( $day, $number );

		}

		exit;

	}

	/**
	 * Display a single hours element
	 *
	 * @param string $number the three letters name of the day.
	 * @param int    $number the number of hours element.
	 * @param array  $data single element data coming from the db.
	 */
	public function hours_element( $day, $number = 1, $data = array() ) {

		$from  = isset( $data['from'] ) ? $data['from'] : '';
		$to    = isset( $data['to'] ) ? $data['to'] : '';
		$every = isset( $data['every'] ) ? $data['every'] : '';

		echo '<div class="wprb-hours-element-' . esc_attr( $number ) . ' hours-element">';

			echo '<label for="wprb-bookable-hours-from">' . esc_html__( 'From', 'wp-restaurant-booking' ) . '</label>';
			echo '<input type="time" name="wprb-' . esc_attr( $day ) . '-bookable-hours-from-' . esc_attr( $number ) . '" id="wprb-' . esc_attr( $day ) . '-bookable-hours-from" class="wprb-bookable-hours-from" max="23:59" value="' . esc_attr( $from ) . '">';

			echo '<label for="wprb-bookable-hours-to">' . esc_html__( 'to', 'wp-restaurant-booking' ) . '</label>';
			echo '<input type="time" name="wprb-' . esc_attr( $day ) . '-bookable-hours-to-' . esc_attr( $number ) . '" id="wprb-' . esc_attr( $day ) . '-bookable-hours-to" class="wprb-bookable-hours-to" max="23:59" value="' . esc_attr( $to ) . '">';

			echo '<label for="wprb-bookable-hours-every">' . esc_html__( 'every (minutes)', 'wp-restaurant-booking' ) . '</label>';
			echo '<input type="number" name="wprb-' . esc_attr( $day ) . '-bookable-hours-every-' . esc_attr( $number ) . '" id="wprb-' . esc_attr( $day ) . '-bookable-hours-every" class="wprb-bookable-hours-every" min="5" max="60" step="5" placeholder="15" value="' . esc_attr( $every ) . '">';

			if ( 1 === $number ) {

				echo '<div class="wprb-add-hours-container">';
					echo '<img class="add-hours" src="' . esc_url( WPRB_URI . 'images/add-icon.png' ) . '">';
					echo '<img class="add-hours-hover" src="' . esc_url( WPRB_URI . 'images/add-icon-hover.png' ) . '">';
				echo '</div>';

			} else {

				echo '<div class="wprb-remove-hours-container">';
					echo '<img class="remove-hours" src="' . esc_url( WPRB_URI . 'images/remove-icon.png' ) . '">';
					echo '<img class="remove-hours-hover" src="' . esc_url( WPRB_URI . 'images/remove-icon-hover.png' ) . '">';
				echo '</div>';

			}

		echo '</div>';

	}

	/**
	 * Display the hours element in the plugin admin area
	 *
	 * @param string $day three letters name of the day.
	 */
	public function display_hours_elements( $day ) {

		echo '<div class="wprb-hours-container ' . esc_attr( $day ) . '" data-day="' . esc_attr( $day ) . '">';

			if ( $this->saved_hours && isset( $this->saved_hours[ $day ] )) {

				$count = count( $this->saved_hours[ $day ] );

				for ( $i = 1; $i <= $count; $i++ ) {

					$this->hours_element( $day, $i, $this->saved_hours[ $day ][ $i ] );

				}

			} else {

				$this->hours_element( $day );

			}

		echo '</div>';

	}

	/**
	 * Display a single room information
	 *
	 * @param int   $number the number of room element.
	 * @param array $data single element data coming from the db.
	 */
	public function room_tables( $number = 0, $data = array() ) {

		$name   = isset( $data['name'] ) ? $data['name'] : '';
		$tables = isset( $data['tables'] ) ? $data['tables'] : 0;

		echo '<tr class="wprb-room-tables-element-' . esc_attr( $number ) . ' room-tables-element">';

			echo '<th scope="row">' . sprintf( esc_html__( 'Room %d', 'wp-restaurant-booking' ), esc_html( $number + 1 ) ) . '</th>';

			echo '<td>';

				echo '<label>' . esc_html__( 'Name', 'wp-restaurant-booking' ) . '</label>';
				echo '<input type="text" name="room-name-' . esc_attr( $number ) . '" value="' . esc_attr( $name ) . '" placeholder="' . sprintf( esc_attr( 'Room %d', 'wp-restaurant-booking' ), esc_attr( $number + 1 ) ) . '">';

				echo '<label>' . esc_html__( 'Tables', 'wp-restaurant-booking' ) . '</label>';
				echo '<input type="number" name="tables-number-' . esc_attr( $number ) . '" min="1" value="' . esc_attr( $tables ) . '">';

				echo '<p class="description">' . esc_html__( 'Add a name and the number of tables to this restaurant room', 'wp-restaurant-booking' ) . '</p>';

			echo '</td>';

		echo '</tr>';

	}

	/**
	 * Return a single room tables element as ajax callback
	 */
	public function room_tables_element_callback() {

		if ( isset( $_POST['number'], $_POST['wprb-add-room-tables-nonce'] ) && wp_verify_nonce( wp_unslash( $_POST['wprb-add-room-tables-nonce'] ), 'wprb-add-room-tables' ) ) {

			$number = sanitize_text_field( wp_unslash( $_POST['number'] ) );

			$this->room_tables( $number );

		}

		exit;

	}

	/**
	 * Display the room tables element in the plugin admin area
	 */
	public function display_rooms_tables_elements() {

		$rooms = get_option( 'wprb-rooms-tables' );

		if ( is_array( $rooms ) && ! empty( $rooms ) ) {

			$count = count( $rooms );

			for ( $i = 0; $i < $count; $i++ ) {

				$this->room_tables( $i, $rooms[ $i ] );

			}

		} else {

			$this->room_tables();

		}

	} 

	/**
	 * Display a single closing period
	 *
	 * @param int   $number the number of closing period element.
	 * @param array $data single element data coming from the db.
	 */
	public function closing_period( $number = 0, $data = array() ) {

		$from = isset( $data['from'] ) ? $data['from'] : '';
		$to   = isset( $data['to'] ) ? $data['to'] : '';

		echo '<div class="wprb-closing-period-element-' . esc_attr( $number ) . ' closing-period-element">';

			echo '<label for="wprb-closing-period-from">' . esc_html__( 'From', 'wp-restaurant-booking' ) . '</label>';
			echo '<input type="date" name="wprb-closing-period-from-' . esc_attr( $number ) . '" id="wprb-closing-period-from" class="wprb-closing-period-from" min="' . esc_html( date( 'Y-m-d' ) ) . '" value="' . esc_attr( $from ) . '">';
			
			echo '<label for="wprb-closing-period-to">' . esc_html__( 'to', 'wp-restaurant-booking' ) . '</label>';
			echo '<input type="date" name="wprb-closing-period-to-' . esc_attr( $number ) . '" id="wprb-closing-period-to" class="wprb-closing-period-to" min="' . esc_html( date( 'Y-m-d' ) ) . '" value="' . esc_attr( $to ) . '">';

			if ( 0 === $number ) {

				echo '<div class="wprb-add-closing-period-container">';
					echo '<img class="add-closing-period" src="' . esc_url( WPRB_URI . 'images/add-icon.png' ) . '">';
					echo '<img class="add-closing-period-hover" src="' . esc_url( WPRB_URI . 'images/add-icon-hover.png' ) . '">';
				echo '</div>';

			} else {

				echo '<div class="wprb-remove-closing-period-container">';
					echo '<img class="remove-closing-period" src="' . esc_url( WPRB_URI . 'images/remove-icon.png' ) . '">';
					echo '<img class="remove-closing-period-hover" src="' . esc_url( WPRB_URI . 'images/remove-icon-hover.png' ) . '">';
				echo '</div>';

			}

		echo '</div>';

	}

	/**
	 * Return a single closing period element as ajax callback
	 */
	public function closing_period_element_callback() {

		if ( isset( $_POST['number'], $_POST['wprb-add-closing-period-nonce'] ) && wp_verify_nonce( wp_unslash( $_POST['wprb-add-closing-period-nonce'] ), 'wprb-add-closing-period' ) ) {

			$number = sanitize_text_field( wp_unslash( $_POST['number'] ) );

			$this->closing_period( $number );

		}

		exit;

	}

	/**
	 * Auto-delete the closing periods out of date
	 */
	public function get_filtered_closing_periods() {

		$output = null;

		$closing_periods = get_option( 'wprb-closing-periods' );

		if ( $closing_periods ) {

			$count = count( $closing_periods );

			for ( $i = 0; $i < $count; $i++ ) {

				$to = isset( $closing_periods[ $i ]['to'] ) ? $closing_periods[ $i ]['to'] : '';

				/*Check for expired elements*/
				if ( $to ) {

					$to  = strtotime( $to );
					$now = strtotime( 'now' );

					if ( $now > $to ) {

						unset( $closing_periods[ $i ] );

					}

				}

			}

			$output = array_values( $closing_periods );

			update_option( 'wprb-closing-periods', $output );

			return $output;

		}

	}

	/**
	 * Display the closing period elements in the plugin admin area
	 */
	public function display_closing_period_elements() {

		$closing_periods = $this->get_filtered_closing_periods();

		if ( $closing_periods ) {

			$count = count( $closing_periods );

			for ( $i = 0; $i < $count; $i++ ) {

				$this->closing_period( $i, $closing_periods[ $i ] );

			}

		} else {

			$this->closing_period();

		}

	}

	/**
	 * Save the serervation option in the db
	 */
	public function save_reservations_settings() {

		/*General settings*/
		if ( isset( $_POST['wprb-set-generals-sent'], $_POST['wprb-set-generals-nonce'] ) && wp_verify_nonce( wp_unslash( $_POST['wprb-set-generals-nonce'] ), 'wprb-set-generals' ) ) {

			/*Power on*/
			$power_on = isset( $_POST['wprb-power-on'] ) ? sanitize_text_field( wp_unslash( $_POST['wprb-power-on'] ) ) : '';
			update_option( 'wprb-power-on', $power_on );

			/*Button position*/
			$button_position = isset( $_POST['wprb-button-position'] ) ? sanitize_text_field( wp_unslash( $_POST['wprb-button-position'] ) ) : '';
			update_option( 'wprb-button-position', $button_position );

			/*Policy page*/
			$policy_page = isset( $_POST['wprb-policy-page'] ) ? sanitize_text_field( wp_unslash( $_POST['wprb-policy-page'] ) ) : '';
			update_option( 'wprb-policy-page', $policy_page );

			/*Display availables option*/
			$display_number_availables = isset( $_POST['wprb-display-number-availables'] ) ? sanitize_text_field( wp_unslash( $_POST['wprb-display-number-availables'] ) ) : 0;
			update_option( 'wprb-display-number-availables', $display_number_availables );

			/*Margin time*/
			$margin_time = isset( $_POST['wprb-margin-time'] ) ? sanitize_text_field( wp_unslash( $_POST['wprb-margin-time'] ) ) : '';
			update_option( 'wprb-margin-time', $margin_time );

			/*Medium time*/
			$medium_time = isset( $_POST['wprb-medium-time'] ) ? sanitize_text_field( wp_unslash( $_POST['wprb-medium-time'] ) ) : '';
			update_option( 'wprb-medium-time', $medium_time );

			/*Expiration time*/
			$expiration_time = isset( $_POST['wprb-expiration-time'] ) ? sanitize_text_field( wp_unslash( $_POST['wprb-expiration-time'] ) ) : '';
			update_option( 'wprb-expiration-time', $expiration_time );

			/*Widget color*/
			$widget_color = isset( $_POST['wprb-widget-color'] ) ? sanitize_hex_color( wp_unslash( $_POST['wprb-widget-color'] ) ) : '';
			update_option( 'wprb-widget-color', $widget_color );

			/*Widget text color*/
			$widget_text_color = isset( $_POST['wprb-widget-text-color'] ) ? sanitize_hex_color( wp_unslash( $_POST['wprb-widget-text-color'] ) ) : '';
			update_option( 'wprb-widget-text-color', $widget_text_color );

		}

		/*Bookables places*/
		if ( isset( $_POST['wprb-set-bookables-sent'], $_POST['wprb-set-bookables-nonce'] ) && wp_verify_nonce( wp_unslash( $_POST['wprb-set-bookables-nonce'] ), 'wprb-set-bookables' ) ) {

			/*External seats option*/
			$external_seats = isset( $_POST['wprb-activate-external-seats'] ) ? sanitize_text_field( wp_unslash( $_POST['wprb-activate-external-seats'] ) ) : 0;
			update_option( 'wprb-activate-external-seats', $external_seats );

			/*Bookable seats*/
			$save_bookable = array();

			$days = array_keys( self::week() );

			foreach ( $days as $day ) {

				$bookable = isset( $_POST[ 'wprb-bookable-seats-' . $day ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'wprb-bookable-seats-' . $day ] ) ) : 0;

				$save_bookable[ $day ]['bookable'] = $bookable;

				/*External seats*/
				if ( $external_seats ) {

					$externals = isset( $_POST[ 'wprb-external-seats-' . $day ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'wprb-external-seats-' . $day ] ) ) : 0;

					$save_bookable[ $day ]['externals'] = $externals;

				}

				/*Min number bookable*/
				$min_bookable = isset( $_POST[ 'wprb-min-bookable-' . $day ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'wprb-min-bookable-' . $day ] ) ) : 0;

				$save_bookable[ $day ]['min'] = $min_bookable;

				/*Max number bookable*/
				$max_bookable = isset( $_POST[ 'wprb-max-bookable-' . $day ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'wprb-max-bookable-' . $day ] ) ) : 0;

				$save_bookable[ $day ]['max'] = $max_bookable;

			}

			update_option( 'wprb-bookable', $save_bookable );

		}

		/*Hours available*/
		if ( isset( $_POST['wprb-set-hours-sent'], $_POST['wprb-set-hours-nonce'] ) && wp_verify_nonce( wp_unslash( $_POST['wprb-set-hours-nonce'] ), 'wprb-set-hours' ) ) {

			/*Hours*/
			$save_hours = array();

			foreach ( self::week() as $key => $value ) {

				/*10 is the current limit*/
				for ( $i = 1; $i <= 10; $i++ ) {

					$from = isset( $_POST[ 'wprb-' . $key . '-bookable-hours-from-' . $i ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'wprb-' . $key . '-bookable-hours-from-' . $i ] ) ) : null;

					$to = isset( $_POST[ 'wprb-' . $key . '-bookable-hours-to-' . $i ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'wprb-' . $key . '-bookable-hours-to-' . $i ] ) ) : null;

					$every = isset( $_POST[ 'wprb-' . $key . '-bookable-hours-every-' . $i ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'wprb-' . $key . '-bookable-hours-every-' . $i ] ) ) : null;

					if ( $from && $to && $every ) {

						$save_hours[ $key ][ $i ] = array(
							'from'  => $from,
							'to'    => $to,
							'every' => $every,
						);

					} else {

						break;

					}

				}

			}

			update_option( 'wprb-hours', $save_hours );

		}

	}

	/**
	 * Save closing days
	 */
	public function save_closing_days_settings() {

		if ( isset( $_POST['wprb-set-closing-days-sent'], $_POST['wprb-set-closing-days-nonce'] ) && wp_verify_nonce( wp_unslash( $_POST['wprb-set-closing-days-nonce'] ), 'wprb-set-closing-days' ) ) {

			/*Closing days*/
			$closing_days = isset( $_POST['wprb-closing-days'] ) ? $_POST['wprb-closing-days'] : '';
			update_option( 'wprb-closing-days', $closing_days );

			/*Closing periods*/
			$closing_periods = array();

			/*20 is the current limit*/
			for ( $i = 0; $i <= 20; $i++ ) {

				$from = isset( $_POST[ 'wprb-closing-period-from-' . $i ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'wprb-closing-period-from-' . $i ] ) ) : null;
				$to   = isset( $_POST[ 'wprb-closing-period-to-' . $i ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'wprb-closing-period-to-' . $i ] ) ) : null;

				if ( $from && $to ) {

					$closing_periods[ $i ] = array(
						'from'   => $from,
						'to'     => $to,
					);

				} else {

					break;

				}

			}

			update_option( 'wprb-closing-periods', $closing_periods );

		}

	}

	/**
	 * Save rooms tables
	 */
	public function save_rooms_tables_settings() {

		if ( isset( $_POST['wprb-set-rooms-tables-sent'], $_POST['wprb-set-rooms-tables-nonce'] ) && wp_verify_nonce( wp_unslash( $_POST['wprb-set-rooms-tables-nonce'] ), 'wprb-set-rooms-tables' ) ) {

			/*Closing periods*/
			$rooms_tables = array();

			/*10 is the current limit*/
			for ( $i = 0; $i <= 10; $i++ ) {

				$name   = isset( $_POST[ 'room-name-' . $i ] ) && '' !== $_POST[ 'room-name-' . $i ] ? sanitize_text_field( wp_unslash( $_POST[ 'room-name-' . $i ] ) ) : sprintf( __( 'Room %d', 'wp-restaurant-booking' ), $i + 1 );
				$tables = isset( $_POST[ 'tables-number-' . $i ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'tables-number-' . $i ] ) ) : 0;

				if ( $name && $tables ) {

					$rooms_tables[ $i ] = array(
						'name'   => $name,
						'tables' => $tables,
					);

				} else {

					break;

				}

			}

			update_option( 'wprb-rooms-tables', $rooms_tables );

		}

	}

	/**
	 * Save notifications
	 */
	public function save_notifications_settings() {

		if ( isset( $_POST['wprb-set-notifications-sent'], $_POST['wprb-set-notifications-nonce'] ) && wp_verify_nonce( wp_unslash( $_POST['wprb-set-notifications-nonce'] ), 'wprb-set-notifications' ) ) {

			$admin_activate = isset( $_POST['wprb-activate-admin-notification'] ) ? sanitize_text_field( wp_unslash( $_POST['wprb-activate-admin-notification'] ) ) : '';
			update_option( 'wprb-activate-admin-notification', $admin_activate );

			$admin_recipients = isset( $_POST['wprb-admin-recipients'] ) && '' !== $_POST['wprb-admin-recipients'] ? explode( ' ', sanitize_text_field( wp_unslash( $_POST['wprb-admin-recipients'] ) ) ) : '';
			update_option( 'wprb-admin-recipients', $admin_recipients );

			$user_activate = isset( $_POST['wprb-activate-user-notification'] ) ? sanitize_text_field( wp_unslash( $_POST['wprb-activate-user-notification'] ) ) : '';
			update_option( 'wprb-activate-user-notification', $user_activate );

		}

	}

	/**
	 * Options page
	 */
	public function wprb_settings() {

		/*Right of access*/
		if ( ! current_user_can( 'wprb_edit_reservations' ) ) {
			wp_die( esc_html( __( 'It seems like you don\'t have permission to see this page', 'wp-restaurant-booking' ) ) );
		}

		/*Page template start*/
		echo '<div class="wrap">';
			echo '<div class="wrap-left">';

				/*Header*/
				echo '<h1 class="wprb main">' . esc_html( __( 'ilGhera Restaurant Booking for WordPress', 'wp-restaurant-booking' ) ) . '</h1>';

				/*Plugin options menu*/
				echo '<div class="icon32 icon32-woocommerce-settings" id="icon-woocommerce"><br></div>';
				echo '<h2 id="wprb-admin-menu" class="nav-tab-wrapper woo-nav-tab-wrapper">';
					echo '<a href="#" data-link="wprb-set-generals" class="nav-tab nav-tab-active" onclick="return false;">' . esc_html( __( 'General', 'wp-restaurant-booking' ) ) . '</a>';
					echo '<a href="#" data-link="wprb-set-bookables" class="nav-tab" onclick="return false;">' . esc_html( __( 'Bookables places', 'wp-restaurant-booking' ) ) . '</a>';
					echo '<a href="#" data-link="wprb-set-tables" class="nav-tab" onclick="return false;">' . esc_html( __( 'Tables', 'wp-restaurant-booking' ) ) . '</a>';
					echo '<a href="#" data-link="wprb-set-hours" class="nav-tab" onclick="return false;">' . esc_html( __( 'Hours', 'wp-restaurant-booking' ) ) . '</a>';
					echo '<a href="#" data-link="wprb-set-closing-days" class="nav-tab" onclick="return false;">' . esc_html( __( 'Closing days', 'wp-restaurant-booking' ) ) . '</a>';
					echo '<a href="#" data-link="wprb-set-notifications" class="nav-tab" onclick="return false;">' . esc_html( __( 'Notifications', 'wp-restaurant-booking' ) ) . '</a>';
					echo '<a href="#" data-link="wprb-set-premium" class="nav-tab nav-tab-premium" onclick="return false;"><span class="dashicons dashicons-star-filled"></span> ' . esc_html( __( 'Premium', 'wp-restaurant-booking' ) ) . '</a>';
				echo '</h2>';

				/*General settings*/
				echo '<div id="wprb-set-generals" class="wprb-admin" style="display: block;">';

					include( WPRB_ADMIN . 'wprb-set-general-template.php' );

				echo '</div>';

				/*Set bookables per day*/
				echo '<div id="wprb-set-bookables" class="wprb-admin">';

					include( WPRB_ADMIN . 'wprb-set-bookables-template.php' );

				echo '</div>';

				/*Set tables reservations*/
				echo '<div id="wprb-set-tables" class="wprb-admin">';

					include( WPRB_ADMIN . 'wprb-set-tables-template.php' );

				echo '</div>';

				/*Set hours reservations*/
				echo '<div id="wprb-set-hours" class="wprb-admin">';

					include( WPRB_ADMIN . 'wprb-set-hours-template.php' );

				echo '</div>';

				/*Set closing days*/
				echo '<div id="wprb-set-closing-days" class="wprb-admin">';

					include( WPRB_ADMIN . 'wprb-set-closing-days-template.php' );

				echo '</div>';

				/*Set notifications*/
				echo '<div id="wprb-set-notifications" class="wprb-admin">';

					include( WPRB_ADMIN . 'wprb-set-notifications-template.php' );

				echo '</div>';

				/*Premium features*/
				echo '<div id="wprb-set-premium" class="wprb-admin">';

					include( WPRB_ADMIN . 'wprb-set-premium-template.php' );

				echo '</div>';

			echo '</div>';

			echo '<div class="wrap-right">';
		
				echo '<iframe width="300" height="1300" scrolling="no" src="https://www.ilghera.com/images/wprb-iframe.html"></iframe>';
		
			echo '</div>';
		
			echo '<div class="clear"></div>';
		
		echo '</div>';

	}

}
new WPRB_Admin( true );

