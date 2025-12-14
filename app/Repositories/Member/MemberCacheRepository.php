<?php

namespace App\Repositories\Member;

use App\Contracts\Repository\Member\IMemberRepository;
use App\Models\Member;
use Illuminate\Cache\Repository;
use Illuminate\Support\Facades\Cache;

class MemberCacheRepository implements IMemberRepository
{
    protected Repository $cache;

    public function __construct(protected MemberRepository $memberRepository)
    {
        $this->cache = Cache::driver('redis');
    }

    public function save(Member $member): Member
    {
        $this->memberRepository->save($member);
        $this->cache->forget($this->getKeyCache($member->id));
        return $member;
    }

    public function findById(string $id): ?Member
    {
        return $this->cache->remember($this->getKeyCache($id), 60 * 15, function () use ($id) {
            return $this->memberRepository->findById($id);
        });
    }

    public function delete(Member $member): bool
    {
        $result =  $this->memberRepository->delete($member);
        $this->cache->forget($this->getKeyCache($member->getKey()));
        return $result;
    }

    public function getKeyCache(string $id): string
    {
        $key = config('cache_keys.member.find_by_member_id');
        return str_replace('{id}', $id, $key);
    }
}

/**
 * str_replace(à phần cần tìm, là phần thay thế, là nội dung gốc);
 */
