<?php

namespace App\Queries\ListBook;

use App\Contracts\Repository\Auth\IUserRepository;
use App\Contracts\Repository\Book\IBookRepository;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Contracts\Pagination\Paginator;

class ListBookHandler
{
    public function __construct(
        protected IBookRepository $bookRepository,
        protected IUserRepository $userRepository
    ) {}

    public function execute(ListBookQuery $listBookQuery): Paginator
    {
        $query = Book::query();

        if ($listBookQuery->search) {
            $query->where('title', 'like', '%' . $listBookQuery->search . '%');
        }

        if ($listBookQuery->status) {
            $query->where('books.status', $listBookQuery->status);
        }

        $query->orderByDesc('id');

        return $query->paginate($listBookQuery->perPage, ['*'], 'page', $listBookQuery->page)->through(function (Book $book) {
            $book = $this->bookRepository->findById($book->getKey());

            $userCreatedBy = $this->userRepository->findById($book->created_by);
            $userUpdatedBy = $this->userRepository->findById($book->updated_by);

            $book->setCreatedBy($userCreatedBy);
            $book->setUpdatedBy($userUpdatedBy);
            return new BookResource($book);
        });
    }
}
