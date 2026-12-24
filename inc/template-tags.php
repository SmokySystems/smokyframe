<?php
/**
 * Template tags used by the theme templates.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'smokyframe_show_meta' ) ) {
	/**
	 * Whether a part of the post meta is shown, in a list or on a single post.
	 *
	 * @param string $item date, author, categories, tags or comments.
	 * @return bool
	 */
	function smokyframe_show_meta( $item ) {
		$context = is_singular() ? 'single' : 'archive';

		if ( 'tags' === $item ) {
			$show = 'single' === $context;
		} elseif ( 'comments' === $item ) {
			$show = false;
		} else {
			$show = (bool) SmokyFrame_Options::get( 'show_' . $item );
		}

		/**
		 * Filters whether a part of the post meta is shown.
		 *
		 * @param bool   $show    Whether to show it.
		 * @param string $item    date, author, categories, tags or comments.
		 * @param string $context archive or single.
		 */
		return (bool) apply_filters( 'smokyframe_show_meta', $show, $item, $context );
	}
}

if ( ! function_exists( 'smokyframe_entry_meta' ) ) {
	/**
	 * Prints the date, author, categories and comment count of the current post.
	 */
	function smokyframe_entry_meta() {
		if ( smokyframe_template( 'post-meta' ) ) {
			return;
		}

		if ( 'post' !== get_post_type() ) {
			return;
		}

		$items = array();

		if ( smokyframe_show_meta( 'date' ) ) {
			$items[] = sprintf(
				'<span class="posted-on"><time class="entry-date published" datetime="%1$s">%2$s</time></span>',
				esc_attr( get_the_date( DATE_W3C ) ),
				esc_html( get_the_date() )
			);
		}

		if ( smokyframe_show_meta( 'author' ) ) {
			$items[] = sprintf(
				'<span class="byline">%1$s <a class="url fn n" href="%2$s">%3$s</a></span>',
				esc_html_x( 'By', 'post author', 'smokyframe' ),
				esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ),
				esc_html( get_the_author() )
			);
		}

		if ( smokyframe_show_meta( 'categories' ) && has_category() ) {
			$items[] = '<span class="cat-links">' . get_the_category_list( ', ' ) . '</span>';
		}

		if ( smokyframe_show_meta( 'comments' ) && ( comments_open() || get_comments_number() ) ) {
			$items[] = '<span class="comments-link"><a href="' . esc_url( get_comments_link() ) . '">' . esc_html( get_comments_number_text() ) . '</a></span>';
		}

		/**
		 * Filters the meta items (each one is a safe HTML string) printed under a post title.
		 *
		 * @param string[] $items Meta items.
		 */
		$items = apply_filters( 'smokyframe_entry_meta_items', $items );

		if ( empty( $items ) ) {
			return;
		}

		echo '<div class="entry-meta">' . wp_kses_post( implode( '', $items ) ) . '</div>';
	}
}

if ( ! function_exists( 'smokyframe_entry_tags' ) ) {
	/**
	 * Prints the tags of the current post when they are shown.
	 */
	function smokyframe_entry_tags() {
		if ( 'post' === get_post_type() && has_tag() && smokyframe_show_meta( 'tags' ) ) {
			echo '<footer class="entry-footer">';
			the_tags( '<div class="tags-links">', ', ', '</div>' );
			echo '</footer>';
		}
	}
}

if ( ! function_exists( 'smokyframe_thumbnail' ) ) {
	/**
	 * Prints the featured image of the current post.
	 *
	 * @param string $context archive, single or page.
	 */
	function smokyframe_thumbnail( $context ) {
		if ( ! has_post_thumbnail() ) {
			return;
		}

		/**
		 * Filters whether the featured image is printed here.
		 *
		 * @param bool   $show    Whether to print it. Pages show none by default.
		 * @param string $context archive, single or page.
		 */
		if ( ! apply_filters( 'smokyframe_show_thumbnail', 'page' !== $context, $context ) ) {
			return;
		}

		/**
		 * Filters the size of the featured image.
		 *
		 * @param string|int[] $size    Image size name or width and height.
		 * @param string       $context archive, single or page.
		 */
		$size = apply_filters( 'smokyframe_thumbnail_size', 'large', $context );

		if ( 'archive' === $context ) {
			echo '<a class="post-thumbnail" href="' . esc_url( get_permalink() ) . '" aria-hidden="true" tabindex="-1">';
			the_post_thumbnail( $size );
			echo '</a>';
			return;
		}

		echo '<div class="post-thumbnail">';
		the_post_thumbnail( $size );
		echo '</div>';
	}
}

