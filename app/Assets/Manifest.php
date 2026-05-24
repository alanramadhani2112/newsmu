<?php

namespace NewsMuV2\Assets;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class Manifest {
    /**
     * @var array|null
     */
    private $manifest = null;

    public function asset( $entry, $fallback ) {
        $manifest = $this->load();

        if ( isset( $manifest[ $entry ]['file'] ) ) {
            return NEWSMU_V2_URI . '/assets/dist/' . ltrim( $manifest[ $entry ]['file'], '/' );
        }

        return NEWSMU_V2_URI . '/' . ltrim( $fallback, '/' );
    }

    private function load() {
        if ( null !== $this->manifest ) {
            return $this->manifest;
        }

        $file = NEWSMU_V2_DIR . '/assets/dist/manifest.json';

        if ( ! file_exists( $file ) ) {
            $this->manifest = array();
            return $this->manifest;
        }

        $decoded = json_decode( file_get_contents( $file ), true );
        $this->manifest = is_array( $decoded ) ? $decoded : array();

        return $this->manifest;
    }
}
