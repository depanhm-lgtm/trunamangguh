<?php
/**
 * Test Runner — TRYNAMMGH
 * Jalankan: php tests/run_tests.php
 *
 * This script runs PHPUnit via CLI with proper autoloading.
 */

echo "=== TRYNAMMGH Test Suite ===\n";

$phpunit = __DIR__ . '/../vendor/bin/phpunit';
if (!file_exists($phpunit)) {
    $phpunit = __DIR__ . '/../vendor/phpunit/phpunit/phpunit';
}

if (!file_exists($phpunit)) {
    echo "❌ PHPUnit not found. Run: composer install\n";
    exit(1);
}

$testsDir = __DIR__;
$cmd = "\"$phpunit\" --bootstrap \"" . __DIR__ . "/bootstrap.php\" \"$testsDir\"";

echo "Running: $cmd\n\n";
passthru($cmd, $exitCode);

exit($exitCode);
