<?php
/**
 * Run this file in your browser or via PHP CLI to create the storage symlink
 * Visit: http://localhost:8000/setup-symlink-run.php
 */

$sourceDir = __DIR__ . '/storage/app/public';
$linkDir = __DIR__ . '/public/storage';

echo "<pre>";

// Cek apakah direktori sumber ada
if (!is_dir($sourceDir)) {
    mkdir($sourceDir, 0755, true);
    echo "✓ Direktori storage/app/public dibuat.\n";
} else {
    echo "✓ Direktori storage/app/public sudah ada.\n";
}

// Jika symlink sudah ada, cek apakah valid
if (is_link($linkDir)) {
    $target = readlink($linkDir);
    if ($target === $sourceDir || strpos($target, $sourceDir) !== false) {
        echo "✓ Symlink sudah benar: $linkDir -> $sourceDir\n";
    } else {
        echo "⚠ Symlink ada tapi mengarah ke: $target\n";
        echo "  Menghapus dan membuat ulang...\n";
        unlink($linkDir);
        if (PHP_OS_FAMILY === 'Windows') {
            exec("mklink /D \"$linkDir\" \"$sourceDir\"", $output, $return);
        } else {
            symlink($sourceDir, $linkDir);
        }
        echo "✓ Symlink berhasil dibuat ulang.\n";
    }
} elseif (is_dir($linkDir)) {
    echo "⚠ Direktori $linkDir sudah ada (bukan symlink)\n";
    echo "  Anda perlu menghapus folder ini dan membuat symlink.\n";
} else {
    echo "→ Membuat symlink baru...\n";
    if (PHP_OS_FAMILY === 'Windows') {
        exec("mklink /D \"$linkDir\" \"$sourceDir\"", $output, $return);
        if ($return === 0) {
            echo "✓ Symlink berhasil dibuat!\n";
        } else {
            echo "✗ Gagal membuat symlink. Output:\n";
            print_r($output);
        }
    } else {
        if (symlink($sourceDir, $linkDir)) {
            echo "✓ Symlink berhasil dibuat!\n";
        } else {
            echo "✗ Gagal membuat symlink\n";
        }
    }
}

// Buat direktori covers jika belum ada
$coversDir = $sourceDir . '/covers';
if (!is_dir($coversDir)) {
    mkdir($coversDir, 0755, true);
    echo "✓ Direktori storage/app/public/covers dibuat.\n";
} else {
    echo "✓ Direktori storage/app/public/covers sudah ada.\n";
}

// List cover files
echo "\n--- Daftar File Cover ---\n";
$covers = glob($coversDir . '/*');
if (!empty($covers)) {
    foreach ($covers as $cover) {
        echo "  • " . basename($cover) . "\n";
    }
} else {
    echo "  (Belum ada file cover)\n";
}

echo "\n✓ Setup selesai!\n";
echo "</pre>";
?>
