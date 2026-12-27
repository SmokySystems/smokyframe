<?php
/**
 * Basic WooCommerce support: wrappers, gallery and styles. Loaded only when WooCommerce is active.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Makes the shop pages use the layout, colors and fonts of the theme. No settings of its own.
 */
class SmokyFrame_WooCommerce {

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_action( 'after_setup_theme', array( $this, 'support' ) );
		add_action( 'wp', array( $this, 'wrappers' ) );
		add_filter( 'smokyframe_css_components', array( $this, 'css' ) );
		add_filter( 'smokyframe_forced_layout', array( $this, 'layout' ) );
	}

	/**
	 * Declares the features the theme works with.
	 */
	public function support() {
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
	}

	/**
	 * Replaces the wrappers of the WooCommerce templates with those of the theme.
	 */
	public function wrappers() {
		remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
		remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

		add_action( 'woocommerce_before_main_content', array( $this, 'open' ), 10 );
		add_action( 'woocommerce_after_main_content', array( $this, 'close_main' ), 10 );
		add_action( 'woocommerce_sidebar', array( $this, 'close' ), 10 );
	}

	/**
	 * Opens the content area.
	 */
	public function open() {
		echo '<div class="site-content st-container">';
		do_action( 'smokyframe_before_content' );
		echo '<main id="primary" class="site-main">';
	}

	/**
	 * Closes the main column.
	 */
	public function close_main() {
		echo '</main>';
	}

	/**
	 * Prints the sidebars and closes the content area.
	 */
	public function close() {
		get_sidebar();
		do_action( 'smokyframe_after_content' );
		echo '</div>';
	}

	/**
	 * Adds the shop styles. WooCommerce blocks can be on any page, so they are not limited to shop pages.
	 *
	 * @param array<string, string> $files CSS components.
	 * @return array<string, string>
	 */
	public function css( $files ) {
		$files['woocommerce'] = get_template_directory() . '/assets/css/dist/woocommerce.css';

		return $files;
	}

	/**
	 * Product, cart, checkout and account pages have no sidebar.
	 *
	 * @param string $layout Layout forced so far.
	 * @return string
	 */
	public function layout( $layout ) {
		if ( is_product() || is_cart() || is_checkout() || is_account_page() ) {
			return 'no-sidebar';
		}

		return $layout;
	}
}
