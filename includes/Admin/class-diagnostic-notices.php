<?php
/**
 * Administrator-only, escaped diagnostics; no forms or mutations.
 *
 * @package Papijo\H5PThemerWordPress
 * @license GPL-3.0-or-later
 */

namespace Papijo\H5PThemerWordPress\Admin;

use Papijo\H5PThemerWordPress\Compatibility\Runtime_Policy;

defined( 'ABSPATH' ) || exit;

final class Diagnostic_Notices {

	private $policy;

	public function __construct( Runtime_Policy $policy ) {
		$this->policy = $policy;
	}

	public function render() {
		if ( ! current_user_can( is_network_admin() ? 'manage_network_plugins' : 'manage_options' ) ) {
			return;
		}
		$screen = get_current_screen();
		// WordPress derives the parent prefix from its translated menu title.
		$page_suffix = '_page_' . Admin_Controller::SLUG;
		$theme_page = $screen && substr( $screen->base, -strlen( $page_suffix ) ) === $page_suffix;
		if ( ! $theme_page && ( ! $screen || ! in_array( $screen->base, array( 'plugins', 'plugins-network' ), true ) ) ) { return; }
		$status = $this->policy->evaluate();
		foreach ( $status['blockers'] as $code ) {
			if ( 'snordian_active' === $code && ! $theme_page ) { continue; }
			$message = $this->message( $code );
			if ( '' !== $message ) {
				echo '<div class="notice notice-warning pjh5pwp-diagnostic"><p><strong>' . esc_html__( 'Papijo Appearance Manager for H5P', 'papijo-appearance-manager-for-h5p' ) . ':</strong> ' . esc_html( $message ) . '</p></div>';
			}
		}
		if ( $screen && 'plugins' === $screen->base ) {
			// Inspect only; never initialize or migrate from an administrator notice.
			if ( class_exists( 'wpdb', false ) && isset( $GLOBALS['wpdb'] ) && ! is_multisite() ) {
				$storage = \Papijo\H5PThemerWordPress\Plugin::instance()->storage_installation()->status();
				$this->storage_notice( $storage['state'] );
			}
		}
	}

