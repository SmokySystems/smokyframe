<?php
/**
 * Fonts and typography settings: data, sanitizing and CSS.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The Font Manager keeps the list of fonts to use. The Typography Manager sets font,
 * size, spacing and weight per element.
 */
class SmokyFrame_Typography {

	/**
	 * Hooks.
	 */
	public function __construct() {
		add_action( 'wp_head', array( $this, 'print_font_faces' ), 5 );
	}

	/**
	 * Groups of elements, in the order of the element list.
	 *
	 * @return array<string, string>
	 */
	public static function groups() {
		return array(
			'base'              => __( 'Base', 'smokyframe' ),
			'header'            => __( 'Header', 'smokyframe' ),
			'primaryNavigation' => __( 'Primary Navigation', 'smokyframe' ),
			'content'           => __( 'Content', 'smokyframe' ),
			'widgets'           => __( 'Widgets', 'smokyframe' ),
			'footer'            => __( 'Footer', 'smokyframe' ),
			'other'             => __( 'Other', 'smokyframe' ),
		);
	}

	/**
	 * Elements that can be styled: id => group, label, CSS selector and the placeholder
	 * values shown in the empty fields.
	 *
	 * @return array<string, array>
	 */
	public static function elements() {
		static $elements = null;

		if ( null !== $elements ) {
			return $elements;
		}

		$buttons = ':is(.wp-element-button,.wp-block-button__link),input[type=submit],button[type=submit]:not(.menu-toggle)';

		$elements = array(
			'html'                   => array( 'base', 'HTML', 'html', array() ),
			'body'                   => array(
				'base',
				__( 'Body', 'smokyframe' ),
				'body',
				array(
					'fontSize'     => '17px',
					'lineHeight'   => '1.5',
					'marginBottom' => '1.5em',
				),
			),
			'main-title'             => array( 'header', __( 'Site Title', 'smokyframe' ), '.site-title', array( 'fontSize' => '25px' ) ),
			'site-description'       => array( 'header', __( 'Site Description', 'smokyframe' ), '.site-description', array( 'fontSize' => '15px' ) ),
			'primary-menu-items'     => array( 'primaryNavigation', __( 'Primary Menu Items', 'smokyframe' ), '.main-navigation a', array( 'fontSize' => '15px' ) ),
			'primary-sub-menu-items' => array( 'primaryNavigation', __( 'Primary Sub-Menu Items', 'smokyframe' ), '.main-navigation .sub-menu a', array( 'fontSize' => '14px' ) ),
			'primary-menu-toggle'    => array( 'primaryNavigation', __( 'Primary Mobile Menu Toggle', 'smokyframe' ), '.menu-toggle', array( 'fontSize' => '15px' ) ),
			'buttons'                => array( 'content', __( 'Buttons', 'smokyframe' ), $buttons, array() ),
			'all-headings'           => array( 'content', __( 'All Headings', 'smokyframe' ), 'h1,h2,h3,h4,h5,h6', array( 'marginBottom' => '20px' ) ),
			'h1'                     => array(
				'content',
				__( 'Heading 1 (H1)', 'smokyframe' ),
				'h1',
				array(
					'fontSize'     => '42px',
					'lineHeight'   => '1.2em',
					'marginBottom' => '20px',
				),
			),
			'single-content-title'   => array( 'content', __( 'Single Content Title (H1)', 'smokyframe' ), ':is(.single,.page) .entry-title', array() ),
			'h2'                     => array(
				'content',
				__( 'Heading 2 (H2)', 'smokyframe' ),
				'h2',
				array(
					'fontSize'     => '35px',
					'lineHeight'   => '1.2em',
					'marginBottom' => '20px',
				),
			),
			'archive-content-title'  => array( 'content', __( 'Archive Content Title (H2)', 'smokyframe' ), ':is(.blog,.archive,.search) .entry-title', array() ),
			'h3'                     => array(
				'content',
				__( 'Heading 3 (H3)', 'smokyframe' ),
				'h3',
				array(
					'fontSize'     => '29px',
					'lineHeight'   => '1.2em',
					'marginBottom' => '20px',
				),
			),
			'h4'                     => array(
				'content',
				__( 'Heading 4 (H4)', 'smokyframe' ),
				'h4',
				array(
					'fontSize'     => '24px',
					'marginBottom' => '20px',
				),
			),
			'h5'                     => array(
				'content',
				__( 'Heading 5 (H5)', 'smokyframe' ),
				'h5',
				array(
					'fontSize'     => '20px',
					'marginBottom' => '20px',
				),
			),
			'h6'                     => array( 'content', __( 'Heading 6 (H6)', 'smokyframe' ), 'h6', array( 'marginBottom' => '20px' ) ),
			'top-bar'                => array( 'widgets', __( 'Top Bar', 'smokyframe' ), '.top-bar', array( 'fontSize' => '13px' ) ),
			'widget-titles'          => array(
				'widgets',
				__( 'Widget Titles', 'smokyframe' ),
				'.widget-title,.widget .wp-block-heading',
				array(
					'fontSize'     => '20px',
					'marginBottom' => '30px',
				),
			),
			'footer'                 => array( 'footer', __( 'Footer Bar', 'smokyframe' ), '.site-footer__bottom,.footer-bar', array( 'fontSize' => '15px' ) ),
			'custom'                 => array( 'other', __( 'Custom', 'smokyframe' ), '', array() ),
		);

		return $elements;
	}

