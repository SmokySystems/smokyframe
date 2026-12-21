<?php
/**
 * Customize > Layout: Container, Top Bar, Header, Primary Navigation, Sidebars, Footer and Blog.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the Layout panel and its sections.
 */
class SmokyFrame_Layout_Fields {

	/**
	 * Sidebar layout choices.
	 *
	 * @return array<string, string>
	 */
	public static function sidebar_choices() {
		return array(
			'left-sidebar'  => esc_html__( 'Sidebar / Content', 'smokyframe' ),
			'right-sidebar' => esc_html__( 'Content / Sidebar', 'smokyframe' ),
			'no-sidebar'    => esc_html__( 'Content (no sidebars)', 'smokyframe' ),
			'both-sidebars' => esc_html__( 'Sidebar / Content / Sidebar', 'smokyframe' ),
			'both-left'     => esc_html__( 'Sidebar / Sidebar / Content', 'smokyframe' ),
			'both-right'    => esc_html__( 'Content / Sidebar / Sidebar', 'smokyframe' ),
		);
	}

	/**
	 * Whether the Top Bar widget area has widgets.
	 *
	 * @return bool
	 */
	public static function top_bar_active() {
		return is_active_sidebar( 'top-bar' );
	}

	/**
	 * Whether the Footer Bar widget area has widgets.
	 *
	 * @return bool
	 */
	public static function footer_bar_active() {
		return is_active_sidebar( 'footer-bar' );
	}

	/**
	 * Whether a navigation menu is set and the search can be shown in it.
	 *
	 * @return bool
	 */
	public static function nav_search_active() {
		return 'nav-above-header' !== SmokyFrame_Options::get( 'nav_position_setting' ) || true;
	}

