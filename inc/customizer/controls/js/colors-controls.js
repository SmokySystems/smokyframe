( function( api, $ ) {
	'use strict';

	var globals = function() {
		var setting = api( 'smokyframe_global_colors' );
		var list = [];

		try {
			list = JSON.parse( setting ? setting.get() : '[]' );
		} catch ( e ) {
			list = [];
		}

		return Array.isArray( list ) ? list : [];
	};

	var cssVar = function( slug ) {
		return 'var(--wp--preset--color--' + slug + ')';
	};

	var resolve = function( value ) {
		var match = /^var\(--wp--preset--color--([a-z0-9-]+)\)$/.exec( value || '' );
		var found = null;

		if ( match ) {
			globals().forEach( function( color ) {
				if ( color.slug === match[ 1 ] ) {
					found = color.color;
				}
			} );
		}

		return found || value || '';
	};

	var slugify = function( text ) {
		return String( text ).toLowerCase().replace( /[^a-z0-9]+/g, '-' ).replace( /^-+|-+$/g, '' );
	};

	// Group titles open and close the controls that share their group.
	api.controlConstructor[ 'smokyframe-title' ] = api.Control.extend( {
		ready: function() {
			var control = this;
			var id = control.params.toggleId;
			var box = control.container;

			if ( ! id ) {
				box.addClass( 'smokyframe-title-static' ).append( $( '<h3 class="smokyframe-title-text"></h3>' ).text( control.params.label ) );
				return;
			}

			box.addClass( 'smokyframe-title-control' ).html( '<button type="button" class="smokyframe-title">' + control.params.label + '</button>' );

			var toggle = function( open ) {
				box.toggleClass( 'is-open', open );
				api.section( control.section() ).container.find( '.smokyframe-in-' + id ).toggleClass( 'smokyframe-group-hidden', ! open );
			};

			box.on( 'click', '.smokyframe-title', function() {
				toggle( ! box.hasClass( 'is-open' ) );
			} );

			api.section( control.section(), function( section ) {
				section.expanded.bind( function() {
					toggle( box.hasClass( 'is-open' ) );
				} );
			} );
			toggle( false );
		}
	} );

	api.controlConstructor[ 'smokyframe-color' ] = api.Control.extend( {
		ready: function() {
			var control = this;
			var box = control.container;
			var setting = control.setting;
			var id = control.params.toggleId;

			if ( id ) {
				box.addClass( 'smokyframe-in-' + id + ' smokyframe-group-hidden' );
			}

			box.html(
				'<div class="smokyframe-color"><div class="smokyframe-color__label"><span></span><button type="button" class="smokyframe-color__reset"></button></div>' +
				'<div class="smokyframe-color__row"><button type="button" class="smokyframe-color__swatch"><span></span></button><input type="text" class="smokyframe-color__input" spellcheck="false"></div>' +
				'<div class="smokyframe-color__panel" hidden><input type="text" class="smokyframe-color__picker"><div class="smokyframe-color__globals"></div></div></div>'
			);
			box.find( '.smokyframe-color__label span' ).text( control.params.label );
			box.find( '.smokyframe-color__reset' ).text( control.params.labels.reset );

			var input = box.find( '.smokyframe-color__input' );
			var swatch = box.find( '.smokyframe-color__swatch span' );
			var panel = box.find( '.smokyframe-color__panel' );
			var picker = box.find( '.smokyframe-color__picker' );
			var holder = box.find( '.smokyframe-color__globals' );
			var pickerReady = false;

			var paint = function( value ) {
				input.val( value );
				swatch.css( 'background', resolve( value ) );
			};

			var buildGlobals = function() {
				holder.empty();
				globals().forEach( function( color ) {
					$( '<button type="button" class="smokyframe-color__global"></button>' )
						.css( 'background', color.color )
						.attr( 'title', color.name )
						.on( 'click', function() {
							setting.set( cssVar( color.slug ) );
						} )
						.appendTo( holder );
				} );
			};

			paint( setting.get() );
			setting.bind( function( value ) {
				if ( input.val() !== value ) {
					paint( value );
				} else {
					swatch.css( 'background', resolve( value ) );
				}
				if ( pickerReady && /^#[0-9a-f]{3,8}$/i.test( resolve( value ) ) ) {
					picker.wpColorPicker( 'color', resolve( value ) );
				}
			} );

			input.on( 'input change', function() {
				setting.set( $.trim( input.val() ) );
			} );

			box.find( '.smokyframe-color__reset' ).on( 'click', function() {
				setting.set( control.params.default );
			} );

			box.find( '.smokyframe-color__swatch' ).on( 'click', function() {
				panel.prop( 'hidden', ! panel.prop( 'hidden' ) );

				if ( ! pickerReady ) {
					picker.wpColorPicker( {
						defaultColor: false,
						change: function( event, ui ) {
							setting.set( ui.color.toString() );
						}
					} );
					pickerReady = true;
				}

				buildGlobals();
			} );

			api( 'smokyframe_global_colors', function( global ) {
				global.bind( function() {
					swatch.css( 'background', resolve( setting.get() ) );
					buildGlobals();
				} );
			} );
		}
	} );

	api.controlConstructor[ 'smokyframe-global-colors' ] = api.Control.extend( {
		ready: function() {
			var control = this;
			var box = control.container;
			var setting = control.setting;
			var id = control.params.toggleId;

			if ( id ) {
				box.addClass( 'smokyframe-in-' + id + ' smokyframe-group-hidden' );
			}

			var labels = control.params.labels;
			var rows = [];

			try {
				rows = JSON.parse( setting.get() );
			} catch ( e ) {
				rows = [];
			}

			var save = function() {
				setting.set( JSON.stringify( rows ) );
			};

			var draw = function() {
				box.empty().append( $( '<div class="smokyframe-global-head"><span></span><span></span><span></span><span></span></div>' ) );
				box.find( '.smokyframe-global-head span' ).eq( 0 ).text( labels.name );
				box.find( '.smokyframe-global-head span' ).eq( 1 ).text( labels.slug );

				rows.forEach( function( row, index ) {
					var line = $( '<div class="smokyframe-global-row"><input type="text" class="n"><input type="text" class="s"><input type="color" class="c"><button type="button" aria-label=""><span class="dashicons dashicons-trash"></span></button></div>' );
					line.find( '.n' ).val( row.name ).on( 'input', function() {
						row.name = this.value;
						save();
					} );
					line.find( '.s' ).val( row.slug ).on( 'change', function() {
						row.slug = slugify( this.value ) || row.slug;
						this.value = row.slug;
						save();
					} );
					line.find( '.c' ).val( /^#[0-9a-f]{6}$/i.test( row.color ) ? row.color : '#000000' ).on( 'input', function() {
						row.color = this.value;
						save();
					} );
					line.find( 'button' ).attr( 'aria-label', labels.remove ).on( 'click', function() {
						rows.splice( index, 1 );
						save();
						draw();
					} );
					box.append( line );
				} );

				box.append( $( '<button type="button" class="button"></button>' ).text( labels.add ).on( 'click', function() {
					var n = rows.length + 1;
					rows.push( { name: 'Color ' + n, slug: 'color-' + n, color: '#888888' } );
					save();
					draw();
				} ) );
			};

			draw();
		}
	} );
}( wp.customize, jQuery ) );
