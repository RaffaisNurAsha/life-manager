<?php

namespace App\Modules\Finance\Models;

use App\Core\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\Finance\Enums\SavingsTxType;

class SavingsTransaction extends Model
{
    use BelongsToUser;

    protected $fillable = ['savings_goal_id', 'type', 'amount', 'note', 'occurred_at'];

    protected function casts(): array
    {
        return ['amount' => 'integer', 'occurred_at' => 'datetime', 'type' => SavingsTxType::class];
    }

    public function goal(): BelongsTo
    {
        return $this->belongsTo(SavingsGoal::class, 'savings_goal_id');
    }
}
