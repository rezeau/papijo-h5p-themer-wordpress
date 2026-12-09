<?php
/** Opt-in persistence application definitions, never automatic installation. */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/theme-transfer.php';
require_once __DIR__ . '/wordpress-storage.php';
require_once __DIR__ . '/Transfer/class-import-storage-compatibility.php';
require_once __DIR__ . '/Transfer/class-import-service.php';
