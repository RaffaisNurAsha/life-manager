<?php

namespace App\Modules\Student\Models;

use App\Core\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\Student\Enums\AssignmentStatus;
use App\Modules\Student\Enums\Priority;
use Illuminate\Database\Eloquent\Builder;

class Assignment extends Model
{
    use BelongsToUser, SoftDeletes;

    protected $fillable = [
        'course_id', 'lecturer_id', 'title', 'description',
        'assigned_at', 'due_at', 'priority', 'status',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'due_at' => 'datetime',
            'completed_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
            'due_at_is_auto' => 'boolean',
            'status' => AssignmentStatus::class,
            'priority' => Priority::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $a) {
            $a->assigned_at ??= now();
            if ($a->due_at === null) {
                // Deadline otomatis: 3 hari sejak tugas diinput.
                $a->due_at = now()->addDays(3);
                $a->due_at_is_auto = true;
            }
            $a->lecturer_id ??= Course::query()->find($a->course_id)?->lecturer_id;
        });

        static::saving(function (self $a) {
            if ($a->isDirty('status')) {
                $a->completed_at = $a->status === AssignmentStatus::Done ? now() : null;
            }
            if ($a->exists && $a->isDirty('due_at')) {
                $a->due_at_is_auto = false;
                $a->reminder_sent_at = null;
            }
        });
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(AssignmentFile::class);
    }

    /** "Terlambat" tidak disimpan, selalu dihitung dari waktu sekarang. */
    public function isOverdue(): bool
    {
        return $this->status !== AssignmentStatus::Done && $this->due_at->isPast();
    }

    public function scopeOpen(Builder $q): Builder
    {
        return $q->where('status', '!=', AssignmentStatus::Done->value);
    }

    public function scopeOverdue(Builder $q): Builder
    {
        return $q->open()->where('due_at', '<', now());
    }
}
