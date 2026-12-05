<?php get_header(); ?>

<div class="site-container">
	<div class="content-sidebar-wrap">

		<main id="main" class="site-main" role="main">

			<?php if ( have_posts() ) : ?>

				<header class="single-post__header" style="border-bottom:none;padding-bottom:0;">
					<div class="section-header__group">
						<span class="section-header__kicker"><?php esc_html_e( 'সংরক্ষণাগার', 'kornika' ); ?></span>
						<?php
						if ( is_category() ) {
							echo '<h1 class="section-header__title">' . esc_html( single_cat_title( '', false ) ) . '</h1>';
							$cat_description = category_description();
							if ( $cat_description ) {
								echo '<div class="archive-description" style="margin-top:0.75rem;color:var(--color-ink2);font-size:1rem;">' . wp_kses_post( $cat_description ) . '</div>';
							}
						} elseif ( is_tag() ) {
							echo '<h1 class="section-header__title">' . esc_html( single_tag_title( '', false ) ) . '</h1>';
						} elseif ( is_author() ) {
							echo '<h1 class="section-header__title">' . esc_html( get_the_author() ) . '</h1>';
						} else {
							echo '<h1 class="section-header__title">' . esc_html( get_bloginfo( 'name' ) ) . '</h1>';
						}
						?>
					</div>
				</header>

				<div class="grid-3" style="margin-top:1.5rem;">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
									<?php the_post_thumbnail( 'kornika-card', array( 'class' => 'card__thumb', 'loading' => 'lazy' ) ); ?>
								</a>
							<?php endif; ?>
							<div class="card__body">
								<span class="card__category">
									<?php
									$cats = get_the_category();
									echo esc_html( $cats ? $cats[0]->name : '' );
									?>
								</span>
								<h2 class="card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<p class="card__excerpt"><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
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
				</div>

				<?php the_posts_pagination( array(
					'mid_size'           => 2,
					'prev_text'          => esc_html__( '‹ আগের পাতা', 'kornika' ),
					'next_text'          => esc_html__( 'পরের পাতা ›', 'kornika' ),
					'class'              => 'pagination',
				) ); ?>

			<?php else : ?>

				<div style="padding:3rem 0;text-align:center;">
					<h1 style="font-family:var(--font-heading);font-size:1.5rem;margin-bottom:1rem;">
						<?php esc_html_e( 'কিছু পাওয়া যায়নি।', 'kornika' ); ?>
					</h1>
					<p style="color:var(--color-ink2);">
						<?php esc_html_e( 'আপনার অনুসন্ধান পরিবর্তন করে আবার চেষ্টা করুন।', 'kornika' ); ?>
					</p>
					<?php get_search_form(); ?>
				</div>

			<?php endif; ?>

		</main>

		<aside class="sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'kornika' ); ?>">
			<?php
			if ( is_active_sidebar( 'primary-sidebar' ) ) {
				dynamic_sidebar( 'primary-sidebar' );
			}
			?>
		</aside>

	</div>
</div>

<?php get_footer(); ?>
