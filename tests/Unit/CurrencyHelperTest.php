<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CurrencyHelperTest extends TestCase
{
    public function test_format_currency_basic()
    {
        $this->assertEquals('$1,000', formatCurrency(1000));
        $this->assertEquals('$1,500.50', formatCurrency(1500.50));
        $this->assertEquals('$0', formatCurrency(0));
    }

    public function test_format_currency_short()
    {
        $this->assertEquals('$1K', formatCurrency(1000, true));
        $this->assertEquals('$1.5M', formatCurrency(1500000, true));
        $this->assertEquals('$2.1B', formatCurrency(2100000000, true));
        $this->assertEquals('$500', formatCurrency(500, true));
    }

    public function test_format_currency_decimal_handling()
    {
        $this->assertEquals('$100', formatCurrency(100.00));
        $this->assertEquals('$100.50', formatCurrency(100.50));
        $this->assertEquals('$100.05', formatCurrency(100.05));
    }
}