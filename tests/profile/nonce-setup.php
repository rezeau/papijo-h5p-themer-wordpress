<?php
/** Focused setup nonce boundaries; fake installer, no WordPress bootstrap or database. */
if ( PHP_SAPI !== 'cli' ) { exit; }
require dirname( __DIR__ ) . '/admin/wordpress-doubles.php';
require dirname( __DIR__, 2 ) . '/includes/Profile/class-profile-storage-admin.php';
require dirname( __DIR__, 2 ) . '/includes/Storage/Owned/class-state-storage-admin.php';

function admin_url( $path ) { return 'https://fixture.invalid/wp-admin/' . $path; }
$checks = 0;
function verify_setup( $condition, $message ) {
    global $checks;
    ++$checks;
    if ( ! $condition ) { throw new RuntimeException( $message ); }
}
foreach ( array(
    Papijo\H5PThemerWordPress\Profile\Profile_Storage_Admin::class,
    Papijo\H5PThemerWordPress\Storage\Owned\State_Storage_Admin::class,
) as $class ) {
    $installer = new class {
        public $writes = 0;
        public function ensure_installed() { ++$this->writes; return array( 'state' => 'ready' ); }
    };
    $factory_calls = 0;
    $admin = new $class( static function () use ( $installer, &$factory_calls ) { ++$factory_calls; return $installer; } );
    $nonce = wp_create_nonce( $class::ACTION );
    $_SERVER['REQUEST_METHOD'] = 'POST';
    foreach ( array( null, array(), 17, '', 'expired', wp_create_nonce( 'wrong-action' ),
                     ' ' . $nonce, $nonce . "\n", '<b>' . $nonce . '</b>', '%41' . $nonce,
                     $nonce . '\\' ) as $token ) {
        $_POST = array( $class::NONCE => is_string( $token ) ? addslashes( $token ) : $token );
        $unslash_before = count( $GLOBALS['nonce_unslash_seen'] ?? array() );
        try { $admin->retry(); throw new LogicException( 'Expected denial' ); }
        catch ( RuntimeException $error ) { verify_setup( $error->getMessage() === 'wp_die:403', 'Nonce denied' ); }
        verify_setup( $factory_calls === 0 && $installer->writes === 0, 'Denied nonce cannot reach installer' );
        verify_setup( count( $GLOBALS['nonce_unslash_seen'] ?? array() ) - $unslash_before === ( is_string( $token ) ? 1 : 0 ), 'Nonce unslashed exactly once after type gate' );
    }
    $_POST = array();
    try { $admin->retry(); throw new LogicException( 'Expected missing nonce denial' ); }
    catch ( RuntimeException $error ) { verify_setup( $error->getMessage() === 'wp_die:403', 'Missing nonce denied' ); }
    $_POST = array( $class::NONCE => $nonce );
    $GLOBALS['pjh5pwp_test_cap'] = false;
    try { $admin->retry(); throw new LogicException( 'Expected capability denial' ); }
    catch ( RuntimeException $error ) { verify_setup( $error->getMessage() === 'wp_die:403', 'Capability denied' ); }
    $GLOBALS['pjh5pwp_test_cap'] = true;
    verify_setup( $factory_calls === 0 && $installer->writes === 0, 'Rejected requests cannot write' );
    try { $admin->retry(); throw new LogicException( 'Expected redirect' ); }
    catch ( Pjh5pwp_Test_Redirect $redirect ) {
        verify_setup( $factory_calls === 1 && $installer->writes === 1, 'Valid token reaches installer exactly once' );
        verify_setup( $GLOBALS['pjh5pwp_test_redirect'][1] === 303, 'Existing redirect contract retained' );
    }
}
echo 'PASS setup nonce boundaries: ' . $checks . " assertions; no CMS/database.\n";
