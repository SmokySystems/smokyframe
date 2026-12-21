<?php
/**
 * Font Manager and Typography Manager controls.
 *
 * @package SmokyFrame
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'SmokyFrame_Typography_Control' ) ) {
	/**
	 * One control with two modes: the list of fonts ("fonts") and the list of styled
	 * elements ("typography"). The setting holds a JSON list.
	 */
	class SmokyFrame_Typography_Control extends WP_Customize_Control {

		/**
		 * Control type.
		 *
		 * @var string
		 */
		public $type = 'smokyframe-typography';

		/**
		 * Either "fonts" or "typography".
		 *
		 * @var string
		 */
		public $mode = 'typography';

		/**
		 * Passes the data to the script.
		 */
		public function to_json() {
			parent::to_json();

			$groups   = SmokyFrame_Typography::groups();
			$elements = array();

			foreach ( SmokyFrame_Typography::elements() as $id => $element ) {
				$elements[ $id ] = array(
					'group'        => $element[0],
					'label'        => $element[1],
					'placeholders' => (object) $element[3],
				);
			}

			$library = array();

			foreach ( SmokyFrame_Typography::library_fonts() as $name => $font ) {
				$library[] = $name;
			}

			$this->json['mode']     = $this->mode;
			$this->json['value']    = $this->value();
			$this->json['groups']   = $groups;
			$this->json['elements'] = $elements;
			$this->json['system']   = array_keys( SmokyFrame_Typography::system_fonts() );
			$this->json['library']  = $library;
			$this->json['labels']   = array(
				'addFont'          => __( 'Add Font', 'smokyframe' ),
				'addTypography'    => __( 'Add Typography', 'smokyframe' ),
				'searchFonts'      => __( 'Search fonts…', 'smokyframe' ),
				'searchElements'   => __( 'Search elements…', 'smokyframe' ),
				'systemFonts'      => __( 'System fonts', 'smokyframe' ),
				'fontLibrary'      => __( 'Font Library', 'smokyframe' ),
				'custom'           => __( 'Custom', 'smokyframe' ),
				'customFamily'     => __( 'Font family name', 'smokyframe' ),
				'deleteFont'       => __( 'Delete Font Family', 'smokyframe' ),
				'deleteTypography' => __( 'Delete Typography Element', 'smokyframe' ),
				'customSelector'   => __( 'Enter custom CSS selector.', 'smokyframe' ),
				'fontFamily'       => __( 'Font Family', 'smokyframe' ),
				'fontWeight'       => __( 'Font Weight', 'smokyframe' ),
				'textTransform'    => __( 'Text Transform', 'smokyframe' ),
				'textDecoration'   => __( 'Text Decoration', 'smokyframe' ),
				'fontStyle'        => __( 'Font Style', 'smokyframe' ),
				'fontSize'         => __( 'Font size', 'smokyframe' ),
				'lineHeight'       => __( 'Line Height', 'smokyframe' ),
				'letterSpacing'    => __( 'Letter Spacing', 'smokyframe' ),
				'marginBottom'     => __( 'Bottom Margin', 'smokyframe' ),
				'paragraphMargin'  => __( 'Paragraph Bottom Margin', 'smokyframe' ),
				'desktop'          => __( 'Desktop', 'smokyframe' ),
				'tablet'           => __( 'Tablet', 'smokyframe' ),
				'mobile'           => __( 'Mobile', 'smokyframe' ),
				'default'          => __( 'Default', 'smokyframe' ),
				'normal'           => __( 'Normal', 'smokyframe' ),
				'bold'             => __( 'Bold', 'smokyframe' ),
				'none'             => __( 'None', 'smokyframe' ),
				'uppercase'        => __( 'Uppercase', 'smokyframe' ),
				'lowercase'        => __( 'Lowercase', 'smokyframe' ),
				'capitalize'       => __( 'Capitalize', 'smokyframe' ),
				'underline'        => __( 'Underline', 'smokyframe' ),
				'italic'           => __( 'Italic', 'smokyframe' ),
				'oblique'          => __( 'Oblique', 'smokyframe' ),
				'inherit'          => __( 'Inherit', 'smokyframe' ),
				'selectUnits'      => __( 'Select Units', 'smokyframe' ),
				'settings'         => __( 'Open Typography Settings', 'smokyframe' ),
				'fontSettings'     => __( 'Open Font Family Settings', 'smokyframe' ),
				'noResults'        => __( 'No results found.', 'smokyframe' ),
			);
		}

		/**
		 * Loads the script and style.
		 */
		public function enqueue() {
			wp_enqueue_style( 'smokyframe-typography-controls', get_template_directory_uri() . '/inc/customizer/controls/css/typography-controls.css', array(), SMOKYFRAME_VERSION );
			wp_enqueue_script( 'smokyframe-typography-controls', get_template_directory_uri() . '/inc/customizer/controls/js/typography-controls.js', array( 'jquery', 'customize-controls' ), SMOKYFRAME_VERSION, true );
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
