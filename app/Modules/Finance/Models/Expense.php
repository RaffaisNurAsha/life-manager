<?php

namespace App\Modules\Finance\Models;

use App\Core\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;

class Expense extends Model
{
    use BelongsToUser, SoftDeletes;

    protected $fillable = ['expense_category_id', 'amount', 'spent_at', 'note'];

    protected function casts(): array
    {
        return ['amount' => 'integer', 'spent_at' => 'datetime'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function scopeInMonth(Builder $q, CarbonInterface $month): Builder
    {
        return $q->whereBetween('spent_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()]);
    }
}
