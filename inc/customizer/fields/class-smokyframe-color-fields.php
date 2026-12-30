<?php
/**
 * Customize > Colors: global colors and the color of every part of the theme.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the Colors section and prints the CSS of its settings.
 */
class SmokyFrame_Color_Fields {

	/**
	 * A CSS color of a global color.
	 *
	 * @param string $slug Palette slug.
	 * @return string
	 */
	private static function v( $slug ) {
		return 'var(--wp--preset--color--' . $slug . ')';
	}

	/**
	 * Every color setting, in the order of the Customizer: group => title and fields.
	 * A field is key => array( label, CSS selector, CSS property, default ). A selector
	 * with several lines is a list of selectors.
	 *
	 * @return array<string, array>
	 */
	public static function groups() {
		static $groups = null;

		if ( null !== $groups ) {
			return $groups;
		}

		$links = ':is(.wp-element-button,.wp-block-button__link,.menu-toggle,.page-numbers,.dropdown-toggle)';
		// Outline buttons have no fill of their own; :where() keeps the weight of the selector as it is.
		$fill  = ':is(.wp-element-button,.wp-block-button__link):not(:where(.is-style-outline,.is-style-outline>*))';
		$btn   = $fill . ',input[type=submit],button[type=submit]:not(.menu-toggle)';
		$nav   = '.main-navigation';
		$sub   = '.main-navigation .sub-menu';
		$field = 'input:is([type=text],[type=email],[type=url],[type=password],[type=search],[type=tel],[type=number]),textarea,select';

		$groups = array(
			'base'           => array(
				__( 'Body', 'smokyframe' ),
				array(
					'background_color'   => array( __( 'Background', 'smokyframe' ), 'body', 'background-color', self::v( 'base-alt' ) ),
					'text_color'         => array( __( 'Text', 'smokyframe' ), 'body', 'color', self::v( 'contrast' ) ),
					'link_color'         => array( __( 'Link', 'smokyframe' ), 'body a:not(' . $links . ')', 'color', self::v( 'accent' ) ),
					'link_color_hover'   => array( __( 'Link Hover', 'smokyframe' ), 'body a:not(' . $links . '):hover', 'color', self::v( 'accent-hover' ) ),
					'link_color_visited' => array( __( 'Link Visited', 'smokyframe' ), 'body a:not(' . $links . '):visited', 'color', '' ),
				),
			),
			'top-bar'        => array(
				__( 'Top Bar', 'smokyframe' ),
				array(
					'top_bar_background_color' => array( __( 'Background', 'smokyframe' ), '.top-bar', 'background-color', '#636363' ),
					'top_bar_text_color'       => array( __( 'Text', 'smokyframe' ), '.top-bar', 'color', '#ffffff' ),
					'top_bar_link_color'       => array( __( 'Link', 'smokyframe' ), '.top-bar a', 'color', '#ffffff' ),
					'top_bar_link_color_hover' => array( __( 'Link Hover', 'smokyframe' ), '.top-bar a:hover', 'color', '#303030' ),
				),
			),
			'header'         => array(
				__( 'Header', 'smokyframe' ),
				array(
					'header_background_color' => array( __( 'Background', 'smokyframe' ), '.site-header', 'background-color', self::v( 'base' ) ),
					'header_text_color'       => array( __( 'Text', 'smokyframe' ), '.site-header', 'color', '' ),
					'header_link_color'       => array( __( 'Link', 'smokyframe' ), '.site-header a:not(' . $links . '):not(.site-title a)', 'color', '' ),
					'header_link_hover_color' => array( __( 'Link Hover', 'smokyframe' ), '.site-header a:not(' . $links . '):hover', 'color', '' ),
					'site_title_color'        => array( __( 'Site Title', 'smokyframe' ), '.site-header .site-title a', 'color', self::v( 'contrast' ) ),
					'site_tagline_color'      => array( __( 'Tagline', 'smokyframe' ), '.site-header .site-description', 'color', self::v( 'contrast-muted' ) ),
				),
			),
			'primary'        => array(
				__( 'Primary Navigation', 'smokyframe' ),
				array(
					'navigation_background_color'         => array( __( 'Background', 'smokyframe' ), $nav, 'background-color', '' ),
					'navigation_text_color'               => array( __( 'Text', 'smokyframe' ), $nav . ' a', 'color', self::v( 'contrast' ) ),
					'navigation_background_hover_color'   => array( __( 'Background Hover', 'smokyframe' ), $nav . ' li:hover>a,' . $nav . ' li:focus-within>a', 'background-color', '' ),
					'navigation_text_hover_color'         => array( __( 'Text Hover', 'smokyframe' ), $nav . ' a:hover,' . $nav . ' li:hover>a,' . $nav . ' li:focus-within>a', 'color', self::v( 'accent' ) ),
					'navigation_background_current_color' => array( __( 'Background Current', 'smokyframe' ), $nav . ' .current-menu-item>a,' . $nav . ' .current-menu-ancestor>a', 'background-color', '' ),
					'navigation_text_current_color'       => array( __( 'Text Current', 'smokyframe' ), $nav . ' .current-menu-item>a,' . $nav . ' .current-menu-ancestor>a', 'color', self::v( 'accent' ) ),
				),
			),
			'subnav'         => array(
				__( 'Primary Sub-Navigation', 'smokyframe' ),
				array(
					'subnavigation_background_color'       => array( __( 'Background', 'smokyframe' ), $sub, 'background-color', self::v( 'base' ) ),
					'subnavigation_text_color'             => array( __( 'Text', 'smokyframe' ), $sub . ' a', 'color', '' ),
					'subnavigation_background_hover_color' => array( __( 'Background Hover', 'smokyframe' ), $sub . ' li:hover>a,' . $sub . ' li:focus-within>a', 'background-color', '' ),
					'subnavigation_text_hover_color'       => array( __( 'Text Hover', 'smokyframe' ), $sub . ' li:hover>a,' . $sub . ' li:focus-within>a', 'color', '' ),
					'subnavigation_background_current_color' => array( __( 'Background Current', 'smokyframe' ), $sub . ' .current-menu-item>a', 'background-color', '' ),
					'subnavigation_text_current_color'     => array( __( 'Text Current', 'smokyframe' ), $sub . ' .current-menu-item>a', 'color', '' ),
				),
			),
			'search'         => array(
				__( 'Navigation Search', 'smokyframe' ),
				array(
					'navigation_search_background_color' => array( __( 'Background', 'smokyframe' ), '.main-navigation .header-search__form', 'background-color', '' ),
					'navigation_search_text_color'       => array( __( 'Text', 'smokyframe' ), '.main-navigation .header-search__form input[type=search]', 'color', '' ),
				),
			),
			'modal'          => array(
				__( 'Search Modal', 'smokyframe' ),
				array(
					'search_modal_bg_color'         => array( __( 'Background', 'smokyframe' ), '.header-search--modal .search-form', 'background-color', '' ),
					'search_modal_text_color'       => array( __( 'Text', 'smokyframe' ), '.header-search--modal .search-form input[type=search]', 'color', '' ),
					'search_modal_overlay_bg_color' => array( __( 'Overlay Background', 'smokyframe' ), '.header-search--modal[open] .header-search__form', 'background-color', 'rgba(0,0,0,0.8)' ),
				),
			),
			'buttons'        => array(
				__( 'Buttons', 'smokyframe' ),
				array(
					'form_button_background_color'       => array( __( 'Background', 'smokyframe' ), ':root :is(' . $btn . ')', 'background-color', self::v( 'accent' ) ),
					'form_button_background_color_hover' => array( __( 'Background Hover', 'smokyframe' ), ':root :is(' . $btn . '):hover', 'background-color', self::v( 'accent-hover' ) ),
					'form_button_text_color'             => array( __( 'Text', 'smokyframe' ), ':root :is(' . $btn . ')', 'color', self::v( 'base' ) ),
					'form_button_text_color_hover'       => array( __( 'Text Hover', 'smokyframe' ), ':root :is(' . $btn . '):hover', 'color', self::v( 'base' ) ),
				),
			),
			'content'        => array(
				__( 'Content', 'smokyframe' ),
				array(
					'content_background_color'    => array( __( 'Background', 'smokyframe' ), '.separate-containers .site-main>:is(.entry,.comments-area,.page-header,.navigation),.separate-containers .posts>.entry,.one-container .site-content', 'background-color', self::v( 'base' ) ),
					'content_text_color'          => array( __( 'Text', 'smokyframe' ), '.entry-content,.entry-summary,.comments-area', 'color', '' ),
					'content_link_color'          => array( __( 'Link', 'smokyframe' ), '.entry-content a:not(' . $links . ')', 'color', '' ),
					'content_link_hover_color'    => array( __( 'Link Hover', 'smokyframe' ), '.entry-content a:not(' . $links . '):hover', 'color', '' ),
					'content_title_color'         => array( __( 'Content Title', 'smokyframe' ), '.single .entry-title,.page .entry-title,.page-title', 'color', '' ),
					'blog_post_title_color'       => array( __( 'Blog Post Title', 'smokyframe' ), '.entry-title a', 'color', self::v( 'contrast' ) ),
					'blog_post_title_hover_color' => array( __( 'Blog Post Title Hover', 'smokyframe' ), '.entry-title a:hover', 'color', self::v( 'accent' ) ),
					'entry_meta_text_color'       => array( __( 'Entry Meta Text', 'smokyframe' ), '.entry-meta', 'color', self::v( 'contrast-muted' ) ),
					'entry_meta_link_color'       => array( __( 'Entry Meta Links', 'smokyframe' ), '.entry-meta a', 'color', '' ),
					'entry_meta_link_color_hover' => array( __( 'Entry Meta Links Hover', 'smokyframe' ), '.entry-meta a:hover', 'color', '' ),
				),
			),
			'forms'          => array(
				__( 'Forms', 'smokyframe' ),
				array(
					'form_background_color'       => array( __( 'Background', 'smokyframe' ), $field, 'background-color', self::v( 'base' ) ),
					'form_text_color'             => array( __( 'Text', 'smokyframe' ), $field, 'color', self::v( 'contrast' ) ),
					'form_background_color_focus' => array( __( 'Background Focus', 'smokyframe' ), preg_replace( '/(,|$)/', ':focus$1', $field ), 'background-color', '' ),
					'form_text_color_focus'       => array( __( 'Text Focus', 'smokyframe' ), preg_replace( '/(,|$)/', ':focus$1', $field ), 'color', '' ),
					'form_border_color'           => array( __( 'Border', 'smokyframe' ), $field, 'border-color', self::v( 'border' ) ),
					'form_border_color_focus'     => array( __( 'Border Focus', 'smokyframe' ), preg_replace( '/(,|$)/', ':focus$1', $field ), 'border-color', '' ),
				),
			),
			'sidebar'        => array(
				__( 'Sidebar Widgets', 'smokyframe' ),
				array(
					'sidebar_widget_background_color' => array( __( 'Background', 'smokyframe' ), '.site-sidebar .widget', 'background-color', '' ),
					'sidebar_widget_text_color'       => array( __( 'Text', 'smokyframe' ), '.site-sidebar .widget', 'color', '' ),
					'sidebar_widget_link_color'       => array( __( 'Link', 'smokyframe' ), '.site-sidebar .widget a:not(' . $links . ')', 'color', '' ),
					'sidebar_widget_link_hover_color' => array( __( 'Link Hover', 'smokyframe' ), '.site-sidebar .widget a:not(' . $links . '):hover', 'color', '' ),
					'sidebar_widget_title_color'      => array( __( 'Widget Title', 'smokyframe' ), '.site-sidebar .widget-title,.site-sidebar .widget .wp-block-heading', 'color', '' ),
				),
			),
			'footer-widgets' => array(
				__( 'Footer Widgets', 'smokyframe' ),
				array(
					// .st-element--footer matches a Pro "Elements" footer, which replaces this
					// template-part entirely and so never gets the .site-footer__widgets class.
					'footer_widget_background_color' => array( __( 'Background', 'smokyframe' ), '.site-footer__widgets,.st-element--footer', 'background-color', self::v( 'base-alt' ) ),
					'footer_widget_text_color'       => array( __( 'Text', 'smokyframe' ), '.site-footer__widgets,.st-element--footer', 'color', '' ),
					'footer_widget_link_color'       => array( __( 'Link', 'smokyframe' ), '.site-footer__widgets a:not(' . $links . '),.st-element--footer a:not(' . $links . ')', 'color', '' ),
					'footer_widget_link_hover_color' => array( __( 'Link Hover', 'smokyframe' ), '.site-footer__widgets a:not(' . $links . '):hover,.st-element--footer a:not(' . $links . '):hover', 'color', '' ),
					'footer_widget_title_color'      => array( __( 'Widget Title', 'smokyframe' ), '.site-footer__widgets .widget-title,.site-footer__widgets .wp-block-heading,.st-element--footer .wp-block-heading', 'color', '' ),
				),
			),
			'footer-bar'     => array(
				__( 'Footer Bar', 'smokyframe' ),
				array(
					'footer_background_color' => array( __( 'Background', 'smokyframe' ), '.site-footer__bottom,.footer-bar', 'background-color', self::v( 'base-alt' ) ),
					'footer_text_color'       => array( __( 'Text', 'smokyframe' ), '.site-footer__bottom,.footer-bar', 'color', '' ),
					'footer_link_color'       => array( __( 'Link', 'smokyframe' ), '.site-footer__bottom a,.footer-bar a', 'color', '' ),
					'footer_link_hover_color' => array( __( 'Link Hover', 'smokyframe' ), '.site-footer__bottom a:hover,.footer-bar a:hover', 'color', '' ),
				),
			),
			'back-to-top'    => array(
				__( 'Back to Top', 'smokyframe' ),
				array(
					'back_to_top_background_color'       => array( __( 'Background', 'smokyframe' ), '.st-scroll-top', 'background-color', 'rgba(0,0,0,0.4)' ),
					'back_to_top_background_color_hover' => array( __( 'Background Hover', 'smokyframe' ), '.st-scroll-top:hover', 'background-color', 'rgba(0,0,0,0.6)' ),
					'back_to_top_text_color'             => array( __( 'Text', 'smokyframe' ), '.st-scroll-top', 'color', '#ffffff' ),
					'back_to_top_text_color_hover'       => array( __( 'Text Hover', 'smokyframe' ), '.st-scroll-top:hover', 'color', '#ffffff' ),
				),
			),
		);

		/**
		 * Filters the color groups. A group is id => array( label, fields ); a field is
		 * key => array( label, selector, property, default ).
		 *
		 * @param array $groups Color groups.
		 */
		$groups = apply_filters( 'smokyframe_color_groups', $groups );

		return $groups;
	}

