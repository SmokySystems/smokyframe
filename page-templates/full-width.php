<?php
/**
 * Template Name: Full width
 * Template Post Type: page
 *
 * Header and footer with a full-width content area and no sidebar.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<?php do_action( 'smokyframe_before_content' ); ?>

<main id="primary" class="site-main site-main--full">
	<?php
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/content/content', 'page' );
	}
	?>
</main>

<?php do_action( 'smokyframe_after_content' ); ?>

<?php
get_footer();
