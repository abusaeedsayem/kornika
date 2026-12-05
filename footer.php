	</div><!-- #content -->

	<!-- ═══════════════════════════════════════════════════
	     SITE FOOTER
	     ═══════════════════════════════════════════════════ -->
	<footer id="colophon" class="site-footer full-bleed" role="contentinfo">

		<!-- ── Farewell band ──────────────────────────── -->
		<div class="footer-farewell">
			<p class="footer-farewell__text" aria-label="<?php esc_attr_e( 'Come again', 'kornika' ); ?>">
				<?php echo esc_html( get_theme_mod( 'kornika_farewell_line', __( 'আবার আসবেন', 'kornika' ) ) ); ?>
			</p>
			<p class="footer-farewell__sub">
				<?php
				$issn       = get_theme_mod( 'kornika_issn', 'ISSN 2583-9999' );
				$since_year = get_theme_mod( 'kornika_since_year', '২০২৪' );
				$sub_parts  = array();
				if ( $issn ) {
					$sub_parts[] = '<span class="footer-issn">' . esc_html( $issn ) . '</span>';
				}
				if ( $since_year ) {
					$sub_parts[] = sprintf( esc_html__( 'স্থাপিত %s', 'kornika' ), esc_html( $since_year ) );
				}
				$sub_parts[] = esc_html__( 'লেখা প্রকাশ সবসময় বিনামূল্যে', 'kornika' );
				echo implode( ' &nbsp;·&nbsp; ', $sub_parts );
				?>
			</p>
		</div>

		<!-- ── Three-column link grid ─────────────────── -->
		<div class="site-container">
			<div class="footer-columns">

				<!-- Column 1: পড়ুন -->
				<div class="footer-col">
					<h2 class="footer-col__title"><?php esc_html_e( 'পড়ুন', 'kornika' ); ?></h2>
					<?php
					if ( has_nav_menu( 'footer-read' ) ) {
						wp_nav_menu( array(
							'theme_location' => 'footer-read',
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => false,
						) );
					} else {
						?>
						<ul>
							<li><a href="<?php echo esc_url( home_url( '/category/kobita' ) ); ?>"><?php esc_html_e( 'কবিতা', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/category/golpo' ) ); ?>"><?php esc_html_e( 'গল্প', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/category/prabandha' ) ); ?>"><?php esc_html_e( 'প্রবন্ধ', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/category/bhraman' ) ); ?>"><?php esc_html_e( 'ভ্রমণ', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/category/dharabahik' ) ); ?>"><?php esc_html_e( 'ধারাবাহিক', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/category/khela' ) ); ?>"><?php esc_html_e( 'খেলা', 'kornika' ); ?></a></li>
						</ul>
						<?php
					}
					?>
				</div><!-- .footer-col -->

				<!-- Column 2: লিখুন -->
				<div class="footer-col">
					<h2 class="footer-col__title"><?php esc_html_e( 'লিখুন', 'kornika' ); ?></h2>
					<?php
					if ( has_nav_menu( 'footer-write' ) ) {
						wp_nav_menu( array(
							'theme_location' => 'footer-write',
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => false,
						) );
					} else {
						?>
						<ul>
							<li><a href="<?php echo esc_url( home_url( '/submit' ) ); ?>"><?php esc_html_e( 'লেখা পাঠান', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/submission-guidelines' ) ); ?>"><?php esc_html_e( 'নির্দেশিকা', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/register' ) ); ?>"><?php esc_html_e( 'অ্যাকাউন্ট তৈরি করুন', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( wp_login_url() ); ?>"><?php esc_html_e( 'সাইন ইন', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/pathaker-kalam' ) ); ?>"><?php esc_html_e( 'পাঠকের কলম', 'kornika' ); ?></a></li>
						</ul>
						<?php
					}
					?>
				</div><!-- .footer-col -->

				<!-- Column 3: পত্রিকা / কর্ণিকা (Magazine name in Bengali) -->
				<div class="footer-col">
					<h2 class="footer-col__title"><?php bloginfo( 'name' ); ?></h2>
					<?php
					if ( has_nav_menu( 'footer-magazine' ) ) {
						wp_nav_menu( array(
							'theme_location' => 'footer-magazine',
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => false,
						) );
					} else {
						?>
						<ul>
							<li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'আমাদের সম্পর্কে', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/sankhya' ) ); ?>"><?php esc_html_e( 'সংখ্যা', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/archive' ) ); ?>"><?php esc_html_e( 'সংরক্ষণাগার', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'যোগাযোগ', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/newsletter' ) ); ?>"><?php esc_html_e( 'নিউজলেটার', 'kornika' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/advertise' ) ); ?>"><?php esc_html_e( 'বিজ্ঞাপন', 'kornika' ); ?></a></li>
						</ul>
						<?php
					}
					?>
				</div><!-- .footer-col -->

			</div><!-- .footer-columns -->
		</div><!-- .site-container -->

		<!-- ── Bottom bar ─────────────────────────────── -->
		<div class="footer-bottom full-bleed">
			<div class="site-container">
				<div class="footer-bottom__inner">

					<!-- Logo mark -->
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
						<?php bloginfo( 'name' ); ?>
					</a>

					<!-- Install links -->
					<div class="footer-install-app">
						<span class="footer-install-app__label"><?php esc_html_e( 'ফোনে রাখুন, অ্যাপের মতো:', 'kornika' ); ?></span>
						<a href="#install-android" class="footer-install-app__link"><?php esc_html_e( 'অ্যান্ড্রয়েড ইনস্টল', 'kornika' ); ?></a>
						<span aria-hidden="true">&nbsp;·&nbsp;</span>
						<a href="#install-ios" class="footer-install-app__link"><?php esc_html_e( 'আইফোন ইনস্টল', 'kornika' ); ?></a>
					</div>

					<!-- Copyright -->
					<p class="footer-copyright">
						&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>.
						<?php esc_html_e( 'সর্বস্বত্ব সংরক্ষিত।', 'kornika' ); ?>
					</p>

					<!-- Legal links -->
					<nav aria-label="<?php esc_attr_e( 'Legal', 'kornika' ); ?>" class="footer-legal">
						<a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>">
							<?php esc_html_e( 'গোপনীয়তা নীতি', 'kornika' ); ?>
						</a>
						&nbsp;·&nbsp;
						<a href="<?php echo esc_url( home_url( '/terms' ) ); ?>">
							<?php esc_html_e( 'শর্তাবলী', 'kornika' ); ?>
						</a>
					</nav>

				</div><!-- .footer-bottom__inner -->
			</div><!-- .site-container -->
		</div><!-- .footer-bottom -->

	</footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
