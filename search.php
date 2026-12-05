<?php get_header(); ?>

<div class="site-container" style="padding-top:2.5rem;padding-bottom:2.5rem;">

	<div class="section-header" style="border-bottom:none;margin-bottom:2rem;">
		<div class="section-header__group">
			<span class="section-header__kicker"><?php esc_html_e( 'অনুসন্ধান ফলাফল', 'kornika' ); ?></span>
			<h1 class="section-header__title">
				<?php
				printf(
					esc_html__( '&ldquo;%s&rdquo;', 'kornika' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
		</div>
	</div>

	<?php if ( have_posts() ) : ?>

		<div class="grid-3">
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
			'mid_size'  => 2,
			'prev_text' => esc_html__( '‹ আগের', 'kornika' ),
			'next_text' => esc_html__( 'পরের ›', 'kornika' ),
			'class'     => 'pagination',
		) ); ?>

	<?php else : ?>

		<div style="padding:3rem 0;text-align:center;">
			<p style="color:var(--color-ink2);margin-bottom:1.5rem;">
				<?php esc_html_e( 'আপনার অনুসন্ধানের সাথে মেলে এমন কোনো লেখা পাওয়া যায়নি।', 'kornika' ); ?>
			</p>
			<?php get_search_form(); ?>
		</div>

	<?php endif; ?>

</div>

<?php get_footer(); ?>
