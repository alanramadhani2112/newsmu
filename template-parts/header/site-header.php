<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$app           = NewsMuV2\Kernel::boot();
$layout        = sanitize_html_class( $app->option( 'header.layout', 'times' ) );
$show_topbar   = (bool) $app->option( 'header.show_topbar', true );
$show_date     = (bool) $app->option( 'header.show_date', true );
$is_sticky     = (bool) $app->option( 'header.sticky', true );
$show_search   = (bool) $app->option( 'header.show_search', true );
$mobile_drawer = (bool) $app->option( 'header.mobile_drawer', true );
$show_tagline  = (bool) $app->option( 'identity.show_tagline', true );
$show_login    = (bool) $app->option( 'header.login_enabled', true );
$show_subscribe = (bool) $app->option( 'header.subscribe_enabled', true );
$show_muhammadiyah_logo = (bool) $app->option( 'identity.show_muhammadiyah_logo', true );
$fallback_nav_count = min( 12, max( 3, absint( $app->option( 'homepage.fallback_nav_count', 7 ) ) ) );
$has_topbar    = has_nav_menu( 'topbar' );
$mobile_menu   = has_nav_menu( 'mobile' ) ? 'mobile' : 'primary';
$logo_id       = absint( get_theme_mod( 'custom_logo' ) );
$tagline       = get_bloginfo( 'description', 'display' );
$muhammadiyah_logo_url = $app->option( 'identity.muhammadiyah_logo_url', NEWSMU_V2_URI . '/assets/images/brand/logo-muhammadiyah-horizontal.png' );
$muhammadiyah_url = $app->option( 'identity.muhammadiyah_url', 'https://muhammadiyah.or.id/' );
$social_header = NewsMuV2\Support\TemplateTags::socialLinks( 'header' );
$social_drawer = NewsMuV2\Support\TemplateTags::socialLinks( 'drawer' );
$lang_header   = NewsMuV2\Support\TemplateTags::languageSwitcher( 'header' );
$lang_drawer   = NewsMuV2\Support\TemplateTags::languageSwitcher( 'drawer' );
$login_label   = $app->option( 'header.login_label', '' );
$login_url     = $app->option( 'header.login_url', '' );
$subscribe_label = $app->option( 'header.subscribe_label', __( 'Berlangganan', 'newsmu-v2' ) );
$subscribe_url = $app->option( 'header.subscribe_url', '' );
$subscribe_email = sanitize_email( $app->option( 'header.subscribe_email', get_option( 'admin_email' ) ) );
$has_subscribe_modal = shortcode_exists( 'newsmu_newsletter' );

if ( ! $login_label || 'Login' === $login_label ) {
    $login_label = __( 'Masuk WargaMu', 'newsmu-v2' );
}

$login_label = apply_filters( 'newsmu_v2_muhammadiyah_sso_label', $login_label );
$login_url   = apply_filters(
    'newsmu_v2_muhammadiyah_sso_url',
    $login_url ? $login_url : wp_login_url( home_url( '/' ) ),
    home_url( '/' )
);

if ( ! $subscribe_url && $subscribe_email ) {
    $subscribe_url = 'mailto:' . $subscribe_email . '?subject=' . rawurlencode( sprintf( __( 'Berlangganan %s', 'newsmu-v2' ), get_bloginfo( 'name' ) ) );
}

$fallback_categories = get_categories( array(
    'number'     => $fallback_nav_count,
    'hide_empty' => true,
    'orderby'    => 'count',
    'order'      => 'DESC',
) );

$fallback_primary_items = array(
    array(
        'label'   => __( 'Beranda', 'newsmu-v2' ),
        'url'     => home_url( '/' ),
        'classes' => array_filter( array(
            'menu-item',
            'menu-item-home',
            ( is_front_page() || is_home() ) ? 'current-menu-item' : '',
        ) ),
        'current' => is_front_page() || is_home(),
    ),
);

