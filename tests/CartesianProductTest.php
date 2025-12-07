<?php
namespace CartesianProduct\Tests;

use CartesianProduct\CartesianProduct;
use CartesianProduct\CartesianProductGenerator;
use CartesianProduct\CartesianProductHelper;

/**
 * Unit tests for Cartesian Product
 */
class CartesianProductTest {
    
    private $passed = 0;
    private $failed = 0;
    
    public function runAll() {
        echo "=================================\n";
        echo "RUNNING UNIT TESTS\n";
        echo "=================================\n\n";
        
        $this->testBasicThreeArray();
        $this->testEmptyArray();
        $this->testSingleArray();
        $this->testTwoArrays();
        $this->testCallback();
        $this->testMixedDataTypes();
        $this->testGenerator();
        $this->testCount();
        $this->testChunked();
        $this->testInvalidInput();
        $this->testMemoryEfficiency();
        $this->testHelperFunctions();
        
        $this->printSummary();
    }
    
    private function testBasicThreeArray() {
        echo "Test 1: Basic 3-array product\n";
        $result = CartesianProduct::calculate([1, 2], ['a', 'b'], ['X', 'Y']);
        $expected = [
            [1, 'a', 'X'], [1, 'a', 'Y'], [1, 'b', 'X'], [1, 'b', 'Y'],
            [2, 'a', 'X'], [2, 'a', 'Y'], [2, 'b', 'X'], [2, 'b', 'Y']
        ];
        $this->assert($result === $expected);
    }
    
    private function testEmptyArray() {
        echo "Test 2: Empty array edge case\n";
        $result = CartesianProduct::calculate([1, 2], []);
        $this->assert($result === []);
    }
    
    private function testSingleArray() {
        echo "Test 3: Single array edge case\n";
        $result = CartesianProduct::calculate([1, 2]);
        $expected = [[1], [2]];
        $this->assert($result === $expected);
    }
    
    private function testTwoArrays() {
        echo "Test 4: Two arrays\n";
        $result = CartesianProduct::calculate([1, 2, 3], ['a', 'b']);
        $expected = [[1, 'a'], [1, 'b'], [2, 'a'], [2, 'b'], [3, 'a'], [3, 'b']];
        $this->assert($result === $expected);
    }
    
    private function testCallback() {
        echo "Test 5: Callback transformation\n";
        $result = CartesianProduct::calculate([1, 2], ['a', 'b'], function($combo) {
            return implode('-', $combo);
        });
        $expected = ['1-a', '1-b', '2-a', '2-b'];
        $this->assert($result === $expected);
    }
    
    private function testMixedDataTypes() {
        echo "Test 6: Mixed data types\n";
        $result = CartesianProduct::calculate([1, 2], [true, false], ['x']);
        $expected = [
            [1, true, 'x'], [1, false, 'x'], 
            [2, true, 'x'], [2, false, 'x']
        ];
        $this->assert($result === $expected);
    }
    
    private function testGenerator() {
        echo "Test 7: Generator function\n";
        $result = iterator_to_array(CartesianProductGenerator::generate([1, 2], ['a', 'b']));
        $expected = [[1, 'a'], [1, 'b'], [2, 'a'], [2, 'b']];
        $this->assert($result === $expected);
    }
    
    private function testCount() {
        echo "Test 8: Count function\n";
        $count = CartesianProductHelper::count([1, 2], ['a', 'b', 'c'], ['X', 'Y']);
        $this->assert($count === 12, "Count: $count");
    }
    
    private function testChunked() {
        echo "Test 9: Chunked processing\n";
        $chunks = CartesianProductGenerator::generateChunked(3, [1, 2], ['a', 'b']);
        $this->assert(count($chunks) === 2 && count($chunks[0]) === 3 && count($chunks[1]) === 1);
    }
    
    private function testInvalidInput() {
        echo "Test 10: Invalid input handling\n";
        try {
            CartesianProduct::calculate([1, 2], "not an array");
            $this->assert(false, "Should throw exception");
        } catch (\InvalidArgumentException $e) {
            $this->assert(true, "Exception caught");
        }
    }
    
    private function testMemoryEfficiency() {
        echo "Test 11: Memory efficiency test\n";
        $startMem = memory_get_usage();
        $count = 0;
        foreach (CartesianProductGenerator::generate(range(1, 100), range(1, 100)) as $combo) {
            $count++;
            if ($count > 10) break;
        }
        $memUsed = memory_get_usage() - $startMem;
        $this->assert($count === 11 && $memUsed < 5000000, "Memory: " . round($memUsed/1024) . " KB");
    }
    
    private function testHelperFunctions() {
        echo "Test 12: Helper functions\n";
        $estimate = CartesianProductHelper::estimateMemory([1, 2], ['a', 'b', 'c']);
        $suggestion = CartesianProductHelper::suggestMethod([1, 2], ['a', 'b']);
        $this->assert($estimate['combinations'] === 6 && !empty($suggestion));
    }
    
    private function assert($condition, $message = '') {
        if ($condition) {
            echo "✓ PASSED" . ($message ? " ($message)" : "") . "\n\n";
            $this->passed++;
        } else {
            echo "✗ FAILED" . ($message ? " ($message)" : "") . "\n\n";
            $this->failed++;
        }
    }
    
    private function printSummary() {
        echo "=================================\n";
        echo "Test Results: {$this->passed} passed, {$this->failed} failed\n";
        echo "=================================\n";
    }
}
