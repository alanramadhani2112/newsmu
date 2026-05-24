<?php

namespace NewsMuV2\Integrations;

use NewsMuV2\Support\ServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class IntegrationServiceProvider extends ServiceProvider {
    public function register() {
        add_action( 'after_setup_theme', array( $this, 'registerElementorSupport' ) );
        add_action( 'elementor/theme/register_locations', array( $this, 'registerElementorLocations' ) );
    }

    public function registerElementorSupport() {
        add_theme_support( 'elementor' );
    }

    public function registerElementorLocations( $elementorThemeManager ) {
        if ( ! $this->app->option( 'integrations.elementor_locations', true ) ) {
            return;
        }

        if ( ! method_exists( $elementorThemeManager, 'register_all_core_location' ) ) {
            return;
        }

        $elementorThemeManager->register_all_core_location();
    }
}