	/**
	 * Default values, by option name.
	 *
	 * @return array<string, string>
	 */
	public static function defaults() {
		$out = array();

		foreach ( self::groups() as $group ) {
			foreach ( $group[1] as $key => $field ) {
				$out[ $key ] = $field[3];
			}
		}

		return $out;
	}

	/**
	 * Settings of earlier versions and the setting that replaced each.
	 *
	 * @return array<string, string>
	 */
	private static function legacy() {
		return array(
			'color_header_bg'         => 'header_background_color',
			'color_header_text'       => 'site_title_color',
			'color_menu'              => 'navigation_text_color',
			'color_menu_hover'        => 'navigation_text_hover_color',
			'color_menu_current'      => 'navigation_text_current_color',
			'color_submenu_bg'        => 'subnavigation_background_color',
			'color_button_bg'         => 'form_button_background_color',
			'color_button_text'       => 'form_button_text_color',
			'color_button_hover'      => 'form_button_background_color_hover',
			'color_button_text_hover' => 'form_button_text_color_hover',
		);
	}

	/**
	 * Default of a setting: the value of its earlier setting when the site has one.
	 *
	 * @param string $key   Option name.
	 * @param string $fallback Built-in default.
	 * @return string
	 */
	private static function default_of( $key, $fallback ) {
		$old = array_search( $key, self::legacy(), true );

		if ( false !== $old ) {
			$value = sanitize_hex_color( (string) get_theme_mod( 'smokyframe_' . $old, '' ) );

			if ( $value ) {
				return $value;
			}
		}

		return $fallback;
	}

