<?php get_header(); ?>

<?php
$show_toolbar   = (bool) get_theme_mod( 'kornika_show_reading_toolbar', true );
$show_reactions = (bool) get_theme_mod( 'kornika_show_reactions', true );
$show_author_box = (bool) get_theme_mod( 'kornika_show_author_box', true );
$next_count     = absint( get_theme_mod( 'kornika_next_story_count', 3 ) );
if ( ! $next_count ) {
	$next_count = 3;
}
$newsletter_action = get_theme_mod( 'kornika_newsletter_action', '' );
?>

<?php while ( have_posts() ) : the_post(); ?>
	<?php
	$cats   = get_the_category();
	$cat    = $cats ? $cats[0] : null;
	$is_poem = $cat && 'kobita' === $cat->slug;
	$reading_time = kornika_reading_time();
	$bn         = kornika_bengali_date( get_post_timestamp( get_the_ID() ) );
	$author_id    = get_the_author_meta( 'ID' );
	$author_name  = get_the_author();
	$author_url   = get_author_posts_url( $author_id );
	$avatar_initial = mb_substr( $author_name, 0, 1 );
	$post_classes   = array( 'single-article' );
	if ( $is_poem ) {
		$post_classes[] = 'post--poem';
	}
	?>

	<div class="site-content single-page" id="content">
		<div class="single-article-wrap" role="main" aria-label="<?php the_title_attribute(); ?>">
			<article class="<?php echo esc_attr( implode( ' ', $post_classes ) ); ?>" id="post-<?php the_ID(); ?>" <?php post_class( '', false ); ?>>

				<!-- Breadcrumb -->
				<nav class="single-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'kornika' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
					<span class="single-breadcrumb__sep" aria-hidden="true"> › </span>
					<?php if ( $cat ) : ?>
						<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
						<span class="single-breadcrumb__sep" aria-hidden="true"> › </span>
					<?php endif; ?>
					<span class="single-breadcrumb__current"><?php the_title(); ?></span>
				</nav>

				<!-- Category pill -->
				<?php if ( $cat ) : ?>
					<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="single-post__category single-post__category--red">
						<?php echo esc_html( $cat->name ); ?>
					</a>
				<?php endif; ?>

				<!-- Title -->
				<h1 class="single-post__title"><?php the_title(); ?></h1>

				<!-- Byline -->
				<div class="single-post__byline">
					<span class="single-post__avatar" aria-hidden="true"><?php echo esc_html( $avatar_initial ); ?></span>
					<span class="single-post__byline-text">
						<span class="single-post__author"><a href="<?php echo esc_url( $author_url ); ?>"><?php echo esc_html( $author_name ); ?></a></span> ·
						<span class="single-post__date">
							<?php echo esc_html( $bn['day_bn'] . ' ' . $bn['month_name'] . ' ' . $bn['year_bn'] . ' বঙ্গাব্দ' ); ?>
						</span>
					</span>
					<span class="single-post__reading-time"><?php echo esc_html( kornika_bengali_number( $reading_time ) ); ?> মিনিট পাঠ্য</span>
					<button class="single-post__share-btn" type="button"><?php esc_html_e( 'শেয়ার করুন', 'kornika' ); ?></button>
				</div>

				<!-- Featured image inside column -->
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="single-post__thumb">
						<?php the_post_thumbnail( 'kornika-hero', array( 'loading' => 'eager' ) ); ?>
						<?php if ( get_the_post_thumbnail_caption() ) : ?>
							<figcaption><?php echo wp_kses_post( get_the_post_thumbnail_caption() ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endif; ?>

				<!-- Floating reading toolbar -->
				<?php if ( $show_toolbar ) : ?>
					<div class="reading-toolbar" aria-label="<?php esc_attr_e( 'Reading toolbar', 'kornika' ); ?>">
						<button class="reading-toolbar__menu" title="<?php esc_attr_e( 'অধিক অপশন', 'kornika' ); ?>" aria-label="<?php esc_attr_e( 'অধিক অপশন', 'kornika' ); ?>" aria-expanded="false">≡</button>
						<div class="reading-toolbar__progress" aria-label="<?php esc_attr_e( 'Reading progress', 'kornika' ); ?>">
							<svg class="reading-toolbar__ring" viewBox="0 0 36 36" aria-hidden="true" focusable="false">
								<circle class="reading-toolbar__ring-bg" cx="18" cy="18" r="14.5" />
								<circle class="reading-toolbar__ring-progress" cx="18" cy="18" r="14.5" stroke-dasharray="91" stroke-dashoffset="91" />
							</svg>
							<span class="reading-toolbar__pct">0%</span>
						</div>
						<button class="reading-toolbar__btn reading-toolbar__share" title="<?php esc_attr_e( 'শেয়ার করুন', 'kornika' ); ?>" aria-label="<?php esc_attr_e( 'শেয়ার করুন', 'kornika' ); ?>">↗</button>
						<button class="reading-toolbar__btn reading-toolbar__save" title="<?php esc_attr_e( 'পরে পড়ুন', 'kornika' ); ?>" aria-label="<?php esc_attr_e( 'পরে পড়ুন', 'kornika' ); ?>">✓</button>
						<div class="reading-toolbar__group reading-toolbar__font" aria-label="<?php esc_attr_e( 'ফন্ট আকার', 'kornika' ); ?>">
							<button class="reading-toolbar__font-btn" data-size="small" title="<?php esc_attr_e( 'ছোট ফন্ট', 'kornika' ); ?>">A</button>
							<button class="reading-toolbar__font-btn" data-size="medium" title="<?php esc_attr_e( 'মধ্যম ফন্ট', 'kornika' ); ?>">A</button>
							<button class="reading-toolbar__font-btn" data-size="large" title="<?php esc_attr_e( 'বড় ফন্ট', 'kornika' ); ?>">A</button>
						</div>
						<button class="reading-toolbar__btn reading-toolbar__night" aria-pressed="false" title="<?php esc_attr_e( 'রাতের মোড', 'kornika' ); ?>" aria-label="<?php esc_attr_e( 'রাতের মোড', 'kornika' ); ?>">🌙</button>
					</div>
				<?php endif; ?>

				<!-- Body -->
				<div class="post-content">
					<?php the_content(); ?>
				</div>

				<!-- সমাপ্ত -->
				<div class="single-akhir">
					<span class="single-akhir__text"><?php esc_html_e( 'সমাপ্ত', 'kornika' ); ?></span>
				</div>

				<!-- Reactions -->
				<?php if ( $show_reactions ) : ?>
					<div class="single-reactions" aria-label="<?php esc_attr_e( 'Reactions', 'kornika' ); ?>">
						<span class="single-reactions__label"><?php esc_html_e( 'এই লেখাটি কেমন লাগল?', 'kornika' ); ?></span>
						<div class="single-reactions__row" data-post-id="<?php echo esc_attr( get_the_ID() ); ?>">
						<button class="single-reaction-btn" data-reaction="touch" aria-label="<?php esc_attr_e( 'মন ছুঁয়ে গেল', 'kornika' ); ?>">❤️ <?php esc_html_e( 'মন ছুঁয়ে গেল', 'kornika' ); ?> <span class="single-reaction-btn__count">0</span></button>
						<button class="single-reaction-btn" data-reaction="think" aria-label="<?php esc_attr_e( 'ভাবিয়ে তুলল', 'kornika' ); ?>">🤔 <?php esc_html_e( 'ভাবিয়ে তুলল', 'kornika' ); ?> <span class="single-reaction-btn__count">0</span></button>
						<button class="single-reaction-btn" data-reaction="laugh" aria-label="<?php esc_attr_e( 'হাসি পেল', 'kornika' ); ?>">😄 <?php esc_html_e( 'হাসি পেল', 'kornika' ); ?> <span class="single-reaction-btn__count">0</span></button>
						<button class="single-reaction-btn" data-reaction="wow" aria-label="<?php esc_attr_e( 'চমকে দিল', 'kornika' ); ?>">😮 <?php esc_html_e( 'চমকে দিল', 'kornika' ); ?> <span class="single-reaction-btn__count">0</span></button>
						<button class="single-reaction-btn" data-reaction="remember" aria-label="<?php esc_attr_e( 'মনে থেকে যাবে', 'kornika' ); ?>">✨ <?php esc_html_e( 'মনে থেকে যাবে', 'kornika' ); ?> <span class="single-reaction-btn__count">0</span></button>
						</div>
					</div>
				<?php endif; ?>

				<!-- Comments -->
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>

				<!-- Next stories -->
				<div class="single-next-stories">
					<h3 class="single-next-stories__title"><?php esc_html_e( 'পরের লেখা', 'kornika' ); ?></h3>
					<?php
					$next_query = new WP_Query( array(
						'posts_per_page'      => $next_count,
						'post_status'         => 'publish',
						'post__not_in'        => array( get_the_ID() ),
						'ignore_sticky_posts' => true,
						'orderby'             => 'date',
						'order'               => 'DESC',
					) );
					if ( $next_query->have_posts() ) :
						echo '<ul class="single-next-stories__list">';
						while ( $next_query->have_posts() ) : $next_query->the_post();
							?>
							<li class="single-next-stories__item">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</li>
							<?php
						endwhile;
						echo '</ul>';
						wp_reset_postdata();
					else :
						?>
						<p class="single-next-stories__empty"><?php esc_html_e( 'অন্যান্য লেখা এখনো নেই।', 'kornika' ); ?></p>
						<?php
					endif;
					?>
				</div>

				<!-- Share links -->
				<div class="single-share-links" aria-label="<?php esc_attr_e( 'Share this article', 'kornika' ); ?>">
					<?php
					$share_url  = esc_url_raw( get_permalink() );
					$share_url_enc = rawurlencode( $share_url );
					$share_title = rawurlencode( get_the_title() );
					?>
					<a href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $share_url_enc ); ?>" class="single-share-link" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'ফেসবুক', 'kornika' ); ?></a>
					<a href="<?php echo esc_url( 'https://twitter.com/intent/tweet?text=' . $share_title . '&url=' . $share_url_enc ); ?>" class="single-share-link" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'টুইটার', 'kornika' ); ?></a>
					<a href="<?php echo esc_url( 'https://t.me/share/url?url=' . $share_url_enc . '&text=' . $share_title ); ?>" class="single-share-link" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'টেলিগ্রাম', 'kornika' ); ?></a>
					<a href="<?php echo esc_url( 'whatsapp://send?text=' . $share_title . '%20' . $share_url_enc ); ?>" class="single-share-link" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'হোয়াটসঅ্যাপ', 'kornika' ); ?></a>
				</div>

			</article><!-- #post-<?php the_ID(); ?> -->

			<!-- Author box -->
			<?php if ( $show_author_box && get_the_author_meta( 'description' ) ) : ?>
				<div class="single-author-box card">
					<div class="single-author-box__inner">
						<?php echo get_avatar( $author_id, 96, '', '', array( 'class' => 'single-author-box__avatar', 'style' => 'border-radius:50%;border:2px solid var(--color-hairline);flex-shrink:0;' ) ); ?>
						<div class="single-author-box__info">
							<h3 class="single-author-box__name"><?php echo esc_html( $author_name ); ?></h3>
							<p class="single-author-box__bio"><?php echo wp_kses_post( get_the_author_meta( 'description' ) ); ?></p>
							<a href="<?php echo esc_url( $author_url ); ?>" class="single-author-box__link"><?php esc_html_e( 'লেখক সম্পর্কে আরও পড়ুন →', 'kornika' ); ?></a>
						</div>
					</div>
				</div>
			<?php endif; ?>

			<!-- Newsletter block -->
			<div class="single-newsletter card" style="text-align:center;">
				<h3 class="single-newsletter__title"><?php echo esc_html( get_theme_mod( 'kornika_heading_newsletter', 'কর্ণিকা সাহিত্য বার্তা' ) ); ?></h3>
				<p class="single-newsletter__text"><?php esc_html_e( 'নবীনতম লেখা সরাসরি আপনার ইনবক্সে পেতে নিবন্ধন করুন।', 'kornika' ); ?></p>
				<form class="single-newsletter__form" action="<?php echo esc_url( $newsletter_action ? $newsletter_action : admin_url( 'admin-post.php' ) ); ?>" method="post">
					<?php if ( ! $newsletter_action ) : ?>
						<input type="hidden" name="action" value="kornika_subscribe">
						<?php wp_nonce_field( 'kornika_subscribe', 'kornika_subscribe_nonce' ); ?>
					<?php endif; ?>
					<input type="email" name="email" placeholder="<?php esc_attr_e( 'আপনার ইমেইল ঠিকানা', 'kornika' ); ?>" required style="padding:0.6rem 1rem;border:2px solid var(--color-navy);border-radius:0.5rem;font-family:var(--font-body);font-size:0.95rem;width:100%;max-width:320px;margin-bottom:0.5rem;">
					<button type="submit" class="btn-submit" style="padding:0.6rem 1.4rem;font-size:0.9rem;"><?php esc_html_e( 'নিবন্ধন করুন', 'kornika' ); ?></button>
				</form>
			</div>

		</div><!-- .single-article-wrap -->
	</div><!-- .site-content -->

<?php endwhile; ?>

<?php get_footer(); ?>
