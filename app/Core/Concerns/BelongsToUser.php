<?php

namespace App\Core\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * Isolasi data per pengguna: query otomatis dibatasi ke user yang login,
 * dan user_id terisi otomatis saat membuat data.
 * Catatan: di queue/scheduler tidak ada user login, jadi scope ini tidak aktif.
 * Di sana pakai withoutGlobalScope('owner') dan filter user_id secara eksplisit.
 */
trait BelongsToUser
{
    protected static function bootBelongsToUser(): void
    {
        static::addGlobalScope('owner', function (Builder $query) {
            if (Auth::hasUser()) {
                $query->where($query->getModel()->getTable().'.user_id', Auth::id());
            }
        });

        static::creating(function (Model $model) {
            if (! $model->user_id && Auth::hasUser()) {
                $model->user_id = Auth::id();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
