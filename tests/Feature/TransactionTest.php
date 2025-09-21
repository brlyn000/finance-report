<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_user_can_create_income_transaction()
    {
        $user = User::factory()->create();
        $category = Category::where('type', 'income')->first();
        
        $response = $this->actingAs($user)->post('/transaksi', [
            'category_id' => $category->id,
            'type' => 'income',
            'description' => 'Test Income',
            'amount' => 1000,
            'month' => '01',
            'year' => 2024,
        ]);
        
        $response->assertRedirect()->with('success');
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'type' => 'income',
            'amount' => 1000,
        ]);
    }

    public function test_user_can_create_expense_transaction()
    {
        $user = User::factory()->create();
        $category = Category::where('type', 'expense')->first();
        
        $response = $this->actingAs($user)->post('/transaksi', [
            'category_id' => $category->id,
            'type' => 'expense',
            'description' => 'Test Expense',
            'amount' => 500,
            'month' => '01',
            'year' => 2024,
        ]);
        
        $response->assertRedirect()->with('success');
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'type' => 'expense',
            'amount' => 500,
        ]);
    }

    public function test_user_can_update_transaction()
    {
        $user = User::factory()->create();
        $transaction = Transaction::factory()->create(['user_id' => $user->id]);
        
        $response = $this->actingAs($user)->put("/transaksi/{$transaction->id}", [
            'category_id' => $transaction->category_id,
            'description' => 'Updated Description',
            'amount' => 750,
            'month' => '02',
            'year' => 2024,
        ]);
        
        $response->assertRedirect()->with('success');
        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'description' => 'Updated Description',
            'amount' => 750,
        ]);
    }

    public function test_user_can_delete_transaction()
    {
        $user = User::factory()->create();
        $transaction = Transaction::factory()->create(['user_id' => $user->id]);
        
        $response = $this->actingAs($user)->delete("/transaksi/{$transaction->id}");
        
        $response->assertRedirect()->with('success');
        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
    }
}