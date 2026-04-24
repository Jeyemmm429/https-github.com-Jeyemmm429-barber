<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            SuperAdminSeeder::class,
        ]);

        // Create barber admin users
        $coco = User::create([
            'name' => 'Coco',
            'email' => 'coco@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $coco->assignRole('admin');

        $john = User::create([
            'name' => 'John',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $john->assignRole('admin');

        // Create test customer
        $testCustomer = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
        ]);
        $testCustomer->assignRole('customer');
    }
}
