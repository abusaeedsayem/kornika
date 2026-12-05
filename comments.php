<?php
/**
 * Comments template
 *
 * @package Kornika
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area" style="margin-top:2.5rem;">

	<?php if ( have_comments() ) : ?>

		<h2 class="section-header__title" style="margin-bottom:1.5rem;">
			<?php
			$count = get_comments_number();
			printf(
				esc_html( _n( '%s টি মন্তব্য', '%s টি মন্তব্য', $count, 'kornika' ) ),
				esc_html( number_format_i18n( $count ) )
			);
			?>
		</h2>

		<ol class="comment-list" style="list-style:none;display:flex;flex-direction:column;gap:1rem;">
			<?php
			wp_list_comments( array(
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 48,
			) );
			?>
		</ol>

		<?php the_comments_pagination( array(
			'prev_text' => esc_html__( '‹ আগের মন্তব্য', 'kornika' ),
			'next_text' => esc_html__( 'পরের মন্তব্য ›', 'kornika' ),
			'class'     => 'pagination',
		) ); ?>

	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments" style="color:var(--color-ink2);font-style:italic;">
			<?php esc_html_e( 'মন্তব্য বন্ধ আছে।', 'kornika' ); ?>
		</p>
	<?php endif; ?>

	<?php
	comment_form( array(
		'title_reply'        => __( 'মন্তব্য করুন', 'kornika' ),
		'title_reply_before' => '<h3 class="section-header__title" style="margin-bottom:1rem;">',
		'title_reply_after'  => '</h3>',
		'submit_button'      => '<input name="%1$s" type="submit" id="%2$s" class="%3$s btn-primary" value="%4$s">',
		'submit_field'       => '<div class="form-submit">%1$s %2$s</div>',
		'label_submit'       => __( 'মন্তব্য পাঠান', 'kornika' ),
		'comment_field'      => '<p class="comment-form-comment"><label for="comment">' . __( 'মন্তব্য', 'kornika' ) . '</label><textarea id="comment" name="comment" cols="45" rows="8" maxlength="65525" required style="width:100%;border:2px solid var(--color-navy);border-radius:0.5rem;padding:0.75rem;font-family:var(--font-body);font-size:1rem;"></textarea></p>',
	) );
	?>

</div><!-- #comments -->
