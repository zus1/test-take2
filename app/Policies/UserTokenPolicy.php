<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserToken;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserTokenPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {

    }

    public function view(User $user, UserToken $userToken): bool
    {
    }

    public function create(User $user): bool
    {
    }

    public function update(User $user, UserToken $userToken): bool
    {
    }

    public function delete(User $user, UserToken $userToken): bool
    {
    }

    public function restore(User $user, UserToken $userToken): bool
    {
    }

    public function forceDelete(User $user, UserToken $userToken): bool
    {
    }
}
