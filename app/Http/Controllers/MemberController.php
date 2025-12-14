<?php

namespace App\Http\Controllers;

use App\Helpers\AuthUserHelper;
use App\Http\Requests\Member\CreateMemberRequest;
use App\Http\Requests\Member\DeleteMemberRequest;
use App\Http\Requests\Member\ListMemberRequest;
use App\Http\Requests\Member\UpdatedMemberRequest;
use App\Http\Resources\MemberResource;
use App\Queries\ListMember\ListMemberHandler;
use App\Queries\ListMember\ListMemberQuery;
use App\services\MemberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function __construct(
        protected MemberService $memberService
    ) {}

    public function index(ListMemberRequest $request): JsonResponse
    {
        $listMemberQuery = new ListMemberQuery(
            $request->get('page') ?: 1,
            $request->get('perPage') ?: 100,
            $request->get('search'),
            $request->get('status'),
        );

        return $this->sendPaginateResponse(app(ListMemberHandler::class)->execute($listMemberQuery));
    }

    public function store(CreateMemberRequest $request): JsonResponse
    {
        $admin = AuthUserHelper::getUser();
        $name = $request->get('name');
        $email = $request->get('email');
        $phone = $request->get('phone');
        $status = $request->get('status');

        $this->memberService->createService($admin, $name, $email, $phone, $status);

        return $this->sendSuccessResponse();
    }

    public function show(Request $request): JsonResponse
    {
        $id = (string) $request->route('id');
        $member = $this->memberService->findById($id);
        return $this->sendSuccessResponse(new MemberResource($member));
    }

    public function edit(UpdatedMemberRequest $request): JsonResponse
    {
        $admin = AuthUserHelper::getUser();
        $memberId = (string) $request->route('id');
        $name = $request->get('name');
        $email = $request->get('email');
        $phone = $request->get('phone');
        $status = $request->get('status');
        $this->memberService->updateService($admin, $memberId, $name, $email, $phone, $status);

        return $this->sendSuccessResponse();
    }

    public function destroy(DeleteMemberRequest $request): JsonResponse
    {
        $admin = AuthUserHelper::getUser();
        $memberId = (string) $request->route('id');
        $this->memberService->deleteService($admin, $memberId);
        return $this->sendSuccessResponse();
    }
}
