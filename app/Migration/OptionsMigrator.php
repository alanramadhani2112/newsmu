<?php

namespace NewsMuV2\Migration;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class OptionsMigrator {
    /**
     * @var LegacyOptions
     */
    private $legacy;

    public function __construct( LegacyOptions $legacy = null ) {
        $this->legacy = $legacy ?: new LegacyOptions();
    }

    public function hasLegacyOptions() {
        return count( $this->legacy->all() ) > 0;
    }

    public function preview( $overwrite = false ) {
        $rows = array();

        foreach ( $this->legacy->definitions() as $definition ) {
            $proposal = $this->legacy->proposalForDefinition( $definition );
            $current  = $this->currentOptionValue( $definition['target'] );

            $rows[] = $this->buildOptionRow( $definition, $proposal, $current, $overwrite );
        }

        foreach ( $this->legacy->mediaDefinitions() as $definition ) {
            $rows[] = $this->buildMediaRow( $definition, $overwrite );
        }

        return $rows;
    }

    public function migrate( $overwrite = false ) {
        $options = get_option( NEWSMU_V2_OPTION, array() );

        if ( ! is_array( $options ) ) {
            $options = array();
        }

        $result = array(
            'written'     => 0,
            'skipped'     => 0,
            'unchanged'   => 0,
            'manual'      => 0,
            'no_source'   => 0,
            'option_rows' => array(),
            'media_rows'  => array(),
        );

        foreach ( $this->legacy->definitions() as $definition ) {
            $proposal = $this->legacy->proposalForDefinition( $definition );
            $current  = $this->currentOptionValue( $definition['target'], $options );
            $row      = $this->buildOptionRow( $definition, $proposal, $current, $overwrite );

            if ( 'ready' === $row['status'] || 'overwrite' === $row['status'] ) {
                $options[ $definition['target'] ] = $proposal['value'];
                $result['written']++;
                $row['status'] = 'written';
            } elseif ( 'unchanged' === $row['status'] ) {
                $result['unchanged']++;
            } elseif ( 'no_source' === $row['status'] ) {
                $result['no_source']++;
            } else {
                $result['skipped']++;
            }

            $result['option_rows'][] = $row;
        }

        update_option( NEWSMU_V2_OPTION, $options );

        foreach ( $this->legacy->mediaDefinitions() as $definition ) {
            $row = $this->buildMediaRow( $definition, $overwrite );

            if ( 'ready' === $row['status'] || 'overwrite' === $row['status'] ) {
                $this->writeMediaTarget( $definition['target'], $row['attachment_id'] );
                $result['written']++;
                $row['status'] = 'written';
            } elseif ( 'unchanged' === $row['status'] ) {
                $result['unchanged']++;
            } elseif ( 'no_source' === $row['status'] ) {
                $result['no_source']++;
            } elseif ( 'manual' === $row['status'] ) {
                $result['manual']++;
            } else {
                $result['skipped']++;
            }

            $result['media_rows'][] = $row;
        }

        return $result;
    }

    public function unmappedLegacyKeys() {
        $legacy = $this->legacy->all();
        $mapped = $this->legacy->sourceKeys();
        $keys   = array();

        foreach ( array_keys( $legacy ) as $key ) {
            if ( ! in_array( $key, $mapped, true ) ) {
                $keys[] = $key;
            }
        }

        sort( $keys );

        return $keys;
    }

    public function statusLabel( $status ) {
        $labels = array(
            'ready'     => __( 'Ready', 'newsmu-v2' ),
            'overwrite' => __( 'Will overwrite', 'newsmu-v2' ),
            'written'   => __( 'Migrated', 'newsmu-v2' ),
            'preserved' => __( 'Preserved', 'newsmu-v2' ),
            'unchanged' => __( 'Unchanged', 'newsmu-v2' ),
            'manual'    => __( 'Manual', 'newsmu-v2' ),
            'no_source' => __( 'No legacy data', 'newsmu-v2' ),
        );

        return isset( $labels[ $status ] ) ? $labels[ $status ] : $status;
    }

