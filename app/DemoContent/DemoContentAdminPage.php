<?php

namespace NewsMuV2\DemoContent;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class DemoContentAdminPage {
    /**
     * @var OfficialFeedImporter
     */
    private $importer;

    public function __construct( OfficialFeedImporter $importer = null ) {
        $this->importer = $importer ?: new OfficialFeedImporter();
    }

    public function render() {
        if ( ! current_user_can( 'edit_theme_options' ) ) {
            wp_die( esc_html__( 'You do not have permission to access this page.', 'newsmu-v2' ) );
        }

        $result = null;

        if ( isset( $_POST['newsmu_v2_import_demo'] ) ) {
            check_admin_referer( 'newsmu_v2_import_demo', 'newsmu_v2_import_demo_nonce' );
            $result = $this->importer->import( 10 );
        }

        ?>
        <div class="wrap nm-demo-content-page">
            <h1><?php esc_html_e( 'NewsMu Demo Content', 'newsmu-v2' ); ?></h1>
            <?php $this->styles(); ?>

            <?php if ( $result ) : ?>
                <div class="notice notice-success is-dismissible">
                    <p>
                        <?php
                        echo esc_html(
                            sprintf(
                                __( 'Import finished: %1$d created, %2$d updated, %3$d skipped.', 'newsmu-v2' ),
                                $result['created'],
                                $result['updated'],
                                $result['skipped']
                            )
                        );
                        ?>
                    </p>
                </div>
            <?php endif; ?>

            <div class="nm-demo-card">
                <p class="nm-demo-eyebrow"><?php esc_html_e( 'Phase 7', 'newsmu-v2' ); ?></p>
                <h2><?php esc_html_e( 'Official Muhammadiyah Feed Demo Importer', 'newsmu-v2' ); ?></h2>
                <p><?php esc_html_e( 'Import demo posts from the official Muhammadiyah RSS feed, assign editorial categories, generate local featured images, and retire the default Hello world post when it is still unchanged.', 'newsmu-v2' ); ?></p>

                <form method="post">
                    <?php wp_nonce_field( 'newsmu_v2_import_demo', 'newsmu_v2_import_demo_nonce' ); ?>
                    <button type="submit" name="newsmu_v2_import_demo" value="1" class="button button-primary">
                        <?php esc_html_e( 'Import Demo Posts', 'newsmu-v2' ); ?>
                    </button>
                </form>
            </div>

            <div class="nm-demo-card">
                <h2><?php esc_html_e( 'Categories Created', 'newsmu-v2' ); ?></h2>
                <div class="nm-demo-categories">
                    <?php foreach ( $this->importer->baseCategories() as $category ) : ?>
                        <span><?php echo esc_html( $category['name'] ); ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php
    }

    private function styles() {
        ?>
        <style>
            .nm-demo-content-page {
                max-width: 960px;
            }

            .nm-demo-card {
                background: #fff;
                border: 1px solid #dcdcde;
                border-left: 4px solid #008a3d;
                margin-top: 18px;
                padding: 24px;
            }

            .nm-demo-eyebrow {
                color: #2c3688;
                font-weight: 800;
                letter-spacing: .04em;
                margin: 0 0 6px;
                text-transform: uppercase;
            }

            .nm-demo-card h2 {
                font-size: 24px;
                margin: 0 0 8px;
            }

            .nm-demo-categories {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }

            .nm-demo-categories span {
                background: #f0f6f2;
                border: 1px solid #cfe8d8;
                border-radius: 999px;
                color: #0f5132;
                display: inline-flex;
                font-weight: 700;
                padding: 6px 10px;
            }
        </style>
        <?php
    }
}
