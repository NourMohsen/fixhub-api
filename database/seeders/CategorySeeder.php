<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::firstOrCreate([
            'name' => 'Electrical'
        ]);
        Category::firstOrCreate([
            'name' => 'Carpentry'
        ]);
        Category::firstOrCreate([
            'name' => 'Painting'
        ]);
        Category::updateOrCreate([
            'name' => 'Plumbing',
            'is_active' => false,
        ]);
    }
}
