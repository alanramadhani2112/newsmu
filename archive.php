<?php
/**
 * Archive template.
 */

$app            = NewsMuV2\Kernel::boot();
$archive_layout = sanitize_html_class( $app->option( 'archive.layout', 'list' ) );
$card_variant   = 'grid' === $archive_layout ? 'default' : 'list';
$post_index     = 0;
$visible_index  = 0;
$queried_object = get_queried_object();
$archive_title  = wp_strip_all_tags( get_the_archive_title() );
$archive_eyebrow = __( 'Arsip', 'newsmu-v2' );
$topic_terms    = array();
$topic_label    = __( 'Topik', 'newsmu-v2' );
$discovery_terms = array();
$discovery_title = __( 'Jelajahi Arsip', 'newsmu-v2' );
$discovery_eyebrow = __( 'Discovery', 'newsmu-v2' );
$discovery_description = '';
$feed_url       = get_bloginfo( 'rss2_url' );
$show_spotlight = (bool) $app->option( 'archive.show_category_spotlight', true );
$spotlight_count = min( 5, max( 3, absint( $app->option( 'archive.category_spotlight_count', 5 ) ) ) );
$archive_term   = is_category() && $queried_object instanceof WP_Term ? $queried_object : null;

if ( is_category() ) {
    $archive_title   = single_cat_title( '', false );
    $archive_eyebrow = __( 'Kategori', 'newsmu-v2' );
    $topic_label     = __( 'Kanal Lain', 'newsmu-v2' );
    $discovery_title = sprintf(
        /* translators: %s: archive title. */
        __( 'Jelajahi %s', 'newsmu-v2' ),
        $archive_title
    );
    $discovery_eyebrow = __( 'Kanal Terkait', 'newsmu-v2' );
    $feed_url = get_category_feed_link( get_queried_object_id() );
} elseif ( is_tag() ) {
    $archive_title   = single_tag_title( '', false );
    $archive_eyebrow = __( 'Topik', 'newsmu-v2' );
    $discovery_title = __( 'Topik Terkait', 'newsmu-v2' );
    $discovery_eyebrow = __( 'Kata Kunci', 'newsmu-v2' );
    $feed_url = get_tag_feed_link( get_queried_object_id() );
} elseif ( is_author() && $queried_object instanceof WP_User ) {
    $archive_title   = $queried_object->display_name;
    $archive_eyebrow = __( 'Penulis', 'newsmu-v2' );
    $discovery_title = __( 'Arsip Penulis', 'newsmu-v2' );
    $discovery_eyebrow = __( 'Konteks', 'newsmu-v2' );
    $feed_url = get_author_feed_link( $queried_object->ID );
} elseif ( is_date() ) {
    $archive_eyebrow = __( 'Kronologi', 'newsmu-v2' );
    $discovery_title = __( 'Kronologi Berita', 'newsmu-v2' );
    $discovery_eyebrow = __( 'Rentang Arsip', 'newsmu-v2' );
}

if ( is_category() || is_home() || is_archive() ) {
    $exclude_terms = is_category() ? array( get_queried_object_id() ) : array();
    $topic_terms   = get_categories( array(
        'number'     => 6,
        'hide_empty' => true,
        'orderby'    => 'count',
        'order'      => 'DESC',
        'exclude'    => $exclude_terms,
    ) );
}

$latest_archive_post = ! empty( $wp_query->posts ) && $wp_query->posts[0] instanceof WP_Post ? $wp_query->posts[0] : null;

if ( is_category() ) {
    $current_term = get_queried_object();
    $parent_id    = $current_term instanceof WP_Term ? absint( $current_term->parent ) : 0;
    $current_id   = get_queried_object_id();

    $discovery_terms = get_categories( array(
        'number'     => 8,
        'hide_empty' => true,
        'parent'     => $current_id,
        'orderby'    => 'count',
        'order'      => 'DESC',
    ) );

    if ( empty( $discovery_terms ) ) {
        $discovery_terms = get_categories( array(
            'number'     => 8,
            'hide_empty' => true,
            'parent'     => $parent_id,
            'orderby'    => 'count',
            'order'      => 'DESC',
            'exclude'    => array( $current_id ),
        ) );
    }
} elseif ( is_tag() ) {
    $post_ids = ! empty( $wp_query->posts ) ? wp_list_pluck( $wp_query->posts, 'ID' ) : array();
    $tag_ids  = array();

    foreach ( $post_ids as $post_id ) {
        $tags = wp_get_post_tags( $post_id, array( 'fields' => 'ids' ) );

        if ( is_wp_error( $tags ) ) {
            continue;
        }

        $tag_ids = array_merge( $tag_ids, $tags );
    }

    $tag_ids = array_values( array_diff( array_unique( array_map( 'absint', $tag_ids ) ), array( get_queried_object_id() ) ) );

    if ( ! empty( $tag_ids ) ) {
        $discovery_terms = get_terms( array(
            'taxonomy'   => 'post_tag',
            'include'    => array_slice( $tag_ids, 0, 8 ),
            'hide_empty' => true,
            'orderby'    => 'count',
            'order'      => 'DESC',
        ) );
    }
}

if ( empty( $discovery_terms ) || is_wp_error( $discovery_terms ) ) {
    $discovery_terms = get_categories( array(
        'number'     => 8,
        'hide_empty' => true,
        'orderby'    => 'count',
        'order'      => 'DESC',
        'exclude'    => is_category() ? array( get_queried_object_id() ) : array(),
    ) );
}

$archive_meta = sprintf(
    /* translators: %s: number of articles. */
    _n( '%s artikel', '%s artikel', (int) $wp_query->found_posts, 'newsmu-v2' ),
    number_format_i18n( (int) $wp_query->found_posts )
);

