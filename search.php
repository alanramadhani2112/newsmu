<?php
/**
 * Search template.
 */

$app            = NewsMuV2\Kernel::boot();
$archive_layout = sanitize_html_class( $app->option( 'archive.layout', 'list' ) );
$card_variant   = 'grid' === $archive_layout ? 'default' : 'list';
$visible_index  = 0;
$search_query   = get_search_query( false );
$result_count   = isset( $wp_query ) ? (int) $wp_query->found_posts : 0;
$topic_terms    = get_categories( array(
    'number'     => 6,
    'hide_empty' => true,
    'orderby'    => 'count',
    'order'      => 'DESC',
) );
$search_meta    = sprintf(
    /* translators: %s: number of search results. */
    _n( '%s hasil', '%s hasil', $result_count, 'newsmu-v2' ),
    number_format_i18n( $result_count )
);
$search_posts   = ! empty( $wp_query->posts ) ? $wp_query->posts : array();
$lead_post      = null;
$latest_result  = ! empty( $search_posts ) && $search_posts[0] instanceof WP_Post ? $search_posts[0] : null;

if ( ! is_paged() && ! empty( $search_posts ) ) {
    $lead_post = array_shift( $search_posts );
}

get_header();
?>
<main id="primary" class="nm-page">
    <div class="nm-container nm-grid">
        <section class="nm-archive nm-archive--<?php echo esc_attr( $archive_layout ); ?>">
            <?php
            get_template_part( 'template-parts/components/archive-header', null, array(
                'title'       => $search_query ? sprintf( __( 'Pencarian: %s', 'newsmu-v2' ), $search_query ) : __( 'Pencarian NewsMu', 'newsmu-v2' ),
                'eyebrow'     => __( 'Pencarian', 'newsmu-v2' ),
                'description' => __( 'Temukan berita, artikel, rilis resmi, dan arsip kanal Muhammadiyah dalam ritme indeks yang ringkas.', 'newsmu-v2' ),
                'meta'        => $search_meta,
            ) );
            ?>

            <?php
            get_template_part( 'template-parts/components/search-brief', null, array(
                'query'        => $search_query,
                'result_count' => $result_count,
            ) );
            ?>

            <?php
            get_template_part( 'template-parts/components/archive-discovery', null, array(
                'title'       => __( 'Jelajahi Hasil Pencarian', 'newsmu-v2' ),
                'eyebrow'     => __( 'Discovery', 'newsmu-v2' ),
                'description' => $search_query
                    ? sprintf(
                        /* translators: %s: search query. */
                        __( 'Gunakan kanal terkait untuk memperluas pencarian tentang %s.', 'newsmu-v2' ),
                        $search_query
                    )
                    : __( 'Gunakan kanal terkait untuk memperluas pencarian berita.', 'newsmu-v2' ),
                'count_label' => $search_meta,
                'latest_post' => $latest_result,
                'terms'       => $topic_terms,
                'feed_url'    => get_bloginfo( 'rss2_url' ),
            ) );
            ?>

            <?php if ( ! empty( $topic_terms ) ) : ?>
                <?php
                get_template_part( 'template-parts/components/topic-rail', null, array(
                    'terms'     => $topic_terms,
                    'label'     => __( 'Kanal', 'newsmu-v2' ),
                    'class'     => 'nm-topic-rail--archive',
                    'container' => false,
                ) );
                ?>
            <?php endif; ?>

            <?php echo NewsMuV2\Support\TemplateTags::adSlot( 'archive_after_header', array( 'class' => 'nm-ad-slot--archive nm-ad-slot--archive-leaderboard' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

            <?php if ( have_posts() ) : ?>
                <?php if ( $lead_post instanceof WP_Post ) : ?>
                    <?php global $post; ?>
                    <section class="nm-search-lead" aria-label="<?php esc_attr_e( 'Main search result', 'newsmu-v2' ); ?>">
                        <?php
                        get_template_part( 'template-parts/components/section-heading', null, array(
                            'title'   => __( 'Hasil Utama', 'newsmu-v2' ),
                            'eyebrow' => __( 'Paling Relevan', 'newsmu-v2' ),
                            'level'   => 'h2',
                            'class'   => 'nm-search-lead__heading',
                        ) );

                        $post = $lead_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
                        setup_postdata( $post );
                        get_template_part( 'template-parts/posts/card', get_post_type(), array(
                            'variant'       => 'hero',
                            'image_size'    => 'newsmu-v2-hero',
                            'heading_tag'   => 'h2',
                            'excerpt_words' => 34,
                            'class'         => 'nm-card--archive-lead nm-card--search-lead',
                        ) );
                        wp_reset_postdata();
                        ?>
                    </section>
                <?php endif; ?>

                <?php if ( ! empty( $search_posts ) ) : ?>
                <?php
                get_template_part( 'template-parts/components/section-heading', null, array(
                    'title'   => __( 'Indeks Pencarian', 'newsmu-v2' ),
                    'eyebrow' => __( 'Update', 'newsmu-v2' ),
                    'level'   => 'h2',
                    'class'   => 'nm-archive__section-heading',
                ) );
                ?>

                <div class="nm-archive__posts">
                    <?php global $post; ?>
                    <?php foreach ( $search_posts as $search_post ) : ?>
                        <?php
                        if ( ! $search_post instanceof WP_Post ) {
                            continue;
                        }

                        $visible_index++;
                        $post = $search_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
                        setup_postdata( $post );
                        get_template_part( 'template-parts/posts/card', get_post_type(), array(
                            'variant'    => $card_variant,
                            'image_size' => 'list' === $card_variant ? 'newsmu-v2-thumb' : 'newsmu-v2-card',
                            'heading_tag' => 'h2',
                        ) );
                        ?>
                        <?php if ( 3 === $visible_index ) : ?>
                            <?php echo NewsMuV2\Support\TemplateTags::adSlot( 'archive_infeed', array( 'class' => 'nm-ad-slot--archive' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
                <?php endif; ?>

                <?php echo NewsMuV2\Support\TemplateTags::postsPagination( __( 'Search results pagination', 'newsmu-v2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <?php else : ?>
                <section class="nm-search-empty" aria-labelledby="nm-search-empty-title">
                    <div class="nm-search-empty__body">
                        <h2 id="nm-search-empty-title"><?php esc_html_e( 'Belum ada hasil yang cocok', 'newsmu-v2' ); ?></h2>
                        <p><?php esc_html_e( 'Coba gunakan kata kunci yang lebih pendek, nama tokoh, lokasi, atau kanal berita yang lebih umum.', 'newsmu-v2' ); ?></p>
                    </div>

                    <?php
                    $fallback_query = ( new NewsMuV2\Query\PostQueryService() )->latest( 4 );
                    ?>
                    <?php if ( $fallback_query->have_posts() ) : ?>
                        <div class="nm-search-empty__posts">
                            <?php while ( $fallback_query->have_posts() ) : $fallback_query->the_post(); ?>
                                <?php
                                get_template_part( 'template-parts/posts/card', get_post_type(), array(
                                    'variant'       => 'compact',
                                    'image_size'    => 'newsmu-v2-thumb',
                                    'heading_tag'   => 'h3',
                                    'excerpt_words' => 12,
                                ) );
                                ?>
                            <?php endwhile; ?>
                        </div>
                        <?php wp_reset_postdata(); ?>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        </section>

        <?php get_sidebar(); ?>
    </div>
</main>
<?php
get_footer();
