<?php
/**
 * Comments template.
 */

if ( post_password_required() ) {
    return;
}

$comments_number = get_comments_number();
$comments_title  = $comments_number
    ? sprintf(
        esc_html( _n( '%s Komentar', '%s Komentar', $comments_number, 'newsmu-v2' ) ),
        esc_html( number_format_i18n( $comments_number ) )
    )
    : __( 'Diskusi Pembaca', 'newsmu-v2' );
$commenter          = wp_get_current_commenter();
$require_identity   = (bool) get_option( 'require_name_email' );
$required_attribute = $require_identity ? ' required' : '';
$required_indicator = $require_identity ? ' <span class="required">*</span>' : '';
?>
<section id="comments" class="nm-comments" aria-label="<?php esc_attr_e( 'Comments', 'newsmu-v2' ); ?>">
    <?php
    get_template_part( 'template-parts/components/section-heading', null, array(
        'title'   => $comments_title,
        'eyebrow' => __( 'Tanggapan', 'newsmu-v2' ),
        'level'   => 'h2',
        'class'   => 'nm-comments__heading',
    ) );
    ?>

    <?php if ( have_comments() ) : ?>
        <ol class="nm-comment-list">
            <?php
            wp_list_comments( array(
                'avatar_size' => 56,
                'short_ping'  => true,
                'style'       => 'ol',
                'type'        => 'comment',
            ) );
            ?>
        </ol>

        <?php
        the_comments_navigation( array(
            'prev_text' => __( 'Komentar Sebelumnya', 'newsmu-v2' ),
            'next_text' => __( 'Komentar Berikutnya', 'newsmu-v2' ),
        ) );
        ?>
    <?php endif; ?>

    <?php if ( ! comments_open() && $comments_number ) : ?>
        <p class="nm-comments__closed"><?php esc_html_e( 'Kolom komentar untuk artikel ini sudah ditutup.', 'newsmu-v2' ); ?></p>
    <?php endif; ?>

    <?php if ( comments_open() ) : ?>
        <div class="nm-comments__form">
            <?php
            comment_form( array(
                'class_form'         => 'nm-comment-form',
                'class_submit'       => 'nm-comment-form__submit',
                'comment_field'      => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Komentar', 'newsmu-v2' ) . ' <span class="required">*</span></label><textarea id="comment" name="comment" required></textarea></p>',
                'comment_notes_before' => '<p class="comment-notes">' . esc_html__( 'Alamat email Anda tidak akan dipublikasikan. Kolom wajib ditandai *.', 'newsmu-v2' ) . '</p>',
                'comment_notes_after' => '',
                'fields'             => array(
                    'author'  => '<p class="comment-form-author"><label for="author">' . esc_html__( 'Nama', 'newsmu-v2' ) . $required_indicator . '</label><input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '"' . $required_attribute . '></p>',
                    'email'   => '<p class="comment-form-email"><label for="email">' . esc_html__( 'Email', 'newsmu-v2' ) . $required_indicator . '</label><input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '"' . $required_attribute . '></p>',
                    'url'     => '<p class="comment-form-url"><label for="url">' . esc_html__( 'Website', 'newsmu-v2' ) . '</label><input id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ) . '"></p>',
                    'cookies' => '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"><label for="wp-comment-cookies-consent">' . esc_html__( 'Simpan nama, email, dan website saya di browser ini untuk komentar berikutnya.', 'newsmu-v2' ) . '</label></p>',
                ),
                'title_reply'        => __( 'Tulis Tanggapan', 'newsmu-v2' ),
                'title_reply_before' => '<h3 id="reply-title" class="nm-comments__reply-title">',
                'title_reply_after'  => '</h3>',
                'label_submit'       => __( 'Kirim Komentar', 'newsmu-v2' ),
            ) );
            ?>
        </div>
    <?php endif; ?>
</section>
