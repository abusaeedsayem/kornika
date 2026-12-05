<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site-wrapper">

<?php if ( ! is_singular() ) : ?>
	<!-- ═══════════════════════════════════════════════════
	     DATE STRIP
	     ════════════════════════════════════════════════════ -->
	<div class="date-strip full-bleed" role="banner" aria-label="<?php esc_attr_e( 'Date information', 'kornika' ); ?>">
		<div class="site-container">
			<div class="date-strip__inner">
				<div class="date-strip__dates">
					<span class="date-strip__bengali">
						<?php echo kornika_bengali_date_string(); ?>
					</span>
					<span class="date-strip__sep" aria-hidden="true"> &nbsp;|&nbsp; </span>
					<span class="date-strip__english">
						<?php echo esc_html( wp_date( 'l, F j, Y' ) ); ?>
					</span>
				</div>
				<div class="date-strip__right" aria-label="<?php esc_attr_e( 'Quick links', 'kornika' ); ?>">
					<a href="<?php echo esc_url( home_url( '/rss' ) ); ?>">RSS</a>
					<a href="<?php echo esc_url( home_url( '/newsletter' ) ); ?>">
						<?php esc_html_e( 'নিউজলেটার', 'kornika' ); ?>
					</a>
					<a href="<?php echo esc_url( home_url( '/archive' ) ); ?>">
						<?php esc_html_e( 'সংরক্ষণাগার', 'kornika' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>

	<!-- ═══════════════════════════════════════════════════
	     SITE HEADER
	     ═══════════════════════════════════════════════════ -->
	<header id="masthead" class="site-header full-bleed" role="banner">
		<div class="site-container">
			<div class="site-header__inner">

				<!-- Logo / Wordmark -->
				<div class="site-branding">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="site-branding__link">
							<span class="site-branding__text">
								<span class="site-branding__name">
									<?php bloginfo( 'name' ); ?>
								</span>
								<span class="site-branding__name-en">
									<?php echo esc_html( get_theme_mod( 'kornika_site_name_en', 'KORNIKA' ) ); ?>
								</span>
								<?php
								$issn = get_theme_mod( 'kornika_issn', 'ISSN 2583-9999' );
								if ( $issn ) : ?>
									<span class="site-branding__issn">
										<?php echo esc_html( $issn ); ?>
									</span>
								<?php endif; ?>
							</span>
						</a>
					<?php endif; ?>
				</div><!-- .site-branding -->

				<!-- Mobile nav toggle -->
				<button
					class="nav-toggle"
					id="nav-toggle"
					aria-controls="primary-navigation"
					aria-expanded="false"
					aria-label="<?php esc_attr_e( 'Toggle navigation', 'kornika' ); ?>"
				>
					<svg width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true">
						<rect y="4"  width="22" height="2.5" rx="1.25" fill="currentColor"/>
						<rect y="10" width="22" height="2.5" rx="1.25" fill="currentColor"/>
						<rect y="16" width="22" height="2.5" rx="1.25" fill="currentColor"/>
					</svg>
				</button>

				<!-- Primary navigation -->
				<nav
					id="primary-navigation"
					class="primary-nav"
					role="navigation"
					aria-label="<?php esc_attr_e( 'Primary', 'kornika' ); ?>"
				>
					<?php
					wp_nav_menu( array(
						'theme_location'  => 'primary',
						'container'       => false,
						'menu_class'      => '',
						'fallback_cb'     => 'kornika_fallback_nav',
						'walker'          => new Walker_Nav_Menu(),
						'depth'           => 2,
						'link_before'     => '',
						'link_after'      => '',
					) );
					?>
				</nav><!-- #primary-navigation -->

				<!-- Header right actions -->
				<div class="header-actions" aria-label="<?php esc_attr_e( 'Header actions', 'kornika' ); ?>">

					<!-- Search toggle -->
					<button
						class="header-actions__link header-actions__search"
						id="search-toggle"
						aria-label="<?php esc_attr_e( 'Open search', 'kornika' ); ?>"
						aria-expanded="false"
						aria-controls="search-overlay"
					>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
						</svg>
						<span class="screen-reader-text"><?php esc_html_e( 'অনুসন্ধান', 'kornika' ); ?></span>
					</button>

					<!-- Sign in -->
					<a
						href="<?php echo esc_url( wp_login_url() ); ?>"
						class="header-actions__link header-actions__link--signin"
						aria-label="<?php esc_attr_e( 'Sign in to your account', 'kornika' ); ?>"
					>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
							<circle cx="12" cy="7" r="4"/>
						</svg>
						<span class="header-actions__signin-label"><?php echo esc_html( get_theme_mod( 'kornika_label_signin', __( 'সাইন ইন', 'kornika' ) ) ); ?></span>
					</a>

					<!-- Submit writing CTA -->
					<a
						href="<?php echo esc_url( home_url( '/submit' ) ); ?>"
						class="btn-submit"
						aria-label="<?php esc_attr_e( 'Submit your writing', 'kornika' ); ?>"
					>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<line x1="22" y1="2" x2="11" y2="13"/>
							<polygon points="22 2 15 22 11 13 2 9 22 2"/>
						</svg>
						<?php echo esc_html( get_theme_mod( 'kornika_label_submit', __( 'লেখা পাঠান', 'kornika' ) ) ); ?>
					</a>

				</div><!-- .header-actions -->

			</div><!-- .site-header__inner -->
		</div><!-- .site-container -->
	</header><!-- #masthead -->

	<!-- ═══════════════════════════════════════════════════
	     SEARCH OVERLAY
	     ═══════════════════════════════════════════════════ -->
	<div
		id="search-overlay"
		class="search-overlay"
		role="dialog"
		aria-modal="true"
		aria-label="<?php esc_attr_e( 'Search', 'kornika' ); ?>"
		hidden
	>
		<button class="search-overlay__close" id="search-close" aria-label="<?php esc_attr_e( 'Close search', 'kornika' ); ?>">
			&times;
		</button>
		<?php get_search_form(); ?>
	</div>

	<!-- ═══════════════════════════════════════════════════
	     MAIN CONTENT BEGINS
	     ═══════════════════════════════════════════════════ -->
	<div id="content" class="site-content">
