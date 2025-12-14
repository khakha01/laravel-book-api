<?php

namespace App\Repositories\Member;

use App\Contracts\Repository\Member\IMemberRepository;
use App\Models\Member;

class MemberRepository implements IMemberRepository
{

    public function save(Member $member): Member
    {
        $member->save();
        return $member;
    }

    public function findById(string $id): ?Member
    {
        return Member::query()->find($id);
    }

    public function delete(Member $member):bool
    {
        return $member->delete();
    }
}
