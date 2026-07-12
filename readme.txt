=== Free Shipping Checkbox ===
Contributors: mahadihasansizan
Tags: woocommerce, free shipping, shipping, product, checkbox
Requires at least: 6.5
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds an "Enable Free Shipping" checkbox to the WooCommerce Product Data tab and makes shipping free when every product in the cart has it enabled.

== Description ==

**Free Shipping Checkbox** lets you mark individual WooCommerce products as free-shipping products with a single checkbox — no shipping classes, coupons, or extra shipping methods required.

How it works:

* An **Enable Free Shipping** checkbox is added to the **Product Data > Shipping** tab of every product.
* At cart and checkout, if **every** product in the shipping package has the checkbox enabled, all shipping rates for that package are reduced to zero (including their taxes).
* If the cart contains any product without the checkbox, normal shipping costs apply.

Extras:

* Works with any shipping method (flat rate, table rates, etc.) — costs are zeroed at the rate level.
* WooCommerce HPOS (custom order tables) compatibility declaration.
* Developer filter `fsc_package_qualifies_for_free_shipping` to customise the qualification logic (for example, free shipping when *any* item qualifies).
* Clean uninstall: product flags are preserved by default; define `FSC_REMOVE_DATA` as `true` before uninstalling to remove them.

== Installation ==

1. Make sure WooCommerce is installed and active.
2. Upload the plugin ZIP through Plugins > Add New > Upload Plugin.
3. Activate **Free Shipping Checkbox**.
4. Edit a product, open **Product Data > Shipping**, and tick **Enable Free Shipping**.

== Frequently Asked Questions ==

= Why is shipping not free when a flagged product is in the cart? =

Shipping is only free when every product in the cart has the checkbox enabled. This prevents a single free-shipping product from making an entire mixed order ship for free. Developers can change this behaviour with the `fsc_package_qualifies_for_free_shipping` filter.

= Does it work with shipping methods other than flat rate? =

Yes. All shipping rates in a qualifying package are reduced to zero, whatever method provides them.

== Hooks ==

Filters:

* `fsc_package_qualifies_for_free_shipping( bool $qualifies, array $package )` — whether a shipping package gets free shipping.

== Data and Uninstall ==

Product free shipping flags are preserved on uninstall by default. To remove them, define `FSC_REMOVE_DATA` as `true` (e.g. in `wp-config.php`) before uninstalling.

== Changelog ==

= 1.1.0 =
* Rewritten with a modern, namespaced plugin structure (autoloader, separate admin and frontend classes).
* Checkbox moved to the Product Data > Shipping tab where shipping options belong.
* Free shipping now requires every product in the shipping package to be flagged (previously only the first cart item was checked).
* All shipping rates (not only flat rate) are zeroed for qualifying packages, including rate taxes.
* Product flag saved via the WooCommerce product object with the prefixed `_fsc_free_shipping` meta key; legacy `enable_free_shipping` values are still read and migrated on save.
* Added WooCommerce HPOS compatibility declaration, WooCommerce-missing admin notice, uninstall cleanup, and the `fsc_package_qualifies_for_free_shipping` filter.

= 1.0 =
* Initial release.
