<?php
/**
 * Plugin Name:       Free Shipping Checkbox
 * Description:       Adds an "Enable Free Shipping" checkbox to the WooCommerce Product Data tab and makes shipping free when every product in the cart has it enabled.
 * Version:           1.1.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Mahadi Hasan Sizan
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       free-shipping-checkbox
 * Domain Path:       /languages
 * WC requires at least: 8.2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'FSC_VERSION', '1.1.0' );
define( 'FSC_PLUGIN_FILE', __FILE__ );
define( 'FSC_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'FSC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once FSC_PLUGIN_PATH . 'includes/Autoloader.php';

MHS\FreeShippingCheckbox\Autoloader::register();

add_action(
    'before_woocommerce_init',
    static function () {
        if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', FSC_PLUGIN_FILE, true );
        }
    }
);

add_action(
    'plugins_loaded',
    static function () {
        MHS\FreeShippingCheckbox\Plugin::instance()->boot();
    }
);
