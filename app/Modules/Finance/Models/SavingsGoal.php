<?php

namespace App\Modules\Finance\Models;

use App\Core\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Finance\Enums\GoalStatus;
use App\Modules\Finance\Enums\SavingsTxType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class SavingsGoal extends Model
{
    use BelongsToUser, SoftDeletes;

    protected $fillable = ['name', 'target_amount', 'target_date', 'status'];

    protected function casts(): array
    {
        return ['target_amount' => 'integer', 'target_date' => 'date', 'status' => GoalStatus::class];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(SavingsTransaction::class);
    }

    /** Muat total setoran dan penarikan agar saldo bisa dihitung tanpa N+1. */
    public function scopeWithBalance(Builder $q): Builder
    {
        return $q
            ->withSum(['transactions as deposited_sum' => fn ($t) => $t->where('type', SavingsTxType::Deposit->value)], 'amount')
            ->withSum(['transactions as withdrawn_sum' => fn ($t) => $t->where('type', SavingsTxType::Withdrawal->value)], 'amount');
    }

    /** Saldo selalu turunan dari transaksi, tidak pernah diedit langsung. */
    protected function balance(): Attribute
    {
        return Attribute::get(fn () => (int) ($this->deposited_sum ?? 0) - (int) ($this->withdrawn_sum ?? 0));
    }
}
