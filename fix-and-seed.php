<?php
/**
 * Fix and run seeder
 */

echo "🔄 Updating Composer autoloader with Database namespace...\n";
echo "   Running: composer dump-autoload\n\n";

$output = [];
$returnVar = 0;
exec('composer dump-autoload 2>&1', $output, $returnVar);

foreach ($output as $line) {
    echo "   $line\n";
}

if ($returnVar === 0) {
    echo "\n✓ Autoloader updated successfully\n\n";
    
    echo "🌱 Running migrations with seeder...\n";
    echo "   Running: php artisan migrate --seed\n\n";
    
    passthru('php artisan migrate --seed');
    
    echo "\n✅ Setup Complete!\n";
    echo "   You can now run: php artisan serve\n";
} else {
    echo "\n❌ Failed to update autoloader\n";
    exit(1);
}
