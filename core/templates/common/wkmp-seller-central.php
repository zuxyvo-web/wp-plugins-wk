<?php
/**
 * Seller central.
 *
 * @package Marketplace for WooCommerce
 * @version 6.4.0
 */
defined( 'ABSPATH' ) || exit; // Exit if access directly.

$logo_id  = get_theme_mod( 'custom_logo' );
$logo_id  = empty( $logo_id ) ? get_option( 'site_icon' ) : $logo_id;
$logo_url = empty( $logo_id ) ? '' : wp_get_attachment_image_url( $logo_id, 'full' );
?>
<header class="wkmp-sc-header">
	<div class="wkmp-sc-container">
		<div class="wkmp-sc-header-wrapper">
			<div class="wkmp-sc-logo">
				<div class="wkmp-sc-site-branding">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="wkmp-sc-site-branding-link" rel="home">
						<?php
						if ( empty( $logo_url ) ) {
							?>
							<h2 class="wkmp-site-title"> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></h2>
							<p class="wkmp-site-description"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
							<?php
						} else {
							?>
							<img width="230" height="89" src="<?php echo esc_url( $logo_url ); ?>" class="wkmp-sc-site-logo" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" decoding="async">
							<?php
						}
						?>
					</a>
				</div>
			</div>

			<!-- Main navigation -->
			<div class="wkmp-sc-main-nav">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'wkmp_seller_central',
						'menu_class'     => 'seller-central-menu',
						'container'      => 'nav',
						'fallback_cb'    => false,
					)
				);
				?>
			</div>

			<!-- Hamburger -->
			<button class="wkmp-sc-hamburger" aria-label="<?php esc_attr_e( 'Toggle Menu', 'wk-marketplace' ); ?>">
			<span></span>
			<span></span>
			<span></span>
			</button>
		</div>
	</div>
