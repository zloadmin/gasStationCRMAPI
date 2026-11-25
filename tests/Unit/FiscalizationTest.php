<?php

namespace Tests\Unit;

use App\Enums\FiscalizationType;
use App\Models\Fiscalization;
use Carbon\Carbon;
use Tests\TestCase;

class FiscalizationTest extends TestCase
{
    public function test_it_casts_fiscalization_attributes(): void
    {
        $fiscalization = new Fiscalization([
            'amount' => '1250.50',
            'type' => 'cashless',
            'date' => '2026-11-25 14:30:00',
        ]);

        $this->assertSame('1250.50', $fiscalization->amount);
        $this->assertSame(FiscalizationType::Cashless, $fiscalization->type);
        $this->assertInstanceOf(Carbon::class, $fiscalization->date);
        $this->assertSame('2026-11-25 14:30:00', $fiscalization->date->format('Y-m-d H:i:s'));
    }

    public function test_it_defines_cash_and_cashless_types(): void
    {
        $this->assertSame(['cash', 'cashless'], array_column(FiscalizationType::cases(), 'value'));
    }
}
