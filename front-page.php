<?php
/**
 * Front page template.
 */

$app     = NewsMuV2\Kernel::boot();
$mode    = $app->option( 'homepage.mode', 'modules' );
$queries = new NewsMuV2\Query\PostQueryService();

get_header();
?>
<main id="primary" class="nm-page nm-page--front">
    <?php if ( 'builder' === $mode ) : ?>
        <div class="nm-container">
            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                    <article <?php post_class( 'nm-content' ); ?>>
                        <h1><?php the_title(); ?></h1>
                        <?php the_content(); ?>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <?php get_template_part( 'template-parts/modules/home-foundation' ); ?>
            <?php endif; ?>
        </div>
    <?php elseif ( 'latest' === $mode ) : ?>
        <div class="nm-container nm-grid">
            <section class="nm-post-list">
                <?php
                $latest_query = $queries->latest( get_option( 'posts_per_page' ) );
                ?>

                <?php if ( $latest_query->have_posts() ) : ?>
                    <?php while ( $latest_query->have_posts() ) : $latest_query->the_post(); ?>
                        <?php
                        get_template_part( 'template-parts/posts/card', get_post_type(), array(
                            'variant'    => 'list',
                            'image_size' => 'newsmu-v2-thumb',
                        ) );
                        ?>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <?php get_template_part( 'template-parts/posts/none' ); ?>
                <?php endif; ?>
            </section>

            <?php get_sidebar(); ?>
        </div>
    <?php else : ?>
        <?php get_template_part( 'template-parts/modules/home-editorial' ); ?>
    <?php endif; ?>
</main>
<?php
get_footer();
