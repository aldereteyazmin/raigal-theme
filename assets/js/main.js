/**
 * RAIGAL — interacción del sitio.
 *
 * 1. Menú en celular y buscador del header.
 * 2. Filtro de productos por AJAX (home).
 * 3. Agregar al carrito sin recargar (productos y combos).
 * 4. Animaciones de entrada al hacer scroll.
 * 5. Parallax de las fotografías.
 */
( function () {
	'use strict';

	var cfg = window.RAIGAL || {};

	/* ---------- 1. Menú y buscador ---------- */

	var body = document.body;
	var btnMenu = document.querySelector( '.js-menu' );
	var btnBuscar = document.querySelector( '.js-buscar' );
	var buscador = document.getElementById( 'buscador' );

	function cerrarMenu() {
		if ( ! btnMenu ) {
			return;
		}
		btnMenu.setAttribute( 'aria-expanded', 'false' );
		btnMenu.setAttribute( 'aria-label', 'Abrir menú' );
		body.classList.remove( 'menu-abierto' );
	}

	if ( btnMenu ) {
		btnMenu.addEventListener( 'click', function () {
			var abierto = btnMenu.getAttribute( 'aria-expanded' ) === 'true';
			btnMenu.setAttribute( 'aria-expanded', String( ! abierto ) );
			btnMenu.setAttribute( 'aria-label', abierto ? 'Abrir menú' : 'Cerrar menú' );
			body.classList.toggle( 'menu-abierto', ! abierto );
		} );
		// Al tocar un link del menú (ej. "Tienda" → #productos) se cierra.
		document.querySelectorAll( '.nav a' ).forEach( function ( a ) {
			a.addEventListener( 'click', cerrarMenu );
		} );
	}

	if ( btnBuscar && buscador ) {
		btnBuscar.addEventListener( 'click', function () {
			var abierto = btnBuscar.getAttribute( 'aria-expanded' ) === 'true';
			btnBuscar.setAttribute( 'aria-expanded', String( ! abierto ) );
			buscador.hidden = abierto;
			if ( ! abierto ) {
				buscador.querySelector( 'input[type="search"]' ).focus();
			}
		} );
	}

	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key !== 'Escape' ) {
			return;
		}
		cerrarMenu();
		if ( buscador && ! buscador.hidden ) {
			buscador.hidden = true;
			btnBuscar.setAttribute( 'aria-expanded', 'false' );
			btnBuscar.focus();
		}
	} );

	// Header fijo: se achica un poco al bajar.
	var header = document.querySelector( '.header' );
	if ( header ) {
		var compactar = function () {
			header.classList.toggle( 'is-compacto', window.scrollY > 40 );
		};
		compactar();
		window.addEventListener( 'scroll', compactar, { passive: true } );
	}

	/* ---------- 2. Filtro de productos por AJAX ---------- */

	var grilla = document.querySelector( '.js-grilla' );
	var filtros = document.querySelectorAll( '.filtro' );
	var pedidoActual = null;

	function marcarFiltro( cat ) {
		filtros.forEach( function ( f ) {
			var activo = f.dataset.cat === cat;
			f.classList.toggle( 'is-activo', activo );
			f.setAttribute( 'aria-pressed', String( activo ) );
		} );
	}

	function filtrar( cat ) {
		if ( ! grilla || ! cfg.ajaxUrl ) {
			return false;
		}
		marcarFiltro( cat );
		grilla.classList.add( 'is-cargando' );
		grilla.setAttribute( 'aria-busy', 'true' );

		if ( pedidoActual ) {
			pedidoActual.abort();
		}
		pedidoActual = new AbortController();

		var datos = new FormData();
		datos.append( 'action', 'raigal_filtrar' );
		datos.append( 'nonce', cfg.nonce );
		datos.append( 'cat', cat );

		fetch( cfg.ajaxUrl, { method: 'POST', body: datos, credentials: 'same-origin', signal: pedidoActual.signal } )
			.then( function ( r ) {
				return r.json();
			} )
			.then( function ( res ) {
				if ( ! res || ! res.success ) {
					throw new Error( 'respuesta' );
				}
				grilla.innerHTML = res.data.html;
				if ( window.RAIGAL_ANIM ) {
					window.RAIGAL_ANIM.entrarAhora( grilla.querySelectorAll( '.card-producto' ) );
				}
			} )
			.catch( function ( err ) {
				if ( err.name !== 'AbortError' ) {
					grilla.innerHTML = '<p class="grilla-vacia">' + ( cfg.i18n ? cfg.i18n.error : 'Error' ) + '</p>';
				}
			} )
			.finally( function () {
				grilla.classList.remove( 'is-cargando' );
				grilla.removeAttribute( 'aria-busy' );
			} );
		return true;
	}

	if ( grilla ) {
		filtros.forEach( function ( f ) {
			f.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				filtrar( f.dataset.cat );
			} );
		} );

		// Los círculos de "Todo para tu mate" también filtran (menos Combos, que baja a su sección).
		document.querySelectorAll( '.js-categoria' ).forEach( function ( c ) {
			if ( c.dataset.cat === 'combos' ) {
				return;
			}
			c.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				filtrar( c.dataset.cat );
				document.getElementById( 'productos' ).scrollIntoView( { behavior: 'smooth', block: 'start' } );
			} );
		} );
	}

	/* ---------- Carrusel de categorías (flechas en celular) ---------- */

	document.querySelectorAll( '.js-carrusel' ).forEach( function ( carrusel ) {
		var lista = carrusel.querySelector( 'ul' );
		var prev = carrusel.querySelector( '.carrusel__flecha--prev' );
		var next = carrusel.querySelector( '.carrusel__flecha--next' );
		if ( ! lista || ! prev || ! next ) {
			return;
		}

		function paso() {
			var item = lista.querySelector( 'li' );
			var gap = parseFloat( window.getComputedStyle( lista ).columnGap ) || 0;
			// Avanza de a dos círculos.
			return item ? ( item.offsetWidth + gap ) * 2 : lista.clientWidth * 0.6;
		}

		function actualizar() {
			// Margen de 24 px porque el "imán" del scroll puede dejar la lista unos píxeles corrida.
			var max = lista.scrollWidth - lista.clientWidth - 24;
			prev.disabled = lista.scrollLeft <= 24;
			next.disabled = lista.scrollLeft >= max;
		}

		prev.addEventListener( 'click', function () {
			lista.scrollBy( { left: -paso(), behavior: 'smooth' } );
		} );
		next.addEventListener( 'click', function () {
			lista.scrollBy( { left: paso(), behavior: 'smooth' } );
		} );
		lista.addEventListener( 'scroll', actualizar, { passive: true } );
		window.addEventListener( 'resize', actualizar );
		actualizar();
	} );

	/* ---------- 3. Agregar al carrito por AJAX ---------- */

	var aviso = null;
	var timerAviso = null;

	function mostrarAviso( texto, conLink ) {
		if ( ! aviso ) {
			aviso = document.createElement( 'div' );
			aviso.className = 'aviso-flotante';
			aviso.setAttribute( 'role', 'status' );
			body.appendChild( aviso );
		}
		aviso.innerHTML = '';
		var p = document.createElement( 'span' );
		p.textContent = texto;
		aviso.appendChild( p );
		if ( conLink && cfg.cartUrl ) {
			var a = document.createElement( 'a' );
			a.href = cfg.cartUrl;
			a.textContent = cfg.i18n.verCarrito;
			aviso.appendChild( a );
		}
		aviso.classList.add( 'is-visible' );
		clearTimeout( timerAviso );
		timerAviso = setTimeout( function () {
			aviso.classList.remove( 'is-visible' );
		}, 3500 );
	}

	function actualizarFragmentos( fragments ) {
		if ( ! fragments ) {
			return;
		}
		Object.keys( fragments ).forEach( function ( selector ) {
			document.querySelectorAll( selector ).forEach( function ( el ) {
				var tmp = document.createElement( 'div' );
				tmp.innerHTML = fragments[ selector ];
				var nuevo = tmp.firstElementChild;
				if ( nuevo ) {
					el.replaceWith( nuevo );
					if ( nuevo.classList.contains( 'contador-carrito' ) ) {
						requestAnimationFrame( function () {
							nuevo.classList.add( 'is-salto' );
						} );
					}
				}
			} );
		} );
	}

	document.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest( '.js-agregar' );
		if ( ! btn || ! cfg.addToCartUrl ) {
			return;
		}
		e.preventDefault();
		if ( btn.classList.contains( 'is-cargando' ) ) {
			return;
		}
		btn.classList.add( 'is-cargando' );

		var datos = new FormData();
		datos.append( 'product_id', btn.dataset.productId );
		datos.append( 'quantity', '1' );

		fetch( cfg.addToCartUrl, { method: 'POST', body: datos, credentials: 'same-origin' } )
			.then( function ( r ) {
				return r.json();
			} )
			.then( function ( res ) {
				if ( ! res || res.error ) {
					// WooCommerce pide ir al producto (ej. falta elegir una opción).
					if ( res && res.product_url ) {
						window.location = res.product_url;
						return;
					}
					throw new Error( 'carrito' );
				}
				actualizarFragmentos( res.fragments );
				btn.classList.add( 'is-agregado' );
				setTimeout( function () {
					btn.classList.remove( 'is-agregado' );
				}, 1600 );
				mostrarAviso( cfg.i18n.agregado, true );
			} )
			.catch( function () {
				mostrarAviso( cfg.i18n.error, false );
			} )
			.finally( function () {
				btn.classList.remove( 'is-cargando' );
			} );
	} );

	/* ---------- 4. Animaciones de entrada ---------- */

	var sinMovimiento = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	// Mismos bloques que en main.css (sección 12).
	var ANIMADOS = [
		'.hero__texto > *', '.beneficio', '.seccion__sol', '.titulo-seccion', '.categorias__lista > li',
		'.filtros', '.card-producto', '.card-combo', '.newsletter__titulo', '.newsletter__bajada', '.newsletter__form',
		'.footer__marca', '.footer__col', '.titulo-pagina', '.paso', '.mate-yerbas__texto .texto-grande', '.link-flecha',
		'.foto-redondeada', '.historia__texto > p', '.historia__firma', '.cabecera-pagina > *',
		'.contacto__form', '.contacto__datos', '.mapa'
	].join( ',' );

	// Estos animan una sola vez (al entrar); después quedan quietos.
	var UNA_VEZ = '.card-producto, .card-combo';

	function retraso( el ) {
		var hermanos = Array.prototype.filter.call( el.parentElement.children, function ( c ) {
			return c.matches( ANIMADOS );
		} );
		return Math.min( Math.max( hermanos.indexOf( el ), 0 ), 8 ) * 80;
	}

	function entrar( el ) {
		var ms = retraso( el );
		el.style.transitionDelay = ms ? ms + 'ms' : '';
		el.classList.add( 'is-in' );
		// El retraso solo sirve para la entrada: después se saca para que el hover responda al instante.
		clearTimeout( el._raigalT );
		el._raigalT = setTimeout( function () {
			el.style.transitionDelay = '';
		}, ms + 1000 );
	}

	if ( ! sinMovimiento && 'IntersectionObserver' in window ) {
		var observador = new IntersectionObserver( function ( entradas ) {
			entradas.forEach( function ( e ) {
				var el = e.target;
				// Arriba de la pantalla = entra (o se fue) por arriba.
				el.dataset.dir = e.boundingClientRect.top < 0 ? 'arriba' : 'abajo';
				if ( e.isIntersecting ) {
					entrar( el );
					if ( el.matches( UNA_VEZ ) ) {
						observador.unobserve( el );
					}
				} else if ( ! el.matches( UNA_VEZ ) ) {
					el.classList.remove( 'is-in' );
				}
			} );
		}, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' } );

		document.querySelectorAll( ANIMADOS ).forEach( function ( el ) {
			observador.observe( el );
		} );

		window.RAIGAL_ANIM = {
			// Cards que llegan por AJAX: entran enseguida, de a una.
			entrarAhora: function ( lista ) {
				Array.prototype.forEach.call( lista, function ( el, i ) {
					el.dataset.dir = 'abajo';
					setTimeout( function () {
						el.classList.add( 'is-in' );
					}, 30 + i * 70 );
				} );
			}
		};
	} else {
		document.documentElement.classList.remove( 'js-anim' );
		window.RAIGAL_ANIM = { entrarAhora: function () {} };
	}

	/* ---------- 5. Parallax de las fotografías ---------- */
	// Cada foto se ubica con medidas exactas dentro de su marco y se desliza mientras
	// se hace scroll. En reposo se ve EXACTAMENTE el encuadre del diseño (el
	// object-position del CSS). Si a la foto no le sobra alto para moverse, se agranda
	// un poco desde su punto de interés, así nunca queda cortado lo importante
	// (por ejemplo, la boca del mate) y no aparecen bordes vacíos.
	//
	// Recorrido: hero = 35 % de su alto (la foto baja más lento que la página),
	// banners = ±18 %, fotos de las páginas = ±9 %.

	var fotos = Array.prototype.slice.call( document.querySelectorAll( '[data-parallax]' ) );

	function recorrido( img ) {
		if ( img.dataset.parallax === 'hero' ) {
			return 0.35;
		}
		return img.closest( '.banner' ) ? 0.18 : 0.09;
	}

	var ZOOM_MAX = 1.15; // si a la foto no le sobra alto, se agranda como mucho un 15 % desde su punto de interés

	function medirFoto( img ) {
		var marco = img.parentElement;
		var cW = marco.clientWidth;
		var cH = marco.clientHeight;
		var nW = img.naturalWidth;
		var nH = img.naturalHeight;
		img._px = null;
		if ( ! cW || ! cH || ! nW || ! nH ) {
			return;
		}

		// Encuadre del diseño: el object-position del CSS (sin los estilos de este script).
		img.style.cssText = '';
		var pos = window.getComputedStyle( img ).objectPosition.split( ' ' );
		var fx = parseFloat( pos[0] ) / 100;
		var fy = parseFloat( pos[1] || pos[0] ) / 100;
		fx = isNaN( fx ) ? 0.5 : fx;
		fy = isNaN( fy ) ? 0.5 : fy;

		// Tamaño con object-fit: cover. El punto (fx, fy) de la foto cae en el punto (fx, fy) del marco.
		var s0 = Math.max( cW / nW, cH / nH );
		var W0 = nW * s0;
		var H0 = nH * s0;
		var focoY = fy * cH;
		var hero = img.dataset.parallax === 'hero';
		var D = cH * recorrido( img );

		// ¿Cuánto hay que agrandar para que alcance el recorrido sin dejar bordes?
		var z = 1;
		if ( fy > 0 ) {
			z = Math.max( z, ( focoY + D ) / ( fy * H0 ) );
		}
		if ( ! hero && fy < 1 ) {
			z = Math.max( z, ( cH - focoY + D ) / ( ( 1 - fy ) * H0 ) );
		}
		z = Math.min( z, ZOOM_MAX );

		var W = W0 * z;
		var H = H0 * z;
		var top = focoY - fy * H;
		var left = fx * cW - fx * W;

		// Si con el zoom máximo no alcanza, se achica el recorrido (nunca se ven bordes).
		D = Math.min( D, -top );
		if ( ! hero ) {
			D = Math.min( D, top + H - cH );
		}
		D = Math.max( D, 0 );

		img.style.cssText =
			'left:' + left.toFixed( 1 ) + 'px;top:' + top.toFixed( 1 ) + 'px;' +
			'width:' + W.toFixed( 1 ) + 'px;height:' + H.toFixed( 1 ) + 'px;';
		img._px = { D: D, hero: hero };
	}

	function moverFotos() {
		var vh = window.innerHeight;
		fotos.forEach( function ( img ) {
			if ( ! img._px ) {
				return;
			}
			var r = img.parentElement.getBoundingClientRect();
			if ( r.bottom < -80 || r.top > vh + 80 ) {
				return;
			}
			var p;
			if ( img._px.hero ) {
				// 0 al cargar (encuadre original) → 1 cuando el hero salió por arriba.
				p = Math.min( Math.max( -r.top / r.height, 0 ), 1 );
			} else {
				// -1 entrando por abajo, 0 en el centro de la pantalla, 1 saliendo por arriba.
				p = ( vh / 2 - ( r.top + r.height / 2 ) ) / ( ( vh + r.height ) / 2 );
				p = Math.min( Math.max( p, -1 ), 1 );
			}
			img.style.transform = 'translate3d(0,' + ( p * img._px.D ).toFixed( 1 ) + 'px,0)';
		} );
		esperando = false;
	}

	var esperando = false;
	function pedirCuadro() {
		if ( ! esperando ) {
			esperando = true;
			requestAnimationFrame( moverFotos );
		}
	}

	function prepararFotos() {
		fotos.forEach( medirFoto );
		moverFotos();
	}

	if ( fotos.length && ! sinMovimiento ) {
		document.documentElement.classList.add( 'con-parallax' );
		fotos.forEach( function ( img ) {
			if ( ! img.complete ) {
				img.addEventListener( 'load', function () {
					medirFoto( img );
					moverFotos();
				} );
			}
		} );
		prepararFotos();
		window.addEventListener( 'scroll', pedirCuadro, { passive: true } );
		var timerResize;
		window.addEventListener( 'resize', function () {
			clearTimeout( timerResize );
			timerResize = setTimeout( prepararFotos, 120 );
		} );
	}
}() );
