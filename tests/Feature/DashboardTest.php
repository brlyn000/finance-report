<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_dashboard_loads_for_authenticated_user()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
    }

    public function test_dashboard_shows_correct_totals()
    {
        $user = User::factory()->create();
        
        Transaction::factory()->create([
            'user_id' => $user->id,
            'type' => 'income',
            'amount' => 1000,
        ]);
        
        Transaction::factory()->create([
            'user_id' => $user->id,
            'type' => 'expense',
            'amount' => 300,
        ]);
        
        $response = $this->actingAs($user)->get('/dashboard');
        
        $response->assertStatus(200);
        $response->assertViewHas('totalIncome', 1000);
        $response->assertViewHas('totalExpense', 300);
        $response->assertViewHas('balance', 700);
    }

    public function test_unauthenticated_user_redirected_to_login()
    {
        $response = $this->get('/dashboard');
        
        $response->assertRedirect('/login');
    }
}