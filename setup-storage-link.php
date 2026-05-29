<?php
/**
 * Setup Storage Symlink
 * Script ini membuat symlink dari storage/app/public ke public/storage
 */

$sourceDir = __DIR__ . '/storage/app/public';
$linkDir = __DIR__ . '/public/storage';

// Cek apakah direktori sumber ada
if (!is_dir($sourceDir)) {
    mkdir($sourceDir, 0755, true);
    echo "✓ Direktori storage/app/public dibuat.\n";
}

// Jika symlink sudah ada, hapus terlebih dahulu
if (is_link($linkDir)) {
    unlink($linkDir);
    echo "✓ Symlink lama dihapus.\n";
}

// Buat symlink baru
if (!is_dir($linkDir) && !is_link($linkDir)) {
    if (PHP_OS_FAMILY === 'Windows') {
        // Windows - gunakan junction
        $cmd = "mklink /D \"$linkDir\" \"$sourceDir\"";
        shell_exec($cmd);
    } else {
        // Linux/Mac - gunakan symlink
        symlink($sourceDir, $linkDir);
    }
    echo "✓ Symlink berhasil dibuat: $linkDir -> $sourceDir\n";
} else {
    echo "✓ Symlink sudah ada atau direktori sudah terbentuk.\n";
}

// Buat direktori covers jika belum ada
$coversDir = $sourceDir . '/covers';
if (!is_dir($coversDir)) {
    mkdir($coversDir, 0755, true);
    echo "✓ Direktori storage/app/public/covers dibuat.\n";
}

echo "\nSetup storage symlink selesai!\n";
?>
