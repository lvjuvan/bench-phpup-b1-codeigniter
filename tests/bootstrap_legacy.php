<?php
// Load Composer autoloader (provides PHPUnit classes)
require_once __DIR__ . '/../vendor/autoload.php';
// Define a temporary BASEPATH to allow loading CI core files before the VFS is set up.
if (!defined('BASEPATH')) {
    define('BASEPATH', __DIR__ . '/../system/');
}

// Compatibility shim for legacy PHPUnit class name (fallback if needed)
if (!class_exists('PHPUnit_Framework_TestCase') && class_exists('PHPUnit\\Framework\\TestCase')) {
    class_alias('PHPUnit\\Framework\\TestCase', 'PHPUnit_Framework_TestCase');
}

// Load CI_TestCase mock used by the legacy test suite
require_once __DIR__ . '/mocks/ci_testcase.php';

// Preload essential CI classes
require_once __DIR__ . '/../system/database/DB_result.php';
require_once __DIR__ . '/../system/database/DB_forge.php'; // may be needed

// Simple autoloader for CI core and database classes
spl_autoload_register(function ($class) {
    // Core classes: CI_*
    if (strpos($class, 'CI_') === 0) {
        $basename = substr($class, 3);
        // Try core directory first
        $file = __DIR__ . '/../system/core/' . $basename . '.php';
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
        // Then try libraries directory (e.g., CI_Table)
        $file = __DIR__ . '/../system/libraries/' . $basename . '.php';
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
    }
    // Database classes: CI_DB_*
    if (strpos($class, 'CI_DB_') === 0) {
        $suffix = substr($class, 7); // after CI_DB_
        // Special case: CI_DB_result maps to DB_result.php (capital D)
        if ($suffix === 'result') {
            $file = __DIR__ . '/../system/database/DB_result.php';
        } else {
            $file = __DIR__ . '/../system/database/' . $suffix . '.php';
        }
        if (file_exists($file)) {
            require_once $file;
            return true;
        }
    }
    // Fallback to Composer autoloader if present (already loaded)
    return false;
});
?>