	/**
	 * The global colors: a list of name, slug and color.
	 *
	 * @return array<int, array{name: string, slug: string, color: string}>
	 */
	public static function global_colors() {
		$stored = get_theme_mod( 'smokyframe_global_colors', '' );
		$list   = is_string( $stored ) && '' !== $stored ? json_decode( $stored, true ) : null;

		if ( is_array( $list ) ) {
			return self::clean_list( $list );
		}

		return self::default_list();
	}

	/**
	 * The theme's own palette, with colors set in earlier versions.
	 *
	 * @return array<int, array{name: string, slug: string, color: string}>
	 */
	public static function default_list() {
		$data = wp_json_file_decode( get_template_directory() . '/theme.json', array( 'associative' => true ) );
		$out  = array();

		if ( isset( $data['settings']['color']['palette'] ) && is_array( $data['settings']['color']['palette'] ) ) {
			foreach ( $data['settings']['color']['palette'] as $color ) {
				$old = sanitize_hex_color( (string) get_theme_mod( 'smokyframe_color_' . $color['slug'], '' ) );

				$out[] = array(
					'name'  => $color['name'],
					'slug'  => $color['slug'],
					'color' => $old ? $old : $color['color'],
				);
			}
		}

		return $out;
	}

	/**
	 * Cleans a list of global colors.
	 *
	 * @param array $rows List from the Customizer.
	 * @return array
	 */
	public static function clean_list( $rows ) {
		$out  = array();
		$seen = array();

		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			$slug  = isset( $row['slug'] ) ? sanitize_title( (string) $row['slug'] ) : '';
			$color = isset( $row['color'] ) ? sanitize_hex_color( (string) $row['color'] ) : '';

			if ( '' === $slug || ! $color || isset( $seen[ $slug ] ) ) {
				continue;
			}

			$seen[ $slug ] = true;
			$out[]         = array(
				'name'  => isset( $row['name'] ) ? sanitize_text_field( (string) $row['name'] ) : $slug,
				'slug'  => $slug,
				'color' => $color,
			);
		}

