<?php

namespace NewsMuV2\SEO;

use NewsMuV2\Kernel;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class SchemaProvider {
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
        if ( ! is_singular( 'post' ) ) {
            return '';
        }

        $mode = $this->app->option( 'seo.schema_mode', 'auto' );

        if ( 'off' === $mode ) {
            return '';
        }

        if ( 'auto' === $mode && $this->detector->hasSchemaProvider() ) {
            return '';
        }

        $schema = $this->buildNewsArticleSchema( get_the_ID() );

        if ( empty( $schema ) ) {
            return '';
        }

        return '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
    }

    private function buildNewsArticleSchema( $postId ) {
        $postId = absint( $postId );

        if ( ! $postId ) {
            return array();
        }

        $schema = array(
            '@context'         => 'https://schema.org',
            '@type'            => 'NewsArticle',
            'mainEntityOfPage' => get_permalink( $postId ),
            'headline'         => get_the_title( $postId ),
            'datePublished'    => get_the_date( DATE_W3C, $postId ),
            'dateModified'     => get_the_modified_date( DATE_W3C, $postId ),
            'author'           => array(
                '@type' => 'Person',
                'name'  => get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $postId ) ),
            ),
            'publisher'        => $this->publisher(),
            'description'      => wp_strip_all_tags( get_the_excerpt( $postId ) ),
        );

        $image = $this->featuredImage( $postId );

        if ( $image ) {
            $schema['image'] = $image;
        }

        $categories = get_the_category( $postId );

        if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
            $schema['articleSection'] = $categories[0]->name;
        }

        return $schema;
    }

    private function publisher() {
        $publisherName = $this->app->option( 'seo.publisher_name', '' );
        $publisherUrl  = $this->app->option( 'seo.publisher_url', '' );
        $logoUrl       = $this->app->option( 'seo.publisher_logo_url', '' );

        $publisher = array(
            '@type' => 'Organization',
            'name'  => $publisherName ? $publisherName : get_bloginfo( 'name' ),
            'url'   => $publisherUrl ? $publisherUrl : home_url( '/' ),
        );

        if ( $logoUrl ) {
            $publisher['logo'] = array(
                '@type' => 'ImageObject',
                'url'   => $logoUrl,
            );

            return $publisher;
        }

        $logoId = get_theme_mod( 'custom_logo' );

        if ( $logoId ) {
            $logo = wp_get_attachment_image_src( $logoId, 'full' );

            if ( $logo ) {
                $publisher['logo'] = array(
                    '@type' => 'ImageObject',
                    'url'   => $logo[0],
                );

                if ( isset( $logo[1] ) ) {
                    $publisher['logo']['width'] = absint( $logo[1] );
                }

                if ( isset( $logo[2] ) ) {
                    $publisher['logo']['height'] = absint( $logo[2] );
                }
            }
        }

        return $publisher;
    }

    private function featuredImage( $postId ) {
        if ( ! has_post_thumbnail( $postId ) ) {
            return \NewsMuV2\Support\TemplateTags::defaultThumbnailUrl( $postId );
        }

        $image = wp_get_attachment_image_src( get_post_thumbnail_id( $postId ), 'full' );

        return $image ? $image[0] : '';
    }
}
