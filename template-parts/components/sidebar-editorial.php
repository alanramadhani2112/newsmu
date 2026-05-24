<?php
use NewsMuV2\Kernel;
use NewsMuV2\Query\PostQueryService;
use NewsMuV2\Support\Icons;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$app              = Kernel::boot();
$queries          = new PostQueryService();
$current_post_id  = is_singular( 'post' ) ? get_queried_object_id() : 0;
$show_popular     = (bool) $app->option( 'sidebar.show_popular', true );
$show_editor      = (bool) $app->option( 'sidebar.show_editor_picks', true );
$show_channels    = (bool) $app->option( 'sidebar.show_channels', true );
$show_follow      = (bool) $app->option( 'sidebar.show_follow', true );
$popular_title    = $app->option( 'sidebar.popular_title', __( 'Berita Utama', 'newsmu-v2' ) );
$editor_title     = $app->option( 'sidebar.editor_picks_title', __( 'Pilihan Editor', 'newsmu-v2' ) );
$channels_title   = $app->option( 'sidebar.channels_title', __( 'Kanal', 'newsmu-v2' ) );
$popular_count    = min( 6, max( 3, absint( $app->option( 'sidebar.popular_count', 5 ) ) ) );
$editor_count     = min( 6, max( 3, absint( $app->option( 'sidebar.editor_picks_count', 4 ) ) ) );
$channel_count    = min( 12, max( 4, absint( $app->option( 'sidebar.channel_count', 8 ) ) ) );
$exclude_ids      = $current_post_id ? array( $current_post_id ) : array();
$popular_query    = $show_popular ? $queries->trending( $popular_count, $exclude_ids ) : null;
$popular_ids      = $popular_query instanceof WP_Query && ! empty( $popular_query->posts ) ? wp_list_pluck( $popular_query->posts, 'ID' ) : array();
$editor_query     = $show_editor ? $queries->latest( $editor_count, array_merge( $exclude_ids, $popular_ids ) ) : null;
$google_news_url  = $app->option( 'single.google_news_url', '' );
$whatsapp_url     = $app->option( 'social.whatsapp_url', '' );
?>
<div class="nm-sidebar-editorial">
    <?php echo NewsMuV2\Support\TemplateTags::adSlot( 'sidebar_top', array( 'class' => 'nm-ad-slot--sidebar nm-ad-slot--sidebar-top' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <?php if ( $popular_query instanceof WP_Query && $popular_query->have_posts() ) : ?>
        <?php
        get_template_part( 'template-parts/components/ranking-list', null, array(
            'query' => $popular_query,
            'title' => $popular_title,
            'class' => 'nm-sidebar-ranking nm-sidebar-ranking--editorial',
        ) );
        ?>
    <?php endif; ?>

    <?php if ( $editor_query instanceof WP_Query && $editor_query->have_posts() ) : ?>
        <section class="nm-widget nm-widget--editor-picks">
            <h2 class="nm-widget-title"><?php echo esc_html( $editor_title ); ?></h2>
            <div class="nm-sidebar-posts nm-sidebar-posts--editorial">
                <?php while ( $editor_query->have_posts() ) : $editor_query->the_post(); ?>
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
            <?php wp_reset_postdata(); ?>
        </section>
    <?php endif; ?>

    <?php echo NewsMuV2\Support\TemplateTags::adSlot( 'sidebar_middle', array( 'class' => 'nm-ad-slot--sidebar nm-ad-slot--sidebar-middle' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <?php if ( $show_follow && ( $google_news_url || $whatsapp_url ) ) : ?>
        <section class="nm-widget nm-widget--follow">
            <h2 class="nm-widget-title"><?php esc_html_e( 'Ikuti NewsMu', 'newsmu-v2' ); ?></h2>
            <div class="nm-sidebar-follow">
                <?php if ( $google_news_url ) : ?>
                    <a class="nm-sidebar-follow__item" href="<?php echo esc_url( $google_news_url ); ?>" target="_blank" rel="noopener noreferrer">
                        <?php echo Icons::svg( 'newspaper' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        <span>
                            <strong><?php esc_html_e( 'Google News', 'newsmu-v2' ); ?></strong>
                            <em><?php esc_html_e( 'Kabar terbaru dari NewsMu.', 'newsmu-v2' ); ?></em>
                        </span>
                    </a>
                <?php endif; ?>

                <?php if ( $whatsapp_url ) : ?>
                    <a class="nm-sidebar-follow__item" href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer">
                        <?php echo Icons::svg( 'message-circle' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        <span>
                            <strong><?php esc_html_e( 'WhatsApp Channel', 'newsmu-v2' ); ?></strong>
                            <em><?php esc_html_e( 'Notifikasi berita pilihan.', 'newsmu-v2' ); ?></em>
                        </span>
                    </a>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ( $show_channels ) : ?>
        <section class="nm-widget nm-widget--channels">
            <h2 class="nm-widget-title"><?php echo esc_html( $channels_title ); ?></h2>
            <ul class="nm-sidebar-list nm-sidebar-list--channels">
                <?php
                $categories = get_categories( array(
                    'number'     => $channel_count,
                    'hide_empty' => true,
                    'orderby'    => 'count',
                    'order'      => 'DESC',
                ) );
                ?>

                <?php foreach ( $categories as $category ) : ?>
                    <?php $category_url = get_category_link( $category ); ?>
                    <?php if ( is_wp_error( $category_url ) ) : ?>
                        <?php continue; ?>
                    <?php endif; ?>
                    <li>
                        <a href="<?php echo esc_url( $category_url ); ?>"<?php echo NewsMuV2\Support\TemplateTags::termStyleAttribute( $category ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                            <span><?php echo esc_html( NewsMuV2\Support\TemplateTags::termShortLabel( $category ) ); ?></span>
                            <span class="nm-sidebar-list__count"><?php echo esc_html( number_format_i18n( $category->count ) ); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>

                <?php if ( empty( $categories ) ) : ?>
                    <li><span><?php esc_html_e( 'Belum ada kanal.', 'newsmu-v2' ); ?></span></li>
                <?php endif; ?>
            </ul>
        </section>
    <?php endif; ?>
</div>
