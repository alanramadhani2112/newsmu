<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args  = isset( $args ) && is_array( $args ) ? $args : array();
$query = isset( $args['query'] ) ? $args['query'] : null;
$title = isset( $args['title'] ) ? (string) $args['title'] : __( 'Populer', 'newsmu-v2' );
$class = isset( $args['class'] ) ? sanitize_html_class( $args['class'] ) : '';

if ( ! $query instanceof WP_Query || ! $query->have_posts() ) {
    return;
}
?>
<aside class="nm-ranking<?php echo $class ? ' ' . esc_attr( $class ) : ''; ?>" aria-label="<?php echo esc_attr( $title ); ?>">
    <div class="nm-ranking__heading">
        <span><?php echo esc_html( $title ); ?></span>
    </div>

    <ol class="nm-ranking__list">
        <?php while ( $query->have_posts() ) : $query->the_post(); ?>
            <li class="nm-ranking__item">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
            </li>
        <?php endwhile; ?>
    </ol>
</aside>
<?php wp_reset_postdata(); ?>
