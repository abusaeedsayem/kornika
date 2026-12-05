<?php get_header(); ?>

<div class="site-container" style="padding:4rem var(--gap);text-align:center;">
	<h1 style="font-family:var(--font-heading);font-size:4rem;color:var(--color-navy);margin-bottom:1rem;">404</h1>
	<h2 style="font-family:var(--font-heading);font-size:1.5rem;margin-bottom:0.75rem;">
		<?php esc_html_e( 'পাতাটি পাওয়া যাচ্ছে না।', 'kornika' ); ?>
	</h2>
	<p style="color:var(--color-ink2);margin-bottom:2rem;">
		<?php esc_html_e( 'আপনি যে পাতাটি খুঁজছেন সেটি সরানো হয়েছে বা কখনো ছিল না।', 'kornika' ); ?>
	</p>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary">
		<?php esc_html_e( '← প্রথম পাতায় ফিরুন', 'kornika' ); ?>
	</a>
</div>

<?php get_footer(); ?>
