<?php
namespace MHS\FreeShippingCheckbox;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Plugin {
    /**
     * Product meta key that stores the free shipping flag.
     */
    const META_KEY = '_fsc_free_shipping';

    /**
     * Legacy (v1.0) meta key, read as a fallback so existing products keep working.
     */
    const LEGACY_META_KEY = 'enable_free_shipping';

    /**
     * Singleton instance.
     *
     * @var Plugin|null
     */
    private static $instance = null;

    /**
     * Get the singleton instance.
     *
     * @return Plugin
     */
    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Boot the plugin once all plugins are loaded.
     *
     * @return void
     */
    public function boot() {
        if ( ! class_exists( 'WooCommerce' ) ) {
            add_action( 'admin_notices', array( $this, 'woocommerce_missing_notice' ) );
            return;
        }

        new Admin\Product_Meta();
        new Frontend\Shipping();
    }

    /**
     * Whether free shipping is enabled for a product.
     *
     * @param int $product_id Product ID.
     * @return bool
     */
    public static function is_enabled_for_product( $product_id ) {
        $product_id = absint( $product_id );

        if ( ! $product_id ) {
            return false;
        }

        $value = get_post_meta( $product_id, self::META_KEY, true );

        if ( '' === $value ) {
            $value = get_post_meta( $product_id, self::LEGACY_META_KEY, true );
        }

        return 'yes' === $value;
    }

    /**
     * Show an admin notice when WooCommerce is not active.
     *
     * @return void
     */
    public function woocommerce_missing_notice() {
        if ( ! current_user_can( 'activate_plugins' ) ) {
            return;
        }

        printf(
            '<div class="notice notice-error"><p>%s</p></div>',
            esc_html__( 'Free Shipping Checkbox requires WooCommerce to be installed and active.', 'free-shipping-checkbox' )
        );
    }
}
