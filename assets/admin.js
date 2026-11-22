/**
 * Evolurise Scoped API Keys for WooCommerce: key policy screen.
 * Asks for confirmation before removing a key's policy.
 *
 * Strings come from wp_localize_script() as window.evosakAdmin.
 */
( function () {
	'use strict';

	var i18n = window.evosakAdmin || {};

	document.querySelectorAll( '.evosak-confirm-delete' ).forEach( function ( form ) {
		form.addEventListener( 'submit', function ( event ) {
			if ( ! window.confirm( i18n.confirmDelete ) ) {
				event.preventDefault();
			}
		} );
	} );
}() );
