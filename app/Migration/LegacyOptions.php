<?php

namespace NewsMuV2\Migration;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class LegacyOptions {
    public function definitions() {
        return array(
            array(
                'target'    => 'brand.color_scheme',
                'label'     => __( 'Color Scheme', 'newsmu-v2' ),
                'sources'   => array( 'primary_color', 'h_c1', 'h_c2' ),
                'type'      => 'select',
                'choices'   => array( 'custom' ),
                'transform' => 'custom_color_scheme',
                'default'   => 'custom',
            ),
            array(
                'target'  => 'brand.primary_color',
                'label'   => __( 'Primary Color', 'newsmu-v2' ),
                'sources' => array( 'primary_color', 'h_c1' ),
                'type'    => 'color',
                'default' => '#008a3d',
            ),
            array(
                'target'  => 'brand.secondary_color',
                'label'   => __( 'Secondary Color', 'newsmu-v2' ),
                'sources' => array( 'h_c2' ),
                'type'    => 'color',
                'default' => '#2c3688',
            ),
            array(
                'target'  => 'brand.accent_color',
                'label'   => __( 'Accent Color', 'newsmu-v2' ),
                'sources' => array( 'm_hov', 'foot_link_hov' ),
                'type'    => 'color',
                'default' => '#faed21',
            ),
            array(
                'target'    => 'layout.container_width',
                'label'     => __( 'Container Width', 'newsmu-v2' ),
                'sources'   => array( 'header_mode' ),
                'type'      => 'number',
                'min'       => 960,
                'max'       => 1440,
                'default'   => 1180,
                'transform' => 'container_width',
            ),
            array(
                'target'  => 'header.sticky',
                'label'   => __( 'Sticky Header', 'newsmu-v2' ),
                'sources' => array( 'enable_sticky' ),
                'type'    => 'checkbox',
                'default' => true,
            ),
            array(
                'target'    => 'single.layout',
                'label'     => __( 'Single Layout', 'newsmu-v2' ),
                'sources'   => array( 'single_layout' ),
                'type'      => 'select',
                'choices'   => array( 'right-sidebar', 'left-sidebar', 'full-width' ),
                'default'   => 'right-sidebar',
                'transform' => 'single_layout',
            ),
            array(
                'target'  => 'single.google_news_url',
                'label'   => __( 'Google News URL', 'newsmu-v2' ),
                'sources' => array( 'google_news_url' ),
                'type'    => 'url',
                'default' => '',
            ),
            array(
                'target'    => 'social.show_header',
                'label'     => __( 'Show Social Links In Header', 'newsmu-v2' ),
                'sources'   => array( 'scfacebook', 'scinstagram', 'sctwitter', 'scyoutube', 'sctiktok', 'sc1', 'sc2', 'sc3', 'sc4', 'sc5' ),
                'type'      => 'checkbox',
                'default'   => true,
                'aggregate' => true,
                'transform' => 'has_social',
            ),
            array(
                'target'    => 'social.show_mobile',
                'label'     => __( 'Show Social Links In Mobile Drawer', 'newsmu-v2' ),
                'sources'   => array( 'scfacebook', 'scinstagram', 'sctwitter', 'scyoutube', 'sctiktok', 'sc1', 'sc2', 'sc3', 'sc4', 'sc5' ),
                'type'      => 'checkbox',
                'default'   => true,
                'aggregate' => true,
                'transform' => 'has_social',
            ),
            array(
                'target'    => 'social.show_footer',
                'label'     => __( 'Show Social Links In Footer', 'newsmu-v2' ),
                'sources'   => array( 'scfacebook', 'scinstagram', 'sctwitter', 'scyoutube', 'sctiktok', 'sc1', 'sc2', 'sc3', 'sc4', 'sc5' ),
                'type'      => 'checkbox',
                'default'   => true,
                'aggregate' => true,
                'transform' => 'has_social',
            ),
            array(
                'target'  => 'social.facebook_url',
                'label'   => __( 'Facebook URL', 'newsmu-v2' ),
                'sources' => array( 'scfacebook', 'sc1' ),
                'type'    => 'url',
                'default' => '',
            ),
            array(
                'target'  => 'social.instagram_url',
                'label'   => __( 'Instagram URL', 'newsmu-v2' ),
                'sources' => array( 'scinstagram', 'sc2' ),
                'type'    => 'url',
                'default' => '',
            ),
            array(
                'target'  => 'social.x_url',
                'label'   => __( 'X / Twitter URL', 'newsmu-v2' ),
                'sources' => array( 'sctwitter', 'sc3' ),
                'type'    => 'url',
                'default' => '',
            ),
            array(
                'target'  => 'social.youtube_url',
                'label'   => __( 'YouTube URL', 'newsmu-v2' ),
                'sources' => array( 'scyoutube', 'sc4' ),
                'type'    => 'url',
                'default' => '',
            ),
            array(
                'target'  => 'social.tiktok_url',
                'label'   => __( 'TikTok URL', 'newsmu-v2' ),
                'sources' => array( 'sctiktok', 'sc5' ),
                'type'    => 'url',
                'default' => '',
            ),
            array(
                'target'    => 'language.enabled',
                'label'     => __( 'Language Switcher', 'newsmu-v2' ),
                'sources'   => array( 'lang_id', 'lang_en', 'lang_ar', 'flag_id_img', 'flag_en_img', 'flag_ar_img' ),
                'type'      => 'checkbox',
                'default'   => true,
                'aggregate' => true,
                'transform' => 'has_language',
            ),
            array(
                'target'    => 'language.placement',
                'label'     => __( 'Language Switcher Placement', 'newsmu-v2' ),
                'sources'   => array( 'lang_id', 'lang_en', 'lang_ar', 'flag_id_img', 'flag_en_img', 'flag_ar_img' ),
                'type'      => 'select',
                'choices'   => array( 'topbar', 'drawer', 'both' ),
                'default'   => 'both',
                'aggregate' => true,
                'transform' => 'language_placement',
            ),
            array(
                'target'  => 'language.id_url',
                'label'   => __( 'Indonesian URL', 'newsmu-v2' ),
                'sources' => array( 'lang_id' ),
                'type'    => 'url',
                'default' => '',
            ),
            array(
                'target'  => 'language.id_flag_url',
                'label'   => __( 'Indonesian Flag URL', 'newsmu-v2' ),
                'sources' => array( 'flag_id_img' ),
                'type'    => 'url',
                'default' => '',
            ),
            array(
                'target'  => 'language.en_url',
                'label'   => __( 'English URL', 'newsmu-v2' ),
                'sources' => array( 'lang_en' ),
                'type'    => 'url',
                'default' => '',
            ),
            array(
                'target'  => 'language.en_flag_url',
                'label'   => __( 'English Flag URL', 'newsmu-v2' ),
                'sources' => array( 'flag_en_img' ),
                'type'    => 'url',
                'default' => '',
            ),
            array(
                'target'  => 'language.ar_url',
                'label'   => __( 'Arabic URL', 'newsmu-v2' ),
                'sources' => array( 'lang_ar' ),
                'type'    => 'url',
                'default' => '',
            ),
            array(
                'target'  => 'language.ar_flag_url',
                'label'   => __( 'Arabic Flag URL', 'newsmu-v2' ),
                'sources' => array( 'flag_ar_img' ),
                'type'    => 'url',
                'default' => '',
            ),
            array(
                'target'  => 'footer.copyright_text',
                'label'   => __( 'Copyright Text', 'newsmu-v2' ),
                'sources' => array( 'copy_text' ),
                'type'    => 'text',
                'default' => 'Persyarikatan Muhammadiyah',
            ),
            array(
                'target'    => 'ads.enabled',
                'label'     => __( 'Ads System', 'newsmu-v2' ),
                'sources'   => array( 'ad_head', 'ad_foot' ),
                'type'      => 'checkbox',
                'default'   => false,
                'aggregate' => true,
                'transform' => 'has_ads',
            ),
            array(
                'target'  => 'ads.header_leaderboard',
                'label'   => __( 'Header Leaderboard Ad', 'newsmu-v2' ),
                'sources' => array( 'ad_head' ),
                'type'    => 'textarea',
                'default' => '',
            ),
            array(
                'target'  => 'ads.footer_leaderboard',
                'label'   => __( 'Footer Leaderboard Ad', 'newsmu-v2' ),
                'sources' => array( 'ad_foot' ),
                'type'    => 'textarea',
                'default' => '',
            ),
            array(
                'target'  => 'performance.lazyload',
                'label'   => __( 'Lazy Loading Strategy', 'newsmu-v2' ),
                'sources' => array( 'opt_lcp', 'enable_speed' ),
                'type'    => 'checkbox',
                'default' => true,
            ),
        );
    }

