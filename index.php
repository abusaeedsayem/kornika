<?php
/**
 * The main template file.
 *
 * Serves as the plain blog list for latest posts (no hero),
 * with standard post grid, sidebar and pagination.
 *
 * @package Kornika
 */

get_header(); ?>

<div class="site-container" style="padding-top:2.5rem;padding-bottom:3.5rem;">

	<div class="section-header">
		<div class="section-header__group">
			<span class="section-header__kicker"><?php esc_html_e( 'পত্রিকার পাতা', 'kornika' ); ?></span>
			<h1 class="section-header__title">
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} else {
					esc_html_e( 'সকল লেখা', 'kornika' );
				}
				?>
			</h1>
		</div>
	</div>

	<div class="content-sidebar-wrap" style="padding:0;">

		<!-- Main Post List -->
		<main id="main" class="site-main" role="main">

			<?php if ( have_posts() ) : ?>

				<div class="grid-2">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
									<?php the_post_thumbnail( 'kornika-card', array( 'class' => 'card__thumb', 'loading' => 'lazy' ) ); ?>
								</a>
							<?php else : ?>
								<div class="card__thumb" style="aspect-ratio:16/9;background:var(--color-peach-light);display:flex;align-items:center;justify-content:center;color:var(--color-peach-deep);font-family:var(--font-heading);font-weight:700;">
									<?php esc_html_e( 'কর্ণিকা সাহিত্য', 'kornika' ); ?>
								</div>
							<?php endif; ?>

							<div class="card__body">
								<span class="card__category">
									<?php
									$cats = get_the_category();
									echo esc_html( ! empty( $cats ) ? $cats[0]->name : 'সাহিত্য' );
									?>
								</span>

								<h2 class="card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>

								<p class="card__excerpt">
									<?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
								</p>

								<div class="card__meta">
									<span><?php the_author(); ?></span>
									<span class="card__meta-dot" aria-hidden="true"></span>
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
										<?php echo esc_html( get_the_date() ); ?>
									</time>
								</div>
							</div>
						</article>
					<?php endwhile; ?>
				</div><!-- .grid-2 -->

				<?php
				the_posts_pagination( array(
					'mid_size'  => 2,
					'prev_text' => esc_html__( '‹ আগের পাতা', 'kornika' ),
					'next_text' => esc_html__( 'পরের পাতা ›', 'kornika' ),
					'class'     => 'pagination',
				) );
				?>

			<?php else : ?>

				<div class="card" style="padding:3rem 2rem;text-align:center;">
					<h2 style="font-family:var(--font-heading);font-size:1.5rem;margin-bottom:0.75rem;">
						<?php esc_html_e( 'কোনো লেখা পাওয়া যায়নি', 'kornika' ); ?>
					</h2>
					<p style="color:var(--color-ink2);margin-bottom:1.5rem;">
						<?php esc_html_e( 'এখনও কোনো লেখা প্রকাশিত হয়নি। শীঘ্রই নতুন রচনা প্রকাশিত হবে।', 'kornika' ); ?>
					</p>
					<?php get_search_form(); ?>
				</div>

			<?php endif; ?>

		</main><!-- #main -->

		<!-- Sidebar -->
		<aside class="sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'kornika' ); ?>">
			<?php if ( is_active_sidebar( 'primary-sidebar' ) ) : ?>
				<?php dynamic_sidebar( 'primary-sidebar' ); ?>
			<?php else : ?>
				<div class="sidebar__widget card" style="padding:1.5rem;">
					<h3 class="sidebar__widget-title"><?php esc_html_e( 'সম্পাদকের পছন্দ', 'kornika' ); ?></h3>
					<p style="font-size:0.9rem;color:var(--color-ink2);line-height:1.6;margin-bottom:1rem;">
						<?php esc_html_e( 'কর্ণিকার নির্বাচিত কবিতা, গল্প ও সাহিত্যালোচনার সংকলন।', 'kornika' ); ?>
					</p>
					<a href="<?php echo esc_url( home_url( '/category/golpo' ) ); ?>" class="btn-primary" style="font-size:0.85rem;padding:0.4rem 0.9rem;">
						<?php esc_html_e( 'বাছাই লেখা পড়ুন →', 'kornika' ); ?>
					</a>
				</div>

				<div class="sidebar__widget card" style="padding:1.5rem;text-align:center;background:var(--color-sky-tint);">
					<h3 style="font-family:var(--font-heading);font-weight:800;font-size:1.15rem;margin-bottom:0.5rem;">
						<?php esc_html_e( 'আপনার লেখা পাঠান', 'kornika' ); ?>
					</h3>
					<p style="font-size:0.85rem;color:var(--color-ink2);margin-bottom:1rem;">
						<?php esc_html_e( 'কর্ণিকায় কবিতা, গল্প বা প্রবন্ধ প্রকাশ করতে আজই পাঠান।', 'kornika' ); ?>
					</p>
					<a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn-submit" style="display:inline-flex;">
						<?php esc_html_e( 'লেখা পাঠান', 'kornika' ); ?>
					</a>
				</div>
			<?php endif; ?>
		</aside><!-- .sidebar -->

	</div><!-- .content-sidebar-wrap -->

</div><!-- .site-container -->

<?php get_footer(); ?>