foreach ( $fallback_categories as $fallback_category ) {
    $is_current = is_category( $fallback_category->term_id );

    $fallback_primary_items[] = array(
        'label'   => NewsMuV2\Support\TemplateTags::termShortLabel( $fallback_category ),
        'url'     => get_category_link( $fallback_category ),
        'term'    => $fallback_category,
        'classes' => array_filter( array(
            'cat-item',
            'cat-item-' . $fallback_category->term_id,
            $is_current ? 'current-cat' : '',
        ) ),
        'current' => $is_current,
    );
}

$topbar_fallback_items = array(
    array(
        'label'   => __( 'Beranda', 'newsmu-v2' ),
        'url'     => home_url( '/' ),
        'current' => is_front_page() || is_home(),
    ),
    array(
        'label'   => __( 'Tentang', 'newsmu-v2' ),
        'url'     => home_url( '/tentang-kami/' ),
        'current' => is_page( array( 'tentang', 'tentang-kami' ) ),
    ),
    array(
        'label'   => __( 'Redaksi', 'newsmu-v2' ),
        'url'     => home_url( '/redaksi/' ),
        'current' => is_page( 'redaksi' ),
    ),
    array(
        'label'   => __( 'Kontak', 'newsmu-v2' ),
        'url'     => home_url( '/kontak/' ),
        'current' => is_page( 'kontak' ),
    ),
    array(
        'label'   => __( 'RSS', 'newsmu-v2' ),
        'url'     => get_feed_link(),
        'current' => false,
    ),
);

$has_topbar_content = $show_date || $has_topbar || $social_header || $lang_header || ! empty( $topbar_fallback_items );

$header_classes = array(
    'nm-site-header',
    'nm-site-header--layout-' . $layout,
);

if ( $is_sticky ) {
    $header_classes[] = 'nm-site-header--sticky';
}

