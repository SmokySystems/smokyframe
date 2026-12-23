<?php
/**
 * Front-end assets: one inline stylesheet, one tiny inline script.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Prints the theme CSS inline (no render-blocking request) and only the
 * components the current page needs.
 */
class SmokyFrame_Assets {

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	/**
	 * CSS components for the current request, as slug => absolute file path.
	 *
	 * @return array<string, string>
	 */
	public static function components() {
		$dir  = get_template_directory() . '/assets/css/dist/';
		$list = array(
			'base'       => $dir . 'base.css',
			'layout'     => $dir . 'layout.css',
			'header'     => $dir . 'header.css',
			'navigation' => $dir . 'navigation.css',
			'content'    => $dir . 'content.css',
			'footer'     => $dir . 'footer.css',
		);

		$list['sidebar'] = $dir . 'sidebar.css';

		if ( is_singular() && ( comments_open() || get_comments_number() ) ) {
			$list['comments'] = $dir . 'comments.css';
		}

		/**
		 * Filters the CSS components printed inline on this request.
		 *
		 * @param array $list Absolute file paths keyed by component slug.
		 */
		return apply_filters( 'smokyframe_css_components', $list );
	}

	/**
	 * Registers the inline style and scripts.
	 */
	public function enqueue() {
		// A handle without a source prints only its inline CSS, so there is no extra request.
		wp_register_style( 'smokyframe', false, array(), SMOKYFRAME_VERSION );
		wp_enqueue_style( 'smokyframe' );
		$css = $this->css();

		/**
		 * Lets an add-on print the theme CSS itself, for example from a file.
		 * Return true after enqueuing it to skip the inline CSS.
		 *
		 * @param bool   $handled Whether the CSS was printed already.
		 * @param string $css     The CSS.
		 */
		if ( ! apply_filters( 'smokyframe_print_css', false, $css ) ) {
			wp_add_inline_style( 'smokyframe', $css );
		}

		// Marks the page as script-enabled before first paint, so the mobile menu never flashes.
		wp_register_script( 'smokyframe-js-flag', false, array(), SMOKYFRAME_VERSION, array( 'in_footer' => false ) );
		wp_enqueue_script( 'smokyframe-js-flag' );
		wp_add_inline_script( 'smokyframe-js-flag', "document.documentElement.classList.add('st-js');" );

		if ( 'classic' === SmokyFrame_Options::get( 'header_source' ) && has_nav_menu( 'primary' ) ) {
			$js = $this->read_file( get_template_directory() . '/assets/js/navigation.js' );

			wp_register_script( 'smokyframe-navigation', false, array(), SMOKYFRAME_VERSION, array( 'in_footer' => true ) );
			wp_enqueue_script( 'smokyframe-navigation' );
			wp_add_inline_script( 'smokyframe-navigation', $js );
		}

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}

	/**
	 * CSS for the size and color options. Only options that were changed print anything.
	 * :root raises the weight above the theme.json styles, which WordPress prints later.
	 *
	 * @return string
	 */
	private function option_css() {
		$css = '';
		$px  = static function ( $key ) {
			return max( 0, (int) SmokyFrame_Options::get( $key ) );
		};
		$hex = static function ( $key ) {
			$value = sanitize_hex_color( (string) SmokyFrame_Options::get( $key ) );

			return $value ? $value : '';
		};

		$bar = '';

		if ( $hex( 'title_bar_bg' ) ) {
			$bar .= 'background-color:' . $hex( 'title_bar_bg' ) . ';';
		}

		if ( $hex( 'title_bar_color' ) ) {
			$bar .= 'color:' . $hex( 'title_bar_color' ) . ';';
		}

		$bar_image = esc_url_raw( (string) SmokyFrame_Options::get( 'title_bar_image' ) );

		if ( $bar_image ) {
			$bar .= 'background-image:url(' . esc_url( $bar_image ) . ');';
		}

		if ( 48 !== $px( 'title_bar_padding' ) ) {
			$bar .= '--st-title-pad:' . $px( 'title_bar_padding' ) . 'px;';
		}

		if ( '' !== $bar ) {
			$css .= '.st-title-bar{' . $bar . '}';

			if ( $hex( 'title_bar_color' ) ) {
				$css .= '.st-title-bar a{color:inherit}';
			}
		}

		if ( $px( 'logo_width' ) ) {
			$css .= '.custom-logo{width:' . $px( 'logo_width' ) . 'px;height:auto;max-height:none}';
		}

		$header = '';

		foreach ( array( 'top', 'bottom' ) as $side ) {
			if ( 16 !== $px( 'header_padding_' . $side ) ) {
				$header .= 'padding-' . $side . ':' . $px( 'header_padding_' . $side ) . 'px;';
			}
		}

		foreach ( array( 'left', 'right' ) as $side ) {
			if ( $px( 'header_padding_' . $side ) ) {
				$header .= 'padding-' . $side . ':' . $px( 'header_padding_' . $side ) . 'px;';
			}
		}

		if ( '' !== $header ) {
			$css .= '.site-header__inner{' . $header . '}';
		}

		if ( $px( 'menu_padding' ) ) {
			$css .= '.main-navigation a{padding-inline:' . $px( 'menu_padding' ) . 'px}';
		}

		$header_image = get_header_image();

		if ( $header_image ) {
			$css .= '.site-header{background-image:url(' . esc_url( $header_image ) . ');background-size:cover;background-position:center;background-repeat:no-repeat}';
		}

		return $css . SmokyFrame_Color_Fields::css() . SmokyFrame_Typography::css();
	}

