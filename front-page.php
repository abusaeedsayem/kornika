<?php
/**
 * The template for displaying the front page.
 *
 * Renders the 14 homepage sections in customizable order, pulling real
 * WordPress posts by category with rich fallbacks when empty.
 *
 * @package Kornika
 */

get_header();

$all_section_data = kornika_get_homepage_sections();
$default_order    = implode( ',', array_keys( $all_section_data ) );
$order_setting    = get_theme_mod( 'kornika_homepage_section_order', $default_order );
$section_keys     = array_map( 'trim', explode( ',', $order_setting ) );

// Helper to check if a section is enabled
$is_enabled = function( $sec ) {
	return (bool) get_theme_mod( 'kornika_show_' . $sec, true );
};

// Helper to get section kicker & heading
$get_kicker = function( $sec, $default ) {
	return get_theme_mod( 'kornika_kicker_' . $sec, $default );
};

$get_heading = function( $sec, $default ) {
	return get_theme_mod( 'kornika_heading_' . $sec, $default );
};

// Link to the actual posts page, falling back to the site home.
$blog_url = get_permalink( get_option( 'page_for_posts' ) );
if ( ! $blog_url ) {
	$blog_url = home_url( '/' );
}

foreach ( $section_keys as $section_id ) {
	if ( ! $is_enabled( $section_id ) ) {
		continue;
	}

	switch ( $section_id ) {

		/* ═══════════════════════════════════════════════════════
		   1. HERO SECTION
		   ═══════════════════════════════════════════════════════ */
		case 'hero':
			?>
			<section class="hero full-bleed" aria-label="<?php esc_attr_e( 'Featured hero', 'kornika' ); ?>">
				<div class="site-container">
					<div class="hero__panel">
						<div class="hero__inner">

							<!-- Hero text -->
							<div class="hero__content">
								<span class="hero__eyebrow">
									<?php echo esc_html( get_theme_mod( 'kornika_hero_eyebrow', 'বাংলা সাহিত্যের নতুন হাওয়া' ) ); ?>
								</span>
								<h1 class="hero__headline">
									<?php echo esc_html( get_theme_mod( 'kornika_hero_headline', 'বাংলা সাহিত্যের নতুন হাওয়া' ) ); ?>
								</h1>
								<p class="hero__intro">
									<?php echo esc_html( get_theme_mod( 'kornika_hero_intro', 'কবিতা, গল্প, প্রবন্ধ, ভ্রমণকাহিনি — সব মিলিয়ে এক অনন্য সাহিত্যের পত্রিকা। প্রতি সপ্তাহে নতুন লেখা, নতুন কণ্ঠ।' ) ); ?>
								</p>
								<div class="hero__actions">
									<a href="<?php echo esc_url( home_url( '/category/golpo' ) ); ?>" class="btn-primary hero__btn-navy">
										<?php echo esc_html( get_theme_mod( 'kornika_hero_btn_primary', 'গল্প পড়ুন →' ) ); ?>
									</a>
									<a href="<?php echo esc_url( home_url( '/category/kobita' ) ); ?>" class="btn-secondary hero__btn-red">
										<?php echo esc_html( get_theme_mod( 'kornika_hero_btn_secondary', 'কবিতা পড়ুন' ) ); ?>
									</a>
									<a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="hero__btn-new">
										<?php esc_html_e( 'নতুন লেখক লিখুন', 'kornika' ); ?>
									</a>
								</div>
							</div>

							<!-- Hero illustration -->
							<div class="hero__image-col" aria-hidden="true">
								<img
									class="hero__featured-image"
									src="<?php echo esc_url( KORNIKA_URI . '/assets/images/hero-placeholder.svg' ); ?>"
									alt="<?php esc_attr_e( 'Featured literary artwork placeholder', 'kornika' ); ?>"
									width="600"
									height="450"
									loading="eager"
								>
								<div class="hero__badge">
									<?php esc_html_e( 'এই সংখ্যায়', 'kornika' ); ?>
								</div>
							</div>

						</div>
					</div><!-- .hero__panel -->
				</div><!-- .site-container -->
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   2. আজকের পাতা
		   ═══════════════════════════════════════════════════════ */
		case 'ajker_pata':
			$kicker  = $get_kicker( 'ajker_pata', 'আজকের আয়োজন' );
			$heading = $get_heading( 'ajker_pata', 'আজকের পাতা' );

			$ajker_query = new WP_Query( array(
				'posts_per_page' => 5,
				'post_status'    => 'publish',
				'orderby'        => 'date',
				'order'          => 'DESC',
			) );
			?>
			<section class="site-section site-section--ajker-pata" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="section-header">
						<div class="section-header__group">
							<?php if ( $kicker ) : ?>
								<span class="section-header__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h2 class="section-header__title"><?php echo esc_html( $heading ); ?></h2>
						</div>
						<a href="<?php echo esc_url( $blog_url ); ?>" class="section-header__link">
							<?php esc_html_e( 'সব লেখা →', 'kornika' ); ?>
						</a>
					</div>

					<!-- Category Tabs -->
					<div class="ajker-pata__tabs" role="tablist" aria-label="<?php esc_attr_e( 'বিষয় বিভাগ', 'kornika' ); ?>">
						<button type="button" class="ajker-pata__tab is-active" data-cat="all" role="tab" aria-selected="true"><?php esc_html_e( 'সব', 'kornika' ); ?></button>
						<button type="button" class="ajker-pata__tab" data-cat="kobita" role="tab" aria-selected="false"><?php esc_html_e( 'কবিতা', 'kornika' ); ?></button>
						<button type="button" class="ajker-pata__tab" data-cat="golpo" role="tab" aria-selected="false"><?php esc_html_e( 'গল্প', 'kornika' ); ?></button>
						<button type="button" class="ajker-pata__tab" data-cat="prabandha" role="tab" aria-selected="false"><?php esc_html_e( 'প্রবন্ধ', 'kornika' ); ?></button>
						<button type="button" class="ajker-pata__tab" data-cat="bhraman" role="tab" aria-selected="false"><?php esc_html_e( 'ভ্রমণ', 'kornika' ); ?></button>
						<button type="button" class="ajker-pata__tab" data-cat="dharabahik" role="tab" aria-selected="false"><?php esc_html_e( 'ধারাবাহিক', 'kornika' ); ?></button>
					</div>

					<?php if ( $ajker_query->have_posts() ) : ?>
						<div class="ajker-pata__grid">

							<!-- Left: One large featured story (16:7 image, red category label, serif title, author/date) -->
							<?php
							$ajker_query->the_post();
							$cats = get_the_category();
							$cat_slug = ( ! empty( $cats ) ) ? $cats[0]->slug : 'all';
							$cat_name = ( ! empty( $cats ) ) ? $cats[0]->name : 'সাহিত্য';
							?>
							<article class="card ajker-pata__featured ajker-pata-item" data-category="<?php echo esc_attr( $cat_slug ); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<a href="<?php the_permalink(); ?>">
										<?php the_post_thumbnail( 'kornika-hero', array( 'class' => 'card__thumb', 'style' => 'aspect-ratio:16/7;object-fit:cover;' ) ); ?>
									</a>
								<?php else : ?>
									<div class="card__thumb" style="aspect-ratio:16/7;background:var(--color-sky-tint);display:flex;align-items:center;justify-content:center;">
										<span style="font-family:var(--font-heading);font-size:1.5rem;color:var(--color-sky-deep);font-weight:800;"><?php esc_html_e( 'আজকের বিশেষ আয়োজন', 'kornika' ); ?></span>
									</div>
								<?php endif; ?>
								<div class="card__body">
									<span class="tag tag--red" style="margin-bottom:0.75rem;"><?php echo esc_html( $cat_name ); ?></span>
									<h3 class="card__title" style="font-family:var(--font-body);font-size:1.5rem;line-height:1.35;margin-bottom:0.75rem;">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
									<p class="card__excerpt" style="font-size:1rem;line-height:1.75;margin-bottom:1rem;">
										<?php echo wp_trim_words( get_the_excerpt(), 28 ); ?>
									</p>
									<div class="card__meta">
										<span><?php the_author(); ?></span>
										<span class="card__meta-dot" aria-hidden="true"></span>
										<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									</div>
								</div>
							</article>

							<!-- Right: 4 small stories with thumbnails -->
							<div class="ajker-pata__list">
								<?php
								while ( $ajker_query->have_posts() ) :
									$ajker_query->the_post();
									$item_cats = get_the_category();
									$item_slug = ( ! empty( $item_cats ) ) ? $item_cats[0]->slug : 'all';
									$item_cat_name = ( ! empty( $item_cats ) ) ? $item_cats[0]->name : 'সাহিত্য';
									?>
									<article class="ajker-pata__item ajker-pata-item" data-category="<?php echo esc_attr( $item_slug ); ?>">
										<?php if ( has_post_thumbnail() ) : ?>
											<a href="<?php the_permalink(); ?>">
												<?php the_post_thumbnail( 'kornika-thumb', array( 'class' => 'ajker-pata__item-thumb' ) ); ?>
											</a>
										<?php else : ?>
											<div class="ajker-pata__item-thumb" style="background:var(--color-peach-light);display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;color:var(--color-peach-deep);">
												<?php echo esc_html( $item_cat_name ); ?>
											</div>
										<?php endif; ?>
										<div class="ajker-pata__item-content">
											<span class="tag tag--sky" style="font-size:0.68rem;padding:0.15rem 0.5rem;margin-bottom:0.3rem;"><?php echo esc_html( $item_cat_name ); ?></span>
											<h4 class="ajker-pata__item-title">
												<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
											</h4>
											<div class="ajker-pata__item-meta">
												<span><?php the_author(); ?></span> · <time><?php echo esc_html( get_the_date() ); ?></time>
											</div>
										</div>
									</article>
								<?php endwhile; wp_reset_postdata(); ?>
							</div>

						</div><!-- .ajker-pata__grid -->

					<?php else : ?>
						<!-- Placeholder when no posts -->
						<div class="ajker-pata__grid">
							<article class="card ajker-pata__featured ajker-pata-item" data-category="golpo">
								<div class="card__thumb" style="aspect-ratio:16/7;background:linear-gradient(135deg, var(--color-sky-light), var(--color-sky));display:flex;align-items:center;justify-content:center;">
									<span style="font-family:var(--font-heading);font-size:1.6rem;color:var(--color-paper);font-weight:800;">আজকের বিশেষ গল্প ও রচনা</span>
								</div>
								<div class="card__body">
									<span class="tag tag--red" style="margin-bottom:0.75rem;">গল্প</span>
									<h3 class="card__title" style="font-family:var(--font-body);font-size:1.5rem;line-height:1.35;margin-bottom:0.75rem;">
										<a href="#">নদীর চরে ভোরের আলো ও এক অচেনা মাঝি</a>
									</h3>
									<p class="card__excerpt" style="font-size:1rem;line-height:1.75;margin-bottom:1rem;">
										কুয়াশার ভেতর দিয়ে যখন নৌকা ভেসে চলল, তখন নদীর কূলে কেবল জেগে ছিল একটি প্রাচীন বটের ছায়া। দূরে চরের বাঁকে মৃদু আলোর আভা ছড়িয়ে পড়ছিল।
									</p>
									<div class="card__meta">
										<span>অনুপম মজুমদার</span>
										<span class="card__meta-dot" aria-hidden="true"></span>
										<time><?php echo esc_html( wp_date( 'j F Y' ) ); ?></time>
									</div>
								</div>
							</article>

							<div class="ajker-pata__list">
								<?php
								$placeholders = array(
									array( 'cat' => 'kobita',    'name' => 'কবিতা',    'title' => 'হিমেল পাতার গান ও সন্ধ্যার স্মৃতি', 'author' => 'নন্দিনী দাশগুপ্ত' ),
									array( 'cat' => 'prabandha', 'name' => 'প্রবন্ধ',   'title' => 'আধুনিক বাংলা কবিতার রূপান্তর ও সমাজ ভাবনা', 'author' => 'অধ্যাপক শমীক বন্দ্যোপাধ্যায়' ),
									array( 'cat' => 'bhraman',   'name' => 'ভ্রমণ',     'title' => 'দার্জিলিংয়ের পাইন বনে মেঘের খেলা', 'author' => 'রাহুল সেনগুপ্ত' ),
									array( 'cat' => 'dharabahik','name' => 'ধারাবাহিক', 'title' => 'নীল পদ্মের খোঁজে — পর্ব ৭', 'author' => 'সুমনা রায়' ),
								);
								foreach ( $placeholders as $pl ) :
									?>
									<article class="ajker-pata__item ajker-pata-item" data-category="<?php echo esc_attr( $pl['cat'] ); ?>">
										<div class="ajker-pata__item-thumb" style="background:var(--color-peach-light);display:flex;align-items:center;justify-content:center;font-family:var(--font-heading);font-size:0.8rem;font-weight:800;color:var(--color-peach-deep);">
											<?php echo esc_html( $pl['name'] ); ?>
										</div>
										<div class="ajker-pata__item-content">
											<span class="tag tag--sky" style="font-size:0.68rem;padding:0.15rem 0.5rem;margin-bottom:0.3rem;"><?php echo esc_html( $pl['name'] ); ?></span>
											<h4 class="ajker-pata__item-title">
												<a href="#"><?php echo esc_html( $pl['title'] ); ?></a>
											</h4>
											<div class="ajker-pata__item-meta">
												<span><?php echo esc_html( $pl['author'] ); ?></span> · <time><?php echo esc_html( wp_date( 'j F Y' ) ); ?></time>
											</div>
										</div>
									</article>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>

				</div><!-- .site-container -->
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   3. সম্পাদকের পছন্দ
		   ═══════════════════════════════════════════════════════ */
		case 'sompadoker_pochondo':
			$kicker  = $get_kicker( 'sompadoker_pochondo', 'নির্বাচিত রচনা' );
			$heading = $get_heading( 'sompadoker_pochondo', 'সম্পাদকের পছন্দ' );

			$sticky_ids = get_option( 'sticky_posts' );
			$sticky_ids = is_array( $sticky_ids ) ? array_map( 'intval', $sticky_ids ) : array();

			$editor_query = new WP_Query( array(
				'posts_per_page'      => 5,
				'post_status'         => 'publish',
				'post__in'            => ! empty( $sticky_ids ) ? $sticky_ids : array( 0 ),
				'orderby'             => 'post__in',
				'ignore_sticky_posts' => true,
			) );
			?>
			<section class="site-section site-section--dark full-bleed" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="section-header">
						<div class="section-header__group">
							<?php if ( $kicker ) : ?>
								<span class="section-header__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h2 class="section-header__title"><?php echo esc_html( $heading ); ?></h2>
						</div>
						<a href="<?php echo esc_url( $blog_url ); ?>" class="section-header__link">
							<?php esc_html_e( 'নির্বাচিত সব লেখা →', 'kornika' ); ?>
						</a>
					</div>

					<div class="sompadoker-grid">
						<!-- Left: 1 large feature card -->
						<?php
						if ( $editor_query->have_posts() ) :
							$editor_query->the_post();
							$cats = get_the_category();
							?>
							<article class="card">
								<?php if ( has_post_thumbnail() ) : ?>
									<a href="<?php the_permalink(); ?>">
										<?php the_post_thumbnail( 'kornika-hero', array( 'class' => 'card__thumb', 'style' => 'aspect-ratio:16/9;object-fit:cover;' ) ); ?>
									</a>
								<?php else : ?>
									<div class="card__thumb" style="aspect-ratio:16/9;background:var(--color-peach-light);display:flex;align-items:center;justify-content:center;color:var(--color-navy);font-family:var(--font-heading);font-weight:800;font-size:1.4rem;">
										<?php esc_html_e( 'সম্পাদকের বিশেষ নির্বাচন', 'kornika' ); ?>
									</div>
								<?php endif; ?>
								<div class="card__body">
									<span class="tag tag--red" style="margin-bottom:0.6rem;"><?php echo esc_html( ! empty( $cats ) ? $cats[0]->name : 'বাছাই' ); ?></span>
									<h3 class="card__title" style="font-size:1.4rem;">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h3>
									<p class="card__excerpt"><?php echo wp_trim_words( get_the_excerpt(), 24 ); ?></p>
									<div class="card__meta">
										<span><?php the_author(); ?></span>
										<span class="card__meta-dot" aria-hidden="true"></span>
										<time><?php echo esc_html( get_the_date() ); ?></time>
									</div>
								</div>
							</article>

							<!-- Right: 4 small rows -->
							<div class="sompadoker-rows">
								<?php
								while ( $editor_query->have_posts() ) :
									$editor_query->the_post();
									$item_cats = get_the_category();
									?>
									<article class="sompadoker-row-item">
										<?php if ( has_post_thumbnail() ) : ?>
											<a href="<?php the_permalink(); ?>">
												<?php the_post_thumbnail( 'kornika-thumb', array( 'class' => 'ajker-pata__item-thumb' ) ); ?>
											</a>
										<?php else : ?>
											<div class="ajker-pata__item-thumb" style="background:var(--color-sky-tint);display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;color:var(--color-sky-deep);">
												<?php echo esc_html( ! empty( $item_cats ) ? $item_cats[0]->name : 'পছন্দ' ); ?>
											</div>
										<?php endif; ?>
										<div class="ajker-pata__item-content">
											<span class="tag tag--sky" style="font-size:0.68rem;padding:0.15rem 0.5rem;margin-bottom:0.25rem;"><?php echo esc_html( ! empty( $item_cats ) ? $item_cats[0]->name : 'সাহিত্য' ); ?></span>
											<h4 class="ajker-pata__item-title">
												<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
											</h4>
											<div class="ajker-pata__item-meta">
												<span><?php the_author(); ?></span> · <time><?php echo esc_html( get_the_date() ); ?></time>
											</div>
										</div>
									</article>
								<?php endwhile; wp_reset_postdata(); ?>
							</div>

						<?php else : ?>
							<!-- Placeholder -->
							<article class="card">
								<div class="card__thumb" style="aspect-ratio:16/9;background:linear-gradient(135deg, var(--color-navy), var(--color-sky-deep));display:flex;align-items:center;justify-content:center;color:var(--color-paper);font-family:var(--font-heading);font-weight:800;font-size:1.4rem;">
									স্মৃতির অলিন্দে একা এক সন্ধ্যা
								</div>
								<div class="card__body">
									<span class="tag tag--red" style="margin-bottom:0.6rem;">প্রবন্ধ</span>
									<h3 class="card__title" style="font-size:1.4rem;"><a href="#">শতাব্দীর সাহিত্য আন্দোলন ও ছোটপত্রের ভূমিকা</a></h3>
									<p class="card__excerpt">কীভাবে বিংশ শতকের লিটল ম্যাগাজিন আন্দোলন বাংলা সাহিত্যের মূল ধারায় নতুন প্রাণ প্রতিষ্ঠা করেছিল, তারই এক সামগ্রিক পর্যালোচনা।</p>
									<div class="card__meta"><span>ড. অমলেন্দু ভৌমিক</span><span class="card__meta-dot" aria-hidden="true"></span><time>১৫ অগ্রহায়ণ ১৪৩৩</time></div>
								</div>
							</article>

							<div class="sompadoker-rows">
								<?php
								$ed_items = array(
									array( 'cat' => 'গল্প', 'title' => 'অচেনা স্টেশনের শেষ ট্রেন', 'author' => 'সৌমিত্র রায়' ),
									array( 'cat' => 'কবিতা', 'title' => 'হলুদ পাতায় লেখা পঙ্‌ক্তিমালা', 'author' => 'মৌসুমী সেন' ),
									array( 'cat' => 'ভ্রমণ', 'title' => 'লাদাখের প্যাংগং হ্রদে সূর্যোদয়', 'author' => 'তানভীর হাসান' ),
									array( 'cat' => 'সাহিত্য', 'title' => 'জীবনানন্দ ও নির্জনতার দর্শন', 'author' => 'পল্লব ঘোষ' ),
								);
								foreach ( $ed_items as $item ) :
									?>
									<article class="sompadoker-row-item">
										<div class="ajker-pata__item-thumb" style="background:var(--color-sky-tint);display:flex;align-items:center;justify-content:center;font-family:var(--font-heading);font-weight:800;font-size:0.8rem;color:var(--color-navy);">
											<?php echo esc_html( $item['cat'] ); ?>
										</div>
										<div class="ajker-pata__item-content">
											<span class="tag tag--sky" style="font-size:0.68rem;padding:0.15rem 0.5rem;margin-bottom:0.25rem;"><?php echo esc_html( $item['cat'] ); ?></span>
											<h4 class="ajker-pata__item-title"><a href="#"><?php echo esc_html( $item['title'] ); ?></a></h4>
											<div class="ajker-pata__item-meta"><span><?php echo esc_html( $item['author'] ); ?></span></div>
										</div>
									</article>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

				</div>
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   4. ধারাবাহিক
		   ═══════════════════════════════════════════════════════ */
		case 'dharabahik':
			$kicker  = $get_kicker( 'dharabahik', 'উপন্যাস ও পর্ব' );
			$heading = $get_heading( 'dharabahik', 'ধারাবাহিক' );

			$serial_query = new WP_Query( array(
				'posts_per_page' => 3,
				'category_name'  => 'dharabahik',
				'post_status'    => 'publish',
			) );
			?>
			<section class="site-section" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="section-header">
						<div class="section-header__group">
							<?php if ( $kicker ) : ?>
								<span class="section-header__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h2 class="section-header__title"><?php echo esc_html( $heading ); ?></h2>
						</div>
						<a href="<?php echo esc_url( home_url( '/category/dharabahik' ) ); ?>" class="section-header__link">
							<?php esc_html_e( 'সকল পর্ব →', 'kornika' ); ?>
						</a>
					</div>

					<div class="grid-3">
						<?php
						if ( $serial_query->have_posts() ) :
							while ( $serial_query->have_posts() ) :
								$serial_query->the_post();
								$ep = get_post_meta( get_the_ID(), 'kornika_episode', true );
								if ( empty( $ep ) ) {
									$ep = 'পর্ব ' . ( $serial_query->current_post + 1 );
								}
								?>
								<article class="card dharabahik__card">
									<div class="dharabahik__badge"><?php echo esc_html( $ep ); ?></div>
									<?php if ( has_post_thumbnail() ) : ?>
										<a href="<?php the_permalink(); ?>">
											<?php the_post_thumbnail( 'kornika-card', array( 'class' => 'card__thumb' ) ); ?>
										</a>
									<?php else : ?>
										<div class="card__thumb" style="aspect-ratio:16/9;background:var(--color-peach-light);display:flex;align-items:center;justify-content:center;font-family:var(--font-heading);font-weight:800;color:var(--color-navy);font-size:1.1rem;">
											<?php echo esc_html( $ep ); ?>
										</div>
									<?php endif; ?>
									<div class="card__body">
										<span class="tag tag--peach" style="margin-bottom:0.5rem;"><?php esc_html_e( 'ধারাবাহিক উপন্যাস', 'kornika' ); ?></span>
										<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
										<p class="card__excerpt"><?php echo wp_trim_words( get_the_excerpt(), 18 ); ?></p>
										<div class="card__meta">
											<span><?php the_author(); ?></span>
											<span class="card__meta-dot" aria-hidden="true"></span>
											<time><?php echo esc_html( get_the_date() ); ?></time>
										</div>
									</div>
								</article>
								<?php
							endwhile;
							wp_reset_postdata();
						else :
							$sample_serials = array(
								array( 'ep' => 'পর্ব ১২', 'title' => 'অরণ্যের প্রাচীন ছায়া', 'author' => 'অনিন্দ্য রায়', 'desc' => 'পাহাড়ের গায়ে ঘন কুয়াশার পর্দা সরে যেতেই প্রকাশ পেল সেই রহস্যময় মন্দিরটির প্রাচীন প্রবেশদ্বার।' ),
								array( 'ep' => 'পর্ব ০৫', 'title' => 'জলতরঙ্গের সুর', 'author' => 'মৈত্রেয়ী চক্রবর্তী', 'desc' => 'নদীর বুকে ভেসে চলা ছোট ডিঙি নৌকায় এক কিশোরীর বাঁশির সুর ভেসে আসছিল রাত্রির নিস্তব্ধতায়।' ),
								array( 'ep' => 'পর্ব ০৮', 'title' => 'সীমানা পেরিয়ে ফেরা', 'author' => 'দেবাশিস মুখোপাধ্যায়', 'desc' => 'দীর্ঘ কুড়ি বছর পর নিজের জন্মভূমিতে ফিরে সুজিত দেখল পরিচিত বটগাছটি আজও ঠায় দাঁড়িয়ে আছে।' ),
							);
							foreach ( $sample_serials as $ss ) :
								?>
								<article class="card dharabahik__card">
									<div class="dharabahik__badge"><?php echo esc_html( $ss['ep'] ); ?></div>
									<div class="card__thumb" style="aspect-ratio:16/9;background:linear-gradient(135deg, var(--color-peach-light), var(--color-peach));display:flex;align-items:center;justify-content:center;font-family:var(--font-heading);font-weight:800;color:var(--color-navy);font-size:1.2rem;">
										<?php echo esc_html( $ss['title'] ); ?>
									</div>
									<div class="card__body">
										<span class="tag tag--peach" style="margin-bottom:0.5rem;"><?php esc_html_e( 'ধারাবাহিক উপন্যাস', 'kornika' ); ?></span>
										<h3 class="card__title"><a href="#"><?php echo esc_html( $ss['title'] ); ?></a></h3>
										<p class="card__excerpt"><?php echo esc_html( $ss['desc'] ); ?></p>
										<div class="card__meta">
											<span><?php echo esc_html( $ss['author'] ); ?></span>
											<span class="card__meta-dot" aria-hidden="true"></span>
											<time><?php echo esc_html( wp_date( 'j F Y' ) ); ?></time>
										</div>
									</div>
								</article>
								<?php
							endforeach;
						endif;
						?>
					</div>

				</div>
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   5. গল্পের পাতা (Horizontal-scrolling row of 5 white cards)
		   ═══════════════════════════════════════════════════════ */
		case 'golper_pata':
			$kicker  = $get_kicker( 'golper_pata', 'কথাসাহিত্য' );
			$heading = $get_heading( 'golper_pata', 'গল্পের পাতা' );

			$story_query = new WP_Query( array(
				'posts_per_page' => 5,
				'category_name'  => 'golpo',
				'post_status'    => 'publish',
			) );
			?>
			<section class="site-section site-section--peach full-bleed" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="section-header">
						<div class="section-header__group">
							<?php if ( $kicker ) : ?>
								<span class="section-header__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h2 class="section-header__title"><?php echo esc_html( $heading ); ?></h2>
						</div>
						<div class="story-scroll__nav" aria-label="<?php esc_attr_e( 'Scroll stories', 'kornika' ); ?>">
							<button type="button" class="story-scroll__btn story-scroll__btn--prev" aria-label="<?php esc_attr_e( 'Previous stories', 'kornika' ); ?>">‹</button>
							<button type="button" class="story-scroll__btn story-scroll__btn--next" aria-label="<?php esc_attr_e( 'Next stories', 'kornika' ); ?>">›</button>
						</div>
					</div>

					<div class="story-scroll">
						<div class="story-scroll__track">
							<?php
							if ( $story_query->have_posts() ) :
								while ( $story_query->have_posts() ) :
									$story_query->the_post();
									?>
									<article class="card story-scroll__card">
										<?php if ( has_post_thumbnail() ) : ?>
											<a href="<?php the_permalink(); ?>">
												<?php the_post_thumbnail( 'kornika-card', array( 'class' => 'card__thumb' ) ); ?>
											</a>
										<?php else : ?>
											<div class="card__thumb" style="aspect-ratio:16/9;background:var(--color-sky-tint);display:flex;align-items:center;justify-content:center;font-family:var(--font-heading);font-weight:700;color:var(--color-sky-deep);">
												<?php esc_html_e( 'ছোটগল্প', 'kornika' ); ?>
											</div>
										<?php endif; ?>
										<div class="card__body">
											<span class="tag tag--sky" style="margin-bottom:0.4rem;"><?php esc_html_e( 'গল্প', 'kornika' ); ?></span>
											<h3 class="card__title" style="font-size:1.05rem;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
											<p class="card__excerpt" style="font-size:0.9rem;"><?php echo wp_trim_words( get_the_excerpt(), 14 ); ?></p>
											<div class="card__meta"><span><?php the_author(); ?></span></div>
										</div>
									</article>
									<?php
								endwhile;
								wp_reset_postdata();
							else :
								$sample_stories = array(
									array( 'title' => 'বৃষ্টির পরে এক অচেনা দুপুর', 'author' => 'শর্মিষ্ঠা মজুমদার' ),
									array( 'title' => 'পুরোনো ডায়েরির শেষ পাতা', 'author' => 'শুভাশিস রায়' ),
									array( 'title' => 'পাহাড়ের বাঁকে নীল কুয়াশা', 'author' => 'তৃষা সেনগুপ্ত' ),
									array( 'title' => 'কাচের জানালায় রাতের ছায়া', 'author' => 'পার্থপ্রতিম সেন' ),
									array( 'title' => 'বকুলতলার শেষ চিঠি', 'author' => 'অদিতি ঘোষ' ),
								);
								foreach ( $sample_stories as $st ) :
									?>
									<article class="card story-scroll__card">
										<div class="card__thumb" style="aspect-ratio:16/9;background:linear-gradient(135deg, var(--color-paper), var(--color-sky-tint));display:flex;align-items:center;justify-content:center;font-family:var(--font-heading);font-weight:800;color:var(--color-sky-deep);">
											<?php esc_html_e( 'ছোটগল্প', 'kornika' ); ?>
										</div>
										<div class="card__body">
											<span class="tag tag--sky" style="margin-bottom:0.4rem;"><?php esc_html_e( 'গল্প', 'kornika' ); ?></span>
											<h3 class="card__title" style="font-size:1.05rem;"><a href="#"><?php echo esc_html( $st['title'] ); ?></a></h3>
											<p class="card__excerpt" style="font-size:0.9rem;">জীবনের এক সন্ধিক্ষণে এসে যখন সব পথ একাকার হয়ে গেল, তখনই শুরু হলো নতুন এক যাত্রা।</p>
											<div class="card__meta"><span><?php echo esc_html( $st['author'] ); ?></span></div>
										</div>
									</article>
									<?php
								endforeach;
							endif;
							?>
						</div>
					</div>

				</div>
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   6. সম্মানিত লেখক (3 portrait cards)
		   ═══════════════════════════════════════════════════════ */
		case 'sommanito_lekhok':
			$kicker  = $get_kicker( 'sommanito_lekhok', 'আমাদের গুণী লেখক' );
			$heading = $get_heading( 'sommanito_lekhok', 'সম্মানিত লেখক' );

			$authors = get_users( array(
				'number'  => 3,
				'orderby' => 'post_count',
				'order'   => 'DESC',
			) );
			?>
			<section class="site-section" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="section-header">
						<div class="section-header__group">
							<?php if ( $kicker ) : ?>
								<span class="section-header__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h2 class="section-header__title"><?php echo esc_html( $heading ); ?></h2>
						</div>
					</div>

					<div class="grid-3">
						<?php
						if ( ! empty( $authors ) && count( $authors ) >= 3 ) :
							foreach ( $authors as $auth ) :
								$bio = get_the_author_meta( 'description', $auth->ID );
								?>
								<article class="card author-card">
									<?php echo get_avatar( $auth->ID, 120, '', '', array( 'class' => 'author-card__avatar' ) ); ?>
									<h3 class="author-card__name"><?php echo esc_html( $auth->display_name ); ?></h3>
									<p class="author-card__role"><?php esc_html_e( 'নিয়মিত লেখক ও সাহিত্যিক', 'kornika' ); ?></p>
									<p class="author-card__bio">
										<?php echo esc_html( ! empty( $bio ) ? wp_trim_words( $bio, 16 ) : 'কর্ণিকার পাতায় নিয়মিত সাহিত্যচর্চা ও লেখালেখি করে চলেছেন।' ); ?>
									</p>
									<a href="<?php echo esc_url( get_author_posts_url( $auth->ID ) ); ?>" class="btn-submit" style="display:inline-flex;">
										<?php esc_html_e( 'লেখাসমগ্র →', 'kornika' ); ?>
									</a>
								</article>
								<?php
							endforeach;
						else :
							$sample_authors = array(
								array( 'name' => 'শঙ্খচিল মুখোপাধ্যায়', 'role' => 'কবি ও সাহিত্য সমালোচক', 'bio' => 'বিগত তিন দশক ধরে বাংলা কবিতার নতুন ধারা নির্মাণে অগ্রণী ভূমিকা পালন করে চলেছেন।' ),
								array( 'name' => 'মন্দিরা সেনগুপ্ত', 'role' => 'কথাসাহিত্যিক ও ঔপন্যাসিক', 'bio' => 'গ্রামীণ জীবন ও আধুনিক নাগরিক জীবনের দ্বন্দ্বে আলোড়িত একাধিক বিখ্যাত উপন্যাসের রচয়িতা।' ),
								array( 'name' => 'অশোক চক্রবর্তী', 'role' => 'ভ্রমণসাহিত্যিক ও প্রাবন্ধিক', 'bio' => 'হিমালয়ের দুর্গম অঞ্চল ও দেশ-বিদেশের প্রাচীন সংস্কৃতি নিয়ে নিয়মিত গবেষণাধর্মী লেখালেখি করেন।' ),
							);
							foreach ( $sample_authors as $sa ) :
								?>
								<article class="card author-card">
									<div class="author-card__avatar" style="display:flex;align-items:center;justify-content:center;font-family:var(--font-heading);font-size:2rem;font-weight:800;color:var(--color-navy);">
										<?php echo esc_html( mb_substr( $sa['name'], 0, 1 ) ); ?>
									</div>
									<h3 class="author-card__name"><?php echo esc_html( $sa['name'] ); ?></h3>
									<p class="author-card__role"><?php echo esc_html( $sa['role'] ); ?></p>
									<p class="author-card__bio"><?php echo esc_html( $sa['bio'] ); ?></p>
									<a href="#" class="btn-submit" style="display:inline-flex;">
										<?php esc_html_e( 'লেখাসমগ্র →', 'kornika' ); ?>
									</a>
								</article>
								<?php
							endforeach;
						endif;
						?>
					</div>

				</div>
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   7. কবিতার পাতা (2 large poem cards left, 4-item list, blue card right)
		   ═══════════════════════════════════════════════════════ */
		case 'kobitar_pata':
			$kicker  = $get_kicker( 'kobitar_pata', 'পদ্য ও সুর' );
			$heading = $get_heading( 'kobitar_pata', 'কবিতার পাতা' );

			$kobita_query = new WP_Query( array(
				'posts_per_page' => 6,
				'category_name'  => 'kobita',
				'post_status'    => 'publish',
			) );
			?>
			<section class="site-section site-section--alt full-bleed" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="section-header">
						<div class="section-header__group">
							<?php if ( $kicker ) : ?>
								<span class="section-header__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h2 class="section-header__title"><?php echo esc_html( $heading ); ?></h2>
						</div>
						<a href="<?php echo esc_url( home_url( '/category/kobita' ) ); ?>" class="section-header__link">
							<?php esc_html_e( 'আরো কবিতা →', 'kornika' ); ?>
						</a>
					</div>

					<div class="kobita-layout">

						<!-- Left: 2 large poem cards -->
						<div style="display:flex;flex-direction:column;gap:var(--gap);">
							<?php if ( $kobita_query->have_posts() ) : ?>
								<?php
								$large_poems = array_slice( $kobita_query->posts, 0, 2 );
								foreach ( $large_poems as $index => $post ) :
									setup_postdata( $post );
									?>
									<article class="poem-card">
										<span class="tag tag--sky"><?php echo esc_html( 0 === $index ? __( 'নির্বাচিত কবিতা', 'kornika' ) : __( 'নতুন কবিতা', 'kornika' ) ); ?></span>
										<h3 class="card__title" style="margin-top:0.75rem;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
										<div class="poem-card__lines">
											<?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '…' ) ); ?>
										</div>
										<p class="poem-card__poet">— <?php the_author(); ?></p>
									</article>
								<?php endforeach; wp_reset_postdata(); ?>
							<?php else : ?>
								<article class="poem-card">
									<span class="tag tag--sky"><?php esc_html_e( 'নির্বাচিত কবিতা', 'kornika' ); ?></span>
									<h3 class="card__title" style="margin-top:0.75rem;"><a href="#">মেঘের ডানায় ভেসে চলা দিন</a></h3>
									<div class="poem-card__lines">
										বাতাসের বুক চিরে যখন নামে ছায়া,<br>
										শব্দহীন চরাচরে জেগে রয় এক মায়া।<br>
										অরণ্যের পত্রালিতে শিশিরের গান—
									</div>
									<p class="poem-card__poet">— নন্দিনী রায়চৌধুরী</p>
								</article>

								<article class="poem-card">
									<span class="tag tag--sky"><?php esc_html_e( 'নতুন কবিতা', 'kornika' ); ?></span>
									<h3 class="card__title" style="margin-top:0.75rem;"><a href="#">রাত্রির শেষ স্টেশন</a></h3>
									<div class="poem-card__lines">
										একলা দাঁড়িয়ে থাকা ল্যাম্পপোস্ট জানে,<br>
										কত পথ মিশে গেছে অন্ধ গহ্বরে,<br>
										কুয়াশার চাদরে ঢাকা অচেনা বন্দরে।
									</div>
									<p class="poem-card__poet">— সুকান্ত ব্যানার্জী</p>
								</article>
							<?php endif; ?>
						</div>

						<!-- Middle: 4-item poem list -->
						<div class="kobita-list">
							<?php if ( $kobita_query->have_posts() ) : ?>
								<?php
								$list_poems = array_slice( $kobita_query->posts, 2, 4 );
								foreach ( $list_poems as $post ) :
									setup_postdata( $post );
									?>
									<article class="kobita-list-item">
										<h4 style="font-family:var(--font-heading);font-size:1rem;font-weight:700;margin-bottom:0.25rem;">
											<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
										</h4>
										<p style="font-size:0.85rem;color:var(--color-sky-deep);font-weight:700;font-family:var(--font-heading);">
											— <?php the_author(); ?>
										</p>
									</article>
								<?php endforeach; wp_reset_postdata(); ?>
							<?php else : ?>
								<?php
								$poem_samples = array(
									array( 'title' => 'হেমন্তের প্রথম রোদ্দুর', 'poet' => 'অশোক সেন' ),
									array( 'title' => 'ভাসমান শঙ্খমালা', 'poet' => 'অনিন্দিতা রায়' ),
									array( 'title' => 'শব্দহীন নদী ও পাথর', 'poet' => 'দেবাশিস ভৌমিক' ),
									array( 'title' => 'নীল পদ্মের গোপন চিঠি', 'poet' => 'তনুশ্রী মিত্র' ),
								);
								foreach ( $poem_samples as $lp ) :
									?>
									<article class="kobita-list-item">
										<h4 style="font-family:var(--font-heading);font-size:1rem;font-weight:700;margin-bottom:0.25rem;">
											<a href="#"><?php echo esc_html( $lp['title'] ); ?></a>
										</h4>
										<p style="font-size:0.85rem;color:var(--color-sky-deep);font-weight:700;font-family:var(--font-heading);">
											— <?php echo esc_html( $lp['poet'] ); ?>
										</p>
									</article>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>

						<!-- Right: Blue card (CTA) -->
						<div class="kobita-cta-card">
							<span class="tag tag--red" style="margin-bottom:1rem;"><?php esc_html_e( 'আপনার কলম', 'kornika' ); ?></span>
							<h3 style="font-family:var(--font-heading);font-weight:800;font-size:1.4rem;color:var(--color-navy);margin-bottom:0.75rem;line-height:1.3;">
								<?php esc_html_e( 'আপনার কবিতা পাঠান', 'kornika' ); ?>
							</h3>
							<p style="font-size:0.95rem;color:var(--color-ink2);line-height:1.7;margin-bottom:1.5rem;">
								<?php esc_html_e( 'কর্ণিকার পরবর্তী সংখ্যায় আপনার মৌলিক কবিতা প্রকাশের জন্য আজই আমাদের কাছে পাঠান।', 'kornika' ); ?>
							</p>
							<a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn-submit" style="display:inline-flex;">
								<?php esc_html_e( 'কবিতা পাঠান →', 'kornika' ); ?>
							</a>
						</div>

					</div><!-- .kobita-layout -->

				</div>
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   8. ভূতের গল্প (dark navy band, 4 white cards)
		   ═══════════════════════════════════════════════════════ */
		case 'bhuter_golpo':
			$kicker  = $get_kicker( 'bhuter_golpo', 'রহস্য ও রোমাঞ্চ' );
			$heading = $get_heading( 'bhuter_golpo', 'ভূতের গল্প' );

			$ghost_query = new WP_Query( array(
				'posts_per_page' => 4,
				'category_name'  => 'golpo',
				'post_status'    => 'publish',
			) );
			?>
			<section class="site-section site-section--night full-bleed" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="section-header">
						<div class="section-header__group">
							<?php if ( $kicker ) : ?>
								<span class="section-header__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h2 class="section-header__title"><?php echo esc_html( $heading ); ?></h2>
						</div>
					</div>

					<div class="grid-4">
						<?php if ( $ghost_query->have_posts() ) : ?>
							<?php while ( $ghost_query->have_posts() ) : $ghost_query->the_post(); ?>
								<article class="card">
									<?php if ( has_post_thumbnail() ) : ?>
										<a href="<?php the_permalink(); ?>">
											<?php the_post_thumbnail( 'kornika-card', array( 'class' => 'card__thumb' ) ); ?>
										</a>
									<?php else : ?>
										<div class="card__thumb" style="aspect-ratio:16/9;background:linear-gradient(135deg, var(--color-sky-night), var(--color-navy));display:flex;align-items:center;justify-content:center;color:var(--color-paper);font-family:var(--font-heading);font-weight:800;font-size:1.1rem;">
											<?php esc_html_e( 'রহস্য ও ভীতি', 'kornika' ); ?>
										</div>
									<?php endif; ?>
									<div class="card__body">
										<span class="tag tag--red" style="margin-bottom:0.4rem;"><?php esc_html_e( 'ভৌতিক', 'kornika' ); ?></span>
										<h3 class="card__title" style="font-size:1.05rem;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
										<p class="card__excerpt" style="font-size:0.88rem;"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '…' ) ); ?></p>
										<div class="card__meta"><span><?php the_author(); ?></span></div>
									</div>
								</article>
							<?php endwhile; wp_reset_postdata(); ?>
						<?php else : ?>
							<?php
							$ghost_samples = array(
								array( 'title' => 'অন্ধকার সিঁড়ির পদধ্বনি', 'author' => 'শৈবাল সেনগুপ্ত', 'desc' => 'পুরোনো রাজবাড়ির কাঠের সিঁড়িতে মাঝরাতে ঠিক বারোটা বাজলেই বেজে উঠত নুপূরের মৃদু ঝংকার।' ),
								array( 'title' => 'কুয়াশাঘেরা নির্জন ডাকবাংলো', 'author' => 'অভিজিৎ চ্যাটার্জী', 'desc' => 'ঝড়ের রাতে ডাকবাংলোর কেয়ারটেকার বারবার সাবধান করেছিল—কাচের জানালায় চোখ রাখবেন না।' ),
								array( 'title' => 'দখিন দুয়ারের বন্ধ সিন্দুক', 'author' => 'ঋতুপর্ণা বোস', 'desc' => 'মরিচা পড়া সিন্দুকটি খুলতেই ঘর ভরে গেল এক প্রাচীন চন্দন আর ভিজে মাটির গন্ধে।' ),
								array( 'title' => 'শ্মশানঘাটের শেষ যাত্রী', 'author' => 'দেবাশীষ পাল', 'desc' => 'ভরা পূর্ণিমার রাতে নদীর ঘাটে শেষ খেয়ায় যে মানুষটি উঠেছিল, তার মুখে কোনো ছায়া ছিল না।' ),
							);
							foreach ( $ghost_samples as $gs ) :
								?>
								<article class="card">
									<div class="card__thumb" style="aspect-ratio:16/9;background:linear-gradient(135deg, var(--color-sky-night), var(--color-navy));display:flex;align-items:center;justify-content:center;color:var(--color-paper);font-family:var(--font-heading);font-weight:800;font-size:1.1rem;">
										<?php esc_html_e( 'রহস্য ও ভীতি', 'kornika' ); ?>
									</div>
									<div class="card__body">
										<span class="tag tag--red" style="margin-bottom:0.4rem;"><?php esc_html_e( 'ভৌতিক', 'kornika' ); ?></span>
										<h3 class="card__title" style="font-size:1.05rem;"><a href="#"><?php echo esc_html( $gs['title'] ); ?></a></h3>
										<p class="card__excerpt" style="font-size:0.88rem;"><?php echo esc_html( $gs['desc'] ); ?></p>
										<div class="card__meta"><span><?php echo esc_html( $gs['author'] ); ?></span></div>
									</div>
								</article>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>

				</div>
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   9. ছোটদের পাতা (1 large + 2 small stories)
		   ═══════════════════════════════════════════════════════ */
		case 'chotoder_pata':
			$kicker  = $get_kicker( 'chotoder_pata', 'কিশোর সাহিত্য' );
			$heading = $get_heading( 'chotoder_pata', 'ছোটদের পাতা' );

			$chotoder_query = new WP_Query( array(
				'posts_per_page'      => 3,
				'post_status'         => 'publish',
				'ignore_sticky_posts' => true,
				'tax_query'           => array(
					'relation' => 'OR',
					array(
						'taxonomy' => 'category',
						'field'    => 'slug',
						'terms'    => array( 'chotoder' ),
					),
					array(
						'taxonomy' => 'post_tag',
						'field'    => 'slug',
						'terms'    => array( 'chotoder' ),
					),
				),
			) );
			?>
			<section class="site-section site-section--peach full-bleed" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="section-header">
						<div class="section-header__group">
							<?php if ( $kicker ) : ?>
								<span class="section-header__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h2 class="section-header__title"><?php echo esc_html( $heading ); ?></h2>
						</div>
					</div>

					<div class="chotoder-layout">
						<?php if ( $chotoder_query->have_posts() ) : ?>
							<?php
							$chotoder_posts  = $chotoder_query->posts;
							$featured_story  = $chotoder_posts[0];
							$secondary_story = array_slice( $chotoder_posts, 1, 2 );
							setup_postdata( $featured_story );
							?>

							<!-- 1 Large Story -->
							<article class="card">
								<?php if ( has_post_thumbnail() ) : ?>
									<a href="<?php the_permalink(); ?>">
										<?php the_post_thumbnail( 'kornika-hero', array( 'class' => 'card__thumb', 'style' => 'aspect-ratio:16/9;object-fit:cover;' ) ); ?>
									</a>
								<?php else : ?>
									<div class="card__thumb" style="aspect-ratio:16/9;background:linear-gradient(135deg, var(--color-peach), var(--color-sky-light));display:flex;align-items:center;justify-content:center;color:var(--color-navy);font-family:var(--font-heading);font-weight:800;font-size:1.5rem;">
										<?php esc_html_e( 'ছোটদের গল্প', 'kornika' ); ?>
									</div>
								<?php endif; ?>
								<div class="card__body">
									<span class="tag tag--sky" style="margin-bottom:0.6rem;"><?php esc_html_e( 'ছোটদের গল্প', 'kornika' ); ?></span>
									<h3 class="card__title" style="font-size:1.35rem;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<p class="card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '…' ) ); ?></p>
									<div class="card__meta"><span><?php the_author(); ?></span><span class="card__meta-dot" aria-hidden="true"></span><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></div>
								</div>
							</article>

							<!-- 2 Small Stories -->
							<div class="chotoder-stack">
								<?php foreach ( $secondary_story as $post ) : setup_postdata( $post ); ?>
									<article class="card" style="display:flex;gap:1rem;align-items:center;padding:1.25rem;">
										<?php if ( has_post_thumbnail() ) : ?>
											<a href="<?php the_permalink(); ?>" style="flex-shrink:0;">
												<?php the_post_thumbnail( 'kornika-thumb', array( 'style' => 'width:100px;height:80px;object-fit:cover;border-radius:1rem;border:1.5px solid var(--color-navy);' ) ); ?>
											</a>
										<?php else : ?>
											<div style="width:100px;height:80px;background:var(--color-peach-light);border-radius:1rem;border:1.5px solid var(--color-navy);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:0.8rem;flex-shrink:0;">
												<?php esc_html_e( 'ছোটদের', 'kornika' ); ?>
											</div>
										<?php endif; ?>
										<div>
											<span class="tag tag--red" style="font-size:0.65rem;padding:0.15rem 0.5rem;margin-bottom:0.3rem;"><?php esc_html_e( 'ছোটদের গল্প', 'kornika' ); ?></span>
											<h4 class="card__title" style="font-size:1rem;margin-bottom:0.3rem;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
											<div class="card__meta" style="border:none;padding:0;font-size:0.75rem;"><span><?php the_author(); ?></span></div>
										</div>
									</article>
								<?php endforeach; wp_reset_postdata(); ?>
							</div>
						<?php else : ?>
							<!-- 1 Large Story -->
							<article class="card">
								<div class="card__thumb" style="aspect-ratio:16/9;background:linear-gradient(135deg, var(--color-peach), var(--color-sky-light));display:flex;align-items:center;justify-content:center;color:var(--color-navy);font-family:var(--font-heading);font-weight:800;font-size:1.5rem;">
									চাঁদের দেশের রূপকথার পাখি
								</div>
								<div class="card__body">
									<span class="tag tag--sky" style="margin-bottom:0.6rem;"><?php esc_html_e( 'ছোটদের গল্প', 'kornika' ); ?></span>
									<h3 class="card__title" style="font-size:1.35rem;"><a href="#">নীল পাহাড়ি রাজার দেশে লাল পরীদের মেলা</a></h3>
									<p class="card__excerpt">টুনটুনি পাখি আর ছোট্ট রাজকুমারের এক অসম্ভব বন্ধুত্বের কাহিনি। কীভাবে তারা দুষ্টু রাক্ষসকে হারিয়ে বনে ফিরিয়ে আনল আলো।</p>
									<div class="card__meta"><span>কল্যাণী মুখোপাধ্যায়</span><span class="card__meta-dot" aria-hidden="true"></span><time>১৪ অগ্রহায়ণ ১৪৩৩</time></div>
								</div>
							</article>

							<!-- 2 Small Stories -->
							<div class="chotoder-stack">
								<article class="card" style="display:flex;gap:1rem;align-items:center;padding:1.25rem;">
									<div style="width:100px;height:80px;background:var(--color-peach-light);border-radius:1rem;border:1.5px solid var(--color-navy);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:0.8rem;flex-shrink:0;">
										ধাঁধা
									</div>
									<div>
										<span class="tag tag--red" style="font-size:0.65rem;padding:0.15rem 0.5rem;margin-bottom:0.3rem;">মজার খেলা</span>
										<h4 class="card__title" style="font-size:1rem;margin-bottom:0.3rem;"><a href="#">বুদ্ধির খেলা ও ছোটদের পাঁচালী</a></h4>
										<div class="card__meta" style="border:none;padding:0;font-size:0.75rem;"><span>সৌরভ চ্যাটার্জী</span></div>
									</div>
								</article>

								<article class="card" style="display:flex;gap:1rem;align-items:center;padding:1.25rem;">
									<div style="width:100px;height:80px;background:var(--color-sky-tint);border-radius:1rem;border:1.5px solid var(--color-navy);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:0.8rem;flex-shrink:0;">
										রোমাঞ্চ
									</div>
									<div>
										<span class="tag tag--sky" style="font-size:0.65rem;padding:0.15rem 0.5rem;margin-bottom:0.3rem;">কিশোর অভিযান</span>
										<h4 class="card__title" style="font-size:1rem;margin-bottom:0.3rem;"><a href="#">সুন্দরবনের গোপন দ্বীপে তিন বন্ধু</a></h4>
										<div class="card__meta" style="border:none;padding:0;font-size:0.75rem;"><span>রঞ্জন রায়</span></div>
									</div>
								</article>
							</div>
						<?php endif; ?>
					</div><!-- .chotoder-layout -->

				</div>
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   10. পাঠকের চিঠি (3 white quote cards)
		   ═══════════════════════════════════════════════════════ */
		case 'pathaker_chithi':
			$kicker  = $get_kicker( 'pathaker_chithi', 'মতামত ও প্রতিক্রিয়া' );
			$letters_query = new WP_Query( array(
				'posts_per_page'      => 3,
				'post_status'         => 'publish',
				'category_name'       => 'pathaker-kalam',
				'ignore_sticky_posts' => true,
			) );
			?>
			<section class="site-section" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="section-header">
						<div class="section-header__group">
							<?php if ( $kicker ) : ?>
								<span class="section-header__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h2 class="section-header__title"><?php echo esc_html( $heading ); ?></h2>
						</div>
					</div>

					<div class="grid-3">
						<?php if ( $letters_query->have_posts() ) : ?>
							<?php while ( $letters_query->have_posts() ) : $letters_query->the_post(); ?>
								<article class="card quote-card">
									<div class="quote-mark" aria-hidden="true">&ldquo;</div>
									<p class="quote-text"><?php echo esc_html( wp_trim_words( get_the_content(), 40, '…' ) ); ?></p>
									<div class="quote-author"><?php echo esc_html( get_the_author() ); ?></div>
								</article>
							<?php endwhile; wp_reset_postdata(); ?>
						<?php else : ?>
							<?php
							$letters = array(
								array(
									'text'   => 'কর্ণিকার প্রতিটি সংখ্যার অলঙ্করণ ও কাগজের মতো আভা সত্যিই মুগ্ধ করে। বিশেষ করে ধারাবাহিক উপন্যাসটির নতুন পর্বের জন্য প্রতি রবিবার গভীর আগ্রহে অপেক্ষা করি।',
									'author' => 'সায়ন্তন মুখোপাধ্যায় · কলকাতা',
								),
								array(
									'text'   => 'ডিজিটাল যুগে এসে এমন একটি পরিচ্ছন্ন সাহিত্য পত্রিকা পাওয়া আনন্দের বিষয়। নতুন কবিদের সুযোগ করে দেওয়ার উদ্যোগটি প্রশংসনীয়। শুভকামনা রইল।',
									'author' => 'ফারহানা আহমেদ · ঢাকা',
								),
								array(
									'text'   => 'ভ্রমণ সাহিত্য ও প্রবন্ধের বিভাগ দুটি অসাধারণ সমৃদ্ধ। প্রতিটি লেখার ভাষা ও সম্পাদনা উঁচু মানের পরিচয় দেয়। কর্ণিকার দীর্ঘায়ু কামনা করি।',
									'author' => 'অশোককুমার মিত্র · শিলিগুড়ি',
								),
							);
							foreach ( $letters as $let ) :
								?>
								<article class="card quote-card">
									<div class="quote-mark" aria-hidden="true">&ldquo;</div>
									<p class="quote-text"><?php echo esc_html( $let['text'] ); ?></p>
									<div class="quote-author"><?php echo esc_html( $let['author'] ); ?></div>
								</article>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>

				</div>
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   11. NEWSLETTER (pale sky-tint panel with email form)
		   ═══════════════════════════════════════════════════════ */
		case 'newsletter':
			$kicker  = $get_kicker( 'newsletter', 'সরাসরি ইনবক্সে' );
			$heading = $get_heading( 'newsletter', 'কর্ণিকা সাহিত্য বার্তা' );

			$newsletter_action = get_theme_mod( 'kornika_newsletter_action', '' );
			$newsletter_status = isset( $_GET['newsletter'] ) ? sanitize_key( wp_unslash( $_GET['newsletter'] ) ) : '';
			?>
			<section class="site-section full-bleed" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="newsletter-panel">
						<?php if ( $kicker ) : ?>
							<span class="section-header__kicker" style="margin-bottom:0.5rem;display:inline-block;"><?php echo esc_html( $kicker ); ?></span>
						<?php endif; ?>
						<h2 style="font-family:var(--font-heading);font-weight:800;font-size:clamp(1.8rem, 4vw, 2.5rem);color:var(--color-navy);margin-bottom:0.75rem;">
							<?php echo esc_html( $heading ); ?>
						</h2>
						<p style="font-family:var(--font-body);font-size:1.1rem;color:var(--color-ink2);max-width:54ch;margin-inline:auto;line-height:1.7;">
							<?php esc_html_e( 'প্রতি রবিবার নতুন কবিতা, বাছাই গল্প ও সাহিত্যের সেরা খবরাখবর নিয়ে আপনার ইনবক্সে পৌঁছাবে কর্ণিকার বিশেষ সাহিত্য বুলেটিন।', 'kornika' ); ?>
						</p>

						<form class="newsletter-form" action="<?php echo esc_url( $newsletter_action ? $newsletter_action : admin_url( 'admin-post.php' ) ); ?>" method="post">
							<?php if ( ! $newsletter_action ) : ?>
								<input type="hidden" name="action" value="kornika_subscribe">
								<?php wp_nonce_field( 'kornika_subscribe', 'kornika_subscribe_nonce' ); ?>
							<?php endif; ?>
							<input
								type="email"
								name="email"
								class="newsletter-input"
								placeholder="<?php esc_attr_e( 'আপনার ইমেইল ঠিকানা লিখুন...', 'kornika' ); ?>"
								required
								aria-label="<?php esc_attr_e( 'Email address', 'kornika' ); ?>"
							>
							<button type="submit" class="btn-submit" style="font-size:0.95rem;padding:0.8rem 1.6rem;cursor:pointer;">
								<?php esc_html_e( 'নিবন্ধন করুন', 'kornika' ); ?>
							</button>
						</form>

						<?php if ( 'success' === $newsletter_status ) : ?>
							<p style="margin-top:1rem;font-family:var(--font-heading);font-weight:700;color:var(--color-sky-deep);"><?php esc_html_e( 'ধন্যবাদ! আপনার ইমেইল নিবন্ধিত হয়েছে।', 'kornika' ); ?></p>
						<?php elseif ( 'invalid' === $newsletter_status ) : ?>
							<p style="margin-top:1rem;font-family:var(--font-heading);font-weight:700;color:var(--color-red);"><?php esc_html_e( 'অনুগ্রহ করে একটি সঠিক ইমেইল ঠিকানা দিন।', 'kornika' ); ?></p>
						<?php elseif ( 'error' === $newsletter_status ) : ?>
							<p style="margin-top:1rem;font-family:var(--font-heading);font-weight:700;color:var(--color-red);"><?php esc_html_e( 'নিবন্ধন সম্পন্ন হয়নি, আবার চেষ্টা করুন।', 'kornika' ); ?></p>
						<?php endif; ?>
					</div>

				</div>
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   12. জেনে রাখুন (3 columns)
		   ═══════════════════════════════════════════════════════ */
		case 'jene_rakhun':
			$kicker  = $get_kicker( 'jene_rakhun', 'সাহিত্য ও সংস্কৃতি চর্চা' );
			$heading = $get_heading( 'jene_rakhun', 'জেনে রাখুন' );

			$probondho_query = new WP_Query( array(
				'posts_per_page'      => 4,
				'category_name'       => 'prabandha',
				'post_status'         => 'publish',
				'ignore_sticky_posts' => true,
			) );

			$short_query = new WP_Query( array(
				'posts_per_page'      => 3,
				'post_status'         => 'publish',
				'tag'                 => '5-minute',
				'ignore_sticky_posts' => true,
			) );

			if ( ! $short_query->have_posts() ) {
				$short_query = new WP_Query( array(
					'posts_per_page'      => 3,
					'post_status'         => 'publish',
					'ignore_sticky_posts' => true,
				) );
			}

			$bn_today = kornika_bengali_date();
			?>
			<section class="site-section site-section--alt full-bleed" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="section-header">
						<div class="section-header__group">
							<?php if ( $kicker ) : ?>
								<span class="section-header__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h2 class="section-header__title"><?php echo esc_html( $heading ); ?></h2>
						</div>
					</div>

					<div class="grid-3">
						<!-- (a) প্রবন্ধ list -->
						<article class="card jene-card" style="padding:1.5rem;">
							<span class="tag tag--peach" style="margin-bottom:0.75rem;"><?php esc_html_e( 'প্রবন্ধ', 'kornika' ); ?></span>
							<h3 class="card__title" style="font-size:1.2rem;margin-bottom:1rem;">
								<a href="<?php echo esc_url( home_url( '/category/prabandha' ) ); ?>"><?php esc_html_e( 'প্রবন্ধ', 'kornika' ); ?></a>
							</h3>
							<?php if ( $probondho_query->have_posts() ) : ?>
								<div class="jene-list">
									<?php while ( $probondho_query->have_posts() ) : $probondho_query->the_post(); ?>
										<div class="jene-list-item">
											<h4 style="font-family:var(--font-heading);font-size:1rem;font-weight:700;margin-bottom:0.25rem;">
												<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
											</h4>
											<div class="card__meta" style="border:none;padding:0;font-size:0.75rem;">
												<span><?php the_author(); ?></span>
												<span class="card__meta-dot" aria-hidden="true"></span>
												<time><?php echo esc_html( get_the_date() ); ?></time>
											</div>
										</div>
									<?php endwhile; wp_reset_postdata(); ?>
								</div>
							<?php else : ?>
								<p class="card__excerpt"><?php esc_html_e( 'এখনো কোনো প্রবন্ধ প্রকাশিত হয়নি।', 'kornika' ); ?></p>
							<?php endif; ?>
						</article>

						<!-- (b) বাংলা ক্যালেন্ডার -->
						<article class="card jene-card bengali-calendar" style="padding:1.5rem;text-align:center;">
							<span class="tag tag--sky" style="margin-bottom:0.75rem;"><?php esc_html_e( 'বাংলা ক্যালেন্ডার', 'kornika' ); ?></span>
							<h3 class="card__title" style="font-size:1.2rem;margin-bottom:1rem;"><?php esc_html_e( 'আজকের বাংলা তারিখ', 'kornika' ); ?></h3>
							<p style="font-family:var(--font-heading);font-weight:700;font-size:0.95rem;color:var(--color-sky-deep);margin-bottom:0.5rem;">
								<?php echo esc_html( $bn_today['weekday'] ); ?>
							</p>
							<div style="font-family:var(--font-heading);font-weight:800;font-size:3rem;line-height:1;color:var(--color-navy);margin-bottom:0.5rem;">
								<?php echo esc_html( $bn_today['day_bn'] ); ?>
							</div>
							<p style="font-family:var(--font-heading);font-weight:800;font-size:1.1rem;color:var(--color-navy);margin-bottom:0.5rem;">
								<?php echo esc_html( $bn_today['month_name'] . ' ' . $bn_today['year_bn'] . ' বঙ্গাব্দ' ); ?>
							</p>
							<p style="font-size:0.85rem;color:var(--color-ink2);margin-bottom:0;">
								<?php echo esc_html( $bn_today['season'] . 'কাল' ); ?>
							</p>
						</article>

						<!-- (c) ৫ মিনিটের লেখা -->
						<article class="card jene-card" style="padding:1.5rem;">
							<span class="tag tag--red" style="margin-bottom:0.75rem;"><?php esc_html_e( '৫ মিনিটের লেখা', 'kornika' ); ?></span>
							<h3 class="card__title" style="font-size:1.2rem;margin-bottom:1rem;"><?php esc_html_e( 'অল্প সময়ে পড়ার মতো', 'kornika' ); ?></h3>
							<?php if ( $short_query->have_posts() ) : ?>
								<div class="jene-list">
									<?php while ( $short_query->have_posts() ) : $short_query->the_post(); ?>
										<div class="jene-list-item">
											<h4 style="font-family:var(--font-heading);font-size:1rem;font-weight:700;margin-bottom:0.25rem;">
												<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
											</h4>
											<p style="font-size:0.8rem;color:var(--color-ink2);margin-bottom:0.25rem;">
												<?php echo esc_html( wp_trim_words( get_the_excerpt(), 10, '…' ) ); ?>
											</p>
											<div class="card__meta" style="border:none;padding:0;font-size:0.75rem;"><span><?php the_author(); ?></span></div>
										</div>
									<?php endwhile; wp_reset_postdata(); ?>
								</div>
							<?php else : ?>
								<p class="card__excerpt"><?php esc_html_e( 'শীঘ্রই নতুন ছোট লেখা যোগ হবে।', 'kornika' ); ?></p>
							<?php endif; ?>
						</article>
					</div>

				</div>
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   13. ভ্রমণের ডাকটিকিট (horizontal stamp cards)
		   ═══════════════════════════════════════════════════════ */
		case 'bhramaner_daktikit':
			$kicker  = $get_kicker( 'bhramaner_daktikit', 'দেশ-বিদেশ' );
			$heading = $get_heading( 'bhramaner_daktikit', 'ভ্রমণের ডাকটিকিট' );

			$travel_query = new WP_Query( array(
				'posts_per_page' => 4,
				'category_name'  => 'bhraman',
				'post_status'    => 'publish',
			) );
			?>
			<section class="site-section" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="section-header">
						<div class="section-header__group">
							<?php if ( $kicker ) : ?>
								<span class="section-header__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h2 class="section-header__title"><?php echo esc_html( $heading ); ?></h2>
						</div>
						<a href="<?php echo esc_url( home_url( '/category/bhraman' ) ); ?>" class="section-header__link">
							<?php esc_html_e( 'সব ভ্রমণকাহিনি →', 'kornika' ); ?>
						</a>
						<div class="story-scroll__nav" aria-label="<?php esc_attr_e( 'Scroll travel stamps', 'kornika' ); ?>">
							<button type="button" class="story-scroll__btn stamp-scroll__btn--prev" aria-label="<?php esc_attr_e( 'Previous stamps', 'kornika' ); ?>">‹</button>
							<button type="button" class="story-scroll__btn stamp-scroll__btn--next" aria-label="<?php esc_attr_e( 'Next stamps', 'kornika' ); ?>">›</button>
						</div>
					</div>

					<div class="stamp-scroll">
						<div class="stamp-scroll__track">
							<?php if ( $travel_query->have_posts() ) : ?>
								<?php while ( $travel_query->have_posts() ) : $travel_query->the_post(); ?>
									<?php
									$stamp_cats = get_the_category();
									$stamp_cat  = ! empty( $stamp_cats ) ? $stamp_cats[0]->name : __( 'ভ্রমণ', 'kornika' );
									?>
									<article class="stamp-card">
										<div class="stamp-badge"><?php echo esc_html( $stamp_cat ); ?> · <?php echo esc_html( get_the_date( 'Y' ) ); ?></div>
										<?php if ( has_post_thumbnail() ) : ?>
											<a href="<?php the_permalink(); ?>">
												<?php the_post_thumbnail( 'kornika-card', array( 'class' => 'card__thumb' ) ); ?>
											</a>
										<?php else : ?>
											<div class="card__thumb" style="aspect-ratio:16/9;background:linear-gradient(135deg, var(--color-paper), var(--color-sky-tint));display:flex;align-items:center;justify-content:center;font-family:var(--font-heading);font-weight:800;color:var(--color-navy);font-size:1.15rem;">
												📮 <?php echo esc_html( $stamp_cat ); ?>
											</div>
										<?php endif; ?>
										<div class="card__body">
											<h3 class="card__title" style="font-size:1.15rem;"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
											<div class="card__meta">
												<span><?php the_author(); ?></span>
												<span class="card__meta-dot" aria-hidden="true"></span>
												<time><?php echo esc_html( get_the_date() ); ?></time>
											</div>
										</div>
									</article>
								<?php endwhile; wp_reset_postdata(); ?>
							<?php else : ?>
								<?php
								$stamp_samples = array(
									array( 'dest' => 'লাদাখ · ভারত', 'year' => '২০২৬', 'title' => 'হিমালয়ের শান্ত উপত্যকা ও লামাদের প্রার্থনার ধ্বনি', 'author' => 'অরিন্দম সেন' ),
									array( 'dest' => 'কক্সবাজার · বাংলাদেশ', 'year' => '২০২৬', 'title' => 'বিশ্বের দীর্ঘতম সৈকতে সূর্যাস্তের এক নিস্তব্ধ বেলা', 'author' => 'নুসরাত জাহান' ),
									array( 'dest' => 'কিয়োটো · জাপান', 'year' => '২০২৫', 'title' => 'চেরি ব্লসমের ছায়ায় জাপানের প্রাচীন মন্দিরের ইতিহাস', 'author' => 'শৌভিক ভট্টাচার্য' ),
								);
								foreach ( $stamp_samples as $st ) :
									?>
									<article class="stamp-card">
										<div class="stamp-badge"><?php echo esc_html( $st['dest'] ); ?> · <?php echo esc_html( $st['year'] ); ?></div>
										<div class="card__thumb" style="aspect-ratio:16/9;background:linear-gradient(135deg, var(--color-paper), var(--color-sky-tint));display:flex;align-items:center;justify-content:center;font-family:var(--font-heading);font-weight:800;color:var(--color-navy);font-size:1.15rem;">
											📮 <?php echo esc_html( $st['dest'] ); ?>
										</div>
										<div class="card__body">
											<h3 class="card__title" style="font-size:1.15rem;"><a href="#"><?php echo esc_html( $st['title'] ); ?></a></h3>
											<div class="card__meta">
												<span><?php echo esc_html( $st['author'] ); ?></span>
												<span class="card__meta-dot" aria-hidden="true"></span>
												<time><?php echo esc_html( wp_date( 'j F Y' ) ); ?></time>
											</div>
										</div>
									</article>
								<?php endforeach; ?>
							<?php endif; ?>
						</div>
					</div>

				</div>
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   14. নতুন কলম (4 writer cards with coloured circular avatars)
		   ═══════════════════════════════════════════════════════ */
		case 'notun_kolom':
			$kicker  = $get_kicker( 'notun_kolom', 'উদীয়মান প্রতিভা' );
			$heading = $get_heading( 'notun_kolom', 'নতুন কলম' );
			?>
			<section class="site-section site-section--peach full-bleed" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="section-header">
						<div class="section-header__group">
							<?php if ( $kicker ) : ?>
								<span class="section-header__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h2 class="section-header__title"><?php echo esc_html( $heading ); ?></h2>
						</div>
					</div>

					<div class="grid-4">
						<?php
						$colors = array( 'peach', 'sky', 'pink', 'navy' );
						$new_writers = get_users( array(
							'number'  => 4,
							'orderby' => 'registered',
							'order'   => 'DESC',
						) );
						if ( ! empty( $new_writers ) ) :
							foreach ( $new_writers as $index => $nw ) :
								$latest_post = get_posts( array(
									'author'         => $nw->ID,
									'posts_per_page' => 1,
									'post_status'    => 'publish',
								) );
								$piece = ! empty( $latest_post ) ? $latest_post[0]->post_title : '';
								$color = $colors[ $index % count( $colors ) ];
								?>
								<article class="card writer-card">
									<div class="writer-avatar writer-avatar--<?php echo esc_attr( $color ); ?>" style="display:flex;align-items:center;justify-content:center;font-family:var(--font-heading);font-weight:800;font-size:1.8rem;color:var(--color-navy);">
										<?php echo esc_html( mb_substr( $nw->display_name, 0, 1 ) ); ?>
									</div>
									<h3 class="writer-name"><?php echo esc_html( $nw->display_name ); ?></h3>
									<p class="writer-genre"><?php esc_html_e( 'নতুন লেখক', 'kornika' ); ?></p>
									<?php if ( $piece ) : ?>
										<p style="font-size:0.85rem;color:var(--color-ink2);margin-bottom:1rem;">
											<?php esc_html_e( 'প্রথম প্রকাশ:', 'kornika' ); ?> <strong>&ldquo;<?php echo esc_html( $piece ); ?>&rdquo;</strong>
										</p>
									<?php endif; ?>
									<a href="<?php echo esc_url( get_author_posts_url( $nw->ID ) ); ?>" class="btn-primary" style="font-size:0.8rem;padding:0.4rem 0.9rem;">
										<?php esc_html_e( 'লেখা পড়ুন →', 'kornika' ); ?>
									</a>
								</article>
							<?php endforeach; ?>
						<?php else : ?>
							<?php
							$sample_writers = array(
								array( 'name' => 'অঙ্কিতা চক্রবর্তী', 'genre' => 'নবীন কবি', 'piece' => 'নদীর বুকে একলা চাঁদ', 'color' => 'peach' ),
								array( 'name' => 'সৈকত মজুমদার', 'genre' => 'গল্পকার', 'piece' => 'শেষ বিকেলের জলছবি', 'color' => 'sky' ),
								array( 'name' => 'প্রিয়াঙ্কা ভৌমিক', 'genre' => 'প্রাবন্ধিক', 'piece' => 'আধুনিকতার পদধ্বনি', 'color' => 'pink' ),
								array( 'name' => 'তানভীর রহমান', 'genre' => 'ভ্রমণ লেখক', 'piece' => 'পাহাড়ের শেষ পথ', 'color' => 'navy' ),
							);
							foreach ( $sample_writers as $nw ) :
								?>
								<article class="card writer-card">
									<div class="writer-avatar writer-avatar--<?php echo esc_attr( $nw['color'] ); ?>" style="display:flex;align-items:center;justify-content:center;font-family:var(--font-heading);font-weight:800;font-size:1.8rem;color:var(--color-navy);">
										<?php echo esc_html( mb_substr( $nw['name'], 0, 1 ) ); ?>
									</div>
									<h3 class="writer-name"><?php echo esc_html( $nw['name'] ); ?></h3>
									<p class="writer-genre"><?php echo esc_html( $nw['genre'] ); ?></p>
									<p style="font-size:0.85rem;color:var(--color-ink2);margin-bottom:1rem;">
										<?php esc_html_e( 'প্রথম প্রকাশ:', 'kornika' ); ?> <strong>&ldquo;<?php echo esc_html( $nw['piece'] ); ?>&rdquo;</strong>
									</p>
									<a href="#" class="btn-primary" style="font-size:0.8rem;padding:0.4rem 0.9rem;">
										<?php esc_html_e( 'লেখা পড়ুন →', 'kornika' ); ?>
									</a>
								</article>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>

				</div>
			</section>
			<?php
			break;

		/* ═══════════════════════════════════════════════════════
		   15. আজকের খেলা (Placeholder block)
		   ═══════════════════════════════════════════════════════ */
		case 'ajker_khela':
			$kicker  = $get_kicker( 'ajker_khela', 'বুদ্ধি ও বিনোদন' );
			$heading = $get_heading( 'ajker_khela', 'আজকের খেলা' );
			?>
			<section class="site-section" aria-label="<?php echo esc_attr( $heading ); ?>">
				<div class="site-container">

					<div class="section-header">
						<div class="section-header__group">
							<?php if ( $kicker ) : ?>
								<span class="section-header__kicker"><?php echo esc_html( $kicker ); ?></span>
							<?php endif; ?>
							<h2 class="section-header__title"><?php echo esc_html( $heading ); ?></h2>
						</div>
					</div>

					<div class="khela-teaser">
						<div style="font-size:3rem;margin-bottom:0.75rem;" aria-hidden="true">🧩 🎲 ✍️</div>
						<h3 style="font-family:var(--font-heading);font-weight:800;font-size:1.6rem;color:var(--color-navy);margin-bottom:0.5rem;">
							<?php esc_html_e( 'শব্দছক, সাহিত্য কুইজ ও ধাঁধা', 'kornika' ); ?>
						</h3>
						<p style="font-size:1.05rem;color:var(--color-ink2);max-width:48ch;margin-inline:auto;line-height:1.7;">
							<?php esc_html_e( 'আজকের খেলা বিভাগটি শীঘ্রই যুক্ত হচ্ছে। এখানে পাঠকেরা পাবেন বুদ্ধির খোরাক, বাংলা শব্দছক ও আকর্ষণীয় সাহিত্য প্রতিযোগিতা।', 'kornika' ); ?>
						</p>
					</div>

				</div>
			</section>
			<?php
			break;

	} // endswitch
} // endforeach

get_footer();
