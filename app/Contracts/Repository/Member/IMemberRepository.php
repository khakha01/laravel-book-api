<?php

namespace App\Contracts\Repository\Member;

use App\Models\Member;

interface IMemberRepository
{
    public function save(Member $member) :Member;

    public function findById(string $id) :?Member;

    public function delete(Member $member): bool;
}
