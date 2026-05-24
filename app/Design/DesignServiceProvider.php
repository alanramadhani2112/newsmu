<?php

namespace NewsMuV2\Design;

use NewsMuV2\Support\ServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class DesignServiceProvider extends ServiceProvider {
    public function register() {
        add_filter( 'body_class', array( $this, 'bodyClasses' ) );
    }

    public function bodyClasses( $classes ) {
        $classes[] = 'newsmu-v2';
        $classes[] = 'newsmu-v2-brand-muhammadiyah';
        $classes[] = 'newsmu-v2-scheme-' . sanitize_html_class( $this->app->option( 'brand.color_scheme', 'muhammadiyah-default' ) );
        $classes[] = 'newsmu-v2-density-' . sanitize_html_class( $this->app->option( 'layout.editorial_density', 'default' ) );
        $classes[] = 'newsmu-v2-header-' . sanitize_html_class( $this->app->option( 'header.layout', 'times' ) );
        $classes[] = $this->app->option( 'header.sticky', true ) ? 'newsmu-v2-header-sticky' : 'newsmu-v2-header-static';
        $classes[] = 'newsmu-v2-home-' . sanitize_html_class( $this->app->option( 'homepage.mode', 'modules' ) );
        $classes[] = 'newsmu-v2-footer-columns-' . sanitize_html_class( $this->app->option( 'footer.columns', '3' ) );

        return $classes;
    }
}
