# Phase 2A identity implementation

## Final corrections and focused results

This section supersedes earlier preview-path and activation-risk findings below.

- Frozen historical checks now read byte-for-byte archived entry/README/manifest/
  candidate fixtures under tests/fixtures/releases, independently of current source.
  No published artifact/manifest/hash was edited; all historical assertions remain.
  Both previously failing historical release tests PASS.
- tests/worker.php allows the two integrated anonymous AJAX hooks and asserts that
  both routes share the dedicated Appearance_Endpoint::handle callback. It also
  allows the new validate_plugin_requirements filter. Runtime hook registration
  is unchanged. Missing-H5P scenario PASS (70 assertions); full runner then stops
  at Dependency classification: inactive because PHP is_readable reports false
  for the existing fixture, although file_get_contents reads it successfully.
- Correction to earlier diagnosis: dirname(__DIR__,2) in includes/Admin already
  resolves to the project root in PHP. Depth 3 was experimentally checked and
  reverted; it points outside the plugin. The existing preview.css is at depth 2.
  PHP reports is_file=true, is_readable=false and can read its 4923 bytes; UTF-8,
  NUL and closing-style checks pass. Thus both admin/profile preview checks still
  fail their original metadata/payload assertions due to environment readability,
  not a demonstrated path defect. No runtime readability check was weakened.
- Added an exact-legacy-basename validate_plugin_requirements filter. WordPress
  6.9+ invokes it before plugin_sandbox_scrape. Six focused guard tests PASS,
  including old-active/new activation rejection and actual extracted core
  activate_plugin flow rejecting legacy before inclusion. Unrelated targets and
  an existing unrelated WP_Error remain unchanged. No WP bootstrap or DB access.
- IMPORTANT: core marks this filter @since 6.9.0. Declared support is 6.5+.
  Reverse legacy activation on 6.5-6.8 is still a blocker requiring a separately
  approved fallback (or supported-version decision). No automatic deactivation.
- Correct invocation: php tests/runtime/admin-viewer.php
  WORDPRESS_ROOT/wp-content/plugins/h5p: PASS, 140 assertions.
- PHP lint PASS: entry, worker and preview renderer. Windows junction test deferred
  under the previously established environment permission restriction.

Modified: papijo-h5p-themer.php; tests/worker.php;
 tests/release/test_tooling.py; tests/release/test_identity.py;
 docs/public-source-allowlist.txt; docs/installation.md; this report.
Added five historical fixtures: g4-entry.php.txt, g4-README.md,
0.2.1-entry.php.txt, 0.2.1-inputs.json, 0.2.1-candidate.json.
Preview renderer has no net logic change. Identity/version/loading message retained.
No deployment, DB/public-checkout writes, commit, push, build or release.

## Follow-up review

Final active display name is now **Papijo's H5P Themer** (ASCII apostrophe).
Slug, entry, text domain and version are unchanged. Active header/readme/current
branding docs, diagnostics and fixtures/package expectations are updated.
Historical references below describe the preceding phase.

Correction: normal administrator activation of the legacy copy while the renamed
copy is active CAN trigger the documented conflict. WordPress activate_plugin()
loads the target through plugin_sandbox_scrape() before activation hooks. Proposed
minimal fix, not implemented: use validate_plugin_requirements to return WP_Error
for the legacy basename while the new copy is loaded, before target inclusion.
This requires a focused test of old-first/new-first activation and bulk activation.
No extra activation interception was implemented pending review.

Investigated failures:

- Release current-source audit expected 0.2.1/93 despite source 0.3.0/100: obsolete;
  corrected to 0.3.0/100, PASS. Synthetic archive count and public projection count
  corrected from 93 to 100, both PASS. Historical manifest counts remain untouched.
- Historical candidate/maintenance tests compare current source against frozen
  0.2.x hashes. Pre-existing obsolete test design. Propose separate historical
  snapshot tests from current-source audit; do not regenerate historical manifests
  or relax hashes. Frozen installer-name assertions now use the historical slug.
- Junction test: native creation failed (expected 0, got 1); environment permission
  restriction, not plugin behavior. Requires permitted junction creation to validate.
- tests/run.php hook inventory omits the two integrated anonymous appearance AJAX
  hooks registered by existing Anonymous/Appearance_Endpoint. Pre-existing obsolete
  allowlist; propose add the two exact expected hooks with callback assertions.
