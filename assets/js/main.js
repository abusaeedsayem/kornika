/**
 * Kornika — JavaScript entry point
 *
 * Handles:
 *   • Mobile nav toggle
 *   • Search overlay open/close
 *   • Keyboard accessibility (Escape to close, focus trap)
 *   • Sub-menu keyboard navigation
 *   • Homepage tabs for আজকের পাতা
 *   • Horizontal scroll navigation for গল্পের পাতা
 */
( function () {
	'use strict';

	// ── DOM references ────────────────────────────────────────────
	const navToggle     = document.getElementById( 'nav-toggle' );
	const primaryNav    = document.getElementById( 'primary-navigation' );
	const searchToggle  = document.getElementById( 'search-toggle' );
	const searchOverlay = document.getElementById( 'search-overlay' );
	const searchClose   = document.getElementById( 'search-close' );
	const searchInput   = searchOverlay ? searchOverlay.querySelector( 'input[type="search"]' ) : null;

	// ── Mobile nav toggle ─────────────────────────────────────────
	if ( navToggle && primaryNav ) {
		navToggle.addEventListener( 'click', function () {
			const isOpen = primaryNav.classList.toggle( 'is-open' );
			navToggle.setAttribute( 'aria-expanded', String( isOpen ) );
		} );
	}

	// ── Search overlay ────────────────────────────────────────────
	function openSearch() {
		if ( ! searchOverlay ) return;
		searchOverlay.removeAttribute( 'hidden' );
		searchOverlay.classList.add( 'is-open' );
		searchToggle && searchToggle.setAttribute( 'aria-expanded', 'true' );
		if ( searchInput ) {
			setTimeout( () => searchInput.focus(), 80 );
		}
	}

	function closeSearch() {
		if ( ! searchOverlay ) return;
		searchOverlay.setAttribute( 'hidden', '' );
		searchOverlay.classList.remove( 'is-open' );
		searchToggle && searchToggle.setAttribute( 'aria-expanded', 'false' );
		searchToggle && searchToggle.focus();
	}

	searchToggle && searchToggle.addEventListener( 'click', openSearch );
	searchClose  && searchClose.addEventListener(  'click', closeSearch );

	// Click outside overlay content to close
	searchOverlay && searchOverlay.addEventListener( 'click', function ( e ) {
		if ( e.target === searchOverlay ) closeSearch();
	} );

	// ── Keyboard handlers ─────────────────────────────────────────
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' ) {
			if ( searchOverlay && ! searchOverlay.hasAttribute( 'hidden' ) ) {
				closeSearch();
			}
			if ( primaryNav && primaryNav.classList.contains( 'is-open' ) ) {
				primaryNav.classList.remove( 'is-open' );
				navToggle && navToggle.setAttribute( 'aria-expanded', 'false' );
				navToggle && navToggle.focus();
			}
		}
	} );

	// ── Sub-menu keyboard support ─────────────────────────────────
	const navItems = document.querySelectorAll( '.primary-nav li' );
	navItems.forEach( function ( item ) {
		const link    = item.querySelector( ':scope > a, :scope > button' );
		const submenu = item.querySelector( ':scope > ul' );
		if ( ! submenu ) return;

		if ( link ) {
			link.setAttribute( 'aria-haspopup', 'true' );
			link.setAttribute( 'aria-expanded', 'false' );
		}

		link && link.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Enter' || e.key === ' ' || e.key === 'ArrowDown' ) {
				e.preventDefault();
				submenu.classList.toggle( 'is-open' );
				const isOpen = submenu.classList.contains( 'is-open' );
				link.setAttribute( 'aria-expanded', String( isOpen ) );
				if ( isOpen ) {
					const firstLink = submenu.querySelector( 'a' );
					firstLink && firstLink.focus();
				}
			}
		} );
	} );

	// ── Homepage: আজকের পাতা Tabs ────────────────────────────────
	const tabButtons = document.querySelectorAll( '.ajker-pata__tab' );
	const storyItems = document.querySelectorAll( '.ajker-pata-item' );

	tabButtons.forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			tabButtons.forEach( b => {
				b.classList.remove( 'is-active' );
				b.setAttribute( 'aria-selected', 'false' );
			} );
			btn.classList.add( 'is-active' );
			btn.setAttribute( 'aria-selected', 'true' );

			const targetCat = btn.getAttribute( 'data-cat' );
			const grid = document.querySelector( '.ajker-pata__grid' );
			if ( ! grid ) return;

			// For "all", just filter existing items; otherwise fetch via AJAX
			if ( targetCat === 'all' ) {
				storyItems.forEach( function ( item ) {
					item.style.display = '';
				} );
				return;
			}

			const formData = new FormData();
			formData.append( 'action', 'kornika_ajker_pata' );
			formData.append( 'cat', targetCat );

			fetch( ( window.kornikaAjax && window.kornikaAjax.url ) || '/wp-admin/admin-ajax.php', {
				method: 'POST',
				body: formData,
				credentials: 'same-origin'
			} )
				.then( r => r.json() )
				.then( res => {
					if ( res && res.success && res.data && res.data.html ) {
						grid.innerHTML = res.data.html;
					}
				} )
				.catch( function () {} );
		} );
	} );

	// ── Homepage: গল্পের পাতা Horizontal Scroll ───────────────────
	const scrollContainer = document.querySelector( '.story-scroll__track' );
	const prevBtn = document.querySelector( '.story-scroll__btn--prev' );
	const nextBtn = document.querySelector( '.story-scroll__btn--next' );

	if ( scrollContainer ) {
		if ( prevBtn ) {
			prevBtn.addEventListener( 'click', function () {
				scrollContainer.scrollBy( { left: -320, behavior: 'smooth' } );
			} );
		}
		if ( nextBtn ) {
			nextBtn.addEventListener( 'click', function () {
				scrollContainer.scrollBy( { left: 320, behavior: 'smooth' } );
			} );
		}
	}

	// ── Homepage: ভ্রমণের ডাকটিকিট Horizontal Scroll ───────────────
	const stampTrack     = document.querySelector( '.stamp-scroll__track' );
	const stampPrevBtn   = document.querySelector( '.stamp-scroll__btn--prev' );
	const stampNextBtn   = document.querySelector( '.stamp-scroll__btn--next' );

	if ( stampTrack ) {
		if ( stampPrevBtn ) {
			stampPrevBtn.addEventListener( 'click', function () {
				stampTrack.scrollBy( { left: -320, behavior: 'smooth' } );
			} );
		}
		if ( stampNextBtn ) {
			stampNextBtn.addEventListener( 'click', function () {
				stampTrack.scrollBy( { left: 320, behavior: 'smooth' } );
			} );
		}
	}

} )();

