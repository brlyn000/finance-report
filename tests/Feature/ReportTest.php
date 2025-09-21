<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_user_can_view_reports()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/laporan');
        
        $response->assertStatus(200);
        $response->assertViewIs('laporan');
    }

    public function test_user_can_export_pdf_report()
    {
        $user = User::factory()->create();
        
        Transaction::factory()->create([
            'user_id' => $user->id,
            'type' => 'income',
            'amount' => 1000,
        ]);
        
        $response = $this->actingAs($user)->get('/laporan/export-pdf');
        
        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_report_filters_by_year()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get('/laporan?year=2023');
        
        $response->assertStatus(200);
        $response->assertViewHas('selectedYear', 2023);
    }
}