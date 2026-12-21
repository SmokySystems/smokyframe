<?php
/**
 * A page.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( smokyframe_template( 'content', 'page' ) ) {
	return;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry entry--page' ); ?>>
	<?php do_action( 'smokyframe_before_entry' ); ?>

	<header class="entry-header">
		<?php if ( ! smokyframe_title_in_bar() && apply_filters( 'smokyframe_show_title', true ) ) : ?>
			<?php
			$smokyframe_tag = smokyframe_title_tag();
			the_title( '<' . $smokyframe_tag . ' class="' . esc_attr( smokyframe_title_class() ) . '">', '</' . $smokyframe_tag . '>' );
			?>
		<?php endif; ?>
	</header>

	<?php do_action( 'smokyframe_after_entry_header' ); ?>

	<?php smokyframe_thumbnail( 'page' ); ?>

	<div class="entry-content">
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'smokyframe' ) . '">',
				'after'  => '</nav>',
			)
		);
		?>
	</div>

	<?php do_action( 'smokyframe_after_entry' ); ?>
</article>
