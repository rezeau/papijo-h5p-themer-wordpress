# Installation and updates — 0.3.2

## Identity transition (Phase 5B; deployment not authorized)

The development identity is **Papijo Appearance Manager for H5P**, version **0.3.2**;
slug/text domain `papijo-appearance-manager-for-h5p`, entry `papijo-appearance-manager-for-h5p.php`.
The slug remains provisional pending WordPress.org reservation. Current source
metadata is recorded in `development-inputs.json`; no 0.3.2 installer is produced.
Published 0.3.1 release files and historical evidence remain unchanged.

After separate deployment approval:

1. Back up files and the database; record Themes/publication/defaults/permissions,
   signed-in preferences and browser-local anonymous preferences.
2. Deactivate both prior identities, if installed:
   `papijo-h5p-themer-wordpress/papijo-h5p-themer-wordpress.php` and
   `papijo-h5p-themer/papijo-h5p-themer.php`, plus any standalone Anonymous companion.
   Do not reset or initialize existing data.
3. Install a separately approved ZIP rooted at `papijo-appearance-manager-for-h5p/` and activate
   `papijo-appearance-manager-for-h5p/papijo-appearance-manager-for-h5p.php`.
   WordPress does not transfer activation status between basenames.
4. Verify retained settings, signed-in Theme/Density, assets and supported playback.
   In the same browser, origin and site-home URL, verify anonymous preferences.
5. After acceptance remove inactive prior copies to prevent reactivation.
   Rollback requires deactivating the new copy before activating an old copy.
   Deactivation/deletion preserve settings; database recovery needs separate approval.

The new copy returns before constants/includes if either exact prior basename is
site/network active, or another copy has already defined `PJH5PWP_FILE`.
It rejects activation and gives deactivation instructions; neither copy is
changed automatically. Both ordinary loading orders remain protected.
On WordPress 6.9+, `validate_plugin_requirements` rejects activation of either
exact prior basename before target inclusion; unrelated results are preserved.
WordPress 6.5–6.8 lack this filter: reverse activation of the original unguarded
legacy copy remains unsafe. This limitation is retained; no broader activation
protection or minimum-version change is claimed. Direct inclusion bypasses validation.

Internal namespaces, constant names, hooks, storage keys/tables/options, schema,
capabilities, nonces, handles and browser preference keys are unchanged. GitHub
repository and local workspace retain `papijo-h5p-themer-wordpress`.
Existing old-domain catalogs need new-domain filenames/catalogs.

## Requirements

Use single-site WordPress 6.5+, PHP 7.4+, standard MySQL-backed wpdb/mysqli and
InnoDB for the plugin-owned State/Profile tables. WordPress options may use MyISAM
or InnoDB; they are never converted. Runtime checks require the qualified canonical
official H5P integration and Core API exactly 1.28. WordPress 7.2, H5P 1.17.10 and Firefox were used for local
manual acceptance on acceptance.example.test (maintainer-reported PASS). Other configurations are not automatically qualified.

## Install or update

1. Back up files/database. Verify the dedicated installer ZIP checksum.
2. Deactivate the standalone Anonymous companion if present; it is no longer needed
   and should not be active alongside the integrated main plugin. Remove obsolete
   companion development definitions from your own development configuration if used.
   Do not modify official H5P, its libraries/activities, SNORDIAN or unrelated data.
3. Upload the dedicated main-plugin ZIP or replace its plugin directory. Activate
   for a first installation. An ordinary code update must preserve compatible tables,
   custom Themes, role permissions and personal preferences; do not reset them.
4. Activation verifies/creates the empty plugin-owned State/Profile tables on a
   supported installation. Open H5P Content → Papijo Appearance Manager for H5P (Settings fallback
   if needed), then click Initialize theme storage only when the Theme library is absent.
   Schema/setup failures produce diagnostics; unsupported data is not silently repaired.
5. Configure global defaults, custom Themes/publication and own-Profile role permissions.
6. Optionally enable Allow anonymous visitors to select their H5P appearance. It
   defaults off and is independent of signed-in role permissions. See the
   [appearance guide](appearance-guide.md) for storage, controls and saved Core choices.
7. Refresh affected page/asset caches so the updated controller and metadata arrive
   together. Confirm the desired appearance in your own supported activities.

No companion preference migration or elaborate legacy migration is provided. Old
pre-F2 options/usermeta development formats are preserved and refused rather than
silently imported or deleted; use a backed-up fresh development installation if needed.
Deactivation and plugin deletion retain owned data. Theme color exports are not a
complete database backup. Import creates unpublished Themes after explicit review.

## SNORDIAN and scope

Active SNORDIAN/loaded markers suspend both Papijo Appearance Manager for H5P runtime dimensions and Profile
controls, preserving preferences. Administration and color transfer remain available.
Papijo Appearance Manager for H5P never changes SNORDIAN settings or activation. Select your desired themer
explicitly; installation must not deactivate SNORDIAN automatically.

Supported playback is qualified native same-origin iframe/DIV embedding and the
accepted official H5P administration viewer for authenticated users. External embeds,
multisite, arbitrary admin contexts, repeated IDs and new IDs after manifest generation
remain excluded. Up to 64 distinct IDs per page. Existing readiness deadlines and the
brief initial anonymous delay remain. See [README](../README.md) and
[release notes](release-notes-0.3.1.md); no broader compatibility is promised.

## Bundled editable custom Theme

Colorblind Friendly is an ordinary custom Theme seeded only when an administrator
explicitly initializes an absent Theme library. It inherits pinned Daylight,
starts unpublished and does not change the global default or Density preferences.
Existing libraries are never seeded or changed; edits and deliberate deletion
survive updates. Schema::initial() remains the empty-library primitive.
The name is not a certification of accessibility, WCAG compliance or suitability
for every color-vision deficiency or H5P activity.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
