<?php
/**
 * The header: site branding, navigation and extras.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$smokyframe_position                     = (string) SmokyFrame_Options::get( 'nav_position_setting' );
list( $smokyframe_bar, $smokyframe_box ) = smokyframe_width_classes( 'header_layout_setting', 'header_inner_width' );
$smokyframe_float                        = in_array( $smokyframe_position, array( 'nav-float-right', 'nav-float-left' ), true );
?>
<header id="masthead" class="site-header<?php echo esc_attr( $smokyframe_bar ); ?>">
	<?php if ( 'nav-above-header' === $smokyframe_position ) : ?>
		<?php get_template_part( 'template-parts/header/navigation' ); ?>
	<?php endif; ?>
	<div class="site-header__inner<?php echo esc_attr( $smokyframe_box ); ?>">
		<?php do_action( 'smokyframe_before_header_content' ); ?>
		<?php
		/**
		 * Filters whether the header row prints the site branding. An add-on can move it into the navigation.
		 *
		 * @param bool $show Whether to print it.
		 */
		if ( apply_filters( 'smokyframe_show_header_branding', true ) ) {
			get_template_part( 'template-parts/header/site-branding' );
		}
		?>
		<?php if ( is_active_sidebar( 'header' ) ) : ?>
			<div class="header-widget"><?php dynamic_sidebar( 'header' ); ?></div>
		<?php endif; ?>
		<?php if ( $smokyframe_float ) : ?>
			<?php get_template_part( 'template-parts/header/navigation' ); ?>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/header/extras' ); ?>
		<?php do_action( 'smokyframe_after_header_content' ); ?>
	</div>
	<?php if ( 'nav-below-header' === $smokyframe_position ) : ?>
		<?php get_template_part( 'template-parts/header/navigation' ); ?>
	<?php endif; ?>
</header>
