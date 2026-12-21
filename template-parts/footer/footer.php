<?php
/**
 * The footer: widget areas, footer bar, copyright and footer menu.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$smokyframe_columns                      = smokyframe_footer_columns();
list( $smokyframe_bar, $smokyframe_box ) = smokyframe_width_classes( 'footer_layout_setting', 'footer_inner_width' );
?>
<footer id="colophon" class="site-footer<?php echo esc_attr( $smokyframe_bar ); ?>">
	<?php if ( ! empty( $smokyframe_columns ) ) : ?>
		<div class="site-footer__widgets<?php echo esc_attr( $smokyframe_box ); ?>" style="--st-footer-cols:<?php echo (int) count( $smokyframe_columns ); ?>">
			<?php foreach ( $smokyframe_columns as $smokyframe_column ) : ?>
				<div class="footer-column widget-area">
					<?php dynamic_sidebar( $smokyframe_column ); ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<?php if ( is_active_sidebar( 'footer-bar' ) ) : ?>
		<div class="footer-bar footer-bar-align-<?php echo esc_attr( SmokyFrame_Options::get( 'footer_bar_alignment' ) ); ?>">
			<div class="footer-bar__inner<?php echo esc_attr( $smokyframe_box ); ?>">
				<?php dynamic_sidebar( 'footer-bar' ); ?>
			</div>
		</div>
	<?php endif; ?>
	<div class="site-footer__bottom<?php echo esc_attr( $smokyframe_box ); ?>">
		<div class="site-info"><?php echo smokyframe_footer_copyright(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the function. ?></div>
		<?php if ( SmokyFrame_Options::get( 'footer_social' ) ) : ?>
			<?php SmokyFrame_Features::social_links( 'st-social--footer' ); ?>
		<?php endif; ?>
		<?php if ( has_nav_menu( 'footer' ) ) : ?>
			<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer menu', 'smokyframe' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'menu_class'     => 'menu',
						'container'      => false,
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>
</footer>
