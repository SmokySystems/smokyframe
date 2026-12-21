/* global wp, jQuery */
( function( api, $ ) {
	'use strict';

	function setupControl( $root ) {
		var $areas = $root.find( '.smokyframe-range__area' );
		var $devices = $root.find( '.smokyframe-range__device' );

		function show( device ) {
			$areas.hide().filter( '[data-device="' + device + '"]' ).show();
			$devices.removeClass( 'is-active' ).filter( '[data-device="' + device + '"]' ).addClass( 'is-active' );
		}

		$areas.each( function() {
			var $area = $( this );
			var $slider = $area.find( '.smokyframe-range__slider' );
			var $input = $area.find( '.smokyframe-range__input' );
			var $number = $area.find( '.smokyframe-range__number' );
			var start = parseFloat( $input.val() );
			var min = parseFloat( $slider.data( 'min' ) );

			$slider.slider( {
				value: isNaN( start ) ? min : start,
				min: min,
				max: parseFloat( $slider.data( 'max' ) ),
				step: parseFloat( $slider.data( 'step' ) ),
				slide: function( event, ui ) {
					$input.val( ui.value ).trigger( 'input' ).trigger( 'change' );
					$number.text( ui.value );
				}
			} );

			$input.on( 'input change', function() {
				var value = parseFloat( $( this ).val() );

				if ( ! isNaN( value ) ) {
					$slider.slider( 'value', value );
					$number.text( value );
				}
			} );
		} );

		$devices.on( 'click', function() {
			var device = $( this ).data( 'device' );

			show( device );

			if ( api.previewedDevice ) {
				api.previewedDevice.set( device );
			}
		} );

		$root.find( '.smokyframe-range__reset' ).on( 'click', function() {
			$areas.each( function() {
				var $input = $( this ).find( '.smokyframe-range__input' );
				var value = $input.data( 'reset' );

				$input.val( value ).trigger( 'input' ).trigger( 'change' );
				$( this ).find( '.smokyframe-range__number' ).text( value );

				if ( '' !== value && undefined !== value ) {
					$( this ).find( '.smokyframe-range__slider' ).slider( 'value', parseFloat( value ) );
				}
			} );
		} );

		show( api.previewedDevice ? api.previewedDevice.get() : 'desktop' );

		if ( api.previewedDevice ) {
			api.previewedDevice.bind( function( device ) {
				if ( $areas.filter( '[data-device="' + device + '"]' ).length ) {
					show( device );
				}
			} );
		}
	}

	api.controlConstructor[ 'smokyframe-range' ] = api.Control.extend( {
		ready: function() {
			setupControl( this.container.find( '.smokyframe-range' ) );
		}
	} );
}( wp.customize, jQuery ) );
