<?php
/**
 * Fix composer autoloader and run seeder
 */

echo "🔄 Refreshing Composer autoloader...\n";
echo "   Running: composer dump-autoload\n\n";

// Run composer dump-autoload
$output = [];
$returnVar = 0;
exec('composer dump-autoload 2>&1', $output, $returnVar);

if ($returnVar === 0) {
    echo "✓ Autoloader refreshed successfully\n\n";
    
    echo "🌱 Running migrations with seeder...\n";
    echo "   Running: php artisan migrate --seed\n\n";
    
    // Now run migrations with seed
    passthru('php artisan migrate --seed');
    
    echo "\n✅ Done!\n";
    echo "   You can now run: php artisan serve\n";
} else {
    echo "❌ Failed to refresh autoloader\n";
    echo "Output: " . implode("\n", $output) . "\n";
    exit(1);
}
