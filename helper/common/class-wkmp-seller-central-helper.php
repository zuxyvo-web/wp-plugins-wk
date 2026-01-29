<?php
/**
 * Seller central Helper.
 *
 * @package Marketplace for WooCommerce
 *
 * @version 6.0.0
 */
namespace WkMarketplacePro\Helper\Common;

defined( 'ABSPATH' ) || exit(); // Exit if access directly.

use WkMarketplacePro\Helper;
use WkMarketplace\Helper\Common;

if ( ! class_exists( 'WKMP_Seller_Central_Helper' ) ) {
	/**
	 *  Seller Central Helper.
	 */
	class WKMP_Seller_Central_Helper {
		/**
		 * Instance variable.
		 *
		 * @var $instance
		 */
		protected static $instance = null;

		/**
		 * Constructor.
		 */
		public function __construct() {
			add_filter( 'wp_nav_menu_objects', array( $this, 'wkmp_filter_seller_menu_items' ), 10, 2 );
		}

		/**
		 * Handle become seller form submission.
		 *
		 * @return int|object WP_Error
		 */
		public function wkmp_handle_become_seller_form_submission() {
			global $wkmarketplace;
			$nonce_value = \WKPU_Updates::wkwc_get_request_data( 'wkmp_become_seller_nonce', array( 'method' => 'post' ) );

			if ( ! empty( $nonce_value ) && wp_verify_nonce( $nonce_value, 'wkmp_become_seller_action' ) ) {
				$email         = isset( $_POST['wkmp_sc_email'] ) ? sanitize_email( $_POST['wkmp_sc_email'] ) : '';
				$username      = isset( $_POST['wkmp_sc_username'] ) ? sanitize_text_field( $_POST['wkmp_sc_username'] ) : '';
				$password      = isset( $_POST['wkmp_sc_password'] ) ? sanitize_text_field( $_POST['wkmp_sc_password'] ) : '';
				$first_name    = isset( $_POST['wkmp_sc_firstname'] ) ? sanitize_text_field( $_POST['wkmp_sc_firstname'] ) : '';
				$last_name     = isset( $_POST['wkmp_sc_lastname'] ) ? sanitize_text_field( $_POST['wkmp_sc_lastname'] ) : '';
				$shop_name     = isset( $_POST['wkmp_sc_shopname'] ) ? sanitize_text_field( $_POST['wkmp_sc_shopname'] ) : '';
				$shop_url      = isset( $_POST['wkmp_sc_shopurl'] ) ? sanitize_text_field( $_POST['wkmp_sc_shopurl'] ) : '';
				$shop_phone    = isset( $_POST['wkmp_sc_shopphone'] ) ? sanitize_text_field( $_POST['wkmp_sc_shopphone'] ) : '';
				$term_accepted = isset( $_POST['wkmp_sc_term_accept'] ) ? sanitize_text_field( wp_unslash( $_POST['wkmp_sc_term_accept'] ) ) : '';
				$customer_id   = isset( $_POST['wkmp_sc_customer_id'] ) ? intval( wp_unslash( $_POST['wkmp_sc_customer_id'] ) ) : 0;

				if ( empty( $first_name ) ) {
					return new \WP_Error( 'firstname-error', esc_html__( 'Please enter your first name.', 'wk-marketplace' ) );
				}

				if ( empty( $last_name ) ) {
					return new \WP_Error( 'lastname-error', esc_html__( 'Please enter your last name.', 'wk-marketplace' ) );
				}

				$seller_term_page_id = get_option( 'wkmp_seller_terms_page_id', 0 );

				if ( $seller_term_page_id > 0 && 'on' !== $term_accepted ) {
					return new \WP_Error( 'terms-error', esc_html__( 'Please accept sign up terms and conditions.', 'wk-marketplace' ) );
				}

				$shopname_visibility = get_option( 'wkmp_shop_name_visibility', 'required' );

				if ( ! $shop_name && 'required' === $shopname_visibility ) {
					return new \WP_Error( 'shopname-error', esc_html__( 'Please enter your shop name.', 'wk-marketplace' ) );
				}

				$shopurl_visibility = get_option( 'wkmp_shop_url_visibility', 'required' );
				$user               = $wkmarketplace->wkmp_get_seller_id_by_shop_address( $shop_url );

				if ( 'remove' !== $shopurl_visibility ) {
					if ( empty( $shop_url ) && 'required' === $shopurl_visibility ) {
						return new \WP_Error( 'shopurl-error', esc_html__( 'Please enter valid shop URL.', 'wk-marketplace' ) );
					} elseif ( ! empty( $shop_url ) && preg_match( '/[\'^£$%&*()}{@#~?><>,|=_+¬]/', $shop_url ) ) {
						return new \WP_Error( 'shopurl-error', esc_html__( 'You can not use special characters in shop url except HYPHEN(-).', 'wk-marketplace' ) );
					} elseif ( ! empty( $shop_url ) && ctype_space( $shop_url ) ) {
						return new \WP_Error( 'shopurl-error', esc_html__( 'White space(s) aren\'t allowed in shop url.', 'wk-marketplace' ) );
					} elseif ( $user ) {
						return new \WP_Error( 'shopurl-error', esc_html__( 'This shop URl already EXISTS, please try different shop url.', 'wk-marketplace' ) );
					}
				}

				if ( empty( $shop_phone ) || ! \WC_Validation::is_phone( $shop_phone ) || strlen( $shop_phone ) < 4 || strlen( $shop_phone ) > 15 ) {
					return new \WP_Error( 'phone-error', esc_html__( 'Please enter a valid phone number of 4 to 15 character', 'wk-marketplace' ) );
				} elseif ( ! preg_match( '/^\s*(?:\+?(\d{1,3}))?([-. (]*(\d{3})[-. )]*)?((\d{3})[-. ]*(\d{2,4})(?:[-.x ]*(\d+))?)\s*$/', $shop_phone ) ) {
					return new \WP_Error( 'phone-error', esc_html__( 'Please enter valid phone number.', 'wk-marketplace' ) );
				}

				$data = array(
					'first_name'   => $first_name,
					'last_name'    => $last_name,
					'shop_name'    => $shop_name,
					'nicename'     => $shop_url,
					'shop_url'     => $shop_url,
					'shop_phone'   => $shop_phone,
					'auto_approve' => get_option( '_wkmp_auto_approve_seller', false ),
				);

				if ( ! empty( $customer_id ) ) {
					$data['user_id'] = $customer_id;
				}

				if ( ! empty( $email ) ) {
					$data['user_login'] = $username;
					$data['user_email'] = $email;
					$data['user_pass']  = $password;
					$data['role']       = 'wk_marketplace_seller';

					$customer_id = wc_create_new_customer( $email, $username, $password, $data );

					wkmp_wc_log( 'Shop name: ' . $shop_name . ' Shop URL: ' . $shop_url . ' Shop Phone: ' . $shop_phone . ' Args: ' . print_r( $data, true ) );
					wkmp_wc_log( 'User ID: ' . print_r( $customer_id, true ) );
				}

				if ( ! is_wp_error( $customer_id ) ) {
					$commission_helper = Common\WKMP_Commission::get_instance();
					$query_handler     = Helper\WKMP_General_Queries_Pro::get_instance();

					$query_handler->wkmp_set_seller_meta( $customer_id );
					$commission_helper->wkmp_set_seller_default_commission( $customer_id );

					if ( ! empty( $first_name ) ) {
						update_user_meta( $customer_id, 'first_name', $first_name );
					}

					if ( ! empty( $last_name ) ) {
						update_user_meta( $customer_id, 'last_name', $last_name );
					}

					if ( ! empty( $shop_name ) && apply_filters( 'wkmp_allow_save_registration_shop_name', true, $shop_name, $customer_id ) ) {
						update_user_meta( $customer_id, 'shop_name', $shop_name );
					}

					if ( ! empty( $shop_url ) ) {
						update_user_meta( $customer_id, 'shop_address', $shop_url );
					}

					if ( ! empty( $shop_phone ) ) {
						update_user_meta( $customer_id, 'shop_phone', $shop_phone );
					}

					if ( ! empty( $email ) ) {
						do_action( 'wkmp_registration_details_to_seller', $data );
						do_action(
							'wkmp_new_seller_registration_to_admin',
							array(
								'user_email' => $email,
								'user_name'  => $username,
								'shop_url'   => $shop_url,
							)
						);
					} else {
						do_action( 'wkmp_customer_become_seller', $data );
						do_action( 'wkmp_customer_become_seller_to_admin', $data );
					}
				}
				return $customer_id;
			}
		}

		/**
		 * Get seller central settings.
		 *
		 * @return array
		 */
		public function wkmp_get_seller_central_settings() {
			$default_settings = array(
				'bannerHeading'         => esc_html__( 'Grow Your Business with Us', 'wk-marketplace' ),
				'bannerDescription'     => esc_html__( 'Join our marketplace and start selling to thousands of customers worldwide.', 'wk-marketplace' ),
				'bannerImage'           => WKMP_PLUGIN_URL . 'assets/images/hero-banner.webp',

				'whySellHeading'        => esc_html__( 'Why Sell With Us?', 'wk-marketplace' ),
				'whySellDescription'    => esc_html__( 'We make it simple for you to showcase your products and reach the right customers.', 'wk-marketplace' ),

				'feature1Image'         => WKMP_PLUGIN_URL . 'assets/images/reach-more-buyers.webp',
				'feature1Heading'       => esc_html__( 'Reach More Buyers', 'wk-marketplace' ),
				'feature1Description'   => esc_html__( 'Connect with a growing community of online shoppers.', 'wk-marketplace' ),

				'feature2Image'         => WKMP_PLUGIN_URL . 'assets/images/trusted-platform.webp',
				'feature2Heading'       => esc_html__( 'Trusted Platform', 'wk-marketplace' ),
				'feature2Description'   => esc_html__( 'Build credibility with a marketplace buyers trust.', 'wk-marketplace' ),

				'feature3Image'         => WKMP_PLUGIN_URL . 'assets/images/smart-tools.webp',
				'feature3Heading'       => esc_html__( 'Smart Tools', 'wk-marketplace' ),
				'feature3Description'   => esc_html__( 'Utilize our advanced tools to optimize your selling experience.', 'wk-marketplace' ),

				'feature4Image'         => WKMP_PLUGIN_URL . 'assets/images/secure-payments.webp',
				'feature4Heading'       => esc_html__( 'Secure Payments', 'wk-marketplace' ),
				'feature4Description'   => esc_html__( 'Get paid on time, every time.', 'wk-marketplace' ),

				'review1Rating'         => 5,
				'review1Text'           => esc_html__( 'Great platform for sellers! The setup was quick, and I was able to list my products easily. The dashboard is simple to use, and I’m already seeing steady sales.', 'wk-marketplace' ),
				'review1Author'         => esc_html__( 'Emily Johnson', 'wk-marketplace' ),
				'reviewer1Profession'   => esc_html__( 'Online Vendor', 'wk-marketplace' ),
				'reviewer1Image'        => WKMP_PLUGIN_URL . 'assets/images/reviewer-1.webp',

				'review2Rating'         => 4,
				'review2Text'           => esc_html__( 'Good experience overall. The support team was helpful, and I was able to resolve my issues quickly.', 'wk-marketplace' ),
				'review2Author'         => esc_html__( 'Michael Smith', 'wk-marketplace' ),
				'reviewer2Profession'   => esc_html__( 'E-commerce Vendor', 'wk-marketplace' ),
				'reviewer2Image'        => WKMP_PLUGIN_URL . 'assets/images/reviewer-2.webp',

				'howItWorksTitle'       => esc_html__( 'How It Works', 'wk-marketplace' ),
				'howItWorksDescription' => esc_html__( 'Start selling online in just a few simple steps.', 'wk-marketplace' ),

				'step1Image'            => WKMP_PLUGIN_URL . 'assets/images/step-1.webp',
				'step1Title'            => esc_html__( 'Step 1', 'wk-marketplace' ),
				'step1Heading'          => esc_html__( 'Register as a Vendor', 'wk-marketplace' ),
				'step1Description'      => esc_html__( 'Create your free account in minutes.', 'wk-marketplace' ),

				'step2Image'            => WKMP_PLUGIN_URL . 'assets/images/step-2.webp',
				'step2Title'            => esc_html__( 'Step 2', 'wk-marketplace' ),
				'step2Heading'          => esc_html__( 'List Your Products', 'wk-marketplace' ),
				'step2Description'      => esc_html__( 'Upload images, details, and prices.', 'wk-marketplace' ),

				'step3Image'            => WKMP_PLUGIN_URL . 'assets/images/step-3.webp',
				'step3Title'            => esc_html__( 'Step 3', 'wk-marketplace' ),
				'step3Heading'          => esc_html__( 'Sell & Ship', 'wk-marketplace' ),
				'step3Description'      => esc_html__( 'Receive orders, pack, and deliver with ease.', 'wk-marketplace' ),

				'step4Image'            => WKMP_PLUGIN_URL . 'assets/images/step-4.webp',
				'step4Title'            => esc_html__( 'Step 4', 'wk-marketplace' ),
				'step4Heading'          => esc_html__( 'Get Paid', 'wk-marketplace' ),
				'step4Description'      => esc_html__( 'Receive payments securely and on time.', 'wk-marketplace' ),

				'benefitsTitle'         => esc_html__( 'Benefits for Vendors', 'wk-marketplace' ),
				'benefitsDescription'   => esc_html__( 'We give you the right tools, support, and visibility to grow faster.', 'wk-marketplace' ),
				'benefit1Image'         => WKMP_PLUGIN_URL . 'assets/images/benefit-1.webp',
				'benefit1Title'         => esc_html__( 'Low Commission', 'wk-marketplace' ),
				'benefit1Description'   => esc_html__( 'Keep more profit from every sale.', 'wk-marketplace' ),
				'benefit2Image'         => WKMP_PLUGIN_URL . 'assets/images/benefit-2.webp',
				'benefit2Title'         => esc_html__( 'Business Growth', 'wk-marketplace' ),
				'benefit2Description'   => esc_html__( 'Access tools to track performance and customer trends.', 'wk-marketplace' ),
				'benefit3Image'         => WKMP_PLUGIN_URL . 'assets/images/benefit-3.webp',
				'benefit3Title'         => esc_html__( 'Marketing Boost', 'wk-marketplace' ),
				'benefit3Description'   => esc_html__( 'Run promotions and highlight your products to reach more buyers.', 'wk-marketplace' ),
				'benefit4Image'         => WKMP_PLUGIN_URL . 'assets/images/benefit-4.webp',
				'benefit4Title'         => esc_html__( '24/7 Vendor Support', 'wk-marketplace' ),
				'benefit4Description'   => esc_html__( 'Get expert help whenever you need it.', 'wk-marketplace' ),
				'benefit5Image'         => WKMP_PLUGIN_URL . 'assets/images/benefit-5.webp',
				'benefit5Title'         => esc_html__( 'Global Reach', 'wk-marketplace' ),
				'benefit5Description'   => esc_html__( 'Connect with buyers across regions and expand your business.', 'wk-marketplace' ),

				'registrationSubTitle'  => esc_html__( 'Start your journey as a vendor by filling out the form below.', 'wk-marketplace' ),
				'emailID'               => esc_html__( 'Email address', 'wk-marketplace' ),
				'firstName'             => esc_html__( 'First Name', 'wk-marketplace' ),
				'lastName'              => esc_html__( 'Last Name', 'wk-marketplace' ),
				'shopPhone'             => esc_html__( 'Phone Number', 'wk-marketplace' ),
				'registrationBtnTxt'    => esc_html__( 'Register as Vendor', 'wk-marketplace' ),
			);

			$shop_settings = array( // Adding new settings for shop out of default settings as they may be enabled/disabled from different settings.
				'username'           => esc_html__( 'Username', 'wk-marketplace' ),
				'shopName'           => esc_html__( 'Shop Name', 'wk-marketplace' ),
				'shopURL'            => esc_html__( 'Shop URL', 'wk-marketplace' ),
				'password'           => esc_html__( 'Password', 'wk-marketplace' ),
				'termsText'          => esc_html__( ' I have read and agree to the vendor signup ', 'wk-marketplace' ),
				'generateUsername'   => get_option( 'woocommerce_registration_generate_username', 0 ),
				'termPageID'         => get_option( 'wkmp_seller_terms_page_id', 0 ),
				'passwordGenerated'  => get_option( 'woocommerce_registration_generate_password', false ),
				'shopNameVisibility' => get_option( 'wkmp_shop_name_visibility', 'required' ),
				'shopURLVisibility'  => get_option( 'wkmp_shop_url_visibility', 'required' ),
			);

			$seller_central_settings = get_option( 'wkmp_seller_central_settings', array() );

			$seller_central_settings = empty( $seller_central_settings ) ? $default_settings : $seller_central_settings;
			return array_merge( $seller_central_settings, $shop_settings );
		}

		/**
		 * Filter seller menu items.
		 *
		 * @param array  $items Menu items.
		 * @param object $args  Menu args.
		 *
		 * @return array
		 */
		public function wkmp_filter_seller_menu_items( $items, $args ) {
			if ( 'seller-central-menu' === $args->menu->slug ) {
				foreach ( $items as $item ) {
					if ( 'become-a-seller' === $item->post_name && is_user_logged_in() ) {
						$item->url = get_permalink( get_option( 'woocommerce_myaccount_page_id', 0 ) );
					}
				}
			}
			return $items;
		}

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
	}
}
