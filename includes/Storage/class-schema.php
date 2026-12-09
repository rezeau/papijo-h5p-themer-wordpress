<?php
/** Versioned single-site WordPress data design; no option reads or writes. */
namespace Papijo\H5PThemerWordPress\Storage;

use Papijo\H5PThemerWordPress\Theme\Theme_Validator;
use Papijo\H5PThemerWordPress\Publication\Publication_Policy;

/** @license GPL-3.0-or-later */
final class Schema {
	const VERSION = 1;
	const OPTION  = 'pjh5pwp_theme_library';

	/** Unpersisted seed only; activation does not call or save this. */
	public static function initial() {
		return array( 'schema_version' => self::VERSION, 'revision' => 0,
			'settings' => array( 'schema_version' => 2, 'default_theme' => null ),
			'definitions' => array(), 'publication' => array( 'schema_version' => 1, 'themes' => array(
				'builtin:dark' => true, 'builtin:lavender' => true, 'builtin:mint' => true, 'builtin:sunset' => true,
			) ) );
	}


    /** Revision-zero seed for explicit absent-library initialization only; never activation or updates. */
    public static function initial_with_bundled_theme() {
        $state = self::initial();
        $state['definitions']['colorblind_friendly'] = array(
            'id' => 'colorblind_friendly',
            'label' => 'Colorblind Friendly',
            'description' => '',
            'base_preset' => array( 'id' => 'daylight', 'version' => 'moodle-478fed30d2a4' ),
            'colors' => array(
                '--h5p-theme-main-cta-base' => '#164A83',
                '--h5p-theme-main-cta-light' => '#1B5797',
                '--h5p-theme-main-cta-dark' => '#10385F',
                '--h5p-theme-contrast-cta' => '#FFFFFF',
                '--h5p-theme-contrast-cta-white' => '#164A83',
                '--h5p-theme-contrast-cta-light' => '#F3F7FC',
                '--h5p-theme-background' => '#F3F7FC',
                '--h5p-theme-alternative-base' => '#F3F7FC',
                '--h5p-theme-alternative-light' => '#F3F7FC',
                '--h5p-theme-alternative-dark' => '#DFEAF6',
                '--h5p-theme-alternative-darker' => '#D0E2F5',
                '--h5p-theme-text-primary' => '#172B4D',
                '--h5p-theme-text-third' => '#354054',
                '--h5p-theme-stroke-1' => '#64758B',
                '--h5p-theme-stroke-2' => '#64758B',
                '--h5p-theme-stroke-3' => '#64758B',
                '--h5p-theme-feedback-correct-main' => '#001A33',
                '--h5p-theme-feedback-correct-secondary' => '#F3F7FC',
                '--h5p-theme-feedback-correct-third' => '#7088A0',
                '--h5p-theme-feedback-incorrect-main' => '#331800',
                '--h5p-theme-feedback-incorrect-secondary' => '#FFF4E5',
                '--h5p-theme-feedback-incorrect-third' => '#B08055',
                '--h5p-theme-feedback-neutral-main' => '#172B4D',
                '--h5p-theme-feedback-neutral-secondary' => '#F3F7FC',
                '--h5p-theme-feedback-neutral-third' => '#64758B',
            ),
            'schema_version' => 2,
            // Existing definition metadata only; never a global or personal Density default.
            'density' => 'large',
        );
        $state['publication']['themes']['custom:colorblind_friendly'] = false;
        return $state;
    }

	public function validate( $state ) {
		$invalid = array( 'data' => null, 'errors' => array( 'invalid_library_schema' ) );
		if ( ! is_array( $state ) || count( $state ) !== 5 || ! isset( $state['schema_version'], $state['revision'], $state['settings'], $state['definitions'], $state['publication'] ) ||
			self::VERSION !== $state['schema_version'] || ! is_int( $state['revision'] ) || $state['revision'] < 0 ||
			! is_array( $state['settings'] ) || ! is_array( $state['definitions'] ) ) {
			return $invalid;
		}
		$settings = $state['settings'];
		if ( count( $settings ) !== 2 || ! isset( $settings['schema_version'] ) || 2 !== $settings['schema_version'] || ! array_key_exists( 'default_theme', $settings ) ) {
			return $invalid;
		}
		$errors    = array();
		$validator = new Theme_Validator();
		foreach ( $state['definitions'] as $id => $definition ) {
			$errors = array_merge( $errors, $validator->definition( $id, $definition )['errors'] );
		}
		$publication = new Publication_Policy();
		$errors = array_merge( $errors, $publication->validate( $state['publication'] )['errors'],
			$publication->global_eligible( $settings['default_theme'], $state['definitions'] )['errors'] );
		return array( 'data' => $errors ? null : $state, 'errors' => array_values( array_unique( $errors ) ) );
	}

	/** Storage adapters must enforce this on the exact revision being replaced. */
	public function transition( $before, $next ) {
		$valid = $this->validate( $next );
		if ( $valid['errors'] ) { return $valid; }
		$previous = array();
		if ( null === $before ) {
			if ( 0 !== $next['revision'] ) { return array( 'data' => null, 'errors' => array( 'invalid_initial_revision' ) ); }
		} else {
			$valid_before = $this->validate( $before );
			if ( $valid_before['errors'] ) { return $valid_before; }
			if ( PHP_INT_MAX === $before['revision'] || $next['revision'] !== $before['revision'] + 1 ) {
				return array( 'data' => null, 'errors' => array( 'invalid_next_revision' ) );
			}
			$previous = $before['definitions'];
		}
		$changed_ids = array_merge( array_diff( array_keys( $next['definitions'] ), array_keys( $previous ) ),
			array_diff( array_keys( $previous ), array_keys( $next['definitions'] ) ) );
		foreach ( $changed_ids as $id ) {
			$token = 'custom:' . $id;
			if ( ! array_key_exists( $token, $next['publication']['themes'] ) || false !== $next['publication']['themes'][ $token ] ) {
				return array( 'data' => null, 'errors' => array( 'creation_or_deletion_must_unpublish' ) );
			}
		}
		return $valid;
	}
}
