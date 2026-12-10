"""Focused early-bootstrap checks; no WordPress installation or database."""
from pathlib import Path
import subprocess
import unittest

ROOT = Path(__file__).resolve().parents[2]
ENTRY = ROOT / 'papijo-appearance-manager-for-h5p.php'
PRIOR = ('papijo-h5p-themer-wordpress/papijo-h5p-themer-wordpress.php',
         'papijo-h5p-themer/papijo-h5p-themer.php')

class IdentityTests(unittest.TestCase):
    def run_guard(self, active=False, loaded=False, network=False, prior=PRIOR[0], screen='plugins', administrator=True, network_admin=False, network_cap=False, visible=True):
        source = ENTRY.read_text().split("define( 'PJH5PWP_VERSION'", 1)[0]
        setup = r"""
define('ABSPATH', '/synthetic/');
$hooks = array();
function get_option($key, $fallback) { return ACTIVE ? array(PRIOR_COPY) : $fallback; }
function get_site_option($key, $fallback) { return NETWORK ? array(PRIOR_COPY => 1) : $fallback; }
function register_activation_hook($file, $callback) { $GLOBALS['hooks']['activation'] = $callback; }
function add_filter($hook, $callback, $priority, $args) { $GLOBALS["hooks"][$hook] = $callback; }
function add_action($hook, $callback) { $GLOBALS['hooks'][$hook] = $callback; }
function esc_html__($text, $domain) { if ($domain !== 'papijo-appearance-manager-for-h5p') { throw new \RuntimeException('domain'); } return $text; }
function is_network_admin() { return NETWORK_ADMIN; }
function current_user_can($cap) { return $cap === 'manage_network_plugins' ? NETWORK_CAP : ADMINISTRATOR; }
function get_current_screen() { return SCREEN === null ? null : (object)array('base'=>SCREEN); }
function wp_die($message) { throw new \RuntimeException($message); }
"""
        setup += 'define("SCREEN", ' + ('null' if screen is None else repr(screen)) + ');'
        for name, value in [('ADMINISTRATOR',administrator),('NETWORK_ADMIN',network_admin),('NETWORK_CAP',network_cap),('VISIBLE',visible)]:
            setup += 'define(' + repr(name) + ', ' + str(value).lower() + ');'
        setup += 'define("PRIOR_COPY", ' + repr(prior) + ');'
        setup += 'define("ACTIVE", %s); define("NETWORK", %s);' % (str(active).lower(), str(network).lower())
        if loaded:
            setup += "define('PJH5PWP_FILE', '/legacy.php');"
        script = '<?php ' + setup + '\n' + '?>' + source + "echo 'CONTINUE';"
        checks = r"""
if (isset($GLOBALS['hooks']['activation'])) {
    ob_start(); ($GLOBALS['hooks']['admin_notices'])(); $notice = ob_get_clean();
    if (VISIBLE ? strpos($notice, 'Deactivate') === false : $notice !== '') { exit(2); }
    if ($GLOBALS['hooks']['admin_notices'] !== $GLOBALS['hooks']['network_admin_notices']) { exit(4); }
    try { ($GLOBALS['hooks']['activation'])(); exit(3); }
    catch (\RuntimeException $e) { echo 'BLOCKED'; }
}
"""
        # Execute the bootstrap in a separate include so its return does not exit the harness.
        prefix, suffix = script.split('?>', 1)
        import tempfile
        with tempfile.TemporaryDirectory() as folder:
            path = Path(folder) / 'entry.php'
            path.write_text(suffix)
            result = subprocess.run(['php', '-n'], input=prefix + '\ninclude ' + repr(str(path).replace('\\','/')) + ';' + checks, text=True, capture_output=True)
        self.assertEqual(0, result.returncode, result.stderr)
        return result.stdout

    def test_clean(self):
        self.assertEqual('CONTINUE', self.run_guard())

    def test_legacy_loads_first(self):
        for prior in PRIOR:
            with self.subTest(prior=prior):
                self.assertEqual('BLOCKED', self.run_guard(active=True, loaded=True, prior=prior))

    def test_renamed_loads_first(self):
        for prior in PRIOR:
            with self.subTest(prior=prior):
                self.assertEqual('BLOCKED', self.run_guard(active=True, prior=prior))

    def test_network_legacy(self):
        for prior in PRIOR:
            with self.subTest(prior=prior):
                self.assertEqual('BLOCKED', self.run_guard(network=True, prior=prior))

    def test_loaded_copy(self):
        self.assertEqual('BLOCKED', self.run_guard(loaded=True))

    def test_unrelated_active_basenames(self):
        for prior in ('papijo-h5p-themer/other.php', 'papijo-h5p-themer-wordpress/other.php'):
            with self.subTest(prior=prior):
                self.assertEqual('CONTINUE', self.run_guard(active=True, network=True, prior=prior))


    def test_duplicate_notice_scope_never_weakens_activation_refusal(self):
        cases = [
            ('plugins', True, False, False, True),
            ('h5p_page_pjh5pwp-themes', True, False, False, True),
            ('settings_page_pjh5pwp-themes', True, False, False, True),
            ('contenu-h5p_page_pjh5pwp-themes', True, False, False, True),
            ('plugins', False, False, False, False),
            ('dashboard', True, False, False, False),
            ('profile', True, False, False, False),
            ('plugins_page_other', True, False, False, False),
            ('settings_page_pjh5pwp-themes-other', True, False, False, False),
            (None, True, False, False, False),
            ('plugins-network', False, True, True, True),
            ('plugins', False, True, True, True),
            ('plugins-network', True, True, False, False),
            ('dashboard', False, True, True, False),
        ]
        for prior in PRIOR:
            for screen, administrator, network_admin, network_cap, visible in cases:
                with self.subTest(prior=prior, screen=screen, network=network_admin, visible=visible):
                    self.assertEqual('BLOCKED', self.run_guard(active=True, prior=prior, screen=screen,
                        administrator=administrator, network_admin=network_admin, network_cap=network_cap, visible=visible))

    def test_exact_prior_activation_targets_and_unrelated_results(self):
        guard = ENTRY.read_text().split("define( 'PJH5PWP_VERSION'", 1)[0]
        setup = r"""<?php
        define('ABSPATH', '/synthetic/'); $filters = array();
        class WP_Error { public $code; function __construct($code,$message) { $this->code=$code; } }
        function __($text,$domain) { return $text; }
        function add_filter($name,$callback,$priority,$args) { $GLOBALS['filters'][$name]=$callback; }
        function get_option($name,$default=array()) { return array(); }
        function get_site_option($name,$default=array()) { return array(); }
        """
        checks = r"""
        $filter=$filters['validate_plugin_requirements'];
        foreach (array('papijo-h5p-themer-wordpress/papijo-h5p-themer-wordpress.php',
                      'papijo-h5p-themer/papijo-h5p-themer.php') as $prior) {
            $result=$filter(true,$prior);
            if (!($result instanceof WP_Error) || $result->code !== 'pjh5pwp_duplicate_copy') { exit(2); }
        }
        $previous=new WP_Error('previous','previous');
        foreach (array('other/other.php','papijo-h5p-themer/other.php',
                      'papijo-h5p-themer-wordpress/other.php',
                      'papijo-appearance-manager-for-h5p/papijo-appearance-manager-for-h5p.php') as $other) {
            if ($filter(true,$other) !== true || $filter($previous,$other) !== $previous) { exit(3); }
        }
        echo 'PASS';
        """
        import tempfile
        with tempfile.TemporaryDirectory() as folder:
            entry = Path(folder) / 'entry.php'
            entry.write_text(guard)
            result=subprocess.run(['php','-n'],input=setup+'\ninclude '+repr(str(entry).replace('\\','/'))+';'+checks,text=True,capture_output=True)
        self.assertEqual(0,result.returncode,result.stdout+result.stderr)
        self.assertEqual('PASS',result.stdout)

    def test_core_activation_rejects_legacy_before_include(self):
        # Use the installed WordPress activation implementation without bootstrapping it.
        import os
        core_path = os.environ.get('PJH5PWP_TEST_WORDPRESS_PLUGIN_API')
        if not core_path:
            self.skipTest('Set PJH5PWP_TEST_WORDPRESS_PLUGIN_API to a WordPress 6.9+ plugin API source file')
        core = Path(core_path).read_text(encoding='utf-8')
        start = core.index('function activate_plugin( ')
        activate = core[start:core.index('\n}', start) + 2]
        self.assertLess(activate.index('validate_plugin_requirements('), activate.index('plugin_sandbox_scrape('))
        self.assertIn("apply_filters( 'validate_plugin_requirements', true, $plugin )", core)
        guard = ENTRY.read_text().split("define( 'PJH5PWP_VERSION'", 1)[0]
        setup = r"""<?php
        define('ABSPATH', '/synthetic/');
        $filters = array(); $included = array();
        class WP_Error { public $code; function __construct($code, $message) { $this->code=$code; } }
        function __($text,$domain) { return $text; }
        function add_filter($name,$callback,$priority,$args) { $GLOBALS['filters'][$name]=$callback; }
        function get_option($name,$default=array()) { return array(); }
        function get_site_option($name,$default=array()) { return array(); }
        function plugin_basename($plugin) { return $plugin; }
        function is_multisite() { return false; }
        function validate_plugin($plugin) { return 0; }
        function is_wp_error($value) { return $value instanceof WP_Error; }
        function validate_plugin_requirements($plugin) { return ($GLOBALS['filters']['validate_plugin_requirements'])(true,$plugin); }
        function plugin_sandbox_scrape($plugin) { $GLOBALS['included'][]=$plugin; }
        function do_action(...$args) {}
        function update_option(...$args) {}
        """
        checks = r"""
        foreach (array('papijo-h5p-themer-wordpress/papijo-h5p-themer-wordpress.php',
                      'papijo-h5p-themer/papijo-h5p-themer.php') as $legacy) {
            $result=activate_plugin($legacy);
            if (!is_wp_error($result) || $result->code !== 'pjh5pwp_duplicate_copy' || $included !== array()) { exit(2); }
        }
        $prior=new WP_Error('prior','prior');
        if (($filters['validate_plugin_requirements'])($prior,'other/other.php') !== $prior) { exit(3); }
        foreach (array('other/other.php','papijo-h5p-themer-wordpress/other.php','papijo-h5p-themer/other.php') as $other) {
            if (activate_plugin($other) !== null) { exit(4); }
        }
        if ($included !== array('other/other.php','papijo-h5p-themer-wordpress/other.php','papijo-h5p-themer/other.php')) { exit(5); }
        echo 'PASS';
        """
        import tempfile
        with tempfile.TemporaryDirectory() as folder:
            entry = Path(folder) / 'entry.php'
            entry.write_text(guard)
            result = subprocess.run(['php', '-n'], input=setup + activate + '\ninclude ' + repr(str(entry).replace('\\','/')) + ';' + checks, text=True, capture_output=True)
        self.assertEqual(0, result.returncode, result.stdout + result.stderr)
        self.assertEqual('PASS', result.stdout)
