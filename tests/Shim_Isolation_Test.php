<?php
/**
 * The WP_CLI shim must not exist on ordinary requests.
 *
 * @package MammothWP\SelfTest
 */

namespace MammothWP\SelfTest\Tests;

use PHPUnit\Framework\TestCase;

final class Shim_Isolation_Test extends TestCase
{
    /**
     * Run the fixture in a clean PHP process (the PHPUnit bootstrap loads the shim).
     *
     * @param string $mode Empty for an ordinary request, "run" to start a self-test run.
     *
     * @return array<string,bool>
     */
    private function boot($mode = '')
    {
        $cmd    = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/Fixtures/boot_ordinary_request.php') . ' ' . escapeshellarg($mode);
        $output = (string) shell_exec($cmd); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.system_calls_shell_exec
        $data   = json_decode($output, true);

        $this->assertIsArray($data, 'Fixture did not return JSON: ' . $output);

        return $data;
    }

    public function test_ordinary_request_does_not_declare_wp_cli()
    {
        $data = $this->boot();

        $this->assertFalse($data['after_boot']);
        $this->assertFalse($data['utils']);
    }

    public function test_starting_a_run_makes_the_shim_available()
    {
        $data = $this->boot('run');

        $this->assertFalse($data['after_boot']);
        $this->assertTrue($data['after_run']);
        $this->assertTrue($data['is_stub']);
    }

    public function test_referencing_the_shim_class_declares_nothing()
    {
        $this->assertTrue(class_exists(\MammothWP\SelfTest\Wp_Cli_Shim::class));
        $this->assertStringNotContainsString('class WP_CLI', (string) file_get_contents(dirname(__DIR__) . '/src/Wp_Cli_Shim.php') // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
        );
    }
}
