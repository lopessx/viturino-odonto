/* global wp, jQuery */
/**
 * File customizer.js.
 *
 * Theme Customizer enhancements for a better user experience.
 *
 * Contains handlers to make Theme Customizer preview reload changes asynchronously.
 */

( function( $ ) {
	// Site title and description.
	wp.customize( 'blogname', function( value ) {
		value.bind( function( to ) {
			$( '.site-title a' ).text( to );
		} );
	} );
	wp.customize( 'blogdescription', function( value ) {
		value.bind( function( to ) {
			$( '.site-description' ).text( to );
		} );
	} );

	// Header text color.
	wp.customize( 'header_textcolor', function( value ) {
		value.bind( function( to ) {
			if ( 'blank' === to ) {
				$( '.site-title, .site-description' ).css( {
					clip: 'rect(1px, 1px, 1px, 1px)',
					position: 'absolute',
				} );
			} else {
				$( '.site-title, .site-description' ).css( {
					clip: 'auto',
					position: 'relative',
				} );
				$( '.site-title a, .site-description' ).css( {
					color: to,
				} );
			}
		} );
	} );

	// Front page hero title
	wp.customize( 'viturino_hero_title', function( value ) {
		value.bind( function( to ) {
			$( '.hero-title' ).text( to );
		} );
	} );

	// Front page hero text
	wp.customize( 'viturino_hero_text', function( value ) {
		value.bind( function( to ) {
			$( '.hero-description' ).html( to );
		} );
	} );

	// Phone
	wp.customize( 'viturino_phone', function( value ) {
		value.bind( function( to ) {
			$( '.front-cta .button.primary' ).attr( 'href', 'tel:' + to );
		} );
	} );

	// Address
	wp.customize( 'viturino_address', function( value ) {
		value.bind( function( to ) {
			$( '#location-address' ).text( to );
		} );
	} );

	// Hours
	wp.customize( 'viturino_hours', function( value ) {
		value.bind( function( to ) {
			$( '.location-details .hours span' ).text( to );
		} );
	} );
}( jQuery ) );