		return $out;
	}

	/**
	 * Accepts hex, rgb, hsl and var() colors.
	 *
	 * @param string $value Value from the Customizer.
	 * @return string Clean value, or an empty string.
	 */
	public static function sanitize( $value ) {
		$value = trim( (string) $value );

		if ( '' === $value ) {
			return '';
		}

		if ( preg_match( '/^#[0-9a-f]{3,8}$/i', $value ) ) {
			return $value;
		}

		if ( preg_match( '/^(rgba?|hsla?)\(\s*[0-9.,%\s\/deg-]+\)$/i', $value ) ) {
			return $value;
		}

		if ( preg_match( '/^var\(--wp--preset--color--[a-z0-9-]+\)$/', $value ) ) {
			return $value;
		}

		return '';
	}

	/**
	 * Loads the scripts and styles of the controls.
	 */
	public static function enqueue_controls() {
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'smokyframe-colors-controls', get_template_directory_uri() . '/inc/customizer/controls/css/colors-controls.css', array(), SMOKYFRAME_VERSION );
		wp_enqueue_script( 'smokyframe-colors-controls', get_template_directory_uri() . '/inc/customizer/controls/js/colors-controls.js', array( 'jquery', 'customize-controls', 'wp-color-picker' ), SMOKYFRAME_VERSION, true );
	}

	/**
	 * Adds the section and its controls.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	public static function register( $wp_customize ) {
		require_once get_template_directory() . '/inc/customizer/controls/class-smokyframe-color-control.php';
		require_once get_template_directory() . '/inc/customizer/controls/class-smokyframe-title-control.php';
		require_once get_template_directory() . '/inc/customizer/controls/class-smokyframe-global-colors-control.php';

		$wp_customize->get_section( 'colors' )->title    = esc_html__( 'Colors', 'smokyframe' );
		$wp_customize->get_section( 'colors' )->priority = 30;

		// The core control for the page background is replaced by the Body group.
		$wp_customize->remove_control( 'background_color' );
		$wp_customize->remove_setting( 'background_color' );

		$priority = 1;

		$wp_customize->add_setting(
			'smokyframe_title_global',
			array(
				'sanitize_callback' => '__return_empty_string',
			)
		);
		$wp_customize->add_control(
			new SmokyFrame_Title_Control(
				$wp_customize,
				'smokyframe_title_global',
				array(
					'label'     => esc_html__( 'Global Colors', 'smokyframe' ),
					'section'   => 'colors',
					'toggle_id' => 'global-colors',
					'priority'  => $priority++,
				)
			)
		);

		$wp_customize->add_setting(
			'smokyframe_global_colors',
			array(
				'default'           => wp_json_encode( self::default_list() ),
				'sanitize_callback' => static function ( $value ) {
					$list = json_decode( (string) $value, true );

					return wp_json_encode( self::clean_list( is_array( $list ) ? $list : array() ) );
				},
			)
		);
		$wp_customize->add_control(
			new SmokyFrame_Global_Colors_Control(
				$wp_customize,
				'smokyframe_global_colors',
				array(
					'label'     => esc_html__( 'Global Colors', 'smokyframe' ),
					'section'   => 'colors',
					'toggle_id' => 'global-colors',
					'priority'  => $priority++,
				)
			)
		);

		foreach ( self::groups() as $id => $group ) {
			$wp_customize->add_setting(
				'smokyframe_title_' . $id,
				array(
					'sanitize_callback' => '__return_empty_string',
				)
			);
			$wp_customize->add_control(
				new SmokyFrame_Title_Control(
					$wp_customize,
					'smokyframe_title_' . $id,
					array(
						'label'     => esc_html( $group[0] ),
						'section'   => 'colors',
						'toggle_id' => $id,
						'priority'  => $priority++,
					)
				)
			);

			foreach ( $group[1] as $key => $field ) {
				$wp_customize->add_setting(
					'smokyframe_' . $key,
					array(
						'default'           => self::default_of( $key, $field[3] ),
						'sanitize_callback' => array( __CLASS__, 'sanitize' ),
					)
				);
				$wp_customize->add_control(
					new SmokyFrame_Color_Control(
						$wp_customize,
						'smokyframe_' . $key,
						array(
							'label'     => esc_html( $field[0] ),
							'section'   => 'colors',
							'toggle_id' => $id,
							'priority'  => $priority++,
						)
					)
				);
			}
		}
	}

	/**
	 * Raises the weight of each selector above the link and body styles WordPress prints.
	 *
	 * @param string $selector Selector list.
	 * @return string
	 */
	private static function scope( $selector ) {
		$parts = array();
		$depth = 0;
		$cur   = '';

		foreach ( str_split( $selector ) as $char ) {
			if ( '(' === $char ) {
				++$depth;
			} elseif ( ')' === $char ) {
				--$depth;
			}

			if ( ',' === $char && 0 === $depth ) {
				$parts[] = $cur;
				$cur     = '';
				continue;
			}

			$cur .= $char;
		}

		$parts[] = $cur;

		foreach ( $parts as $i => $part ) {
			if ( 0 !== strpos( $part, ':root' ) && 0 !== strpos( $part, 'body ' ) ) {
				$parts[ $i ] = ':root ' . $part;
			}
		}

		return implode( ',', $parts );
	}

	/**
	 * CSS of the settings that differ from their default.
	 *
	 * @return string
	 */
	public static function css() {
		$css = '';

		foreach ( self::groups() as $group ) {
			foreach ( $group[1] as $key => $field ) {
				$value = self::sanitize( get_theme_mod( 'smokyframe_' . $key, self::default_of( $key, $field[3] ) ) );

				if ( '' === $value ) {
					continue;
				}

				$css .= self::scope( $field[1] ) . '{' . $field[2] . ':' . $value . '}';
			}
		}

		// The menu panel on phones has the color of the menu, or of the header when the menu has none.
		foreach ( array( 'navigation_background_color', 'header_background_color' ) as $key ) {
			$value = self::sanitize( get_theme_mod( 'smokyframe_' . $key, self::default_of( $key, '' ) ) );

			if ( '' !== $value && 'transparent' !== $value ) {
				$css .= ':root{--st-menu-panel:' . $value . '}';
				break;
			}
		}

		return $css;
	}
}
