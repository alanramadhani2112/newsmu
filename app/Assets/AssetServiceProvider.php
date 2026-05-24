<?php

namespace NewsMuV2\Assets;

use NewsMuV2\Design\CssVariables;
use NewsMuV2\Support\ServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class AssetServiceProvider extends ServiceProvider {
    public function register() {
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueueFrontend' ) );
        add_action( 'enqueue_block_editor_assets', array( $this, 'enqueueEditor' ) );
    }

    public function enqueueFrontend() {
        $manifest = new Manifest();
        $css      = $manifest->asset( 'assets/src/css/app.css', 'assets/dist/css/app.css' );
        $js       = $manifest->asset( 'assets/src/js/app.js', 'assets/dist/js/app.js' );

        wp_enqueue_style( 'newsmu-v2-app', $css, array(), $this->assetVersion( 'assets/dist/css/app.css' ) );
        wp_add_inline_style( 'newsmu-v2-app', CssVariables::build( $this->app ) );

        wp_enqueue_script( 'newsmu-v2-app', $js, array(), $this->assetVersion( 'assets/dist/js/app.js' ), true );
    }

    public function enqueueEditor() {
        wp_enqueue_style(
            'newsmu-v2-editor',
            NEWSMU_V2_URI . '/assets/dist/css/editor.css',
            array(),
            $this->assetVersion( 'assets/dist/css/editor.css' )
        );
    }

    private function assetVersion( $relative ) {
        $file = NEWSMU_V2_DIR . '/' . ltrim( $relative, '/' );

        return file_exists( $file ) ? (string) filemtime( $file ) : NEWSMU_V2_VERSION;
    }
}
