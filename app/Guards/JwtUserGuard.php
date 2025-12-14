<?php

namespace App\Guards;

use App\Contracts\Repository\Auth\IUserRepository;
use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;

class JwtUserGuard implements Guard
{
    protected Authenticatable|User|null $user = null;

    public function __construct(
        protected IUserRepository $userRepository,
        protected Request $request
    ) {}

    public function check()
    {
        return ! is_null($this->user());
    }

    /**
     * @return bool
     */
    public function guest()
    {
        return is_null($this->user());
    }

    public function user()
    {
        if ($this->user) {
            return $this->user;
        }

        $token = $this->request->bearerToken();
        if (!$token) {
            return null;
        }

        $payload = JWT::decode($token, new Key(config('app.key'), 'HS256'));
        $id = $payload->sub;
        if (!$id) {
            throw new AuthorizationException('JWT Token is missing');
        }

        $user = $this->userRepository->findById($id);
        if (!$user) {
            throw new AuthorizationException('JWT Token is missing');
        }

        $this->setUser($user); // dùng để lưu thông tin user hiện tại vào guard
        return $user;
    }

    public function id()
    {
        return $this->user()->getAuthIdentifier();
    }

    public function validate(array $credentials = [])
    {
        if (empty($credentials['id'])) {
            return false;
        }
        $user = $this->userRepository->findById($credentials['id']);
        if (!$user) {
            return false;
        }
        $this->setUser($user);
        return true;
    }

    public function hasUser()
    {
        return ! is_null($this->user);
    }

    public function setUser(Authenticatable $user)
    {
        $this->user = $user;
        return $this;
    }

}
