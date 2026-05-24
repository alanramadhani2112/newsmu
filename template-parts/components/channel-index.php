<?php
use NewsMuV2\Query\PostQueryService;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args           = isset( $args ) && is_array( $args ) ? $args : array();
$terms          = isset( $args['terms'] ) && is_array( $args['terms'] ) ? $args['terms'] : array();
$title          = isset( $args['title'] ) ? sanitize_text_field( $args['title'] ) : __( 'Kanal Redaksi', 'newsmu-v2' );
$eyebrow        = isset( $args['eyebrow'] ) ? sanitize_text_field( $args['eyebrow'] ) : __( 'Indeks', 'newsmu-v2' );
$posts_per_term = isset( $args['posts_per_term'] ) ? min( 5, max( 2, absint( $args['posts_per_term'] ) ) ) : 3;
$query_service  = isset( $args['query_service'] ) && $args['query_service'] instanceof PostQueryService ? $args['query_service'] : new PostQueryService();

if ( empty( $terms ) ) {
    return;
}
?>
<section class="nm-container nm-channel-index" aria-label="<?php echo esc_attr( $title ); ?>">
    <?php
    get_template_part( 'template-parts/components/section-heading', null, array(
        'title'   => $title,
        'eyebrow' => $eyebrow,
        'level'   => 'h2',
    ) );
    ?>

    <div class="nm-channel-index__rows">
        <?php foreach ( $terms as $term ) : ?>
            <?php
            if ( ! $term instanceof WP_Term ) {
                continue;
            }

            $channel_query = $query_service->latest( $posts_per_term, array(), $term->term_id );

            if ( ! $channel_query->have_posts() ) {
                continue;
            }

            $term_link   = get_term_link( $term );
            $description = trim( wp_strip_all_tags( term_description( $term->term_id, $term->taxonomy ) ) );
            $short_label = NewsMuV2\Support\TemplateTags::termShortLabel( $term );
            $style_attr  = NewsMuV2\Support\TemplateTags::termStyleAttribute( $term );

            if ( is_wp_error( $term_link ) ) {
                $term_link = '';
            }

            if ( '' === $description ) {
                $description = sprintf(
                    /* translators: %s: category name. */
                    __( 'Berita pilihan dari kanal %s.', 'newsmu-v2' ),
                    $term->name
                );
            }
            ?>
            <section class="nm-channel-row" aria-labelledby="nm-channel-row-<?php echo esc_attr( $term->term_id ); ?>"<?php echo $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                <div class="nm-channel-row__summary">
                    <span class="nm-channel-row__eyebrow"><?php echo esc_html( $short_label ); ?></span>
                    <h3 class="nm-channel-row__title" id="nm-channel-row-<?php echo esc_attr( $term->term_id ); ?>">
                        <?php if ( $term_link ) : ?>
                            <a href="<?php echo esc_url( $term_link ); ?>">
                                <?php echo esc_html( $term->name ); ?>
                                <?php echo NewsMuV2\Support\Icons::svg( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            </a>
                        <?php else : ?>
                            <?php echo esc_html( $term->name ); ?>
                        <?php endif; ?>
                    </h3>
                    <p class="nm-channel-row__description"><?php echo esc_html( $description ); ?></p>
                    <span class="nm-channel-row__meta">
                        <?php
                        echo esc_html(
                            sprintf(
                                /* translators: %s: post count. */
                                _n( '%s artikel', '%s artikel', absint( $term->count ), 'newsmu-v2' ),
                                number_format_i18n( absint( $term->count ) )
                            )
                        );
                        ?>
                    </span>
                </div>

                <div class="nm-channel-row__posts">
                    <?php while ( $channel_query->have_posts() ) : $channel_query->the_post(); ?>
                        <?php
                        get_template_part( 'template-parts/posts/card', get_post_type(), array(
                            'variant'      => 'compact',
                            'image_size'   => 'newsmu-v2-thumb',
                            'heading_tag'  => 'h4',
                            'show_excerpt' => false,
                            'class'        => 'nm-card--channel-index',
                        ) );
                        ?>
                    <?php endwhile; ?>
                </div>
            </section>
            <?php wp_reset_postdata(); ?>
        <?php endforeach; ?>
    </div>
</section>
