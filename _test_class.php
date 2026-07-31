<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
try {
    new App\Filament\Pages\SiteSettings();
    echo "INSTANTIATE-OK\n";
} catch (\Throwable $e) {
    echo "INSTANTIATE-FAIL: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
