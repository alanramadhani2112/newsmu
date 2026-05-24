<?php

namespace NewsMuV2\Customizer;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class Sanitizers {
    public static function checkbox( $value ) {
        return in_array( $value, array( true, 1, '1', 'yes', 'on' ), true );
    }

    public static function text( $value ) {
        return sanitize_text_field( $value );
    }

    public static function html( $value ) {
        $value = (string) $value;

        if ( current_user_can( 'unfiltered_html' ) ) {
            return $value;
        }

        return wp_kses_post( $value );
    }

    public static function url( $value ) {
        return esc_url_raw( $value );
    }

    public static function color( $value ) {
        return sanitize_hex_color( $value );
    }

    public static function number( $value, $min, $max, $default ) {
        $value = absint( $value );

        if ( $value < $min || $value > $max ) {
            return $default;
        }

        return $value;
    }

    public static function select( $value, array $allowed, $default ) {
        return in_array( $value, $allowed, true ) ? $value : $default;
    }
}