	/**
	 * Font stacks that every device has.
	 *
	 * @return array<string, string> Name => CSS value.
	 */
	public static function system_fonts() {
		return array(
			'System Stack'                           => 'system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif',
			'Arial, Helvetica, sans-serif'           => 'Arial, Helvetica, sans-serif',
			'Century Gothic'                         => '"Century Gothic", sans-serif',
			'Comic Sans MS'                          => '"Comic Sans MS", cursive',
			'Courier New'                            => '"Courier New", monospace',
			'Georgia, Times New Roman, Times, serif' => 'Georgia, "Times New Roman", Times, serif',
			'Helvetica'                              => 'Helvetica, Arial, sans-serif',
			'Impact'                                 => 'Impact, sans-serif',
			'Lucida Console'                         => '"Lucida Console", monospace',
			'Lucida Sans Unicode'                    => '"Lucida Sans Unicode", sans-serif',
			'Palatino Linotype'                      => '"Palatino Linotype", serif',
			'Segoe UI, Helvetica Neue, Helvetica, sans-serif' => '"Segoe UI", "Helvetica Neue", Helvetica, sans-serif',
			'Tahoma, Geneva, sans-serif'             => 'Tahoma, Geneva, sans-serif',
			'Trebuchet MS, Helvetica, sans-serif'    => '"Trebuchet MS", Helvetica, sans-serif',
			'Verdana, Geneva, sans-serif'            => 'Verdana, Geneva, sans-serif',
		);
	}

	/**
	 * Font families of the block editor's Font Library and the theme, with their font faces.
	 *
	 * @return array<string, array> Family name => array( css, faces ).
	 */
	public static function library_fonts() {
		$settings = function_exists( 'wp_get_global_settings' ) ? wp_get_global_settings( array( 'typography', 'fontFamilies' ) ) : array();
		$out      = array();

		foreach ( (array) $settings as $origin => $families ) {
			if ( ! is_array( $families ) ) {
				continue;
			}

			foreach ( $families as $family ) {
				if ( ! is_array( $family ) || empty( $family['name'] ) || empty( $family['fontFamily'] ) ) {
					continue;
				}

				$out[ $family['name'] ] = array(
					'css'   => $family['fontFamily'],
					'faces' => isset( $family['fontFace'] ) && is_array( $family['fontFace'] ) ? $family['fontFace'] : array(),
					'slug'  => isset( $family['slug'] ) ? $family['slug'] : '',
				);
			}
		}

		return $out;
	}

	/**
	 * Reads a JSON list from a theme mod.
	 *
	 * @param string $key Theme mod name.
	 * @return array|null Null when never saved.
	 */
	private static function stored( $key ) {
		$value = get_theme_mod( $key, null );

		if ( null === $value ) {
			return null;
		}

		$list = is_string( $value ) ? json_decode( $value, true ) : $value;

		return is_array( $list ) ? $list : array();
	}

