<?php

namespace App\Modules\Finance\Models;

use App\Core\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivityCategory extends Model
{
    use BelongsToUser;

    protected $fillable = ['name', 'tracks_amount'];

    protected function casts(): array
    {
        return ['tracks_amount' => 'boolean'];
    }

    public function records(): HasMany
    {
        return $this->hasMany(ActivityRecord::class);
    }
}
