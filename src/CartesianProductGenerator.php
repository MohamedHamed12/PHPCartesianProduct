<?php
namespace CartesianProduct;

/**
 * Generator-based Cartesian Product
 * Memory efficient implementation for large datasets
 */
class CartesianProductGenerator {
    
    /**
     * Generator-based Cartesian product for memory efficiency
     * Yields combinations one at a time instead of building full array
     * 
     * @param array ...$arrays Variable number of input arrays
     * @return \Generator Yields combinations one by one
     * @throws \InvalidArgumentException
     */
    public static function generate(...$arrays) {
        // Handle callback as last parameter if provided
        $callback = null;
        if (!empty($arrays) && is_callable(end($arrays))) {
            $callback = array_pop($arrays);
        }
        
        // Validate inputs
        self::validateInputs($arrays);
        
        // Edge cases
        if (empty($arrays)) {
            return;
        }
        
        foreach ($arrays as $arr) {
            if (empty($arr)) {
                return;
            }
        }
        
        // Single array case
        if (count($arrays) === 1) {
            foreach ($arrays[0] as $item) {
                $result = [$item];
                yield $callback ? $callback($result) : $result;
            }
            return;
        }
        
        // Use recursive generator
        yield from self::recursiveGenerate($arrays, [], $callback);
    }
    
    /**
     * Recursive generator helper
     * 
     * @param array $arrays Remaining arrays to process
     * @param array $current Current combination being built
     * @param callable|null $callback Optional transformation callback
     * @return \Generator
     */
    private static function recursiveGenerate($arrays, $current = [], $callback = null) {
        if (empty($arrays)) {
            yield $callback ? $callback($current) : $current;
            return;
        }
        
        $firstArray = array_shift($arrays);
        foreach ($firstArray as $item) {
            yield from self::recursiveGenerate($arrays, array_merge($current, [$item]), $callback);
        }
    }
    
    /**
     * Get Cartesian product in chunks for controlled memory usage
     * 
     * @param int $chunkSize Number of combinations per chunk
     * @param array ...$arrays Variable number of input arrays
     * @return array Array of chunks
     */
    public static function generateChunked($chunkSize, ...$arrays) {
        $chunks = [];
        $currentChunk = [];
        
        foreach (self::generate(...$arrays) as $combination) {
            $currentChunk[] = $combination;
            
            if (count($currentChunk) >= $chunkSize) {
                $chunks[] = $currentChunk;
                $currentChunk = [];
            }
        }
        
        // Add remaining items
        if (!empty($currentChunk)) {
            $chunks[] = $currentChunk;
        }
        
        return $chunks;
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
