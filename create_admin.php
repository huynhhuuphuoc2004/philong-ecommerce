<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$admin = User::updateOrCreate(
    ['email' => 'admin@philong.vn'],
    [
        'name' => 'Quản Trị Viên',
        'password' => Hash::make('password'),
        'role' => 'admin',
    ]
);

echo "Tài khoản admin đã được tạo thành công!\n";
