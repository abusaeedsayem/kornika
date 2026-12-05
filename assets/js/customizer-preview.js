/**
 * Kornika Customizer Preview — postMessage transport
 *
 * Binds Customizer settings to live DOM updates without full page reload.
 * Colour tokens update CSS custom properties on :root.
 * Text settings update specific scoped element text nodes.
 */
( function ( $, wp ) {
	'use strict';

	const root = document.documentElement;

	// ── Helper: update CSS var on :root ───────────────────────────
	function bindColor( settingId, cssVar ) {
		wp.customize( settingId, function ( value ) {
			value.bind( function ( newVal ) {
				root.style.setProperty( cssVar, newVal );
			} );
		} );
	}

	// ── Colour tokens ─────────────────────────────────────────────
	const tokens = {
		'kornika_color_paper':       '--color-paper',
		'kornika_color_navy':        '--color-navy',
		'kornika_color_sky':         '--color-sky',
		'kornika_color_sky_light':   '--color-sky-light',
		'kornika_color_sky_deep':    '--color-sky-deep',
		'kornika_color_sky_night':   '--color-sky-night',
		'kornika_color_sky_tint':    '--color-sky-tint',
		'kornika_color_red':         '--color-red',
		'kornika_color_red_deep':    '--color-red-deep',
		'kornika_color_red_dark':    '--color-red-dark',
		'kornika_color_pink':        '--color-pink',
		'kornika_color_peach':       '--color-peach',
		'kornika_color_peach_light': '--color-peach-light',
		'kornika_color_peach_deep':  '--color-peach-deep',
		'kornika_color_ink2':        '--color-ink2',
		'kornika_color_hairline':    '--color-hairline',
	};

	Object.entries( tokens ).forEach( ( [ id, cssVar ] ) => bindColor( id, cssVar ) );

	// ── Hero text settings (strictly scoped) ──────────────────────
	const heroTexts = {
		'kornika_hero_eyebrow':       '.hero__eyebrow',
		'kornika_hero_headline':      '.hero__headline',
		'kornika_hero_intro':         '.hero__intro',
		'kornika_hero_btn_primary':   '.hero__actions .btn-primary',
		'kornika_hero_btn_secondary': '.hero__actions .btn-secondary',
	};

	Object.entries( heroTexts ).forEach( ( [ id, selector ] ) => {
		wp.customize( id, function ( value ) {
			value.bind( function ( newVal ) {
				document.querySelectorAll( selector ).forEach( el => {
					el.textContent = newVal;
				} );
			} );
		} );
	} );

	// ── Header labels (strictly scoped) ───────────────────────────
	wp.customize( 'kornika_label_submit', function ( value ) {
		value.bind( function ( newVal ) {
			document.querySelectorAll( '.header-actions .btn-submit' ).forEach( el => {
				const icon = el.querySelector( 'svg' );
				el.textContent = newVal;
				if ( icon ) el.prepend( icon );
			} );
		} );
	} );

	wp.customize( 'kornika_label_signin', function ( value ) {
		value.bind( function ( newVal ) {
			document.querySelectorAll( '.header-actions__signin-label' ).forEach( el => {
				el.textContent = newVal;
			} );
		} );
	} );

	// ── Wordmark & Footer Live Preview ────────────────────────────
	wp.customize( 'kornika_site_name_en', function ( value ) {
		value.bind( function ( newVal ) {
			document.querySelectorAll( '.site-branding__name-en' ).forEach( el => {
				el.textContent = newVal;
			} );
		} );
	} );

	wp.customize( 'kornika_issn', function ( value ) {
		value.bind( function ( newVal ) {
			document.querySelectorAll( '.site-branding__issn' ).forEach( el => {
				el.textContent = newVal;
			} );
			document.querySelectorAll( '.footer-issn' ).forEach( el => {
				el.textContent = newVal;
			} );
		} );
	} );

} )( jQuery, wp );
