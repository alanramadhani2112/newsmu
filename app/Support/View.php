<?php

namespace NewsMuV2\Support;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class View {
    public static function render( $template, array $data = array() ) {
        $path = NEWSMU_V2_DIR . '/template-parts/' . ltrim( $template, '/' ) . '.php';

        if ( ! file_exists( $path ) ) {
            return;
        }

        if ( $data ) {
            extract( $data, EXTR_SKIP );
        }

        include $path;
    }
}
