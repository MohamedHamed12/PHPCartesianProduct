# Cartesian Product PHP Implementation

A comprehensive PHP implementation of multi-dimensional Cartesian product with memory-efficient generators, chunked processing, and helper utilities.

## Features

- ✅ Standard Cartesian product calculation
- ✅ Memory-efficient generator for large datasets
- ✅ Chunked processing for controlled memory usage
- ✅ Callback transformations
- ✅ Helper utilities (count, estimate, suggestions)
- ✅ Full unit test coverage
- ✅ PSR-4 autoloading compatible

## Installation

```bash
# Clone or download the project
git clone <your-repo-url>
cd cartesian-product

# Run the setup (if you have the bash script)
chmod +x setup.sh
./setup.sh
```

## Project Structure

```
project/
├── src/
│   ├── CartesianProduct.php          # Main calculation class
│   ├── CartesianProductGenerator.php # Generator for memory efficiency
│   └── CartesianProductHelper.php    # Utility functions
├── tests/
│   └── CartesianProductTest.php      # Unit tests
├── examples/
│   ├── basic_usage.php               # Basic examples
│   └── advanced_usage.php            # Advanced examples
├── index.php                         # Main entry point
└── README.md                         # This file
```

## Usage

### Quick Start

```bash
php index.php
```

### Basic Usage

```php
<?php
require_once 'src/CartesianProduct.php';
use CartesianProduct\CartesianProduct;

// Simple calculation
$result = CartesianProduct::calculate([1, 2], ['a', 'b'], ['X', 'Y']);
print_r($result);
// Output: [[1,'a','X'], [1,'a','Y'], [1,'b','X'], [1,'b','Y'], ...]

// With callback transformation
$result = CartesianProduct::calculate([1, 2], ['a', 'b'], function($combo) {
    return implode('-', $combo);
});
// Output: ['1-a', '1-b', '2-a', '2-b']
```

### Advanced Usage - Generator (Memory Efficient)

```php
<?php
require_once 'src/CartesianProductGenerator.php';
use CartesianProduct\CartesianProductGenerator;

// For large datasets - generates one at a time
foreach (CartesianProductGenerator::generate(range(1, 1000), range(1, 1000)) as $combo) {
    // Process each combination without loading all in memory
    echo implode(',', $combo) . "\n";
}

// Chunked processing
$chunks = CartesianProductGenerator::generateChunked(100, $array1, $array2);
foreach ($chunks as $chunk) {
    // Process 100 combinations at a time
}
```

### Helper Utilities

```php
<?php
require_once 'src/CartesianProductHelper.php';
use CartesianProduct\CartesianProductHelper;

// Count total combinations
$count = CartesianProductHelper::count([1, 2, 3], ['a', 'b']);
echo $count; // Output: 6

// Estimate memory usage
$estimate = CartesianProductHelper::estimateMemory(range(1, 100), range(1, 100));
print_r($estimate);
// Output: ['combinations' => 10000, 'estimated_memory_mb' => 9.77]

// Get method suggestion
$suggestion = CartesianProductHelper::suggestMethod(range(1, 50), range(1, 50));
echo $suggestion; // Output: CartesianProductGenerator::generate()
```

## Running Tests

```bash
# Run all tests
php tests/CartesianProductTest.php

# Or run via index.php
php index.php
```

## Examples

```bash
# Run basic examples
php examples/basic_usage.php

# Run advanced examples
php examples/advanced_usage.php
```

## API Reference

### CartesianProduct::calculate(...$arrays)
- **Parameters**: Variable number of arrays, optional callback as last parameter
- **Returns**: Array of all combinations
- **Best for**: Small datasets (< 1000 combinations)

### CartesianProductGenerator::generate(...$arrays)
- **Parameters**: Variable number of arrays, optional callback as last parameter
- **Returns**: Generator yielding combinations one at a time
- **Best for**: Large datasets (1000 - 100K combinations)

### CartesianProductGenerator::generateChunked($chunkSize, ...$arrays)
- **Parameters**: Chunk size (int), variable number of arrays
- **Returns**: Array of chunks
- **Best for**: Very large datasets (> 100K combinations)

### CartesianProductHelper::count(...$arrays)
- **Parameters**: Variable number of arrays
- **Returns**: Total number of combinations (int)

### CartesianProductHelper::estimateMemory(...$arrays)
- **Parameters**: Variable number of arrays
- **Returns**: Array with 'combinations' and 'estimated_memory_mb'

### CartesianProductHelper::suggestMethod(...$arrays)
- **Parameters**: Variable number of arrays
- **Returns**: Recommended method name (string)

## Performance Guide

| Combinations | Recommended Method |
|--------------|-------------------|
| < 1,000 | `CartesianProduct::calculate()` |
| 1,000 - 100K | `CartesianProductGenerator::generate()` |
| > 100K | `CartesianProductGenerator::generateChunked()` |

## Real-World Use Cases

1. **E-commerce**: Generate all product variants (size × color × material)
2. **Testing**: Create all test scenarios (browser × OS × version)
3. **Data Analysis**: Combine multiple data dimensions
4. **Game Development**: Generate character builds (class × weapon × skill)
5. **Configuration**: Create all system configurations

## License

MIT License - feel free to use in your projects!

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.
