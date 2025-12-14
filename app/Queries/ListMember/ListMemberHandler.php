<?php

namespace App\Queries\ListMember;

use App\Contracts\Repository\Auth\IUserRepository;
use App\Contracts\Repository\Member\IMemberRepository;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\Contracts\Pagination\Paginator;

class ListMemberHandler
{
    public function __construct(
        protected IMemberRepository $memberRepository,
        protected IUserRepository $userRepository
    ) {}

    public function execute(ListMemberQuery $listMemberQuery): Paginator
    {
        $query = Member::query();

        if ($listMemberQuery->search) {
            $query->where('name', 'like', '%' . $listMemberQuery->search . '%');
        }

        if ($listMemberQuery->status) {
            $query->where('members.status', $listMemberQuery->status);
        }

        $query->orderByDesc('id');

        return $query->paginate($listMemberQuery->perPage, ['*'], 'page', $listMemberQuery->page)->through(function (Member $member) {
            $member = $this->memberRepository->findById($member->getKey());

            $userCreatedBy = $this->userRepository->findById($member->created_by);
            $userUpdatedBy = $this->userRepository->findById($member->updated_by);

            $member->setCreatedBy($userCreatedBy);
            $member->setUpdatedBy($userUpdatedBy);
            return new MemberResource($member);
        });
    }
}
