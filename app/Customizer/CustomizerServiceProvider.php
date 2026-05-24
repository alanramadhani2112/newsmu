<?php

namespace NewsMuV2\Customizer;

use NewsMuV2\Design\BrandTokens;
use NewsMuV2\Support\ServiceProvider;
use WP_Customize_Color_Control;
use WP_Customize_Image_Control;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class CustomizerServiceProvider extends ServiceProvider {
    public function register() {
        add_action( 'customize_register', array( $this, 'registerCustomizer' ) );
        add_action( 'customize_preview_init', array( $this, 'enqueuePreview' ) );
    }

    public function registerCustomizer( $wp_customize ) {
        $wp_customize->add_panel( 'newsmu_v2_panel', array(
            'title'       => __( 'NewsMu V2', 'newsmu-v2' ),
            'description' => __( 'Original Muhammadiyah commercial news theme settings.', 'newsmu-v2' ),
            'priority'    => 30,
        ) );

        foreach ( SettingsRegistry::sections() as $sectionId => $section ) {
            $wp_customize->add_section( $sectionId, array(
                'title'       => $section['title'],
                'description' => isset( $section['description'] ) ? $section['description'] : '',
                'panel'       => 'newsmu_v2_panel',
            ) );
        }

        foreach ( SettingsRegistry::settings() as $setting ) {
            $this->registerSetting( $wp_customize, $setting );
            $this->registerControl( $wp_customize, $setting );
        }
    }

    public function enqueuePreview() {
        wp_enqueue_script(
            'newsmu-v2-customizer-preview',
            NEWSMU_V2_URI . '/assets/dist/js/customizer-preview.js',
            array( 'customize-preview' ),
            NEWSMU_V2_VERSION,
            true
        );

        wp_localize_script( 'newsmu-v2-customizer-preview', 'NewsMuV2Customizer', array(
            'option'  => NEWSMU_V2_OPTION,
            'schemes' => BrandTokens::schemes(),
            'fonts'   => BrandTokens::fontStacks(),
        ) );
    }

    private function registerSetting( $wp_customize, array $setting ) {
        $wp_customize->add_setting( $this->optionId( $setting['path'] ), array(
            'type'              => 'option',
            'default'           => $setting['default'],
            'transport'         => $this->transportFor( $setting['path'] ),
            'sanitize_callback' => $this->sanitizeCallback( $setting ),
        ) );
    }

    private function registerControl( $wp_customize, array $setting ) {
        $id   = $this->optionId( $setting['path'] );
        $type = $setting['type'];

        if ( 'color' === $type ) {
            $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array(
                'label'       => $setting['label'],
                'section'     => $setting['section'],
                'description' => isset( $setting['description'] ) ? $setting['description'] : '',
            ) ) );
            return;
        }

        if ( 'image' === $type ) {
            $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, array(
                'label'       => $setting['label'],
                'section'     => $setting['section'],
                'description' => isset( $setting['description'] ) ? $setting['description'] : '',
            ) ) );
            return;
        }

        $control = array(
            'type'        => $type,
            'label'       => $setting['label'],
            'section'     => $setting['section'],
            'description' => isset( $setting['description'] ) ? $setting['description'] : '',
        );

        if ( isset( $setting['choices'] ) ) {
            $control['choices'] = $setting['choices'];
        }

        if ( 'number' === $type ) {
            $control['input_attrs'] = array(
                'min' => isset( $setting['min'] ) ? $setting['min'] : 0,
                'max' => isset( $setting['max'] ) ? $setting['max'] : 9999,
            );
        }

        $wp_customize->add_control( $id, $control );
    }

    private function sanitizeCallback( array $setting ) {
        $type    = $setting['type'];
        $default = $setting['default'];

        if ( 'checkbox' === $type ) {
            return array( Sanitizers::class, 'checkbox' );
        }

        if ( 'text' === $type ) {
            return array( Sanitizers::class, 'text' );
        }

        if ( 'textarea' === $type ) {
            return array( Sanitizers::class, 'html' );
        }

        if ( 'url' === $type || 'image' === $type ) {
            return array( Sanitizers::class, 'url' );
        }

        if ( 'color' === $type ) {
            return static function ( $value ) use ( $default ) {
                return Sanitizers::color( $value ) ?: $default;
            };
        }

        if ( 'select' === $type ) {
            $allowed = array_keys( isset( $setting['choices'] ) ? $setting['choices'] : array() );

            return static function ( $value ) use ( $allowed, $default ) {
                return Sanitizers::select( $value, $allowed, $default );
            };
        }

        if ( 'number' === $type ) {
            $min = isset( $setting['min'] ) ? (int) $setting['min'] : 0;
            $max = isset( $setting['max'] ) ? (int) $setting['max'] : 9999;

            return static function ( $value ) use ( $min, $max, $default ) {
                return Sanitizers::number( $value, $min, $max, $default );
            };
        }

        return array( Sanitizers::class, 'text' );
    }

    private function optionId( $path ) {
        return NEWSMU_V2_OPTION . '[' . $path . ']';
    }

    private function transportFor( $path ) {
        $livePreviewPaths = array(
            'identity.logo_max_height',
            'brand.color_scheme',
            'brand.primary_color',
            'brand.secondary_color',
            'brand.accent_color',
            'brand.body_font',
            'brand.heading_font',
            'layout.container_width',
            'layout.border_radius',
            'footer.copyright_text',
        );

        return in_array( $path, $livePreviewPaths, true ) ? 'postMessage' : 'refresh';
    }
}
