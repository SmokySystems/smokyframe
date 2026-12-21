/* Header presets: choosing one sets the related Header, Navigation and Container settings. */
( function( api ) {
	'use strict';

	var d = window.smokyframeCustomizeControls || {};
	var map = {
		headerAlignment: 'smokyframe_header_alignment_setting',
		navLocation: 'smokyframe_nav_position_setting',
		navAlignment: 'smokyframe_nav_alignment_setting',
		boxAlignment: 'smokyframe_container_alignment',
		hideTagline: 'smokyframe_hide_tagline',
		headerPaddingTop: 'smokyframe_header_padding_top',
		headerPaddingBottom: 'smokyframe_header_padding_bottom'
	};

	function apply( values ) {
		Object.keys( values ).forEach( function( key ) {
			var setting = api( map[ key ] );

			if ( setting && undefined !== values[ key ] ) {
				setting.set( values[ key ] );
			}
		} );
	}

	api( 'smokyframe_header_helper', function( value ) {
		value.bind( function( preset ) {
			var base = {
				headerAlignment: d.header_alignment_setting,
				navLocation: d.nav_position_setting,
				navAlignment: d.nav_alignment_setting,
				boxAlignment: d.container_alignment,
				hideTagline: d.hide_tagline,
				headerPaddingTop: d.header_padding_top,
				headerPaddingBottom: d.header_padding_bottom
			};
			var presets = {
				'default': base,
				'classic': { headerAlignment: 'left', navLocation: 'nav-below-header', navAlignment: 'left', boxAlignment: 'boxes', hideTagline: false, headerPaddingTop: 40, headerPaddingBottom: 40 },
				'nav-before': { headerAlignment: 'left', navLocation: 'nav-above-header', navAlignment: 'left' },
				'nav-after': { headerAlignment: 'left', navLocation: 'nav-below-header', navAlignment: 'left' },
				'nav-before-centered': { headerAlignment: 'center', navLocation: 'nav-above-header', navAlignment: 'center' },
				'nav-after-centered': { headerAlignment: 'center', navLocation: 'nav-below-header', navAlignment: 'center' },
				'nav-left': { headerAlignment: 'left', navLocation: 'nav-float-left', navAlignment: 'right' }
			};

			if ( 'current' === preset || ! presets[ preset ] ) {
				return;
			}

			apply( 'default' === preset || 'classic' === preset ? presets[ preset ] : Object.assign( {}, base, presets[ preset ] ) );
		} );
	} );
}( wp.customize ) );
