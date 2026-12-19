<?php

namespace App\Modules\Finance\Actions;

use App\Modules\Finance\Enums\GoalStatus;
use App\Modules\Finance\Enums\SavingsTxType;
use App\Modules\Finance\Models\SavingsGoal;
use App\Modules\Finance\Models\SavingsTransaction;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RecordSavingsTransaction
{
    public function __invoke(
        SavingsGoal $goal,
        SavingsTxType $type,
        int $amount,
        ?string $note = null,
        ?CarbonInterface $at = null,
    ): SavingsTransaction {
        if ($amount <= 0) {
            throw ValidationException::withMessages(['amount' => 'Nominal harus lebih dari 0.']);
        }

        return DB::transaction(function () use ($goal, $type, $amount, $note, $at) {
            // Kunci baris tujuan agar dua penarikan bersamaan tidak membuat saldo minus.
            $locked = SavingsGoal::query()->whereKey($goal->id)->lockForUpdate()->firstOrFail();

            $balance = (int) $locked->transactions()
                ->selectRaw("COALESCE(SUM(CASE WHEN type = 'deposit' THEN amount ELSE -amount END), 0) AS b")
                ->value('b');

            if ($type === SavingsTxType::Withdrawal && $amount > $balance) {
                throw ValidationException::withMessages(['amount' => 'Penarikan melebihi saldo tabungan.']);
            }

            $tx = $locked->transactions()->create([
                'type' => $type,
                'amount' => $amount,
                'note' => $note,
                'occurred_at' => $at ?? now(),
            ]);

            $newBalance = $balance + ($type === SavingsTxType::Deposit ? $amount : -$amount);
            if ($locked->status === GoalStatus::Active && $newBalance >= $locked->target_amount) {
                $locked->update(['status' => GoalStatus::Achieved]);
            }

            return $tx;
        });
    }
}
