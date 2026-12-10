<?php
/** Focused notices with real composition and memory-only stores; no CMS/database. */
if ( PHP_SAPI !== 'cli' ) { exit; }
$argv = array( __FILE__, 'missing' );
ob_start(); require dirname( __DIR__ ) . '/worker.php'; ob_end_clean();
use Papijo\H5PThemerWordPress\Plugin;
use Papijo\H5PThemerWordPress\Admin\Diagnostic_Notices;
use Papijo\H5PThemerWordPress\Profile\Profile_Storage_Admin;
use Papijo\H5PThemerWordPress\Storage\Owned\State_Storage_Admin;

function esc_attr( $text ) { return esc_html( $text ); }
function admin_url( $path ) { return 'https://fixture.invalid/wp-admin/' . $path; }
function add_query_arg( $args, $url ) { return $url . '?' . http_build_query( $args ); }
function wp_create_nonce( $action ) { return hash( 'sha256', 'notice-test:' . $action ); }
function wp_roles() { return (object) array( 'roles' => array( 'subscriber' => array( 'name' => 'Subscriber', 'capabilities' => array() ) ) ); }
function translate_user_role( $name ) { return $name; }
function wp_kses( $html, $allowed ) { return strip_tags( $html, '<a>' ); }
function notice_html( $renderer ) { ob_start(); $renderer->render(); return ob_get_clean(); }
$checks = 0;
function notice_check( $condition, $message ) { global $checks; ++$checks; if ( ! $condition ) { throw new RuntimeException( $message ); } }
class wpdb {}
$GLOBALS['wpdb'] = new wpdb();
$themes = new class implements Papijo\H5PThemerWordPress\Storage\Snapshot_Store {
    public $state; public $fault; public $reads = 0;
    public function read() { ++$this->reads; if ( $this->fault ) { throw new Papijo\H5PThemerWordPress\Storage\Storage_Exception( $this->fault ); } return $this->state; }
    public function compare_and_swap( $revision, array $next ) { throw new RuntimeException( 'Notice attempted a write' ); }
};
$themes->state = Papijo\H5PThemerWordPress\Storage\Schema::initial();
$state = new class {
    public $state = 'ready'; public $errors = array(); public $reads = 0;
    public function status() { ++$this->reads; return array( 'state' => $this->state, 'errors' => $this->errors ); }
    public function ensure_installed() { throw new RuntimeException( 'Notice attempted setup' ); }
};
$profile = clone $state;
foreach ( array( 'theme_store' => $themes, 'state_installation' => $state ) as $property => $value ) {
    $reflection = new ReflectionProperty( Plugin::class, $property ); $reflection->setAccessible( true ); $reflection->setValue( Plugin::instance(), $value );
}
$diagnostic = new Diagnostic_Notices( Plugin::instance()->compatibility() );
$state_notice = new State_Storage_Admin( static function () use ( $state ) { return $state; } );
$profile_notice = new Profile_Storage_Admin( static function () use ( $profile ) { return $profile; } );
$saved_options = $GLOBALS['pjh5pwp_options']; $saved_network = $GLOBALS['pjh5pwp_network']; $_GET = array();
$GLOBALS['menu'] = array();
$menu_controller = new Papijo\H5PThemerWordPress\Admin\Admin_Controller( static function () { throw new RuntimeException( 'Unexpected administration operation' ); } );
$menu_controller->menu();

