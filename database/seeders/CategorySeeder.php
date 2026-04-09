<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $categories = ['Teknologi', 'Bisnis', 'Kesehatan', 'Pendidikan', 'Hiburan'];

    foreach ($categories as $name) {
        \App\Models\Category::create(['name' => $name]);
    }
}
}
