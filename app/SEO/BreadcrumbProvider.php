<?php

namespace NewsMuV2\SEO;

use NewsMuV2\Kernel;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class BreadcrumbProvider {
    /**
     * @var Kernel
     */
    private $app;

    /**
     * @var PluginDetector
     */
    private $detector;

    public function __construct( Kernel $app, PluginDetector $detector = null ) {
        $this->app      = $app;
        $this->detector = $detector ? $detector : new PluginDetector();
    }

    public function render() {
        $mode = $this->app->option( 'seo.breadcrumb_provider', 'auto' );

        if ( 'off' === $mode ) {
            return '';
        }

        if ( 'auto' === $mode && $this->detector->hasBreadcrumbProvider() ) {
            $pluginOutput = $this->renderPluginBreadcrumbs();

            if ( $pluginOutput ) {
                return $pluginOutput;
            }
        }

        return $this->renderNative();
    }

    private function renderPluginBreadcrumbs() {
        if ( function_exists( 'yoast_breadcrumb' ) ) {
            return yoast_breadcrumb( '<nav class="nm-breadcrumbs nm-breadcrumbs--yoast" aria-label="' . esc_attr__( 'Breadcrumbs', 'newsmu-v2' ) . '">', '</nav>', false );
        }

        if ( function_exists( 'rank_math_the_breadcrumbs' ) ) {
            ob_start();
            rank_math_the_breadcrumbs();
            $output = trim( ob_get_clean() );

            return $output ? '<nav class="nm-breadcrumbs nm-breadcrumbs--rank-math" aria-label="' . esc_attr__( 'Breadcrumbs', 'newsmu-v2' ) . '">' . $output . '</nav>' : '';
        }

        if ( function_exists( 'aioseo_breadcrumbs' ) ) {
            ob_start();
            aioseo_breadcrumbs();
            $output = trim( ob_get_clean() );

            return $output ? '<nav class="nm-breadcrumbs nm-breadcrumbs--aioseo" aria-label="' . esc_attr__( 'Breadcrumbs', 'newsmu-v2' ) . '">' . $output . '</nav>' : '';
        }

        if ( function_exists( 'seopress_display_breadcrumbs' ) ) {
            ob_start();
            seopress_display_breadcrumbs();
            $output = trim( ob_get_clean() );

            return $output ? '<nav class="nm-breadcrumbs nm-breadcrumbs--seopress" aria-label="' . esc_attr__( 'Breadcrumbs', 'newsmu-v2' ) . '">' . $output . '</nav>' : '';
        }

        return '';
    }

    private function renderNative() {
        if ( is_front_page() ) {
            return '';
        }

        $items = array(
            sprintf( '<a href="%s">%s</a>', esc_url( home_url( '/' ) ), esc_html__( 'Home', 'newsmu-v2' ) ),
        );

        if ( is_singular( 'post' ) ) {
            $categories = get_the_category();

            if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
                $category = $categories[0];
                $url      = get_category_link( $category );

                if ( ! is_wp_error( $url ) ) {
                    $items[] = sprintf( '<a href="%s">%s</a>', esc_url( $url ), esc_html( $category->name ) );
                }
            }

            $items[] = sprintf( '<span aria-current="page">%s</span>', esc_html( get_the_title() ) );
        } elseif ( is_category() || is_tag() || is_tax() ) {
            $items[] = sprintf( '<span aria-current="page">%s</span>', esc_html( single_term_title( '', false ) ) );
        } elseif ( is_search() ) {
            $items[] = sprintf( '<span aria-current="page">%s</span>', esc_html__( 'Search', 'newsmu-v2' ) );
        } elseif ( is_archive() ) {
            $items[] = sprintf( '<span aria-current="page">%s</span>', esc_html( get_the_archive_title() ) );
        } elseif ( is_page() ) {
            $items[] = sprintf( '<span aria-current="page">%s</span>', esc_html( get_the_title() ) );
        }

        return sprintf(
            '<nav class="nm-breadcrumbs nm-breadcrumbs--native" aria-label="%s">%s</nav>',
            esc_attr__( 'Breadcrumbs', 'newsmu-v2' ),
            implode( '<span class="nm-breadcrumbs__separator">/</span>', $items )
        );
    }
}