if ( $mobile_drawer ) {
    $header_classes[] = 'nm-site-header--drawer-enabled';
}
?>
<header class="<?php echo esc_attr( implode( ' ', $header_classes ) ); ?>" role="banner">
    <?php if ( $show_topbar && $has_topbar_content ) : ?>
        <div class="nm-topbar">
            <div class="nm-container nm-topbar__inner">
                <?php if ( $show_date ) : ?>
                    <time class="nm-topbar__date" datetime="<?php echo esc_attr( wp_date( DATE_W3C ) ); ?>">
                        <?php echo esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) ); ?>
                    </time>
                <?php endif; ?>

                <div class="nm-topbar__tools">
                    <?php if ( $has_topbar ) : ?>
                        <nav class="nm-topbar-menu" aria-label="<?php esc_attr_e( 'Topbar menu', 'newsmu-v2' ); ?>">
                            <?php
                            wp_nav_menu( array(
                                'theme_location' => 'topbar',
                                'container'      => false,
                                'fallback_cb'    => false,
                                'depth'          => 1,
                                'menu_class'     => 'nm-topbar-menu__list',
                                'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                            ) );
                            ?>
                        </nav>
                    <?php else : ?>
                        <nav class="nm-topbar-menu nm-topbar-menu--fallback" aria-label="<?php esc_attr_e( 'Topbar menu', 'newsmu-v2' ); ?>">
                            <ul class="nm-topbar-menu__list">
                                <?php foreach ( $topbar_fallback_items as $topbar_item ) : ?>
                                    <li class="<?php echo esc_attr( implode( ' ', array_filter( array( 'menu-item', $topbar_item['current'] ? 'current-menu-item' : '' ) ) ) ); ?>">
                                        <a href="<?php echo esc_url( $topbar_item['url'] ); ?>"<?php echo $topbar_item['current'] ? ' aria-current="page"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                                            <?php echo esc_html( $topbar_item['label'] ); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>

                    <?php echo $social_header; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <?php echo $lang_header; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="nm-masthead">
        <div class="nm-container nm-masthead__inner">
            <div class="nm-masthead__identity">
                <?php if ( $mobile_drawer ) : ?>
                    <button class="nm-icon-button nm-menu-toggle" type="button" data-nm-toggle="nm-mobile-drawer" aria-controls="nm-mobile-drawer" aria-expanded="false">
                        <?php echo NewsMuV2\Support\Icons::svg( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        <span class="screen-reader-text"><?php esc_html_e( 'Toggle menu', 'newsmu-v2' ); ?></span>
                    </button>
                <?php endif; ?>

                <?php if ( $show_muhammadiyah_logo && $muhammadiyah_logo_url ) : ?>
                    <a class="nm-affiliation-logo nm-affiliation-logo--header" href="<?php echo esc_url( $muhammadiyah_url ); ?>" aria-label="<?php esc_attr_e( 'Muhammadiyah official website', 'newsmu-v2' ); ?>">
                        <img class="nm-affiliation-logo__image" src="<?php echo esc_url( $muhammadiyah_logo_url ); ?>" alt="<?php esc_attr_e( 'Muhammadiyah', 'newsmu-v2' ); ?>" loading="eager" decoding="async">
                    </a>
                <?php endif; ?>
            </div>

            <a class="nm-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                <?php if ( $logo_id ) : ?>
                    <?php echo wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'custom-logo', 'alt' => get_bloginfo( 'name' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <?php else : ?>
                    <span class="nm-brand__title"><?php bloginfo( 'name' ); ?></span>
                <?php endif; ?>

                <?php if ( $show_tagline && $tagline ) : ?>
                    <span class="nm-brand__tagline"><?php echo esc_html( $tagline ); ?></span>
                <?php endif; ?>
            </a>

            <div class="nm-masthead__actions">
                <?php if ( $show_login && $login_url ) : ?>
                    <a class="nm-header-action nm-header-action--login nm-header-action--sso" href="<?php echo esc_url( $login_url ); ?>">
                        <?php echo NewsMuV2\Support\Icons::svg( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        <span><?php echo esc_html( $login_label ); ?></span>
                    </a>
                <?php endif; ?>

                <?php if ( $show_subscribe && ( $has_subscribe_modal || $subscribe_url ) ) : ?>
                    <?php if ( $has_subscribe_modal ) : ?>
                        <button class="nm-header-action nm-header-action--subscribe" type="button" data-nm-toggle="nm-subscribe-modal" aria-controls="nm-subscribe-modal" aria-expanded="false">
                            <?php echo NewsMuV2\Support\Icons::svg( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <span><?php echo esc_html( $subscribe_label ); ?></span>
                        </button>
                    <?php else : ?>
                        <a class="nm-header-action nm-header-action--subscribe" href="<?php echo esc_url( $subscribe_url ); ?>">
                            <?php echo NewsMuV2\Support\Icons::svg( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <span><?php echo esc_html( $subscribe_label ); ?></span>
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="nm-menu-bar">
        <div class="nm-container nm-menu-bar__inner">
            <?php if ( $mobile_drawer ) : ?>
                <button class="nm-menu-bar__drawer-toggle" type="button" data-nm-toggle="nm-mobile-drawer" aria-controls="nm-mobile-drawer" aria-expanded="false">
                    <?php echo NewsMuV2\Support\Icons::svg( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span><?php esc_html_e( 'Menu', 'newsmu-v2' ); ?></span>
                </button>
            <?php endif; ?>

            <span class="nm-menu-bar__label">
                <?php echo NewsMuV2\Support\Icons::svg( 'newspaper' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <?php esc_html_e( 'Kanal', 'newsmu-v2' ); ?>
            </span>

            <nav class="nm-nav nm-nav--primary" aria-label="<?php esc_attr_e( 'Primary menu', 'newsmu-v2' ); ?>">
                <?php if ( has_nav_menu( 'primary' ) ) : ?>
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'fallback_cb'    => false,
                        'depth'          => 2,
                        'menu_class'     => 'nm-primary-menu',
                        'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                    ) );
                    ?>
                <?php else : ?>
                    <ul class="nm-primary-menu nm-primary-menu--fallback">
                        <?php foreach ( $fallback_primary_items as $primary_item ) : ?>
                            <?php $primary_term = isset( $primary_item['term'] ) && $primary_item['term'] instanceof WP_Term ? $primary_item['term'] : null; ?>
                            <li class="<?php echo esc_attr( implode( ' ', $primary_item['classes'] ) ); ?>">
                                <a href="<?php echo esc_url( $primary_item['url'] ); ?>"<?php echo $primary_term ? NewsMuV2\Support\TemplateTags::termStyleAttribute( $primary_term ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $primary_item['current'] ? ' aria-current="page"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                                    <?php echo esc_html( $primary_item['label'] ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </nav>

            <?php if ( $show_search ) : ?>
                <button class="nm-menu-bar__search" type="button" data-nm-toggle="nm-header-search" aria-controls="nm-header-search" aria-expanded="false">
                    <?php echo NewsMuV2\Support\Icons::svg( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span><?php esc_html_e( 'Cari', 'newsmu-v2' ); ?></span>
                </button>
            <?php endif; ?>
        </div>
    </div>

    <?php echo NewsMuV2\Support\TemplateTags::adSlot( 'header_leaderboard', array( 'class' => 'nm-ad-slot--header' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

    <?php if ( $show_search ) : ?>
        <div id="nm-header-search" class="nm-header-search" hidden>
            <div class="nm-container">
                <div class="nm-header-search__panel">
                    <div class="nm-header-search__heading">
                        <span><?php esc_html_e( 'Pencarian', 'newsmu-v2' ); ?></span>
                        <strong><?php esc_html_e( 'Cari berita, tokoh, kanal, atau agenda Muhammadiyah', 'newsmu-v2' ); ?></strong>
                    </div>
                    <?php get_search_form(); ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ( $show_subscribe && $has_subscribe_modal ) : ?>
        <div id="nm-subscribe-modal" class="nm-subscribe-modal" hidden>
            <button class="nm-subscribe-modal__backdrop" type="button" data-nm-close="nm-subscribe-modal" tabindex="-1" aria-label="<?php esc_attr_e( 'Tutup berlangganan', 'newsmu-v2' ); ?>"></button>
            <div class="nm-subscribe-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="newsmu-newsletter-modal-title" aria-describedby="newsmu-newsletter-modal-description">
                <button class="nm-icon-button nm-subscribe-modal__close" type="button" data-nm-close="nm-subscribe-modal">
                    <?php echo NewsMuV2\Support\Icons::svg( 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span class="screen-reader-text"><?php esc_html_e( 'Tutup berlangganan', 'newsmu-v2' ); ?></span>
                </button>
                <?php
                echo do_shortcode(
                    '[newsmu_newsletter source="header_modal" variant="modal" show_name="false" title="' .
                    esc_attr__( 'Ikuti Kabar Muhammadiyah', 'newsmu-v2' ) .
                    '" description="' .
                    esc_attr__( 'Dapatkan ringkasan berita pilihan langsung di email Anda.', 'newsmu-v2' ) .
                    '"]'
                );
                ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ( $mobile_drawer ) : ?>
        <div id="nm-mobile-drawer" class="nm-mobile-drawer" hidden>
            <div class="nm-container">
                <div class="nm-mobile-drawer__panel">
                    <div class="nm-mobile-drawer__head">
                        <span class="nm-mobile-drawer__title"><?php esc_html_e( 'Menu', 'newsmu-v2' ); ?></span>
                        <button class="nm-icon-button nm-drawer-close" type="button" data-nm-close="nm-mobile-drawer">
                            <?php echo NewsMuV2\Support\Icons::svg( 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'newsmu-v2' ); ?></span>
                        </button>
                    </div>

                    <?php if ( $show_search ) : ?>
                        <div class="nm-mobile-drawer__section nm-mobile-drawer__search">
                            <span class="nm-mobile-drawer__section-title">
                                <?php echo NewsMuV2\Support\Icons::svg( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                <?php esc_html_e( 'Cari Berita', 'newsmu-v2' ); ?>
                            </span>
                            <?php get_search_form(); ?>
                        </div>
                    <?php endif; ?>

                    <div class="nm-mobile-drawer__section">
                        <span class="nm-mobile-drawer__section-title">
                            <?php echo NewsMuV2\Support\Icons::svg( 'newspaper' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <?php esc_html_e( 'Kanal Berita', 'newsmu-v2' ); ?>
                        </span>

                        <nav class="nm-mobile-nav" aria-label="<?php esc_attr_e( 'Mobile menu', 'newsmu-v2' ); ?>">
                            <?php if ( has_nav_menu( $mobile_menu ) ) : ?>
                                <?php
                                wp_nav_menu( array(
                                    'theme_location' => $mobile_menu,
                                    'container'      => false,
                                    'fallback_cb'    => false,
                                    'depth'          => 2,
                                    'menu_class'     => 'nm-mobile-menu',
                                    'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                                ) );
                                ?>
                            <?php else : ?>
                                <ul class="nm-mobile-menu nm-mobile-menu--fallback">
                                    <?php foreach ( $fallback_primary_items as $primary_item ) : ?>
                                        <?php $primary_term = isset( $primary_item['term'] ) && $primary_item['term'] instanceof WP_Term ? $primary_item['term'] : null; ?>
                                        <li class="<?php echo esc_attr( implode( ' ', $primary_item['classes'] ) ); ?>">
                                            <a href="<?php echo esc_url( $primary_item['url'] ); ?>"<?php echo $primary_term ? NewsMuV2\Support\TemplateTags::termStyleAttribute( $primary_term ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo $primary_item['current'] ? ' aria-current="page"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                                                <?php echo esc_html( $primary_item['label'] ); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </nav>
                    </div>

                    <div class="nm-mobile-drawer__section nm-mobile-drawer__section--utility">
                        <span class="nm-mobile-drawer__section-title">
                            <?php echo NewsMuV2\Support\Icons::svg( 'link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <?php esc_html_e( 'Tautan', 'newsmu-v2' ); ?>
                        </span>

                        <nav class="nm-mobile-utility" aria-label="<?php esc_attr_e( 'Utility menu', 'newsmu-v2' ); ?>">
                            <?php if ( $has_topbar ) : ?>
                                <?php
                                wp_nav_menu( array(
                                    'theme_location' => 'topbar',
                                    'container'      => false,
                                    'fallback_cb'    => false,
                                    'depth'          => 1,
                                    'menu_class'     => 'nm-mobile-utility-menu',
                                    'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                                ) );
                                ?>
                            <?php else : ?>
                                <ul class="nm-mobile-utility-menu nm-mobile-utility-menu--fallback">
                                    <?php foreach ( $topbar_fallback_items as $topbar_item ) : ?>
                                        <li class="<?php echo esc_attr( implode( ' ', array_filter( array( 'menu-item', $topbar_item['current'] ? 'current-menu-item' : '' ) ) ) ); ?>">
                                            <a href="<?php echo esc_url( $topbar_item['url'] ); ?>"<?php echo $topbar_item['current'] ? ' aria-current="page"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                                                <?php echo esc_html( $topbar_item['label'] ); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </nav>
                    </div>

                    <?php if ( $social_drawer || $lang_drawer ) : ?>
                        <div class="nm-mobile-drawer__extras">
                            <?php echo $social_drawer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <?php echo $lang_drawer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</header>
