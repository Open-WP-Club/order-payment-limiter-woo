<?php
/**
 * Runs when the plugin is deleted from the Plugins screen: removes its
 * settings and data, unless "Keep data when the plugin is deleted" is ticked
 * in its settings. On multisite every site is cleaned up.
 *
 * The payment attempt counts saved on orders stay: they belong to the order records.
 *
 * @package WC_Payment_Limiter
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the plugin's data from the current site.
 */
function wc_payment_limiter_uninstall_site() {
	global $wpdb;

	if ( 'yes' === get_option( 'wc_payment_limiter_keep_data' ) ) {
		return;
	}

	delete_option( 'wc_payment_limiter_options' );

	delete_option( 'wc_payment_limiter_keep_data' );
}

if ( is_multisite() ) {
	foreach ( get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	) as $wc_payment_limiter_site_id ) {
		switch_to_blog( $wc_payment_limiter_site_id );
		wc_payment_limiter_uninstall_site();
		restore_current_blog();
	}
} else {
	wc_payment_limiter_uninstall_site();
}
