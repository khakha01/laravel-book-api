<?php

namespace App\Helpers;

use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;

class AuthUserHelper
{
    /**
     * @return \Illuminate\Contracts\Auth\Authenticatable|User|null
     */
    public static function getUser(): Authenticatable|User|null
    {
        return Auth::guard('api-user')->user();
    }
}
