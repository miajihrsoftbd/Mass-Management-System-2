<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mess.local'],
            ['name' => 'Super Admin', 'username' => 'admin', 'role' => 'super_admin', 'password' => Hash::make('password')],
        );
    }
}
