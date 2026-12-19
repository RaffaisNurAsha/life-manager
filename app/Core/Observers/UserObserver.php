<?php

namespace App\Core\Observers;

use App\Core\Actions\SeedUserDefaults;
use App\Models\User;

class UserObserver
{
    public function created(User $user): void
    {
        (new SeedUserDefaults)($user);
    }
}