if ( ! function_exists( 'smokyframe_header_title_h1' ) ) {
	/**
	 * Makes the site title block of the block header an h1.
	 *
	 * @param array<string, mixed> $parsed_block Block being rendered.
	 * @return array<string, mixed>
	 */
	function smokyframe_header_title_h1( $parsed_block ) {
		if ( 'core/site-title' === $parsed_block['blockName'] && empty( $parsed_block['attrs']['level'] ) ) {
			$parsed_block['attrs']['level'] = 1;
		}

		return $parsed_block;
	}
}

if ( ! function_exists( 'smokyframe_title_tag' ) ) {
	/**
	 * HTML tag for the main entry title.
	 *
	 * A page has one h1. When the page hides its title and its content brings its own h1, the hidden
	 * title is not a heading; when there is no other h1 it stays one, so screen readers still get it.
	 *
	 * @return string h1 or p.
	 */
	function smokyframe_title_tag() {
		$tag = ( SmokyFrame_Layout::is_title_hidden() && SmokyFrame_Layout::content_has_h1() ) ? 'p' : 'h1';

		/**
		 * Filters the tag of the main entry title.
		 *
		 * @param string $tag h1 or p.
		 */
		$tag = apply_filters( 'smokyframe_title_tag', $tag );

		return 'p' === $tag ? 'p' : 'h1';
	}
}

if ( ! function_exists( 'smokyframe_title_class' ) ) {
	/**
	 * CSS class for the main entry title: visually hidden when the page asks for it.
	 *
	 * @return string
	 */
	function smokyframe_title_class() {
		return SmokyFrame_Layout::is_title_hidden() ? 'entry-title screen-reader-text' : 'entry-title';
	}
}

if ( ! function_exists( 'smokyframe_footer_copyright' ) ) {
	/**
	 * Copyright text with its placeholders replaced.
	 *
	 * @return string Safe HTML.
	 */
	function smokyframe_footer_copyright() {
		$text = (string) SmokyFrame_Options::get( 'footer_copyright' );
		$text = str_replace(
			array( '%current_year%', '%copy%', '%site_title%' ),
			array( gmdate( 'Y' ), '&copy;', esc_html( get_bloginfo( 'name' ) ) ),
			$text
		);

		return do_shortcode( wp_kses_post( $text ) );
	}
}

if ( ! function_exists( 'smokyframe_footer_columns' ) ) {
	/**
	 * Footer widget areas that are both inside the column count and in use.
	 *
	 * @return string[] Sidebar IDs.
	 */
	function smokyframe_footer_columns() {
		$count  = min( 5, max( 0, (int) SmokyFrame_Options::get( 'footer_widget_setting' ) ) );
		$active = array();

		for ( $i = 1; $i <= $count; $i++ ) {
			if ( is_active_sidebar( 'footer-' . $i ) ) {
				$active[] = 'footer-' . $i;
			}
		}

		return $active;
	}
}

if ( ! function_exists( 'smokyframe_title_in_bar' ) ) {
	/**
	 * Whether the main title of this request is printed in the page title bar instead of in the content.
	 *
	 * @return bool
	 */
	function smokyframe_title_in_bar() {
		return SmokyFrame_Features::title_in_bar();
	}
}

if ( ! function_exists( 'smokyframe_show_page_header' ) ) {
	/**
	 * Whether lists (blog, archives, search results) print their own title and description.
	 *
	 * @return bool
	 */
	function smokyframe_show_page_header() {
		/**
		 * Filters whether the title above a list is printed. Return false when something else shows it.
		 *
		 * @param bool $show Whether to print it.
		 */
		return (bool) apply_filters( 'smokyframe_show_page_header', true );
	}
}

