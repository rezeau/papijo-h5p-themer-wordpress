# Installation and updates — 0.3.1

## One-time identity transition (Phase 2A; deployment not authorized)

The distribution identity for 0.3.1 is **Papijo's H5P Themer**,
slug/text domain `papijo-h5p-themer`, entry `papijo-h5p-themer.php`.
Version headers and stable tag are 0.3.1 in development source. Slug
availability remains unconfirmed. Source input metadata is recorded separately; no final installer is produced.

After separate deployment approval:

1. Back up plugin files and the database; record Themes, publication, global defaults,
   role permissions, signed-in preferences and browser-local anonymous preferences.
2. Deactivate the old `papijo-h5p-themer-wordpress/papijo-h5p-themer-wordpress.php`
   plugin and any standalone Anonymous companion. Do not reset or initialize existing data.
3. Install the separately approved dedicated ZIP, rooted at `papijo-h5p-themer/`.
   Activate `papijo-h5p-themer/papijo-h5p-themer.php`. This is a manual identity
   transition: WordPress does not transfer activation status between basenames.
4. Verify retained Themes/publication/defaults/permissions and signed-in Theme/Density.
   In the same browser, origin and site-home URL, verify anonymous Theme/Density.
   Confirm assets and the accepted loading message; test one supported H5P activity.
5. After acceptance remove the inactive legacy directory to prevent reactivation.
   For rollback, deactivate the new copy before restoring/activating the old copy.
   Deactivation/deletion preserve settings; restore a database backup only through
   a separately agreed recovery procedure.

The renamed copy returns before constants/includes when the legacy basename is
active (including network-active), or when another copy's constants are loaded.
It shows an administrator notice and rejects its activation with instructions to
first deactivate the other copy. Neither copy is automatically deactivated/deleted.
This handles either normal active-plugin loading order. On WordPress 6.9+,
a validate_plugin_requirements filter rejects activation of the exact legacy
basename before WordPress includes it; unrelated plugin results are preserved.
WordPress 6.5-6.8 do not expose this filter, so reverse legacy activation remains
unsafe on those versions. This compatibility gap must be resolved before deployment
approval for the declared supported range. Direct inclusion bypasses validation.
Keep the legacy copy inactive during transition and remove it after acceptance.
Old-domain translation catalogs need new-domain filenames/catalogs.

Internal namespaces, constants, hooks, storage keys/tables/options, schema and
preference behavior are unchanged. The GitHub repository and local project paths
retain `papijo-h5p-themer-wordpress`. Historical evidence retains its original identity.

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
   supported installation. Open H5P Content → Papi Jo H5P Themes (Settings fallback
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

Active SNORDIAN/loaded markers suspend both Papi Jo runtime dimensions and Profile
controls, preserving preferences. Administration and color transfer remain available.
Papi Jo never changes SNORDIAN settings or activation. Select your desired themer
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
