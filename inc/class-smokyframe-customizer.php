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
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_controls' ) );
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
	 * Script of the Customizer controls (header presets).
	 */
	public function enqueue_controls() {
		wp_enqueue_script( 'smokyframe-customizer-controls', get_template_directory_uri() . '/assets/js/customizer-controls.js', array( 'customize-controls' ), SMOKYFRAME_VERSION, true );
		wp_localize_script( 'smokyframe-customizer-controls', 'smokyframeCustomizeControls', SmokyFrame_Options::defaults() );
	}

	/**
	 * Registers everything.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	public function register( $wp_customize ) {
		require_once get_template_directory() . '/inc/customizer/controls/class-smokyframe-range-control.php';
		$wp_customize->register_control_type( 'SmokyFrame_Range_Control' );

		SmokyFrame_Layout_Fields::register( $wp_customize );
		$this->register_layout_extras( $wp_customize );
		$wp_customize->remove_control( 'display_header_text' );
		$this->register_social( $wp_customize );
		$this->register_title_bar( $wp_customize );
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
		require_once get_template_directory() . '/inc/customizer/controls/class-smokyframe-range-control.php';

		$this->add_checkbox( $wp_customize, 'hide_title', 'title_tagline', __( 'Hide site title', 'smokyframe' ), 2 );
		$this->add_checkbox( $wp_customize, 'hide_tagline', 'title_tagline', __( 'Hide site tagline', 'smokyframe' ), 4 );

		$wp_customize->add_setting(
			'smokyframe_retina_logo',
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'smokyframe_retina_logo',
				array(
					'label'           => esc_html__( 'Retina Logo', 'smokyframe' ),
					'section'         => 'title_tagline',
					'priority'        => 9,
					'active_callback' => 'has_custom_logo',
				)
			)
		);

		$this->add_range( $wp_customize, 'logo_width', 'title_tagline', __( 'Logo Width', 'smokyframe' ), 20, 1200, 10, 9, 'has_custom_logo' );

		$this->add_checkbox(
			$wp_customize,
			'inline_logo_site_branding',
			'title_tagline',
			__( 'Place logo next to title', 'smokyframe' ),
			9,
			static function () {
				return has_custom_logo() && ! SmokyFrame_Options::get( 'hide_title' );
			}
		);
	}

	/**
	 * Typography section: the Font Manager and the Typography Manager.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_typography( $wp_customize ) {
		require_once get_template_directory() . '/inc/customizer/controls/class-smokyframe-title-control.php';
		require_once get_template_directory() . '/inc/customizer/controls/class-smokyframe-typography-control.php';

		$wp_customize->add_section(
			'smokyframe_typography',
			array(
				'priority' => 35,
				'title'    => esc_html__( 'Typography', 'smokyframe' ),
			)
		);

		$managers = array(
			'font_manager' => array( __( 'Font Manager', 'smokyframe' ), __( 'Choose Font', 'smokyframe' ), 'fonts' ),
			'typography'   => array( __( 'Typography Manager', 'smokyframe' ), __( 'Configure', 'smokyframe' ), 'typography' ),
		);
		$priority = 1;

		foreach ( $managers as $key => $manager ) {
			$wp_customize->add_setting(
				'smokyframe_title_' . $key,
				array(
					'sanitize_callback' => '__return_empty_string',
				)
			);
			$wp_customize->add_control(
				new SmokyFrame_Title_Control(
					$wp_customize,
					'smokyframe_title_' . $key,
					array(
						'label'    => esc_html( $manager[0] ),
						'section'  => 'smokyframe_typography',
						'priority' => $priority++,
					)
				)
			);

			$wp_customize->add_setting(
				'smokyframe_' . $key,
				array(
					'default'           => '[]',
					'sanitize_callback' => static function ( $value ) use ( $manager ) {
						$list = json_decode( (string) $value, true );
						$list = is_array( $list ) ? $list : array();

						return wp_json_encode( 'fonts' === $manager[2] ? SmokyFrame_Typography::clean_fonts( $list ) : SmokyFrame_Typography::clean_rows( $list ) );
					},
				)
			);
			$wp_customize->add_control(
				new SmokyFrame_Typography_Control(
					$wp_customize,
					'smokyframe_' . $key,
					array(
						'label'    => esc_html( $manager[1] ),
						'section'  => 'smokyframe_typography',
						'mode'     => $manager[2],
						'priority' => $priority++,
					)
				)
			);
		}
	}

	/**
	 * Further theme options, kept inside the Layout sections.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_layout_extras( $wp_customize ) {
		$h = 'smokyframe_layout_header';
		$f = 'smokyframe_layout_footer';

		$source_choices = array(
			'classic' => esc_html__( 'Customizer layout (fastest)', 'smokyframe' ),
			'block'   => esc_html__( 'Block template part (edit with blocks)', 'smokyframe' ),
		);

		$this->add_select( $wp_customize, 'header_source', $h, __( 'Build the header with', 'smokyframe' ), $source_choices );
		$this->add_select( $wp_customize, 'footer_source', $f, __( 'Build the footer with', 'smokyframe' ), $source_choices );
		$this->add_checkbox( $wp_customize, 'footer_social', $f, __( 'Show the social links in the footer', 'smokyframe' ) );

		$defaults = SmokyFrame_Options::defaults();

		$wp_customize->add_setting(
			'smokyframe_footer_copyright',
			array(
				// No 'default' string here: one of our placeholders (%site_title%) starts with
				// "%s", which core's get_theme_mod() mistakes for an sprintf() template and
				// crashes on (it always calls sprintf() with exactly 2 values). The real
				// default is shown as a placeholder below and applied by
				// smokyframe_footer_copyright() when nothing has been saved yet.
				'default'           => '',
				'sanitize_callback' => 'wp_kses_post',
			)
		);
		$wp_customize->add_control(
			'smokyframe_footer_copyright',
			array(
				'label'       => esc_html__( 'Copyright text', 'smokyframe' ),
				/* translators: 1: year placeholder, 2: copyright symbol placeholder, 3: site title placeholder. */
				'description' => esc_html( sprintf( __( 'Use %1$s, %2$s and %3$s as placeholders.', 'smokyframe' ), '%current_year%', '%copy%', '%site_title%' ) ),
				'section'     => $f,
				'type'        => 'textarea',
				'input_attrs' => array( 'placeholder' => $defaults['footer_copyright'] ),
			)
		);

		// Our own options go after the ones every layout section has.
		$priority = 60;

		foreach ( array( 'header_source', 'footer_source', 'footer_social', 'footer_copyright' ) as $key ) {
			$control = $wp_customize->get_control( 'smokyframe_' . $key );

			if ( $control ) {
				$control->priority = $priority++;
			}
		}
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
	 * Colors section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_colors( $wp_customize ) {
		SmokyFrame_Color_Fields::register( $wp_customize );
		$this->register_general( $wp_customize );
	}

	/**
	 * General section.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	private function register_general( $wp_customize ) {
		$wp_customize->add_section(
			'smokyframe_general_section',
			array(
				'title'    => esc_html__( 'General', 'smokyframe' ),
				'priority' => 99,
			)
		);

		$this->add_number(
			$wp_customize,
			'container_width',
			'smokyframe_general_section',
			__( 'Container Width (px)', 'smokyframe' ),
			700,
			1920,
			10
		);

		$this->add_select(
			$wp_customize,
			'underline_links',
			'smokyframe_general_section',
			__( 'Underline Links', 'smokyframe' ),
			array(
				'always'    => __( 'Always', 'smokyframe' ),
				'hover'     => __( 'On hover', 'smokyframe' ),
				'not-hover' => __( 'Not on hover', 'smokyframe' ),
				'never'     => __( 'Never', 'smokyframe' ),
			),
			__( 'Add underlines to your links in your main content areas.', 'smokyframe' )
		);

		$this->add_checkbox( $wp_customize, 'dynamic_css_cache', 'smokyframe_general_section', __( 'Cache dynamic CSS', 'smokyframe' ), 20, null, __( 'Cache CSS generated by your options to boost performance.', 'smokyframe' ) );
	}

	/**
	 * Adds a select setting and control.
	 *
	 * @param WP_Customize_Manager  $wp_customize Customizer manager.
	 * @param string                $key          Option name.
	 * @param string                $section      Section ID.
	 * @param string                $label        Control label.
	 * @param array<string, string> $choices      Choices keyed by value.
	 * @param string                $description  Text under the control.
	 */
	private function add_select( $wp_customize, $key, $section, $label, array $choices, $description = '' ) {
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
				'label'       => esc_html( $label ),
				'description' => esc_html( $description ),
				'section'     => $section,
				'type'        => 'select',
				'choices'     => $choices,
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
	 * @param int                  $priority     Order in the section.
	 * @param callable|null        $active       Active callback.
	 * @param string               $description Text under the control.
	 */
	private function add_checkbox( $wp_customize, $key, $section, $label, $priority = 10, $active = null, $description = '' ) {
		$defaults = SmokyFrame_Options::defaults();
		$args     = array(
			'label'       => esc_html( $label ),
			'description' => esc_html( $description ),
			'section'     => $section,
			'type'        => 'checkbox',
			'priority'    => $priority,
		);

		if ( $active ) {
			$args['active_callback'] = $active;
		}

		$wp_customize->add_setting(
			'smokyframe_' . $key,
			array(
				'default'           => (bool) $defaults[ $key ],
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control( 'smokyframe_' . $key, $args );
	}

	/**
	 * Adds a slider with a number box (desktop value only).
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 * @param string               $key          Option name.
	 * @param string               $section      Section id.
	 * @param string               $label        Label.
	 * @param int                  $min          Lowest value.
	 * @param int                  $max          Highest value.
	 * @param int                  $step         Step.
	 * @param int                  $priority     Order in the section.
	 * @param callable|null        $active       Active callback.
	 * @param string               $unit         Unit shown after the value.
	 */
	private function add_range( $wp_customize, $key, $section, $label, $min, $max, $step, $priority = 10, $active = null, $unit = 'px' ) {
		$defaults = SmokyFrame_Options::defaults();

		$wp_customize->add_setting(
			'smokyframe_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'absint',
			)
		);

		$args = array(
			'label'    => esc_html( $label ),
			'section'  => $section,
			'priority' => $priority,
			'settings' => array( 'desktop' => 'smokyframe_' . $key ),
			'choices'  => array(
				'desktop' => array(
					'min'  => $min,
					'max'  => $max,
					'step' => $step,
					'edit' => true,
					'unit' => $unit,
				),
			),
		);

		if ( $active ) {
			$args['active_callback'] = $active;
		}

		$wp_customize->add_control( new SmokyFrame_Range_Control( $wp_customize, 'smokyframe_' . $key, $args ) );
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
