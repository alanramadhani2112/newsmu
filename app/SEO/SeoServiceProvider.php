<?php

namespace NewsMuV2\SEO;

use NewsMuV2\Support\ServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class SeoServiceProvider extends ServiceProvider {
    public function register() {
        add_action( 'wp_head', array( $this, 'printSchema' ), 30 );
    }

    public function printSchema() {
        $schema = new SchemaProvider( $this->app );

        echo $schema->render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}
