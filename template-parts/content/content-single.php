<?php
/**
 * A single post.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry entry--single' ); ?>>
	<?php do_action( 'smokyframe_before_entry' ); ?>

	<header class="entry-header">
		<?php if ( ! smokyframe_title_in_bar() ) : ?>
			<?php
			$smokyframe_tag = smokyframe_title_tag();
			the_title( '<' . $smokyframe_tag . ' class="' . esc_attr( smokyframe_title_class() ) . '">', '</' . $smokyframe_tag . '>' );
			?>
		<?php endif; ?>
		<?php smokyframe_entry_meta(); ?>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="post-thumbnail">
			<?php the_post_thumbnail( 'large' ); ?>
		</div>
	<?php endif; ?>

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

	<?php if ( 'post' === get_post_type() && has_tag() ) : ?>
		<footer class="entry-footer">
			<?php the_tags( '<div class="tags-links">', ', ', '</div>' ); ?>
		</footer>
	<?php endif; ?>

	<?php do_action( 'smokyframe_after_entry' ); ?>
</article>
