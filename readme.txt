=== Marketplace for WooCommerce ===
Contributors: Webkul
Tags: b2c marketplace, marketplace for woocommerce, marketplace plugin, multi-vendor marketplace, woocommerce marketplace
Requires at least: 6.7
Tested up to: 6.8
Stable tag: 6.4.0
Requires PHP: 7.4
Tested up to PHP: 8.4
WC requires at least: 9.8
WC tested up to: 10.3
WPML Compatible: yes
Multisite Compatible: yes
License: license.txt file included with plugin
License URI: https://store.webkul.com/license.html

This plugin converts the WooCommerce store into a multi-vendor store. Using this plugin, the vendor can manage the inventory, shipment, vendor profile page, vendor collection page, and much more.

== Installation ==

1. Upload the `wk-woocommerce-marketplace` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Configure the plugin using the 'Marketplace' menu.

== Frequently Asked Questions ==

1. Can multiple vendors sell the same product?
Ans: You can check our WooCommerce Marketplace Price Comparison module which will allow multiple vendors to sell the same product.

2. Can the vendor set the shipping method on its own?
Ans: In this module, the admin can set the shipping for the vendor, but if you want the customer should define its shipping, then you can check the Marketplace Table Rate Shipping module.

3. Will the module works with the WooCommerce themes?
Ans: Our marketplace will work with every theme based on the default functionality of WooCommerce.

4. Can the customers buy the products of the different vendors at the same time?
Ans: Yes, the buyer can purchase products from different vendors by merely adding the products to the cart and then proceeding to checkout.

5. What types of commissions can be set by the Store owner?
Ans: The store owner can set the commission in two types:
	• Global commission – The commission will be applied to all vendors.
	• Vendor’s Commission – The commission will be applied to the selective vendor only.

6. How can I convert the WooCommerce website into a multi-vendor website?
Ans: You can purchase the WooCommerce Multi-Vendor Marketplace module.

For any Query please generate a ticket at https://webkul.com/ticket/

== 6.4.0 (2025-10-30) ==
Fixed: Variation tab select layout and appearing extra labels if not enabled for variations.
Fixed: WPML compatibility for translated posts not updating their product type.
Fixed: Withdrawal settings page layout, and adding a tooltip to UPI for explaining it to non-Indian merchants.
Fixed: Registration issues while the woocommerce my-account page is customized for ajax.
Fixed: Fatal error on vendor backend dashboard.
Fixed: Notice in admin product settings if fulfillment image is empty.
Fixed: Vendor shops are not being searched by shop name on vendor list page
Fixed: Reporting flag without reason is not working properly.
Fixed: Compatibility with WooCommerce 10.3 for select2 handle changed to wc-select.
Fixed: Frontend vendor product page setting not working for pagination.
Renamed: The setting tabs in admin settings page for more clarity.
Updated: Chat JS for vendor's frontend dashboard from, enqueued it from CDN for faster loading.
Removed: The Vendor registration from separate vendor registration page, it is now happens from seller central page.
Added: eMart theme compatibility and fixed minor styling issues.
Added: Tooltips on flag setting page.
Added: View Profile link in vendor listing page in admin side.
Added: Product images on vendor invoices.
Added: An ajax loader on attributes tab on product edit page when loading existing attribute terms.
Added: Become vendor registration link to seller central page and removed the legacy become vendor form from my-account.
Added: Setting to show legacy registration fields on my-account page.
Added: Shortcode to display the seller central layout on any page.
Added: Seller central page for showing onboarding information to new vendors and registration.
Added: Seller central feature for vendor onboarding information and registration steps.
Added: Register as a vendor link below register button on my-account page conditionally when vendor registration is disabled from the my-account page.

