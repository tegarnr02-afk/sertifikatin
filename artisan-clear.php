<?php
// Jalankan sekali lalu HAPUS file ini!
define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

$kernel->call('route:clear');
$kernel->call('view:clear');
$kernel->call('cache:clear');
$kernel->call('config:clear');

echo "✅ Semua cache berhasil dibersihkan!";