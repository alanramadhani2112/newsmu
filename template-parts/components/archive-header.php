<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args             = isset( $args ) && is_array( $args ) ? $args : array();
$title            = isset( $args['title'] ) ? (string) $args['title'] : '';
$eyebrow          = isset( $args['eyebrow'] ) ? (string) $args['eyebrow'] : __( 'Arsip', 'newsmu-v2' );
$description      = isset( $args['description'] ) ? (string) $args['description'] : '';
$meta             = isset( $args['meta'] ) ? (string) $args['meta'] : '';
$show_breadcrumbs = isset( $args['show_breadcrumbs'] ) ? (bool) $args['show_breadcrumbs'] : true;
$class            = isset( $args['class'] ) ? sanitize_html_class( $args['class'] ) : '';
$term             = isset( $args['term'] ) && $args['term'] instanceof WP_Term ? $args['term'] : null;
$style_attr       = $term ? NewsMuV2\Support\TemplateTags::termStyleAttribute( $term ) : '';

if ( '' === $title ) {
    return;
}

if ( $term ) {
    $class = trim( $class . ' nm-archive-header--term' );
}
?>
<header class="nm-archive-header<?php echo $class ? ' ' . esc_attr( $class ) : ''; ?>"<?php echo $style_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
    <?php if ( $show_breadcrumbs ) : ?>
        <?php echo NewsMuV2\Support\TemplateTags::breadcrumbs(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    <?php endif; ?>

    <div class="nm-archive-header__frame">
        <div class="nm-archive-header__summary">
            <?php if ( $eyebrow ) : ?>
                <span class="nm-archive-header__eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
            <?php endif; ?>

            <?php if ( $meta ) : ?>
                <span class="nm-archive-header__meta"><?php echo esc_html( $meta ); ?></span>
            <?php endif; ?>
        </div>

        <h1><?php echo esc_html( $title ); ?></h1>

        <?php if ( $description ) : ?>
            <div class="nm-archive-header__description">
                <?php echo wp_kses_post( $description ); ?>
            </div>
        <?php endif; ?>
    </div>
</header>
