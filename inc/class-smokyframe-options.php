<?php
/**
 * Theme options: defaults and getters.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reads theme options (stored as theme mods) with their defaults.
 */
class SmokyFrame_Options {

	/**
	 * Default values for every option.
	 *
	 * @return array<string, mixed>
	 */
	public static function defaults() {
		static $defaults = null;

		if ( null === $defaults ) {
			/**
			 * Filters the default theme option values.
			 *
			 * @param array $defaults Option defaults keyed by option name.
			 */
			$defaults = apply_filters(
				'smokyframe_option_defaults',
				array(
					'container_width'           => 1200,
					'site_layout'               => 'wide',
					'sidebar_width'             => 0,
					'header_vertical'           => false,
					'side_header_width'         => 260,
					'scroll_top_side'           => 'right',
					'content_layout_setting'    => 'separate-containers',
					'container_alignment'       => 'text',
					'top_bar_width'             => 'full',
					'top_bar_inner_width'       => 'contained',
					'top_bar_alignment'         => 'right',
					'header_helper'             => 'current',
					'header_layout_setting'     => 'fluid-header',
					'header_inner_width'        => 'contained',
					'header_alignment_setting'  => 'left',
					'nav_layout_setting'        => 'fluid-nav',
					'nav_inner_width'           => 'contained',
					'nav_alignment_setting'     => 'left',
					'nav_position_setting'      => 'nav-float-right',
					'nav_drop_point'            => 768,
					'nav_dropdown_type'         => 'hover',
					'nav_dropdown_direction'    => 'right',
					'nav_search'                => 'disable',
					'nav_search_modal'          => false,
					'layout_setting'            => 'right-sidebar',
					'blog_layout_setting'       => 'right-sidebar',
					'single_layout_setting'     => 'right-sidebar',
					'footer_layout_setting'     => 'fluid-footer',
					'footer_inner_width'        => 'contained',
					'footer_widget_setting'     => '3',
					'footer_bar_alignment'      => 'right',
					'back_to_top'               => '',
					'post_content'              => 'excerpt',
					'blog_columns'              => 1,
					'excerpt_length'            => 30,
					'show_date'                 => true,
					'show_author'               => true,
					'show_categories'           => true,
					'header_sticky'             => false,
					'underline_links'           => 'always',
					'dynamic_css_cache'         => true,
					'logo_width'                => 0,
					'hide_tagline'              => true,
					'retina_logo'               => '',
					'inline_logo_site_branding' => true,
					'header_padding_top'        => 16,
					'header_padding_bottom'     => 16,
					'font_size_body'            => 0,
					'font_size_h1'              => 0,
					'font_size_h2'              => 0,
					'font_size_h3'              => 0,
					'font_size_h4'              => 0,
					'font_size_h5'              => 0,
					'font_size_h6'              => 0,
					'font_size_h1_m'            => 0,
					'font_size_h2_m'            => 0,
					'font_size_h3_m'            => 0,
					'font_size_h4_m'            => 0,
					'font_size_h5_m'            => 0,
					'font_size_h6_m'            => 0,
					'font_size_menu'            => 0,
					'font_weight_menu'          => '',
					'menu_padding'              => 0,
					'header_padding_left'       => 0,
					'header_padding_right'      => 0,
					'hide_title'                => false,
					'header_source'             => 'classic',
					'footer_source'             => 'classic',
					'footer_copyright'          => '%copy% %current_year% %site_title%',
					'header_button_text'        => '',
					'header_button_url'         => '',
					'header_button_new_tab'     => false,
					'header_social'             => false,
					'footer_social'             => false,
					'title_bar'                 => false,
					'title_bar_bg'              => '',
					'title_bar_color'           => '',
					'title_bar_image'           => '',
					'title_bar_align'           => 'left',
					'title_bar_padding'         => 48,
					'title_bar_breadcrumbs'     => true,
					'post_navigation'           => true,
					'social_facebook'           => '',
					'social_x'                  => '',
					'social_instagram'          => '',
					'social_linkedin'           => '',
					'social_youtube'            => '',
					'social_pinterest'          => '',
					'social_tiktok'             => '',
					'social_whatsapp'           => '',
					'social_telegram'           => '',
					'social_github'             => '',
					'social_email'              => '',
				)
			);
		}

		return $defaults;
	}

	/**
	 * Gets one option value.
	 *
	 * @param string $key Option name without the smokyframe_ prefix.
	 * @return mixed
	 */
	public static function get( $key ) {
		$defaults = self::defaults();
		$fallback = isset( $defaults[ $key ] ) ? $defaults[ $key ] : null;

		$value = get_theme_mod( 'smokyframe_' . $key, null );

		if ( null === $value ) {
			// Settings saved by versions before 0.5.0.
			if ( 'hide_title' === $key ) {
				$legacy = get_theme_mod( 'smokyframe_show_site_title', null );

				return null === $legacy ? $fallback : ! $legacy;
			}

			if ( 'hide_tagline' === $key ) {
				$legacy = get_theme_mod( 'smokyframe_show_tagline', null );

				return null === $legacy ? $fallback : ! $legacy;
			}

			return self::legacy( $key, $fallback );
		}

		return $value;
	}

	/**
	 * Value of a setting that an older version stored under another name.
	 *
	 * @param string $key     Option name.
	 * @param mixed  $fallback Default value.
	 * @return mixed
	 */
	private static function legacy( $key, $fallback ) {
		$sidebar = array(
			'right' => 'right-sidebar',
			'left'  => 'left-sidebar',
			'none'  => 'no-sidebar',
		);
		$map     = array(
			'layout_setting'        => 'layout_page',
			'blog_layout_setting'   => 'layout_blog',
			'single_layout_setting' => 'layout_post',
		);

		if ( isset( $map[ $key ] ) ) {
			$old = get_theme_mod( 'smokyframe_' . $map[ $key ], null );

			return isset( $sidebar[ $old ] ) ? $sidebar[ $old ] : $fallback;
		}

		if ( 'footer_widget_setting' === $key ) {
			$old = get_theme_mod( 'smokyframe_footer_columns', null );

			return null === $old ? $fallback : (string) min( 5, max( 0, (int) $old ) );
		}

		if ( 'back_to_top' === $key ) {
			return get_theme_mod( 'smokyframe_scroll_top', false ) ? 'enable' : $fallback;
		}

		if ( 'header_alignment_setting' === $key && 'stacked' === get_theme_mod( 'smokyframe_header_layout', '' ) ) {
			return 'center';
		}

		if ( 'nav_position_setting' === $key && 'stacked' === get_theme_mod( 'smokyframe_header_layout', '' ) ) {
			return 'nav-below-header';
		}

		if ( 'underline_links' === $key ) {
			return false === get_theme_mod( 'smokyframe_link_underline', true ) ? 'never' : $fallback;
		}

		if ( 'nav_search' === $key ) {
			return get_theme_mod( 'smokyframe_header_search', false ) ? 'enable' : $fallback;
		}

		return $fallback;
	}

	/**
	 * Default colour palette, read from theme.json so there is one source of truth.
	 *
	 * @return array<string, string> Hex colours keyed by palette slug.
	 */
	public static function palette() {
		static $palette = null;

		if ( null === $palette ) {
			$palette = array();
			$data    = wp_json_file_decode( get_template_directory() . '/theme.json', array( 'associative' => true ) );

			if ( isset( $data['settings']['color']['palette'] ) && is_array( $data['settings']['color']['palette'] ) ) {
				foreach ( $data['settings']['color']['palette'] as $color ) {
					$palette[ $color['slug'] ] = $color['color'];
				}
			}
		}

		return $palette;
	}
}
