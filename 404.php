<?php
/**
 * 404 template.
 */

$query_service = new NewsMuV2\Query\PostQueryService();
$latest_query  = $query_service->latest( 4 );

get_header();
?>
<main id="primary" class="nm-page">
    <div class="nm-container nm-page-shell nm-error-page">
        <?php
        get_template_part( 'template-parts/components/page-header', null, array(
            'title'            => __( 'Halaman Tidak Ditemukan', 'newsmu-v2' ),
            'eyebrow'          => __( '404', 'newsmu-v2' ),
            'description'      => __( 'Alamat yang Anda tuju tidak tersedia, sudah dipindahkan, atau sedang tidak aktif. Gunakan pencarian atau lanjutkan membaca berita terbaru.', 'newsmu-v2' ),
            'show_breadcrumbs' => false,
            'class'            => 'nm-page-header--error',
        ) );
        ?>

        <section class="nm-error-search" aria-label="<?php esc_attr_e( 'Search site', 'newsmu-v2' ); ?>">
            <?php get_search_form(); ?>
        </section>

        <?php if ( $latest_query->have_posts() ) : ?>
            <section class="nm-error-suggestions" aria-label="<?php esc_attr_e( 'Latest posts', 'newsmu-v2' ); ?>">
                <?php
                get_template_part( 'template-parts/components/section-heading', null, array(
                    'title'   => __( 'Berita Terbaru', 'newsmu-v2' ),
                    'eyebrow' => __( 'Lanjut Baca', 'newsmu-v2' ),
                    'level'   => 'h2',
                ) );
                ?>

                <div class="nm-error-suggestions__grid">
                    <?php while ( $latest_query->have_posts() ) : $latest_query->the_post(); ?>
                        <?php
                        get_template_part( 'template-parts/posts/card', get_post_type(), array(
                            'variant'      => 'compact',
                            'image_size'   => 'newsmu-v2-thumb',
                            'heading_tag'  => 'h3',
                            'show_excerpt' => false,
                        ) );
                        ?>
                    <?php endwhile; ?>
                </div>
            </section>
            <?php wp_reset_postdata(); ?>
        <?php endif; ?>
    </div>
</main>
<?php
get_footer();
