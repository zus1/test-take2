<?php

namespace App\Repositories;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class UserRepository extends BaseRepository
{
    protected const MODEL = User::class;

    public function findByEmail(string $email): Model
    {
        return $this->firstOr404(['email' => $email]);
    }

    public function create(array $data): Model
    {
        $user = new User();
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);
        $user->first_name = $data['first_name'];
        $user->last_name = $data['last_name'];
        $user->dob = $data['dob'];
        $user->active = true;

        $user->save();

        return $user;
    }

    public function verify(User $user): Model
    {
        $user->is_email_verified = true;
        $user->email_verified_at = Carbon::now();

        $user->save();

        return $user;
    }

    public function updatePassword(User $user, array $data): Model
    {
        $user->password = Hash::make($data['password']);
        $user->save();

        return $user;
    }
}
