<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Seed the superadmin user.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'johnmark29@gmail.com'],
            [
                'name' => 'johnmark rivera',
                'email' => 'johnmark29@gmail.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $user->assignRole('superadmin');
    }
}
