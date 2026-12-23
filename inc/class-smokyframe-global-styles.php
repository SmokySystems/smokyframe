<?php
/**
 * Applies Customizer choices to theme.json so the editor and the front end match.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Overrides theme.json colours and content width with the Customizer values.
 */
class SmokyFrame_Global_Styles {

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_filter( 'wp_theme_json_data_theme', array( $this, 'filter_theme_json' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'fix_border_class' ), PHP_INT_MAX );
		// With block styles on demand WordPress adds the global styles in the footer.
		add_action( 'wp_footer', array( $this, 'fix_border_class' ), 2 );
		add_filter( 'block_editor_settings_all', array( $this, 'fix_border_class_in_editor' ) );
	}

	/**
	 * WordPress makes a text color class from every palette color. For the color "border"
	 * that is .has-border-color, the class it also puts on every block with a border of its
	 * own, so the text of those blocks took the pale border color. The rule is limited to
	 * blocks with a text color and is no longer !important: a color chosen for the text wins.
	 *
	 * @param string $css Stylesheet made from theme.json.
	 * @return string
	 */
	private static function limit_border_rule( $css ) {
		return (string) preg_replace(
			'/\.has-border-color\s*\{\s*color:\s*([^;}!]+?)\s*!important;?\s*\}/',
			'.has-border-color.has-text-color{color: $1;}',
			$css
		);
	}

	/**
	 * Corrects the rule in the styles of the front end.
	 */
	public function fix_border_class() {
		$styles = wp_styles();

		if ( empty( $styles->registered['global-styles']->extra['after'] ) ) {
			return;
		}

		foreach ( $styles->registered['global-styles']->extra['after'] as $i => $css ) {
			if ( is_string( $css ) ) {
				$styles->registered['global-styles']->extra['after'][ $i ] = self::limit_border_rule( $css );
			}
		}
	}

	/**
	 * Corrects the rule in the styles of the block editor.
	 *
	 * @param array $settings Editor settings.
	 * @return array
	 */
	public function fix_border_class_in_editor( $settings ) {
		if ( isset( $settings['styles'] ) && is_array( $settings['styles'] ) ) {
			foreach ( $settings['styles'] as $i => $style ) {
				if ( isset( $style['css'] ) && is_string( $style['css'] ) ) {
					$settings['styles'][ $i ]['css'] = self::limit_border_rule( $style['css'] );
				}
			}
		}

		return $settings;
	}

	/**
	 * Filters the theme.json data.
	 *
	 * @param WP_Theme_JSON_Data $theme_json Theme data.
	 * @return WP_Theme_JSON_Data
	 */
	public function filter_theme_json( $theme_json ) {
		$data   = $theme_json->get_data();
		$width  = max( 600, (int) SmokyFrame_Options::get( 'container_width' ) );
		$update = array(
			'version'  => isset( $data['version'] ) ? $data['version'] : 3,
			'settings' => array(
				'layout' => array(
					'contentSize' => $width . 'px',
					'wideSize'    => ( $width + 200 ) . 'px',
				),
			),
		);

		// Depending on the WordPress version the palette is a flat list or keyed by origin.
		$palette = isset( $data['settings']['color']['palette'] ) ? $data['settings']['color']['palette'] : array();
		$keyed   = isset( $palette['theme'] ) && is_array( $palette['theme'] );

		$colors = SmokyFrame_Color_Fields::global_colors();

		if ( ! empty( $colors ) ) {
			$update['settings']['color'] = array( 'palette' => $keyed ? array( 'theme' => $colors ) : $colors );
		}

		return $theme_json->update_with( $update );
	}
}
