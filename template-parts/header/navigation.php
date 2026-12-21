<?php
/**
 * The primary navigation.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$smokyframe_position = (string) SmokyFrame_Options::get( 'nav_position_setting' );

/**
 * Filters whether the primary navigation is printed on this page.
 *
 * @param bool $show Whether to print it.
 */
if ( '' === $smokyframe_position || ! has_nav_menu( 'primary' ) || ! apply_filters( 'smokyframe_show_primary_navigation', true ) ) {
	return;
}

$smokyframe_in_bar = in_array( $smokyframe_position, array( 'nav-below-header', 'nav-above-header' ), true ) && empty( $args['sidebar'] );
$smokyframe_bar    = '';
$smokyframe_box    = '';

if ( $smokyframe_in_bar ) {
	list( $smokyframe_bar, $smokyframe_box ) = smokyframe_width_classes( 'nav_layout_setting', 'nav_inner_width' );
}

/**
 * Filters the visible text of the menu button. Empty keeps the text for screen readers only.
 *
 * @param string $label Button text.
 */
$smokyframe_label  = (string) apply_filters( 'smokyframe_menu_toggle_label', '' );
$smokyframe_search = 'enable' === SmokyFrame_Options::get( 'nav_search' );
$smokyframe_class  = 'main-navigation st-dropdown-' . SmokyFrame_Options::get( 'nav_dropdown_type' ) . ' st-dropdown-' . SmokyFrame_Options::get( 'nav_dropdown_direction' ) . ( empty( $args['sidebar'] ) ? '' : ' main-navigation--sidebar' ) . $smokyframe_bar;
?>
<nav id="st-primary-nav" class="<?php echo esc_attr( $smokyframe_class ); ?>" aria-label="<?php esc_attr_e( 'Primary menu', 'smokyframe' ); ?>" data-dropdown="<?php echo esc_attr( SmokyFrame_Options::get( 'nav_dropdown_type' ) ); ?>">
	<div class="main-navigation__inner<?php echo esc_attr( $smokyframe_box ); ?>">
		<?php do_action( 'smokyframe_before_navigation_content' ); ?>
		<button id="st-nav-toggle" class="menu-toggle" type="button" aria-expanded="false" aria-controls="st-primary-menu">
			<span class="menu-toggle__icon" aria-hidden="true"></span>
			<?php if ( '' !== $smokyframe_label ) : ?>
				<span class="menu-toggle__label"><?php echo esc_html( $smokyframe_label ); ?></span>
			<?php else : ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'smokyframe' ); ?></span>
			<?php endif; ?>
		</button>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'menu_id'        => 'st-primary-menu',
				'menu_class'     => 'menu',
				'container'      => false,
				'fallback_cb'    => false,
			)
		);
		?>
		<?php if ( $smokyframe_search ) : ?>
			<details class="header-search<?php echo SmokyFrame_Options::get( 'nav_search_modal' ) ? ' header-search--modal' : ''; ?>">
				<summary aria-label="<?php esc_attr_e( 'Search', 'smokyframe' ); ?>">
					<?php echo SmokyFrame_Features::icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed icon markup. ?>
				</summary>
				<div class="header-search__form">
					<?php get_search_form(); ?>
				</div>
			</details>
		<?php endif; ?>
	</div>
</nav>
