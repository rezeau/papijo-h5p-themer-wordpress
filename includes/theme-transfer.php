<?php
/** Opt-in pure transfer entry point. No bootstrap registration or persistence. */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/theme-domain.php';
require_once __DIR__ . '/Transfer/class-json-decoder.php';
require_once __DIR__ . '/Transfer/class-backdrop-adapter.php';
require_once __DIR__ . '/Transfer/class-theme-json.php';
require_once __DIR__ . '/Transfer/class-import-planner.php';
