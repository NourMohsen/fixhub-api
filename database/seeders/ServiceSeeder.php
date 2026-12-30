<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            'Plumbing' => ['Fix Water Leak', 'Install Faucet', 'Unclog Drain'],
            'Electrical' => ['Install Socket', 'Fix Wiring', 'Install Lighting'],
            'Air Conditioning' => ['AC Cleaning', 'AC Installation', 'AC Repair'],
            'Carpentry' => ['Door Repair', 'Furniture Assembly', 'Cabinet Installation'],
        ];

        foreach ($services as $categoryName => $names) {
            $category = Category::where('name', $categoryName)->firstOrFail();

            foreach ($names as $name) {
                Service::updateOrCreate(
                    ['name' => $name],
                    ['category_id' => $category->id],
                    ['is_active' => $category->is_active]
                );
            }
        }
    }
}