== 6.3.0 (2025-08-06) ==
Fixed: Other language attributes appearing in variation tab with WPML.
Fixed: Notice of undefined variable on view collection page in legacy profile.
Fixed: Mail content and typos while fixing the test emails.
Fixed: Shippings were working even after disabled from vendor instance.
Fixed: The words 'Sale' & 'Order' were not translatable on vendor dashboard graph.
Fixed: Fatal error on vendor product ordered mail.
Fixed: WPML compatibility for product categories crated the base product in other than default language.
Fixed: The issue with legacy vendor's profile.
Fixed: No result found text was not translatable coming from select2 libraries.
Fixed: Delete shipping classes of vendor on its deletion.
Fixed: Double slashes in the mail and dashboard redirect links.
Fixed: Variable product were showing out of stock even their children are in stock.
Fixed: Test email was not working from woocommerce email settings sections.
Fixed: All attributes terms are showing in the variation tab instead of selected attributes in the attribute tab.
Fixed: Add review and view all reviews pages were not working in legacy profile.
Fixed: Issues with custom marketplace shipping calculations.
Fixed: Issue with withdrawal table not loading when no withdrawal requests are present.
Fixed: Commission calculation issues with fixed commission and percentage commission.
Fixed: A customer can report a vendor again and again from their profile and getting undefined notice in message.
Removed: Custom flat rate, free shipping and local pickup shipping methods and used woocommerce native methods.
Removed: Duplicate global attributes management from vendor dashboard as provided option to use woocommerce global attributes.
Added: Vendor invoice feature to allow vendors to upload custom invoices to their orders.
Added: Feature to hide customer details from vendor when enabled by admin settings.
Added: Feature to make own product non-purchasable for vendors.
Added: Preview button in product listing table actions and on product edit page, at the place of view button for draft products.
Added: Feature to allow the vendor to set product tags and brands from their frontend dashboard.
Added: Product count to vendor list widget against the vendor name.
Added: Shortcode to show the vendors list on any page along with their product count and link to store.
Added: Compatibility with Betheme, Porto and other themes for vendor profile products listing.

== 6.2.0 (2025-06-10) ==
Fixed: Security issues on adding/updating favorite vendor.
Fixed: Become a vendor button link not working on My-Account page.
Fixed: WPML compatibility with additional vendor profile fields.
Fixed: The pay button were not working on admin dashboard to paying to vendors.
Fixed: Vendor shipping classes were not deleting on deleting a vendor.
Fixed: The 'Sold By' text was not translatable.
Fixed: The vendor dashboard graph not showing the correct data when HPOS is enabled.
Fixed: A conflicts with Google Kit plugin in registering a module.
Fixed: Commission settings were accepting negative values.
Added: Vendor email template for placing new order with vendor log and other details.
Added: Fixed commission along with percentage commission feature.
Added: Feature for admin to change a customer to vendor.
Added: Global attributes accessibility feature to vendor.
Added: Shipping title in email notifications.

== 6.1.0 (2025-04-02) ==
Fixed: Shop name not accepting Hebrew characters in WPML compatibility.
Fixed: Store collection page link were not working on legacy profile page.
Fixed: Add review and all feedbacks pages were not working.
Fixed: Translated vendor pages urls on single product page, cart page, checkout page and thank you page.
Fixed: Product status were not translating automatically on vendor frontend dashboard.
Added: New withdrawal features for vendor to withdraw their amount in their default payment mode.
Added: Feature to vendor dashboard to add their payments methods and choosing one of them as default.
Added: Feature to apply charges on withdrawals.
Added: Three modes of withdrawal viz. Bank transfer, UPI and Paypal.
Added: Hooks for adding extra product fields on vendor add products.
Added: Grids on vendor transactions page regarding total earning, withdrawal, pending, refunded and last withdrawal amounts.
Added: New structure for vendor profile URL to support better SEO.
Added: WPML compatibility for custom vendor user meta fields.
Added: WPML compatibility for translated vendor pages.
Added: Visit vendor dashboard in my-account page for vendor login.
Added: WPML compatibility for translating shop name, about shop, policies of vendors.
Added: New shortcode to display vendor profile link in product page to support product pages created using Elementor and other Page builders.
Added: Loader on vendor profile collection page until products are loading.

== 6.0.0 (2025-01-17) ==
Fixed: Strings used in js file were not getting translated.
Fixed: Issue with showing wrong total and item count in order at vendor end if order have multiple vendors.
Fixed: Site footer also printing in vendor invoice.
Fixed: Variation enable setting not working and hide private variations.
Fixed: Notices showing for deleted gallery images.
Added: New profile layout and Simplified the navigation on tabs.
Added: New feature of reporting a vendor by customer with flags.
Added: New feature of reporting a vendor's products by customer with flags.
Added: Feature to choose default variation on vendor's frontend Dashboard.
Added: wpml-config file for WPML compatibility.
Added: Numbered invoice file name based on order number for vendor and admin.
Added: Compatibility with block based themes, conflicting on vendor profile pages.

