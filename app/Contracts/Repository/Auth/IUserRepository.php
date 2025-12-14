<?php

namespace App\Contracts\Repository\Auth;

use App\Models\User;

interface IUserRepository
{
    public function save(User $user): User;

    public function findById(int $id): ?User;
}