	/**
	 * The fonts the site chose.
	 *
	 * @return array<int, array{fontFamily: string}>
	 */
	public static function fonts() {
		$list = self::stored( 'smokyframe_font_manager' );

		return self::clean_fonts( null === $list ? array() : $list );
	}

	/**
	 * Cleans a list of fonts.
	 *
	 * @param array $rows Rows from the Customizer.
	 * @return array
	 */
	public static function clean_fonts( $rows ) {
		$out  = array();
		$seen = array();

		foreach ( (array) $rows as $row ) {
			$name = is_array( $row ) && isset( $row['fontFamily'] ) ? trim( sanitize_text_field( (string) $row['fontFamily'] ) ) : '';

			if ( '' === $name || isset( $seen[ $name ] ) ) {
				continue;
			}

			$seen[ $name ] = true;
			$out[]         = array( 'fontFamily' => $name );
		}

		return $out;
	}

	/**
	 * Fields of a typography row and how to clean each.
	 *
	 * @return array<int, string>
	 */
	private static function row_fields() {
		$fields = array( 'selector', 'customSelector', 'fontFamily', 'fontWeight', 'textTransform', 'textDecoration', 'fontStyle', 'module', 'group' );

		foreach ( array( 'fontSize', 'lineHeight', 'letterSpacing', 'marginBottom' ) as $name ) {
			$fields[] = $name;
			$fields[] = $name . 'Tablet';
			$fields[] = $name . 'Mobile';
			$fields[] = $name . 'Unit';
		}

		return $fields;
	}

	/**
	 * Cleans the typography rows.
	 *
	 * @param array $rows Rows from the Customizer.
	 * @return array
	 */
	public static function clean_rows( $rows ) {
		$out      = array();
		$elements = self::elements();

		foreach ( (array) $rows as $row ) {
			if ( ! is_array( $row ) || empty( $row['selector'] ) || ! isset( $elements[ $row['selector'] ] ) ) {
				continue;
			}

			$clean = array();

			foreach ( self::row_fields() as $field ) {
				if ( isset( $row[ $field ] ) && '' !== $row[ $field ] ) {
					$clean[ $field ] = sanitize_text_field( (string) $row[ $field ] );
				}
			}

			$out[] = $clean;
		}

		return $out;
	}

	/**
	 * The typography rows: the saved ones, or rows made from the options of earlier versions.
	 *
	 * @return array
	 */
	public static function rows() {
		$list = self::stored( 'smokyframe_typography' );

		if ( null !== $list ) {
			return self::clean_rows( $list );
		}

		return self::legacy_rows();
	}

	/**
	 * Font sizes and the menu weight that earlier versions saved, as rows.
	 *
	 * @return array
	 */
	private static function legacy_rows() {
		$rows = array();
		$size = static function ( $key ) {
			return (int) get_theme_mod( 'smokyframe_' . $key, 0 );
		};

		if ( $size( 'font_size_body' ) ) {
			$rows[] = array(
				'selector' => 'body',
				'fontSize' => (string) $size( 'font_size_body' ),
			);
		}

		foreach ( range( 1, 6 ) as $level ) {
			if ( $size( 'font_size_h' . $level ) || $size( 'font_size_h' . $level . '_m' ) ) {
				$row = array( 'selector' => 'h' . $level );

				if ( $size( 'font_size_h' . $level ) ) {
					$row['fontSize'] = (string) $size( 'font_size_h' . $level );
				}

				if ( $size( 'font_size_h' . $level . '_m' ) ) {
					$row['fontSizeMobile'] = (string) $size( 'font_size_h' . $level . '_m' );
				}

				$rows[] = $row;
			}
		}

		$weight = (string) get_theme_mod( 'smokyframe_font_weight_menu', '' );

		if ( $size( 'font_size_menu' ) || '' !== $weight ) {
			$row = array( 'selector' => 'primary-menu-items' );

			if ( $size( 'font_size_menu' ) ) {
				$row['fontSize'] = (string) $size( 'font_size_menu' );
			}

			if ( '' !== $weight ) {
				$row['fontWeight'] = $weight;
			}

			$rows[] = $row;
		}

		return $rows;
	}

