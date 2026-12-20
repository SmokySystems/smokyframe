<?php
/**
 * Single posts and custom post types.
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
		<?php
		while ( have_posts() ) {
			the_post();

			get_template_part( 'template-parts/content/content', 'single' );

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		}
		?>
	</main>

	<?php get_sidebar(); ?>

	<?php do_action( 'smokyframe_after_content' ); ?>
</div>

<?php
get_footer();
