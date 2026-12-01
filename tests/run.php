<?php
/**
 * Minimal test runner. Usage: wp eval-file tests/run.php [filter]
 *
 * @package TailPress
 */

global $tp_failures, $tp_passes;
$tp_failures = 0;
$tp_passes = 0;

function tp_assert(bool $condition, string $message): void
{
    global $tp_failures, $tp_passes;
    if ($condition) {
        $tp_passes++;
        return;
    }
    $tp_failures++;
    echo "✗ {$message}\n";
}

function tp_assert_contains(string $needle, string $haystack, string $message): void
{
    tp_assert(str_contains($haystack, $needle), $message);
}

function tp_assert_not_contains(string $needle, string $haystack, string $message): void
{
    tp_assert(!str_contains($haystack, $needle), $message);
}

$tp_filter = $args[0] ?? '';
$tp_dir = __DIR__;
$tp_files = $tp_filter !== ''
    ? [$tp_dir . "/{$tp_filter}-test.php"]
    : (glob($tp_dir . '/*-test.php') ?: []);

foreach ($tp_files as $tp_file) {
    if (!is_file($tp_file)) {
        WP_CLI::error("No such test file: {$tp_file}");
    }
    include $tp_file;
}

echo "{$tp_passes} passed, {$tp_failures} failed\n";
WP_CLI::halt($tp_failures ? 1 : 0);
