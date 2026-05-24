<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args          = isset( $args ) && is_array( $args ) ? $args : array();
$variant       = isset( $args['variant'] ) ? sanitize_html_class( $args['variant'] ) : 'default';
$image_size    = isset( $args['image_size'] ) ? sanitize_key( $args['image_size'] ) : 'newsmu-v2-card';
$show_meta     = isset( $args['show_meta'] ) ? (bool) $args['show_meta'] : true;
$show_excerpt  = isset( $args['show_excerpt'] ) ? (bool) $args['show_excerpt'] : ( 'compact' !== $variant );
$heading_tag   = isset( $args['heading_tag'] ) ? tag_escape( $args['heading_tag'] ) : ( 'hero' === $variant ? 'h1' : 'h2' );
$excerpt_words = isset( $args['excerpt_words'] ) ? absint( $args['excerpt_words'] ) : ( 'hero' === $variant ? 28 : 20 );
$loading       = isset( $args['loading'] ) ? sanitize_key( $args['loading'] ) : ( 'hero' === $variant ? 'eager' : 'lazy' );
$fetchpriority = isset( $args['fetchpriority'] ) ? sanitize_key( $args['fetchpriority'] ) : ( 'hero' === $variant ? 'high' : '' );
$card_classes  = 'nm-card nm-card--' . $variant;
$image_attrs   = array( 'loading' => in_array( $loading, array( 'eager', 'lazy' ), true ) ? $loading : 'lazy' );
$has_thumbnail = has_post_thumbnail();

if ( ! empty( $args['class'] ) ) {
    $extra_classes = array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', (string) $args['class'] ) ) );

    if ( ! empty( $extra_classes ) ) {
        $card_classes .= ' ' . implode( ' ', $extra_classes );
    }
}

if ( $fetchpriority && in_array( $fetchpriority, array( 'high', 'low', 'auto' ), true ) ) {
    $image_attrs['fetchpriority'] = $fetchpriority;
}

if ( ! $has_thumbnail ) {
    $card_classes .= ' nm-card--fallback-media';
}

$thumbnail = NewsMuV2\Support\TemplateTags::postThumbnail( get_the_ID(), $image_size, $image_attrs );
?>
<article <?php post_class( $card_classes ); ?>>
    <?php if ( $thumbnail ) : ?>
        <a class="nm-card__media" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
            <?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </a>
    <?php endif; ?>
    <div class="nm-card__body">
        <?php echo NewsMuV2\Support\TemplateTags::primaryCategoryLink(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

        <<?php echo esc_html( $heading_tag ); ?> class="nm-card__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </<?php echo esc_html( $heading_tag ); ?>>

        <?php if ( $show_meta ) : ?>
            <div class="nm-meta">
                <time class="nm-meta__item" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                    <?php echo NewsMuV2\Support\Icons::svg( 'calendar-days' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <?php echo esc_html( get_the_date() ); ?>
                </time>
                <span class="nm-meta__item">
                    <?php echo NewsMuV2\Support\Icons::svg( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <?php echo esc_html( get_the_author() ); ?>
                </span>
            </div>
        <?php endif; ?>

        <?php if ( $show_excerpt ) : ?>
            <p class="nm-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), $excerpt_words ) ); ?></p>
        <?php endif; ?>
    </div>
</article>
