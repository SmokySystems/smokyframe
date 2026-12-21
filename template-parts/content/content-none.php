<?php
/**
 * Shown when there is nothing to list.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( smokyframe_template( 'no-results' ) ) {
	return;
}
?>
<section class="no-results not-found">
	<header class="page-header">
		<?php $smokyframe_none_tag = is_search() ? 'h2' : 'h1'; ?>
		<<?php echo esc_attr( $smokyframe_none_tag ); ?> class="page-title"><?php esc_html_e( 'Nothing found', 'smokyframe' ); ?></<?php echo esc_attr( $smokyframe_none_tag ); ?>>
	</header>

	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'Nothing matched your search. Try different keywords.', 'smokyframe' ); ?></p>
	<?php else : ?>
		<p><?php esc_html_e( 'There is nothing here yet.', 'smokyframe' ); ?></p>
	<?php endif; ?>

	<?php get_search_form(); ?>
</section>
