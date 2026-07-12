<?php
namespace MHS\FreeShippingCheckbox\Admin;

use MHS\FreeShippingCheckbox\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Product_Meta {
    /**
     * Hook the product data checkbox and save handler.
     */
    public function __construct() {
        add_action( 'woocommerce_product_options_shipping', array( $this, 'render_checkbox' ) );
        add_action( 'woocommerce_admin_process_product_object', array( $this, 'save_checkbox' ) );
    }

    /**
     * Render the checkbox in the Product Data > Shipping tab.
     *
     * @return void
     */
    public function render_checkbox() {
        global $post;

        echo '<div class="options_group">';

        woocommerce_wp_checkbox(
            array(
                'id'          => Plugin::META_KEY,
                'value'       => Plugin::is_enabled_for_product( $post->ID ) ? 'yes' : 'no',
                'label'       => __( 'Enable Free Shipping', 'free-shipping-checkbox' ),
                'description' => __( 'Ship this product for free. Shipping is free when every product in the cart has this enabled.', 'free-shipping-checkbox' ),
                'desc_tip'    => true,
            )
        );

        echo '</div>';
    }

    /**
     * Save the checkbox state.
     *
     * WooCommerce verifies the product-data nonce and capabilities before
     * firing woocommerce_admin_process_product_object.
     *
     * @param \WC_Product $product Product being saved.
     * @return void
     */
    public function save_checkbox( $product ) {
        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce verified by WooCommerce core.
        $enabled = isset( $_POST[ Plugin::META_KEY ] ) ? 'yes' : 'no';

        $product->update_meta_data( Plugin::META_KEY, $enabled );
        $product->delete_meta_data( Plugin::LEGACY_META_KEY );
    }
}
