<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$app                = NewsMuV2\Kernel::boot();
$show_reading_time  = (bool) $app->option( 'single.show_reading_time', true );
$show_share_links   = (bool) $app->option( 'single.show_share_links', true );
$show_author_box    = (bool) $app->option( 'single.show_author_box', true );
$show_related_posts = (bool) $app->option( 'single.show_related_posts', true );
$google_news_url    = $app->option( 'single.google_news_url', '' );
$author_id          = get_the_author_meta( 'ID' );
$source             = NewsMuV2\Support\TemplateTags::sourceAttribution();
$share_links        = $show_share_links ? NewsMuV2\Support\TemplateTags::shareLinks() : '';
$article_package    = NewsMuV2\Support\TemplateTags::prepareArticleContent( apply_filters( 'the_content', get_the_content() ), get_the_ID() );
$article_content    = isset( $article_package['content'] ) ? $article_package['content'] : '';
$article_toc        = isset( $article_package['toc'] ) ? $article_package['toc'] : '';
$published_time     = get_the_date( 'U' );
$modified_time      = get_the_modified_date( 'U' );
$article_media      = NewsMuV2\Support\TemplateTags::postThumbnail( get_the_ID(), 'newsmu-v2-hero', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) );
?>
<article <?php post_class( 'nm-content nm-article' ); ?>>
    <div class="nm-reading-progress" aria-hidden="true" data-nm-reading-progress>
        <span></span>
    </div>

    <header class="nm-article__header">
        <?php echo NewsMuV2\Support\TemplateTags::breadcrumbs(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <?php echo NewsMuV2\Support\TemplateTags::primaryCategoryLink(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <h1><?php the_title(); ?></h1>

        <?php if ( has_excerpt() ) : ?>
            <p class="nm-article__dek"><?php echo esc_html( get_the_excerpt() ); ?></p>
        <?php endif; ?>

        <div class="nm-meta nm-article__meta">
            <time class="nm-meta__item" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                <?php echo NewsMuV2\Support\Icons::svg( 'calendar-days' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <?php echo esc_html( get_the_date() ); ?>
            </time>
            <span class="nm-meta__item">
                <?php echo NewsMuV2\Support\Icons::svg( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <?php the_author_posts_link(); ?>
            </span>
            <?php if ( $show_reading_time ) : ?>
                <span class="nm-meta__item">
                    <?php echo NewsMuV2\Support\Icons::svg( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <?php echo esc_html( NewsMuV2\Support\TemplateTags::readingTime() ); ?>
                </span>
            <?php endif; ?>
        </div>

        <?php if ( $modified_time && $published_time && $modified_time > $published_time + DAY_IN_SECONDS ) : ?>
            <div class="nm-article__updated">
                <?php echo NewsMuV2\Support\Icons::svg( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span>
                    <?php
                    echo esc_html( sprintf(
                        /* translators: %s: modified date. */
                        __( 'Diperbarui %s', 'newsmu-v2' ),
                        get_the_modified_date()
                    ) );
                    ?>
                </span>
            </div>
        <?php endif; ?>

        <?php if ( $source ) : ?>
            <?php echo $source; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        <?php endif; ?>

        <?php if ( $share_links ) : ?>
            <?php echo $share_links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        <?php endif; ?>
    </header>

    <?php if ( $article_media ) : ?>
        <figure class="nm-article__media">
            <?php echo $article_media; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <?php if ( get_the_post_thumbnail_caption() ) : ?>
                <figcaption><?php echo esc_html( get_the_post_thumbnail_caption() ); ?></figcaption>
            <?php endif; ?>
        </figure>
    <?php endif; ?>

    <?php echo NewsMuV2\Support\TemplateTags::adSlot( 'single_before_content', array( 'class' => 'nm-ad-slot--single' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <?php if ( $article_toc ) : ?>
        <?php echo $article_toc; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    <?php endif; ?>

    <div class="entry-content" data-nm-reading-content>
        <?php echo $article_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    </div>

    <?php $page_links = wp_link_pages( array( 'echo' => false ) ); ?>
    <?php if ( $page_links ) : ?>
        <div class="nm-article__page-links">
            <?php echo $page_links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>
    <?php endif; ?>

    <?php if ( has_tag() ) : ?>
        <footer class="nm-meta nm-article__tags">
            <?php echo NewsMuV2\Support\Icons::svg( 'tag' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <?php the_tags( '', ' ', '' ); ?>
        </footer>
    <?php endif; ?>

    <?php if ( $google_news_url ) : ?>
        <aside class="nm-google-news">
            <?php echo NewsMuV2\Support\Icons::svg( 'newspaper', 'nm-icon nm-google-news__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <div>
                <strong><?php esc_html_e( 'Ikuti NewsMu di Google News', 'newsmu-v2' ); ?></strong>
                <span><?php esc_html_e( 'Dapatkan kabar terbaru dari kanal resmi kami.', 'newsmu-v2' ); ?></span>
            </div>
            <a href="<?php echo esc_url( $google_news_url ); ?>" target="_blank" rel="noopener noreferrer">
                <?php esc_html_e( 'Follow', 'newsmu-v2' ); ?>
                <?php echo NewsMuV2\Support\Icons::svg( 'external-link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </a>
        </aside>
    <?php endif; ?>

    <?php if ( $show_author_box && $author_id ) : ?>
        <aside class="nm-author-box">
            <div class="nm-author-box__avatar">
                <?php echo get_avatar( $author_id, 72 ); ?>
            </div>
            <div>
                <h2><?php echo esc_html( get_the_author() ); ?></h2>
                <?php if ( get_the_author_meta( 'description', $author_id ) ) : ?>
                    <p><?php echo esc_html( get_the_author_meta( 'description', $author_id ) ); ?></p>
                <?php endif; ?>
                <a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
                    <?php esc_html_e( 'Lihat semua tulisan', 'newsmu-v2' ); ?>
                    <?php echo NewsMuV2\Support\Icons::svg( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </a>
            </div>
        </aside>
    <?php endif; ?>

    <?php get_template_part( 'template-parts/components/post-navigation' ); ?>

    <?php if ( $show_related_posts ) : ?>
        <?php echo NewsMuV2\Support\TemplateTags::adSlot( 'single_before_related', array( 'class' => 'nm-ad-slot--single' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <?php
        $query_service = new NewsMuV2\Query\PostQueryService();
        $related_query = $query_service->related( get_the_ID(), 3 );
        ?>

        <?php if ( $related_query->have_posts() ) : ?>
            <section class="nm-related-posts" aria-label="<?php esc_attr_e( 'Related posts', 'newsmu-v2' ); ?>">
                <?php
                get_template_part( 'template-parts/components/section-heading', null, array(
                    'title'   => __( 'Berita Terkait', 'newsmu-v2' ),
                    'eyebrow' => __( 'Lanjut Baca', 'newsmu-v2' ),
                    'level'   => 'h2',
                ) );
                ?>
                <div class="nm-related-posts__grid">
                    <?php while ( $related_query->have_posts() ) : $related_query->the_post(); ?>
                        <?php
                        get_template_part( 'template-parts/posts/card', get_post_type(), array(
                            'variant'      => 'compact',
                            'image_size'   => 'newsmu-v2-thumb',
                            'show_excerpt' => false,
                        ) );
                        ?>
                    <?php endwhile; ?>
                </div>
            </section>
            <?php wp_reset_postdata(); ?>
        <?php endif; ?>
    <?php endif; ?>
</article>
