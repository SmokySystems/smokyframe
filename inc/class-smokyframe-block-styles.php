<?php
/**
 * Extra block styles for core blocks.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers a few style variations. Each one ships its own small stylesheet,
 * which WordPress prints only on pages that contain the block.
 */
class SmokyFrame_Block_Styles {

	/**
	 * Hooks into WordPress.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register' ) );
	}

	/**
	 * Registers the styles and their CSS.
	 */
	public function register() {
		$styles = array(
			'core/button' => array(
				'file'   => 'button-soft',
				'styles' => array( 'smokyframe-soft' => __( 'Soft', 'smokyframe' ) ),
			),
			'core/group'  => array(
				'file'   => 'group-card',
				'styles' => array(
					'smokyframe-card'  => __( 'Card', 'smokyframe' ),
					'smokyframe-boxed' => __( 'Boxed', 'smokyframe' ),
				),
			),
			'core/image'  => array(
				'file'   => 'image-rounded',
				'styles' => array( 'smokyframe-soft-corners' => __( 'Soft corners', 'smokyframe' ) ),
			),
		);

		// The same style for text blocks: their links get an underline, whatever the site setting.
		foreach ( array( 'core/paragraph', 'core/heading', 'core/list' ) as $text_block ) {
			$styles[ $text_block ] = array(
				'file'   => 'links-underlined',
				'styles' => array( 'smokyframe-links-underlined' => __( 'Underlined links', 'smokyframe' ) ),
			);
		}

		foreach ( $styles as $block => $config ) {
			foreach ( $config['styles'] as $name => $label ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}

			wp_enqueue_block_style(
				$block,
				array(
					'handle' => 'smokyframe-' . $config['file'],
					'src'    => get_template_directory_uri() . '/assets/css/dist/blocks/' . $config['file'] . '.css',
					'path'   => get_template_directory() . '/assets/css/dist/blocks/' . $config['file'] . '.css',
					'ver'    => SMOKYFRAME_VERSION,
				)
			);
		}
	}
}
