<?php
/**
 * A post in a list: thumbnail, title, meta, excerpt.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( smokyframe_template( 'content', 'archive' ) ) {
	return;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
	<?php do_action( 'smokyframe_before_entry' ); ?>

	<?php smokyframe_thumbnail( 'archive' ); ?>

	<header class="entry-header">
		<?php the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>
		<?php smokyframe_entry_meta(); ?>
	</header>

	<?php do_action( 'smokyframe_after_entry_header' ); ?>

	<?php if ( 'full' === SmokyFrame_Options::get( 'post_content' ) ) : ?>
		<div class="entry-content">
			<?php the_content(); ?>
		</div>
	<?php else : ?>
		<div class="entry-summary">
			<?php the_excerpt(); ?>
			<?php
			/**
			 * Filters the text of the read more link in a post list.
			 *
			 * @param string $text Link text, safe HTML.
			 */
			$smokyframe_more = apply_filters(
				'smokyframe_read_more_text',
				wp_kses_post(
					sprintf(
						/* translators: %s: post title, read by screen readers only. */
						__( 'Continue reading<span class="screen-reader-text"> &#8220;%s&#8221;</span>', 'smokyframe' ),
						esc_html( get_the_title() )
					)
				)
			);

			/**
			 * Filters the CSS class of the read more link in a post list.
			 *
			 * @param string $class Class names.
			 */
			$smokyframe_more_class = apply_filters( 'smokyframe_read_more_class', 'read-more' );
			?>
			<p>
				<a class="<?php echo esc_attr( $smokyframe_more_class ); ?>" href="<?php the_permalink(); ?>"><?php echo wp_kses_post( $smokyframe_more ); ?></a>
			</p>
		</div>
	<?php endif; ?>

	<?php smokyframe_entry_tags(); ?>

	<?php do_action( 'smokyframe_after_entry' ); ?>
</article>
