# 0.3.1 source preparation

Initial WordPress.org release preparation for Papijo's H5P Themer. The public
readme intentionally contains only the initial-release changelog entry.

Accepted changes include the refined distribution identity, literal gettext
strings and translated runtime statuses, anonymous loading-message clipping,
WordPress ingress URI/referrer unslashing, wp_parse_url compatibility and focused
Plugin Check compliance corrections. Justified PHPCS exceptions do not represent
repaired security vulnerabilities. Storage identifiers and preference semantics
remain unchanged. Detailed Phase 2 records and older release evidence are retained.

WordPress minimum 6.5; PHP minimum 7.4; Tested up to 7.2, based on maintainer-reported
Firefox acceptance on acceptance.example.test's WordPress 7.2 with H5P 1.17.10. No broader browser,
H5P-library or version-matrix certification is claimed. Existing supported-context,
readiness and WordPress 6.5-6.8 reverse legacy-activation limitations remain.

Source metadata is 0.3.1; controller cache versions are 0.3.1. No final installer,
tag, deployment or publication is produced in Phase 2G. Historical candidate and
input manifests are not overwritten. Final official Plugin Check is pending.

## Bundled editable custom Theme

Colorblind Friendly is an ordinary custom Theme seeded only when an administrator
explicitly initializes an absent Theme library. It inherits pinned Daylight,
starts unpublished and does not change the global default or Density preferences.
Existing libraries are never seeded or changed; edits and deliberate deletion
survive updates. Schema::initial() remains the empty-library primitive.
The name is not a certification of accessibility, WCAG compliance or suitability
for every color-vision deficiency or H5P activity.

## WordPress 7.2 acceptance and metadata finalization

9 December 2026: the maintainer reports all Phase 2I Firefox acceptance
scenarios PASS on acceptance.example.test: fresh install/activation, explicit Theme storage
initialization and Colorblind Friendly, Theme administration/live preview, H5P
administration playback, authenticated Profile/frontend playback, anonymous
selection/persistence/Restore defaults, and SNORDIAN suspension/restoration.
These are manual owner results, not an automated rerun or Codex reproduction.
Plugin Check reported only outdated_tested_upto_header before this correction.
Phase 2I-3 changes Tested up to and tested environment documentation to 7.2;
version 0.3.1, WordPress minimum 6.5 and PHP minimum 7.4 remain unchanged.
Only readme.txt is deployed to acceptance.example.test and acceptance.example.test, with private backups.
No database/settings changes, regression reruns or final installer rebuild.
The Phase 2I-1 ZIP remains the earlier acceptance candidate with 7.1 metadata.
The current source manifest is release-0.3.1-wp72-inputs.json; earlier frozen
release manifests remain historical. Final WordPress Plugin Check confirmation
is pending; no public repository operation or release is performed.


> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.
