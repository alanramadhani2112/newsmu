<?php

namespace NewsMuV2\Migration;

use NewsMuV2\Support\ServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class MigrationServiceProvider extends ServiceProvider {
    public function register() {
        add_filter( 'newsmu_v2_legacy_option', array( $this, 'legacyOption' ), 10, 2 );

        if ( is_admin() ) {
            add_action( 'admin_menu', array( $this, 'registerAdminPage' ) );
        }
    }

    public function legacyOption( $value, $key ) {
        $legacy = new LegacyOptions();

        return $legacy->getMapped( $key, $value );
    }

    public function registerAdminPage() {
        $page = new MigrationAdminPage();

        add_theme_page(
            __( 'NewsMu V2 Migration', 'newsmu-v2' ),
            __( 'NewsMu V2 Migration', 'newsmu-v2' ),
            'edit_theme_options',
            'newsmu-v2-migration',
            array( $page, 'render' )
        );
    }
}