	/**
	 * Adds the panel, sections and controls.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	public static function register( $wp_customize ) {
		require_once get_template_directory() . '/inc/customizer/controls/class-smokyframe-range-control.php';

		$wp_customize->add_panel(
			'smokyframe_layout_panel',
			array(
				'priority' => 25,
				'title'    => esc_html__( 'Layout', 'smokyframe' ),
			)
		);

		$sections = array(
			'smokyframe_layout_container'  => array( __( 'Container', 'smokyframe' ), 10 ),
			'smokyframe_top_bar'           => array( __( 'Top Bar', 'smokyframe' ), 15 ),
			'smokyframe_layout_header'     => array( __( 'Header', 'smokyframe' ), 20 ),
			'smokyframe_layout_navigation' => array( __( 'Primary Navigation', 'smokyframe' ), 30 ),
			'smokyframe_layout_sidebars'   => array( __( 'Sidebars', 'smokyframe' ), 40 ),
			'smokyframe_layout_footer'     => array( __( 'Footer', 'smokyframe' ), 50 ),
			'smokyframe_blog_section'      => array( __( 'Blog', 'smokyframe' ), 55 ),
		);

		foreach ( $sections as $id => $data ) {
			$wp_customize->add_section(
				$id,
				array(
					'title'    => esc_html( $data[0] ),
					'priority' => $data[1],
					'panel'    => 'smokyframe_layout_panel',
				)
			);
		}

		$full_contained = array(
			'full'      => esc_html__( 'Full', 'smokyframe' ),
			'contained' => esc_html__( 'Contained', 'smokyframe' ),
		);
		$inner_width    = array(
			'contained'  => esc_html__( 'Contained', 'smokyframe' ),
			'full-width' => esc_html__( 'Full', 'smokyframe' ),
		);
		$alignment      = array(
			'left'   => esc_html__( 'Left', 'smokyframe' ),
			'center' => esc_html__( 'Center', 'smokyframe' ),
			'right'  => esc_html__( 'Right', 'smokyframe' ),
		);

		// Container.
		self::range( $wp_customize, 'container_width', 'smokyframe_layout_container', __( 'Container Width', 'smokyframe' ), 700, 2000, 5, 0 );
		self::select(
			$wp_customize,
			'content_layout_setting',
			'smokyframe_layout_container',
			__( 'Content Layout', 'smokyframe' ),
			array(
				'separate-containers' => esc_html__( 'Separate Containers', 'smokyframe' ),
				'one-container'       => esc_html__( 'One Container', 'smokyframe' ),
			),
			25
		);
		self::select(
			$wp_customize,
			'container_alignment',
			'smokyframe_layout_container',
			__( 'Container Alignment', 'smokyframe' ),
			array(
				'boxes' => esc_html__( 'Boxes', 'smokyframe' ),
				'text'  => esc_html__( 'Text', 'smokyframe' ),
			),
			30
		);

		// Top Bar.
		$top_active = array( __CLASS__, 'top_bar_active' );
		self::select( $wp_customize, 'top_bar_width', 'smokyframe_top_bar', __( 'Top Bar Width', 'smokyframe' ), $full_contained, 5, $top_active );
		self::select( $wp_customize, 'top_bar_inner_width', 'smokyframe_top_bar', __( 'Top Bar Inner Width', 'smokyframe' ), $full_contained, 10, $top_active );
		self::select( $wp_customize, 'top_bar_alignment', 'smokyframe_top_bar', __( 'Top Bar Alignment', 'smokyframe' ), $alignment, 15, $top_active );

		// Header.
		self::select(
			$wp_customize,
			'header_helper',
			'smokyframe_layout_header',
			__( 'Header Presets', 'smokyframe' ),
			array(
				'current'             => esc_html__( 'Current', 'smokyframe' ),
				'default'             => esc_html__( 'Default', 'smokyframe' ),
				'classic'             => esc_html__( 'Classic', 'smokyframe' ),
				'nav-before'          => esc_html__( 'Navigation Before', 'smokyframe' ),
				'nav-after'           => esc_html__( 'Navigation After', 'smokyframe' ),
				'nav-before-centered' => esc_html__( 'Navigation Before - Centered', 'smokyframe' ),
				'nav-after-centered'  => esc_html__( 'Navigation After - Centered', 'smokyframe' ),
				'nav-left'            => esc_html__( 'Navigation Left', 'smokyframe' ),
			),
			4
		);
		self::select(
			$wp_customize,
			'header_layout_setting',
			'smokyframe_layout_header',
			__( 'Header Width', 'smokyframe' ),
			array(
				'fluid-header'     => esc_html__( 'Full', 'smokyframe' ),
				'contained-header' => esc_html__( 'Contained', 'smokyframe' ),
			),
			5
		);
		self::select( $wp_customize, 'header_inner_width', 'smokyframe_layout_header', __( 'Inner Header Width', 'smokyframe' ), $inner_width, 6 );
		self::select( $wp_customize, 'header_alignment_setting', 'smokyframe_layout_header', __( 'Header Alignment', 'smokyframe' ), $alignment, 10 );

		// Primary Navigation.
		self::select(
			$wp_customize,
			'nav_layout_setting',
			'smokyframe_layout_navigation',
			__( 'Navigation Width', 'smokyframe' ),
			array(
				'fluid-nav'     => esc_html__( 'Full', 'smokyframe' ),
				'contained-nav' => esc_html__( 'Contained', 'smokyframe' ),
			),
			15
		);
		self::select( $wp_customize, 'nav_inner_width', 'smokyframe_layout_navigation', __( 'Inner Navigation Width', 'smokyframe' ), $inner_width, 16 );
		self::select( $wp_customize, 'nav_alignment_setting', 'smokyframe_layout_navigation', __( 'Navigation Alignment', 'smokyframe' ), $alignment, 20 );
		self::select(
			$wp_customize,
			'nav_position_setting',
			'smokyframe_layout_navigation',
			__( 'Navigation Location', 'smokyframe' ),
			array(
				'nav-below-header'  => esc_html__( 'Below Header', 'smokyframe' ),
				'nav-above-header'  => esc_html__( 'Above Header', 'smokyframe' ),
				'nav-float-right'   => esc_html__( 'Float Right', 'smokyframe' ),
				'nav-float-left'    => esc_html__( 'Float Left', 'smokyframe' ),
				'nav-left-sidebar'  => esc_html__( 'Left Sidebar', 'smokyframe' ),
				'nav-right-sidebar' => esc_html__( 'Right Sidebar', 'smokyframe' ),
				''                  => esc_html__( 'No Navigation', 'smokyframe' ),
			),
			22
		);
		self::range(
			$wp_customize,
			'nav_drop_point',
			'smokyframe_layout_navigation',
			__( 'Navigation Drop Point', 'smokyframe' ),
			500,
			2000,
			10,
			22,
			__( 'The width when the navigation ceases to float and drops below your logo.', 'smokyframe' )
		);
		self::select(
			$wp_customize,
			'nav_dropdown_type',
			'smokyframe_layout_navigation',
			__( 'Navigation Dropdown', 'smokyframe' ),
			array(
				'hover'       => esc_html__( 'Hover', 'smokyframe' ),
				'click'       => esc_html__( 'Click - Menu Item', 'smokyframe' ),
				'click-arrow' => esc_html__( 'Click - Arrow', 'smokyframe' ),
			),
			22
		);
		self::select(
			$wp_customize,
			'nav_dropdown_direction',
			'smokyframe_layout_navigation',
			__( 'Dropdown Direction', 'smokyframe' ),
			array(
				'right' => esc_html__( 'Right', 'smokyframe' ),
				'left'  => esc_html__( 'Left', 'smokyframe' ),
			),
			22
		);
		self::select(
			$wp_customize,
			'nav_search',
			'smokyframe_layout_navigation',
			__( 'Navigation Search', 'smokyframe' ),
			array(
				'enable'  => esc_html__( 'Enable', 'smokyframe' ),
				'disable' => esc_html__( 'Disable', 'smokyframe' ),
			),
			23
		);
		self::checkbox( $wp_customize, 'nav_search_modal', 'smokyframe_layout_navigation', __( 'Enable navigation search modal', 'smokyframe' ), 23 );

		// Sidebars.
		self::select( $wp_customize, 'layout_setting', 'smokyframe_layout_sidebars', __( 'Sidebar Layout', 'smokyframe' ), self::sidebar_choices(), 30 );
		self::select( $wp_customize, 'blog_layout_setting', 'smokyframe_layout_sidebars', __( 'Blog Sidebar Layout', 'smokyframe' ), self::sidebar_choices(), 35 );
		self::select( $wp_customize, 'single_layout_setting', 'smokyframe_layout_sidebars', __( 'Single Post Sidebar Layout', 'smokyframe' ), self::sidebar_choices(), 36 );

		// Footer.
		self::select(
			$wp_customize,
			'footer_layout_setting',
			'smokyframe_layout_footer',
			__( 'Footer Width', 'smokyframe' ),
			array(
				'fluid-footer'     => esc_html__( 'Full', 'smokyframe' ),
				'contained-footer' => esc_html__( 'Contained', 'smokyframe' ),
			),
			40
		);
		self::select( $wp_customize, 'footer_inner_width', 'smokyframe_layout_footer', __( 'Inner Footer Width', 'smokyframe' ), $inner_width, 41 );
		self::select(
			$wp_customize,
			'footer_widget_setting',
			'smokyframe_layout_footer',
			__( 'Footer Widgets', 'smokyframe' ),
			array(
				'0' => '0',
				'1' => '1',
				'2' => '2',
				'3' => '3',
				'4' => '4',
				'5' => '5',
			),
			45
		);
		self::select( $wp_customize, 'footer_bar_alignment', 'smokyframe_layout_footer', __( 'Footer Bar Alignment', 'smokyframe' ), $alignment, 47, array( __CLASS__, 'footer_bar_active' ) );
		self::select(
			$wp_customize,
			'back_to_top',
			'smokyframe_layout_footer',
			__( 'Back to Top Button', 'smokyframe' ),
			array(
				'enable' => esc_html__( 'Enable', 'smokyframe' ),
				''       => esc_html__( 'Disable', 'smokyframe' ),
			),
			50
		);

		// Blog.
		self::select(
			$wp_customize,
			'post_content',
			'smokyframe_blog_section',
			__( 'Content Type', 'smokyframe' ),
			array(
				'full'    => esc_html__( 'Full Content', 'smokyframe' ),
				'excerpt' => esc_html__( 'Excerpt', 'smokyframe' ),
			),
			10
		);
	}

	/**
	 * Adds a select setting and control.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param string               $key          Option name.
	 * @param string               $section      Section ID.
	 * @param string               $label        Label.
	 * @param array                $choices      Value => label.
	 * @param int                  $priority     Order.
	 * @param callable|null        $active       Active callback.
	 */
	private static function select( $wp_customize, $key, $section, $label, array $choices, $priority, $active = null ) {
		$defaults = SmokyFrame_Options::defaults();

		$wp_customize->add_setting(
			'smokyframe_' . $key,
			array(
				'default'           => (string) $defaults[ $key ],
				'sanitize_callback' => static function ( $value, $setting ) use ( $choices ) {
					$value = (string) $value;

					return array_key_exists( $value, $choices ) ? $value : $setting->default;
				},
			)
		);

		$args = array(
			'type'     => 'select',
			'label'    => esc_html( $label ),
			'section'  => $section,
			'choices'  => $choices,
			'priority' => $priority,
		);

		if ( $active ) {
			$args['active_callback'] = $active;
		}

		$wp_customize->add_control( 'smokyframe_' . $key, $args );
	}

