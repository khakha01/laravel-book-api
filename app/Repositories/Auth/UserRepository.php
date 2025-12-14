<?php

namespace App\Repositories\Auth;

use App\Contracts\Repository\Auth\IUserRepository;
use App\Models\User;

class UserRepository implements IUserRepository
{
    public function save(User $user): User
    {
        $user->save();
        return $user;
    }

    public function findById(int $id): ?User
    {
        return User::query()->find($id);
    }
}
