=== Pre-Orders for WooCommerce ===
Contributors: yoohw
Tags: woocommerce, pre order, stock status, release date, product launch
Requires at least: 6.5
Tested up to: 7.2
WC tested up to: 10.9
Requires PHP: 7.4
Stable tag: 1.4.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Accept WooCommerce preorders with expected availability dates, per-order quantity limits, and customer updates.

== Description ==

Pre-Orders for WooCommerce lets you sell upcoming products by adding an **On preorder** stock status to simple products and individual variations. Show shoppers when an item is expected to be available and give them a clear way to order it in advance.

= Set up preorders =

* Set an expected availability date and customize the preorder button text. Preorder labels and dates can appear on product pages, in the catalog, in the cart and checkout, and in order details and WooCommerce emails.
* Set a maximum preorder quantity per order. Variations can use their own limit or inherit the parent product's limit.
* Let customers with mixed carts choose whether to receive all items together or have available items sent separately. The plugin saves the preference for your fulfillment team.
* Exclude selected payment methods when a cart contains any preorder item. The restriction applies to the entire cart.

The plugin supports WooCommerce High-Performance Order Storage (HPOS) and both classic and block-based cart and checkout. Delivery preferences and payment method exclusions work with both checkout types.

= Manage dates, orders, and notifications =

* Open **Products > Pre-orders** to review active products, open orders, preorder units, and pending customer updates. Search by product name or SKU and filter products by schedule, including overdue items and items without an expected date.
* Review affected open orders when a date moves later and send a delay email through WooCommerce. The overview tracks sent updates so customers can receive one notice per order for the same product and date.
* Complete preorders automatically on the expected date or confirm availability manually in **Products > Pre-orders**. Enable administrator reminders and customer availability emails as needed.
* Filter **WooCommerce > Orders** by preorder history, including mixed orders and orders for products that have since become available. Order details show the stock status and date recorded at checkout alongside the current product information.

= Premium upgrade: WooCommerce Stock Manager =

WooCommerce Stock Manager is YoOhw Studio's premium upgrade for stores that manage preorders and backorders alongside purchasing, receiving, and fulfillment. It adds supplier records, reorder suggestions, purchase orders, restock batches with partial receiving, and stock movements across multiple locations. It can reserve or allocate incoming stock to orders and show which orders are ready to fulfill. Inventory alerts, reports, and audit history are available through optional modules.

[Explore WooCommerce Stock Manager](https://yoohw.com/product/woocommerce-stock-manager/)

== Installation ==

1. Make sure WooCommerce 8.0 or later is installed and active.
2. In WordPress, go to **Plugins > Add New Plugin**, search for **Pre-Orders for WooCommerce**, and install and activate it. You can also upload the plugin ZIP from the same screen.
3. Edit a simple product or variation and set its stock status to **On preorder**. Set the **Available date** if you know when the item will be ready, optionally set a **Preorder limit**, and save.
4. Open **WooCommerce > Settings > Products > Pre-orders** to configure the button text, completion mode, delivery preferences, and payment method exclusions.
5. Use **Products > Pre-orders** to monitor and manage active preorders.

== Frequently Asked Questions ==

= Can I accept preorders without an expected availability date? =

Yes. If you want to confirm availability yourself, select **Confirm availability manually** under **WooCommerce > Settings > Products > Pre-orders**. Use **Confirm available** in **Products > Pre-orders** when the item is ready, even if it has no date.

= What happens when the expected date arrives? =

In the default automatic mode, WordPress cron attempts to mark the product or variation **In stock** on the expected date. Both automatic and manual completion follow WooCommerce stock rules. Manage stock quantities and fulfill orders through WooCommerce.

= Which preorder emails can the plugin send? =

Enable the customer availability email under **WooCommerce > Settings > Emails** and the administrator reminder under **WooCommerce > Settings > Products > Pre-orders**. To notify customers about a postponed date, review and send the delay update from **Products > Pre-orders**.

= How do preorder quantity limits work? =

The limit applies per order to the product or variation. A limit of `0` allows any quantity permitted by WooCommerce. A variation can also inherit its parent product's limit.

= How are preorder payments handled? =

WooCommerce processes payment for the entire order through its available gateways. If you configure exclusions for preorder carts, WooCommerce offers the remaining eligible gateways in classic and block checkout.

= Can I see the date the customer saw at checkout? =

Open the order in **WooCommerce > Orders** and compare **At checkout** with **Current product**. Orders placed before checkout snapshots were introduced may show an unknown value if no historical date was recorded.

== Changelog ==

= 1.4.1 (December 8, 2026) =
* Fix: Restore automatic preorder completion and upcoming administrator reminders when the plugin is reactivated.
* Fix: List only the items that just became available in customer emails for orders with multiple preorders.
* Fix: Filter open preorder orders in both HPOS and legacy WooCommerce order storage.
* Security: Verify WooCommerce nonces when saving preorder quantity limits for products and variations.
* Remove: Retire the legacy external email subscription integration.
* Improve: Refresh the readme and add the WooCommerce Stock Manager upgrade information.

For older release notes, see `changelog.txt`.
