<?php
/**
 * Main index template.
 */

$app            = NewsMuV2\Kernel::boot();
$archive_layout = sanitize_html_class( $app->option( 'archive.layout', 'list' ) );
$card_variant   = 'grid' === $archive_layout ? 'default' : 'list';
$post_index     = 0;
$result_count   = isset( $wp_query ) ? (int) $wp_query->found_posts : 0;
$archive_meta   = sprintf(
    /* translators: %s: number of articles. */
    _n( '%s artikel', '%s artikel', $result_count, 'newsmu-v2' ),
    number_format_i18n( $result_count )
);

get_header();
?>
<main id="primary" class="nm-page">
    <div class="nm-container nm-grid">
        <section class="nm-archive nm-archive--<?php echo esc_attr( $archive_layout ); ?>">
            <?php
            get_template_part( 'template-parts/components/archive-header', null, array(
                'title'       => __( 'Berita Terbaru', 'newsmu-v2' ),
                'eyebrow'     => __( 'Indeks', 'newsmu-v2' ),
                'description' => get_bloginfo( 'description', 'display' ),
                'meta'        => $archive_meta,
            ) );
            ?>

            <?php if ( have_posts() ) : ?>
                <?php
                get_template_part( 'template-parts/components/section-heading', null, array(
                    'title'   => __( 'Daftar Berita', 'newsmu-v2' ),
                    'eyebrow' => __( 'Update', 'newsmu-v2' ),
                    'level'   => 'h2',
                    'class'   => 'nm-archive__section-heading',
                ) );
                ?>

                <div class="nm-archive__posts">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php
                        $post_index++;
                        get_template_part( 'template-parts/posts/card', get_post_type(), array(
                            'variant'    => $card_variant,
                            'image_size' => 'list' === $card_variant ? 'newsmu-v2-thumb' : 'newsmu-v2-card',
                        ) );
                        ?>
                        <?php if ( 3 === $post_index ) : ?>
                            <?php echo NewsMuV2\Support\TemplateTags::adSlot( 'archive_infeed', array( 'class' => 'nm-ad-slot--archive' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        <?php endif; ?>
                    <?php endwhile; ?>
                </div>

                <?php echo NewsMuV2\Support\TemplateTags::postsPagination( __( 'Posts pagination', 'newsmu-v2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <?php else : ?>
                <?php get_template_part( 'template-parts/posts/none' ); ?>
            <?php endif; ?>
        </section>

        <?php get_sidebar(); ?>
    </div>
</main>
<?php
get_footer();
