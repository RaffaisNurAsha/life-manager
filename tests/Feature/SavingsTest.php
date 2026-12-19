<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Finance\Actions\RecordSavingsTransaction;
use App\Modules\Finance\Enums\SavingsTxType;
use App\Modules\Finance\Models\SavingsGoal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SavingsTest extends TestCase
{
    use RefreshDatabase;

    private SavingsGoal $goal;
    private RecordSavingsTransaction $record;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
        $this->goal = SavingsGoal::create(['name' => 'Laptop', 'target_amount' => 8_000_000]);
        $this->record = new RecordSavingsTransaction;
    }

    public function test_balance_is_derived_from_deposits_and_withdrawals(): void
    {
        ($this->record)($this->goal, SavingsTxType::Deposit, 1_000_000);
        ($this->record)($this->goal, SavingsTxType::Withdrawal, 400_000);

        $this->assertSame(600_000, SavingsGoal::withBalance()->first()->balance);
    }

    public function test_withdrawal_larger_than_balance_is_rejected(): void
    {
        ($this->record)($this->goal, SavingsTxType::Deposit, 100_000);

        $this->expectException(ValidationException::class);

        ($this->record)($this->goal, SavingsTxType::Withdrawal, 200_000);
    }
}