<?php
namespace CartesianProduct;

/**
 * Helper utilities for Cartesian Product operations
 */
class CartesianProductHelper {
    
    /**
     * Calculate total combinations without generating them
     * 
     * @param array ...$arrays Variable number of input arrays
     * @return int Total number of combinations
     */
    public static function count(...$arrays) {
        if (empty($arrays)) {
            return 0;
        }
        
        $count = 1;
        foreach ($arrays as $arr) {
            if (!is_array($arr)) {
                throw new \InvalidArgumentException("All arguments must be arrays");
            }
            
            if (empty($arr)) {
                return 0;
            }
            $count *= count($arr);
        }
        
        return $count;
    }
    
    /**
     * Estimate memory usage for a Cartesian product
     * 
     * @param array ...$arrays Variable number of input arrays
     * @return array ['combinations' => int, 'estimated_memory_mb' => float]
     */
    public static function estimateMemory(...$arrays) {
        $totalCombinations = self::count(...$arrays);
        
        // Rough estimate: each combination array ~1KB
        $estimatedMemoryBytes = $totalCombinations * 1024;
        $estimatedMemoryMB = $estimatedMemoryBytes / (1024 * 1024);
        
        return [
            'combinations' => $totalCombinations,
            'estimated_memory_mb' => round($estimatedMemoryMB, 2)
        ];
    }
    
    /**
     * Suggest best method based on input size
     * 
     * @param array ...$arrays Variable number of input arrays
     * @return string Suggested method name
     */
    public static function suggestMethod(...$arrays) {
        $count = self::count(...$arrays);
        
        if ($count === 0) {
            return 'None (empty result)';
        } elseif ($count < 1000) {
            return 'CartesianProduct::calculate()';
        } elseif ($count < 100000) {
            return 'CartesianProductGenerator::generate()';
        } else {
            return 'CartesianProductGenerator::generateChunked()';
        }
    }
}
