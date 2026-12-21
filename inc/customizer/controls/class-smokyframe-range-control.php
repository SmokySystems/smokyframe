<?php
/**
 * Range slider Customizer control with desktop, tablet and mobile values.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'SmokyFrame_Range_Control' ) ) {
	/**
	 * A slider with a number box. One setting per device, passed in the "settings" argument
	 * with the keys desktop, tablet and mobile. Limits go in "choices", per device:
	 * min, max, step, edit (show a number box) and unit.
	 */
	class SmokyFrame_Range_Control extends WP_Customize_Control {

		/**
		 * Control type.
		 *
		 * @var string
		 */
		public $type = 'smokyframe-range';

		/**
		 * Text under the control.
		 *
		 * @var string
		 */
		public $sub_description = '';

		/**
		 * Passes the control data to the JavaScript template.
		 */
		public function to_json() {
			parent::to_json();

			foreach ( array( 'desktop', 'tablet', 'mobile' ) as $device ) {
				$choices = isset( $this->choices[ $device ] ) ? $this->choices[ $device ] : array();

				$this->json['choices'][ $device ] = array(
					'min'  => isset( $choices['min'] ) ? $choices['min'] : 0,
					'max'  => isset( $choices['max'] ) ? $choices['max'] : 100,
					'step' => isset( $choices['step'] ) ? $choices['step'] : 1,
					'edit' => ! empty( $choices['edit'] ),
					'unit' => isset( $choices['unit'] ) ? $choices['unit'] : '',
				);
			}

			foreach ( $this->settings as $key => $setting ) {
				$this->json[ $key ] = array(
					'link'    => $this->get_link( $key ),
					'value'   => $this->value( $key ),
					'default' => isset( $setting->default ) ? $setting->default : '',
					'id'      => $setting->id,
				);
			}

			$this->json['labels'] = array(
				'desktop' => __( 'Desktop', 'smokyframe' ),
				'tablet'  => __( 'Tablet', 'smokyframe' ),
				'mobile'  => __( 'Mobile', 'smokyframe' ),
				'reset'   => __( 'Reset', 'smokyframe' ),
			);

			$this->json['sub_description'] = $this->sub_description;
		}

		/**
		 * Loads the control script and style.
		 */
		public function enqueue() {
			wp_enqueue_script(
				'smokyframe-range-control',
				get_template_directory_uri() . '/inc/customizer/controls/js/range-control.js',
				array( 'jquery', 'customize-base', 'jquery-ui-slider' ),
				SMOKYFRAME_VERSION,
				true
			);

			wp_enqueue_style(
				'smokyframe-range-control',
				get_template_directory_uri() . '/inc/customizer/controls/css/range-control.css',
				array(),
				SMOKYFRAME_VERSION
			);
		}

		/**
		 * Renders the control template.
		 */
		protected function content_template() {
			?>
			<div class="smokyframe-range">
				<div class="smokyframe-range__head">
					<div class="smokyframe-range__info">
						<# if ( data.label ) { #><span class="customize-control-title">{{{ data.label }}}</span><# } #>
						<# if ( data.description ) { #><p class="description">{{{ data.description }}}</p><# } #>
					</div>
					<div class="smokyframe-range__tools">
						<span class="smokyframe-range__devices">
							<# _.each( [ 'desktop', 'tablet', 'mobile' ], function( device ) { if ( data[ device ] ) { #>
								<button type="button" class="smokyframe-range__device dashicons dashicons-{{ 'mobile' === device ? 'smartphone' : device }}" data-device="{{ device }}" title="{{ data.labels[ device ] }}"><span class="screen-reader-text">{{ data.labels[ device ] }}</span></button>
							<# } } ); #>
						</span>
						<button type="button" class="smokyframe-range__reset dashicons dashicons-image-rotate" title="{{ data.labels.reset }}"><span class="screen-reader-text">{{ data.labels.reset }}</span></button>
					</div>
				</div>
				<div class="smokyframe-range__areas">
					<# _.each( [ 'desktop', 'tablet', 'mobile' ], function( device ) { if ( data[ device ] ) { var c = data.choices[ device ]; #>
						<div class="smokyframe-range__area" data-device="{{ device }}" style="display:none">
							<div class="smokyframe-range__slider" data-min="{{ c.min }}" data-max="{{ c.max }}" data-step="{{ c.step }}"></div>
							<div class="smokyframe-range__value">
								<# if ( c.edit ) { #>
									<input type="number" class="smokyframe-range__input" step="{{ c.step }}" min="{{ c.min }}" max="{{ c.max }}" value="{{ data[ device ].value }}" {{{ data[ device ].link }}} data-reset="{{ data[ device ].default }}">
								<# } else { #>
									<input type="hidden" class="smokyframe-range__input" value="{{ data[ device ].value }}" {{{ data[ device ].link }}} data-reset="{{ data[ device ].default }}">
									<span class="smokyframe-range__number">{{ data[ device ].value }}</span>
								<# } #>
								<# if ( c.unit ) { #><span class="smokyframe-range__unit">{{ c.unit }}</span><# } #>
							</div>
						</div>
					<# } } ); #>
				</div>
				<# if ( data.sub_description ) { #><p class="description smokyframe-range__sub">{{{ data.sub_description }}}</p><# } #>
			</div>
			<?php
		}
	}
}
