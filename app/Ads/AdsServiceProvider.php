<?php

namespace NewsMuV2\Ads;

use NewsMuV2\Support\ServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class AdsServiceProvider extends ServiceProvider {
    public function register() {
        add_shortcode( 'newsmu_ad', array( $this, 'shortcode' ) );
        add_action( 'newsmu_v2_ad_slot', array( $this, 'action' ) );
        add_filter( 'the_content', array( $this, 'filterContent' ), 12 );
    }

    public function shortcode( $atts ) {
        $atts = shortcode_atts( array(
            'slot'  => '',
            'label' => __( 'Advertisement', 'newsmu-v2' ),
            'class' => '',
        ), $atts, 'newsmu_ad' );

        $manager = new AdsManager( $this->app );

        return $manager->render( $atts['slot'], array(
            'label' => $atts['label'],
            'class' => $atts['class'],
        ) );
    }

    public function action( $slot ) {
        $manager = new AdsManager( $this->app );

        echo $manager->render( $slot ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    public function filterContent( $content ) {
        if ( is_admin() || ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
            return $content;
        }

        $manager = new AdsManager( $this->app );
        $slots   = array(
            1 => $manager->render( 'single_after_paragraph_1', array( 'class' => 'nm-ad-slot--single nm-ad-slot--inline' ) ),
            3 => $manager->render( 'single_after_paragraph_3', array( 'class' => 'nm-ad-slot--single nm-ad-slot--inline' ) ),
        );

        $slots = array_filter( $slots );

        if ( empty( $slots ) ) {
            return $content;
        }

        return $this->insertAfterParagraphs( $content, $slots );
    }

    private function insertAfterParagraphs( $content, array $slots ) {
        if ( false === stripos( $content, '</p>' ) ) {
            return $content;
        }

        $parts     = preg_split( '/(<\/p>)/i', $content, -1, PREG_SPLIT_DELIM_CAPTURE );
        $output    = '';
        $paragraph = 0;

        foreach ( $parts as $part ) {
            $output .= $part;

            if ( 0 !== strcasecmp( $part, '</p>' ) ) {
                continue;
            }

            $paragraph++;

            if ( isset( $slots[ $paragraph ] ) ) {
                $output .= $slots[ $paragraph ];
            }
        }

        return $output;
    }
}
