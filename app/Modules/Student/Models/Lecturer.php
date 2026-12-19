<?php

namespace App\Modules\Student\Models;

use App\Core\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lecturer extends Model
{
    use BelongsToUser, SoftDeletes;

    protected $fillable = ['name', 'email', 'phone', 'notes'];

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}