$spotlight_posts = array();

if ( is_category() && $show_spotlight && ! is_paged() && ! empty( $wp_query->posts ) && count( $wp_query->posts ) >= 4 ) {
    $spotlight_count = min( $spotlight_count, max( 3, count( $wp_query->posts ) - 2 ) );
    $spotlight_posts = array_slice( $wp_query->posts, 0, $spotlight_count );
}

get_header();
?>
<main id="primary" class="nm-page">
    <div class="nm-container nm-grid">
        <section class="nm-archive nm-archive--<?php echo esc_attr( $archive_layout ); ?>">
            <?php
            get_template_part( 'template-parts/components/archive-header', null, array(
                'title'       => $archive_title,
                'eyebrow'     => $archive_eyebrow,
                'description' => get_the_archive_description(),
                'meta'        => $archive_meta,
                'term'        => $archive_term,
            ) );
            ?>

            <?php
            get_template_part( 'template-parts/components/archive-discovery', null, array(
                'title'       => $discovery_title,
                'eyebrow'     => $discovery_eyebrow,
                'description' => $discovery_description,
                'count_label' => $archive_meta,
                'latest_post' => $latest_archive_post,
                'terms'       => is_array( $discovery_terms ) ? $discovery_terms : array(),
                'feed_url'    => $feed_url,
            ) );
            ?>

            <?php if ( ! empty( $topic_terms ) ) : ?>
                <?php
                get_template_part( 'template-parts/components/topic-rail', null, array(
                    'terms'     => $topic_terms,
                    'label'     => $topic_label,
                    'class'     => 'nm-topic-rail--archive',
                    'container' => false,
                ) );
                ?>
            <?php endif; ?>

            <?php echo NewsMuV2\Support\TemplateTags::adSlot( 'archive_after_header', array( 'class' => 'nm-ad-slot--archive nm-ad-slot--archive-leaderboard' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

            <?php if ( have_posts() ) : ?>
                <?php $remaining_archive_posts = ! empty( $spotlight_posts ) ? array_slice( $wp_query->posts, count( $spotlight_posts ) ) : array(); ?>

                <?php if ( ! empty( $spotlight_posts ) ) : ?>
                    <?php
                    get_template_part( 'template-parts/components/archive-spotlight', null, array(
                        'posts'   => $spotlight_posts,
                        'title'   => sprintf(
                            /* translators: %s: archive title. */
                            __( 'Sorotan %s', 'newsmu-v2' ),
                            $archive_title
                        ),
                        'eyebrow' => __( 'Utama', 'newsmu-v2' ),
                    ) );
                    ?>
                <?php endif; ?>

                <?php
                get_template_part( 'template-parts/components/section-heading', null, array(
                    'title'   => ! empty( $spotlight_posts )
                        ? sprintf(
                            /* translators: %s: archive title. */
                            __( 'Indeks %s', 'newsmu-v2' ),
                            $archive_title
                        )
                        : __( 'Daftar Berita', 'newsmu-v2' ),
                    'eyebrow' => __( 'Update', 'newsmu-v2' ),
                    'level'   => 'h2',
                    'class'   => 'nm-archive__section-heading',
                ) );
                ?>

                <div class="nm-archive__posts">
                    <?php if ( ! empty( $spotlight_posts ) ) : ?>
                        <?php global $post; ?>
                        <?php foreach ( $remaining_archive_posts as $archive_post ) : ?>
                            <?php
                            if ( ! $archive_post instanceof WP_Post ) {
                                continue;
                            }

                            $visible_index++;
                            $post    = $archive_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
                            $variant = $card_variant;
                            $size    = 'list' === $variant ? 'newsmu-v2-thumb' : 'newsmu-v2-card';

                            setup_postdata( $post );
                            get_template_part( 'template-parts/posts/card', get_post_type(), array(
                                'variant'       => $variant,
                                'image_size'    => $size,
                                'heading_tag'   => 'h2',
                                'excerpt_words' => 20,
                            ) );
                            ?>
                            <?php if ( 3 === $visible_index ) : ?>
                                <?php echo NewsMuV2\Support\TemplateTags::adSlot( 'archive_infeed', array( 'class' => 'nm-ad-slot--archive' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php wp_reset_postdata(); ?>
                    <?php else : ?>
                        <?php while ( have_posts() ) : the_post(); ?>
                            <?php
                            $post_index++;
                            $visible_index++;
                            $is_lead = in_array( $archive_layout, array( 'list', 'hero-grid' ), true ) && 1 === $post_index;
                            $variant = $is_lead ? 'hero' : $card_variant;
                            $size    = 'hero' === $variant ? 'newsmu-v2-hero' : ( 'list' === $variant ? 'newsmu-v2-thumb' : 'newsmu-v2-card' );

                            get_template_part( 'template-parts/posts/card', get_post_type(), array(
                                'variant'       => $variant,
                                'image_size'    => $size,
                                'heading_tag'   => 'h2',
                                'excerpt_words' => $is_lead ? 34 : 20,
                                'class'         => $is_lead ? 'nm-card--archive-lead' : '',
                            ) );
                            ?>
                            <?php if ( 3 === $visible_index ) : ?>
                                <?php echo NewsMuV2\Support\TemplateTags::adSlot( 'archive_infeed', array( 'class' => 'nm-ad-slot--archive' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <?php endif; ?>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>

                <?php echo NewsMuV2\Support\TemplateTags::postsPagination( __( 'Archive pagination', 'newsmu-v2' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <?php else : ?>
                <?php get_template_part( 'template-parts/posts/none' ); ?>
            <?php endif; ?>
        </section>

        <?php get_sidebar(); ?>
    </div>
</main>
<?php
get_footer();
