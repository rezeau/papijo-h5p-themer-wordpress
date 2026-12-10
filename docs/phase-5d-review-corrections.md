# Phase 5D — administration notices and retained exceptions

> Public documentation projection: machine paths, private evidence references, local host/profile identifiers and verification fingerprints are replaced with placeholders. Technical findings and original checkpoint claims are retained; historical operator commands are records, not current deployment instructions. The private development original is preserved. Use CONTRIBUTING.md for current commands.

Development version remains **0.3.2**. The distribution slug and text domain remain
`papijo-appearance-manager-for-h5p`; WordPress.org reservation is still pending.
No installer, deployment, commit, push or publication was performed.

## Notice corrections

- Dependency/runtime diagnostics now require `manage_options` in site administration
  or `manage_network_plugins` in network administration. They appear only on the
  plugin administration page and Plugins screens. Unknown and unrelated screens
  return before policy/storage inspection. The SNORDIAN warning remains restricted
  to the plugin administration page.
- Duplicate-copy notices use the same capability/screen restrictions and appear
  through the site or network notice hook. Activation refusal remains independent
  of notice visibility, with both prior basenames protected.
- The dedicated State storage notice owns state-storage faults. Theme diagnostics
  no longer repeat those warnings. Shared connection failures are likewise delegated
  when State storage is unavailable; a theme-only read error remains visible when
  State storage is healthy. Theme-library initialization instructions are retained.
- Theme, import, role, anonymous-permission and storage-setup success notices use
  WordPress's `notice-success is-dismissible` presentation. Unresolved contextual
  warnings and actionable errors remain visible. Dismissal adds no persistent state;
  a result URL can show its feedback again after reload.
- Profile preference notices and the Profile validation/save lifecycle are unchanged.
  Profile-storage setup success presentation is included in the change above.

## Complete review-finding checklist

| WordPress.org finding | Correction or justified exception |
| --- | --- |
| Name similarity / third-party naming / inconsistent identity | Phase 5B changed current branding, menus, filename, slug, domain, tooling and fixtures to Papijo Appearance Manager for H5P, version 0.3.2. Repository and internal identifiers are preserved. Explicit slug reservation remains outstanding; no reviewer reply or upload was sent. |
| Guideline 11 administration notices | This phase adds contextual screen/capability gates, retains the narrower SNORDIAN warning, removes duplicate state warnings and makes appropriate successes dismissible without dismissal storage. |
| Nonces and user permissions | Phase 5C covers the three reported locations and equivalent verification paths: string checks, one request-boundary unslash, text sanitization, rejection on change, then existing-action verification. Strict validation, authorization and snapshot safeguards remain. |
| Read-only frontend appearance without a nonce | Retained exception: server-derived identity, same-origin/custom-header and exact-schema checks remain. Administration and anonymous player-grant paths keep their separate nonce/authorization requirements. |
| Reported unsafe SQL calls | `mysqli_errno()` and `mysqli_thread_id()` remain unchanged with narrow explanatory suppressions. They read numeric error/session diagnostics from a private connection and execute no SQL. Error text and additional SQL queries are not equivalent observations; public `wpdb` has no equivalent accessor identified in Phase 5A. Actual SQL remains in the existing WordPress database adapters. |
| Translation loader | `load_plugin_textdomain()` remains unchanged on `init`, priority 0, using the new text domain. It retains the plugin-local language path for independent GitHub distribution and future bundled catalogs; no catalogs currently ship. Directory language-pack behavior remains unchanged. |

The database wrapper, private connections, transactional storage code, nonce
processing, Profile preference code and translation composition root were not
modified in this phase. Historical releases, archives, manifests, hashes and
frozen fixtures retain their previous bytes. Only current development input
metadata is refreshed; this is not a new release manifest or build.

## Focused validation

- PHP syntax checks: **10 affected PHP files PASS**.
- `php -n tests/admin/notices.php`: **115 assertions PASS**. Coverage includes
  authorized/unauthorized site and network contexts, relevant/unrelated/unknown
  screens, translated parent routes and lookalike routes, the narrower SNORDIAN
  warning, storage deduplication, theme-only errors, success dismissal, resolution,
  forged success hints and no setup/option writes while rendering.
- Focused identity/activation suite: **9 tests PASS**, including both previous
  identities, both loading orders, active/network flags, exact target matching,
  the installed WordPress activation function, unrelated results and a duplicate
  notice visibility matrix that still refuses activation when the notice is hidden.
- Database wrapper/storage architecture and translation loader: byte-preservation
  checks PASS. New text-domain consistency, version and current allowlists are
  checked without building an archive. No broad regression suite or full Plugin
  Check was run.

## Phase 5E investigation record

These failures were reproduced **before Phase 5D edits** with the existing isolated
commands. They remain outstanding; Phase 5D does not repair or weaken their checks.

| Command | Baseline failure / investigation scope |
| --- | --- |
| `php -n tests/admin/run.php` | `Custom edit live metadata`: investigate preview/rendering input, filesystem readability and fixture expectations. |
| `php -n tests/profile/activation.php` | `Dependency classification: compatible`: investigate compatibility fixture/source assumptions before the composition/setup tests can run. |
| `php -n tests/owned-storage/activation.php` | Same dependency-classification failure inherited from the Profile activation harness. |
| `php -n tests/profile/preview.php` | `Preview payload exists`: investigate Profile preview rendering and fixed asset readability. |

Captured command outputs are retained privately in
`PRIVATE_EVIDENCE_OMITTED`. These are investigation
leads, not confirmed root causes. Focused notice fixtures avoid those unrelated
prerequisites and do not establish full rendering/composition acceptance.

The documented WordPress 6.5–6.8 reverse-activation limitation for the original
unguarded legacy copy remains. Minimum supported versions are unchanged.

**Stopped pending approval.**
