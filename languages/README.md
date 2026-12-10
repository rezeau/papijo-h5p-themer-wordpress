# Translations

Text domain: `papijo-appearance-manager-for-h5p`. Literal PHP gettext calls expose the current
administration, Profile and runtime interface strings to WordPress extraction.
Custom Theme names, identifiers and protocol values are not translated.

Runtime controllers receive PHP-translated, JSON-encoded strings on their existing
script tags. Parent-page closures retain those strings when handling H5P iframe
players; no iframe dependency on wp.i18n is introduced. Admin/Profile scripts use
their existing PHP message dictionaries. English fallbacks support isolated tests.

`load_plugin_textdomain()` is retained for independent GitHub distribution.
Catalog filenames must use this domain. No catalogs, actual translations or new
translation build toolchain are included. Translator/browser acceptance remains
necessary when a language catalog is supplied.