- Admin Custom edit live metadata and Profile Preview payload exists: both trace
  to Theme_Preview::document reading dirname(__DIR__,2)/assets/css/preview.css,
  which resolves to includes/assets/css/preview.css (absent); root assets file
  exists. Pre-existing functional defect; identity changes there only altered
  translation domain literals. Propose dirname(__DIR__,3), then rerun those two
  checks before any deployment. No functional correction implemented.
- admin-viewer direct invocation exits 1 because argv[1] (official H5P source
  directory) is required. Invocation error, not a regression. Native acceptance
  remains unrun; no site bootstrap/database access attempted.

Focused validation: three edited PHP files lint clean; five guard checks PASS;
current audit, deterministic ZIP metadata and public projection tests PASS.
No deployment, database/public-checkout changes, version bump or release.

External identity is Papi Jo H5P Themer, slug/text domain papijo-h5p-themer,
entry papijo-h5p-themer.php (renamed from papijo-h5p-themer-wordpress.php).
Version stays 0.3.0 pending release finalization. No new manifests or artifacts.
The canonical ZIP allowlist digest was updated; membership remains 100 files.

Internal namespaces, constants, prefixes, schemas, tables, options, preference
keys, actions, nonces, capabilities and handles remain unchanged. Only external
identity literals changed in existing includes/fixtures. Loading-message behavior
was not edited. Repository/local paths and historical evidence are preserved.

The early guard checks loaded PJH5PWP_FILE and the legacy basename in active_plugins
and active_sitewide_plugins. A conflict skips new constants/includes, registers
an actionable activation failure and shows an administrator notice. Neither copy
is deactivated/deleted. Both ordinary active-plugin loading orders are covered.
An unmodified old entry cannot reciprocate: directly including/programmatically
activating it after the new copy executes remains unsafe. Remove the inactive old
copy after acceptance; follow the manual transition in installation.md.

Validation:

- PASS: syntax checks of all 23 modified PHP files.
- PASS: read-only identity/package audit, 100 files, retained version 0.3.0.
- PASS: five guard tests, including activation rejection and notice.
- PASS: existing header/version-attack test and attachment regression (46 assertions).
- Existing release suite: 33 tests, 3 failures/3 errors. Three errors expect 0.2.1
  against current 0.3.0; two failures expect 93 files against current 100; one
  Windows junction creation failure under current permissions. Left out of scope.
- Existing tests/run.php failed hook inventory; tests/admin/run.php failed Custom
  edit live metadata; tests/profile/preview.php failed Preview payload exists.
  Baseline status has not been established; these assertions were not changed.
- Direct tests/runtime/admin-viewer.php invocation exited 1 without output.

No deployment, database changes, public checkout updates, commits, pushes or
releases performed. Slug availability remains unconfirmed. Regression failures
and the legacy-reactivation limitation need review before deployment approval.
Then back up, deactivate old, install/activate new, verify retained Themes/defaults/
permissions and authenticated/anonymous appearance, accept, and remove inactive old.
Rollback requires deactivating new before activating old. No settings migration.

Files modified (including renamed entry):

- `CONTRIBUTING.md`
- `README.md`
- `docs/installation.md`
- `docs/public-source-allowlist.txt`
- `docs/public-source-preparation.md`
- `docs/release-preparation.md`
- `docs/release-tooling.md`
- `docs/release-zip-allowlist.txt`
- `includes/Admin/class-admin-controller.php`
- `includes/Admin/class-admin-messages.php`
- `includes/Admin/class-admin-view.php`
- `includes/Admin/class-diagnostic-notices.php`
- `includes/Admin/class-theme-preview.php`
- `includes/Admin/class-transfer-view.php`
- `includes/Anonymous/class-permission.php`
- `includes/Profile/class-profile-controller.php`
- `includes/Profile/class-profile-preview.php`
- `includes/Profile/class-profile-storage-admin.php`
- `includes/Role/class-role-view.php`
- `includes/Runtime/class-theme-attachment.php`
- `includes/Storage/Owned/class-state-storage-admin.php`
- `includes/class-plugin.php`
- `languages/README.md`
- `papijo-h5p-themer.php`
- `readme.txt`
- `tests/admin/render-fixtures.php`
- `tests/admin/run.php`
- `tests/admin/wordpress-doubles.php`
- `tests/profile/activation-wordpress.php`
- `tests/profile/preview.php`
- `tests/release/test_tooling.py`
- `tests/runtime/admin-viewer.php`
- `tests/runtime/attachment.php`
- `tests/worker.php`
- `tools/release_common.py`

Added: tests/release/test_identity.py and this report.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
