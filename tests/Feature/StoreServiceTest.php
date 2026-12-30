<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_service(): void
    {
        $category = Category::query()->create([
            'name' => 'Plumbing',
        ]);

        $response = $this->postJson('/api/v1/services', [
            'name' => 'Fix Water Leak',
            'category_id' => $category->id,
            'description' => 'Repair a leaking pipe',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Fix Water Leak')
            ->assertJsonPath('data.category_id', $category->id);

        $this->assertDatabaseHas('services', [
            'name' => 'Fix Water Leak',
            'category_id' => $category->id,
            'description' => 'Repair a leaking pipe',
        ]);
    }

    public function test_it_rejects_a_duplicate_name_in_the_same_category(): void
    {
        $category = Category::query()->create([
            'name' => 'Electrical',
        ]);

        $this->postJson('/api/v1/services', [
            'name' => 'Fix Wiring',
            'category_id' => $category->id,
        ])->assertCreated();

        $this->postJson('/api/v1/services', [
            'name' => 'Fix Wiring',
            'category_id' => $category->id,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['name']);
    }

    public function test_it_requires_a_name_and_an_existing_category(): void
    {
        $response = $this->postJson('/api/v1/services', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'category_id']);
    }
}