	/**
	 * CSS value of a font name.
	 *
	 * @param string $name Name from the Font Manager.
	 * @return string Empty for the inherited font.
	 */
	public static function family_css( $name ) {
		if ( '' === $name || 'inherit' === $name ) {
			return '';
		}

		$system = self::system_fonts();

		if ( isset( $system[ $name ] ) ) {
			return $system[ $name ];
		}

		$library = self::library_fonts();

		if ( isset( $library[ $name ] ) ) {
			return $library[ $name ]['css'];
		}

		if ( false !== strpos( $name, ',' ) ) {
			return $name;
		}

		return '"' . str_replace( '"', '', $name ) . '", sans-serif';
	}

	/**
	 * Adds a unit to a number. A value that already has a unit is kept.
	 *
	 * @param string $value Value.
	 * @param string $unit  Unit.
	 * @return string
	 */
	private static function with_unit( $value, $unit ) {
		if ( '' === $value ) {
			return '';
		}

		if ( preg_match( '/^-?\d*\.?\d+$/', $value ) ) {
			return $value . $unit;
		}

		return preg_match( '/^-?\d*\.?\d+(px|em|rem|%|vw|vh|ch|ex)$/', $value ) ? $value : '';
	}

	/**
	 * Declarations of a row for one screen size.
	 *
	 * @param array  $row    Row.
	 * @param string $device '', 'Tablet' or 'Mobile'.
	 * @return string
	 */
	private static function declarations( $row, $device ) {
		$units = array(
			'fontSize'      => 'px',
			'lineHeight'    => '',
			'letterSpacing' => 'em',
			'marginBottom'  => 'px',
		);
		$props = array(
			'fontSize'      => 'font-size',
			'lineHeight'    => 'line-height',
			'letterSpacing' => 'letter-spacing',
		);
		$css   = '';

		if ( '' === $device ) {
			if ( ! empty( $row['fontFamily'] ) && self::family_css( $row['fontFamily'] ) ) {
				$css .= 'font-family:' . self::family_css( $row['fontFamily'] ) . ';';
			}

			$text = array(
				'fontWeight'     => array( 'font-weight', '/^(normal|bold|bolder|lighter|inherit|initial|[1-9]00)$/' ),
				'textTransform'  => array( 'text-transform', '/^(none|capitalize|uppercase|lowercase|inherit|initial)$/' ),
				'textDecoration' => array( 'text-decoration', '/^(none|underline|overline|line-through|inherit|initial)$/' ),
				'fontStyle'      => array( 'font-style', '/^(normal|italic|oblique|inherit|initial)$/' ),
			);

			foreach ( $text as $key => $def ) {
				if ( ! empty( $row[ $key ] ) && preg_match( $def[1], $row[ $key ] ) ) {
					$css .= $def[0] . ':' . $row[ $key ] . ';';
				}
			}
		}

		foreach ( $props as $key => $prop ) {
			$unit  = ! empty( $row[ $key . 'Unit' ] ) ? ( 'none' === $row[ $key . 'Unit' ] ? '' : $row[ $key . 'Unit' ] ) : $units[ $key ];
			$value = isset( $row[ $key . $device ] ) ? self::with_unit( $row[ $key . $device ], $unit ) : '';

			if ( '' !== $value ) {
				$css .= $prop . ':' . $value . ';';
			}
		}

		return $css;
	}

	/**
	 * The bottom margin of a row. The Body row sets it on paragraphs.
	 *
	 * @param array  $row    Row.
	 * @param string $device Screen size.
	 * @return string
	 */
	private static function margin( $row, $device ) {
		$unit  = ! empty( $row['marginBottomUnit'] ) ? $row['marginBottomUnit'] : 'px';
		$value = isset( $row[ 'marginBottom' . $device ] ) ? self::with_unit( $row[ 'marginBottom' . $device ], 'none' === $unit ? '' : $unit ) : '';

		return '' === $value ? '' : 'margin-bottom:' . $value . ';';
	}