	/**
	 * Adds a checkbox setting and control.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param string               $key          Option name.
	 * @param string               $section      Section ID.
	 * @param string               $label        Label.
	 * @param int                  $priority     Order.
	 */
	private static function checkbox( $wp_customize, $key, $section, $label, $priority ) {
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
				'type'     => 'checkbox',
				'label'    => esc_html( $label ),
				'section'  => $section,
				'priority' => $priority,
			)
		);
	}

	/**
	 * Adds a slider with a number box.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param string               $key          Option name.
	 * @param string               $section      Section ID.
	 * @param string               $label        Label.
	 * @param int                  $min          Lowest value.
	 * @param int                  $max          Highest value.
	 * @param int                  $step         Step.
	 * @param int                  $priority     Order.
	 * @param string               $sub          Text under the control.
	 */
	private static function range( $wp_customize, $key, $section, $label, $min, $max, $step, $priority, $sub = '' ) {
		$defaults = SmokyFrame_Options::defaults();

		$wp_customize->add_setting(
			'smokyframe_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => static function ( $value ) {
					return '' === $value ? '' : absint( $value );
				},
			)
		);
		$wp_customize->add_control(
			new SmokyFrame_Range_Control(
				$wp_customize,
				'smokyframe_' . $key,
				array(
					'label'           => esc_html( $label ),
					'section'         => $section,
					'priority'        => $priority,
					'sub_description' => $sub,
					'settings'        => array( 'desktop' => 'smokyframe_' . $key ),
					'choices'         => array(
						'desktop' => array(
							'min'  => $min,
							'max'  => $max,
							'step' => $step,
							'edit' => true,
							'unit' => 'px',
						),
					),
				)
			)
		);
	}
}
