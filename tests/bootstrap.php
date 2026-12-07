<?php
/**
 * PHPUnit bootstrap: a tiny in-memory WordPress stand-in (hooks, options,
 * WP_Error) so the package can be unit-tested without a WordPress install.
 *
 * @package MammothWP\SelfTest
 */

define('ABSPATH', sys_get_temp_dir() . '/');

require dirname(__DIR__) . '/src/Wp_Cli_Shim.php';
\MammothWP\SelfTest\Wp_Cli_Shim::load();
require __DIR__ . '/wp-stubs.php';
require dirname(__DIR__) . '/vendor/autoload.php';

// PHPUnit loads vendor/autoload.php before ABSPATH exists, so the guarded
// "files" entries returned early; load them again now.
