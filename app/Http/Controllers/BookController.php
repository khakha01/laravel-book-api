<?php

namespace App\Http\Controllers;

use App\Helpers\AuthUserHelper;
use App\Http\Requests\Book\CreateBookRequest;
use App\Http\Requests\Book\DeleteBookRequest;
use App\Http\Requests\Book\ListBookRequest;
use App\Http\Requests\Book\UpdatedBookRequest;
use App\Http\Resources\BookResource;
use App\Queries\ListBook\ListBookHandler;
use App\Queries\ListBook\ListBookQuery;
use App\services\BookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{

    public function __construct(protected BookService $bookService) {}

    public function index(ListBookRequest $request): JsonResponse
    {
        $listBookQuery = new ListBookQuery(
            $request->get('page') ?: 1,
            $request->get('perPage') ?: 100,
            $request->get('search'),
            $request->get('status'),
        );

        return $this->sendPaginateResponse(app(ListBookHandler::class)->execute($listBookQuery));
    }


    public function store(CreateBookRequest $request): JsonResponse
    {
        $admin = AuthUserHelper::getUser();
        $title = $request->get('title');
        $publishedYear = $request->get('published_year');
        $status = $request->get('status');

        $this->bookService->createService($admin, $title, $publishedYear, $status);
        return $this->sendSuccessResponse();
    }


    public function show(Request $request): JsonResponse
    {
        $id = (string) $request->route('id');
        $book = $this->bookService->findById($id);
        return $this->sendSuccessResponse(new BookResource($book));
    }


    public function edit(UpdatedBookRequest $request): JsonResponse
    {
        $admin = AuthUserHelper::getUser();
        $bookId = (string) $request->route('id');
        $title = $request->get('title');
        $publishedYear = $request->get('published_year');
        $status = $request->get('status');

        $this->bookService->updateService($admin, $bookId, $title, $publishedYear, $status);
        return $this->sendSuccessResponse();
    }

    public function destroy(DeleteBookRequest $request): JsonResponse
    {
        $admin = AuthUserHelper::getUser();
        $bookId = (string) $request->route('id');
        $this->bookService->deleteService($admin, $bookId);
        return $this->sendSuccessResponse();
    }
}