	/**
	 * CSS of every row.
	 *
	 * @return string
	 */
	public static function css() {
		$elements = self::elements();
		$sizes    = array(
			''       => '',
			'Tablet' => '@media(max-width:1024px){%s}',
			'Mobile' => '@media(max-width:767px){%s}',
		);
		$out      = array(
			''       => '',
			'Tablet' => '',
			'Mobile' => '',
		);

		foreach ( self::rows() as $row ) {
			$element  = $elements[ $row['selector'] ];
			$selector = 'custom' === $row['selector'] ? self::clean_selector( isset( $row['customSelector'] ) ? $row['customSelector'] : '' ) : $element[2];

			if ( '' === $selector ) {
				continue;
			}

			foreach ( array_keys( $sizes ) as $device ) {
				$rule = self::declarations( $row, $device );
				$mar  = self::margin( $row, $device );

				if ( 'body' === $row['selector'] ) {
					if ( '' !== $rule ) {
						$out[ $device ] .= self::prefix( $selector ) . '{' . $rule . '}';
					}

					if ( '' !== $mar ) {
						$out[ $device ] .= self::prefix( 'p' ) . '{' . $mar . '}';
					}

					continue;
				}

				if ( '' !== $rule . $mar ) {
					$out[ $device ] .= self::prefix( $selector ) . '{' . $rule . $mar . '}';
				}
			}
		}

		$css = $out[''];

		foreach ( array( 'Tablet', 'Mobile' ) as $device ) {
			if ( '' !== $out[ $device ] ) {
				$css .= sprintf( $sizes[ $device ], $out[ $device ] );
			}
		}

		return $css;
	}

	/**
	 * Keeps a custom selector safe to print inside a style tag.
	 *
	 * @param string $selector Selector typed by the user.
	 * @return string
	 */
	private static function clean_selector( $selector ) {
		$selector = trim( wp_strip_all_tags( (string) $selector ) );

		return preg_match( '/^[\w\s.#,>+~*:()\[\]="\'^$|-]+$/', $selector ) ? $selector : '';
	}

	/**
	 * Gives every selector in a list the weight to beat the styles WordPress prints.
	 *
	 * @param string $selector Selector list.
	 * @return string
	 */
	private static function prefix( $selector ) {
		$parts = array();
		$depth = 0;
		$cur   = '';

		foreach ( str_split( $selector ) as $char ) {
			if ( '(' === $char || '[' === $char ) {
				++$depth;
			} elseif ( ')' === $char || ']' === $char ) {
				--$depth;
			}

			if ( ',' === $char && 0 === $depth ) {
				$parts[] = trim( $cur );
				$cur     = '';
				continue;
			}

			$cur .= $char;
		}

		$parts[] = trim( $cur );

		foreach ( $parts as $i => $part ) {
			$parts[ $i ] = ':root ' . $part;
		}

		return implode( ',', $parts );
	}

	/**
	 * Prints the @font-face rules of Font Library fonts the site uses.
	 */
	public function print_font_faces() {
		if ( ! function_exists( 'wp_print_font_faces' ) ) {
			return;
		}

		$library = self::library_fonts();
		$used    = array();

		foreach ( self::fonts() as $font ) {
			$used[ $font['fontFamily'] ] = true;
		}

		foreach ( self::rows() as $row ) {
			if ( ! empty( $row['fontFamily'] ) ) {
				$used[ $row['fontFamily'] ] = true;
			}
		}

		$fonts = array();

		foreach ( array_keys( $used ) as $name ) {
			if ( empty( $library[ $name ]['faces'] ) ) {
				continue;
			}

			$faces = array();

			foreach ( $library[ $name ]['faces'] as $face ) {
				$clean = array();

				foreach ( (array) $face as $prop => $value ) {
					$clean[ strtolower( preg_replace( '/([a-z])([A-Z])/', '$1-$2', $prop ) ) ] = $value;
				}

				if ( empty( $clean['font-family'] ) ) {
					$clean['font-family'] = $name;
				}

				$faces[] = $clean;
			}

			$fonts[ $name ] = $faces;
		}

		if ( $fonts ) {
			wp_print_font_faces( $fonts );
		}
	}
}
