<?php
/**
 * Plugin Name: Papijo Appearance Manager for H5P
 * Description: Customize supported H5P activities with Themes and independent Density preferences.
 * Version: 0.3.2
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: Joseph Rézeau (papijo)
 * Author URI: https://www.rezeau.org/
 * Text Domain: papijo-appearance-manager-for-h5p
 * Domain Path: /languages
 * License: GPL-3.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package Papijo\H5PThemerWordPress
 */

namespace Papijo\H5PThemerWordPress;

defined( 'ABSPATH' ) || exit;

// The original legacy copy has no guard: check both prior active identities,
// as well as detecting a copy which has already loaded in this request.
$pjh5pwp_legacy = array(
	'papijo-h5p-themer-wordpress/papijo-h5p-themer-wordpress.php',
	'papijo-h5p-themer/papijo-h5p-themer.php',
);
$pjh5pwp_duplicate = defined( 'PJH5PWP_FILE' );
foreach ( $pjh5pwp_legacy as $pjh5pwp_copy ) {
	$pjh5pwp_duplicate = $pjh5pwp_duplicate
		|| ( function_exists( 'get_option' ) && in_array( $pjh5pwp_copy, (array) get_option( 'active_plugins', array() ), true ) )
		|| ( function_exists( 'get_site_option' ) && array_key_exists( $pjh5pwp_copy, (array) get_site_option( 'active_sitewide_plugins', array() ) ) );
}
unset( $pjh5pwp_copy );
if ( $pjh5pwp_duplicate ) {
	$pjh5pwp_stop = static function () {
		wp_die( esc_html__( 'Deactivate the other Papijo Appearance Manager for H5P copy before activating this copy. Neither copy nor its saved settings has been changed.', 'papijo-appearance-manager-for-h5p' ) );
	};
	register_activation_hook( __FILE__, $pjh5pwp_stop );
	$pjh5pwp_notice = static function () {
		if ( ! current_user_can( is_network_admin() ? 'manage_network_plugins' : 'manage_options' ) ) { return; }
		$screen = get_current_screen();
		if ( ! $screen || ( ! in_array( $screen->base, array( 'plugins', 'plugins-network' ), true ) &&
			substr( $screen->base, -strlen( '_page_pjh5pwp-themes' ) ) !== '_page_pjh5pwp-themes' ) ) { return; }
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Papijo Appearance Manager for H5P did not load because another copy is active. Deactivate the other copy, then activate this copy. Saved settings are preserved.', 'papijo-appearance-manager-for-h5p' ) . '</p></div>';
	};
	add_action( 'admin_notices', $pjh5pwp_notice );
	add_action( 'network_admin_notices', $pjh5pwp_notice );
	unset( $pjh5pwp_legacy, $pjh5pwp_duplicate, $pjh5pwp_stop, $pjh5pwp_notice );
	return;
}
// WordPress 6.9+ validates requirements before including the activation target.
add_filter( 'validate_plugin_requirements', static function ( $result, $plugin ) {
	if ( in_array( $plugin, array(
		'papijo-h5p-themer-wordpress/papijo-h5p-themer-wordpress.php',
		'papijo-h5p-themer/papijo-h5p-themer.php',
	), true ) ) {
		return new \WP_Error( 'pjh5pwp_duplicate_copy', __( 'Deactivate Papijo Appearance Manager for H5P before activating the legacy copy. Saved settings are preserved.', 'papijo-appearance-manager-for-h5p' ) );
	}
	return $result;
}, 10, 2 );
unset( $pjh5pwp_legacy, $pjh5pwp_duplicate );

define( 'PJH5PWP_VERSION', '0.3.2' );
define( 'PJH5PWP_FILE', __FILE__ );

require_once __DIR__ . '/includes/Compatibility/class-wordpress-environment.php';
require_once __DIR__ . '/includes/Compatibility/class-hook-inspector.php';
require_once __DIR__ . '/includes/Compatibility/class-h5p-dependency.php';
require_once __DIR__ . '/includes/Compatibility/class-snordian-compatibility.php';
require_once __DIR__ . '/includes/Compatibility/class-runtime-policy.php';
require_once __DIR__ . '/includes/Admin/class-diagnostic-notices.php';
require_once __DIR__ . '/includes/class-plugin.php';
require_once __DIR__ . '/includes/theme-domain.php';
require_once __DIR__ . '/includes/wordpress-storage.php';
require_once __DIR__ . '/includes/administration.php';
require_once __DIR__ . '/includes/profiles.php';
require_once __DIR__ . '/includes/runtime-wordpress.php';

// Register activation at file load, rather than from a later WordPress action.
register_activation_hook( PJH5PWP_FILE, array( Plugin::class, 'activate' ) );
add_action( 'plugins_loaded', array( Plugin::class, 'boot' ), 20 );
