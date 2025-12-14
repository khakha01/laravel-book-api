<?php

namespace App\services;

use App\Contracts\Repository\Auth\IUserRepository;
use App\Contracts\Repository\Member\IMemberRepository;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class MemberService
{
    public function __construct(
        protected IMemberRepository $memberRepository,
        protected IUserRepository $userRepository
    ) {}

    public function findById(string $id): Member
    {
        $member = $this->memberRepository->findById($id);

        $userCreatedBy = $this->userRepository->findById($member->created_by);
        $userUpdatedBy = $this->userRepository->findById($member->updated_by);

        $member->setCreatedBy($userCreatedBy);
        $member->setUpdatedBy($userUpdatedBy);
        return $member;
    }

    public function createService($admin, string $name, string $email, string $phone, string $status)
    {
        $member = Member::make($name, $email, $phone, $status, $admin->id);

        DB::transaction(function () use ($member) {
            $this->memberRepository->save($member);
        });
    }

    public function updateService($admin, string $memberId, string $name, string $email, string $phone, string $status)
    {
        $member = $this->memberRepository->findById($memberId);
        if ($name !== null && $member->name !== $name) {
            $member->name = $name;
        }
        if ($email !== null && $member->email !== $email) {
            $member->email = $email;
        }
        if ($phone !== null && $member->phone !== $phone) {
            $member->phone = $phone;
        }
        if ($status !== null && $member->status !== $status) {
            $member->status = $status;
        }

        if ($member->updated_by !== $admin->getKey()) {
            $member->updated_by = $admin->getKey();
        }

        DB::transaction(function () use ($member) {
            if ($member->isDirty()) {
                $this->memberRepository->save($member);
            }
        });

        return $member;
    }

    public function deleteService($admin, string $memberId)
    {
        $member = $this->memberRepository->findById($memberId);
        if (!$member) {
            throw new NotFoundHttpException("Member not exists");
        }

        DB::transaction(function () use ($member) {
            $this->memberRepository->delete($member);
        });
    }
}
