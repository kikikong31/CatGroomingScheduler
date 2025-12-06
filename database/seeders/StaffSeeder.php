<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Staff;
use App\Models\GroomingService;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::find(1) ?? User::first();

        if (!$user) {
            $this->command->error('No users found! Please register a user first.');
            return;
        }

        $user->role = 'staff';
        $user->save();

        $staff = Staff::updateOrCreate(
            ['user_id' => $user->id],
            [
                'bio' => 'Senior Cat Groomer with 5 years experience.',
                'started_at' => now(),
            ]
        );

        $staff->services()->sync([1, 2]);

        $this->command->info('Success! User ' . $user->name . ' is now a Staff member with skills.');
    }
}
