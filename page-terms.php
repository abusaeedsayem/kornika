<?php
/**
 * Template Name: ব্যবহারের শর্তাবলী (No Sidebar)
 *
 * Displays the Terms of Use page in Bengali without a sidebar.
 * Automatically matched by WordPress for the /terms slug.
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
						<span class="single-post__category"><?php esc_html_e( 'আইনি তথ্য', 'kornika' ); ?></span>
						<h1 class="single-post__title">
							<?php echo esc_html( get_the_title() ?: __( 'ব্যবহারের শর্তাবলী', 'kornika' ) ); ?>
						</h1>
						<div class="single-post__meta">
							<time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>">
								<?php esc_html_e( 'সর্বশেষ আপডেট:', 'kornika' ); ?> <?php echo esc_html( get_the_modified_date() ); ?>
							</time>
						</div>
					</header>

					<div class="post-content">
						<?php
						$content = trim( get_the_content() );
						if ( '' !== $content ) {
							the_content();
						} else {
							echo wp_kses_post( kornika_default_terms_content() );
						}
						?>
					</div>
				</article>

			<?php endwhile; ?>

		</main><!-- #main -->

	</div><!-- .single-post-wrap -->
</div><!-- .site-container -->

<?php get_footer(); ?>
