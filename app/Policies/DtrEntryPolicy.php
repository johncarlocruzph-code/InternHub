<?php

namespace App\Policies;

use App\Models\DtrEntry;
use App\Models\User;

class DtrEntryPolicy
{
    public function view(User $user, DtrEntry $entry): bool
    {
        return $user->role === 'admin' || $entry->user_id === $user->id;
    }

    public function update(User $user, DtrEntry $entry): bool
    {
        return $entry->user_id === $user->id && $entry->status === 'pending';
    }

    public function delete(User $user, DtrEntry $entry): bool
    {
        return $user->role === 'admin'
            || ($entry->user_id === $user->id && $entry->status === 'pending');
    }
}
