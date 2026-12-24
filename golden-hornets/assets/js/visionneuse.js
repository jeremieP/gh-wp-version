/**
 * Visionneuse d'images : galeries du site et blocs Galerie des pages et articles.
 *
 * Clavier : flèches, Début, Fin, Échap. Mobile : glisser à gauche ou à droite.
 */
( function () {
	const text = window.ghVisionneuse || {};
	let dialog, image, caption, counter, previous, next;
	let photos = [];
	let index = 0;

	function button( name, label, onClick ) {
		const element = document.createElement( 'button' );
		element.type = 'button';
		element.setAttribute( 'aria-label', label );
		const icon = document.createElement( 'span' );
		icon.className = 'gh-visionneuse__icone gh-visionneuse__icone--' + name;
		element.append( icon );
		element.addEventListener( 'click', onClick );
		return element;
	}

	function build() {
		dialog = document.createElement( 'dialog' );
		dialog.className = 'gh-visionneuse';
		dialog.setAttribute( 'aria-label', text.titre );

		const top = document.createElement( 'div' );
		top.className = 'gh-visionneuse__haut';
		counter = document.createElement( 'span' );
		counter.setAttribute( 'aria-live', 'polite' );
		top.append( counter, button( 'fermer', text.fermer, () => dialog.close() ) );

		const stage = document.createElement( 'div' );
		stage.className = 'gh-visionneuse__scene';
		image = document.createElement( 'img' );
		image.draggable = false;
		image.addEventListener( 'load', () => image.classList.remove( 'en-chargement' ) );
		image.addEventListener( 'error', () => image.classList.remove( 'en-chargement' ) );
		previous = button( 'precedent', text.precedent, () => show( index - 1 ) );
		next = button( 'suivant', text.suivant, () => show( index + 1 ) );
		previous.classList.add( 'gh-visionneuse__fleche', 'gh-visionneuse__fleche--precedent' );
		next.classList.add( 'gh-visionneuse__fleche', 'gh-visionneuse__fleche--suivant' );
		stage.append( previous, image, next );

		caption = document.createElement( 'div' );
		caption.className = 'gh-visionneuse__legende';

		dialog.append( top, stage, caption );
		document.body.append( dialog );

		// Un clic à côté de la photo ferme la visionneuse.
		stage.addEventListener( 'click', ( event ) => event.target === stage && dialog.close() );

		dialog.addEventListener( 'keydown', ( event ) => {
			const target = { ArrowLeft: index - 1, ArrowRight: index + 1, Home: 0, End: photos.length - 1 }[ event.key ];
			if ( target !== undefined ) {
				event.preventDefault();
				show( target );
			}
		} );

		let startX = null;
		let startY = null;
		stage.addEventListener( 'touchstart', ( event ) => {
			const single = event.touches.length === 1;
			startX = single ? event.touches[ 0 ].clientX : null;
			startY = single ? event.touches[ 0 ].clientY : null;
		}, { passive: true } );
		stage.addEventListener( 'touchend', ( event ) => {
			if ( startX === null ) {
				return;
			}
			const deltaX = event.changedTouches[ 0 ].clientX - startX;
			const deltaY = event.changedTouches[ 0 ].clientY - startY;
			if ( Math.abs( deltaX ) > 50 && Math.abs( deltaX ) > Math.abs( deltaY ) ) {
				show( index + ( deltaX < 0 ? 1 : -1 ) );
			}
			startX = null;
		} );

		dialog.addEventListener( 'close', () => {
			document.documentElement.style.overflow = '';
			image.removeAttribute( 'src' );
		} );
	}

	function show( target ) {
		index = ( target + photos.length ) % photos.length;
		const photo = photos[ index ];
		image.classList.add( 'en-chargement' );
		image.src = photo.src;
		image.alt = photo.alt || '';
		if ( image.complete ) {
			image.classList.remove( 'en-chargement' );
		}
		caption.textContent = photo.legende || '';
		counter.textContent = photos.length > 1 ? index + 1 + ' / ' + photos.length : '';

		// Précharge les photos voisines.
		[ index - 1, index + 1 ].forEach( ( near ) => {
			new Image().src = photos[ ( near + photos.length ) % photos.length ].src;
		} );
	}

	function open( list, start ) {
		if ( ! dialog ) {
			build();
		}
		photos = list;
		previous.hidden = next.hidden = photos.length < 2;
		previous.style.display = next.style.display = photos.length < 2 ? 'none' : '';
		show( start );
		document.documentElement.style.overflow = 'hidden';
		dialog.showModal();
	}

	// Galeries du site : toutes les photos, y compris celles des autres pages.
	document.querySelectorAll( '[data-visionneuse]' ).forEach( ( gallery ) => {
		const list = JSON.parse( gallery.querySelector( '.gh-photos__donnees' ).textContent );
		gallery.addEventListener( 'click', ( event ) => {
			const link = event.target.closest( '.gh-photo' );
			if ( link && ! event.ctrlKey && ! event.metaKey && ! event.shiftKey ) {
				event.preventDefault();
				open( list, Number( link.dataset.index ) );
			}
		} );
	} );

	// Blocs Galerie dans les pages et articles.
	const isImage = ( url ) => /\.(avif|gif|jpe?g|png|webp)(\?.*)?$/i.test( url );

	function largestSource( img ) {
		const sources = ( img.getAttribute( 'srcset' ) || '' )
			.split( /,\s+/ )
			.map( ( part ) => part.trim().split( /\s+/ ) )
			.filter( ( part ) => part[ 1 ]?.endsWith( 'w' ) )
			.sort( ( a, b ) => parseInt( b[ 1 ], 10 ) - parseInt( a[ 1 ], 10 ) );
		return sources[ 0 ]?.[ 0 ] || img.currentSrc || img.src;
	}

	document.querySelectorAll( '.wp-block-gallery' ).forEach( ( gallery ) => {
		const items = [];
		gallery.querySelectorAll( '.wp-block-image' ).forEach( ( figure ) => {
			const img = figure.querySelector( 'img' );
			const link = figure.querySelector( 'a' );
			// Respecte les liens personnalisés et l'agrandissement natif de WordPress.
			if ( ! img || figure.hasAttribute( 'data-wp-interactive' ) || ( link && ! isImage( link.href ) ) ) {
				return;
			}
			items.push( {
				img,
				trigger: link || img,
				src: link ? link.href : largestSource( img ),
				alt: img.alt,
				legende: figure.querySelector( 'figcaption' )?.textContent.trim() || '',
			} );
		} );

		items.forEach( ( item, position ) => {
			item.img.classList.add( 'gh-agrandissable' );
			if ( item.trigger === item.img ) {
				item.img.tabIndex = 0;
				item.img.setAttribute( 'role', 'button' );
				item.img.setAttribute( 'aria-label', item.alt ? text.ouvrir + ' : ' + item.alt : text.ouvrir );
				item.img.addEventListener( 'keydown', ( event ) => {
					if ( event.key === 'Enter' || event.key === ' ' ) {
						event.preventDefault();
						open( items, position );
					}
				} );
			}
			item.trigger.addEventListener( 'click', ( event ) => {
				if ( ! event.ctrlKey && ! event.metaKey && ! event.shiftKey ) {
					event.preventDefault();
					open( items, position );
				}
			} );
		} );
	} );
} )();
