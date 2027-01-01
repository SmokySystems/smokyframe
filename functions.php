<?php
/**
 * SmokyFrame functions and definitions.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Keep this equal to style.css's own "Version:" line. The compiled CSS is cached in a
// transient keyed partly on this constant (see SmokyFrame_Assets::css()), so a release
// that changes CSS but forgets to bump this constant stays invisible for up to a week.
define( 'SMOKYFRAME_VERSION', '0.5.21' );
define( 'SMOKYFRAME_DIR', get_template_directory() );

require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-languages.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-options.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-setup.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-assets.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-block-styles.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-lcp.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-layout.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-global-styles.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-typography.php';
require_once SMOKYFRAME_DIR . '/inc/customizer/fields/class-smokyframe-layout-fields.php';
require_once SMOKYFRAME_DIR . '/inc/customizer/fields/class-smokyframe-color-fields.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-customizer.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-features.php';
require_once SMOKYFRAME_DIR . '/inc/template-tags.php';

SmokyFrame_Languages::init();
new SmokyFrame_Setup();
new SmokyFrame_Assets();
new SmokyFrame_Block_Styles();
new SmokyFrame_LCP();
new SmokyFrame_Layout();
new SmokyFrame_Features();
new SmokyFrame_Global_Styles();
new SmokyFrame_Typography();
new SmokyFrame_Customizer();

if ( class_exists( 'WooCommerce' ) ) {
	require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-woocommerce.php';
	new SmokyFrame_WooCommerce();
}

/**
 * Moves a saved copyright text from the old placeholders to the current ones.
 */
function smokyframe_migrate_copyright_placeholders() {
	$text = get_theme_mod( 'smokyframe_footer_copyright', null );

	if ( is_string( $text ) && ( false !== strpos( $text, '{year}' ) || false !== strpos( $text, '{site_title}' ) ) ) {
		set_theme_mod( 'smokyframe_footer_copyright', str_replace( array( '{year}', '{site_title}' ), array( '%current_year%', '%site_title%' ), $text ) );
	}
}
add_action( 'after_setup_theme', 'smokyframe_migrate_copyright_placeholders', 20 );
