<?php
/**
 * The list of global colors.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'SmokyFrame_Global_Colors_Control' ) ) {
	/**
	 * Add, rename, recolor and remove the colors that every other color control and the
	 * block editor offer. The setting is a JSON list of name, slug and color.
	 */
	class SmokyFrame_Global_Colors_Control extends WP_Customize_Control {

		/**
		 * Control type.
		 *
		 * @var string
		 */
		public $type = 'smokyframe-global-colors';

		/**
		 * Group the control belongs to.
		 *
		 * @var string
		 */
		public $toggle_id = '';

		/**
		 * Passes the control data to the script.
		 */
		public function to_json() {
			parent::to_json();

			$this->json['toggleId'] = $this->toggle_id;
			$this->json['value']    = $this->value();
			$this->json['labels']   = array(
				'name'   => __( 'Name', 'smokyframe' ),
				'slug'   => __( 'Slug', 'smokyframe' ),
				'add'    => __( 'Add Color', 'smokyframe' ),
				'remove' => __( 'Remove', 'smokyframe' ),
			);
		}

		/**
		 * Loads the script and style.
		 */
		public function enqueue() {
			SmokyFrame_Color_Fields::enqueue_controls();
		}

		/**
		 * Rendered by the script.
		 */
		protected function render_content() {
		}

		/**
		 * Template.
		 */
		protected function content_template() {
		}
	}
}
