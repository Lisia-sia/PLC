<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin PLC',
            'email' => 'admin@plc.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin', // Pastikan kolom 'role' ada di tabel users
            'email_verified_at' => now(),
        ]);

        echo "\n✅ Admin berhasil dibuat!\n";
        echo "📧 Email: admin@plc.com\n";
        echo "🔑 Password: admin123\n\n";
    }
}