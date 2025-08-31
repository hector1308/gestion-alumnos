<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_admin;
    }

    public function view(User $user, User $model): bool
    {
        return (bool) ($user->is_admin || $user->id === $model->id);
    }

    public function update(User $user, User $model): bool
    {
        return (bool) ($user->is_admin || $user->id === $model->id);
    }
}