== 5.6.1 (2024-11-06) ==
Fixed: Issues with admin menu registration and license activation.
Fixed: Issues with saving wildcard postcodes in zone region for vendors.
Fixed: Issues with order history pagination and and filter on vendor's dashboard.
Added: New features "Deduct Discount  From". The coupon amount will be borne by the admin or vendor or both depending on the admin settings.
Added: New features "Product Fulfillment". On the single product page product Fulfillment label will be shown if configured by the vendor.
Added: New features "Admin News". Admin can publish news and these will listed on the vendor's dashboard.
Added: Order filter grids on the vendor's dashboard order history page.
Added: Plugin update notification for all Webkul plugins once a new release is pushed on Codecanyon.

== 5.6.0 (2024-08-23) ==
Fixed: Issue in pagination on frontend order history page.
Fixed: Deleted product names were not showing in vendor invoices.
Fixed: Deleted vendor query success notice again and again on page refresh.
Added: Primary and secondary color code settings for vendor dashboard graph data.
Added: Google Analytics feature for vendors, now vendors can also configure events to track the product view and sales.
Added: Vendor attributes management feature, now vendors can create and use global product attributes and their terms while creating and updating products and variations.
Added: 5 new product filter grids on the vendor frontend dashboard product listing page. Namely: Published, Low-stock, Out of stock, Draft, and On sale products.
Added: Vendor return, shipping, and privacy policies section under the vendor profile shop section. Shown it to the customer on the vendor's profile page.
Added: Low stock notification feature for the vendor, now vendor will get an email notification when product stock goes below the low stock threshold.
Updated: Minimum WP required values to 6.5.
Updated: Google Analytics feature for version 4, i.e. GA-4 as Universal Analytics(GA-3) has been deprecated on July 24.
Removed: Anonymize IP settings from Google Analytics as it is already enabled in GA-4.

== 5.5.5 (2024-06-27) ==
Fixed: Transactions count showing wrong number when search in vendor backend dashboard.
Added: Manage shipping classes link on Shipping page for vendor.
Added: Review link on plugin listing page.
Added: Purchase code validation on admin pages.

== 5.5.4 (2024-05-13) ==
Fixed: Space is removing from shipping title on vendor end.
Added: Become a vendor section on customer's my account section and buyer menu widget.
Added: Filter to apply dynamic button color on shipping methods on vendor dashboard.

== 5.5.2 (2024-03-22) ==
Fixed: Become a vendor form submission issue.
Added: Compatibility with WooCommerce Cart and Checkout blocks.
Added: Dynamic icon for Become a vendor endpoint on my-account page.

== 5.5.1 (2024-01-31) ==
Added: Compatibility with WordPress 6.4.3, not uploading the zip on new sites.
Added: Minimum Marketplace Lite required version 1.0.0

== 5.5.0 (2024-01-22) ==
Fixed: Multiple security and Nonce verification issues.

== 5.4.2 (2024-01-05) ==

Vendor Frontend Dashboard:
	Fixed: Vendor shipping classes are not updating.
	Fixed: Button style on shipping settings page.
	Fixed: Shipping charges were not updating for flat and local shipping.

Vendor Backend Dashboard:
	Fixed: Refund quantity and refunded amount not showing.
	Fixed: Vendor profile is not updating.
	Fixed: Allowed product types rule is not following and showing all product types.
	Updated: Chart UI on with latest libraries.

Admin Dashboard:
	Fixed: User role from vendor to customer is not updating.
	Fixed: Order approval setting is not updating for vendors.

== 5.4.0 (2023-11-15) ==
Fixed: Vendor posts count on vendor backend dashboard.
Fixed: Searching is not working on ask to admin list.
Moved: Basic functionalities in our lite module.
Added: Allow admin to add a new vendor from dashboard.
Added: Support for out all marketplace addons via pro module only.

