<?php
require_once __DIR__ . '/../src/CartesianProductGenerator.php';
require_once __DIR__ . '/../src/CartesianProductHelper.php';

use CartesianProduct\CartesianProductGenerator;
use CartesianProduct\CartesianProductHelper;

echo "=================================\n";
echo "ADVANCED USAGE EXAMPLES\n";
echo "=================================\n\n";

// Example 1: Generator for large datasets
echo "Example 1: Using generator (memory efficient)\n";
echo "First 5 combinations from [1..10] x [1..10]:\n";
$count = 0;
foreach (CartesianProductGenerator::generate(range(1, 10), range(1, 10)) as $combo) {
    print_r($combo);
    if (++$count >= 5) break;
}

// Example 2: Chunked processing
echo "\nExample 2: Chunked processing\n";
$chunks = CartesianProductGenerator::generateChunked(3, [1, 2], ['a', 'b']);
echo "Number of chunks: " . count($chunks) . "\n";
foreach ($chunks as $idx => $chunk) {
    echo "Chunk $idx: " . count($chunk) . " items\n";
}

// Example 3: Memory estimation
echo "\nExample 3: Memory estimation\n";
$estimate = CartesianProductHelper::estimateMemory(range(1, 100), range(1, 100));
echo "Combinations: {$estimate['combinations']}\n";
echo "Estimated memory: {$estimate['estimated_memory_mb']} MB\n";

// Example 4: Method suggestion
echo "\nExample 4: Get method suggestion\n";
$suggestion = CartesianProductHelper::suggestMethod(range(1, 50), range(1, 50));
echo "Recommended method: $suggestion\n";
