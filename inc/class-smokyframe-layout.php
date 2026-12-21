<?php
/**
 * Layout resolution, body classes and the per-page settings meta box.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Decides the sidebar layout of each request and stores per-page overrides.
 */
class SmokyFrame_Layout {

	const META_LAYOUT      = '_smokyframe_layout';
	const META_HIDE_TITLE  = '_smokyframe_hide_title';
	const META_TRANSPARENT = '_smokyframe_transparent_header';

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_filter( 'body_class', array( $this, 'body_class' ) );
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post', array( $this, 'save_meta_box' ) );
		add_action( 'init', array( $this, 'register_meta' ) );
	}

	/**
	 * Page-level and legacy values mapped to the sidebar layout names.
	 *
	 * @param string $value Stored value.
	 * @return string Layout name, or an empty string when unknown.
	 */
	public static function normalize( $value ) {
		$legacy = array(
			'right' => 'right-sidebar',
			'left'  => 'left-sidebar',
			'none'  => 'no-sidebar',
		);

		if ( isset( $legacy[ $value ] ) ) {
			return $legacy[ $value ];
		}

		return array_key_exists( $value, SmokyFrame_Layout_Fields::sidebar_choices() ) ? $value : '';
	}

	/**
	 * The layout chosen for the current request, before empty sidebars are dropped.
	 *
	 * @return string
	 */
	public static function chosen_layout() {
		/**
		 * Filters the sidebar layout of this request. An empty value keeps the theme's choice.
		 *
		 * @param string $layout Layout name or empty.
		 */
		$forced = self::normalize( (string) apply_filters( 'smokyframe_forced_layout', '' ) );

		if ( '' !== $forced ) {
			return $forced;
		}

		if ( is_page_template( array( 'page-templates/full-width.php', 'page-templates/blank-canvas.php' ) ) || is_404() ) {
			return 'no-sidebar';
		}

		if ( is_singular() ) {
			$override = self::normalize( (string) get_post_meta( get_queried_object_id(), self::META_LAYOUT, true ) );

			if ( '' !== $override ) {
				return $override;
			}
		}

		if ( is_singular( 'post' ) ) {
			$key = 'single_layout_setting';
		} elseif ( is_singular() ) {
			$key = 'layout_setting';
		} elseif ( is_home() || is_archive() || is_search() ) {
			$key = 'blog_layout_setting';
		} else {
			$key = 'layout_setting';
		}

		$layout = self::normalize( (string) SmokyFrame_Options::get( $key ) );

		return '' === $layout ? 'right-sidebar' : $layout;
	}

	/**
	 * Sidebar layout for the current request, after sidebars without widgets are dropped.
	 *
	 * @return string One of the six layout names.
	 */
	public static function get_layout() {
		static $cache = array();

		$layout = self::chosen_layout();
		$nav    = (string) SmokyFrame_Options::get( 'nav_position_setting' );
		$right  = is_active_sidebar( 'sidebar-1' ) || 'nav-right-sidebar' === $nav;
		$left   = is_active_sidebar( 'sidebar-2' ) || 'nav-left-sidebar' === $nav;

		$key = $layout . (int) $right . (int) $left;

		if ( isset( $cache[ $key ] ) ) {
			return $cache[ $key ];
		}

		// A layout that needs a sidebar falls back to what is available.
		$wants_left  = in_array( $layout, array( 'left-sidebar', 'both-sidebars', 'both-left', 'both-right' ), true );
		$wants_right = in_array( $layout, array( 'right-sidebar', 'both-sidebars', 'both-left', 'both-right' ), true );
		$has_left    = $wants_left && $left;
		$has_right   = $wants_right && $right;

		// A navigation placed in a sidebar needs that sidebar.
		if ( 'nav-left-sidebar' === $nav && 'no-sidebar' === $layout ) {
			$has_left = true;
		}

		if ( 'nav-right-sidebar' === $nav && 'no-sidebar' === $layout ) {
			$has_right = true;
		}

		if ( $has_left && $has_right ) {
			$result = $layout;
		} elseif ( $has_left ) {
			$result = 'left-sidebar';
		} elseif ( $has_right ) {
			$result = 'right-sidebar';
		} else {
			$result = 'no-sidebar';
		}

		$cache[ $key ] = $result;

		return $result;
	}

	/**
	 * Sidebars to print for the current layout, as widget area ID => side.
	 *
	 * @return array<string, string>
	 */
	public static function sidebars() {
		switch ( self::get_layout() ) {
			case 'left-sidebar':
				return array( 'sidebar-2' => 'left' );
			case 'right-sidebar':
				return array( 'sidebar-1' => 'right' );
			case 'no-sidebar':
				return array();
			default:
				return array(
					'sidebar-2' => 'left',
					'sidebar-1' => 'right',
				);
		}
	}

	/**
	 * Whether the page title is hidden visually for this post.
	 *
	 * @return bool
	 */
	public static function is_title_hidden() {
		return is_singular() && (bool) get_post_meta( get_queried_object_id(), self::META_HIDE_TITLE, true );
	}

	/**
	 * Whether the content of the current page has an h1 of its own.
	 *
	 * @return bool
	 */
	public static function content_has_h1() {
		if ( ! is_singular() ) {
			return false;
		}

		return false !== stripos( (string) get_post_field( 'post_content', get_queried_object_id() ), '<h1' );
	}

	/**
	 * Adds layout classes to the body.
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public function body_class( $classes ) {
		$layout    = self::get_layout();
		$classes[] = 'st-layout-' . $layout;
		$classes[] = $layout;
		$classes[] = SmokyFrame_Options::get( 'content_layout_setting' );
		$classes[] = 'st-align-' . ( 'boxes' === SmokyFrame_Options::get( 'container_alignment' ) ? 'boxes' : 'text' );
		$classes[] = SmokyFrame_Options::get( 'nav_position_setting' );
		$classes[] = 'header-align-' . SmokyFrame_Options::get( 'header_alignment_setting' );
		$classes[] = 'nav-align-' . SmokyFrame_Options::get( 'nav_alignment_setting' );
		$classes[] = 'st-cols-' . min( 3, max( 1, (int) SmokyFrame_Options::get( 'blog_columns' ) ) );

		if ( SmokyFrame_Options::get( 'header_vertical' ) ) {
			$classes[] = 'st-header-side';
		}

		if ( SmokyFrame_Options::get( 'header_sticky' ) ) {
			$classes[] = 'st-sticky-header';
		}

		if ( self::is_title_hidden() ) {
			$classes[] = 'st-title-hidden';
		}

		if ( is_singular() && get_post_meta( get_queried_object_id(), self::META_TRANSPARENT, true ) ) {
			$classes[] = 'st-transparent-header';
		}

		return $classes;
	}

	/**
	 * Exposes the per-page settings to the REST API so the block editor and
	 * tools can read and write them.
	 */
	public function register_meta() {
		$args = array(
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => static function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		);

		foreach ( array( 'post', 'page' ) as $post_type ) {
			register_post_meta(
				$post_type,
				self::META_LAYOUT,
				array_merge(
					$args,
					array(
						'type'              => 'string',
						'sanitize_callback' => static function ( $value ) {
							return self::normalize( (string) $value );
						},
					)
				)
			);

			foreach ( array( self::META_HIDE_TITLE, self::META_TRANSPARENT ) as $key ) {
				register_post_meta( $post_type, $key, array_merge( $args, array( 'type' => 'boolean' ) ) );
			}
		}
	}

	/**
	 * Registers the meta box for posts and pages.
	 */
	public function add_meta_box() {
		foreach ( array( 'post', 'page' ) as $post_type ) {
			add_meta_box(
				'smokyframe_settings',
				esc_html__( 'SmokyFrame settings', 'smokyframe' ),
				array( $this, 'render_meta_box' ),
				$post_type,
				'side'
			);
		}
	}

	/**
	 * Renders the meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public function render_meta_box( $post ) {
		$layout      = self::normalize( (string) get_post_meta( $post->ID, self::META_LAYOUT, true ) );
		$hide_title  = (bool) get_post_meta( $post->ID, self::META_HIDE_TITLE, true );
		$transparent = (bool) get_post_meta( $post->ID, self::META_TRANSPARENT, true );
		$choices     = array(
			'' => esc_html__( 'Default', 'smokyframe' ),
		) + SmokyFrame_Layout_Fields::sidebar_choices();

		wp_nonce_field( 'smokyframe_save_settings', 'smokyframe_settings_nonce' );
		?>
		<p>
			<label for="smokyframe-layout"><strong><?php esc_html_e( 'Layout', 'smokyframe' ); ?></strong></label><br>
			<select id="smokyframe-layout" name="smokyframe_layout" class="widefat">
				<?php foreach ( $choices as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $layout, $value ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<p>
			<label>
				<input type="checkbox" name="smokyframe_hide_title" value="1" <?php checked( $hide_title ); ?>>
				<?php esc_html_e( 'Hide the title (screen readers still read it)', 'smokyframe' ); ?>
			</label>
		</p>
		<p>
			<label>
				<input type="checkbox" name="smokyframe_transparent_header" value="1" <?php checked( $transparent ); ?>>
				<?php esc_html_e( 'Transparent header over the content', 'smokyframe' ); ?>
			</label>
		</p>
		<?php
	}

	/**
	 * Saves the meta box.
	 *
	 * @param int $post_id Post ID.
	 */
	public function save_meta_box( $post_id ) {
		if ( ! isset( $_POST['smokyframe_settings_nonce'] ) ) {
			return;
		}

		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['smokyframe_settings_nonce'] ) ), 'smokyframe_save_settings' ) ) {
			return;
		}

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$layout = isset( $_POST['smokyframe_layout'] ) ? sanitize_key( wp_unslash( $_POST['smokyframe_layout'] ) ) : '';

		if ( '' !== self::normalize( $layout ) ) {
			update_post_meta( $post_id, self::META_LAYOUT, self::normalize( $layout ) );
		} else {
			delete_post_meta( $post_id, self::META_LAYOUT );
		}

		foreach ( array(
			'smokyframe_hide_title'         => self::META_HIDE_TITLE,
			'smokyframe_transparent_header' => self::META_TRANSPARENT,
		) as $field => $meta_key ) {
			if ( ! empty( $_POST[ $field ] ) ) {
				update_post_meta( $post_id, $meta_key, 1 );
			} else {
				delete_post_meta( $post_id, $meta_key );
			}
		}
	}
}
