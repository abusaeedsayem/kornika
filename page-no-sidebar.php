<?php
/**
 * Template Name: সাইডবার ছাড়া পাতা (No Sidebar)
 *
 * General-purpose centered single-column page template without a sidebar.
 *
 * @package Kornika
 */

get_header(); ?>

<div class="site-container">
	<div class="single-post-wrap">

		<main id="main" class="site-main" role="main">

			<?php
			while ( have_posts() ) :
				the_post();
				?>

				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<header class="single-post__header">
						<?php the_title( '<h1 class="single-post__title">', '</h1>' ); ?>
						<div class="single-post__meta">
							<time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>">
								<?php esc_html_e( 'সর্বশেষ আপডেট:', 'kornika' ); ?> <?php echo esc_html( get_the_modified_date() ); ?>
							</time>
						</div>
					</header>

					<?php if ( has_post_thumbnail() ) : ?>
						<figure style="margin-bottom:2rem;">
							<?php the_post_thumbnail( 'kornika-hero', array(
								'style' => 'width:100%;border-radius:var(--card-radius);border:var(--card-border);box-shadow:var(--card-shadow);',
							) ); ?>
						</figure>
					<?php endif; ?>

					<div class="post-content">
						<?php the_content(); ?>
					</div>
				</article>

			<?php endwhile; ?>

		</main><!-- #main -->

	</div><!-- .single-post-wrap -->
</div><!-- .site-container -->

<?php get_footer(); ?>
