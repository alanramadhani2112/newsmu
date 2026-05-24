<?php
/**
 * Page template.
 */

get_header();
?>
<main id="primary" class="nm-page">
    <div class="nm-container nm-page-shell">
        <?php while ( have_posts() ) : the_post(); ?>
            <?php
            get_template_part( 'template-parts/components/page-header', null, array(
                'title'       => get_the_title(),
                'eyebrow'     => __( 'Halaman', 'newsmu-v2' ),
                'description' => has_excerpt() ? get_the_excerpt() : '',
            ) );
            ?>

            <article <?php post_class( 'nm-content nm-page-content' ); ?>>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <?php $page_links = wp_link_pages( array( 'echo' => false ) ); ?>
                <?php if ( $page_links ) : ?>
                    <div class="nm-page-content__links">
                        <?php echo $page_links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </div>
                <?php endif; ?>
            </article>

            <?php if ( comments_open() || get_comments_number() ) : ?>
                <?php comments_template(); ?>
            <?php endif; ?>
        <?php endwhile; ?>
    </div>
</main>
<?php
get_footer();
