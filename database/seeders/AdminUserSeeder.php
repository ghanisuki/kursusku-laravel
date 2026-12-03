<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Password selalu disimpan dalam bentuk hash (bcrypt).
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator KursusKu',
                'email' => 'admin@kursusku.test',
                'password' => Hash::make('Admin#12345'),
                'role' => 'admin',
                'status' => 'active',
                'position' => 'Administrator Sistem',
                'institution' => 'KursusKu',
            ]
        );

        // Akun contoh lama (UAS 14) diganti dengan akun operator (UAS 15).
        User::where('username', 'peserta')->delete();

        User::updateOrCreate(
            ['username' => 'operator'],
            [
                'name' => 'Operator KursusKu',
                'email' => 'operator@kursusku.test',
                'password' => Hash::make('Operator#12345'),
                'role' => 'operator',
                'status' => 'active',
                'position' => 'Operator',
                'institution' => 'KursusKu',
            ]
        );
    }
}
