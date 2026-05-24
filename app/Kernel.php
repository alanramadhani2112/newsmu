<?php

namespace NewsMuV2;

use NewsMuV2\Assets\AssetServiceProvider;
use NewsMuV2\Ads\AdsServiceProvider;
use NewsMuV2\Customizer\CustomizerServiceProvider;
use NewsMuV2\DemoContent\DemoContentServiceProvider;
use NewsMuV2\Design\DesignServiceProvider;
use NewsMuV2\Integrations\IntegrationServiceProvider;
use NewsMuV2\Migration\MigrationServiceProvider;
use NewsMuV2\SEO\SeoServiceProvider;
use NewsMuV2\Setup\SetupServiceProvider;
use NewsMuV2\Support\ServiceProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class Kernel {
    /**
     * @var self|null
     */
    private static $instance = null;

    /**
     * @var ServiceProvider[]
     */
    private $providers = array();

    public static function boot() {
        if ( null === self::$instance ) {
            self::$instance = new self();
            self::$instance->registerProviders();
            self::$instance->bootProviders();
        }

        return self::$instance;
    }

    public function option( $key = null, $default = null ) {
        $options = get_option( NEWSMU_V2_OPTION, array() );

        if ( ! is_array( $options ) ) {
            $options = array();
        }

        if ( null === $key ) {
            return $options;
        }

        $value = $this->arrayGet( $options, $key, null );

        if ( null !== $value && '' !== $value ) {
            return $value;
        }

        /**
         * Legacy fallback is intentionally centralized so templates do not know
         * how NewsMu V1 stored its options.
         */
        $legacy = apply_filters( 'newsmu_v2_legacy_option', null, $key );

        if ( null !== $legacy && '' !== $legacy ) {
            return $legacy;
        }

        return $default;
    }

    private function registerProviders() {
        $providerClasses = array(
            SetupServiceProvider::class,
            MigrationServiceProvider::class,
            DemoContentServiceProvider::class,
            DesignServiceProvider::class,
            AssetServiceProvider::class,
            CustomizerServiceProvider::class,
            IntegrationServiceProvider::class,
            SeoServiceProvider::class,
            AdsServiceProvider::class,
        );

        foreach ( $providerClasses as $providerClass ) {
            $provider = new $providerClass( $this );
            $provider->register();
            $this->providers[] = $provider;
        }
    }

    private function bootProviders() {
        foreach ( $this->providers as $provider ) {
            $provider->boot();
        }
    }

    private function arrayGet( array $array, $key, $default = null ) {
        if ( array_key_exists( $key, $array ) ) {
            return $array[ $key ];
        }

        foreach ( explode( '.', $key ) as $segment ) {
            if ( ! is_array( $array ) || ! array_key_exists( $segment, $array ) ) {
                return $default;
            }

            $array = $array[ $segment ];
        }

        return $array;
    }
}
