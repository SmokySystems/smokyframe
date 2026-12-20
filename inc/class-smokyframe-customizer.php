<?php
/**
 * Customizer settings.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the Customizer panel, sections, settings and controls.
 */
class SmokyFrame_Customizer {

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_action( 'customize_register', array( $this, 'register' ) );
		add_action( 'customize_register', array( $this, 'order_header_image' ), 20 );
		add_action( 'customize_register', array( $this, 'remove_core_background_color' ), 20 );
		add_action( 'customize_save_after', array( $this, 'flush_global_styles' ) );
	}

	/**
	 * Clears the cached theme.json output after a Customizer save.
	 */
	public function flush_global_styles() {
		if ( class_exists( 'WP_Theme_JSON_Resolver' ) ) {
			WP_Theme_JSON_Resolver::clean_cached_data();
		}
	}

	/**
	 * Registers everything.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	public function register( $wp_customize ) {
		$this->register_layout( $wp_customize );
		$this->register_header( $wp_customize );
		$this->register_social( $wp_customize );
		$this->register_title_bar( $wp_customize );
		$this->register_blog( $wp_customize );
		$this->register_footer( $wp_customize );
		$this->register_colors( $wp_customize );
		$this->register_typography( $wp_customize );
		$this->register_branding( $wp_customize );
	}

	/**
	 * Moves the header image control into the Header section, so it is not a section of its own.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	public function order_header_image( $wp_customize ) {
		$control = $wp_customize->get_control( 'header_image' );

		if ( $control ) {
			$control->section  = 'smokyframe_header';
			$control->priority = 300;
		}

		$wp_customize->remove_section( 'header_image' );
	}

	/**
	 * Logo size and tagline, added to the core Site Identity section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_branding( $wp_customize ) {
		$this->add_number( $wp_customize, 'logo_width', 'title_tagline', __( 'Logo width (px, 0 = automatic)', 'smokyframe' ), 0, 600, 1 );
		$this->add_checkbox( $wp_customize, 'show_site_title', 'title_tagline', __( 'Show the site title next to the logo', 'smokyframe' ) );
		$this->add_checkbox( $wp_customize, 'show_tagline', 'title_tagline', __( 'Show the tagline under the site title', 'smokyframe' ) );
	}

	/**
	 * Typography section: font sizes in pixels. 0 keeps the theme's size.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_typography( $wp_customize ) {
		$wp_customize->add_section(
			'smokyframe_typography',
			array(
				'priority'    => 42,
				'title'       => esc_html__( 'Typography', 'smokyframe' ),
				'description' => esc_html__( 'Font sizes in pixels. Leave 0 to keep the theme size.', 'smokyframe' ),
			)
		);

		$this->add_number( $wp_customize, 'font_size_body', 'smokyframe_typography', __( 'Text', 'smokyframe' ), 0, 40, 1 );

		foreach ( array( 1, 2, 3, 4, 5, 6 ) as $level ) {
			/* translators: %d: heading level, 1 to 6. */
			$this->add_number( $wp_customize, 'font_size_h' . $level, 'smokyframe_typography', sprintf( __( 'Heading %d', 'smokyframe' ), $level ), 0, 120, 1 );
		}

		foreach ( array( 1, 2, 3, 4, 5, 6 ) as $level ) {
			/* translators: %d: heading level, 1 to 6. */
			$this->add_number( $wp_customize, 'font_size_h' . $level . '_m', 'smokyframe_typography', sprintf( __( 'Heading %d on mobile', 'smokyframe' ), $level ), 0, 120, 1 );
		}

		$this->add_number( $wp_customize, 'font_size_menu', 'smokyframe_typography', __( 'Menu', 'smokyframe' ), 0, 40, 1 );
		$this->add_select(
			$wp_customize,
			'font_weight_menu',
			'smokyframe_typography',
			__( 'Menu weight', 'smokyframe' ),
			array(
				''    => esc_html__( 'Theme default', 'smokyframe' ),
				'400' => esc_html__( 'Normal', 'smokyframe' ),
				'500' => esc_html__( 'Medium', 'smokyframe' ),
				'600' => esc_html__( 'Semi-bold', 'smokyframe' ),
				'700' => esc_html__( 'Bold', 'smokyframe' ),
			)
		);
	}

	/**
	 * Layout section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_layout( $wp_customize ) {
		$wp_customize->add_section(
			'smokyframe_layout',
			array(
				'priority' => 22,
				'title'    => esc_html__( 'Layout', 'smokyframe' ),
			)
		);

		$this->add_select(
			$wp_customize,
			'site_layout',
			'smokyframe_layout',
			__( 'Site layout', 'smokyframe' ),
			array(
				'wide'  => esc_html__( 'Wide (full-width header and footer)', 'smokyframe' ),
				'boxed' => esc_html__( 'Boxed (the whole site in a centered box)', 'smokyframe' ),
				'full'  => esc_html__( 'Full width (no side margins)', 'smokyframe' ),
			)
		);
		$this->add_number( $wp_customize, 'container_width', 'smokyframe_layout', __( 'Container width (px)', 'smokyframe' ), 600, 1920, 10 );
		$this->add_number( $wp_customize, 'sidebar_width', 'smokyframe_layout', __( 'Sidebar width (px)', 'smokyframe' ), 200, 500, 10 );

		$sidebar_choices = array(
			'right' => esc_html__( 'Content and right sidebar', 'smokyframe' ),
			'left'  => esc_html__( 'Left sidebar and content', 'smokyframe' ),
			'none'  => esc_html__( 'Content only', 'smokyframe' ),
		);

		$this->add_select( $wp_customize, 'layout_blog', 'smokyframe_layout', __( 'Blog, archives and search', 'smokyframe' ), $sidebar_choices );
		$this->add_select( $wp_customize, 'layout_post', 'smokyframe_layout', __( 'Single posts', 'smokyframe' ), $sidebar_choices );
		$this->add_select( $wp_customize, 'layout_page', 'smokyframe_layout', __( 'Pages', 'smokyframe' ), $sidebar_choices );
	}

	/**
	 * Header section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_header( $wp_customize ) {
		$wp_customize->add_section(
			'smokyframe_header',
			array(
				'priority' => 24,
				'title'    => esc_html__( 'Header', 'smokyframe' ),
			)
		);

		$this->add_select(
			$wp_customize,
			'header_layout',
			'smokyframe_header',
			__( 'Header layout', 'smokyframe' ),
			array(
				'inline'  => esc_html__( 'Logo left, menu right', 'smokyframe' ),
				'stacked' => esc_html__( 'Logo centered, menu below', 'smokyframe' ),
				'side'    => esc_html__( 'Vertical header on the left (wide screens)', 'smokyframe' ),
			)
		);
		$this->add_number( $wp_customize, 'side_header_width', 'smokyframe_header', __( 'Vertical header width (px)', 'smokyframe' ), 180, 420, 10 );

		$this->add_checkbox( $wp_customize, 'header_sticky', 'smokyframe_header', __( 'Keep the header visible while scrolling (sticky header)', 'smokyframe' ) );
		$this->add_number( $wp_customize, 'header_padding_top', 'smokyframe_header', __( 'Space above the header content (px)', 'smokyframe' ), 0, 120, 1 );
		$this->add_number( $wp_customize, 'header_padding_bottom', 'smokyframe_header', __( 'Space below the header content (px)', 'smokyframe' ), 0, 120, 1 );
		$this->add_number( $wp_customize, 'header_padding_left', 'smokyframe_header', __( 'Space left of the header content (px, 0 = automatic)', 'smokyframe' ), 0, 120, 1 );
		$this->add_number( $wp_customize, 'header_padding_right', 'smokyframe_header', __( 'Space right of the header content (px, 0 = automatic)', 'smokyframe' ), 0, 120, 1 );
		$this->add_number( $wp_customize, 'menu_padding', 'smokyframe_header', __( 'Space left and right of each menu link (px, 0 = automatic)', 'smokyframe' ), 0, 60, 1 );

		$this->add_checkbox( $wp_customize, 'header_search', 'smokyframe_header', __( 'Show a search icon in the header', 'smokyframe' ) );
		$this->add_checkbox( $wp_customize, 'header_social', 'smokyframe_header', __( 'Show the social links in the header', 'smokyframe' ) );
		$this->add_text( $wp_customize, 'header_button_text', 'smokyframe_header', __( 'Header button text (empty = no button)', 'smokyframe' ), 'sanitize_text_field' );
		$this->add_text( $wp_customize, 'header_button_url', 'smokyframe_header', __( 'Header button link', 'smokyframe' ), 'esc_url_raw', 'url' );
		$this->add_checkbox( $wp_customize, 'header_button_new_tab', 'smokyframe_header', __( 'Open the header button in a new tab', 'smokyframe' ) );

		$source_choices = array(
			'classic' => esc_html__( 'Customizer layout (fastest)', 'smokyframe' ),
			'block'   => esc_html__( 'Block template part (edit with blocks)', 'smokyframe' ),
		);

		$this->add_select( $wp_customize, 'header_source', 'smokyframe_header', __( 'Build the header with', 'smokyframe' ), $source_choices );
		$this->add_select( $wp_customize, 'footer_source', 'smokyframe_header', __( 'Build the footer with', 'smokyframe' ), $source_choices );
	}

	/**
	 * Blog section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_blog( $wp_customize ) {
		$wp_customize->add_section(
			'smokyframe_blog',
			array(
				'priority' => 44,
				'title'    => esc_html__( 'Blog', 'smokyframe' ),
			)
		);

		$this->add_select(
			$wp_customize,
			'blog_columns',
			'smokyframe_blog',
			__( 'Columns in post lists', 'smokyframe' ),
			array(
				'1' => esc_html__( '1 column', 'smokyframe' ),
				'2' => esc_html__( '2 columns', 'smokyframe' ),
				'3' => esc_html__( '3 columns', 'smokyframe' ),
			)
		);

		$this->add_number( $wp_customize, 'excerpt_length', 'smokyframe_blog', __( 'Excerpt length (words)', 'smokyframe' ), 10, 100, 1 );
		$this->add_checkbox( $wp_customize, 'show_date', 'smokyframe_blog', __( 'Show the date', 'smokyframe' ) );
		$this->add_checkbox( $wp_customize, 'show_author', 'smokyframe_blog', __( 'Show the author', 'smokyframe' ) );
		$this->add_checkbox( $wp_customize, 'show_categories', 'smokyframe_blog', __( 'Show the categories', 'smokyframe' ) );
		$this->add_checkbox( $wp_customize, 'author_box', 'smokyframe_blog', __( 'Show an author box under single posts', 'smokyframe' ) );
		$this->add_checkbox( $wp_customize, 'post_navigation', 'smokyframe_blog', __( 'Show previous and next post links', 'smokyframe' ) );
	}

	/**
	 * Footer section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_footer( $wp_customize ) {
		$wp_customize->add_section(
			'smokyframe_footer',
			array(
				'priority' => 46,
				'title'    => esc_html__( 'Footer', 'smokyframe' ),
			)
		);

		$this->add_select(
			$wp_customize,
			'footer_columns',
			'smokyframe_footer',
			__( 'Footer widget columns', 'smokyframe' ),
			array(
				'0' => esc_html__( 'No widget columns', 'smokyframe' ),
				'1' => '1',
				'2' => '2',
				'3' => '3',
				'4' => '4',
				'5' => '5',
			)
		);

		$this->add_checkbox( $wp_customize, 'footer_social', 'smokyframe_footer', __( 'Show the social links in the footer', 'smokyframe' ) );
		$this->add_checkbox( $wp_customize, 'scroll_top', 'smokyframe_footer', __( 'Show a back-to-top button', 'smokyframe' ) );
		$this->add_select(
			$wp_customize,
			'scroll_top_side',
			'smokyframe_footer',
			__( 'Back-to-top button position', 'smokyframe' ),
			array(
				'right' => esc_html__( 'Bottom right', 'smokyframe' ),
				'left'  => esc_html__( 'Bottom left', 'smokyframe' ),
			)
		);

		$defaults = SmokyFrame_Options::defaults();

		$wp_customize->add_setting(
			'smokyframe_footer_copyright',
			array(
				'default'           => $defaults['footer_copyright'],
				'sanitize_callback' => 'wp_kses_post',
			)
		);
		$wp_customize->add_control(
			'smokyframe_footer_copyright',
			array(
				'label'       => esc_html__( 'Copyright text', 'smokyframe' ),
				'description' => esc_html__( 'Use {year} and {site_title} as placeholders.', 'smokyframe' ),
				'section'     => 'smokyframe_footer',
				'type'        => 'textarea',
			)
		);
	}

	/**
	 * Social links section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_social( $wp_customize ) {
		$wp_customize->add_section(
			'smokyframe_social',
			array(
				'priority'    => 26,
				'title'       => esc_html__( 'Social links', 'smokyframe' ),
				'description' => esc_html__( 'Fill in the profiles you use. Switch them on in the Header and Footer sections.', 'smokyframe' ),
			)
		);

		foreach ( SmokyFrame_Features::networks() as $key => $label ) {
			if ( 'email' === $key ) {
				$this->add_text( $wp_customize, 'social_email', 'smokyframe_social', $label, 'sanitize_email', 'email' );
			} else {
				$this->add_text( $wp_customize, 'social_' . $key, 'smokyframe_social', $label, 'esc_url_raw', 'url' );
			}
		}
	}

	/**
	 * Page title bar section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_title_bar( $wp_customize ) {
		$wp_customize->add_section(
			'smokyframe_title_bar',
			array(
				'priority' => 27,
				'title'    => esc_html__( 'Page title bar', 'smokyframe' ),
			)
		);

		$this->add_checkbox( $wp_customize, 'title_bar', 'smokyframe_title_bar', __( 'Show a title bar under the header', 'smokyframe' ) );
		$this->add_checkbox( $wp_customize, 'title_bar_breadcrumbs', 'smokyframe_title_bar', __( 'Show breadcrumbs in the title bar', 'smokyframe' ) );
		$this->add_select(
			$wp_customize,
			'title_bar_align',
			'smokyframe_title_bar',
			__( 'Text alignment', 'smokyframe' ),
			array(
				'left'   => esc_html__( 'Left', 'smokyframe' ),
				'center' => esc_html__( 'Center', 'smokyframe' ),
				'right'  => esc_html__( 'Right', 'smokyframe' ),
			)
		);
		$this->add_number( $wp_customize, 'title_bar_padding', 'smokyframe_title_bar', __( 'Space above and below (px)', 'smokyframe' ), 0, 300, 1 );

		foreach ( array(
			'title_bar_bg'    => __( 'Background color', 'smokyframe' ),
			'title_bar_color' => __( 'Text color', 'smokyframe' ),
		) as $key => $label ) {
			$wp_customize->add_setting(
				'smokyframe_' . $key,
				array(
					'default'           => '',
					'sanitize_callback' => 'sanitize_hex_color',
				)
			);
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					'smokyframe_' . $key,
					array(
						'label'   => esc_html( $label ),
						'section' => 'smokyframe_title_bar',
					)
				)
			);
		}

		$wp_customize->add_setting(
			'smokyframe_title_bar_image',
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'smokyframe_title_bar_image',
				array(
					'label'   => esc_html__( 'Background image', 'smokyframe' ),
					'section' => 'smokyframe_title_bar',
				)
			)
		);
	}

	/**
	 * Removes the core Background Color control: the Background colour of this theme is the only one.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	public function remove_core_background_color( $wp_customize ) {
		$wp_customize->remove_control( 'background_color' );
	}

	/**
	 * Colours, added to the core Colors section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_colors( $wp_customize ) {
		$labels = array(
			'base'           => esc_html__( 'Background', 'smokyframe' ),
			'base-alt'       => esc_html__( 'Alternative background', 'smokyframe' ),
			'contrast'       => esc_html__( 'Text', 'smokyframe' ),
			'contrast-muted' => esc_html__( 'Muted text', 'smokyframe' ),
			'accent'         => esc_html__( 'Links and buttons', 'smokyframe' ),
			'accent-hover'   => esc_html__( 'Links and buttons on hover', 'smokyframe' ),
			'border'         => esc_html__( 'Borders', 'smokyframe' ),
		);

		foreach ( SmokyFrame_Options::palette() as $slug => $default ) {
			$id = 'smokyframe_color_' . $slug;

			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $default,
					'sanitize_callback' => 'sanitize_hex_color',
				)
			);
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					$id,
					array(
						'label'   => isset( $labels[ $slug ] ) ? $labels[ $slug ] : $slug,
						'section' => 'colors',
					)
				)
			);
		}

		$this->add_checkbox( $wp_customize, 'link_underline', 'colors', __( 'Underline links in text', 'smokyframe' ) );

		$extra = array(
			'color_header_bg'         => __( 'Header background', 'smokyframe' ),
			'color_header_text'       => __( 'Header text and site title', 'smokyframe' ),
			'color_menu'              => __( 'Menu links', 'smokyframe' ),
			'color_menu_hover'        => __( 'Menu links on hover', 'smokyframe' ),
			'color_menu_current'      => __( 'Menu link of the current page', 'smokyframe' ),
			'color_submenu_bg'        => __( 'Submenu background', 'smokyframe' ),
			'color_button_bg'         => __( 'Button background', 'smokyframe' ),
			'color_button_text'       => __( 'Button text', 'smokyframe' ),
			'color_button_hover'      => __( 'Button background on hover', 'smokyframe' ),
			'color_button_text_hover' => __( 'Button text on hover', 'smokyframe' ),
		);

		foreach ( $extra as $key => $label ) {
			$wp_customize->add_setting(
				'smokyframe_' . $key,
				array(
					'default'           => '',
					'sanitize_callback' => 'sanitize_hex_color',
				)
			);
			$wp_customize->add_control(
				new WP_Customize_Color_Control(
					$wp_customize,
					'smokyframe_' . $key,
					array(
						'label'       => esc_html( $label ),
						'description' => esc_html__( 'Empty uses the colors above.', 'smokyframe' ),
						'section'     => 'colors',
					)
				)
			);
		}
	}

	/**
	 * Adds a select setting and control.
	 *
	 * @param WP_Customize_Manager  $wp_customize Customizer manager.
	 * @param string                $key          Option name.
	 * @param string                $section      Section ID.
	 * @param string                $label        Control label.
	 * @param array<string, string> $choices      Choices keyed by value.
	 */
	private function add_select( $wp_customize, $key, $section, $label, array $choices ) {
		$defaults = SmokyFrame_Options::defaults();

		$wp_customize->add_setting(
			'smokyframe_' . $key,
			array(
				'default'           => (string) $defaults[ $key ],
				'sanitize_callback' => static function ( $value, $setting ) use ( $choices ) {
					return array_key_exists( $value, $choices ) ? (string) $value : $setting->default;
				},
			)
		);
		$wp_customize->add_control(
			'smokyframe_' . $key,
			array(
				'label'   => esc_html( $label ),
				'section' => $section,
				'type'    => 'select',
				'choices' => $choices,
			)
		);
	}

	/**
	 * Adds a number setting and control.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param string               $key          Option name.
	 * @param string               $section      Section ID.
	 * @param string               $label        Control label.
	 * @param int                  $min          Minimum.
	 * @param int                  $max          Maximum.
	 * @param int                  $step         Step.
	 */
	private function add_number( $wp_customize, $key, $section, $label, $min, $max, $step ) {
		$defaults = SmokyFrame_Options::defaults();

		$wp_customize->add_setting(
			'smokyframe_' . $key,
			array(
				'default'           => (int) $defaults[ $key ],
				'sanitize_callback' => static function ( $value ) use ( $min, $max ) {
					return min( $max, max( $min, absint( $value ) ) );
				},
			)
		);
		$wp_customize->add_control(
			'smokyframe_' . $key,
			array(
				'label'       => esc_html( $label ),
				'section'     => $section,
				'type'        => 'number',
				'input_attrs' => array(
					'min'  => $min,
					'max'  => $max,
					'step' => $step,
				),
			)
		);
	}

	/**
	 * Adds a checkbox setting and control.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param string               $key          Option name.
	 * @param string               $section      Section ID.
	 * @param string               $label        Control label.
	 */
	private function add_checkbox( $wp_customize, $key, $section, $label ) {
		$defaults = SmokyFrame_Options::defaults();

		$wp_customize->add_setting(
			'smokyframe_' . $key,
			array(
				'default'           => (bool) $defaults[ $key ],
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control(
			'smokyframe_' . $key,
			array(
				'label'   => esc_html( $label ),
				'section' => $section,
				'type'    => 'checkbox',
			)
		);
	}

	/**
	 * Adds a text setting and control.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param string               $key          Option name.
	 * @param string               $section      Section ID.
	 * @param string               $label        Control label.
	 * @param callable             $sanitize     Sanitize callback.
	 * @param string               $type         Input type.
	 */
	private function add_text( $wp_customize, $key, $section, $label, $sanitize, $type = 'text' ) {
		$wp_customize->add_setting(
			'smokyframe_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			'smokyframe_' . $key,
			array(
				'label'   => esc_html( $label ),
				'section' => $section,
				'type'    => $type,
			)
		);
	}
}
