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
$smokyframe_has_logo    = has_custom_logo();
$smokyframe_show_title  = ! SmokyFrame_Options::get( 'hide_title' );
$smokyframe_show_tag    = $smokyframe_description && ! SmokyFrame_Options::get( 'hide_tagline' );
$smokyframe_classes     = 'site-branding';

if ( $smokyframe_has_logo && ( $smokyframe_show_title || $smokyframe_show_tag ) && SmokyFrame_Options::get( 'inline_logo_site_branding' ) ) {
	$smokyframe_classes .= ' site-branding--inline';
}
?>
<div class="<?php echo esc_attr( $smokyframe_classes ); ?>">
	<?php if ( $smokyframe_has_logo ) : ?>
		<?php the_custom_logo(); ?>
	<?php endif; ?>
	<?php if ( $smokyframe_show_title || $smokyframe_show_tag || ! $smokyframe_has_logo ) : ?>
		<div class="site-branding__text">
			<?php if ( $smokyframe_show_title || ! $smokyframe_has_logo ) : ?>
				<?php if ( is_front_page() && is_home() ) : ?>
					<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
				<?php else : ?>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php endif; ?>
			<?php endif; ?>
			<?php if ( $smokyframe_show_tag ) : ?>
				<p class="site-description"><?php echo esc_html( $smokyframe_description ); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
