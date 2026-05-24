<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$app             = NewsMuV2\Kernel::boot();
$columns         = (int) $app->option( 'footer.columns', 3 );
$show_newsletter = (bool) $app->option( 'footer.show_newsletter', true );
$copyright       = $app->option( 'footer.copyright_text', 'Persyarikatan Muhammadiyah' );
$show_footer_logo  = (bool) $app->option( 'identity.show_footer_logo', true );
$show_muhammadiyah_logo = (bool) $app->option( 'identity.show_muhammadiyah_logo', true );
$muhammadiyah_logo_url = $app->option( 'identity.muhammadiyah_logo_url', NEWSMU_V2_URI . '/assets/images/brand/logo-muhammadiyah-horizontal.png' );
$muhammadiyah_url = $app->option( 'identity.muhammadiyah_url', 'https://muhammadiyah.or.id/' );
$footer_description = $app->option( 'identity.footer_description', '' );
$footer_description = $footer_description ? $footer_description : get_bloginfo( 'description', 'display' );
$footer_social      = NewsMuV2\Support\TemplateTags::socialLinks( 'footer' );
$logo_id            = absint( get_theme_mod( 'custom_logo' ) );
$has_newsletter_widget = is_active_sidebar( 'newsmu-footer-newsletter' );
$has_newsletter_shortcode = shortcode_exists( 'newsmu_newsletter' );

if ( ! in_array( $columns, array( 2, 3, 4 ), true ) ) {
    $columns = 3;
}
?>
<footer class="nm-footer nm-footer--columns-<?php echo esc_attr( (string) $columns ); ?>" role="contentinfo">
    <?php echo NewsMuV2\Support\TemplateTags::adSlot( 'footer_leaderboard', array( 'class' => 'nm-ad-slot--footer' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <?php if ( $show_newsletter && ( $has_newsletter_widget || $has_newsletter_shortcode ) ) : ?>
        <div class="nm-footer-newsletter">
            <div class="nm-container">
                <?php if ( $has_newsletter_widget ) : ?>
                    <?php dynamic_sidebar( 'newsmu-footer-newsletter' ); ?>
                <?php else : ?>
                    <?php echo do_shortcode( '[newsmu_newsletter source="footer" variant="footer"]' ); ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="nm-container">
        <div class="nm-footer__columns">
            <?php for ( $index = 1; $index <= $columns; $index++ ) : ?>
                <div class="nm-footer__column nm-footer__column--<?php echo esc_attr( (string) $index ); ?>">
                    <?php if ( is_active_sidebar( 'newsmu-footer-' . $index ) ) : ?>
                        <?php dynamic_sidebar( 'newsmu-footer-' . $index ); ?>
                    <?php elseif ( 1 === $index ) : ?>
                        <span class="nm-footer__column-title"><?php esc_html_e( 'Tentang', 'newsmu-v2' ); ?></span>

                        <?php if ( $show_muhammadiyah_logo && $muhammadiyah_logo_url ) : ?>
                            <a class="nm-affiliation-logo nm-affiliation-logo--footer" href="<?php echo esc_url( $muhammadiyah_url ); ?>" aria-label="<?php esc_attr_e( 'Muhammadiyah official website', 'newsmu-v2' ); ?>">
                                <img class="nm-affiliation-logo__image" src="<?php echo esc_url( $muhammadiyah_logo_url ); ?>" alt="<?php esc_attr_e( 'Muhammadiyah', 'newsmu-v2' ); ?>" loading="lazy" decoding="async">
                            </a>
                        <?php endif; ?>

                        <?php if ( $show_footer_logo && $logo_id ) : ?>
                            <a class="nm-footer__brand nm-footer__brand--logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                                <?php echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'custom-logo', 'alt' => get_bloginfo( 'name' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            </a>
                        <?php else : ?>
                            <a class="nm-footer__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
                        <?php endif; ?>

                        <?php if ( $footer_description ) : ?>
                            <div class="nm-footer__description"><?php echo esc_html( $footer_description ); ?></div>
                        <?php endif; ?>

                        <?php echo $footer_social; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <?php elseif ( 2 === $index ) : ?>
                        <span class="nm-footer__column-title"><?php esc_html_e( 'Navigasi', 'newsmu-v2' ); ?></span>

                        <?php if ( has_nav_menu( 'footer' ) ) : ?>
                            <nav class="nm-footer-menu" aria-label="<?php esc_attr_e( 'Footer menu', 'newsmu-v2' ); ?>">
                                <?php
                                wp_nav_menu( array(
                                    'theme_location' => 'footer',
                                    'container'      => false,
                                    'fallback_cb'    => false,
                                    'depth'          => 1,
                                    'menu_class'     => 'nm-footer-menu__list',
                                ) );
                                ?>
                            </nav>
                        <?php else : ?>
                            <ul class="nm-footer-menu__list">
                                <?php
                                wp_list_pages( array(
                                    'title_li'    => '',
                                    'depth'       => 1,
                                    'sort_column' => 'menu_order,post_title',
                                ) );
                                ?>
                            </ul>
                        <?php endif; ?>
                    <?php elseif ( 3 === $index ) : ?>
                        <span class="nm-footer__column-title"><?php esc_html_e( 'Kategori', 'newsmu-v2' ); ?></span>
                        <ul class="nm-footer-category-list">
                            <?php
                            $footer_categories = get_categories( array(
                                'number'     => 6,
                                'hide_empty' => true,
                                'orderby'    => 'count',
                                'order'      => 'DESC',
                                'parent'     => 0,
                            ) );
                            ?>
                            <?php foreach ( $footer_categories as $footer_category ) : ?>
                                <?php $footer_category_url = get_category_link( $footer_category ); ?>
                                <?php if ( is_wp_error( $footer_category_url ) ) : ?>
                                    <?php continue; ?>
                                <?php endif; ?>
                                <li>
                                    <a href="<?php echo esc_url( $footer_category_url ); ?>"<?php echo NewsMuV2\Support\TemplateTags::termStyleAttribute( $footer_category ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                                        <?php echo esc_html( NewsMuV2\Support\TemplateTags::termShortLabel( $footer_category ) ); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php elseif ( 4 === $index ) : ?>
                        <?php
                        $query_service = new NewsMuV2\Query\PostQueryService();
                        $footer_query  = $query_service->latest( 4 );
                        ?>

                        <?php if ( $footer_query->have_posts() ) : ?>
                            <span class="nm-footer__column-title"><?php esc_html_e( 'Terbaru', 'newsmu-v2' ); ?></span>
                            <ul class="nm-footer-latest">
                                <?php while ( $footer_query->have_posts() ) : $footer_query->the_post(); ?>
                                    <li>
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                            <?php wp_reset_postdata(); ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endfor; ?>
        </div>

        <div class="nm-footer__bottom">
            <div class="nm-footer__legal">
                <span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( $copyright ); ?></span>
                <span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
            </div>
        </div>
    </div>
</footer>
