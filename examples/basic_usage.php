<?php
require_once __DIR__ . '/../src/CartesianProduct.php';
require_once __DIR__ . '/../src/CartesianProductHelper.php';

use CartesianProduct\CartesianProduct;
use CartesianProduct\CartesianProductHelper;

echo "=================================\n";
echo "BASIC USAGE EXAMPLES\n";
echo "=================================\n\n";

// Example 1: Simple two arrays
echo "Example 1: Simple product\n";
$result = CartesianProduct::calculate([1, 2], ['a', 'b']);
print_r($result);

// Example 2: Three arrays
echo "\nExample 2: Three arrays\n";
$result = CartesianProduct::calculate([1, 2], ['a', 'b'], ['X', 'Y']);
print_r($result);

// Example 3: With callback
echo "\nExample 3: With transformation callback\n";
$result = CartesianProduct::calculate([1, 2], ['a', 'b'], function($combo) {
    return implode('-', $combo);
});
print_r($result);

// Example 4: Count combinations
echo "\nExample 4: Count total combinations\n";
$count = CartesianProductHelper::count([1, 2, 3], ['a', 'b'], ['X', 'Y', 'Z']);
echo "Total combinations: $count\n";
