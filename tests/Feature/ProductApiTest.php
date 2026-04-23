<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->category = Category::create([
            'name' => 'Сладости',
            'description' => 'Продукты для сладкоежек'
        ]);
        
        $this->user = User::factory()->create([
            'email' => 'test@test.com',
            'password' => Hash::make('password'),
        ]);

        $this->token = $this->user->createToken('API Token')->plainTextToken;
    }

    public function test_create_product(): void
    {
        $response = $this->postJson('/api/products', [
            'name' => 'Шоколад',
            'description' => 'Вкусный шоколад для сладкоежек',
            'price' => 150.00,
            'category_id' => $this->category->id
        ], [
            'Authorization' => 'Bearer ' . $this->token,
        ]);


        $response->assertStatus(201)
                ->assertJsonStructure([
                    'data' => [
                        'id',
                        'name',
                        'description',
                        'price',
                        'category',
                        'created_at',
                        'updated_at',
                    ]
                ]);

        $this->assertDatabaseHas('products', [
            'name' => 'Шоколад',
            'description' => 'Вкусный шоколад для сладкоежек',
            'price' => 150.00,
            'category_id' => $this->category->id
        ]);
    }

    public function test_soft_delete_product()
    {
        $product = Product::create([
            'name' => 'Шоколад',
            'description' => 'Вкусный шоколад для сладкоежек',
            'price' => 150.00,
            'category_id' => $this->category->id
        ]);

        $response = $this->deleteJson("/api/products/{$product->id}", [], [
            'Authorization' => 'Bearer ' . $this->token,
        ]);

        $response->assertStatus(204);

        $this->assertSoftDeleted('products', [
            'id' => $product->id
        ]);
    }
}
