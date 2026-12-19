<?php

namespace App\Modules\Student\Models;

use App\Core\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssignmentFile extends Model
{
    use BelongsToUser;

    public const ATTACHMENT = 'attachment';
    public const SUBMISSION = 'submission';

    protected $fillable = ['assignment_id', 'kind', 'disk', 'path', 'original_name', 'mime', 'size'];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }
}
