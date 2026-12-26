<?php
/**
 * Manuscript submissions ("লেখা পাঠান", /submit).
 *
 * Registers a private submission post type for the editor, seeds the
 * /submit page, and handles the public submission form: validated
 * manuscripts are stored as draft submissions in wp-admin and the
 * editor is notified by email. No file uploads; writers paste text.
 *
 * @package Kornika
 */

defined( 'ABSPATH' ) || exit;

/**
 * Submission categories offered on the form (slug => Bengali label).
 *
 * @return array<string,string>
 */
function kornika_submission_categories() {
	return array(
		'kobita'     => __( 'কবিতা', 'kornika' ),
		'golpo'      => __( 'গল্প', 'kornika' ),
		'prabandha'  => __( 'প্রবন্ধ', 'kornika' ),
		'bhraman'    => __( 'ভ্রমণ', 'kornika' ),
		'dharabahik' => __( 'ধারাবাহিক', 'kornika' ),
		'chotoder'   => __( 'ছোটদের পাতা', 'kornika' ),
		'other'      => __( 'অন্যান্য', 'kornika' ),
	);
}

/* =========================================================
   SUBMISSION POST TYPE (editor-only)
   ========================================================= */
function kornika_register_submission_post_type() {
	register_post_type(
		'kornika_submission',
		array(
			'labels'              => array(
				'name'          => __( 'পাণ্ডুলিপি', 'kornika' ),
				'singular_name' => __( 'পাণ্ডুলিপি', 'kornika' ),
				'menu_name'     => __( 'পাণ্ডুলিপি', 'kornika' ),
				'all_items'     => __( 'সব পাণ্ডুলিপি', 'kornika' ),
				'edit_item'     => __( 'পাণ্ডুলিপি দেখুন', 'kornika' ),
				'search_items'  => __( 'পাণ্ডুলিপি খুঁজুন', 'kornika' ),
				'not_found'     => __( 'কোনো পাণ্ডুলিপি পাওয়া যায়নি।', 'kornika' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_icon'           => 'dashicons-media-document',
			'menu_position'       => 25,
			'supports'            => array( 'title', 'editor' ),
			'capability_type'     => array( 'kornika_submission', 'kornika_submissions' ),
			'map_meta_cap'        => true,
			'capabilities'        => array(
				'edit_post'              => 'manage_options',
				'read_post'              => 'manage_options',
				'delete_post'            => 'manage_options',
				'edit_posts'             => 'manage_options',
				'edit_others_posts'      => 'manage_options',
				'edit_private_posts'     => 'manage_options',
				'edit_published_posts'   => 'manage_options',
				'publish_posts'          => 'manage_options',
				'read_private_posts'     => 'manage_options',
				'delete_posts'           => 'manage_options',
				'delete_private_posts'   => 'manage_options',
				'delete_published_posts' => 'manage_options',
				'delete_others_posts'    => 'manage_options',
				'create_posts'           => 'manage_options',
			),
			'exclude_from_search' => true,
			'rewrite'             => false,
			'query_var'           => false,
		)
	);
}
add_action( 'init', 'kornika_register_submission_post_type' );

/* =========================================================
   /submit PAGE SEEDER
   ========================================================= */
function kornika_ensure_submit_page() {
	if ( get_option( 'kornika_submit_page_created' ) ) {
		return;
	}

	if ( ! get_page_by_path( 'submit' ) ) {
		wp_insert_post(
			array(
				'post_title'   => __( 'লেখা পাঠান', 'kornika' ),
				'post_name'    => 'submit',
				'post_content' => '',
				'post_status'  => 'publish',
				'post_type'    => 'page',
			)
		);
	}

	update_option( 'kornika_submit_page_created', 1 );
}
add_action( 'after_switch_theme', 'kornika_ensure_submit_page' );
add_action( 'init', 'kornika_ensure_submit_page' );

/* =========================================================
   SUBMISSION FORM HANDLER
   ========================================================= */
add_action( 'admin_post_kornika_submit_manuscript', 'kornika_handle_submission' );
add_action( 'admin_post_nopriv_kornika_submit_manuscript', 'kornika_handle_submission' );

function kornika_submission_redirect( $status ) {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/submit' );
	wp_safe_redirect( add_query_arg( 'submission', $status, $redirect ) );
	exit;
}

function kornika_handle_submission() {
	if ( ! isset( $_POST['kornika_submit_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['kornika_submit_nonce'] ), 'kornika_submit_manuscript' ) ) {
		kornika_submission_redirect( 'error' );
	}

	// Honeypot: real writers never fill this hidden field.
	if ( ! empty( $_POST['kornika_website'] ) ) {
		kornika_submission_redirect( 'success' );
	}

	// Gentle rate limit: at most 5 submissions per hour per visitor.
	$ip        = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$rate_key  = 'kornika_submit_' . md5( $ip . wp_salt() );
	$rate_hits = (int) get_transient( $rate_key );
	if ( $rate_hits >= 5 ) {
		kornika_submission_redirect( 'error' );
	}

	$name        = isset( $_POST['author_name'] ) ? sanitize_text_field( wp_unslash( $_POST['author_name'] ) ) : '';
	$email       = isset( $_POST['author_email'] ) ? sanitize_email( wp_unslash( $_POST['author_email'] ) ) : '';
	$category    = isset( $_POST['category'] ) ? sanitize_key( wp_unslash( $_POST['category'] ) ) : '';
	$title       = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
	$content     = isset( $_POST['content'] ) ? sanitize_textarea_field( wp_unslash( $_POST['content'] ) ) : '';
	$bio         = isset( $_POST['author_bio'] ) ? sanitize_textarea_field( wp_unslash( $_POST['author_bio'] ) ) : '';
	$declaration = ! empty( $_POST['declaration'] );

	$categories = kornika_submission_categories();
	if (
		'' === $name ||
		! is_email( $email ) ||
		! isset( $categories[ $category ] ) ||
		'' === $title ||
		mb_strlen( $content ) < 20 ||
		mb_strlen( $content ) > 50000 ||
		! $declaration
	) {
		kornika_submission_redirect( 'invalid' );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'kornika_submission',
			'post_status'  => 'draft',
			'post_title'   => $title,
			'post_content' => $content,
		),
		true
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		kornika_submission_redirect( 'error' );
	}

	update_post_meta( $post_id, '_kornika_author_name', $name );
	update_post_meta( $post_id, '_kornika_author_email', $email );
	update_post_meta( $post_id, '_kornika_category', $category );
	update_post_meta( $post_id, '_kornika_author_bio', $bio );
	update_post_meta( $post_id, '_kornika_declaration', 1 );

	set_transient( $rate_key, $rate_hits + 1, HOUR_IN_SECONDS );

	kornika_notify_submission( $post_id, $name, $email, $categories[ $category ], $title, $bio );

	kornika_submission_redirect( 'success' );
}

/**
 * Emails the editor about a new submission and confirms receipt to the writer.
 */
function kornika_notify_submission( $post_id, $name, $email, $category_label, $title, $bio ) {
	$site_name = get_bloginfo( 'name' ) ?: 'কর্ণিকা';
	$recipient = sanitize_email( get_theme_mod( 'kornika_submission_email', '' ) );
	if ( ! is_email( $recipient ) ) {
		$recipient = get_option( 'admin_email' );
	}

	$edit_link = get_edit_post_link( $post_id, 'raw' );

	$subject = sprintf(
		/* translators: 1: site name, 2: manuscript title. */
		__( '[%1$s] নতুন পাণ্ডুলিপি: %2$s', 'kornika' ),
		$site_name,
		$title
	);

	$body = sprintf(
		/* translators: 1: author name, 2: author email, 3: category, 4: title, 5: admin link. */
		__( "নতুন একটি লেখা জমা পড়েছে।\n\nলেখক: %1\$s\nইমেইল: %2\$s\nবিভাগ: %3\$s\nশিরোনাম: %4\$s\n\nপাণ্ডুলিপিটি পড়তে যান: %5\$s", 'kornika' ),
		$name,
		$email,
		$category_label,
		$title,
		$edit_link
	);

	if ( '' !== $bio ) {
		$body .= "\n\n" . sprintf(
			/* translators: %s: author bio. */
			__( "লেখক পরিচিতি:\n%s", 'kornika' ),
			$bio
		);
	}

	wp_mail(
		$recipient,
		$subject,
		$body,
		array( sprintf( 'Reply-To: %s <%s>', $name, $email ) )
	);

	// Receipt confirmation to the writer.
	wp_mail(
		$email,
		sprintf(
			/* translators: %s: site name. */
			__( '%s: আপনার লেখা পেয়েছি', 'kornika' ),
			$site_name
		),
		sprintf(
			/* translators: 1: author name, 2: manuscript title, 3: site name. */
			__( "প্রিয় %1\$s,\n\nধন্যবাদ। আপনার লেখা \"%2\$s\" %3\$s-এ পৌঁছেছে। সম্পাদনা পরিষদ পড়ে দেখে প্রয়োজনে আপনার সাথে যোগাযোগ করবে।\n\nশুভেচ্ছাসহ,\n%3\$s সম্পাদনা দপ্তর", 'kornika' ),
			$name,
			$title,
			$site_name
		)
	);
}

/* =========================================================
   ADMIN: author details meta box + list columns
   ========================================================= */
function kornika_submission_meta_box() {
	add_meta_box(
		'kornika_submission_details',
		__( 'লেখকের তথ্য', 'kornika' ),
		'kornika_render_submission_meta_box',
		'kornika_submission',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'kornika_submission_meta_box' );

function kornika_render_submission_meta_box( $post ) {
	$name       = get_post_meta( $post->ID, '_kornika_author_name', true );
	$email      = get_post_meta( $post->ID, '_kornika_author_email', true );
	$category   = get_post_meta( $post->ID, '_kornika_category', true );
	$bio        = get_post_meta( $post->ID, '_kornika_author_bio', true );
	$categories = kornika_submission_categories();
	?>
	<p>
		<strong><?php esc_html_e( 'লেখক:', 'kornika' ); ?></strong>
		<?php echo esc_html( $name ); ?>
	</p>
	<p>
		<strong><?php esc_html_e( 'ইমেইল:', 'kornika' ); ?></strong>
		<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
	</p>
	<p>
		<strong><?php esc_html_e( 'বিভাগ:', 'kornika' ); ?></strong>
		<?php echo esc_html( $categories[ $category ] ?? $category ); ?>
	</p>
	<?php if ( '' !== $bio ) : ?>
		<p>
			<strong><?php esc_html_e( 'লেখক পরিচিতি:', 'kornika' ); ?></strong><br>
			<?php echo esc_html( $bio ); ?>
		</p>
	<?php endif; ?>
	<p>
		<strong><?php esc_html_e( 'ঘোষণা:', 'kornika' ); ?></strong>
		<?php esc_html_e( 'লেখক ঘোষণা করেছেন, লেখাটি মৌলিক ও অপ্রকাশিত।', 'kornika' ); ?>
	</p>
	<?php
}

function kornika_submission_columns( $columns ) {
	return array(
		'cb'              => $columns['cb'] ?? '',
		'title'           => __( 'শিরোনাম', 'kornika' ),
		'kornika_author'  => __( 'লেখক', 'kornika' ),
		'kornika_category' => __( 'বিভাগ', 'kornika' ),
		'date'            => __( 'জমা পড়েছে', 'kornika' ),
	);
}
add_filter( 'manage_kornika_submission_posts_columns', 'kornika_submission_columns' );

function kornika_submission_column_content( $column, $post_id ) {
	if ( 'kornika_author' === $column ) {
		$name  = get_post_meta( $post_id, '_kornika_author_name', true );
		$email = get_post_meta( $post_id, '_kornika_author_email', true );
		echo esc_html( $name );
		if ( '' !== $email ) {
			echo '<br><a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
		}
	}

	if ( 'kornika_category' === $column ) {
		$category   = get_post_meta( $post_id, '_kornika_category', true );
		$categories = kornika_submission_categories();
		echo esc_html( $categories[ $category ] ?? $category );
	}
}
add_action( 'manage_kornika_submission_posts_custom_column', 'kornika_submission_column_content', 10, 2 );