== 5.3.0 (2023-06-30) ==
Fixed: Notices due to conflicts with the Multi-currency plugin.
Fixed: Issue in adding and deleting shipping zone.
Fixed: Mails are sent only to the first vendor in case of multiple vendors in an order.
Fixed: Issues in deleting shop followers and favorite vendors.
Fixed: Total amount calculation in vendor's mail.Added: Caching on multiple database queries to optimize the code and speed up loading.
Added: Accept terms and conditions checkbox on the 'Vendor registration' and 'Become a Vendor' pages.
Added: Sold By Vendor name on 'Add to Cart' button hover on catalog pages.

== 5.2.4 (2022-12-26) ==
Fixed: Calculations on total sales and remaining amount on vendor dashboard.
Fixed: Commission calculation in case of admin order and advanced commission.
Fixed: Notice on refund and invalid refund amount issue on vendor dashboard.
Fixed: Issue with maximum amount restriction upto 999 in miscellaneous settings on vendor dashboard.
Fixed: Variation name are not showing on vendor order views page.
Fixed: Notice showing to vendor on adding and editing products when no product type is allowed from admin.
Added: Feature for adding Google Map API key for showing top billing countries on vendor dashboard properly.
Added: Settings and documents link in plugin meta row.
Added: TineMCE editor on shop about section on vendor dashboard.
Added: Vendor mapping on creating an order from admin end to list the order on vendor dashboard.
Added: Simplified UI on changing product status on vendor dashboard.
Added: Appropriate price validation message on vendor product edit as in WooCommerce.
Added: Default shop name as vendor name and shop slug as vendor's username.
Added: Setting for Admin Dashboard endpoint text on vendor end.

== 5.2.2 (2022-08-19) ==
Fixed: Rollback SEO-friendly URL with setting to remove shop name and shop URL from the vendor registration page.
Fixed: Vendor id not decoding to vendor shop's URL in emails.
Fixed: Shipping calculation issue in case of virtual product is in the cart for a vendor.
Fixed: Shipping calculation issue in case of a vendor has not added any shipping.
Fixed: Zero amount shipping not showing shipping method on checkout.
Fixed: The order number was not showing on the view order page for the vendor dashboard.
Fixed: Pagination not working properly on vendor's store collection page.
Fixed: Product filter in admin product listing page under marketplace.
Fixed: Shipping was showing multiple times on vendor order view page in case of multiple vendor's product in the order.
Fixed: Top billing country are not plotting on the map on vendor's dashboard.
Fixed: Discount was not showing on vendor's invoice.
Fixed: Invoice link in admin order listing page.
Fixed: Product link on notification section on vendor dashboard.
Added: Feature to allow paragraph in about shop page.
Added: Feature to add zero-price product from vendor's dashboard.
Added: Deleted vendor's reviews in admin to allow its cleaning if needed.
Added: Security validation on editing/deleting shipping zone.
Added: Support for webp images on vendor profile update.

== 5.2.0 (2022-03-30) ==
Fixed: Shipping calculations according to class price configuration for flat rate shipping.
Fixed: Vendor registration from the radio button to native one and removed color full styling to avoid theme conflicts.
Fixed: Notice showing due Optional parameter before required parameter.
Fixed: Issues on image upload on vendor dashboard.
Fixed: Showing other Vendor and admin's shipping on the vendor's backend dashboard if the vendor was deleting a shipping zone.
Fixed: SKU validation and removed required condition frontend vendor product form as in WooCommerce.
Fixed: Product creating again and again on page refresh on vendor frontend dashboard.
Fixed: Downloads files are not showing on the vendor product edit page.
Fixed: Form re-submission issues on page refresh.
Fixed: Vendor profile link from order view and edit page.
Fixed: Issue with removing fraction part from default commission on vendor registration.
Fixed: Product sorting based on price in admin vendor product listing page.
Added: Frontend vendor dashboard endpoints to WooCommerce My Account Page.
Added: CSRF security on product delete on the frontend.
Added: Filter to hide SKU field from frontend product add/update form.
Added: Default product status as published on adding a new product by the vendor if they are allowed to publish.
Added: Price validation on vendor product adds/updates according to WooCommerce dynamic decimal separator.
Added: Admin notice when registration is disabled from WooCommerce settings.
Added: Support and Services menu for direct links to our contacts.
Removed: Frontend vendor dashboard endpoints from vendor page.
Removed: Native WooCommerce shipping methods as they do not work with our marketplace.

