<?php

namespace App\Core\Models;

use App\Core\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class PushSubscription extends Model
{
    use BelongsToUser;

    protected $fillable = ['endpoint', 'endpoint_hash', 'p256dh', 'auth_token', 'user_agent'];

    protected static function booted(): void
    {
        static::saving(fn (self $m) => $m->endpoint_hash = hash('sha256', $m->endpoint));
    }
}
