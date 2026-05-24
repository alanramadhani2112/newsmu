<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args       = isset( $args ) && is_array( $args ) ? $args : array();
$query      = isset( $args['query'] ) ? $args['query'] : null;
$title      = isset( $args['title'] ) ? (string) $args['title'] : __( 'Pilihan Editor', 'newsmu-v2' );
$url        = isset( $args['url'] ) ? (string) $args['url'] : '';
$link_label = isset( $args['link_label'] ) ? (string) $args['link_label'] : __( 'Lihat Semua', 'newsmu-v2' );
$class      = isset( $args['class'] ) ? sanitize_html_class( $args['class'] ) : '';

if ( ! $query instanceof WP_Query || ! $query->have_posts() ) {
    return;
}
?>
<section class="nm-container nm-editor-picks<?php echo $class ? ' ' . esc_attr( $class ) : ''; ?>" aria-label="<?php echo esc_attr( $title ); ?>">
    <?php
    get_template_part( 'template-parts/components/section-heading', null, array(
        'title'      => $title,
        'url'        => $url,
        'link_label' => $url ? $link_label : '',
        'level'      => 'h2',
        'class'      => 'nm-section-heading--compact',
    ) );
    ?>

    <div class="nm-editor-picks__grid">
        <?php while ( $query->have_posts() ) : $query->the_post(); ?>
            <?php
            get_template_part( 'template-parts/posts/card', get_post_type(), array(
                'variant'      => 'compact',
                'image_size'   => 'newsmu-v2-thumb',
                'heading_tag'  => 'h3',
                'show_excerpt' => false,
            ) );
            ?>
        <?php endwhile; ?>
    </div>
</section>
<?php wp_reset_postdata(); ?>
