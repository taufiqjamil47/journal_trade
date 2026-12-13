<?php

namespace Tests\Unit;

use App\Models\Symbol;
use PHPUnit\Framework\TestCase;

class SymbolPipConfigurationTest extends TestCase
{
    public function test_xau_symbol_uses_its_configured_pip_size_and_worth(): void
    {
        $symbol = new Symbol([
            'name' => 'XAUUSD',
            'pip_value' => 0.01,
            'pip_worth' => 1.00,
        ]);

        $this->assertSame(0.01, $symbol->pip_value);
        $this->assertSame(1.00, $symbol->pip_worth);
    }
}