if ( ! function_exists( 'smokyframe_breadcrumbs' ) ) {
	/**
	 * A simple breadcrumb trail for the current request.
	 *
	 * @return string Safe HTML. Empty when there is nothing to show.
	 */
	function smokyframe_breadcrumbs() {
		if ( is_front_page() ) {
			return '';
		}

		$trail = array( array( __( 'Home', 'smokyframe' ), home_url( '/' ) ) );

		if ( is_singular() ) {
			$post = get_queried_object();

			if ( $post instanceof WP_Post ) {
				if ( 'post' === $post->post_type ) {
					$blog = (int) get_option( 'page_for_posts' );

					if ( $blog ) {
						$trail[] = array( get_the_title( $blog ), get_permalink( $blog ) );
					}

					$cats = get_the_category( $post->ID );

					if ( ! empty( $cats ) ) {
						$trail[] = array( $cats[0]->name, get_category_link( $cats[0]->term_id ) );
					}
				} else {
					foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor ) {
						$trail[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
					}
				}

				$trail[] = array( get_the_title( $post ), '' );
			}
		} elseif ( is_search() ) {
			/* translators: %s: search query. */
			$trail[] = array( sprintf( __( 'Search results for: %s', 'smokyframe' ), get_search_query() ), '' );
		} elseif ( is_archive() ) {
			$trail[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
		} elseif ( is_home() ) {
			$trail[] = array( single_post_title( '', false ), '' );
		}

		if ( count( $trail ) < 2 ) {
			return '';
		}

		$items = '';
		$last  = count( $trail ) - 1;

		foreach ( $trail as $i => $crumb ) {
			if ( $i === $last || '' === $crumb[1] ) {
				$items .= '<li aria-current="page">' . esc_html( $crumb[0] ) . '</li>';
			} else {
				$items .= '<li><a href="' . esc_url( $crumb[1] ) . '">' . esc_html( $crumb[0] ) . '</a></li>';
			}
		}

		$html = '<nav class="st-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'smokyframe' ) . '"><ol>' . $items . '</ol></nav>';

		/**
		 * Filters the breadcrumb markup of the page title bar.
		 *
		 * @param string $html Safe HTML.
		 */
		return apply_filters( 'smokyframe_breadcrumbs_html', $html );
	}
}

if ( ! function_exists( 'smokyframe_width_classes' ) ) {
	/**
	 * Classes for a bar (top bar, header, navigation or footer) and its inner box.
	 *
	 * @param string $outer Option holding the bar width: full or contained.
	 * @param string $inner Option holding the inner width: contained or full-width.
	 * @return array{0:string,1:string} Classes of the bar and of the inner box.
	 */
	function smokyframe_width_classes( $outer, $inner ) {
		$bar = ( 'full' === SmokyFrame_Options::get( $outer ) || preg_match( '/^fluid-/', (string) SmokyFrame_Options::get( $outer ) ) ) ? '' : ' is-contained';
		$box = 'full-width' === SmokyFrame_Options::get( $inner ) ? ' st-inner-full' : ' st-container';

		return array( $bar, $box );
	}
}

if ( ! function_exists( 'smokyframe_template' ) ) {
	/**
	 * Lets an add-on replace a part of a template with its own.
	 * Prints the replacement and returns true when one is set for this request.
	 *
	 * @param string $type Part name: loop, content, post-meta, post-navigation, archive-navigation, no-results, left-sidebar, right-sidebar.
	 * @param mixed  ...$args Extra values passed to the replacement.
	 * @return bool
	 */
	function smokyframe_template( $type, ...$args ) {
		/**
		 * Filters whether an add-on replaces this part of the template.
		 *
		 * @param bool   $active Whether it is replaced.
		 * @param string $type   Part name.
		 * @param array  $args   Extra values.
		 */
		if ( ! apply_filters( 'smokyframe_template_active', false, $type, $args ) ) {
			return false;
		}

		/**
		 * Prints the replacement of a part of the template.
		 *
		 * @param array $args Extra values.
		 */
		do_action( 'smokyframe_template_' . $type, $args );

		return true;
	}
}

if ( ! function_exists( 'smokyframe_top_bar' ) ) {
	/**
	 * Prints the top bar above the header when it has widgets.
	 */
	function smokyframe_top_bar() {
		/**
		 * Filters whether the top bar is printed on this page.
		 *
		 * @param bool $show Whether to print it.
		 */
		if ( ! apply_filters( 'smokyframe_show_top_bar', true ) ) {
			return;
		}

		if ( ! is_active_sidebar( 'top-bar' ) ) {
			return;
		}

		list( $bar, $box ) = smokyframe_width_classes( 'top_bar_width', 'top_bar_inner_width' );
		$top_bar_class     = 'top-bar top-bar-align-' . SmokyFrame_Options::get( 'top_bar_alignment' ) . $bar;
		?>
		<div class="<?php echo esc_attr( $top_bar_class ); ?>">
			<div class="top-bar__inner<?php echo esc_attr( $box ); ?>">
				<?php dynamic_sidebar( 'top-bar' ); ?>
			</div>
		</div>
		<?php
	}
}
add_action( 'smokyframe_before_header', 'smokyframe_top_bar', 5 );
