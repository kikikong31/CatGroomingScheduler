<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GroomingServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        GroomingService::create([
            'name' => 'Basic Bath & Brush',
            'description' => 'A relaxing bath with premium shampoo and a thorough brush.',
            'price' => 20.00, 
            'duration' => 45,
        ]);


        GroomingService::create([
            'name' => 'Full Kiki Groom',
            'description' => 'Bath, haircut, styling, and ear cleaning.',
            'price' => 45.00, 
            'duration' => 90,
        ]);

        GroomingService::create([
            'name' => 'Pawdicure (Nail Clip)',
            'description' => 'Gentle nail trimming and paw pad moisturizing.',
            'price' => 15.00,
            'duration' => 20,
        ]);

        GroomingService::create([
            'name' => 'Royal Spa Treatment',
            'description' => 'Blueberry facial, massage, and deep conditioning.',
            'price' => 60.00,
            'duration' => 60,
        ]);
    }
}