/* ── Single article page: reading toolbar, night mode, font size ── */
( function () {
	'use strict';

	var root      = document.documentElement;
	var progress  = document.querySelector( '.reading-toolbar__ring-progress' );
	var pctEl     = document.querySelector( '.reading-toolbar__pct' );
	var nightBtn  = document.querySelector( '.reading-toolbar__night' );
	var fontBtns  = document.querySelectorAll( '.reading-toolbar__font-btn' );
	var saveBtn   = document.querySelector( '.reading-toolbar__save' );
	var postEl    = document.querySelector( '.post-content' );

	// ── Night mode (localStorage) ───────────────────────────────
	function applyNight( on ) {
		if ( on ) {
			root.classList.add( 'night-mode' );
			nightBtn.setAttribute( 'aria-pressed', 'true' );
			nightBtn.textContent = '☀️';
		} else {
			root.classList.remove( 'night-mode' );
			nightBtn.setAttribute( 'aria-pressed', 'false' );
			nightBtn.textContent = '🌙';
		}
	}

	var nightSaved = localStorage.getItem( 'kornika_night_mode' );
	if ( null !== nightSaved ) {
		applyNight( 'true' === nightSaved );
	}

	if ( nightBtn ) {
		nightBtn.addEventListener( 'click', function () {
			var on = root.classList.contains( 'night-mode' );
			applyNight( ! on );
			localStorage.setItem( 'kornika_night_mode', String( ! on ) );
		} );
	}

	// ── Font size (localStorage) ────────────────────────────────
	var sizeMap = {
		small:   '1.05rem',
		medium:  '1.2rem',
		large:   '1.35rem'
	};

	function applySize( size ) {
		if ( ! postEl || ! sizeMap[ size ] ) {
			return;
		}
		postEl.style.setProperty( '--article-font-size', sizeMap[ size ] );
		fontBtns.forEach( function ( btn ) {
			var active = btn.getAttribute( 'data-size' ) === size;
			btn.classList.toggle( 'is-active', active );
			btn.setAttribute( 'aria-pressed', String( active ) );
		} );
	}

	var sizeSaved = localStorage.getItem( 'kornika_article_font_size' ) || 'medium';
	applySize( sizeSaved );

	fontBtns.forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			var size = btn.getAttribute( 'data-size' );
			applySize( size );
			localStorage.setItem( 'kornika_article_font_size', size );
		} );
	} );

	// ── Reading progress ────────────────────────────────────────
	function updateProgress() {
		if ( ! progress || ! pctEl ) {
			return;
		}
		var doc    = document.documentElement;
		var top    = doc.scrollTop || document.body.scrollTop;
		var height = doc.scrollHeight - doc.clientHeight;
		var pct    = height > 0 ? Math.round( ( top / height ) * 100 ) : 0;
		var offset = 91 - ( pct / 100 ) * 91;

		progress.style.strokeDashoffset = offset;
		pctEl.textContent = pct + '%';
	}

	window.addEventListener( 'scroll', updateProgress, { passive: true } );
	updateProgress();

	// ── Save for later (localStorage) ───────────────────────────
	if ( saveBtn ) {
		var id   = document.querySelector( 'article' ) ? document.querySelector( 'article' ).id : 'post';
		var saved = localStorage.getItem( 'kornika_saved_' + id );
		if ( 'true' === saved ) {
			saveBtn.classList.add( 'is-saved' );
			saveBtn.textContent = '✔';
		}
		saveBtn.addEventListener( 'click', function () {
			var isSaved = saveBtn.classList.toggle( 'is-saved' );
			saveBtn.textContent = isSaved ? '✔' : '✓';
			localStorage.setItem( 'kornika_saved_' + id, String( isSaved ) );
		} );
	}

	// ── Mobile toolbar menu toggle ──────────────────────────────
	var toolbarMenuBtn = document.querySelector( '.reading-toolbar__menu' );
	var toolbar        = document.querySelector( '.reading-toolbar' );
	if ( toolbarMenuBtn && toolbar ) {
		toolbarMenuBtn.addEventListener( 'click', function () {
			var open = toolbar.classList.toggle( 'is-open' );
			toolbarMenuBtn.setAttribute( 'aria-expanded', String( open ) );
		} );
	}
	var shareBtns = document.querySelectorAll( '.single-post__share-btn, .reading-toolbar__share' );
	shareBtns.forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			var url = window.location.href;
			if ( navigator.share ) {
				navigator.share( { title: document.title, url: url } ).catch( function () {} );
				return;
			}
			try {
				navigator.clipboard.writeText( url );
				var old = btn.textContent;
				btn.textContent = 'নকল করা হলো!';
				setTimeout( function () { btn.textContent = old; }, 1500 );
			} catch ( e ) {
				window.prompt( 'লিংক কপি করুন:', url );
			}
		} );
	} );

	// ── Reactions ───────────────────────────────────────────────
	var reactionRow = document.querySelector( '.single-reactions__row' );
	if ( reactionRow ) {
		var postId = reactionRow.getAttribute( 'data-post-id' );
		var ajaxUrl = ( window.kornikaAjax && window.kornikaAjax.url ) || '/wp-admin/admin-ajax.php';

		function updateCounts( counts ) {
			if ( ! counts ) return;
			reactionRow.querySelectorAll( '.single-reaction-btn' ).forEach( function ( btn ) {
				var key = btn.getAttribute( 'data-reaction' );
				var span = btn.querySelector( '.single-reaction-btn__count' );
				if ( span && counts[ key ] !== undefined ) {
					span.textContent = counts[ key ];
				}
			} );
		}

		var fd0 = new FormData();
		fd0.append( 'action', 'kornika_reaction_counts' );
		fd0.append( 'post_id', postId );
		fetch( ajaxUrl, { method: 'POST', body: fd0, credentials: 'same-origin' } )
			.then( r => r.json() )
			.then( res => { if ( res && res.success ) updateCounts( res.data ); } )
			.catch( function () {} );

		reactionRow.querySelectorAll( '.single-reaction-btn' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				var reaction = btn.getAttribute( 'data-reaction' );
				var fd = new FormData();
				fd.append( 'action', 'kornika_reaction' );
				fd.append( 'post_id', postId );
				fd.append( 'reaction', reaction );
				fetch( ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' } )
					.then( r => r.json() )
					.then( res => { if ( res && res.success ) updateCounts( res.data ); } )
					.catch( function () {} );
			} );
		} );
	}


} )();