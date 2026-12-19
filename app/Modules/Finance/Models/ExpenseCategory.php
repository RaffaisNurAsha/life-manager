<?php

namespace App\Modules\Finance\Models;

use App\Core\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExpenseCategory extends Model
{
    use BelongsToUser;

    protected $fillable = ['name', 'color'];

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