    public function mediaDefinitions() {
        return array(
            array(
                'target'  => 'theme_mod.custom_logo',
                'label'   => __( 'Site Logo', 'newsmu-v2' ),
                'sources' => array( 'logo_url', 'h_logo' ),
                'type'    => 'media',
            ),
            array(
                'target'  => 'core.site_icon',
                'label'   => __( 'Site Icon', 'newsmu-v2' ),
                'sources' => array( 'fav_url' ),
                'type'    => 'media',
            ),
        );
    }

    public function getMapped( $newKey, $default = null ) {
        $definition = $this->definitionForTarget( $newKey );

        if ( ! $definition ) {
            return $default;
        }

        $proposal = $this->proposalForDefinition( $definition );

        if ( ! $proposal['found'] || null === $proposal['value'] || '' === $proposal['value'] ) {
            return $default;
        }

        return $proposal['value'];
    }

    public function all() {
        $legacy = get_option( NEWSMU_V2_LEGACY_OPTION, array() );

        return is_array( $legacy ) ? $legacy : array();
    }

    public function definitionForTarget( $target ) {
        foreach ( $this->definitions() as $definition ) {
            if ( $target === $definition['target'] ) {
                return $definition;
            }
        }

        return null;
    }

    public function proposalForDefinition( array $definition ) {
        $legacy = $this->all();
        $raw    = $this->rawValue( $definition, $legacy );

        if ( ! $raw['found'] ) {
            return array(
                'found'      => false,
                'source'     => '',
                'raw'        => null,
                'value'      => null,
                'is_default' => false,
            );
        }

        $value = $this->transform( $definition, $raw['value'] );
        $value = $this->sanitize( $definition, $value );

        return array(
            'found'      => true,
            'source'     => $raw['source'],
            'raw'        => $raw['value'],
            'value'      => $value,
            'is_default' => $value === ( isset( $definition['default'] ) ? $definition['default'] : null ),
        );
    }

