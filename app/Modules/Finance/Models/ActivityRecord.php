<?php

namespace App\Modules\Finance\Models;

use App\Core\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class ActivityRecord extends Model
{
    use BelongsToUser, SoftDeletes;

    protected $fillable = ['activity_category_id', 'name', 'amount', 'description', 'occurred_at'];

    protected function casts(): array
    {
        return ['amount' => 'integer', 'occurred_at' => 'datetime'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ActivityCategory::class, 'activity_category_id');
    }

    /** Contoh: "12 hari yang lalu". */
    protected function relativeTime(): Attribute
    {
        return Attribute::get(fn () => $this->occurred_at->locale('id')->diffForHumans());
    }
}