foreach ( array( 'plugins', 'h5p_page_pjh5pwp-themes', 'settings_page_pjh5pwp-themes', 'contenu-h5p_page_pjh5pwp-themes', 'dashboard', 'profile', 'plugins_page_other', 'settings_page_pjh5pwp-themes-other', null ) as $screen ) {
    $GLOBALS['pjh5pwp_screen'] = $screen;
    $relevant = in_array( $screen, array( 'plugins', 'h5p_page_pjh5pwp-themes', 'settings_page_pjh5pwp-themes', 'contenu-h5p_page_pjh5pwp-themes' ), true );
    $html = notice_html( $diagnostic );
    notice_check( $relevant === ( strpos( $html, 'notice-warning' ) !== false ), 'Dependency warning screen scope' );
    if ( $relevant ) { notice_check( strpos( $html, 'Install or restore' ) !== false && strpos( $html, 'is-dismissible' ) === false, 'Unresolved dependency warning is actionable and retained' ); }
    $reads = $themes->reads + $state->reads + $profile->reads;
    $GLOBALS['pjh5pwp_can_manage'] = false;
    foreach ( array( $diagnostic, $state_notice, $profile_notice ) as $renderer ) { notice_check( notice_html( $renderer ) === '', 'Learner sees no notice' ); }
    notice_check( $reads === $themes->reads + $state->reads + $profile->reads, 'Unauthorized rendering cannot inspect storage' );
    $GLOBALS['pjh5pwp_can_manage'] = true;
    if ( ! $relevant ) {
        foreach ( array( $diagnostic, $state_notice, $profile_notice ) as $renderer ) { notice_check( notice_html( $renderer ) === '', 'Unrelated screen is quiet' ); }
        notice_check( $reads === $themes->reads + $state->reads + $profile->reads, 'Unrelated screen cannot inspect storage' );
    }
}
$GLOBALS['pjh5pwp_options']['active_plugins'][] = 'snordians-h5p-themer/snordians-h5p-themer.php';
foreach ( array( 'plugins', 'plugins-network', 'h5p_page_pjh5pwp-themes', 'settings_page_pjh5pwp-themes', 'dashboard' ) as $screen ) {
    $GLOBALS['pjh5pwp_screen'] = $screen;
    notice_check( ( strpos( $screen, '_page_pjh5pwp-themes' ) !== false ) === ( strpos( notice_html( $diagnostic ), 'SNORDIAN' ) !== false ), 'SNORDIAN retains narrower scope' );
}
$GLOBALS['pjh5pwp_options'] = $saved_options;
$GLOBALS['pjh5pwp_network_admin'] = true; $GLOBALS['pjh5pwp_multisite'] = true;
foreach ( array( 'plugins', 'plugins-network' ) as $screen ) {
    $GLOBALS['pjh5pwp_screen'] = $screen;
    foreach ( array( false, true ) as $allowed ) {
        $GLOBALS['pjh5pwp_can_manage_network'] = $allowed;
        $reads = $state->reads + $profile->reads;
        foreach ( array( $diagnostic, $state_notice, $profile_notice ) as $renderer ) { notice_check( $allowed === ( notice_html( $renderer ) !== '' ), 'Network notice requires network plugin capability' ); }
        notice_check( $reads === $state->reads + $profile->reads, 'Multisite notices never open setup storage' );
    }
}
$GLOBALS['pjh5pwp_network_admin'] = false; $GLOBALS['pjh5pwp_multisite'] = false; $GLOBALS['pjh5pwp_screen'] = 'plugins';
$dependency_only = notice_html( $diagnostic );
foreach ( array( 'owned_state_installation_required', 'owned_state_schema_unsupported', 'owned_state_legacy_unsupported', 'storage_environment_unsupported', 'storage_read_failed' ) as $fault ) {
    $themes->fault = $fault; $state->state = $fault === 'owned_state_legacy_unsupported' ? 'legacy_unsupported' : 'unavailable'; $state->errors = array( $fault );
    notice_check( notice_html( $diagnostic ) === $dependency_only, 'No duplicate state warning from theme diagnostics' );
    $html = notice_html( $state_notice );
    notice_check( substr_count( $html, 'pjh5pwp-state-storage' ) === 1 && strpos( $html, 'notice-warning' ) !== false && strpos( $html, 'is-dismissible' ) === false, 'One persistent contextual state warning' );
}
$state->state = 'ready'; $state->errors = array(); $themes->fault = 'storage_read_failed';
notice_check( notice_html( $diagnostic ) !== $dependency_only, 'Theme-only read error stays visible when state storage is healthy' );
$themes->fault = null; $themes->state = null;
notice_check( strpos( notice_html( $diagnostic ), 'Initialize theme storage' ) !== false, 'Theme initialization instructions retained' );
$themes->state = Papijo\H5PThemerWordPress\Storage\Schema::initial();
foreach ( array( array( $state_notice, $state, State_Storage_Admin::RESULT ), array( $profile_notice, $profile, Profile_Storage_Admin::RESULT ) ) as $case ) {
    list( $renderer, $storage, $result ) = $case;
    $storage->state = 'ready'; $_GET = array(); notice_check( notice_html( $renderer ) === '', 'Resolved storage warning disappears' );
    $_GET = array( $result => 'ready' ); notice_check( strpos( notice_html( $renderer ), 'notice-success is-dismissible' ) !== false, 'Setup success is dismissible' );
    $storage->state = 'absent'; notice_check( strpos( notice_html( $renderer ), 'notice-success' ) === false, 'URL success cannot hide unresolved warning' );
    $_GET = array(); $storage->state = 'ready';
}
$view = new Papijo\H5PThemerWordPress\Admin\Admin_View( 'https://fixture.invalid/wp-admin/' );
$status = array( 'state' => 'ready', 'data' => $themes->state, 'errors' => array() );
notice_check( strpos( $view->render( $status, 'overview', '', array(), array(), true ), 'notice-success is-dismissible' ) !== false, 'Theme success is dismissible' );
$transfer = new Papijo\H5PThemerWordPress\Admin\Transfer_View( 'https://fixture.invalid/wp-admin/' );
notice_check( strpos( $transfer->imported( 1 ), 'notice-success is-dismissible' ) !== false, 'Import success is dismissible' );
$roles = new Papijo\H5PThemerWordPress\Role\Role_Service( new class { public function read() { return null; } } );
$role_view = new Papijo\H5PThemerWordPress\Role\Role_View();
notice_check( strpos( $role_view->render( $roles, 'https://fixture.invalid/', 'committed' ), 'notice-success is-dismissible' ) !== false, 'Role success is dismissible' );
notice_check( strpos( $role_view->render( $roles, 'https://fixture.invalid/', 'failed' ), 'notice-error' ) !== false && strpos( $role_view->render( $roles, 'https://fixture.invalid/', 'failed' ), 'is-dismissible' ) === false, 'Role error remains visible' );
$permission = new Papijo\H5PThemerWordPress\Anonymous\Permission();
notice_check( strpos( $permission->render( 'https://fixture.invalid/', 'saved' ), 'notice-success is-dismissible' ) !== false, 'Anonymous permission success is dismissible' );
notice_check( strpos( $permission->render( 'https://fixture.invalid/', 'failed' ), 'Reload and review' ) !== false, 'Anonymous permission error stays actionable' );
notice_check( $GLOBALS['pjh5pwp_options'] === $saved_options && $GLOBALS['pjh5pwp_network'] === $saved_network, 'Notice rendering preserves all options' );
echo 'PASS focused notices: ' . $checks . " assertions; no WordPress bootstrap/database or setup writes.\n";
