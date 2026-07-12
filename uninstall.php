<?php
/**
 * Uninstall Free Shipping Checkbox.
 *
 * Product free shipping flags are intentionally preserved unless the site
 * owner defines FSC_REMOVE_DATA as true before uninstalling.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

if ( ! defined( 'FSC_REMOVE_DATA' ) || true !== FSC_REMOVE_DATA ) {
    return;
}

global $wpdb;

$meta_keys = array(
    '_fsc_free_shipping',
    'enable_free_shipping',
);

foreach ( $meta_keys as $meta_key ) {
    $wpdb->delete( $wpdb->postmeta, array( 'meta_key' => $meta_key ), array( '%s' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
}
