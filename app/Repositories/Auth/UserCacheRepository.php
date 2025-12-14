<?php

namespace App\Repositories\Auth;

use App\Contracts\Repository\Auth\IUserRepository;
use App\Models\User;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;

class UserCacheRepository implements IUserRepository
{

    protected Repository $cache;

    public function __construct(protected UserRepository $userRepository)
    {
        $this->cache = Cache::driver('redis');
    }

    public function save(User $user): User
    {
        $this->userRepository->save($user);
        return $user;
    }

    public function findById(int $id): ?User {
        return $this->cache->remember($this->getKeyCache($id), 60 * 15, function () use ($id){
            return $this->userRepository->findById($id);
        });
    }

    protected function getKeyCache(int $id): string
    {
        return str_replace('{id}', $id, config('cache_keys.user.find_by_user_id'));
    }
}
