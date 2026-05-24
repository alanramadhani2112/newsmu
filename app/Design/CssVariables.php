<?php

namespace NewsMuV2\Design;

use NewsMuV2\Kernel;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class CssVariables {
    public static function build( Kernel $app ) {
        $scheme = $app->option( 'brand.color_scheme', 'muhammadiyah-default' );
        $tokens = BrandTokens::scheme( $scheme );

        if ( 'custom' === $scheme ) {
            $tokens = BrandTokens::defaults();
        }

        $bodyFont    = $app->option( 'brand.body_font', 'system' );
        $headingFont = $app->option( 'brand.heading_font', 'system' );
        $container   = absint( $app->option( 'layout.container_width', 1180 ) );
        $radius      = absint( $app->option( 'layout.border_radius', 2 ) );
        $logoHeight  = absint( $app->option( 'identity.logo_max_height', 64 ) );

        if ( $container < 960 || $container > 1440 ) {
            $container = 1180;
        }

        if ( $radius > 16 ) {
            $radius = 2;
        }

        if ( $logoHeight < 32 || $logoHeight > 120 ) {
            $logoHeight = 64;
        }

        $primary   = $tokens['primary'];
        $secondary = $tokens['secondary'];
        $accent    = $tokens['accent'];

        if ( 'custom' === $scheme ) {
            $primary   = sanitize_hex_color( $app->option( 'brand.primary_color', $tokens['primary'] ) ) ?: $tokens['primary'];
            $secondary = sanitize_hex_color( $app->option( 'brand.secondary_color', $tokens['secondary'] ) ) ?: $tokens['secondary'];
            $accent    = sanitize_hex_color( $app->option( 'brand.accent_color', $tokens['accent'] ) ) ?: $tokens['accent'];
        }

        $vars = array(
            '--nm-color-primary'    => $primary,
            '--nm-color-secondary'  => $secondary,
            '--nm-color-accent'     => $accent,
            '--nm-color-ink'        => $tokens['ink'],
            '--nm-color-muted'      => $tokens['muted'],
            '--nm-color-border'     => $tokens['border'],
            '--nm-color-surface'    => $tokens['surface'],
            '--nm-color-background' => $tokens['background'],
            '--nm-container'        => $container . 'px',
            '--nm-radius'           => $radius . 'px',
            '--nm-logo-max-height'  => $logoHeight . 'px',
            '--nm-font-body'        => BrandTokens::fontStack( $bodyFont ),
            '--nm-font-heading'     => BrandTokens::fontStack( $headingFont ),
            '--nm-font-arabic'      => BrandTokens::fontStack( 'arabic' ),
        );

        $css = ':root{';

        foreach ( $vars as $name => $value ) {
            $css .= $name . ':' . self::cssValue( $value ) . ';';
        }

        $css .= '}';

        return $css;
    }

    private static function cssValue( $value ) {
        $value = (string) $value;
        $value = str_replace( array( '<', '>', "\n", "\r" ), '', $value );

        return $value;
    }
}
