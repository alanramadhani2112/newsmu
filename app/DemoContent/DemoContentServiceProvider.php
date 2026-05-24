<?php

namespace NewsMuV2\DemoContent;

use NewsMuV2\Support\ServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class DemoContentServiceProvider extends ServiceProvider {
    public function register() {
        if ( is_admin() ) {
            add_action( 'admin_menu', array( $this, 'registerAdminPage' ) );
        }
    }

    public function registerAdminPage() {
        $page = new DemoContentAdminPage();

        add_theme_page(
            __( 'NewsMu Demo Content', 'newsmu-v2' ),
            __( 'NewsMu Demo Content', 'newsmu-v2' ),
            'edit_theme_options',
            'newsmu-v2-demo-content',
            array( $page, 'render' )
        );
    }
}
