<?php

namespace App\Modules\Finance\Models;

use App\Core\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;

class Income extends Model
{
    use BelongsToUser, SoftDeletes;

    protected $fillable = ['income_source_id', 'amount', 'received_at', 'note'];

    protected function casts(): array
    {
        return ['amount' => 'integer', 'received_at' => 'datetime'];
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(IncomeSource::class, 'income_source_id');
    }

    public function scopeInMonth(Builder $q, CarbonInterface $month): Builder
    {
        return $q->whereBetween('received_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()]);
    }
}
