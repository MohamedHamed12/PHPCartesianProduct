<?php
/**
 * Main entry point for Cartesian Product project
 * Includes autoloader and runs tests + examples
 */

// Simple autoloader for src classes
spl_autoload_register(function ($class) {
    $prefix = 'CartesianProduct\\';
    $base_dir = __DIR__ . '/src/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Autoloader for test classes
spl_autoload_register(function ($class) {
    $prefix = 'CartesianProduct\\Tests\\';
    $base_dir = __DIR__ . '/tests/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

use CartesianProduct\Tests\CartesianProductTest;

echo "\n";
echo "########################################\n";
echo "#  CARTESIAN PRODUCT PROJECT          #\n";
echo "########################################\n\n";

// Run tests
$test = new CartesianProductTest();
$test->runAll();

echo "\n";

// Run basic examples
require_once __DIR__ . '/examples/basic_usage.php';

echo "\n";

// Run advanced examples
require_once __DIR__ . '/examples/advanced_usage.php';

echo "\n";
echo "########################################\n";
echo "#  ALL DONE!                          #\n";
echo "########################################\n";
