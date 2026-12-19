<?php
/**
 * Optional header items: search, social links and a button.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$smokyframe_search = (bool) SmokyFrame_Options::get( 'header_search' );
$smokyframe_social = SmokyFrame_Options::get( 'header_social' ) && SmokyFrame_Features::has_social();
$smokyframe_text   = trim( (string) SmokyFrame_Options::get( 'header_button_text' ) );
$smokyframe_url    = trim( (string) SmokyFrame_Options::get( 'header_button_url' ) );
$smokyframe_button = '' !== $smokyframe_text && '' !== $smokyframe_url;

if ( ! $smokyframe_search && ! $smokyframe_social && ! $smokyframe_button && ! has_action( 'smokyframe_header_extras' ) ) {
	return;
}
?>
<div class="header-extras">
	<?php
	/**
	 * Fires first inside the extra header items, so add-ons can print their own.
	 */
	do_action( 'smokyframe_header_extras' );
	?>
	<?php if ( $smokyframe_social ) : ?>
		<?php SmokyFrame_Features::social_links( 'st-social--header' ); ?>
	<?php endif; ?>

	<?php if ( $smokyframe_search ) : ?>
		<details class="header-search">
			<summary aria-label="<?php esc_attr_e( 'Search', 'smokyframe' ); ?>">
				<?php echo SmokyFrame_Features::icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Fixed icon markup. ?>
			</summary>
			<div class="header-search__form">
				<?php get_search_form(); ?>
			</div>
		</details>
	<?php endif; ?>

	<?php if ( $smokyframe_button ) : ?>
		<a class="header-button wp-element-button" href="<?php echo esc_url( $smokyframe_url ); ?>"<?php echo SmokyFrame_Options::get( 'header_button_new_tab' ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $smokyframe_text ); ?></a>
	<?php endif; ?>
</div>
