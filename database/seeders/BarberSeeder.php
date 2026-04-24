<?php

namespace Database\Seeders;

use App\Models\Barber;
use App\Models\User;
use Illuminate\Database\Seeder;

class BarberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create barber users
        $coco = User::updateOrCreate(
            ['email' => 'coco@example.com'],
            [
                'name' => 'Coco',
                'email' => 'coco@example.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ],
        );
        $coco->assignRole('admin');

        $john = User::updateOrCreate(
            ['email' => 'john@example.com'],
            [
                'name' => 'John',
                'email' => 'john@example.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ],
        );
        $john->assignRole('admin');

        // Create barber records linked to users
        Barber::updateOrCreate(
            ['user_id' => $coco->id],
            [
                'name' => 'Coco',
                'user_id' => $coco->id,
            ],
        );

        Barber::updateOrCreate(
            ['user_id' => $john->id],
            [
                'name' => 'John',
                'user_id' => $john->id,
            ],
        );

        // Create test customer
        $testCustomer = User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ],
        );
        $testCustomer->assignRole('customer');
    }
}
