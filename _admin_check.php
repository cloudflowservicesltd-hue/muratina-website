<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$email = 'admin@muratina.co.ke';
$u = App\Models\User::where('email', $email)->first();
echo $u
    ? "FOUND id={$u->id} is_admin=" . ($u->is_admin ? '1' : '0') . " hashlen=" . strlen($u->password) . "\n"
    : "NO USER with $email\n";

// validate known password
if ($u) {
    $ok = password_verify('MuratinaAdmin2026!', $u->password);
    echo "password_verify(MuratinaAdmin2026!) = " . ($ok ? 'OK' : 'FAIL') . "\n";
}
