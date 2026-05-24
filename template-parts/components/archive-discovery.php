<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args        = isset( $args ) && is_array( $args ) ? $args : array();
$title       = isset( $args['title'] ) ? (string) $args['title'] : __( 'Jelajahi Arsip', 'newsmu-v2' );
$eyebrow     = isset( $args['eyebrow'] ) ? (string) $args['eyebrow'] : __( 'Discovery', 'newsmu-v2' );
$description = isset( $args['description'] ) ? (string) $args['description'] : '';
$count_label = isset( $args['count_label'] ) ? (string) $args['count_label'] : '';
$latest_post = isset( $args['latest_post'] ) && $args['latest_post'] instanceof WP_Post ? $args['latest_post'] : null;
$terms       = isset( $args['terms'] ) && is_array( $args['terms'] ) ? $args['terms'] : array();
$feed_url    = isset( $args['feed_url'] ) ? (string) $args['feed_url'] : '';

$term_items = array();

foreach ( $terms as $term ) {
    if ( ! $term instanceof WP_Term ) {
        continue;
    }

    $term_url = get_term_link( $term );

    if ( is_wp_error( $term_url ) ) {
        continue;
    }

    $term_items[] = array(
        'label' => NewsMuV2\Support\TemplateTags::termShortLabel( $term ),
        'url'   => $term_url,
        'count' => isset( $term->count ) ? absint( $term->count ) : 0,
        'term'  => $term,
    );
}

if ( ! $description && $latest_post ) {
    $description = sprintf(
        /* translators: %s: latest post title. */
        __( 'Mulai dari pembaruan terbaru: %s.', 'newsmu-v2' ),
        get_the_title( $latest_post )
    );
}

if ( ! $description && empty( $term_items ) && ! $count_label ) {
    return;
}
?>
<section class="nm-archive-discovery" aria-label="<?php echo esc_attr( $title ); ?>">
    <div class="nm-archive-discovery__intro">
        <span class="nm-archive-discovery__eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
        <h2><?php echo esc_html( $title ); ?></h2>
        <?php if ( $description ) : ?>
            <p><?php echo esc_html( $description ); ?></p>
        <?php endif; ?>
    </div>

    <dl class="nm-archive-discovery__stats">
        <?php if ( $count_label ) : ?>
            <div>
                <dt><?php esc_html_e( 'Total', 'newsmu-v2' ); ?></dt>
                <dd><?php echo esc_html( $count_label ); ?></dd>
            </div>
        <?php endif; ?>

        <?php if ( $latest_post ) : ?>
            <div>
                <dt><?php esc_html_e( 'Update Terbaru', 'newsmu-v2' ); ?></dt>
                <dd>
                    <a href="<?php echo esc_url( get_permalink( $latest_post ) ); ?>">
                        <?php echo esc_html( get_the_date( '', $latest_post ) ); ?>
                    </a>
                </dd>
            </div>
        <?php endif; ?>

        <?php if ( $feed_url ) : ?>
            <div>
                <dt><?php esc_html_e( 'Feed', 'newsmu-v2' ); ?></dt>
                <dd>
                    <a href="<?php echo esc_url( $feed_url ); ?>">
                        <?php echo NewsMuV2\Support\Icons::svg( 'rss' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        <?php esc_html_e( 'RSS', 'newsmu-v2' ); ?>
                    </a>
                </dd>
            </div>
        <?php endif; ?>
    </dl>

    <?php if ( ! empty( $term_items ) ) : ?>
        <nav class="nm-archive-discovery__terms" aria-label="<?php esc_attr_e( 'Related archive links', 'newsmu-v2' ); ?>">
            <?php foreach ( $term_items as $item ) : ?>
                <?php $item_term = isset( $item['term'] ) && $item['term'] instanceof WP_Term ? $item['term'] : null; ?>
                <a href="<?php echo esc_url( $item['url'] ); ?>"<?php echo $item_term ? NewsMuV2\Support\TemplateTags::termStyleAttribute( $item_term ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                    <span><?php echo esc_html( $item['label'] ); ?></span>
                    <?php if ( $item['count'] ) : ?>
                        <small><?php echo esc_html( number_format_i18n( $item['count'] ) ); ?></small>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
</section>
