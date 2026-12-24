/**
 * Menu principal : ouverture sur mobile et sous-menus au clavier.
 */
( function () {
	document.documentElement.classList.add( 'gh-js' );

	const burger = document.querySelector( '.gh-entete__burger' );
	const nav = document.getElementById( 'gh-navigation' );
	if ( ! nav ) {
		return;
	}

	const desktop = window.matchMedia( '(min-width: 1024px)' );
	const items = nav.querySelectorAll( '.gh-menu > .menu-item-has-children' );

	function setItem( item, open ) {
		item.classList.toggle( 'est-ouvert', open );
		item.querySelector( '.gh-menu__bascule' )?.setAttribute( 'aria-expanded', String( open ) );
	}

	function closeItems( except ) {
		items.forEach( ( item ) => item !== except && setItem( item, false ) );
	}

	function setNav( open ) {
		nav.classList.toggle( 'est-ouverte', open );
		burger.setAttribute( 'aria-expanded', String( open ) );
	}

	burger.addEventListener( 'click', () => setNav( burger.getAttribute( 'aria-expanded' ) !== 'true' ) );

	items.forEach( ( item ) => {
		item.querySelector( '.gh-menu__bascule' )?.addEventListener( 'click', () => {
			const open = ! item.classList.contains( 'est-ouvert' );
			closeItems( item );
			setItem( item, open );
		} );
		item.addEventListener( 'mouseleave', () => item.classList.remove( 'est-ferme' ) );
		item.addEventListener( 'focusout', ( event ) => {
			if ( desktop.matches && ! item.contains( event.relatedTarget ) ) {
				setItem( item, false );
			}
		} );
	} );

	document.addEventListener( 'click', ( event ) => {
		if ( desktop.matches && ! nav.contains( event.target ) ) {
			closeItems();
		}
	} );

	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key !== 'Escape' ) {
			return;
		}
		const open = nav.querySelector( '.est-ouvert' );
		if ( open ) {
			setItem( open, false );
			open.querySelector( '.gh-menu__bascule' ).focus();
		} else if ( burger.getAttribute( 'aria-expanded' ) === 'true' ) {
			setNav( false );
			burger.focus();
		}
		// Ferme aussi un sous-menu ouvert au survol.
		nav.querySelector( '.gh-menu > li:hover' )?.classList.add( 'est-ferme' );
	} );

	desktop.addEventListener( 'change', () => {
		closeItems();
		setNav( false );
	} );
} )();