    private function buildOptionRow( array $definition, array $proposal, array $current, $overwrite ) {
        $row = array(
            'kind'         => 'option',
            'label'        => $definition['label'],
            'target'       => $definition['target'],
            'sources'      => implode( ', ', $definition['sources'] ),
            'source'       => $proposal['source'],
            'current'      => $current['value'],
            'proposed'     => $proposal['value'],
            'has_current'  => $current['has_value'],
            'has_proposed' => $proposal['found'],
            'status'       => 'no_source',
        );

        if ( ! $proposal['found'] || null === $proposal['value'] || '' === $proposal['value'] ) {
            return $row;
        }

        if ( $current['has_value'] && $current['value'] === $proposal['value'] ) {
            $row['status'] = 'unchanged';
            return $row;
        }

        if ( $current['has_value'] && ! $overwrite ) {
            $row['status'] = 'preserved';
            return $row;
        }

        $row['status'] = $current['has_value'] ? 'overwrite' : 'ready';

        return $row;
    }

    private function buildMediaRow( array $definition, $overwrite ) {
        $source = $this->firstMediaSource( $definition );
        $row    = array(
            'kind'          => 'media',
            'label'         => $definition['label'],
            'target'        => $definition['target'],
            'sources'       => implode( ', ', $definition['sources'] ),
            'source'        => $source['source'],
            'current'       => $this->currentMediaValue( $definition['target'] ),
            'proposed'      => $source['value'],
            'attachment_id' => 0,
            'has_current'   => false,
            'has_proposed'  => false,
            'status'        => 'no_source',
        );

        $row['has_current'] = ! empty( $row['current'] );

        if ( ! $source['found'] ) {
            return $row;
        }

        $attachmentId = attachment_url_to_postid( $source['value'] );

        $row['attachment_id'] = absint( $attachmentId );
        $row['has_proposed']  = $row['attachment_id'] > 0;

        if ( ! $row['has_proposed'] ) {
            $row['status'] = 'manual';
            return $row;
        }

        if ( $row['has_current'] && (int) $row['current'] === (int) $row['attachment_id'] ) {
            $row['status'] = 'unchanged';
            return $row;
        }

        if ( $row['has_current'] && ! $overwrite ) {
            $row['status'] = 'preserved';
            return $row;
        }

        $row['status'] = $row['has_current'] ? 'overwrite' : 'ready';

        return $row;
    }

    private function currentOptionValue( $target, array $options = null ) {
        if ( null === $options ) {
            $options = get_option( NEWSMU_V2_OPTION, array() );
        }

        if ( ! is_array( $options ) ) {
            $options = array();
        }

        return array(
            'has_value' => array_key_exists( $target, $options ) && '' !== $options[ $target ],
            'value'     => array_key_exists( $target, $options ) ? $options[ $target ] : null,
        );
    }

    private function firstMediaSource( array $definition ) {
        $legacy = $this->legacy->all();

        foreach ( $definition['sources'] as $source ) {
            if ( array_key_exists( $source, $legacy ) && '' !== $legacy[ $source ] ) {
                return array(
                    'found'  => true,
                    'source' => $source,
                    'value'  => esc_url_raw( $legacy[ $source ] ),
                );
            }
        }

        return array(
            'found'  => false,
            'source' => '',
            'value'  => '',
        );
    }

    private function currentMediaValue( $target ) {
        if ( 'theme_mod.custom_logo' === $target ) {
            return absint( get_theme_mod( 'custom_logo' ) );
        }

        if ( 'core.site_icon' === $target ) {
            return absint( get_option( 'site_icon' ) );
        }

        return 0;
    }

    private function writeMediaTarget( $target, $attachmentId ) {
        $attachmentId = absint( $attachmentId );

        if ( ! $attachmentId ) {
            return;
        }

        if ( 'theme_mod.custom_logo' === $target ) {
            set_theme_mod( 'custom_logo', $attachmentId );
            return;
        }

        if ( 'core.site_icon' === $target ) {
            update_option( 'site_icon', $attachmentId );
        }
    }
}
