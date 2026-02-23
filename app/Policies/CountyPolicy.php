<?php

namespace App\Policies;

use App\Models\County;
use App\Models\User;

class CountyPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, County $county): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, County $county): bool
    {
        return true;
    }

    public function delete(User $user, County $county): bool
    {
        return true;
    }
}