</header>
<main>
	<!-- Hero Section -->
	<section class="wkmp-sc-hero-section">
		<div class="wkmp-sc-hero-wrapper">
			<div class="wkmp-sc-hero-image">
			<img src="<?php echo esc_url( $settings['bannerImage'] ); ?>" alt="<?php esc_attr_e( 'Shop Banner', 'wk-marketplace' ); ?>" />
			</div>
			<div class="wkmp-sc-container">
			<div class="wkmp-sc-hero-overlay">
				<div class="wkmp-sc-hero-content">
				<h1 class="wkmp-sc-hero-heading"><?php echo esc_html( $settings['bannerHeading'] ); ?></h1>
				<p class="wkmp-sc-hero-subtitle"><?php echo esc_html( $settings['bannerDescription'] ); ?></p>
				<a href="<?php echo esc_url( $settings['become_vendor_link'] ); ?>" class="wkmp-sc-btn"><span><?php echo esc_html( $settings['become_vendor_title'] ); ?></span></a>
				</div>
			</div>
			</div>
		</div>
	</section>

	<!-- Sell With Us Section -->
	<section class="wkmp-sc-sell-with-us wkmp-sc-section-gap">
		<div class="wkmp-sc-container">
			<div class="wkmp-sc-sell-with-us-wrapper">
			<div class="wkmp-sc-left">
				<h2><?php echo esc_html( $settings['whySellHeading'] ); ?></h2>
				<p class="wkmp-sc-sell-subtitle"><?php echo esc_html( $settings['whySellDescription'] ); ?></p>
				<div class="wkmp-sc-features">
				<div class="wkmp-sc-feature">
					<div class="wkmp-sc-icon">
					<img src="<?php echo esc_url( $settings['feature1Image'] ); ?>" alt="<?php echo esc_attr( $settings['feature1Heading'] ); ?>" />
					</div>
					<div class="wkmp-sc-content">
					<h3><?php echo esc_html( $settings['feature1Heading'] ); ?></h3>
					<p><?php echo esc_html( $settings['feature1Description'] ); ?></p>
					</div>
				</div>
				<div class="wkmp-sc-feature">
					<div class="wkmp-sc-icon">
					<img src="<?php echo esc_url( $settings['feature2Image'] ); ?>" alt="<?php echo esc_attr( $settings['feature2Heading'] ); ?>" />
					</div>
					<div class="wkmp-sc-content">
					<h3><?php echo esc_html( $settings['feature2Heading'] ); ?></h3>
					<p><?php echo esc_html( $settings['feature2Description'] ); ?></p>
					</div>
				</div>
				<div class="wkmp-sc-feature">
					<div class="wkmp-sc-icon">
					<img src="<?php echo esc_url( $settings['feature3Image'] ); ?>" alt="<?php echo esc_attr( $settings['feature3Heading'] ); ?>" />
					</div>
					<div class="wkmp-sc-content">
					<h3><?php echo esc_html( $settings['feature3Heading'] ); ?></h3>
					<p><?php echo esc_html( $settings['feature3Description'] ); ?></p>
					</div>
				</div>
				<div class="wkmp-sc-feature">
					<div class="wkmp-sc-icon">
					<img src="<?php echo esc_url( $settings['feature4Image'] ); ?>" alt="<?php echo esc_attr( $settings['feature4Heading'] ); ?>" />
					</div>
					<div class="wkmp-sc-content">
					<h3><?php echo esc_html( $settings['feature4Heading'] ); ?></h3>
					<p><?php echo esc_html( $settings['feature4Description'] ); ?></p>
					</div>
				</div>
				</div>
			</div>

			<div class="wkmp-sc-right">
				<div class="wkmp-sc-testimonial">
				<div class="wkmp-sc-testimonial-content">
					<div class="wkmp-sc-stars">
						<?php for ( $i = 0; $i < $settings['review1Rating']; $i++ ) { ?>
					<img src="<?php echo esc_url( WKMP_PLUGIN_URL . 'assets/images/star.webp' ); ?>" alt="<?php esc_attr_e( 'Star Rating', 'wk-marketplace' ); ?>" />
						<?php } ?>
					</div>
					<div class="wkmp-sc-quote">
					<img src="<?php echo esc_url( WKMP_PLUGIN_URL . 'assets/images/quotes.webp' ); ?>" alt="<?php esc_attr_e( 'Quote', 'wk-marketplace' ); ?>" />
					</div>
					<p><?php echo esc_html( $settings['review1Text'] ); ?></p>
					<h4><?php echo esc_html( $settings['review1Author'] ); ?></h4>
					<span><?php echo esc_html( $settings['reviewer1Profession'] ); ?></span>
				</div>
				<div class="wkmp-sc-testimonial-image">
					<img src="<?php echo esc_url( $settings['reviewer1Image'] ); ?>" alt="<?php echo esc_attr( $settings['review1Author'] ); ?>" />
				</div>
				</div>

				<div class="wkmp-sc-testimonial">
					<div class="wkmp-sc-testimonial-content">
						<div class="wkmp-sc-stars">
						<?php for ( $i = 0; $i < $settings['review2Rating']; $i++ ) { ?>
						<img src="<?php echo esc_url( WKMP_PLUGIN_URL . 'assets/images/star.webp' ); ?>" alt="<?php esc_attr_e( 'Star Rating', 'wk-marketplace' ); ?>" />
						<?php } ?>
						</div>
						<div class="wkmp-sc-quote">
						<img src="<?php echo esc_url( WKMP_PLUGIN_URL . 'assets/images/quotes.webp' ); ?>" alt="<?php esc_attr_e( 'Quote', 'wk-marketplace' ); ?>" />
						</div>
						<p><?php echo esc_html( $settings['review2Text'] ); ?></p>
						<h4><?php echo esc_html( $settings['review2Author'] ); ?></h4>
						<span><?php echo esc_html( $settings['reviewer2Profession'] ); ?></span>
					</div>
					<div class="wkmp-sc-testimonial-image testimonial-michael-image">
						<img src="<?php echo esc_url( $settings['reviewer2Image'] ); ?>" alt="<?php echo esc_attr( $settings['review2Author'] ); ?>" />
					</div>
				</div>
			</div>
			</div>
		</div>
	</section>

	<!-- How It Works Section -->
	<section class="wkmp-sc-how-it-works wkmp-sc-section-padding-top ">
		<div class="wkmp-sc-container">
			<div class="wkmp-sc-how-it-works-wrapper">
			<h2><?php echo esc_html( $settings['howItWorksTitle'] ); ?></h2>
			<p class="wkmp-sc-subtitle"><?php echo esc_html( $settings['howItWorksDescription'] ); ?></p>

			<div class="wkmp-sc-steps">
				<div class="wkmp-sc-step">
				<div class="wkmp-sc-icon">
					<img src="<?php echo esc_url( $settings['step1Image'] ); ?>" alt="<?php echo esc_attr( $settings['step1Title'] ); ?>" />
				</div>
				<div class="wkmp-sc-title-wrap">
					<h3 class="wkmp-sc-title"><?php echo esc_html( $settings['step1Title'] ); ?></h3>
					<img class="wkmp-sc-arrow" src="<?php echo esc_url( WKMP_PLUGIN_URL . 'assets/images/arrow.webp' ); ?>" alt="<?php esc_attr_e( 'Next Step', 'wk-marketplace' ); ?>" />
				</div>
				<h3 class="wkmp-sc-register-heading"><?php echo esc_html( $settings['step1Heading'] ); ?></h3>
				<p><?php echo esc_html( $settings['step1Description'] ); ?></p>
				</div>

				<div class="wkmp-sc-step">
				<div class="wkmp-sc-icon">
					<img src="<?php echo esc_url( $settings['step2Image'] ); ?>" alt="<?php echo esc_attr( $settings['step2Title'] ); ?>" />

				</div>
				<div class="wkmp-sc-title-wrap">
					<h3 class="wkmp-sc-title"><?php echo esc_html( $settings['step2Title'] ); ?></h3>
					<img class="wkmp-sc-arrow" src="<?php echo esc_url( WKMP_PLUGIN_URL . 'assets/images/arrow.webp' ); ?>" alt="<?php esc_attr_e( 'Next Step', 'wk-marketplace' ); ?>" />
				</div>
				<h3 class="wkmp-sc-register-heading"><?php echo esc_html( $settings['step2Heading'] ); ?></h3>
				<p><?php echo esc_html( $settings['step2Description'] ); ?></p>
				</div>

				<div class="wkmp-sc-step">
				<div class="wkmp-sc-icon">
					<img src="<?php echo esc_url( $settings['step3Image'] ); ?>" alt="<?php echo esc_attr( $settings['step3Title'] ); ?>" />

				</div>
				<div class="wkmp-sc-title-wrap">
					<h3 class="wkmp-sc-title"><?php echo esc_html( $settings['step3Title'] ); ?></h3>
					<img class="wkmp-sc-arrow" src="<?php echo esc_url( WKMP_PLUGIN_URL . 'assets/images/arrow.webp' ); ?>" alt="<?php esc_attr_e( 'Next Step', 'wk-marketplace' ); ?>" />
				</div>
				<h3 class="wkmp-sc-register-heading"><?php echo esc_html( $settings['step3Heading'] ); ?></h3>
				<p><?php echo esc_html( $settings['step3Description'] ); ?></p>
				</div>

				<div class="wkmp-sc-step">
				<div class="wkmp-sc-icon">
					<img src="<?php echo esc_url( $settings['step4Image'] ); ?>" alt="<?php echo esc_attr( $settings['step4Title'] ); ?>" />
				</div>
				<div class="wkmp-sc-title-wrap">
					<h3 class="wkmp-sc-title"><?php echo esc_html( $settings['step4Title'] ); ?></h3>
				</div>
				<h3 class="wkmp-sc-register-heading"><?php echo esc_html( $settings['step4Heading'] ); ?></h3>
				<p><?php echo esc_html( $settings['step4Description'] ); ?></p>
				</div>
			</div>
			</div>
		</div>
	</section>

	<!-- Benefits Section -->
	<section class="wkmp-sc-benefits-section wkmp-sc-section-padding-top wkmp-sc-section-padding-bottom">
		<div class="wkmp-sc-container">
			<div class="wkmp-sc-benefits-grid">

			<div class="wkmp-sc-benefit-card wkmp-sc-benefit-card--highlighted">
				<h3 class="wkmp-sc-benefit-heading"><?php echo esc_html( $settings['benefitsTitle'] ); ?></h3>
				<p class="wkmp-sc-benefit-subtitle"><?php echo esc_html( $settings['benefitsDescription'] ); ?></p>
			</div>

			<div class="wkmp-sc-benefit-card">
				<img src="<?php echo esc_url( $settings['benefit1Image'] ); ?>" alt="<?php echo esc_attr( $settings['benefit1Title'] ); ?>">
				<h3><?php echo esc_html( $settings['benefit1Title'] ); ?></h3>
				<p><?php echo esc_html( $settings['benefit1Description'] ); ?></p>
			</div>

			<div class="wkmp-sc-benefit-card">
				<img src="<?php echo esc_url( $settings['benefit2Image'] ); ?>" alt="<?php echo esc_attr( $settings['benefit2Title'] ); ?>">
				<h3><?php echo esc_html( $settings['benefit2Title'] ); ?></h3>
				<p><?php echo esc_html( $settings['benefit2Description'] ); ?></p>
			</div>

			<div class="wkmp-sc-benefit-card">
				<img src="<?php echo esc_url( $settings['benefit3Image'] ); ?>" alt="<?php echo esc_attr( $settings['benefit3Title'] ); ?>">
				<h3><?php echo esc_html( $settings['benefit3Title'] ); ?></h3>
				<p><?php echo esc_html( $settings['benefit3Description'] ); ?></p>
			</div>

			<div class="wkmp-sc-benefit-card">
				<img src="<?php echo esc_url( $settings['benefit4Image'] ); ?>" alt="<?php echo esc_attr( $settings['benefit4Title'] ); ?>">
				<h3><?php echo esc_html( $settings['benefit4Title'] ); ?></h3>
				<p><?php echo esc_html( $settings['benefit4Description'] ); ?></p>
			</div>

			<div class="wkmp-sc-benefit-card">
				<img src="<?php echo esc_url( $settings['benefit5Image'] ); ?>" alt="<?php echo esc_attr( $settings['benefit5Title'] ); ?>">
				<h3><?php echo esc_html( $settings['benefit5Title'] ); ?></h3>
				<p><?php echo esc_html( $settings['benefit5Description'] ); ?></p>
			</div>

			</div>
		</div>
	</section>

</main>

