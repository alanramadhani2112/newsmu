<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args       = isset( $args ) && is_array( $args ) ? $args : array();
$title      = isset( $args['title'] ) ? (string) $args['title'] : '';
$eyebrow    = isset( $args['eyebrow'] ) ? (string) $args['eyebrow'] : '';
$url        = isset( $args['url'] ) ? (string) $args['url'] : '';
$link_label = isset( $args['link_label'] ) ? (string) $args['link_label'] : '';
$icon       = isset( $args['icon'] ) ? sanitize_key( $args['icon'] ) : 'arrow-right';
$class      = isset( $args['class'] ) ? sanitize_html_class( $args['class'] ) : '';
$level      = isset( $args['level'] ) ? strtolower( (string) $args['level'] ) : 'h2';

if ( ! in_array( $level, array( 'h2', 'h3', 'h4' ), true ) ) {
    $level = 'h2';
}

if ( '' === $title ) {
    return;
}
?>
<div class="nm-section-heading<?php echo $class ? ' ' . esc_attr( $class ) : ''; ?>">
    <div class="nm-section-heading__text">
        <?php if ( $eyebrow ) : ?>
            <span class="nm-section-heading__eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
        <?php endif; ?>

        <<?php echo esc_html( $level ); ?>><?php echo esc_html( $title ); ?></<?php echo esc_html( $level ); ?>>
    </div>

    <?php if ( $url && $link_label ) : ?>
        <a class="nm-section-heading__link" href="<?php echo esc_url( $url ); ?>">
            <?php echo esc_html( $link_label ); ?>
            <?php echo NewsMuV2\Support\Icons::svg( $icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </a>
    <?php endif; ?>
</div>
