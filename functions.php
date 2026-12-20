<?php
/**
 * SmokyFrame functions and definitions.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SMOKYFRAME_VERSION', '0.4.2' );
define( 'SMOKYFRAME_DIR', get_template_directory() );

require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-options.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-setup.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-assets.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-block-styles.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-lcp.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-layout.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-global-styles.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-customizer.php';
require_once SMOKYFRAME_DIR . '/inc/class-smokyframe-features.php';
require_once SMOKYFRAME_DIR . '/inc/template-tags.php';

new SmokyFrame_Setup();
new SmokyFrame_Assets();
new SmokyFrame_Block_Styles();
new SmokyFrame_LCP();
new SmokyFrame_Layout();
new SmokyFrame_Features();
new SmokyFrame_Global_Styles();
new SmokyFrame_Customizer();