	private function storage_notice( $state ) {
		if ( 'ready' === $state ) { return; }
		if ( 0 === strpos( $state, 'owned_state_' ) ) {
			// State_Storage_Admin owns the contextual state warning and retry action.
			return;
		}
		if ( in_array( $state, array( 'storage_environment_unsupported', 'storage_read_failed' ), true ) ) {
			// A shared connection failure is already explained by the state notice.
			// Preserve a theme-only read error when the state installation is healthy.
			$state_storage = \Papijo\H5PThemerWordPress\Plugin::instance()->state_installation()->status();
			if ( 'ready' !== $state_storage['state'] ) { return; }
		}
		switch ( $state ) {
			case 'absent':
				$link = '<a href="' . esc_url( menu_page_url( Admin_Controller::SLUG, false ) ) . '">' . esc_html__( 'Papijo Appearance Manager for H5P', 'papijo-appearance-manager-for-h5p' ) . '</a>';
				echo '<div class="notice notice-warning pjh5pwp-diagnostic"><p><strong>' . esc_html__( 'Papijo Appearance Manager for H5P — Setup required', 'papijo-appearance-manager-for-h5p' ) . '</strong></p><p>' . esc_html__( 'Theme storage has not been initialized. No data has been changed.', 'papijo-appearance-manager-for-h5p' ) . '</p><p>';
				/* translators: %s: link to the registered Papijo Appearance Manager for H5P administration page. */
				echo wp_kses( sprintf( esc_html__( 'To complete setup, go to H5P Content → %s and click Initialize theme storage.', 'papijo-appearance-manager-for-h5p' ), $link ), array( 'a' => array( 'href' => true ) ) );
				echo '</p><p>' . esc_html__( 'Initialization requires an explicit administrator action to protect existing data.', 'papijo-appearance-manager-for-h5p' ) . '</p></div>';
				return;
			case 'upgrade_required':
				$message = __( 'Theme storage requires an explicit schema upgrade. Existing data is preserved; no migration runs from this notice.', 'papijo-appearance-manager-for-h5p' ); break;
			case 'newer_storage_schema':
				$message = __( 'Theme storage belongs to a newer plugin schema. Writes are blocked and existing data is preserved.', 'papijo-appearance-manager-for-h5p' ); break;
			case 'unsupported_storage_schema':
				$message = __( 'No approved migration is registered for this theme-storage schema. Existing data is preserved; do not reinstall or reset it.', 'papijo-appearance-manager-for-h5p' ); break;
			case 'malformed_storage':
				$message = __( 'Theme storage is malformed. Reads do not repair it and writes are blocked. Preserve the existing option before investigating.', 'papijo-appearance-manager-for-h5p' ); break;
			case 'storage_write_unknown':
				$message = __( 'The theme-storage write outcome is uncertain. Reload and inspect the stored revision before retrying. Do not automatically restore an older snapshot.', 'papijo-appearance-manager-for-h5p' ); break;
			case 'storage_cache_failed':
				$message = __( 'The theme-storage write committed, but cache invalidation failed. Read the stored state again before another action; do not repeat the old write.', 'papijo-appearance-manager-for-h5p' ); break;
			case 'storage_write_failed':
				$message = __( 'The theme-storage write failed without committing. Existing data is preserved.', 'papijo-appearance-manager-for-h5p' ); break;
			case 'storage_conflict':
				$message = __( 'Theme storage changed concurrently. Reload the current revision before preparing another change.', 'papijo-appearance-manager-for-h5p' ); break;
			case 'migration_failed':
				$message = __( 'The theme-storage migration could not be prepared. Existing data is preserved; no destructive recovery was attempted.', 'papijo-appearance-manager-for-h5p' ); break;
			case 'storage_options_engine_unsupported':
				$message = Admin_Messages::text( $state ); break;
			case 'storage_environment_unsupported':
				$message = __( 'Papijo Appearance Manager for H5P storage requires a supported single-site private WordPress database connection. Its own state and Profile tables require InnoDB; WordPress options may use MyISAM. No WordPress table was changed.', 'papijo-appearance-manager-for-h5p' ); break;
			default:
				$message = __( 'Theme storage could not be verified. Existing data is preserved; initialization and recovery are not performed automatically.', 'papijo-appearance-manager-for-h5p' );
		}
		echo '<div class="notice notice-warning pjh5pwp-diagnostic"><p>' . esc_html__( 'Papijo Appearance Manager for H5P theme storage', 'papijo-appearance-manager-for-h5p' ) . ': ' . esc_html( $message ) . '</p></div>';
	}

	private function message( $code ) {
		switch ( $code ) {
			case 'h5p_missing':
				return __( 'The official H5P plugin is missing or unreadable. Install or restore the official H5P plugin, then activate it. H5P-specific functionality is unavailable; existing settings are preserved.', 'papijo-appearance-manager-for-h5p' );
			case 'h5p_inactive':
				return __( 'The official H5P plugin is installed but inactive. Activate it on the Plugins screen. H5P-specific functionality is unavailable; existing settings are preserved.', 'papijo-appearance-manager-for-h5p' );
			case 'h5p_core_unsupported':
				return __( 'This plugin supports H5P Core API exactly 1.28. Install a supported official H5P version. The installed API is unsupported or malformed; H5P-specific functionality is unavailable.', 'papijo-appearance-manager-for-h5p' );
			case 'h5p_capabilities_unverified':
				return __( 'The active H5P integration could not be verified. Restore a supported official H5P installation and check for conflicting overrides. Its loaded classes, public methods and script/style action emitters must match the supported official integration. H5P-specific functionality is unavailable.', 'papijo-appearance-manager-for-h5p' );
			case 'snordian_active':
				return __( "SNORDIAN's H5P Themer is active or its runtime markers are loaded. Papijo Appearance Manager for H5P runtime colors and Density are suspended to avoid simultaneous application. Administration remains available. Neither plugin nor its settings have been changed.", 'papijo-appearance-manager-for-h5p' );
			case 'multisite_deferred':
				return __( 'Multisite support is deferred. Use a supported single-site installation. Papijo Appearance Manager for H5P runtime colors and Density remain suspended on this installation.', 'papijo-appearance-manager-for-h5p' );
		}
		return '';
	}
}
