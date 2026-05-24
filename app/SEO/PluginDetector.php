<?php

namespace NewsMuV2\SEO;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class PluginDetector {
    public function activePlugin() {
        if ( defined( 'WPSEO_VERSION' ) || class_exists( 'WPSEO_Options' ) || function_exists( 'yoast_breadcrumb' ) ) {
            return 'yoast';
        }

        if ( defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath' ) || function_exists( 'rank_math_the_breadcrumbs' ) ) {
            return 'rank-math';
        }

        if ( defined( 'AIOSEO_VERSION' ) || function_exists( 'aioseo' ) || function_exists( 'aioseo_breadcrumbs' ) ) {
            return 'aioseo';
        }

        if ( defined( 'SEOPRESS_VERSION' ) || function_exists( 'seopress_get_service' ) || function_exists( 'seopress_display_breadcrumbs' ) ) {
            return 'seopress';
        }

        return '';
    }

    public function hasSchemaProvider() {
        return '' !== $this->activePlugin();
    }

    public function hasBreadcrumbProvider() {
        return function_exists( 'yoast_breadcrumb' )
            || function_exists( 'rank_math_the_breadcrumbs' )
            || function_exists( 'aioseo_breadcrumbs' )
            || function_exists( 'seopress_display_breadcrumbs' );
    }
}
