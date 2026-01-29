<?php
/**
 * Schema template.
 *
 * @package Marketplace for WooCommerce
 * @version 5.0.0
 */

namespace WkMarketplacePro\Includes;

defined( 'ABSPATH' ) || exit; // Exit if access directly.

if ( ! class_exists( 'WKMP_Install_Pro' ) ) {
	/**
	 * Class to create schema on plugin activation
	 */
	class WKMP_Install_Pro {
		/**
		 * Instance variable
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Ensures only one instance of this class is loaded or can be loaded.
		 *
		 * @return object
		 */
		public static function get_instance() {
			if ( ! static::$instance ) {
				static::$instance = new self();
			}
			return static::$instance;
		}

		/**
		 * Create required tables
		 *
		 * @return void
		 */
		public function wkmp_pro_create_schema() {
			$get_db_version = get_option( '_wkmp_pro_db_version', '0.0.0' ); // This option key is updated in DB in MP-5.1.0 released on 2021-10-20.

			if ( version_compare( WKMP_PRO_DB_VERSION, $get_db_version, '>' ) ) {
				$this->wkmp_pro_create_db_tables();
			}
		}

		/**
		 * Create Tables
		 *
		 * @return void
		 */
		public function wkmp_pro_create_db_tables() {
			global $wpdb;

			$charset_collate = $wpdb->get_charset_collate();

			require_once ABSPATH . 'wp-admin/includes/upgrade.php';

			$seller_flag_reasons = $wpdb->prefix . 'wkmp_seller_flag_reasons';

			$query3 = "CREATE TABLE IF NOT EXISTS $seller_flag_reasons (
				id bigint(20) NOT NULL AUTO_INCREMENT,
				status boolean NULL,
				type varchar(7) NOT NULL,
				created datetime NOT NULL,
				updated datetime NOT NULL,
				reason varchar(500) NULL,
				PRIMARY KEY  (id)
			) $charset_collate;";

			dbDelta( $query3 );

			$flag_reports = $wpdb->prefix . 'wkmp_seller_flag_reports';

			$query4 = "CREATE TABLE IF NOT EXISTS $flag_reports (
				id bigint(20) NOT NULL AUTO_INCREMENT,
				reporter_id bigint(20),
				seller_id bigint(20),
				product_id bigint(20),
				reason_id bigint(20) NOT NULL,
				reporter_name varchar(200),
				reporter_email varchar(200),
				reported_at datetime NOT NULL,
				reason varchar(500) NULL,
				PRIMARY KEY  (id)
			) $charset_collate;";

			dbDelta( $query4 );

			$withdrawals = $wpdb->prefix . 'wkmp_seller_withdrawals';

			$query5 = "CREATE TABLE IF NOT EXISTS $withdrawals (
				id bigint(20) NOT NULL AUTO_INCREMENT,
				seller_id bigint(20),
				amount float NOT NULL,
				charges float NOT NULL,
				method varchar(20) NOT NULL,
				status varchar(20) NOT NULL COMMENT 'pending, paid',
				order_ids text NOT NULL,
				created_at datetime NOT NULL,
				approved_at datetime NOT NULL,
				PRIMARY KEY  (id)
			) $charset_collate;";

			dbDelta( $query5 );

			update_option( '_wkmp_pro_db_version', WKMP_PRO_DB_VERSION );

			wkmp_wc_log( 'All tables are successfully created and Pro DB version updated: ' . WKMP_PRO_DB_VERSION );
		}
	}
}
