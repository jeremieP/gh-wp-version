/**
 * Compte à rebours de la page de maintenance.
 */
( function () {
	const timer = document.querySelector( '.gh-rebours' );
	if ( ! timer ) {
		return;
	}

	const end = Number( timer.dataset.fin ) * 1000;
	const units = timer.querySelectorAll( 'b' );

	function update() {
		const left = Math.max( 0, Math.floor( ( end - Date.now() ) / 1000 ) );
		const values = [ Math.floor( left / 86400 ), Math.floor( left / 3600 ) % 24, Math.floor( left / 60 ) % 60, left % 60 ];
		values.forEach( ( value, index ) => {
			units[ index ].textContent = String( value ).padStart( 2, '0' );
		} );
		if ( ! left ) {
			clearInterval( interval );
		}
	}

	const interval = setInterval( update, 1000 );
	update();
} )();
