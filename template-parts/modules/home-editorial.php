<?php
use NewsMuV2\Kernel;
use NewsMuV2\Query\PostQueryService;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$app             = Kernel::boot();
$queries         = new PostQueryService();
$show_ticker     = (bool) $app->option( 'homepage.show_news_ticker', true );
$show_trending   = (bool) $app->option( 'homepage.show_trending_sidebar', true );
$show_topic_rail = (bool) $app->option( 'homepage.show_topic_rail', true );
$show_editor     = (bool) $app->option( 'homepage.show_editor_picks', true );
$show_flash      = (bool) $app->option( 'homepage.show_flash_feed', true );
$hero_layout     = sanitize_html_class( $app->option( 'homepage.hero_layout', 'lead-grid' ) );
$ticker_label    = $app->option( 'homepage.ticker_label', __( 'In The News', 'newsmu-v2' ) );
$ranking_title   = $app->option( 'homepage.ranking_title', __( 'Populer', 'newsmu-v2' ) );
$topic_label     = $app->option( 'homepage.topic_label', __( 'Topik', 'newsmu-v2' ) );
$editor_title    = $app->option( 'homepage.editor_picks_title', __( 'Pilihan Editor', 'newsmu-v2' ) );
$flash_title     = $app->option( 'homepage.flash_title', __( 'Flash News', 'newsmu-v2' ) );
$latest_title    = $app->option( 'homepage.latest_title', __( 'Berita Terbaru', 'newsmu-v2' ) );
$category_title  = $app->option( 'homepage.category_block_title', __( 'Kanal Redaksi', 'newsmu-v2' ) );
$category_style  = sanitize_key( $app->option( 'homepage.category_block_style', 'channel-index' ) );
$topic_count     = min( 8, max( 3, absint( $app->option( 'homepage.topic_count', 5 ) ) ) );
$editor_count    = min( 8, max( 3, absint( $app->option( 'homepage.editor_picks_count', 5 ) ) ) );
$flash_count     = min( 15, max( 3, absint( $app->option( 'homepage.flash_count', 12 ) ) ) );
$latest_count    = min( 12, max( 2, absint( $app->option( 'homepage.latest_count', 6 ) ) ) );
$category_count  = min( 8, max( 1, absint( $app->option( 'homepage.category_block_count', 3 ) ) ) );
$category_posts  = min( 5, max( 2, absint( $app->option( 'homepage.category_posts_per_block', 3 ) ) ) );
$curated_ids     = static function ( $value ) {
    $parts = is_array( $value ) ? $value : preg_split( '/[^0-9]+/', (string) $value );
    $ids   = array();

    foreach ( $parts as $part ) {
        $id = absint( $part );

        if ( $id && ! in_array( $id, $ids, true ) ) {
            $ids[] = $id;
        }
    }

    return $ids;
};
$query_has_posts = static function ( $query ) {
    return $query instanceof WP_Query && ! empty( $query->posts );
};
$append_posts    = static function ( array &$posts, $query, $limit ) {
    if ( ! $query instanceof WP_Query || empty( $query->posts ) ) {
        return;
    }

    $existing = ! empty( $posts ) ? wp_list_pluck( $posts, 'ID' ) : array();

    foreach ( $query->posts as $candidate ) {
        if ( ! $candidate instanceof WP_Post || in_array( $candidate->ID, $existing, true ) ) {
            continue;
        }

        $posts[]    = $candidate;
        $existing[] = $candidate->ID;

        if ( count( $posts ) >= $limit ) {
            return;
        }
    }
};
$lead_story_id   = absint( $app->option( 'editorial_desk.lead_story_id', 0 ) );
$hero_side_ids   = $curated_ids( $app->option( 'editorial_desk.hero_side_ids', array() ) );
$ticker_ids      = $curated_ids( $app->option( 'editorial_desk.ticker_ids', array() ) );
$editor_pick_ids = $curated_ids( $app->option( 'editorial_desk.editor_pick_ids', array() ) );
$trending_ids    = $curated_ids( $app->option( 'editorial_desk.trending_ids', array() ) );
$home_category_ids = $curated_ids( $app->option( 'editorial_desk.category_ids', array() ) );
$featured_posts  = array();
$manual_featured_ids = array_merge( $lead_story_id ? array( $lead_story_id ) : array(), $hero_side_ids );
$append_posts( $featured_posts, $queries->byIds( $manual_featured_ids, 5 ), 5 );
$append_posts( $featured_posts, $queries->featured( 5, wp_list_pluck( $featured_posts, 'ID' ) ), 5 );
$append_posts( $featured_posts, $queries->latest( 5, wp_list_pluck( $featured_posts, 'ID' ) ), 5 );
$featured_ids    = ! empty( $featured_posts ) ? wp_list_pluck( $featured_posts, 'ID' ) : array();
$topic_terms     = $show_topic_rail ? $queries->categoryBlocksByIds( $home_category_ids, $topic_count ) : array();
$posts_page_id   = absint( get_option( 'page_for_posts' ) );
$posts_url       = $posts_page_id ? get_permalink( $posts_page_id ) : home_url( '/' );
$ad_after_ticker = NewsMuV2\Support\TemplateTags::adSlot( 'homepage_after_ticker', array( 'class' => 'nm-ad-slot--homepage nm-ad-slot--homepage-leaderboard' ) );
$ad_after_hero   = NewsMuV2\Support\TemplateTags::adSlot( 'homepage_after_hero', array( 'class' => 'nm-ad-slot--homepage nm-ad-slot--homepage-billboard' ) );
$ad_after_editor = NewsMuV2\Support\TemplateTags::adSlot( 'homepage_after_editor_picks', array( 'class' => 'nm-ad-slot--homepage nm-ad-slot--homepage-leaderboard' ) );
$ad_before_channels = NewsMuV2\Support\TemplateTags::adSlot( 'homepage_before_channels', array( 'class' => 'nm-ad-slot--homepage nm-ad-slot--homepage-leaderboard' ) );
$ticker_query    = $queries->byIds( $ticker_ids, 5 );