    public function sourceKeys() {
        $keys = array();

        foreach ( array_merge( $this->definitions(), $this->mediaDefinitions() ) as $definition ) {
            foreach ( $definition['sources'] as $source ) {
                $keys[] = $source;
            }
        }

        return array_values( array_unique( $keys ) );
    }

    private function rawValue( array $definition, array $legacy ) {
        $sources = isset( $definition['sources'] ) ? $definition['sources'] : array();

        if ( ! empty( $definition['aggregate'] ) ) {
            $values = array();
            $found  = false;

            foreach ( $sources as $source ) {
                if ( array_key_exists( $source, $legacy ) && '' !== $legacy[ $source ] ) {
                    $values[ $source ] = $legacy[ $source ];
                    $found             = true;
                }
            }

            return array(
                'found'  => $found,
                'source' => implode( ', ', array_keys( $values ) ),
                'value'  => $values,
            );
        }

        foreach ( $sources as $source ) {
            if ( array_key_exists( $source, $legacy ) && '' !== $legacy[ $source ] ) {
                return array(
                    'found'  => true,
                    'source' => $source,
                    'value'  => $legacy[ $source ],
                );
            }
        }

        return array(
            'found'  => false,
            'source' => '',
            'value'  => null,
        );
    }

    private function transform( array $definition, $value ) {
        if ( empty( $definition['transform'] ) ) {
            return $value;
        }

        if ( 'custom_color_scheme' === $definition['transform'] ) {
            return 'custom';
        }

        if ( 'container_width' === $definition['transform'] ) {
            return 'full' === $value ? 1440 : 1180;
        }

        if ( 'single_layout' === $definition['transform'] ) {
            $map = array(
                'right'         => 'right-sidebar',
                'right-sidebar' => 'right-sidebar',
                'left'          => 'left-sidebar',
                'left-sidebar'  => 'left-sidebar',
                'full'          => 'full-width',
                'fullwidth'     => 'full-width',
                'full-width'    => 'full-width',
                'none'          => 'full-width',
            );

            return isset( $map[ $value ] ) ? $map[ $value ] : 'right-sidebar';
        }

        if ( in_array( $definition['transform'], array( 'has_ads', 'has_social', 'has_language' ), true ) ) {
            return is_array( $value ) && count( array_filter( $value ) ) > 0;
        }

        if ( 'language_placement' === $definition['transform'] ) {
            return 'both';
        }

        return $value;
    }

    private function sanitize( array $definition, $value ) {
        $type    = isset( $definition['type'] ) ? $definition['type'] : 'text';
        $default = array_key_exists( 'default', $definition ) ? $definition['default'] : '';

        if ( 'checkbox' === $type ) {
            return in_array( $value, array( true, 1, '1', 'yes', 'on' ), true );
        }

        if ( 'color' === $type ) {
            return sanitize_hex_color( $value ) ?: $default;
        }

        if ( 'number' === $type ) {
            $min   = isset( $definition['min'] ) ? (int) $definition['min'] : 0;
            $max   = isset( $definition['max'] ) ? (int) $definition['max'] : 9999;
            $value = absint( $value );

            return ( $value < $min || $value > $max ) ? $default : $value;
        }

        if ( 'select' === $type ) {
            $choices = isset( $definition['choices'] ) ? $definition['choices'] : array();

            return in_array( $value, $choices, true ) ? $value : $default;
        }

        if ( 'url' === $type ) {
            return esc_url_raw( $value );
        }

        if ( 'textarea' === $type ) {
            if ( current_user_can( 'unfiltered_html' ) ) {
                return (string) $value;
            }

            return wp_kses_post( $value );
        }

        return sanitize_text_field( $value );
    }
}
