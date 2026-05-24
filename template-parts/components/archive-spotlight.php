<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args       = isset( $args ) && is_array( $args ) ? $args : array();
$posts      = isset( $args['posts'] ) && is_array( $args['posts'] ) ? array_values( $args['posts'] ) : array();
$title      = isset( $args['title'] ) ? sanitize_text_field( $args['title'] ) : __( 'Sorotan Kanal', 'newsmu-v2' );
$eyebrow    = isset( $args['eyebrow'] ) ? sanitize_text_field( $args['eyebrow'] ) : __( 'Pilihan', 'newsmu-v2' );
$lead_post  = ! empty( $posts ) && $posts[0] instanceof WP_Post ? $posts[0] : null;
$side_posts = array_slice( $posts, 1 );

if ( ! $lead_post ) {
    return;
}
?>
<section class="nm-archive-spotlight" aria-label="<?php echo esc_attr( $title ); ?>">
    <?php
    get_template_part( 'template-parts/components/section-heading', null, array(
        'title'   => $title,
        'eyebrow' => $eyebrow,
        'level'   => 'h2',
        'class'   => 'nm-section-heading--compact nm-archive-spotlight__heading',
    ) );
    ?>

    <div class="nm-archive-spotlight__grid">
        <div class="nm-archive-spotlight__lead">
            <?php
            global $post;
            $post = $lead_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
            setup_postdata( $post );
            get_template_part( 'template-parts/posts/card', get_post_type(), array(
                'variant'       => 'hero',
                'image_size'    => 'newsmu-v2-hero',
                'heading_tag'   => 'h3',
                'excerpt_words' => 24,
                'class'         => 'nm-card--archive-spotlight-lead',
            ) );
            ?>
        </div>

        <?php if ( ! empty( $side_posts ) ) : ?>
            <div class="nm-archive-spotlight__side">
                <?php foreach ( $side_posts as $side_post ) : ?>
                    <?php
                    if ( ! $side_post instanceof WP_Post ) {
                        continue;
                    }

                    $post = $side_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
                    setup_postdata( $post );
                    get_template_part( 'template-parts/posts/card', get_post_type(), array(
                        'variant'      => 'compact',
                        'image_size'   => 'newsmu-v2-thumb',
                        'heading_tag'  => 'h3',
                        'show_excerpt' => false,
                        'class'        => 'nm-card--archive-spotlight-item',
                    ) );
                    ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php wp_reset_postdata(); ?>
