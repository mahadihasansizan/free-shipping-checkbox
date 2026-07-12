<?php
namespace MHS\FreeShippingCheckbox\Frontend;

use MHS\FreeShippingCheckbox\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Shipping {
    /**
     * Hook the shipping rate adjustment.
     */
    public function __construct() {
        add_filter( 'woocommerce_package_rates', array( $this, 'apply_free_shipping' ), 10, 2 );
    }

    /**
     * Zero out shipping costs when the package qualifies for free shipping.
     *
     * @param array $rates   Shipping rates keyed by rate ID.
     * @param array $package Shipping package being quoted.
     * @return array
     */
    public function apply_free_shipping( $rates, $package ) {
        if ( ! $this->package_qualifies( $package ) ) {
            return $rates;
        }

        foreach ( $rates as $rate ) {
            if ( 'free_shipping' === $rate->get_method_id() ) {
                continue;
            }

            $rate->set_cost( 0 );
            $rate->set_taxes( array() );
        }

        return $rates;
    }

    /**
     * Whether every product in the package has free shipping enabled.
     *
     * @param array $package Shipping package.
     * @return bool
     */
    private function package_qualifies( $package ) {
        if ( empty( $package['contents'] ) || ! is_array( $package['contents'] ) ) {
            return false;
        }

        $qualifies = true;

        foreach ( $package['contents'] as $item ) {
            if ( empty( $item['product_id'] ) || ! Plugin::is_enabled_for_product( $item['product_id'] ) ) {
                $qualifies = false;
                break;
            }
        }

        /**
         * Filter whether a shipping package qualifies for free shipping.
         *
         * @param bool  $qualifies Whether every product in the package is flagged.
         * @param array $package   Shipping package.
         */
        return (bool) apply_filters( 'fsc_package_qualifies_for_free_shipping', $qualifies, $package );
    }
}
