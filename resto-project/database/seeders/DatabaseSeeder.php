<?php

namespace Database\Seeders;

use App\Models\Food;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Food::insert([
            ['name' => 'چلو کباب کوبیده', 'description' => 'با گوجه و برنج زعفرانی', 'price' => 250000, 'image_url' => null, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'قورمه سبزی', 'description' => 'با برنج ایرانی', 'price' => 180000, 'image_url' => null, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'دوغ', 'description' => 'دوغ محلی', 'price' => 30000, 'image_url' => null, 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
