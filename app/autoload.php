<?php
/**
 * Lightweight PSR-4 style autoloader for NewsMu V2.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

spl_autoload_register(
    static function ( $class ) {
        $prefix = 'NewsMuV2\\';

        if ( 0 !== strpos( $class, $prefix ) ) {
            return;
        }

        $relative = substr( $class, strlen( $prefix ) );
        $relative = str_replace( '\\', DIRECTORY_SEPARATOR, $relative );
        $file     = NEWSMU_V2_DIR . '/app/' . $relative . '.php';

        if ( file_exists( $file ) ) {
            require_once $file;
        }
    }
);
