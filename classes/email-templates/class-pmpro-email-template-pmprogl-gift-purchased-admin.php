<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PMPro_Email_Template_PMProGL_Gift_Purchased_Admin extends PMPro_Email_Template {

	/**
	 * The Order that was created for the gift purchase.
	 *
	 * @var MemberOrder
	 */
	protected $order;

	/**
	 * The Level gifted
	 *
	 * @var int
	 */
	protected $gift_level_id;

	/**
	 * The user who gifted the membership.
	 *
	 * @var WP_User
	 */
	protected $giver;

	/**
	 * The gift code.
	 * 
	 * @var string
	 */
	protected $gcode;

	/**
	 * The gift message.
	 *
	 * @var string
	 */
	protected $gift_message;

	/**
	 * Constructor.
	 *
	 * @since 1.1.1
	 *
	 * @param String $email_recipient The email address of the recipient.
	 */
	public function __construct( MemberOrder $order, int $gift_level_id,  WP_User $giver, String $gcode, String $gift_message ) {
		$this->order = $order;
		$this->gift_level_id = $gift_level_id;
		$this->giver = $giver;
		$this->gcode = $gcode;
		$this->gift_message = $gift_message;
	}

	/**
	 * Get the email template slug.
	 *
	 * @since 1.1.1
	 *
	 * @return string The email template slug.
	 */
	public static function get_template_slug() {
		return 'pmprogl_gift_purchased_admin';
	}

	/**
	 * Get the "nice name" of the email template.
	 *
	 * @since 1.1.1
	 *
	 * @return string The "nice name" of the email template.
	 */
	public static function get_template_name() {
		return esc_html__( 'Gift Purchased (admin)', 'pmpro-gift-levels' );
	}

	/**
	 * Get "help text" to display to the admin when editing the email template.
	 *
	 * @since 1.1.1
	 *
	 * @return string The "help text" to display to the admin when editing the email template.
	 */
	public static function get_template_description() {
		return esc_html__( 'This email is sent to the admin as confirmation of gift purchase after checkout.', 'pmpro-gift-levels' );
	}

	/**
	 * Get the default subject for the email.
	 *
	 * @since 1.1.1
	 *
	 * @return string The default subject for the email.
	 */
	public static function get_default_subject() {
		if ( ! class_exists( 'PMPro_Liquid_Renderer' ) ) {
			// Running a version of PMPro before liquid email rendering was available.
			return esc_html( sprintf( __( '!!pmprogl_giver_display_name!! has purchased a gift membership to %s', 'pmpro_gift_levels' ), get_option( 'blogname' ) ) );
		}
		return esc_html( sprintf( __( '{{ pmprogl_giver_display_name }} has purchased a gift membership to %s', 'pmpro_gift_levels' ), get_option( 'blogname' ) ) );
	}

	/**
	 * Get the default body content for the email.
	 *
	 * @since 1.1.1
	 *
	 * @return string The default body content for the email.
	 */
	public static function get_default_body() {
		return pmprogl_get_default_gift_purchased_admin_email_body();
	}

	/**
	 * Get the email template variables for the email paired with a description of the variable.
	 *
	 * @since 1.1.1
	 *
	 * @return array The email template variables for the email (key => value pairs).
	 */
	public static function get_email_template_variables_with_description() {
		if ( ! class_exists( 'PMPro_Liquid_Renderer' ) ) {
			// Running a version of PMPro before liquid email rendering was available.
			return array(
				'!!pmprogl_giver_display_name!!' => esc_html__( 'The display name of the user who gifted the membership.', 'pmpro-gift-levels' ),
				'!!pmprogl_giver_email!! ' => esc_html__( 'The email address of the user who gifted the membership.', 'pmpro-gift-levels' ),
				'!!pmpro_gift_recipient_email!!' => esc_html__( 'The email address of the recipient of the gift (empty if the gift was not emailed to a recipient).', 'pmpro-gift-levels' ),
				'!!pmprogl_gift_code_url!!' => esc_html__( 'The URL to the page where the recipient can redeem their gift.', 'pmpro-gift-levels' ),
				'!!pmprogl_gift_message!!' => esc_html__( 'The message the giver included with the gift.', 'pmpro-gift-levels' ),
				'!!pmprogl_gift_code!!' => esc_html__( 'The gift code the recipient can use to redeem their gift.', 'pmpro-gift-levels' ),
				'!!order_id!!' => esc_html__( 'The ID of the order.', 'pmpro-gift-levels' ),
				'!!order_date!!' => esc_html__( 'The date of the order.', 'pmpro-gift-levels' ),
				'!!order_total!!' => esc_html__( 'The total cost of the order.', 'pmpro-gift-levels' ),
				'!!order_url!!' => esc_html__( 'The URL of the order.', 'pmpro-gift-levels' ),
				'!!billing_name!!' => esc_html__( 'Billing Info Name', 'pmpro-gift-levels' ),
				'!!billing_street!!' => esc_html__( 'Billing Info Street', 'pmpro-gift-levels' ),
				'!!billing_street2!!' => esc_html__( 'Billing Info Street 2', 'pmpro-gift-levels' ),
				'!!billing_city!!' => esc_html__( 'Billing Info City', 'pmpro-gift-levels' ),
				'!!billing_state!!' => esc_html__( 'Billing Info State', 'pmpro-gift-levels' ),
				'!!billing_zip!!' => esc_html__( 'Billing Info Zip', 'pmpro-gift-levels' ),
				'!!billing_country!!' => esc_html__( 'Billing Info Country', 'pmpro-gift-levels' ),
				'!!billing_phone!!' => esc_html__( 'Billing Info Phone', 'pmpro-gift-levels' ),
				'!!billing_address!!' => esc_html__( 'Billing Info Complete Address', 'pmpro-gift-levels' ),
				'!!cardtype!!' => esc_html__( 'Credit Card Type', 'pmpro-gift-levels' ),
				'!!accountnumber!!' => esc_html__( 'Credit Card Number (last 4 digits)', 'pmpro-gift-levels' ),
				'!!expirationmonth!!' => esc_html__( 'Credit Card Expiration Month (mm format)', 'pmpro-gift-levels' ),
				'!!expirationyear!!' => esc_html__( 'Credit Card Expiration Year (yyyy format)', 'pmpro-gift-levels' ),
			);
		}
		return array(
			'{{ pmprogl_giver_display_name }}' => esc_html__( 'The display name of the user who gifted the membership.', 'pmpro-gift-levels' ),
			'{{ pmprogl_giver_email }}' => esc_html__( 'The email address of the user who gifted the membership.', 'pmpro-gift-levels' ),
			'{{ pmpro_gift_recipient_email }}' => esc_html__( 'The email address of the recipient of the gift (empty if the gift was not emailed to a recipient).', 'pmpro-gift-levels' ),
			'{{ pmprogl_gift_code_url }}' => esc_html__( 'The URL to the page where the recipient can redeem their gift.', 'pmpro-gift-levels' ),
			'{{ pmprogl_gift_message }}' => esc_html__( 'The message the giver included with the gift.', 'pmpro-gift-levels' ),
			'{{ pmprogl_gift_code }}' => esc_html__( 'The gift code the recipient can use to redeem their gift.', 'pmpro-gift-levels' ),
			'{{ order_id }}' => esc_html__( 'The ID of the order.', 'pmpro-gift-levels' ),
			'{{ order_date }}' => esc_html__( 'The date of the order.', 'pmpro-gift-levels' ),
			'{{ order_total }}' => esc_html__( 'The total cost of the order.', 'pmpro-gift-levels' ),
			'{{ order_url }}' => esc_html__( 'The URL of the order.', 'pmpro-gift-levels' ),
			'{{ billing_name }}' => esc_html__( 'Billing Info Name', 'pmpro-gift-levels' ),
			'{{ billing_street }}' => esc_html__( 'Billing Info Street', 'pmpro-gift-levels' ),
			'{{ billing_street2 }}' => esc_html__( 'Billing Info Street 2', 'pmpro-gift-levels' ),
			'{{ billing_city }}' => esc_html__( 'Billing Info City', 'pmpro-gift-levels' ),
			'{{ billing_state }}' => esc_html__( 'Billing Info State', 'pmpro-gift-levels' ),
			'{{ billing_zip }}' => esc_html__( 'Billing Info Zip', 'pmpro-gift-levels' ),
			'{{ billing_country }}' => esc_html__( 'Billing Info Country', 'pmpro-gift-levels' ),
			'{{ billing_phone }}' => esc_html__( 'Billing Info Phone', 'pmpro-gift-levels' ),
			'{{ billing_address }}' => esc_html__( 'Billing Info Complete Address', 'pmpro-gift-levels' ),
			'{{ cardtype }}' => esc_html__( 'Credit Card Type', 'pmpro-gift-levels' ),
			'{{ accountnumber }}' => esc_html__( 'Credit Card Number (last 4 digits)', 'pmpro-gift-levels' ),
			'{{ expirationmonth }}' => esc_html__( 'Credit Card Expiration Month (mm format)', 'pmpro-gift-levels' ),
			'{{ expirationyear }}' => esc_html__( 'Credit Card Expiration Year (yyyy format)', 'pmpro-gift-levels' ),
		);
	}

	/**
	 * Get the email template variables for the email.
	 *
	 * @since 1.1.1
	 *
	 * @return array The email template variables for the email (key => value pairs).
	 */
	public function get_email_template_variables() {
		$morder = $this->order;

		$email_template_variables = array(
			'pmprogl_giver_display_name' => $this->giver->display_name,
			'pmprogl_giver_email' => $this->giver->user_email,
			'pmpro_gift_recipient_email' => get_pmpro_membership_order_meta( $morder->id, 'pmprogl_recipient_email', true ),
			'pmprogl_gift_code_url' => pmpro_url( 'checkout', '?level=' . $this->gift_level_id . '&discount_code=' . $this->gcode ),
			'pmprogl_gift_message' => wp_unslash( $this->gift_message ),
			'pmprogl_gift_code' => $this->gcode,
			'order_id' => $morder->code,
			'order_total' => pmpro_formatPrice( $morder->total ),
			'order_date' => date_i18n( get_option( 'date_format' ), $morder->getTimestamp() ),
			'order_url' => pmpro_login_url( pmpro_url( 'invoice', '?invoice=' . $morder->code ) ),
			'invoice_id' => $morder->code,
			'invoice_total' => pmpro_formatPrice( $morder->total ),
			'invoice_date' => date_i18n( get_option( 'date_format' ), $morder->getTimestamp() ),
			'invoice_url' => pmpro_login_url( pmpro_url( 'invoice', '?invoice=' . $morder->code ) ),
			'billing_name' => $morder->billing->name,
			'billing_street' => $morder->billing->street,
			'billing_street2' => $morder->billing->street2,
			'billing_city' => $morder->billing->city,
			'billing_state' => $morder->billing->state,
			'billing_zip' => $morder->billing->zip,
			'billing_country' => $morder->billing->country,
			'billing_phone' => $morder->billing->phone,
			'cardtype' => $morder->cardtype,
			'accountnumber' => hideCardNumber( $morder->accountnumber ),
			'expirationmonth' => $morder->expirationmonth,
			'expirationyear' => $morder->expirationyear,
			'billing_address' => pmpro_formatAddress( $morder->billing->name,
													  $morder->billing->street,
													  $morder->billing->street2,
													  $morder->billing->city,
													  $morder->billing->state,
													  $morder->billing->zip,
													  $morder->billing->country,
													  $morder->billing->phone ),
		);
		return $email_template_variables;
	}

	/**
	 * Get the email address to send the email to.
	 *
	 * @since 1.1.1
	 *
	 * @return string The email address to send the email to.
	 */
	public function get_recipient_email() {
		return get_bloginfo( 'admin_email' );
	}

	/**
	 * Get the name of the email recipient.
	 *
	 * @since 1.1.1
	 *
	 * @return string The name of the email recipient.
	 */
	public function get_recipient_name() {
		//get user by email
		$user = get_user_by( 'email', $this->get_recipient_email() );
		return empty( $user->display_name ) ? esc_html__( 'Admin', 'pmpro-gift-levels' ) : $user->display_name;
	}
}
/**
 * Register the email template.
 *
 * @since 1.1.1
 *
 * @param array $email_templates The email templates (template slug => email template class name)
 * @return array The modified email templates array.
 */
function pmprogl_email_template_gift_purchased_admin( $email_templates ) {
	$email_templates['pmprogl_gift_purchased_admin'] = 'PMPro_Email_Template_PMProGL_Gift_Purchased_Admin';
	return $email_templates;
}
add_filter( 'pmpro_email_templates', 'pmprogl_email_template_gift_purchased_admin' );