	/**
	 * Screen width in pixels where the menu switches to the mobile button.
	 *
	 * @return int
	 */
	public static function menu_breakpoint() {
		/**
		 * Filters the width where the menu switches to the mobile button.
		 *
		 * @param int $width Width in pixels. Default 768.
		 */
		return max( 320, min( 2000, (int) apply_filters( 'smokyframe_mobile_breakpoint', (int) SmokyFrame_Options::get( 'nav_drop_point' ) ) ) );
	}

	/**
	 * The CSS for the current page. Only the part that is the same for every page with
	 * these components comes from the cache.
	 *
	 * @return string
	 */
	private function css() {
		$components = self::components();
		$breakpoint = self::menu_breakpoint();

		if ( ! SmokyFrame_Options::get( 'dynamic_css_cache' ) || is_customize_preview() ) {
			$css = $this->build_css( $components, $breakpoint );
		} else {
			$key = 'smokyframe_css_' . md5( SMOKYFRAME_VERSION . wp_json_encode( array( get_theme_mods(), $components, $breakpoint ) ) . get_stylesheet() . get_header_image() . get_locale() );
			$css = get_transient( $key );

			if ( ! is_string( $css ) ) {
				$css = $this->build_css( $components, $breakpoint );
				set_transient( $key, $css, WEEK_IN_SECONDS );
			}
		}

		/**
		 * Filters the combined inline theme CSS. Runs on every request and is never
		 * cached, so a callback can add rules for the current page only.
		 *
		 * @param string $css CSS.
		 */
		return apply_filters( 'smokyframe_inline_css', $css );
	}

	/**
	 * Builds the part of the stylesheet that depends on the settings only.
	 *
	 * @param array<string, string> $components CSS files keyed by component slug.
	 * @param int                   $breakpoint Width where the menu switches to the mobile button.
	 * @return string
	 */
	private function build_css( $components, $breakpoint ) {
		$width = max( 700, (int) SmokyFrame_Options::get( 'container_width' ) );
		$css   = ':root{--st-container:' . $width . 'px;--st-wide:' . ( $width + 200 ) . 'px;--st-side-w:' . min( 420, max( 180, (int) SmokyFrame_Options::get( 'side_header_width' ) ) ) . 'px}';

		// A sidebar width in pixels replaces the proportions of the layout.
		$sidebar = (int) SmokyFrame_Options::get( 'sidebar_width' );

		if ( $sidebar >= 200 ) {
			$sidebar = min( 500, $sidebar ) . 'px';
			$css    .= '@media(min-width:900px){.st-layout-right-sidebar{--st-cols:minmax(0,1fr) ' . $sidebar . '}.st-layout-left-sidebar{--st-cols:' . $sidebar . ' minmax(0,1fr)}.st-layout-both-sidebars{--st-cols:' . $sidebar . ' minmax(0,1fr) ' . $sidebar . '}.st-layout-both-left{--st-cols:' . $sidebar . ' ' . $sidebar . ' minmax(0,1fr)}.st-layout-both-right{--st-cols:minmax(0,1fr) ' . $sidebar . ' ' . $sidebar . '}}';
		}

		foreach ( $components as $slug => $path ) {
			$part = $this->read_file( $path );

			// The width where the menu switches between the mobile button and the full menu.
			if ( in_array( $slug, array( 'navigation', 'extras' ), true ) && 768 !== $breakpoint ) {
				$part = str_replace( array( '(min-width:768px)', '(max-width:767.98px)' ), array( '(min-width:' . $breakpoint . 'px)', '(max-width:' . ( $breakpoint - 0.02 ) . 'px)' ), $part );
			}

			$css .= $part;
		}

		// Beats the link style WordPress prints from theme.json, which comes later.
		$plain = 'body a:not(.wp-element-button)';
		$under = (string) SmokyFrame_Options::get( 'underline_links' );

		if ( 'never' === $under || 'hover' === $under ) {
			$css .= $plain . '{text-decoration:none}';
		}

		if ( 'hover' === $under ) {
			$css .= $plain . ':is(:hover,:focus){text-decoration:underline}';
		} elseif ( 'not-hover' === $under ) {
			$css .= $plain . ':is(:hover,:focus){text-decoration:none}';
		}

		return $css . $this->option_css();
	}

	/**
	 * Reads a file that ships with the theme.
	 *
	 * @param string $path Absolute path.
	 * @return string File contents, or an empty string when unreadable.
	 */
	private function read_file( $path ) {
		if ( ! is_readable( $path ) ) {
			return '';
		}

		// Local theme file, not a remote URL.
		$contents = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		return false === $contents ? '' : $contents;
	}
}
