<?php
/**
 * NewsMu V2 bootstrap.
 *
 * Keep this file intentionally small. Runtime behavior lives in app/.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'NEWSMU_V2_VERSION', '2.0.0-alpha.1' );
define( 'NEWSMU_V2_DIR', get_template_directory() );
define( 'NEWSMU_V2_URI', get_template_directory_uri() );
define( 'NEWSMU_V2_TEXT_DOMAIN', 'newsmu-v2' );
define( 'NEWSMU_V2_OPTION', 'newsmu_v2_options' );
define( 'NEWSMU_V2_LEGACY_OPTION', 'newsmu_options' );

require_once NEWSMU_V2_DIR . '/app/autoload.php';

NewsMuV2\Kernel::boot();
