<?php
/**
 * Color Customizer control that also takes the global colors.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'SmokyFrame_Color_Control' ) ) {
	/**
	 * A color field with a picker and the global colors as one-click swatches. The value is
	 * a hex color, an rgb/hsl color or a var() of a global color.
	 */
	class SmokyFrame_Color_Control extends WP_Customize_Control {

		/**
		 * Control type.
		 *
		 * @var string
		 */
		public $type = 'smokyframe-color';

		/**
		 * Group the control belongs to. The group title opens and closes it.
		 *
		 * @var string
		 */
		public $toggle_id = '';

		/**
		 * Passes the control data to the template.
		 */
		public function to_json() {
			parent::to_json();

			$this->json['value']    = $this->value();
			$this->json['default']  = $this->setting->default;
			$this->json['toggleId'] = $this->toggle_id;
			$this->json['labels']   = array( 'reset' => __( 'Reset', 'smokyframe' ) );
		}

		/**
		 * Loads the script and style.
		 */
		public function enqueue() {
			SmokyFrame_Color_Fields::enqueue_controls();
		}

		/**
		 * Template, rendered by the script.
		 */
		protected function content_template() {
		}

		/**
		 * Renders the container; the script fills it.
		 */
		protected function render_content() {
		}
	}
}
