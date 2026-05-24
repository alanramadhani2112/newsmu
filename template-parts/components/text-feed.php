<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args       = isset( $args ) && is_array( $args ) ? $args : array();
$query      = isset( $args['query'] ) ? $args['query'] : null;
$title      = isset( $args['title'] ) ? (string) $args['title'] : __( 'Flash News', 'newsmu-v2' );
$url        = isset( $args['url'] ) ? (string) $args['url'] : '';
$link_label = isset( $args['link_label'] ) ? (string) $args['link_label'] : __( 'Lebih Banyak', 'newsmu-v2' );
$class      = isset( $args['class'] ) ? sanitize_html_class( $args['class'] ) : '';

if ( ! $query instanceof WP_Query || ! $query->have_posts() ) {
    return;
}
?>
<section class="nm-container nm-text-feed<?php echo $class ? ' ' . esc_attr( $class ) : ''; ?>" aria-label="<?php echo esc_attr( $title ); ?>">
    <?php
    get_template_part( 'template-parts/components/section-heading', null, array(
        'title'      => $title,
        'url'        => $url,
        'link_label' => $url ? $link_label : '',
        'level'      => 'h2',
        'class'      => 'nm-section-heading--compact',
    ) );
    ?>

    <div class="nm-text-feed__grid">
        <?php while ( $query->have_posts() ) : $query->the_post(); ?>
            <article <?php post_class( 'nm-text-feed__item' ); ?>>
                <div class="nm-text-feed__meta">
                    <?php echo NewsMuV2\Support\TemplateTags::primaryCategoryLink(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                </div>
                <h3 class="nm-text-feed__title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h3>
            </article>
        <?php endwhile; ?>
    </div>
</section>
<?php wp_reset_postdata(); ?>
