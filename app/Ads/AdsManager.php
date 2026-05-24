<?php

namespace NewsMuV2\Ads;

use NewsMuV2\Kernel;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class AdsManager {
    /**
     * @var Kernel
     */
    private $app;

    public function __construct( Kernel $app ) {
        $this->app = $app;
    }

    public function render( $slot, array $args = array() ) {
        $slot = sanitize_key( $slot );

        if ( ! $slot || ! $this->app->option( 'ads.enabled', true ) ) {
            return '';
        }

        $content       = $this->app->option( 'ads.' . $slot, '' );
        $imageUrl      = $this->app->option( 'ads.' . $slot . '_image_url', '' );
        $isPlaceholder = ! $content && ! $imageUrl;

        if ( $isPlaceholder && ! $this->app->option( 'ads.show_empty_placeholders', true ) ) {
            return '';
        }

        $label = isset( $args['label'] ) ? $args['label'] : __( 'Advertisement', 'newsmu-v2' );
        $class = isset( $args['class'] ) ? (string) $args['class'] : '';

        $classes = array(
            'nm-ad-slot',
            'nm-ad-slot--' . $slot,
        );

        if ( $class ) {
            $extra_classes = array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', $class ) ) );

            if ( ! empty( $extra_classes ) ) {
                $classes = array_merge( $classes, $extra_classes );
            }
        }

        if ( $isPlaceholder ) {
            $classes[] = 'nm-ad-slot--placeholder';
        }

        if ( ! $content && $imageUrl ) {
            $classes[] = 'nm-ad-slot--image';
        }

        $html = sprintf(
            '<aside class="%s" data-ad-slot="%s" aria-label="%s">',
            esc_attr( implode( ' ', $classes ) ),
            esc_attr( $slot ),
            esc_attr( $label )
        );

        if ( $this->app->option( 'ads.show_labels', true ) ) {
            $html .= '<span class="nm-ad-slot__label">' . esc_html( $label ) . '</span>';
        }

        $html .= '<div class="nm-ad-slot__content">';
        if ( $content ) {
            $html .= do_shortcode( $content );
        } elseif ( $imageUrl ) {
            $html .= $this->renderImage( $slot, $label );
        } else {
            $html .= $this->renderPlaceholder( $slot );
        }
        $html .= '</div>';
        $html .= '</aside>';

        return $html;
    }

    private function renderImage( $slot, $label ) {
        $imageUrl = $this->app->option( 'ads.' . $slot . '_image_url', '' );

        if ( ! $imageUrl ) {
            return '';
        }

        $linkUrl = $this->app->option( 'ads.' . $slot . '_link_url', '' );
        $alt     = $this->app->option( 'ads.' . $slot . '_image_alt', '' );
        $alt     = $alt ? $alt : $label;
        $image   = sprintf(
            '<img src="%1$s" alt="%2$s" loading="lazy" decoding="async">',
            esc_url( $imageUrl ),
            esc_attr( $alt )
        );

        if ( ! $linkUrl ) {
            return '<span class="nm-ad-slot__image-link">' . $image . '</span>';
        }

        return sprintf(
            '<a class="nm-ad-slot__image-link" href="%1$s" target="_blank" rel="sponsored noopener noreferrer">%2$s</a>',
            esc_url( $linkUrl ),
            $image
        );
    }

    private function renderPlaceholder( $slot ) {
        $details = $this->placeholderDetails( $slot );

        return sprintf(
            '<div class="nm-ad-slot__placeholder"><span class="nm-ad-slot__placeholder-kicker">%1$s</span><strong>%2$s</strong><span>%3$s</span></div>',
            esc_html__( 'Ad Slot', 'newsmu-v2' ),
            esc_html( $details['name'] ),
            esc_html( $details['size'] )
        );
    }

    private function placeholderDetails( $slot ) {
        $details = array(
            'header_leaderboard' => array(
                'name' => __( 'Header Leaderboard', 'newsmu-v2' ),
                'size' => __( '970x90 desktop / 320x100 mobile', 'newsmu-v2' ),
            ),
            'after_header' => array(
                'name' => __( 'After Header Campaign', 'newsmu-v2' ),
                'size' => __( '970x90 or 970x250 desktop', 'newsmu-v2' ),
            ),
            'homepage_after_ticker' => array(
                'name' => __( 'Homepage After Ticker', 'newsmu-v2' ),
                'size' => __( '970x90 desktop / 320x100 mobile', 'newsmu-v2' ),
            ),
            'homepage_after_hero' => array(
                'name' => __( 'Homepage Billboard', 'newsmu-v2' ),
                'size' => __( '970x250 desktop / 336x280 mobile', 'newsmu-v2' ),
            ),
            'homepage_after_editor_picks' => array(
                'name' => __( 'Homepage After Editor Picks', 'newsmu-v2' ),
                'size' => __( '970x90 desktop / 320x100 mobile', 'newsmu-v2' ),
            ),
            'homepage_before_channels' => array(
                'name' => __( 'Homepage Before Channels', 'newsmu-v2' ),
                'size' => __( '970x90 desktop / 320x100 mobile', 'newsmu-v2' ),
            ),
            'archive_after_header' => array(
                'name' => __( 'Archive After Header', 'newsmu-v2' ),
                'size' => __( '970x90 desktop / 320x100 mobile', 'newsmu-v2' ),
            ),
            'archive_infeed' => array(
                'name' => __( 'Archive In-Feed', 'newsmu-v2' ),
                'size' => __( '728x90 desktop / 320x100 mobile', 'newsmu-v2' ),
            ),
            'single_before_content' => array(
                'name' => __( 'Single Before Content', 'newsmu-v2' ),
                'size' => __( '728x90 desktop / 320x100 mobile', 'newsmu-v2' ),
            ),
            'single_after_paragraph_1' => array(
                'name' => __( 'Single Inline Paragraph 1', 'newsmu-v2' ),
                'size' => __( '728x90 desktop / 320x100 mobile', 'newsmu-v2' ),
            ),
            'single_after_paragraph_3' => array(
                'name' => __( 'Single Inline Paragraph 3', 'newsmu-v2' ),
                'size' => __( '728x90 desktop / 320x100 mobile', 'newsmu-v2' ),
            ),
            'single_before_related' => array(
                'name' => __( 'Single Before Related', 'newsmu-v2' ),
                'size' => __( '728x90 desktop / 320x100 mobile', 'newsmu-v2' ),
            ),
            'sidebar_top' => array(
                'name' => __( 'Sidebar Top', 'newsmu-v2' ),
                'size' => __( '300x250 or 300x600', 'newsmu-v2' ),
            ),
            'sidebar_middle' => array(
                'name' => __( 'Sidebar Middle', 'newsmu-v2' ),
                'size' => __( '300x250 or 300x600', 'newsmu-v2' ),
            ),
            'footer_leaderboard' => array(
                'name' => __( 'Footer Leaderboard', 'newsmu-v2' ),
                'size' => __( '970x90 desktop / 320x100 mobile', 'newsmu-v2' ),
            ),
        );

        if ( isset( $details[ $slot ] ) ) {
            return $details[ $slot ];
        }

        return array(
            'name' => ucwords( str_replace( '_', ' ', $slot ) ),
            'size' => __( 'Responsive ad placement', 'newsmu-v2' ),
        );
    }
}
