<?php

/**
 * Complete Laravel Setup Script
 * Creates all missing directories and files needed for the application
 */

$basePath = __DIR__;

// Directories to create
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
    'public',
    'tests',
    'tests/Feature',
    'tests/Unit',
];

echo "Creating directories...\n";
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

// Create public/index.php if it doesn't exist
$publicIndex = $basePath . '/public/index.php';
if (!file_exists($publicIndex)) {
    echo "\nCreating public/index.php...\n";
    $indexContent = <<<'PHP'
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
PHP;
    
    if (file_put_contents($publicIndex, $indexContent)) {
        echo "✓ Created: public/index.php\n";
    } else {
        echo "✗ Failed to create: public/index.php\n";
    }
}

// Create public/.htaccess for Apache
$htaccess = $basePath . '/public/.htaccess';
if (!file_exists($htaccess)) {
    echo "Creating public/.htaccess...\n";
    $htaccessContent = <<<'HTACCESS'
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
HTACCESS;
    
    if (file_put_contents($htaccess, $htaccessContent)) {
        echo "✓ Created: public/.htaccess\n";
    }
}

echo "\n✅ Setup complete!\n";
echo "You can now run:\n";
echo "  php artisan migrate --seed\n";
echo "  php artisan serve\n";
