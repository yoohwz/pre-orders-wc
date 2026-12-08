<?php
/**
 * Customer pre-order email
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/yopo-customer-pre-order.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 3.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo "=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n";
echo esc_html( wp_strip_all_tags( $email_heading ) );
echo "\n=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=-=\n\n";

printf(
	/* translators: %s: Customer first name */
	esc_html__( 'Hi %s,', 'pre-orders-wc' ),
	esc_html( $order->get_billing_first_name() )
);
echo "\n\n";

if ( ! empty( $available_items ) ) {
	printf(
		/* translators: %s: Order number. */
		esc_html__( 'Now available in order #%s:', 'pre-orders-wc' ),
		esc_html( $order->get_order_number() )
	);
	echo "\n";
	foreach ( $available_items as $yoohw_pre_orders_item ) {
		echo '- ' . esc_html( wp_strip_all_tags( $yoohw_pre_orders_item->get_name() ) ) . "\n";
	}
} else {
	printf(
		/* translators: %s: Order number. */
		esc_html__( 'Availability has changed for items in order #%s.', 'pre-orders-wc' ),
		esc_html( $order->get_order_number() )
	);
	echo "\n";
}
echo "\n";

/*
 * @hooked WC_Emails::order_meta() Shows order meta data.
 */
do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Dispatch a WooCommerce email template hook.
echo "\n";

/*
 * @hooked WC_Emails::customer_details() Shows customer details
 * @hooked WC_Emails::email_address() Shows email address
 */
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Dispatch a WooCommerce email template hook.
echo "\n";

/**
 * Show user-defined additional content - this is set in each email's settings.
 */
if ( $additional_content ) {
	echo esc_html( wp_strip_all_tags( wptexturize( $additional_content ) ) );
	echo "\n\n";
}

/*
 * @hooked WC_Emails::email_footer() Output the email footer
 */
do_action( 'woocommerce_email_footer', $email ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Dispatch a WooCommerce email template hook.
