<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args  = isset( $args ) && is_array( $args ) ? $args : array();
$query = isset( $args['query'] ) ? $args['query'] : null;
$label = isset( $args['label'] ) ? (string) $args['label'] : __( 'In The News', 'newsmu-v2' );
$class = isset( $args['class'] ) ? sanitize_html_class( $args['class'] ) : '';

if ( ! $query instanceof WP_Query || ! $query->have_posts() ) {
    return;
}
?>
<section class="nm-container nm-news-ticker<?php echo $class ? ' ' . esc_attr( $class ) : ''; ?>" aria-label="<?php esc_attr_e( 'Latest updates', 'newsmu-v2' ); ?>" data-nm-carousel>
    <div class="nm-news-ticker__head">
        <div class="nm-news-ticker__label"><?php echo esc_html( $label ); ?></div>
        <div class="nm-news-ticker__controls" aria-label="<?php esc_attr_e( 'Navigasi in the news', 'newsmu-v2' ); ?>">
            <button class="nm-news-ticker__control" type="button" data-nm-carousel-control="prev" aria-label="<?php esc_attr_e( 'Berita sebelumnya', 'newsmu-v2' ); ?>">
                <?php echo NewsMuV2\Support\Icons::svg( 'arrow-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </button>
            <button class="nm-news-ticker__control" type="button" data-nm-carousel-control="next" aria-label="<?php esc_attr_e( 'Berita berikutnya', 'newsmu-v2' ); ?>">
                <?php echo NewsMuV2\Support\Icons::svg( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </button>
        </div>
    </div>
    <div class="nm-news-ticker__viewport" tabindex="0" data-nm-carousel-viewport>
        <div class="nm-news-ticker__items">
            <?php while ( $query->have_posts() ) : $query->the_post(); ?>
                <a href="<?php the_permalink(); ?>">
                    <span class="nm-news-ticker__title"><?php the_title(); ?></span>
                    <span class="nm-news-ticker__thumb">
                        <?php
                        echo NewsMuV2\Support\TemplateTags::postThumbnail( get_the_ID(), 'thumbnail', array(
                            'alt'     => the_title_attribute( array( 'echo' => false ) ),
                            'loading' => 'lazy',
                        ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        ?>
                    </span>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php wp_reset_postdata(); ?>