if ( ! $query_has_posts( $ticker_query ) ) {
    $ticker_query = $queries->breaking( 5 );
}

if ( ! $query_has_posts( $ticker_query ) ) {
    $ticker_query = $queries->latest( 5 );
}

$editor_query    = $show_editor ? $queries->byIds( $editor_pick_ids, $editor_count, $featured_ids ) : null;

if ( $show_editor && ! $query_has_posts( $editor_query ) ) {
    $editor_query = $queries->editorPicks( $editor_count, $featured_ids );
}

if ( $show_editor && ! $query_has_posts( $editor_query ) ) {
    $editor_query = $queries->latest( $editor_count, $featured_ids );
}

$editor_ids      = $editor_query instanceof WP_Query && ! empty( $editor_query->posts ) ? wp_list_pluck( $editor_query->posts, 'ID' ) : array();
$flash_query     = $show_flash ? $queries->latest( $flash_count, array_merge( $featured_ids, $editor_ids ) ) : null;
$trending_query  = $show_trending ? $queries->byIds( $trending_ids, 5, $featured_ids ) : null;

if ( $show_trending && ! $query_has_posts( $trending_query ) ) {
    $trending_query = $queries->trending( 5, $featured_ids );
}

if ( $show_flash && $flash_query instanceof WP_Query && ! $flash_query->have_posts() ) {
    $flash_query = $queries->latest( min( 9, $flash_count ), $featured_ids );
}

$flash_ids       = $flash_query instanceof WP_Query && ! empty( $flash_query->posts ) ? wp_list_pluck( $flash_query->posts, 'ID' ) : array();
$latest_exclude  = array_merge( $featured_ids, $editor_ids, $flash_ids );
$category_style  = in_array( $category_style, array( 'channel-index', 'classic-grid' ), true ) ? $category_style : 'channel-index';
?>

