<?php

namespace NewsMuV2\Design;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class BrandTokens {
    public static function schemes() {
        return array(
            'muhammadiyah-default' => array(
                'primary'    => '#008a3d',
                'secondary'  => '#2c368b',
                'accent'     => '#faed21',
                'ink'        => '#20304f',
                'muted'      => '#667085',
                'border'     => '#dce7df',
                'surface'    => '#ffffff',
                'background' => '#f4f8f5',
            ),
            'muhammadiyah-dark' => array(
                'primary'    => '#008a3d',
                'secondary'  => '#1d5f82',
                'accent'     => '#faed21',
                'ink'        => '#f8fafc',
                'muted'      => '#cbd5e1',
                'border'     => '#1e3a5f',
                'surface'    => '#10233f',
                'background' => '#071526',
            ),
        );
    }

    public static function defaults() {
        $schemes = self::schemes();

        return $schemes['muhammadiyah-default'];
    }

    public static function scheme( $scheme ) {
        $schemes = self::schemes();

        return isset( $schemes[ $scheme ] ) ? $schemes[ $scheme ] : self::defaults();
    }

    public static function fontStack( $font ) {
        $fonts = array(
            'system' => '"Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
            'arabic' => '"Amiri", "Traditional Arabic", serif',
        );

        return isset( $fonts[ $font ] ) ? $fonts[ $font ] : $fonts['system'];
    }

    public static function fontStacks() {
        return array(
            'system' => self::fontStack( 'system' ),
            'arabic' => self::fontStack( 'arabic' ),
        );
    }
}
