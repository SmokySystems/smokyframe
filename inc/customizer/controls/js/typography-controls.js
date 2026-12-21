( function( api, $ ) {
	'use strict';

	var UNITS = [ 'px', 'em', 'rem', '%', 'vw', 'vh', 'ch' ];

	var el = function( tag, cls, text ) {
		var node = document.createElement( tag );

		if ( cls ) {
			node.className = cls;
		}

		if ( undefined !== text ) {
			node.textContent = text;
		}

		return node;
	};

	var button = function( cls, label, title ) {
		var b = el( 'button', 'smokyframe-typo__btn ' + ( cls || '' ) );

		b.type = 'button';
		b.setAttribute( 'aria-label', title || label );
		b.title = title || label;
		b.appendChild( el( 'span', 'dashicons dashicons-' + label ) );

		return b;
	};

	var parse = function( value ) {
		var list = [];

		try {
			list = 'string' === typeof value ? JSON.parse( value || '[]' ) : value;
		} catch ( e ) {
			list = [];
		}

		return Array.isArray( list ) ? list : [];
	};

	var fontsOf = function() {
		var setting = api( 'smokyframe_font_manager' );

		return parse( setting ? setting.get() : '[]' ).map( function( row ) {
			return row.fontFamily;
		} );
	};

	api.controlConstructor[ 'smokyframe-typography' ] = api.Control.extend( {
		ready: function() {
			var control = this;
			var p = control.params;
			var L = p.labels;
			var rows = parse( control.setting.get() );
			var open = {};
			var device = '';
			var root = el( 'div', 'smokyframe-typo' );
			var adding = false;

			control.container.empty().append( root );

			var save = function() {
				control.setting.set( JSON.stringify( rows ) );
			};

			var select = function( options, value, onChange ) {
				var s = el( 'select' );

				options.forEach( function( o ) {
					var opt = el( 'option', '', o[ 1 ] );

					opt.value = o[ 0 ];
					s.appendChild( opt );
				} );
				s.value = value || '';
				s.addEventListener( 'change', function() {
					onChange( s.value );
				} );

				return s;
			};

			var field = function( label ) {
				var f = el( 'div', 'smokyframe-typo__field' );

				f.appendChild( el( 'span', 'smokyframe-typo__label', label ) );

				return f;
			};

			var picker = function( groups, onPick, placeholder ) {
				var wrap = el( 'div', 'smokyframe-typo__add' );
				var search = el( 'div', 'smokyframe-typo__search' );
				var input = el( 'input' );
				var list = el( 'div', 'smokyframe-typo__list' );

				input.type = 'search';
				input.placeholder = placeholder;
				search.appendChild( input );
				wrap.appendChild( search );
				wrap.appendChild( list );

				var draw = function() {
					var q = input.value.toLowerCase();
					var any = false;

					list.textContent = '';
					groups.forEach( function( g ) {
						var items = g.items.filter( function( i ) {
							return -1 !== i[ 1 ].toLowerCase().indexOf( q );
						} );

						if ( ! items.length ) {
							return;
						}

						any = true;
						list.appendChild( el( 'h4', '', g.label ) );
						items.forEach( function( i ) {
							var b = el( 'button', '', i[ 1 ] );

							b.type = 'button';
							b.addEventListener( 'click', function() {
								onPick( i[ 0 ] );
							} );
							list.appendChild( b );
						} );
					} );

					if ( q && 'fonts' === p.mode ) {
						var custom = el( 'button', '', L.customFamily + ': ' + input.value );

						custom.type = 'button';
						custom.addEventListener( 'click', function() {
							onPick( input.value.trim() );
						} );
						list.insertBefore( custom, list.firstChild );
						any = true;
					}

					if ( ! any ) {
						list.appendChild( el( 'p', 'smokyframe-typo__note', L.noResults ) );
					}
				};

				input.addEventListener( 'input', draw );
				draw();
				setTimeout( function() {
					input.focus();
				}, 0 );

				return wrap;
			};

			var numberField = function( row, key, label, placeholder ) {
				var f = field( label );
				var unitKey = key + 'Unit';
				var wrap = el( 'div', 'smokyframe-typo__unit' );
				var input = el( 'input' );
				var suffix = 'Tablet' === device ? 'Tablet' : ( 'Mobile' === device ? 'Mobile' : '' );
				var defaults = { fontSize: 'px', lineHeight: '', letterSpacing: 'em', marginBottom: 'px' };
				var units = UNITS.slice();

				if ( 'lineHeight' === key ) {
					units.unshift( 'none' );
				}

				input.type = 'text';
				input.value = row[ key + suffix ] || '';
				input.placeholder = placeholder || '';
				input.addEventListener( 'input', function() {
					if ( input.value ) {
						row[ key + suffix ] = input.value;
					} else {
						delete row[ key + suffix ];
					}
					save();
				} );

				var unit = select( units.map( function( u ) {
					return [ u, 'none' === u ? '–' : u ];
				} ), row[ unitKey ] || defaults[ key ] || 'none', function( v ) {
					row[ unitKey ] = v;
					save();
				} );

				unit.title = L.selectUnits;
				wrap.appendChild( input );
				wrap.appendChild( unit );
				f.appendChild( wrap );

				return f;
			};

			var weights = function() {
				var out = [ [ '', L.default ], [ 'normal', L.normal ], [ 'bold', L.bold ] ];

				[ 100, 200, 300, 400, 500, 600, 700, 800, 900 ].forEach( function( w ) {
					out.push( [ String( w ), String( w ) ] );
				} );

				return out;
			};

			var panel = function( row ) {
				var box = el( 'div', 'smokyframe-typo__panel' );
				var info = p.elements[ row.selector ] || { placeholders: {} };
				var ph = info.placeholders || {};
				var f;

				if ( 'custom' === row.selector ) {
					f = field( L.customSelector );
					var sel = el( 'input' );

					sel.type = 'text';
					sel.value = row.customSelector || '';
					sel.addEventListener( 'input', function() {
						row.customSelector = sel.value;
						save();
					} );
					f.appendChild( sel );
					box.appendChild( f );
				}

				f = field( L.fontFamily );
				var families = [ [ '', L.default ], [ 'inherit', L.inherit ] ];

				fontsOf().forEach( function( name ) {
					families.push( [ name, name ] );
				} );
				f.appendChild( select( families, row.fontFamily || '', function( v ) {
					if ( v ) {
						row.fontFamily = v;
					} else {
						delete row.fontFamily;
					}
					save();
				} ) );
				box.appendChild( f );

				f = field( L.fontWeight );
				f.appendChild( select( weights(), row.fontWeight || '', function( v ) {
					if ( v ) {
						row.fontWeight = v;
					} else {
						delete row.fontWeight;
					}
					save();
				} ) );
				box.appendChild( f );

				var simple = [
					[ 'textTransform', L.textTransform, [ [ '', L.default ], [ 'none', L.none ], [ 'uppercase', L.uppercase ], [ 'lowercase', L.lowercase ], [ 'capitalize', L.capitalize ] ] ],
					[ 'textDecoration', L.textDecoration, [ [ '', L.default ], [ 'none', L.none ], [ 'underline', L.underline ] ] ],
					[ 'fontStyle', L.fontStyle, [ [ '', L.default ], [ 'normal', L.normal ], [ 'italic', L.italic ], [ 'oblique', L.oblique ] ] ]
				];

				simple.forEach( function( s ) {
					var x = field( s[ 1 ] );

					x.appendChild( select( s[ 2 ], row[ s[ 0 ] ] || '', function( v ) {
						if ( v ) {
							row[ s[ 0 ] ] = v;
						} else {
							delete row[ s[ 0 ] ];
						}
						save();
					} ) );
					box.appendChild( x );
				} );

				var tabs = el( 'div', 'smokyframe-typo__devices' );
				var numbers = el( 'div' );

				var drawNumbers = function() {
					numbers.textContent = '';
					numbers.appendChild( numberField( row, 'fontSize', L.fontSize, ph.fontSize ) );
					numbers.appendChild( numberField( row, 'lineHeight', L.lineHeight, ph.lineHeight ) );
					numbers.appendChild( numberField( row, 'letterSpacing', L.letterSpacing, '' ) );
					numbers.appendChild( numberField( row, 'marginBottom', 'body' === row.selector ? L.paragraphMargin : L.marginBottom, ph.marginBottom ) );
				};

				[ [ '', L.desktop ], [ 'Tablet', L.tablet ], [ 'Mobile', L.mobile ] ].forEach( function( d ) {
					var b = el( 'button', device === d[ 0 ] ? 'is-active' : '', d[ 1 ] );

					b.type = 'button';
					b.addEventListener( 'click', function() {
						device = d[ 0 ];
						$( tabs ).find( 'button' ).removeClass( 'is-active' );
						b.classList.add( 'is-active' );
						drawNumbers();
					} );
					tabs.appendChild( b );
				} );

				box.appendChild( tabs );
				box.appendChild( numbers );
				drawNumbers();

				return box;
			};

			var draw = function() {
				root.textContent = '';

				rows.forEach( function( row, index ) {
					var item = el( 'div', 'smokyframe-typo__item' );
					var head = el( 'div', 'smokyframe-typo__head' );
					var name = 'fonts' === p.mode ? row.fontFamily : ( p.elements[ row.selector ] ? p.elements[ row.selector ].label : row.selector );
					var gear = button( '', 'admin-generic', 'fonts' === p.mode ? L.fontSettings : L.settings );
					var del = button( 'is-delete', 'trash', 'fonts' === p.mode ? L.deleteFont : L.deleteTypography );

					head.appendChild( el( 'span', 'smokyframe-typo__name', name ) );

					if ( 'typography' === p.mode ) {
						head.appendChild( gear );
					}

					head.appendChild( del );
					item.appendChild( head );

					gear.addEventListener( 'click', function() {
						open[ index ] = ! open[ index ];
						draw();
					} );
					del.addEventListener( 'click', function() {
						rows.splice( index, 1 );
						open = {};
						save();
						draw();
					} );

					if ( open[ index ] ) {
						item.appendChild( panel( row ) );
					}

					root.appendChild( item );
				} );

				var add = el( 'button', 'button', 'fonts' === p.mode ? L.addFont : L.addTypography );

				add.type = 'button';
				add.addEventListener( 'click', function() {
					adding = ! adding;
					draw();
				} );
				root.appendChild( add );

				if ( ! adding ) {
					return;
				}

				var groups = [];

				if ( 'fonts' === p.mode ) {
					groups.push( { label: L.systemFonts, items: p.system.map( function( n ) {
						return [ n, n ];
					} ) } );

					if ( p.library.length ) {
						groups.push( { label: L.fontLibrary, items: p.library.map( function( n ) {
							return [ n, n ];
						} ) } );
					}
				} else {
					Object.keys( p.groups ).forEach( function( g ) {
						groups.push( { label: p.groups[ g ], items: Object.keys( p.elements ).filter( function( id ) {
							return p.elements[ id ].group === g;
						} ).map( function( id ) {
							return [ id, p.elements[ id ].label ];
						} ) } );
					} );
				}

				root.appendChild( picker( groups, function( value ) {
					if ( ! value ) {
						return;
					}

					if ( 'fonts' === p.mode ) {
						if ( rows.some( function( r ) {
							return r.fontFamily === value;
						} ) ) {
							return;
						}
						rows.push( { fontFamily: value } );
					} else {
						rows.push( { selector: value } );
						open[ rows.length - 1 ] = true;
					}

					adding = false;
					save();
					draw();
				}, 'fonts' === p.mode ? L.searchFonts : L.searchElements ) );
			};

			draw();
		}
	} );
}( wp.customize, jQuery ) );
