<?php
/**
 * The 404 template.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="site-content st-container">
	<main id="primary" class="site-main">
		<?php if ( ! smokyframe_template( 'content', '404' ) ) : ?>
		<section class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Page not found', 'smokyframe' ); ?></h1>
			</header>

			<p><?php esc_html_e( 'Nothing was found at this address. Try a search instead.', 'smokyframe' ); ?></p>

			<?php get_search_form(); ?>
		</section>
		<?php endif; ?>
	</main>
</div>

<?php
get_footer();
