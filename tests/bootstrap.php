<?php

/**
 * PHPUnit Bootstrap — TRYNAMMGH Testing
 */

date_default_timezone_set('Asia/Jakarta');

// 1. Composer autoload
require_once __DIR__ . '/../vendor/autoload.php';

// 2. Define CI4 constants
define('ROOTPATH', realpath(__DIR__ . '/../') . DIRECTORY_SEPARATOR);
define('WRITEPATH', ROOTPATH . 'writable' . DIRECTORY_SEPARATOR);
define('SYSTEMPATH', ROOTPATH . 'vendor' . DIRECTORY_SEPARATOR . 'codeigniter4' . DIRECTORY_SEPARATOR . 'framework' . DIRECTORY_SEPARATOR . 'system' . DIRECTORY_SEPARATOR);
define('APPPATH', ROOTPATH . 'app' . DIRECTORY_SEPARATOR);
define('FCPATH', ROOTPATH . 'public' . DIRECTORY_SEPARATOR);

$_SERVER['CI_ENVIRONMENT'] = 'testing';
putenv('CI_ENVIRONMENT=testing');
define('ENVIRONMENT', 'testing');
define('CI_DEBUG', true);


// 3. Manual PSR-4 autoloader for App namespace
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) require $file;
});

// 4. Load CI4 system common functions (e.g. config(), env(), etc.)
if (file_exists(SYSTEMPATH . 'Common.php')) {
    require_once SYSTEMPATH . 'Common.php';
}

// 5. Load standard helpers for test environment
if (file_exists(SYSTEMPATH . 'Helpers/array_helper.php')) {
    require_once SYSTEMPATH . 'Helpers/array_helper.php';
}
if (file_exists(SYSTEMPATH . 'Helpers/inflector_helper.php')) {
    require_once SYSTEMPATH . 'Helpers/inflector_helper.php';
}

