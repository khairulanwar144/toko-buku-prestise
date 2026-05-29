<?php
// Temporary bootstrap script to create missing public/index.php
// This file can be deleted after setup

$publicDir = __DIR__ . '/public';
if (!is_dir($publicDir)) {
    @mkdir($publicDir, 0755, true);
}

$indexFile = $publicDir . '/index.php';
$htaccessFile = $publicDir . '/.htaccess';

// Create index.php
if (!file_exists($indexFile)) {
    $code = <<<'PHP'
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
    file_put_contents($indexFile, $code);
}

// Create .htaccess
if (!file_exists($htaccessFile)) {
    $htaccess = <<<'HTACCESS'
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
    file_put_contents($htaccessFile, $htaccess);
}

echo "✓ Public files created successfully!\n";
