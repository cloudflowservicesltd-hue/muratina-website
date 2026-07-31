<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'admin@muratina.co.ke';
$password = 'MuratinaAdmin2026!';

$user = User::updateOrCreate(
    ['email' => $email],
    [
        'name'     => 'Admin',
        'password' => Hash::make($password),
        'is_admin' => true,
    ]
);

echo "OK user_id={$user->id} email={$user->email} is_admin=" . ($user->is_admin ? 'yes' : 'no') . PHP_EOL;