== 5.1.3 (2021-12-24) ==
Fixed: Review section for vendor login and guest user.
Fixed: Notice throwing on shipping class update.
Fixed: Days format in notifications section on vendor dashboard.
Fixed: A vendor shipping visible to other vendors on the backend dashboard.
Fixed: Conflicts on vendor registration with HM Multiple Roles plugin.
Fixed: Responsive issue on vendor shipping popup.
Fixed: Admin Dashboard menu links not redirecting to the backend for vendor login.
Fixed: Advanced commission module availability check condition.
Added: Compatibility with the Martfury theme and resolved styling conflicts.
Added: Compatibility with the WoodMart theme.
Added: Compatibility with the Woostify theme.
Added: 'Given by' column in backend feedback listing.

== 5.1.2 (2021-11-15) ==
Fixed: Email contents and setting keys to allow email translation for WPML sites.
Fixed: Order history and order views page data.
Fixed: Approve and disapprove process stuck on multilingual site.
Fixed: Issues in updating shipping classes from vendor frontend.
Fixed: Showing vendor name on vendor profile page instead of the vendor shop name.
Fixed: Vendor shipping layout and functionality for multiple shipping classes.
Fixed: Variations are not removed from the vendor product edit page.
Fixed: XSS vulnerabilities issues in registration forms.
Fixed: White screen issues on adding products and shipping on some PHP versions.
Fixed: Issues in deleting shop followers and favorite vendors.
Fixed: Shipping classes appearance on the vendor and admin product edit pages on front end and backend both.
Fixed: Shipping calculation for vendor shipping through classes.
Fixed: Assign product action not working for the translated site.
Fixed: SKU validation issue.
Fixed: Image upload issues from vendor front end.
Fixed: Icons are not showing on vendor dashboard endpoints.
Fixed: Custom footer messed up style on order history on vendor backend dashboard.
Fixed: Social URL and logo images update issues from vendor backend dashboard.
Added: Compatibility with custom registration plugin for field validations.
Added: Settings to enable translation capability to vendors with WPML globally and individually.
Added: Dynamic weight and dimensions units for vendor products.
Added: Option to show 'Shop Name' in vendor list widget.
Added: Loader on clicking the favorite vendor heart icon on the single product page.
Added: Compatibility with eMarket theme to show notices properly on shipping zone operations.
Added: Filter hook for adding custom filed on add product form on vendor front end.
Added: Zipcode validation using WC function on the vendor profile page.
Added: Recipients option in vendor emails similar to new WooCommerce email structure.

== 5.1.0 (2021-10-20) ==
Fixed: Shipping calculations and their appearance issues.
Fixed: Redundancy in review system UI.
Fixed: HTML content is not storing properly in database form product description and short description fields.
Fixed: Currency position according to WooCommerce settings on Vendor dashboard grids.
Added: Minimum order amount feature for admin and vendor.
Added: Vendor shop link on order items.
Added: Become a vendor feature for customers in the store.
Added: Product quantity limit feature for admin and vendor's product i.e. Maximum Purchasable Quantity
Added: Order approval feature for vendor's product.
Added: Dynamic SKU feature for vendor's product.
Added: Sold by title on products on cart and checkout page.
Added: Compatibility with some popular themes for vendor dashboard layout.
Improved: Vendor profile UI to focus more on payment information.
Improved: Feedback statuses pending, approved, disapproved.

== 5.0.2 (2021-07-12) ==
Added: Google analytics feature to track customer activity on the site.
Added: Google analytics to track purchases, product sales, vendor product's activities.
Added: Anonymize IP feature in Google analytics feature.
Added: Option to select custom vendor page from MP general settings.
Added: Fallback function to create DB tables if it was failed on activation.
Improved: Coding standards based on PHP and wp coding standards.

