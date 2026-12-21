<?php
/**
 * The sidebars.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

foreach ( SmokyFrame_Layout::sidebars() as $smokyframe_sidebar => $smokyframe_side ) :
	$smokyframe_label = 'left' === $smokyframe_side ? __( 'Left Sidebar', 'smokyframe' ) : __( 'Right Sidebar', 'smokyframe' );
	?>
<aside id="<?php echo 'left' === $smokyframe_side ? 'left-sidebar' : 'secondary'; ?>" class="site-sidebar site-sidebar--<?php echo esc_attr( $smokyframe_side ); ?> widget-area" aria-label="<?php echo esc_attr( $smokyframe_label ); ?>">
	<?php
	/**
	 * Fires first inside a sidebar.
	 *
	 * @param string $smokyframe_side left or right.
	 */
	do_action( 'smokyframe_before_sidebar_content', $smokyframe_side );

	if ( ( 'left' === $smokyframe_side && 'nav-left-sidebar' === SmokyFrame_Options::get( 'nav_position_setting' ) ) || ( 'right' === $smokyframe_side && 'nav-right-sidebar' === SmokyFrame_Options::get( 'nav_position_setting' ) ) ) {
		get_template_part( 'template-parts/header/navigation', null, array( 'sidebar' => true ) );
	}

	if ( ! smokyframe_template( $smokyframe_side . '-sidebar' ) ) {
		dynamic_sidebar( $smokyframe_sidebar );
	}
	?>
</aside>
	<?php
endforeach;
