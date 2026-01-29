=== WK Plugin Updates ===
Contributors: Webkul
WPML Compatible: yes
Multisite Compatible: yes
Tags: webkul plugins, updates, real-time update

It provides real-time plugin update push notification on plugin listing page in admin.

== Installation ==

1. Open terminal for the root of the plugin in which you are adding this submodule.
2. Add submodule using git command. `git submodule add {repo link}`
3. Copy the autoload file from any implemented module like Group Buy, Wallet system etc.
4. Add a plugin header * WKPU_Updates: {latest version}.
5. You will start receiving real-time plugin update notification.

== Frequently Asked Questions ==
No questions asked yet

== Feel free to do so. ==
For any Query please generate a ticket at https://webkul.com/ticket/

== 1.4.1 (2025-10-31) ==
Updated: The wkwc_show_admin_notice function to print notices using wc_print_notice on frontend also.

== 1.4.0 (2025-10-29) ==
Moved: Module Security related code from Marketplace to updates submodule.
Moved: Creating tabs function to be used globally in MP and WC Addons.

== 1.3.8 (2025-10-03) ==
Fixed: Jetpack compatibility issues for reversed code.

== 1.3.7 (2025-09-30) ==
Fixed: Conflict with Google site kit plugin due to incorrect script loading priority.

== 1.3.6 (2025-09-26) ==
Rollback: Reverted back the changes made in version 1.3.5 due to validation issues and will fix the conflict with site kit plugin.

== 1.3.5 (2025-09-22) ==
Removed: Empty JS file generation during the build process to avoid conflicts with Google site kit plugin.

== 1.3.4 (2025-08-25) ==
Fixed: Showing plugin updates even after updating to the latest version from the direct update link on the plugins page.

== 1.3.3 (2025-08-14) ==
Added: Automatic updates link in the Envato token settings section.

== 1.3.2 (2025-07-23) ==
Optimized: Submodule assets for faster loading.

== 1.3.1 (2025-07-22) ==
Added: wkwc_get_request_data & wkwc_show_admin_notice function for global use.

== 1.3.0 (2025-06-25) ==
Deleted: The update plugin data and transient on updating a new webkul plugin to remove the upgrade notice.
Fixed: Notice for deleted plugin when transient updates.

== 1.2.0 (2025-04-24) ==
Updated: Background class names to meet Envato standards.

== 1.1.2 (2025-04-14) ==
Fixed: Notice during transient update for plugin data.
Fixed: Showing plugin update notices even after uploading the latest version plugin zip.

== 1.1.1 (2025-02-24) ==
Fixed: Showing plugin update notices even after uploading the latest version plugin zip.

== 1.1.0 (25-01-30) ==
Fixed: Security issues and nonce verifications.

== 1.0.7 (24-11-28) ==
Changed: Frequency to collect updated data from the server every day.
Changed: Hook to trigger the collect updated plugin information on the admin plugins page only.

== 1.0.6 (24-11-25) ==
Fixed: View details button not showing until the plugin data indexing not completed.
Removed: Excessive logging for avoiding large log files.

== 1.0.5 (24-11-05) ==
Added: Minified assets to be loaded for optimization.

== 1.0.4 (24-10-23) ==
Added: Fallback to get data from db if it is not existing in the transient.
Fixed: Issue with View Details not showing when background process is running.
Added: Multisite compatibility for view details popup.

== 1.0.3 (24-10-17) ==
Added:: Background processing for plugin meta updates to reduce plugin page loading time.

== 1.0.2 (24-09-25) ==
Added: Plugin active status data in information footer.
Fixed: Item ID not showing for plugins for which the license is not activated.

== 1.0.1 (24-09-11) ==
Fixed: New version showing in tracking instead of installed version.

== 1.0.0 (24-09-01) ==
Initial release
