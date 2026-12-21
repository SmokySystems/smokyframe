<?php
/**
 * Group heading in the Customizer that opens and closes the controls below it.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'SmokyFrame_Title_Control' ) ) {
	/**
	 * Heading with an arrow. Controls with the same toggle ID are shown when it is open.
	 */
	class SmokyFrame_Title_Control extends WP_Customize_Control {

		/**
		 * Control type.
		 *
		 * @var string
		 */
		public $type = 'smokyframe-title';

		/**
		 * Group ID.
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
