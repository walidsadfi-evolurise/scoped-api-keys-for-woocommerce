<?php
/**
 * Remove everything the plugin stored.
 *
 * @package ScopedApiKeys
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

global $wpdb;
$evosak_p = $wpdb->prefix . 'evosak_policies';
$evosak_u = $wpdb->prefix . 'evosak_usage';
$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $evosak_p ) ); // phpcs:ignore WordPress.DB
$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $evosak_u ) ); // phpcs:ignore WordPress.DB
delete_option( 'evosak_settings' );
delete_option( 'evosak_db_version' );
$evosak_t = $wpdb->get_col( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE '_transient_evosak_rate_%' OR option_name LIKE '_transient_timeout_evosak_rate_%'" ); // phpcs:ignore WordPress.DB
foreach ( (array) $evosak_t as $evosak_name ) {
	delete_option( $evosak_name );
}
wp_clear_scheduled_hook( 'evosak_purge_usage' );
