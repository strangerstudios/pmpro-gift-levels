<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mark the purchased gift codes user meta as protected.
 *
 * The list of gift codes a user has purchased is internal data that this
 * Add On shows through its own screens. WordPress, PMPro and other plugins
 * check this before showing or editing a user's meta.
 *
 * @since 1.1.6
 *
 * @param bool   $protected Whether the meta key is protected.
 * @param string $meta_key  The meta key.
 * @param string $meta_type The type of object the meta is for, such as post or user.
 * @return bool
 */
function pmprogl_is_protected_meta( $protected, $meta_key, $meta_type ) {
	if ( 'user' === $meta_type && 'pmprogl_gift_codes_purchased' === $meta_key ) {
		return true;
	}
	return $protected;
}
add_filter( 'is_protected_meta', 'pmprogl_is_protected_meta', 10, 3 );

/**
 * If the gift levels array is not yet set up, populate it from GUI settings.
 */
function pmprogl_populate_gift_levels_array() {
	global $pmprogl_gift_levels;
	if ( isset( $pmprogl_gift_levels ) ) {
		// Array is already set up.
		return;
	}

	if ( ! function_exists( 'pmpro_getAllLevels' ) ) {
		// PMPro is not active.
		return;
	}

	$pmprogl_gift_levels = array();
	$levels = pmpro_getAllLevels();
	foreach ( $levels as $level_id => $level ) {
		// Update $pmprogl_gift_levels.
		$gift_level_enabled = get_pmpro_membership_level_meta( $level_id, 'pmprogl_enabled_for_level', true );
		if ( 'yes' === $gift_level_enabled ) {
			$gift_level = intval( get_pmpro_membership_level_meta( $level_id, 'pmprogl_gift_level', true ) );
			$expiration_number = intval( get_pmpro_membership_level_meta( $level_id, 'pmprogl_expiration_number', true ) );
			$expiration_period = get_pmpro_membership_level_meta( $level_id, 'pmprogl_expiration_period', true );
			if ( empty( $expiration_period ) ) {
				$expiration_period = 'Day';
			}

			$pmprogl_gift_levels[ intval( $level_id ) ] = array(
				'level_id' => $gift_level,
				'initial_payment' => '', 
				'billing_amount' => '', 
				'cycle_number' => '', 
				'cycle_period' => '', 
				'billing_limit' => '', 
				'trial_amount' => '', 
				'trial_limit' => '', 
				'expiration_number' => $expiration_number, 
				'expiration_period' => $expiration_period,
			);
		}
	}
}
add_action( 'init', 'pmprogl_populate_gift_levels_array', 15 );

/**
 * Build a unordered list showing all gift codes and claim status purchased by the current user.
 *
 * @param int|null $user_id to build list for.
 * @return string
 */
function pmprogl_build_gift_code_list( $user_id = null ){
	global $current_user, $wpdb;

	if ( empty( $user_id ) ) {
		$user_id = $current_user->ID;
	}

	$gift_codes = get_user_meta( $user_id, "pmprogl_gift_codes_purchased", true);
	if ( empty( $gift_codes ) ) {
		return esc_html( __( 'No gift codes purchased.', 'pmpro-gift-levels' ) );
	}

	ob_start();
	?>
	<ul class="<?php echo esc_attr( pmpro_get_element_class( 'pmpro_list pmpro_list-bulleted' ) ); ?>">
		<?php
		foreach($gift_codes as $gift_code_id)
		{
			$code = $wpdb->get_row("SELECT * FROM $wpdb->pmpro_discount_codes WHERE id = '" . intval($gift_code_id) . "' LIMIT 1"); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- PMPro custom table; value is cast with intval().					
			if(!empty($code))
			{
				$code_level_id = $wpdb->get_var("SELECT level_id FROM $wpdb->pmpro_discount_codes_levels WHERE code_id = '" . intval($gift_code_id) . "' LIMIT 1"); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- PMPro custom table; value is cast with intval().
				$code_url = pmpro_url("checkout", "?level=" . $code_level_id . "&discount_code=" . $code->code);
				$code_use = $wpdb->get_var("SELECT user_id FROM $wpdb->pmpro_discount_codes_uses WHERE code_id = '" . intval($gift_code_id) . "' LIMIT 1"); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- PMPro custom table; value is cast with intval().
				?>
				<li class="<?php echo esc_attr( pmpro_get_element_class( 'pmpro_list_item' ) ); ?>">
					<?php 
					if ( ! empty( $code_use ) ) {
						$code_user = get_userdata( $code_use ); 
						printf( esc_html__( '%s: claimed by %s', 'pmpro-gift-levels' ), esc_html( $code->code ), esc_html( $code_user->display_name ) );
					} else { ?>
						<a target="_blank" href="<?php echo esc_attr( $code_url );?>"><?php echo esc_html( $code->code ); ?></a>
					<?php } ?>
				</li>
				<?php
			}
		}
		?>
	</ul>
	<?php
	$temp_content = ob_get_contents();
	ob_end_clean();
	
	return $temp_content;
}
