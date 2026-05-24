<?php

namespace NewsMuV2\Setup;

use NewsMuV2\Support\ServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class SetupServiceProvider extends ServiceProvider {
    public function register() {
        add_action( 'after_setup_theme', array( $this, 'setupTheme' ) );
        add_action( 'widgets_init', array( $this, 'registerSidebars' ) );
    }

    public function setupTheme() {
        load_theme_textdomain( NEWSMU_V2_TEXT_DOMAIN, NEWSMU_V2_DIR . '/languages' );

        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'custom-logo', array(
            'height'      => 120,
            'width'       => 360,
            'flex-height' => true,
            'flex-width'  => true,
        ) );
        add_theme_support( 'html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'script',
            'style',
        ) );
        add_theme_support( 'align-wide' );
        add_theme_support( 'wp-block-styles' );
        add_theme_support( 'responsive-embeds' );
        add_theme_support( 'editor-styles' );
        add_editor_style( 'assets/dist/css/editor.css' );

        register_nav_menus( array(
            'primary'   => __( 'Primary Menu', 'newsmu-v2' ),
            'topbar'    => __( 'Topbar Menu', 'newsmu-v2' ),
            'footer'    => __( 'Footer Menu', 'newsmu-v2' ),
            'mobile'    => __( 'Mobile Drawer Menu', 'newsmu-v2' ),
        ) );

        add_image_size( 'newsmu-v2-hero', 1200, 675, true );
        add_image_size( 'newsmu-v2-card', 640, 400, true );
        add_image_size( 'newsmu-v2-thumb', 320, 200, true );
    }

    public function registerSidebars() {
        $this->sidebar( 'newsmu-main-sidebar', __( 'Main Sidebar', 'newsmu-v2' ) );
        $this->sidebar( 'newsmu-home-1', __( 'Homepage Area 1', 'newsmu-v2' ) );
        $this->sidebar( 'newsmu-home-2', __( 'Homepage Area 2', 'newsmu-v2' ) );
        $this->sidebar( 'newsmu-home-3', __( 'Homepage Area 3', 'newsmu-v2' ) );
        $this->sidebar( 'newsmu-footer-1', __( 'Footer Column 1', 'newsmu-v2' ) );
        $this->sidebar( 'newsmu-footer-2', __( 'Footer Column 2', 'newsmu-v2' ) );
        $this->sidebar( 'newsmu-footer-3', __( 'Footer Column 3', 'newsmu-v2' ) );
        $this->sidebar( 'newsmu-footer-4', __( 'Footer Column 4', 'newsmu-v2' ) );
        $this->sidebar( 'newsmu-footer-newsletter', __( 'Footer Newsletter', 'newsmu-v2' ) );
    }

    private function sidebar( $id, $name ) {
        register_sidebar( array(
            'name'          => $name,
            'id'            => $id,
            'description'   => __( 'NewsMu V2 widget area.', 'newsmu-v2' ),
            'before_widget' => '<section id="%1$s" class="nm-widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="nm-widget-title">',
            'after_title'   => '</h2>',
        ) );
    }
}
