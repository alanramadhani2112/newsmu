<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$previous_post = get_previous_post();
$next_post     = get_next_post();

if ( ! $previous_post && ! $next_post ) {
    return;
}

$items = array(
    'previous' => array(
        'post'  => $previous_post,
        'label' => __( 'Artikel Sebelumnya', 'newsmu-v2' ),
        'icon'  => 'arrow-left',
    ),
    'next' => array(
        'post'  => $next_post,
        'label' => __( 'Artikel Berikutnya', 'newsmu-v2' ),
        'icon'  => 'arrow-right',
    ),
);
?>
<nav class="nm-post-navigation" aria-label="<?php esc_attr_e( 'Post navigation', 'newsmu-v2' ); ?>">
    <?php foreach ( $items as $direction => $item ) : ?>
        <?php if ( ! $item['post'] ) : ?>
            <span class="nm-post-navigation__item nm-post-navigation__item--empty" aria-hidden="true"></span>
            <?php continue; ?>
        <?php endif; ?>

        <a class="nm-post-navigation__item nm-post-navigation__item--<?php echo esc_attr( $direction ); ?>" href="<?php echo esc_url( get_permalink( $item['post'] ) ); ?>">
            <span class="nm-post-navigation__label">
                <?php if ( 'previous' === $direction ) : ?>
                    <?php echo NewsMuV2\Support\Icons::svg( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <?php endif; ?>
                <?php echo esc_html( $item['label'] ); ?>
                <?php if ( 'next' === $direction ) : ?>
                    <?php echo NewsMuV2\Support\Icons::svg( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <?php endif; ?>
            </span>
            <span class="nm-post-navigation__title"><?php echo esc_html( get_the_title( $item['post'] ) ); ?></span>
            <time class="nm-post-navigation__date" datetime="<?php echo esc_attr( get_the_date( 'c', $item['post'] ) ); ?>">
                <?php echo esc_html( get_the_date( '', $item['post'] ) ); ?>
            </time>
        </a>
    <?php endforeach; ?>
</nav>