== 5.0.1 (2021-05-27) ==
Enhancement - Added filter and action hooks for better compatibility with other addons.
Removed - Unnecessary regular and sale price fields from add and edit product form for variable and grouped products.
Added - Success notice on vendor registration.
Fixed - Fixed Vendor can access some admin sections in the admin dashboard.
Fixed - Fixed Vendor add product page warning with PHP 7.4+.
Fixed - Database tables were not created thus vendors are not listed.
Fixed - Coding standard using WordPress and WooCommerce ruleset.
Fixed - Setting getting empty after updating from older versions.
Added - Validation on -ive and empty commission value and added percentage symbol.
Fixed - Handled issue with an empty row in vendor listing when a vendor is deleted.
Fixed - SKU is deleting automatically when updating the product.
Fixed - Query sorting order, the latest vendor will appear at the top.
Fixed - Shipping popup styling and missing title on the backend for MP Flat Rate shipping.
Fixed - Issue with sending mail by the vendor to their shop-followers.
Fixed - Issue with adding and updating Variable and grouped products.

== 5.0.0 ( 2020-12-20 ) ==
Enhancement - Changed coding structure as per Webkul default code structure.
Enhancement - Added feature that vendor can configured shipping class in Marketplace Flat Rate Shipping
Enhancement - Unique value should save when Endpoint save.
Enhancement - Added pagination where all vendor review display on vendor profile view page.
Fixed - Vendor order status issue when order placed from two different vendor.
Fixed - Vendor can publish product from separate dashboard even he is now allow for the same.
Fixed - product stock status issue on vendor product list page at vendor end.

== 4.9.3 ==
Enhancement - Added Marketplace Local Pickup and Marketplace Free shipping Method.
Enhancement - Compatibility With Marketplace Tax Manager.
Enhancement - Tax Refund by vendor.
Fixed - Deletion in Product variation.

== 4.9.2 ==
Enhancement - Added an thumbnail for the product image if uploaded by vendor.
Enhancement - Added new hooks.
Enhancement - Allowed Multiple Shipping Option.
Enhancement - Added Option to show Admin Shipping zones or Vendor Shipping Zones at Cart Page
Fixed - Issue in displaying total vendor amount with respective refunded amount at vendor order page at admin end.
Fixed - Rewrite rules array issue.

== 4.9.1 ==
Enhancement - Allow user to change endpoints and title of user Dashboard.
Removed - The dependency on datatable.
Fixed - admin mail issue while vendor register

== 4.9.0 ==
Enhancement - Added compatibility for Multisite.
Enhancement - Added Refund management at vendor end.
Enhancement - Added email templates for vendor for following order status: on-hold, processing, completed, refunded, failed and cancelled.
Enhancement - Added some translations.
Enhancement - Added compatibility with WC Marketplace Split Order plugin.
Fixed - Transaction query.

== 4.8.4 ==
Fixed - Virtual product issue on vendor side.
Fixed - Vendor mail for new order.
Fixed - Shipping page issue.
Fixed - Vendor approve issue on vendor-list page.
Added - Tweak css for feedback popup.
Enhancement - Updated the commission part.
Enhancement - Added email templates
Enhancement - Added pagination in products list page in backend to load products faster.
Enhancement - Added compatibility with Webkul Marketplace Event Manager plugin.
Enhancement - Added compatibility with Webkul Marketplace Multi-currency plugin.

== 4.8.3 ==
Enhancement - Fixed error on vendor creation on admin side.
Enhancement - Updated transaction function.
Enhancement - Fixed vendor register mail issue.
Enhancement - Fixed the product type issue admin side.
Enhancement - Fixed the product meta data issue on vendor end.
Tweak - Added additional information on vendor order mail.
Tweak - Added compatibility with Webkul Marketplace USPS shipping.
Tweak - Added hook for adding order meta data on vendor side.

== 4.8.2 ==
Fixed - The translation issue.
Fixed - Product listing issue.
Fixed - Notification issue.
Fixed - Issues regarding vendor slug.
Updated - Vendor page css.
Updated - Commission management.


== 4.8.1 ==
Updated - Vendor stat for showing only vendor data.
Fixed - Shipping issue.

== 4.8.0 ==
Added - Feature of separate vendor dashboard for vendor.
Added - Translation support where missing.
Added - Additional fields provided for vendor country and state in profile page.
Added - Vendor query management.
Added - Additional hooks and filters.
Added - Mail template for admin answer regarding query.
Fixed - Responsive issues.
Fixed - Shipping class issue.
Fixed - The shipping and discount issue.
Fixed - The countries SVG layout issue.
Fixed - Mail preview issue.
Updated - The commission management.

