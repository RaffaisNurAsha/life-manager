<?php

namespace App\Modules\Student\Models;

use App\Core\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    use BelongsToUser;

    protected $fillable = ['course_id', 'day_of_week', 'start_time', 'end_time', 'room', 'notes'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
