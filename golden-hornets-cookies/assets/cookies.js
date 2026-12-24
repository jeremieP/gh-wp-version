/**
 * Consentement aux cookies : bandeau, fenêtre de choix, activation des contenus acceptés.
 *
 * Pour les autres scripts :
 * - ghCookies.accepte( 'mesure' ) indique si une catégorie est acceptée ;
 * - ghCookies.ouvrir() ouvre la fenêtre de choix ;
 * - l'événement « ghc:choix » est émis sur document à chaque choix.
 */
( function () {
	const config = window.ghCookiesConfig;
	const bandeau = document.getElementById( 'ghc-bandeau' );
	const fenetre = document.getElementById( 'ghc-fenetre' );
	if ( ! config || ! bandeau || ! fenetre ) {
		return;
	}

	const rappel = document.getElementById( 'ghc-rappel' );
	const message = document.getElementById( 'ghc-message' );
	const bascules = Array.from( fenetre.querySelectorAll( '.ghc-bascule' ) );

	// Cookies que les services connus déposent sur notre domaine, en plus de ceux des réglages.
	const connus = {
		contenus: [],
		mesure: [ '_ga*', '_gid', '_gat*', '_pk_*', '_hj*', '_clck', '_clsk' ],
		marketing: [ '_fbp', '_fbc', '_gcl_*', '_ttp', '_twclid' ],
	};

	/* ---------- Choix enregistré ---------- */

	// Format : révision.date.catégories, par exemple « 1.20261224.contenus-mesure ».
	function lire() {
		const ligne = document.cookie.split( '; ' ).find( ( c ) => c.startsWith( config.cookie + '=' ) );
		if ( ! ligne ) {
			return null;
		}
		const [ revision, , categories = '' ] = ligne.slice( config.cookie.length + 1 ).split( '.' );
		if ( Number( revision ) !== config.revision ) {
			return null;
		}
		return categories.split( '-' ).filter( ( c ) => config.actives.includes( c ) );
	}

	let choix = lire();
	const accepte = ( categorie ) => !! choix && choix.includes( categorie );

	function enregistrer( categories ) {
		const retirees = ( choix || [] ).filter( ( c ) => ! categories.includes( c ) );
		choix = categories;

		const d = new Date();
		const date = [ d.getFullYear(), d.getMonth() + 1, d.getDate() ].map( ( n ) => String( n ).padStart( 2, '0' ) ).join( '' );
		document.cookie = `${ config.cookie }=${ config.revision }.${ date }.${ categories.join( '-' ) }; path=/; max-age=${ config.secondes }; SameSite=Lax${ location.protocol === 'https:' ? '; Secure' : '' }`;

		// Le serveur repose le même cookie, car Safari limite à 7 jours ceux écrits en JavaScript.
		const envoi = fetch( config.api, {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify( { categories, revision: config.revision } ),
			keepalive: true,
		} ).catch( () => {} );

		masquer();
		transmettre();
		document.dispatchEvent( new CustomEvent( 'ghc:choix', { detail: { categories: categories.slice() } } ) );

		if ( retirees.length ) {
			// Un script déjà lancé ne peut pas être arrêté : on efface ses cookies et on recharge.
			retirees.forEach( effacer );
			Promise.race( [ envoi, new Promise( ( fin ) => setTimeout( fin, 1500 ) ) ] ).then( () => location.reload() );
			return;
		}
		message.textContent = config.textes.enregistre;
		activer();
	}

	function effacer( categorie ) {
		const motifs = connus[ categorie ].concat( config.aEffacer[ categorie ] || [] );
		const noms = document.cookie.split( '; ' ).map( ( c ) => c.split( '=' )[ 0 ] );
		const parties = location.hostname.split( '.' );
		noms.filter( ( nom ) => nom !== config.cookie && motifs.some( ( m ) => ( m.endsWith( '*' ) ? m.length > 1 && nom.startsWith( m.slice( 0, -1 ) ) : nom === m ) ) ).forEach( ( nom ) => {
			document.cookie = `${ nom }=; path=/; max-age=0`;
			for ( let i = 0; i < parties.length - 1; i++ ) {
				document.cookie = `${ nom }=; path=/; domain=${ parties.slice( i ).join( '.' ) }; max-age=0`;
			}
		} );
	}

	// Relais vers l'extension WP Consent API, si elle est installée.
	function transmettre() {
		if ( typeof window.wp_set_consent !== 'function' || ! choix ) {
			return;
		}
		const correspondances = { functional: true, preferences: accepte( 'contenus' ), statistics: accepte( 'mesure' ), 'statistics-anonymous': accepte( 'mesure' ), marketing: accepte( 'marketing' ) };
		Object.keys( correspondances ).forEach( ( cle ) => window.wp_set_consent( cle, correspondances[ cle ] ? 'allow' : 'deny' ) );
	}

	/* ---------- Bandeau et fenêtre ---------- */

	function reserver() {
		document.documentElement.style.scrollPaddingBottom = bandeau.hidden ? '' : bandeau.offsetHeight + 32 + 'px';
	}

	function masquer() {
		const avaitFocus = bandeau.contains( document.activeElement ) || fenetre.open;
		bandeau.hidden = true;
		if ( fenetre.open ) {
			fenetre.close();
		}
		if ( rappel ) {
			rappel.hidden = false;
		}
		reserver();
		// Le bouton cliqué vient de disparaître : on évite de perdre la position au clavier.
		if ( avaitFocus && ( ! document.activeElement || document.activeElement === document.body || bandeau.contains( document.activeElement ) ) ) {
			const cible = document.querySelector( 'main' ) || document.body;
			if ( ! cible.hasAttribute( 'tabindex' ) ) {
				cible.setAttribute( 'tabindex', '-1' );
			}
			cible.focus( { preventScroll: true } );
		}
	}

	function ouvrir() {
		bascules.forEach( ( b ) => ( b.checked = accepte( b.value ) ) );
		if ( ! fenetre.open ) {
			fenetre.showModal();
		}
	}

	const actions = {
		accepter: () => enregistrer( config.actives.slice() ),
		refuser: () => enregistrer( [] ),
		enregistrer: () => enregistrer( bascules.filter( ( b ) => b.checked ).map( ( b ) => b.value ) ),
		ouvrir,
		fermer: () => fenetre.close(),
	};

	document.addEventListener( 'click', ( event ) => {
		const declencheur = event.target.closest( '[data-ghc-action], a[href$="#gerer-cookies"]' );
		if ( declencheur ) {
			event.preventDefault();
			( actions[ declencheur.dataset.ghcAction ] || ouvrir )();
		} else if ( event.target === fenetre ) {
			fenetre.close();
		}
	} );
	// Entrée dans la fenêtre ne doit pas la fermer sans enregistrer.
	fenetre.querySelector( 'form' ).addEventListener( 'submit', ( event ) => {
		event.preventDefault();
		actions.enregistrer();
	} );
	window.addEventListener( 'resize', reserver );

	/* ---------- Contenus en attente ---------- */

	// Les scripts sont lancés l'un après l'autre, dans l'ordre de la page.
	let file = Promise.resolve();

	function lancerScript( ancien, emplacement ) {
		file = file.then( () => new Promise( ( suite ) => {
			const script = document.createElement( 'script' );
			Array.from( ancien.attributes ).forEach( ( { name, value } ) => {
				if ( name !== 'type' && ! name.startsWith( 'data-ghc-' ) ) {
					script.setAttribute( name, value );
				}
			} );
			const type = ancien.dataset.ghcType || ( ancien.type === 'text/plain' ? '' : ancien.type );
			if ( type ) {
				script.type = type;
			}
			const src = ancien.dataset.ghcSrc || ancien.getAttribute( 'src' );
			script.textContent = ancien.textContent;
			if ( src ) {
				script.addEventListener( 'load', suite );
				script.addEventListener( 'error', suite );
				script.src = src;
			}
			emplacement( script );
			if ( ! src ) {
				suite();
			}
		} ) );
	}

	function afficherCadre( cadre ) {
		const substitut = cadre.ghcSubstitut;
		cadre.src = cadre.dataset.ghcSrc;
		cadre.removeAttribute( 'data-ghc-src' );
		if ( substitut ) {
			substitut.remove();
		}
	}

	function activer() {
		document.querySelectorAll( '[data-ghc-categorie]' ).forEach( ( element ) => {
			if ( ! accepte( element.dataset.ghcCategorie ) ) {
				return;
			}
			if ( element.tagName === 'SCRIPT' ) {
				element.removeAttribute( 'data-ghc-categorie' );
				lancerScript( element, ( script ) => element.replaceWith( script ) );
			} else if ( element.dataset.ghcSrc ) {
				afficherCadre( element );
			}
		} );

		document.querySelectorAll( 'template[data-ghc-scripts]' ).forEach( ( modele ) => {
			if ( ! accepte( modele.dataset.ghcScripts ) ) {
				return;
			}
			const contenu = modele.content;
			const scripts = Array.from( contenu.querySelectorAll( 'script' ) );
			scripts.forEach( ( script ) => script.remove() );
			contenu.querySelectorAll( '[data-ghc-src]' ).forEach( ( e ) => ( e.src = e.dataset.ghcSrc ) );
			modele.replaceWith( contenu );
			scripts.forEach( ( script ) => lancerScript( script, ( nouveau ) => document.body.append( nouveau ) ) );
		} );
	}

	function creerBouton( texte, contour, action ) {
		const bouton = document.createElement( 'button' );
		bouton.type = 'button';
		bouton.className = 'ghc-bouton' + ( contour ? ' ghc-bouton--contour' : '' );
		bouton.textContent = texte;
		bouton.addEventListener( 'click', action );
		return bouton;
	}

	// Affiche un encart à la place de chaque cadre externe bloqué.
	function remplacerCadres() {
		document.querySelectorAll( 'iframe[data-ghc-src]' ).forEach( ( cadre ) => {
			// Cadres invisibles, et articles d'autres sites WordPress qui affichent déjà un lien.
			if ( cadre.classList.contains( 'wp-embedded-content' ) || cadre.width === '0' || cadre.height === '0' || cadre.style.display === 'none' ) {
				return;
			}
			const service = cadre.dataset.ghcService;
			const substitut = document.createElement( 'div' );
			substitut.className = 'ghc-substitut';

			const titre = document.createElement( 'p' );
			titre.className = 'ghc-substitut__titre';
			titre.textContent = config.textes.titre.replace( '%s', service ) + ( cadre.title ? ' : ' + cadre.title : '' );
			const texte = document.createElement( 'p' );
			texte.textContent = config.textes.texte.replace( '%s', service );

			const boutons = document.createElement( 'div' );
			boutons.className = 'ghc-boutons';
			const montrer = () => {
				cadre.setAttribute( 'tabindex', '-1' );
				cadre.focus();
				cadre.removeAttribute( 'tabindex' );
			};
			boutons.append( creerBouton( config.textes.afficher, false, () => {
				afficherCadre( cadre );
				montrer();
			} ) );
			const categorie = cadre.dataset.ghcCategorie;
			if ( categorie === 'contenus' && config.actives.includes( categorie ) ) {
				boutons.append( creerBouton( config.textes.toujours, true, () => {
					enregistrer( config.actives.filter( ( c ) => c === categorie || accepte( c ) ) );
					montrer();
				} ) );
			}

			substitut.append( titre, texte, boutons );
			cadre.ghcSubstitut = substitut;
			cadre.before( substitut );
		} );
	}

	/* ---------- Démarrage ---------- */

	window.ghCookies = { accepte, ouvrir };
	window.wp_consent_type = 'optin';

	activer();
	remplacerCadres();
	transmettre();
	if ( choix ) {
		if ( rappel ) {
			rappel.hidden = false;
		}
	} else if ( config.actives.length ) {
		bandeau.hidden = false;
		reserver();
	} else if ( rappel ) {
		// Aucune catégorie facultative : rien à demander, mais la liste reste consultable.
		rappel.hidden = false;
	}
} )();
