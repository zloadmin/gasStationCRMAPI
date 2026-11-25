<?php

namespace Tests\Feature;

use App\Enums\FiscalizationType;
use App\Models\Fiscalization;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FiscalizationControllerTest extends TestCase
{
    use RefreshDatabase;

    private const string URL = '/api/fiscalizations';

    public function test_requires_authentication(): void
    {
        $this->getJson(self::URL)->assertUnauthorized();
    }

    public function test_index_returns_fiscalizations_ordered_by_date(): void
    {
        $user = User::factory()->create();
        Fiscalization::factory()->create(['date' => '2026-11-25 10:00:00']);
        $latest = Fiscalization::factory()->create(['date' => '2026-11-26 10:00:00']);

        $this->actingAs($user)
            ->getJson(self::URL)
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $latest->id)
            ->assertJsonPath('data.0.type', $latest->type->value);
    }

    public function test_store_persists_and_returns_fiscalization(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(self::URL, [
                'amount' => '1250.50',
                'type' => FiscalizationType::Cashless->value,
                'date' => '2026-11-25 14:30:00',
            ])
            ->assertCreated()
            ->assertJsonPath('data.amount', '1250.50')
            ->assertJsonPath('data.type', 'cashless')
            ->assertJsonPath('data.date', '2026-11-25T11:30:00.000000Z');

        $this->assertDatabaseHas('fiscalizations', [
            'amount' => '1250.50',
            'type' => 'cashless',
        ]);
    }

    public function test_store_validates_required_and_enum_fields(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(self::URL, [
                'amount' => -1,
                'type' => 'invalid',
                'date' => 'invalid',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['amount', 'type', 'date']);
    }

    public function test_show_returns_fiscalization(): void
    {
        $user = User::factory()->create();
        $fiscalization = Fiscalization::factory()->create();

        $this->actingAs($user)
            ->getJson(self::URL.'/'.$fiscalization->id)
            ->assertOk()
            ->assertJsonPath('data.id', $fiscalization->id);
    }

    public function test_update_supports_partial_changes(): void
    {
        $user = User::factory()->create();
        $fiscalization = Fiscalization::factory()->create(['type' => FiscalizationType::Cash]);

        $this->actingAs($user)
            ->patchJson(self::URL.'/'.$fiscalization->id, ['amount' => '99.99'])
            ->assertOk()
            ->assertJsonPath('data.amount', '99.99')
            ->assertJsonPath('data.type', 'cash');

        $this->assertDatabaseHas('fiscalizations', [
            'id' => $fiscalization->id,
            'amount' => '99.99',
            'type' => 'cash',
        ]);
    }

    public function test_destroy_deletes_fiscalization(): void
    {
        $user = User::factory()->create();
        $fiscalization = Fiscalization::factory()->create();

        $this->actingAs($user)
            ->deleteJson(self::URL.'/'.$fiscalization->id)
            ->assertNoContent();

        $this->assertDatabaseMissing('fiscalizations', ['id' => $fiscalization->id]);
    }
}
