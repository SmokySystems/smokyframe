<?php
/**
 * Logo, site title and tagline.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$smokyframe_description = get_bloginfo( 'description', 'display' );
?>
<div class="site-branding">
	<?php if ( has_custom_logo() ) : ?>
		<?php the_custom_logo(); ?>
	<?php endif; ?>
	<?php if ( ! has_custom_logo() || SmokyFrame_Options::get( 'show_site_title' ) ) : ?>
		<?php if ( is_front_page() && is_home() && ! has_custom_logo() ) : ?>
			<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
		<?php else : ?>
			<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
		<?php endif; ?>
		<?php if ( $smokyframe_description && SmokyFrame_Options::get( 'show_tagline' ) && ! has_custom_logo() ) : ?>
			<p class="site-description"><?php echo esc_html( $smokyframe_description ); ?></p>
		<?php endif; ?>
	<?php endif; ?>
</div>
