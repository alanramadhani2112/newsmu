<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args  = isset( $args ) && is_array( $args ) ? $args : array();
$label = isset( $args['label'] ) ? (string) $args['label'] : __( 'Topik', 'newsmu-v2' );
$class = isset( $args['class'] ) ? sanitize_html_class( $args['class'] ) : '';
$items = isset( $args['items'] ) && is_array( $args['items'] ) ? $args['items'] : array();
$terms = isset( $args['terms'] ) && is_array( $args['terms'] ) ? $args['terms'] : array();
$use_container = isset( $args['container'] ) ? (bool) $args['container'] : true;

foreach ( $terms as $term ) {
    if ( ! $term instanceof WP_Term ) {
        continue;
    }

    $url = get_term_link( $term );

    if ( is_wp_error( $url ) ) {
        continue;
    }

    $items[] = array(
        'label' => NewsMuV2\Support\TemplateTags::termShortLabel( $term ),
        'url'   => $url,
        'term'  => $term,
    );
}

$items = array_filter( $items, static function ( $item ) {
    return is_array( $item ) && ! empty( $item['label'] ) && ! empty( $item['url'] );
} );

if ( empty( $items ) ) {
    return;
}
?>
<nav class="<?php echo $use_container ? 'nm-container ' : ''; ?>nm-topic-rail<?php echo $class ? ' ' . esc_attr( $class ) : ''; ?>" aria-label="<?php echo esc_attr( $label ); ?>">
    <span class="nm-topic-rail__label"><?php echo esc_html( $label ); ?></span>
    <div class="nm-topic-rail__items">
        <?php foreach ( $items as $item ) : ?>
            <?php $item_term = isset( $item['term'] ) && $item['term'] instanceof WP_Term ? $item['term'] : null; ?>
            <a href="<?php echo esc_url( $item['url'] ); ?>"<?php echo $item_term ? NewsMuV2\Support\TemplateTags::termStyleAttribute( $item_term ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $item['label'] ); ?></a>
        <?php endforeach; ?>
    </div>
</nav>
