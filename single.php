<?php
/**
 * Single post template.
 */

$app           = NewsMuV2\Kernel::boot();
$single_layout = sanitize_html_class( $app->option( 'single.layout', 'right-sidebar' ) );
$show_sidebar  = 'full-width' !== $single_layout;

get_header();
?>
<main id="primary" class="nm-page">
    <div class="nm-container nm-grid nm-grid--single nm-grid--<?php echo esc_attr( $single_layout ); ?>">
        <?php if ( $show_sidebar && 'left-sidebar' === $single_layout ) : ?>
            <?php get_sidebar(); ?>
        <?php endif; ?>

        <section class="nm-single">
            <?php while ( have_posts() ) : the_post(); ?>
                <?php get_template_part( 'template-parts/single/article' ); ?>
                <?php if ( comments_open() || get_comments_number() ) : ?>
                    <?php comments_template(); ?>
                <?php endif; ?>
            <?php endwhile; ?>
        </section>

        <?php if ( $show_sidebar && 'left-sidebar' !== $single_layout ) : ?>
            <?php get_sidebar(); ?>
        <?php endif; ?>
    </div>
</main>
<?php
get_footer();
