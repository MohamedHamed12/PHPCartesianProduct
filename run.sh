#!/bin/bash

case "$1" in
    "all")
        php index.php
        ;;
    "tests")
        php -r "
        spl_autoload_register(function(\$c) {
            \$f = str_replace(['CartesianProduct\\\\Tests\\\\', 'CartesianProduct\\\\', '\\\\'], ['tests/', 'src/', '/'], \$c).'.php';
            if(file_exists(\$f)) require \$f;
        });
        use CartesianProduct\Tests\CartesianProductTest;
        (new CartesianProductTest())->runAll();
        "
        ;;
    "basic")
        php examples/basic_usage.php
        ;;
    "advanced")
        php examples/advanced_usage.php
        ;;
    *)
        echo "Usage: ./run.sh [all|tests|basic|advanced]"
        echo ""
        echo "Options:"
        echo "  all      - Run tests and all examples"
        echo "  tests    - Run unit tests only"
        echo "  basic    - Run basic examples"
        echo "  advanced - Run advanced examples"
        ;;
esac
