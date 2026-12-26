<?php
/**
 * Template Name: লেখা পাঠান (Manuscript Submission)
 *
 * Displays the manuscript submission form. Automatically matched by
 * WordPress for the /submit slug. Submissions are stored as private
 * draft "পাণ্ডুলিপি" entries for the editor (see inc/submissions.php).
 *
 * @package Kornika
 */

get_header();

$submission_status = isset( $_GET['submission'] ) ? sanitize_key( wp_unslash( $_GET['submission'] ) ) : '';
$current_user      = wp_get_current_user();
$prefill_name      = $current_user->exists() ? $current_user->display_name : '';
$prefill_email     = $current_user->exists() ? $current_user->user_email : '';
$submit_heading    = get_theme_mod( 'kornika_submit_heading', __( 'লেখা পাঠান', 'kornika' ) );
$submit_intro      = get_theme_mod(
	'kornika_submit_intro',
	__( 'কর্ণিকায় প্রকাশের জন্য আপনার মৌলিক, অপ্রকাশিত লেখা পাঠান। লেখা প্রকাশ সবসময় বিনামূল্যে। সম্পাদনা পরিষদ প্রয়োজনে বানান, ব্যাকরণ বা বিন্যাসগত পরিমার্জন করতে পারে।', 'kornika' )
);
?>

<div class="site-container">
	<div class="single-post-wrap">

		<main id="main" class="site-main" role="main">

			<header class="single-post__header">
				<span class="single-post__category"><?php esc_html_e( 'নতুন লেখক', 'kornika' ); ?></span>
				<h1 class="single-post__title"><?php echo esc_html( $submit_heading ); ?></h1>
			</header>

			<?php
			while ( have_posts() ) :
				the_post();
				$content = trim( get_the_content() );
				if ( '' !== $content ) {
					echo '<div class="post-content">';
					the_content();
					echo '</div>';
				}
			endwhile;
			?>

			<p class="submit-intro"><?php echo esc_html( $submit_intro ); ?></p>

			<?php if ( 'success' === $submission_status ) : ?>
				<div class="submit-notice submit-notice--success" role="status">
					<?php esc_html_e( 'ধন্যবাদ! আপনার লেখা পৌঁছেছে। সম্পাদনা পরিষদ পড়ে দেখে প্রয়োজনে আপনার সাথে যোগাযোগ করবে।', 'kornika' ); ?>
				</div>
			<?php elseif ( 'invalid' === $submission_status ) : ?>
				<div class="submit-notice submit-notice--error" role="alert">
					<?php esc_html_e( 'দুঃখিত, কিছু তথ্য ঠিকমতো পাওয়া যায়নি। নাম, সঠিক ইমেইল, বিভাগ, শিরোনাম, লেখা এবং ঘোষণাটি দিয়ে আবার পাঠান।', 'kornika' ); ?>
				</div>
			<?php elseif ( 'error' === $submission_status ) : ?>
				<div class="submit-notice submit-notice--error" role="alert">
					<?php esc_html_e( 'দুঃখিত, এই মুহূর্তে লেখাটি জমা নেওয়া যাচ্ছে না। কিছুক্ষণ পরে আবার চেষ্টা করুন।', 'kornika' ); ?>
				</div>
			<?php endif; ?>

			<form class="submit-form card" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="kornika_submit_manuscript">
				<?php wp_nonce_field( 'kornika_submit_manuscript', 'kornika_submit_nonce' ); ?>

				<div class="submit-field">
					<label for="kornika-author-name"><?php esc_html_e( 'লেখকের নাম', 'kornika' ); ?> <span aria-hidden="true">*</span></label>
					<input type="text" id="kornika-author-name" name="author_name" required autocomplete="name" value="<?php echo esc_attr( $prefill_name ); ?>">
				</div>

				<div class="submit-field">
					<label for="kornika-author-email"><?php esc_html_e( 'ইমেইল ঠিকানা', 'kornika' ); ?> <span aria-hidden="true">*</span></label>
					<input type="email" id="kornika-author-email" name="author_email" required autocomplete="email" value="<?php echo esc_attr( $prefill_email ); ?>">
				</div>

				<div class="submit-field">
					<label for="kornika-category"><?php esc_html_e( 'বিভাগ', 'kornika' ); ?> <span aria-hidden="true">*</span></label>
					<select id="kornika-category" name="category" required>
						<option value=""><?php esc_html_e( 'বিভাগ বেছে নিন', 'kornika' ); ?></option>
						<?php foreach ( kornika_submission_categories() as $slug => $label ) : ?>
							<option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="submit-field">
					<label for="kornika-title"><?php esc_html_e( 'লেখার শিরোনাম', 'kornika' ); ?> <span aria-hidden="true">*</span></label>
					<input type="text" id="kornika-title" name="title" required>
				</div>

				<div class="submit-field">
					<label for="kornika-content"><?php esc_html_e( 'আপনার লেখা', 'kornika' ); ?> <span aria-hidden="true">*</span></label>
					<textarea id="kornika-content" name="content" rows="18" required aria-describedby="kornika-content-hint"></textarea>
					<p class="submit-hint" id="kornika-content-hint"><?php esc_html_e( 'পুরো লেখাটি এখানে বসিয়ে দিন। অনুচ্ছেদের মাঝে ফাঁকা লাইন রাখুন।', 'kornika' ); ?></p>
				</div>

				<div class="submit-field">
					<label for="kornika-author-bio"><?php esc_html_e( 'সংক্ষিপ্ত লেখক পরিচিতি (ঐচ্ছিক)', 'kornika' ); ?></label>
					<textarea id="kornika-author-bio" name="author_bio" rows="3"></textarea>
				</div>

				<div class="submit-field submit-declaration">
					<input type="checkbox" id="kornika-declaration" name="declaration" value="1" required>
					<label for="kornika-declaration"><?php esc_html_e( 'আমি ঘোষণা করছি, এই লেখা আমার নিজের মৌলিক রচনা এবং আগে কোথাও প্রকাশিত হয়নি।', 'kornika' ); ?></label>
				</div>

				<div class="kornika-honeypot" aria-hidden="true">
					<label for="kornika-website"><?php esc_html_e( 'ওয়েবসাইট', 'kornika' ); ?></label>
					<input type="text" id="kornika-website" name="kornika_website" tabindex="-1" autocomplete="off">
				</div>

				<button type="submit" class="btn-submit submit-form__button"><?php esc_html_e( 'লেখা জমা দিন', 'kornika' ); ?></button>
			</form>

		</main><!-- #main -->

	</div><!-- .single-post-wrap -->
</div><!-- .site-container -->

<?php get_footer(); ?>
