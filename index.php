<?php
/**
 * The main template: blog index and fallback for every list.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="site-content st-container">
	<?php do_action( 'smokyframe_before_content' ); ?>

	<main id="primary" class="site-main">
		<?php if ( have_posts() ) : ?>

			<?php if ( is_home() && ! is_front_page() && ! smokyframe_title_in_bar() && smokyframe_show_page_header() ) : ?>
				<header class="page-header">
					<h1 class="page-title"><?php single_post_title(); ?></h1>
				</header>
			<?php endif; ?>

			<?php do_action( 'smokyframe_before_posts' ); ?>

			<?php if ( ! smokyframe_template( 'loop' ) ) : ?>
				<div class="posts">
					<?php
					while ( have_posts() ) {
						the_post();
						get_template_part( 'template-parts/content/content', get_post_type() );
					}
					?>
				</div>
			<?php endif; ?>

			<?php
			if ( ! smokyframe_template( 'archive-navigation' ) ) {
				the_posts_pagination();
			}
			?>

		<?php else : ?>
			<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
		<?php endif; ?>
	</main>

	<?php get_sidebar(); ?>

	<?php do_action( 'smokyframe_after_content' ); ?>
</div>

<?php
get_footer();
