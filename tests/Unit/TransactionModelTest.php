<?php

namespace Tests\Unit;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_belongs_to_user()
    {
        $user = User::factory()->create();
        $transaction = Transaction::factory()->create(['user_id' => $user->id]);
        
        $this->assertInstanceOf(User::class, $transaction->user);
        $this->assertEquals($user->id, $transaction->user->id);
    }

    public function test_transaction_belongs_to_category()
    {
        $category = Category::factory()->create();
        $transaction = Transaction::factory()->create(['category_id' => $category->id]);
        
        $this->assertInstanceOf(Category::class, $transaction->category);
        $this->assertEquals($category->id, $transaction->category->id);
    }

    public function test_transaction_amount_is_cast_to_decimal()
    {
        $transaction = Transaction::factory()->create(['amount' => 1000.50]);
        
        $this->assertEquals('1000.50', $transaction->amount);
    }

    public function test_transaction_date_is_cast_to_date()
    {
        $transaction = Transaction::factory()->create(['transaction_date' => '2024-01-15']);
        
        $this->assertInstanceOf(\Carbon\Carbon::class, $transaction->transaction_date);
    }
}