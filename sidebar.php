<?php
/**
 * The sidebar.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( 'none' === SmokyFrame_Layout::get_layout() ) {
	return;
}
?>
<aside id="secondary" class="site-sidebar widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'smokyframe' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
