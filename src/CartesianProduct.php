<?php
namespace CartesianProduct;

/**
 * Main CartesianProduct Class
 * Handles standard Cartesian product calculations
 */
class CartesianProduct {
    
    /**
     * Calculates the Cartesian product of multiple arrays
     * 
     * @param array ...$arrays Variable number of input arrays
     * @return array Array of all possible combinations
     * @throws \InvalidArgumentException
     */
    public static function calculate(...$arrays) {
        // Handle callback as last parameter if provided
        $callback = null;
        if (!empty($arrays) && is_callable(end($arrays))) {
            $callback = array_pop($arrays);
        }
        
        // Validate inputs
        self::validateInputs($arrays);
        
        // Edge case: no arrays provided
        if (empty($arrays)) {
            return [];
        }
        
        // Edge case: any empty array returns empty result
        foreach ($arrays as $arr) {
            if (empty($arr)) {
                return [];
            }
        }
        
        // Edge case: single array
        if (count($arrays) === 1) {
            $result = array_map(function($item) { return [$item]; }, $arrays[0]);
            return $callback ? array_map($callback, $result) : $result;
        }
        
        // Initialize with first array
        $result = array_map(function($item) { return [$item]; }, array_shift($arrays));
        
        // Iteratively combine with remaining arrays
        foreach ($arrays as $arr) {
            $temp = [];
            foreach ($result as $combination) {
                foreach ($arr as $item) {
                    $temp[] = array_merge($combination, [$item]);
                }
            }
            $result = $temp;
        }
        
        // Apply callback if provided
        if ($callback) {
            $result = array_map($callback, $result);
        }
        
        return $result;
    }
    
    /**
     * Validates input arrays
     * 
     * @param array $arrays
     * @throws \InvalidArgumentException
     */
    private static function validateInputs($arrays) {
        foreach ($arrays as $idx => $arr) {
            if (!is_array($arr)) {
                throw new \InvalidArgumentException("Argument $idx is not an array");
            }
        }
    }
}