<div class="nm-home nm-home--<?php echo esc_attr( $hero_layout ); ?>">
    <?php if ( $show_topic_rail ) : ?>
        <?php
        get_template_part( 'template-parts/components/topic-rail', null, array(
            'terms' => $topic_terms,
            'label' => $topic_label,
        ) );
        ?>
    <?php endif; ?>

    <?php if ( $show_ticker ) : ?>
        <?php
        get_template_part( 'template-parts/components/news-ticker', null, array(
            'query' => $ticker_query,
            'label' => $ticker_label,
        ) );
        ?>
    <?php endif; ?>

    <?php if ( $ad_after_ticker ) : ?>
        <div class="nm-container nm-home-ad nm-home-ad--after-ticker">
            <?php echo $ad_after_ticker; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>
    <?php endif; ?>

    <?php if ( ! empty( $featured_posts ) ) : ?>
        <section class="nm-container nm-home-hero<?php echo $show_trending ? ' nm-home-hero--with-rank' : ''; ?>" aria-label="<?php esc_attr_e( 'Featured stories', 'newsmu-v2' ); ?>">
            <div class="nm-home-hero__lead">
                <?php
                global $post;
                $post = $featured_posts[0]; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
                setup_postdata( $post );
                get_template_part( 'template-parts/posts/card', get_post_type(), array(
                    'variant'       => 'hero',
                    'image_size'    => 'newsmu-v2-hero',
                    'heading_tag'   => 'h1',
                    'excerpt_words' => 34,
                ) );
                ?>
            </div>

            <?php if ( count( $featured_posts ) > 1 ) : ?>
                <div class="nm-home-hero__side">
                    <?php for ( $index = 1; $index < count( $featured_posts ); $index++ ) : ?>
                        <?php
                        $post = $featured_posts[ $index ]; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
                        setup_postdata( $post );
                        get_template_part( 'template-parts/posts/card', get_post_type(), array(
                            'variant'      => 'compact',
                            'image_size'   => 'newsmu-v2-thumb',
                            'heading_tag'  => 'h2',
                            'show_excerpt' => false,
                        ) );
                        ?>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

            <?php if ( $show_trending ) : ?>
                <?php
                get_template_part( 'template-parts/components/ranking-list', null, array(
                    'query' => $trending_query,
                    'title' => $ranking_title,
                    'class' => 'nm-home-trending',
                ) );
                ?>
            <?php endif; ?>

            <?php wp_reset_postdata(); ?>
        </section>
    <?php else : ?>
        <div class="nm-container">
            <?php get_template_part( 'template-parts/modules/home-foundation' ); ?>
        </div>
    <?php endif; ?>

    <?php if ( $ad_after_hero ) : ?>
        <div class="nm-container nm-home-ad nm-home-ad--after-hero">
            <?php echo $ad_after_hero; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>
    <?php endif; ?>

    <?php if ( $show_editor ) : ?>
        <?php
        get_template_part( 'template-parts/components/editor-picks', null, array(
            'query'      => $editor_query,
            'title'      => $editor_title,
            'url'        => $posts_url,
            'link_label' => __( 'Lihat Semua', 'newsmu-v2' ),
        ) );
        ?>
    <?php endif; ?>

    <?php if ( $ad_after_editor ) : ?>
        <div class="nm-container nm-home-ad nm-home-ad--after-editor">
            <?php echo $ad_after_editor; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>
    <?php endif; ?>

    <?php if ( $show_flash ) : ?>
        <?php
        get_template_part( 'template-parts/components/text-feed', null, array(
            'query'      => $flash_query,
            'title'      => $flash_title,
            'url'        => $posts_url,
            'link_label' => __( 'Lebih Banyak', 'newsmu-v2' ),
        ) );
        ?>
    <?php endif; ?>

    <div class="nm-container nm-home-main">
        <section class="nm-home-section nm-home-latest">
            <?php
            get_template_part( 'template-parts/components/section-heading', null, array(
                'title'      => $latest_title,
                'url'        => $posts_url,
                'link_label' => __( 'Lihat Semua', 'newsmu-v2' ),
            ) );
            ?>

            <?php $latest_query = $queries->latest( $latest_count, $latest_exclude ); ?>
            <?php if ( ! $latest_query->have_posts() ) : ?>
                <?php $latest_query = $queries->latest( $latest_count, array_merge( $featured_ids, $editor_ids ) ); ?>
            <?php endif; ?>
            <?php if ( ! $latest_query->have_posts() ) : ?>
                <?php $latest_query = $queries->latest( $latest_count, $featured_ids ); ?>
            <?php endif; ?>
            <?php if ( $latest_query->have_posts() ) : ?>
                <div class="nm-post-list">
                    <?php while ( $latest_query->have_posts() ) : $latest_query->the_post(); ?>
                        <?php
                        get_template_part( 'template-parts/posts/card', get_post_type(), array(
                            'variant'    => 'list',
                            'image_size' => 'newsmu-v2-thumb',
                        ) );
                        ?>
                    <?php endwhile; ?>
                </div>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <?php get_template_part( 'template-parts/posts/none' ); ?>
            <?php endif; ?>
        </section>
    </div>

    <?php if ( $ad_before_channels ) : ?>
        <div class="nm-container nm-home-ad nm-home-ad--before-channels">
            <?php echo $ad_before_channels; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>
    <?php endif; ?>

    <?php $categories = $queries->categoryBlocksByIds( $home_category_ids, $category_count ); ?>
    <?php if ( ! empty( $categories ) ) : ?>
        <?php if ( 'channel-index' === $category_style ) : ?>
            <?php
            get_template_part( 'template-parts/components/channel-index', null, array(
                'terms'          => $categories,
                'title'          => $category_title,
                'posts_per_term' => $category_posts,
                'query_service'  => $queries,
            ) );
            ?>
        <?php else : ?>
            <section class="nm-container nm-category-blocks" aria-label="<?php esc_attr_e( 'News by category', 'newsmu-v2' ); ?>">
                <?php foreach ( $categories as $category ) : ?>
                    <?php $category_query = $queries->latest( max( 4, $category_posts ), array(), $category->term_id ); ?>
                    <?php if ( $category_query->have_posts() ) : ?>
                        <div class="nm-category-block">
                            <?php
                            get_template_part( 'template-parts/components/section-heading', null, array(
                                'title'      => $category->name,
                                'url'        => get_category_link( $category ),
                                'link_label' => __( 'Lihat Kategori', 'newsmu-v2' ),
                            ) );
                            ?>

                            <div class="nm-category-block__grid">
                                <?php $category_index = 0; ?>
                                <?php while ( $category_query->have_posts() ) : $category_query->the_post(); ?>
                                    <?php
                                    $category_index++;
                                    get_template_part( 'template-parts/posts/card', get_post_type(), array(
                                        'variant'       => 1 === $category_index ? 'default' : 'compact',
                                        'image_size'    => 'newsmu-v2-thumb',
                                        'show_excerpt'  => 1 === $category_index,
                                        'excerpt_words' => 18,
                                    ) );
                                    ?>
                                <?php endwhile; ?>
                            </div>
                        </div>
                        <?php wp_reset_postdata(); ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    <?php endif; ?>
</div>
