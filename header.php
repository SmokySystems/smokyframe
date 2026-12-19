<?php
/**
 * The header: document head, skip link and site header.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'smokyframe' ); ?></a>

	<?php do_action( 'smokyframe_before_header' ); ?>

	<?php
	/**
	 * Filters whether the theme prints its own header. Return false to replace it.
	 *
	 * @param bool $render Whether to print the theme header.
	 */
	if ( apply_filters( 'smokyframe_render_header', true ) ) {
		if ( 'block' === SmokyFrame_Options::get( 'header_source' ) && function_exists( 'block_template_part' ) ) {
			// The block header has no h1 of its own; on the blog index the site title is the page heading.
			$smokyframe_blog_index = is_front_page() && is_home();
			if ( $smokyframe_blog_index ) {
				add_filter( 'render_block_data', 'smokyframe_header_title_h1' );
			}
			block_template_part( 'header' );
			if ( $smokyframe_blog_index ) {
				remove_filter( 'render_block_data', 'smokyframe_header_title_h1' );
			}
		} else {
			get_template_part( 'template-parts/header/header' );
		}
	}
	?>

	<?php do_action( 'smokyframe_after_header' ); ?>
