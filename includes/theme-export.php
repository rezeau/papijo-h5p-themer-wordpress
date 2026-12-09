<?php
/** Opt-in application entry point; no hooks or live service construction. */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/theme-transfer.php';
require_once __DIR__ . '/Transfer/class-export-service.php';
