<?php
/**
 * Boots the package like a consuming plugin on an ordinary web request and
 * reports whether a global WP_CLI class exists. Run in its own process by
 * Shim_Isolation_Test, because the PHPUnit bootstrap loads the shim itself.
 *
 * Usage: php boot_ordinary_request.php [run]
 *
 * @package MammothWP\SelfTest
 */

define('ABSPATH', sys_get_temp_dir() . '/');
define('WP_ENV', 'development');

require __DIR__ . '/../wp-stubs.php';
require dirname(__DIR__, 2) . '/vendor/autoload.php';
require dirname(__DIR__, 2) . '/bootstrap.php';

if (!function_exists('did_action')) {
    /** Minimal did_action(): the fixture fires hooks itself, after boot. */
    function did_action($name)
    {
        return 0;
    }
}

if (!function_exists('get_users')) {
    /** Administrator lookup used by Runner::ensure_user(). */
    function get_users($args = [])
    {
        return [1];
    }
}

if (!function_exists('wp_set_current_user')) {
    /** Current-user setter used by Runner::ensure_user(). */
    function wp_set_current_user($id)
    {
        return null;
    }
}

if (!function_exists('add_management_page')) {
    /** Menu registration stand-in; returns a screen hook suffix. */
    function add_management_page($title, $menu_title, $capability, $slug, $callback = null)
    {
        return 'tools_page_' . $slug;
    }
}

\MammothWP\SelfTest\Loader::boot();

foreach (['plugins_loaded', 'init', 'admin_init', 'admin_menu', 'rest_api_init', 'admin_enqueue_scripts'] as $hook) {
    'admin_enqueue_scripts' === $hook ? do_action($hook, 'index.php') : do_action($hook);
}

$out = ['after_boot' => class_exists('WP_CLI', false), 'utils' => function_exists('WP_CLI\\Utils\\format_items')];

if (isset($argv[1]) && 'run' === $argv[1]) {
    $registry = \MammothWP\SelfTest\Self_Test::instance()->registry();
    $registry->register('demo-plugin', __DIR__ . '/manifest.json');
    \MammothWP\SelfTest\Self_Test::instance()->runner()->run();
    $out['after_run'] = class_exists('WP_CLI', false);
    $out['is_stub']   = \MammothWP\SelfTest\Wp_Cli_Shim::is_stub();
}

echo json_encode($out); // phpcs:ignore WordPress.WP.AlternativeFunctions.json_encode_json_encode
