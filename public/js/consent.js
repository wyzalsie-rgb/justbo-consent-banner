/* Justbo Consent Banner — consent.js */
(function () {
	'use strict';

	const cfg        = window.jcbConfig || {};
	const STORAGE_KEY = 'jcb_consent';
	const expiry     = cfg.expiry  || 365;
	const version    = cfg.version || '1.0';
	const ajaxUrl    = cfg.ajaxUrl || '';
	const nonce      = cfg.nonce   || '';

	function setCookie( value ) {
		const d = new Date();
		d.setDate( d.getDate() + expiry );
		document.cookie = STORAGE_KEY + '=' + encodeURIComponent( JSON.stringify( value ) ) +
			';expires=' + d.toUTCString() + ';path=/;SameSite=Lax';
	}

	function getSaved() {
		try {
			const raw = localStorage.getItem( STORAGE_KEY );
			if ( raw ) return JSON.parse( raw );
		} catch (_) {}
		return null;
	}

	function save( consent ) {
		const data = Object.assign( {}, consent, { _version: version } );
		try { localStorage.setItem( STORAGE_KEY, JSON.stringify( data ) ); } catch (_) {}
		setCookie( data );
		logToServer( consent );
		document.dispatchEvent( new CustomEvent( 'wcc:consent', { detail: consent } ) );
	}

	function logToServer( consent ) {
		if ( ! ajaxUrl ) return;
		const body = new URLSearchParams( {
			action:    'jcb_log_consent',
			consent:   JSON.stringify( consent ),
			version:   version,
			_wpnonce:  nonce,
		} );
		fetch( ajaxUrl, { method: 'POST', body, credentials: 'same-origin' } ).catch( function () {} );
	}

	function applyConsent( consent ) {
		if ( typeof gtag !== 'function' ) return;
		gtag( 'consent', 'update', {
			analytics_storage:   consent.analytics  ? 'granted' : 'denied',
			ad_storage:          consent.advertising ? 'granted' : 'denied',
			ad_user_data:        consent.advertising ? 'granted' : 'denied',
			ad_personalization:  consent.advertising ? 'granted' : 'denied',
		} );
	}

	function hideBanner() {
		const banner = document.getElementById( 'wcc-banner' );
		if ( banner ) {
			banner.classList.add( 'wcc-hidden' );
			setTimeout( function () { banner.remove(); }, 400 );
		}
	}

	function acceptAll() {
		const consent = { functional: true, analytics: true, advertising: true };
		save( consent );
		applyConsent( consent );
		hideBanner();
	}

	function rejectAll() {
		const consent = { functional: true, analytics: false, advertising: false };
		save( consent );
		applyConsent( consent );
		hideBanner();
	}

	function saveCustom() {
		const consent = {
			functional:  true,
			analytics:   !! ( document.getElementById( 'wcc-analytics' ) || {} ).checked,
			advertising: !! ( document.getElementById( 'wcc-advertising' ) || {} ).checked,
		};
		save( consent );
		applyConsent( consent );
		hideBanner();
	}

	function toggleCustomize() {
		const panel = document.getElementById( 'wcc-customize-panel' );
		if ( panel ) panel.hidden = ! panel.hidden;
	}

	function init() {
		const saved = getSaved();

		if ( saved && saved._version === version ) {
			applyConsent( saved );
			return;
		}

		const banner = document.getElementById( 'wcc-banner' );
		if ( ! banner ) return;

		banner.querySelector( '.wcc-btn-accept' )   ?.addEventListener( 'click', acceptAll );
		banner.querySelector( '.wcc-btn-reject' )   ?.addEventListener( 'click', rejectAll );
		banner.querySelector( '.wcc-btn-customize' )?.addEventListener( 'click', toggleCustomize );
		banner.querySelector( '.wcc-btn-save' )     ?.addEventListener( 'click', saveCustom );

		requestAnimationFrame( function () { banner.classList.add( 'wcc-visible' ); } );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
