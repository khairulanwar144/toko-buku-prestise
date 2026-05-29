<?php
/**
 * Final Laravel Setup - Creates all missing files and directories
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$basePath = __DIR__;
$success = true;

echo "🚀 Laravel Setup Script\n";
echo "======================\n\n";

// Step 1: Create directories
echo "Step 1: Creating directories...\n";
$directories = [
    'bootstrap/cache',
    'storage/app',
    'storage/app/public',
    'storage/framework',
    'storage/framework/cache/data',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
    'public',
    'tests/Feature',
    'tests/Unit',
];

foreach ($directories as $dir) {
    $path = $basePath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $dir);
    if (!is_dir($path)) {
        if (@mkdir($path, 0755, true)) {
            echo "  ✓ $dir\n";
        } else {
            echo "  ✗ Failed to create $dir\n";
            $success = false;
        }
    }
}

// Step 2: Create public/index.php
echo "\nStep 2: Creating public/index.php...\n";
$indexFile = $basePath . '/public/index.php';
if (!file_exists($indexFile)) {
    $indexContent = <<<'PHP'
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
PHP;
    if (@file_put_contents($indexFile, $indexContent)) {
        echo "  ✓ public/index.php created\n";
    } else {
        echo "  ✗ Failed to create public/index.php\n";
        $success = false;
    }
} else {
    echo "  ✓ public/index.php exists\n";
}

// Step 3: Create public/.htaccess
echo "\nStep 3: Creating public/.htaccess...\n";
$htaccessFile = $basePath . '/public/.htaccess';
if (!file_exists($htaccessFile)) {
    $htaccessContent = <<<'HTACCESS'
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
HTACCESS;
    if (@file_put_contents($htaccessFile, $htaccessContent)) {
        echo "  ✓ public/.htaccess created\n";
    } else {
        echo "  ✗ Failed to create public/.htaccess\n";
        $success = false;
    }
} else {
    echo "  ✓ public/.htaccess exists\n";
}

// Step 4: Verify key files
echo "\nStep 4: Verifying key files...\n";
$files = [
    'artisan' => 'artisan',
    'composer.json' => 'composer.json',
    '.env' => '.env',
    'bootstrap/app.php' => 'bootstrap/app.php',
];

foreach ($files as $file => $label) {
    $path = $basePath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $file);
    if (file_exists($path)) {
        echo "  ✓ $label exists\n";
    } else {
        echo "  ✗ $label missing\n";
        $success = false;
    }
}

// Step 5: Summary
echo "\n" . str_repeat("=", 50) . "\n";
if ($success) {
    echo "✅ Setup complete!\n\n";
    echo "Next steps:\n";
    echo "1. Run: php artisan migrate --seed\n";
    echo "2. Run: php artisan serve\n";
    echo "3. Visit: http://localhost:8000\n";
} else {
    echo "⚠️  Setup completed with some errors. Check above.\n";
}
echo str_repeat("=", 50) . "\n";
