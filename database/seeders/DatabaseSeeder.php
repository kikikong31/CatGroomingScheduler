<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Staff;
use App\Models\Pet;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(GroomingServiceSeeder::class);
        
        echo "Services seeded...\n";

        User::create([
            'name' => 'Manager',
            'email' => 'manager@test.com',
            'password' => bcrypt('password'), 
            'role' => 'manager',
            'email_verified_at' => now(),
        ]);
        
        echo "Manager (manager@test.com) created...\n";

        $staffUser = User::create([
            'name' => 'Staff 01',
            'email' => 'staff01@test.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
            'email_verified_at' => now(),
        ]);

        $staffProfile = Staff::create([
            'user_id' => $staffUser->id,
            'bio' => 'Senior Groomer',
            'started_at' => now(),
        ]);

        $staffProfile->services()->attach([1, 2, 3, 4, 5]);
        
        echo "Staff01 (staff01@test.com) created...\n";

        $customer = User::create([
            'name' => 'Customer User',
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        // DEMO Pet
        Pet::create([
            'user_id' => $customer->id,
            'name' => 'Kitty',
            'type' => 'British Shorthair',
            'age' => 2,
            // 'image' => null, 
        ]);
        
        echo "User (user@test.com) created...\n";
    }
}
