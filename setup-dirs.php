<?php

/**
 * Laravel Directory Setup Script
 * This script creates all necessary directories for a fresh Laravel installation
 */

$directories = [
    'bootstrap/cache',
    'storage',
    'storage/app',
    'storage/app/public',
    'storage/framework',
    'storage/framework/cache',
    'storage/framework/cache/data',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
];

$basePath = __DIR__;

foreach ($directories as $dir) {
    $path = $basePath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $dir);
    
    if (!is_dir($path)) {
        if (@mkdir($path, 0755, true)) {
            echo "✓ Created: $dir\n";
        } else {
            echo "✗ Failed to create: $dir\n";
        }
    } else {
        echo "✓ Exists: $dir\n";
    }
}

echo "\nDirectory setup complete!\n";
echo "You can now run: composer install\n";
