<?php

namespace NewsMuV2\Migration;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class MigrationAdminPage {
    /**
     * @var OptionsMigrator
     */
    private $migrator;

    public function __construct( OptionsMigrator $migrator = null ) {
        $this->migrator = $migrator ?: new OptionsMigrator();
    }

    public function render() {
        if ( ! current_user_can( 'edit_theme_options' ) ) {
            wp_die( esc_html__( 'You do not have permission to access this page.', 'newsmu-v2' ) );
        }

        $overwrite = ! empty( $_POST['newsmu_v2_overwrite'] );
        $result    = null;

        if ( isset( $_POST['newsmu_v2_migrate'] ) ) {
            check_admin_referer( 'newsmu_v2_migration', 'newsmu_v2_migration_nonce' );
            $result = $this->migrator->migrate( $overwrite );
        }

        $rows     = $this->migrator->preview( $overwrite );
        $unmapped = $this->migrator->unmappedLegacyKeys();
        ?>
        <div class="wrap nm-migration-page">
            <h1><?php esc_html_e( 'NewsMu V2 Migration', 'newsmu-v2' ); ?></h1>
            <?php $this->renderStyles(); ?>

            <?php if ( $result ) : ?>
                <div class="notice notice-success is-dismissible">
                    <p>
                        <?php
                        echo esc_html(
                            sprintf(
                                __( 'Migration finished: %1$d written, %2$d preserved, %3$d unchanged, %4$d manual, %5$d without legacy data.', 'newsmu-v2' ),
                                $result['written'],
                                $result['skipped'],
                                $result['unchanged'],
                                $result['manual'],
                                $result['no_source']
                            )
                        );
                        ?>
                    </p>
                </div>
            <?php endif; ?>

            <?php if ( ! $this->migrator->hasLegacyOptions() ) : ?>
                <div class="notice notice-warning">
                    <p><?php esc_html_e( 'No legacy newsmu_options data was found. The migration preview is still shown for reference.', 'newsmu-v2' ); ?></p>
                </div>
            <?php endif; ?>

            <div class="nm-migration-hero">
                <div>
                    <p class="nm-migration-eyebrow"><?php esc_html_e( 'Phase 5', 'newsmu-v2' ); ?></p>
                    <h2><?php esc_html_e( 'Legacy option migration with review-first workflow', 'newsmu-v2' ); ?></h2>
                    <p><?php esc_html_e( 'This tool maps safe NewsMu V1 settings into NewsMu V2, preserves existing V2 values by default, and flags legacy fields that need a future V2 feature or manual handling.', 'newsmu-v2' ); ?></p>
                </div>
                <div class="nm-migration-summary">
                    <span><?php echo esc_html( count( $rows ) ); ?></span>
                    <strong><?php esc_html_e( 'mapped targets', 'newsmu-v2' ); ?></strong>
                </div>
            </div>

            <form method="post">
                <?php wp_nonce_field( 'newsmu_v2_migration', 'newsmu_v2_migration_nonce' ); ?>

                <div class="nm-migration-actions">
                    <label>
                        <input type="checkbox" name="newsmu_v2_overwrite" value="1" <?php checked( $overwrite ); ?>>
                        <?php esc_html_e( 'Overwrite existing NewsMu V2 values', 'newsmu-v2' ); ?>
                    </label>
                    <button type="submit" name="newsmu_v2_migrate" value="1" class="button button-primary">
                        <?php esc_html_e( 'Run Migration', 'newsmu-v2' ); ?>
                    </button>
                </div>

                <table class="widefat fixed striped nm-migration-table">
                    <thead>
                        <tr>
                            <th><?php esc_html_e( 'Status', 'newsmu-v2' ); ?></th>
                            <th><?php esc_html_e( 'Legacy Source', 'newsmu-v2' ); ?></th>
                            <th><?php esc_html_e( 'V2 Target', 'newsmu-v2' ); ?></th>
                            <th><?php esc_html_e( 'Current', 'newsmu-v2' ); ?></th>
                            <th><?php esc_html_e( 'Proposed', 'newsmu-v2' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $rows as $row ) : ?>
                            <tr>
                                <td>
                                    <span class="<?php echo esc_attr( 'nm-status nm-status--' . $row['status'] ); ?>">
                                        <?php echo esc_html( $this->migrator->statusLabel( $row['status'] ) ); ?>
                                    </span>
                                </td>
                                <td>
                                    <strong><?php echo esc_html( $row['label'] ); ?></strong>
                                    <code><?php echo esc_html( $row['source'] ? $row['source'] : $row['sources'] ); ?></code>
                                </td>
                                <td><code><?php echo esc_html( $row['target'] ); ?></code></td>
                                <td><?php echo esc_html( $this->valueSummary( $row['current'] ) ); ?></td>
                                <td><?php echo esc_html( $this->valueSummary( $row['proposed'] ) ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </form>

            <?php if ( $unmapped ) : ?>
                <div class="nm-migration-unmapped">
                    <h2><?php esc_html_e( 'Legacy Keys Without V2 Target Yet', 'newsmu-v2' ); ?></h2>
                    <p><?php esc_html_e( 'These keys were found in the old option array but are intentionally not migrated until the matching V2 feature is implemented.', 'newsmu-v2' ); ?></p>
                    <div class="nm-key-list">
                        <?php foreach ( $unmapped as $key ) : ?>
                            <code><?php echo esc_html( $key ); ?></code>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    private function valueSummary( $value ) {
        if ( null === $value || '' === $value ) {
            return '-';
        }

        if ( is_bool( $value ) ) {
            return $value ? 'true' : 'false';
        }

        if ( is_array( $value ) ) {
            return implode( ', ', array_map( 'sanitize_text_field', $value ) );
        }

        $value = wp_strip_all_tags( (string) $value );
        $value = trim( preg_replace( '/\s+/', ' ', $value ) );

        if ( strlen( $value ) > 120 ) {
            $value = substr( $value, 0, 117 ) . '...';
        }

        return $value;
    }

    private function renderStyles() {
        ?>
        <style>
            .nm-migration-page {
                max-width: 1180px;
            }

            .nm-migration-hero {
                align-items: center;
                background: #ffffff;
                border: 1px solid #dcdcde;
                border-left: 4px solid #008a3d;
                display: flex;
                justify-content: space-between;
                margin: 18px 0;
                padding: 24px;
            }

            .nm-migration-hero h2 {
                font-size: 24px;
                margin: 4px 0 8px;
            }

            .nm-migration-eyebrow {
                color: #2c3688;
                font-weight: 700;
                letter-spacing: .04em;
                margin: 0;
                text-transform: uppercase;
            }

            .nm-migration-summary {
                background: #f6f7f7;
                border-radius: 8px;
                min-width: 150px;
                padding: 18px;
                text-align: center;
            }

            .nm-migration-summary span {
                color: #008a3d;
                display: block;
                font-size: 34px;
                font-weight: 800;
                line-height: 1;
            }

            .nm-migration-actions {
                align-items: center;
                background: #ffffff;
                border: 1px solid #dcdcde;
                display: flex;
                gap: 18px;
                justify-content: space-between;
                margin-bottom: 14px;
                padding: 16px;
            }

            .nm-migration-table code,
            .nm-key-list code {
                display: inline-block;
                margin-top: 6px;
            }

            .nm-status {
                border-radius: 999px;
                display: inline-block;
                font-size: 12px;
                font-weight: 700;
                padding: 4px 9px;
            }

            .nm-status--ready,
            .nm-status--written {
                background: #d1e7dd;
                color: #0a3622;
            }

            .nm-status--overwrite {
                background: #fff3cd;
                color: #664d03;
            }

            .nm-status--preserved,
            .nm-status--manual {
                background: #f8d7da;
                color: #58151c;
            }

            .nm-status--unchanged {
                background: #cff4fc;
                color: #055160;
            }

            .nm-status--no_source {
                background: #f0f0f1;
                color: #50575e;
            }

            .nm-migration-unmapped {
                background: #ffffff;
                border: 1px solid #dcdcde;
                margin-top: 18px;
                padding: 18px;
            }

            .nm-key-list {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }

            @media (max-width: 782px) {
                .nm-migration-hero,
                .nm-migration-actions {
                    align-items: stretch;
                    flex-direction: column;
                }

                .nm-migration-summary {
                    text-align: left;
                }
            }
        </style>
        <?php
    }
}
