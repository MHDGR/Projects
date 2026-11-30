<?php

namespace Database\Seeders;

use App\Models\Pilot;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Pilot::create([
            'first_name'     => 'مهدی',
            'last_name'      => 'خسروی',
            'personnel_code' => '1001',
            'phone'          => '09331234567',
            'email'          => 'mehdi@test.com',
            'password'       => 'password123',
            'status'         => 'active',
        ]);
    }
}
