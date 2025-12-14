<?php

namespace App\Http\Controllers;

use App\Helpers\AuthUserHelper;
use App\Http\Requests\Author\CreateAuthorRequest;
use App\Http\Requests\Author\DeleteAuthorRequest;
use App\Http\Requests\Author\ListAuthorRequest;
use App\Http\Requests\Author\UpdatedAuthorRequest;
use App\Http\Resources\AuthorResource;
use App\Queries\ListAuthor\ListAuthorHandler;
use App\Queries\ListAuthor\ListAuthorQuery;
use App\services\AuthorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function __construct(protected AuthorService $authorService) {}

    public function index(ListAuthorRequest $request): JsonResponse
    {
        $listAuthorQuery = new ListAuthorQuery(
            $request->get('page') ?: 1,
            $request->get('perPage') ?: 100,
            $request->get('search'),
            $request->get('status'),
        );

        return $this->sendPaginateResponse(app(ListAuthorHandler::class)->execute($listAuthorQuery));
    }


    public function store(CreateAuthorRequest $request): JsonResponse
    {
        $admin = AuthUserHelper::getUser();
        $name = $request->get('name');
        $bio = $request->get('bio');

        $this->authorService->createService($admin, $name, $bio);
        return $this->sendSuccessResponse();
    }

    public function show(Request $request): JsonResponse
    {
        $id = (string) $request->route('id');
        $author = $this->authorService->findById($id);
        return $this->sendSuccessResponse(new AuthorResource($author));
    }


    public function edit(UpdatedAuthorRequest $request): JsonResponse
    {
        $admin = AuthUserHelper::getUser();
        $authorId = (string) $request->route('id');
        $name = $request->get('name');
        $bio = $request->get('bio');

        $this->authorService->updateService($admin, $authorId, $name, $bio);
        return $this->sendSuccessResponse();
    }

    public function destroy(DeleteAuthorRequest $request): JsonResponse
    {
        $admin = AuthUserHelper::getUser();
        $authorId = (string) $request->route('id');
        $this->authorService->deleteService($admin, $authorId);
        return $this->sendSuccessResponse();
    }
}