== 4.7.4 ==
Added - Marketplace extension tab at admin end for showing addons and other Webkul WordPress and WooCommerce plugins.
Added - Vendor can now delete the particular shipping method while editing shipping zone.
Added - Check for the WC_Admin_Report at dashboard.
Fixed - The Emogrifier issue while sending mail to vendor while ordering.
Fixed - Error in adding shipping zone at vendor end due to updated version of WooCommerce 3.4.
Fixed - jquery error while vendor creating product.
Fixed - Warnings and added link to login page in favourite vendor product page.

== 4.7.3 ==
Added - Nonce to prevent CSRF vulnerability in product delete at vendor end.
Updated - Grouped product addition flow as per WooCommerce 3.x.x.
Updated - Icons in the pages, used Webkul Rango fonts in place of Font Awesome.
Updated - Price display in product list at vendor end.

== 4.7.2 ==
Added - Filter to search by vendor in marketplace product page at admin end.
Added - Product page link in products in order details page vendor end.
Added - Variation details in order view for variable product.

== 4.7.1 ==
Introduced -  Category tree at vendor end.
Restricted -  Vendor from accessing admin end.
Updated - New order mail action for vendor.
Updated - Vendor delete page layout.
Fixed - Generated password for new user in email notification.

== 4.7.0 ==
Introduced - Transactions.
Added - Mass assign products to vendors added.
Added  - Upsells/Crosssells feature for vendor.
Added - Vendor reviews approval from admin end.
Added - Backend set vendor category and product type by admin.

== 4.6.0 ==
Added - A buyer can give review to vendor in a more interactive way.
Added - Marketplace Vendor Menu with the WooCommerce default menu to make it more accessible.
Added - Log in "Ask To Admin" feature at vendor-end.
Added - Visibility of vendor rating at product page.
Added - Vendor Profile asset visibility configuration at admin-end.
Added - Multiple selection of product gallery images at vendor-end.
Added - Manual commission pay feature.
Added - Inbuilt Marketplace Flat Rate Shipping.
Fixed - Login with Facebook while reviewing vendor fixed.
Fixed - All XSS vulnerabilities.
Updated - Email template feature, and preview added.
Updated - Marketplace Vendor Dashboard with new and interactive charts.
Updated - Front-end design (layout) [Major Update].

== 4.5.0 ==
Added - Vendor preview and collection page restrictions.
Added - Shipping access restrictions for vendor.
Added - Product update notice at vendor end.
Added - Multiple file upload for downloadable product at vendor end.
Fixed - Variable product issue.
Fixed - Default Dashboard view at vendor end.
Fixed - XSS vulnerability at vendor's profile edit page.
Fixed - Vendor shop follower page design issue.
Updated - Rewrite rules.

== 4.4.0 ==
Added - Multi-language feature.
Added - .pot file.
Added - Code standardization.
Introduced - E-mail templates for various actions like vendor registration, ask to admin, etc.
Introduced - Notification center at admin as well as vendor end.

== 4.3.2 ==
Introduced - Separate Vendor Registration feature which can be managed by admin.

== 4.3.1 ==
Added -  Feature to convert customer into vendor by changing role and vice-versa.
Updated - Module as per new version of WooCommerce i.e., 3.0

== 4.3.0 ==
Introduced - New Invoice management feature in plugin for vendor and admin end.
Introduced - New shop follow feature / Favourite Vendor in marketplace plugin.
Fixed - My account pages calling bugs.

== 4.2.3 ==
Updated - Hook in Vendor Panel list files for adding more tabs by plugins.

== 4.2.2 ==
Introduced - Vendor shipping management.
Fixed - Bug in deletion of zone to vendor meta table and page reloaded once zone cost is defined.

== 4.2.1 ==
Fixed - Bugs related to visibility of vendor product.

== 2.3.0 ==
Added - Product by feature on product page.
Fixed - Edit product page vulnerability issue.
Updated - Setting page admin hidden value for vendor page title.
Updated - Rewrite rule for shop address.
Updated - Phone number validation.

== 2.2.0 ==
Fixed - Bugs related with admin end.
Fixed - Facebook login issue.

== 2.1.0 ==
Fixed - Bugs with DEBUG MODE true

== 2.0.0 ==
Updated - Version with many bugs fixed and new controls to vendor.

== 1.0.0 ==
Initial release
