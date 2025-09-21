<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_categories()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/kategori');
        
        $response->assertStatus(200);
        $response->assertViewIs('kategori');
    }

    public function test_user_can_create_category()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/kategori', [
            'name' => 'Test Category',
            'type' => 'income',
            'icon' => 'fas fa-test',
            'description' => 'Test Description',
        ]);
        
        $response->assertRedirect()->with('success');
        $this->assertDatabaseHas('categories', [
            'name' => 'Test Category',
            'type' => 'income',
        ]);
    }

    public function test_user_can_update_category()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        
        $response = $this->actingAs($user)->put("/kategori/{$category->id}", [
            'name' => 'Updated Category',
            'type' => 'expense',
            'icon' => 'fas fa-updated',
            'description' => 'Updated Description',
        ]);
        
        $response->assertRedirect()->with('success');
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Updated Category',
        ]);
    }

    public function test_user_can_delete_category()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        
        $response = $this->actingAs($user)->delete("/kategori/{$category->id}");
        
        $response->assertRedirect()->with('success');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}