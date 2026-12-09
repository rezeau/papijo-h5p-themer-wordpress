<?php
/** Inert production owned-storage definitions. @license GPL-3.0-or-later */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/Role/class-role-state.php';
require_once __DIR__ . '/Storage/Owned/class-state-schema.php';
require_once __DIR__ . '/Storage/Owned/class-legacy-guard.php';
require_once __DIR__ . '/Storage/Owned/class-state-connections.php';
require_once __DIR__ . '/Storage/Owned/class-state-table.php';
require_once __DIR__ . '/Storage/Owned/class-theme-store.php';
require_once __DIR__ . '/Storage/Owned/class-role-store.php';
require_once __DIR__ . '/Storage/Owned/class-state-installation.php';
require_once __DIR__ . '/Storage/Owned/class-state-storage-admin.php';
