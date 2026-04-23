<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_product(): void
    {
        $category = Category::factory()->create();

        $response = $this->postJson('/api/products', [
            'name' => 'Тест',
            'price' => 10,
            'category_id' => $category->id,
        ]);

        $response->assertUnauthorized();
    }

    public function test_authenticated_user_can_create_product(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $category = Category::factory()->create();

        $response = $this->postJson('/api/products', [
            'name' => 'Виджет',
            'description' => 'Описание',
            'price' => 99.5,
            'category_id' => $category->id,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Виджет');

        $this->assertDatabaseHas('products', [
            'name' => 'Виджет',
            'category_id' => $category->id,
        ]);
    }
}
