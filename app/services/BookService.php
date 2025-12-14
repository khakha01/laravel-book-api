<?php

namespace App\services;

use App\Contracts\Repository\Auth\IUserRepository;
use App\Contracts\Repository\Book\IBookRepository;
use App\Helpers\IsbnGenerator;
use App\Models\Book;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class BookService
{
    public function __construct(protected IBookRepository $bookRepository, protected IUserRepository $userRepository) {}

    public function findById(string $id): Book
    {
        $book = $this->bookRepository->findById($id);

        $userCreatedBy = $this->userRepository->findById($book->created_by);
        $userUpdatedBy = $this->userRepository->findById($book->updated_by);

        $book->setCreatedBy($userCreatedBy);
        $book->setUpdatedBy($userUpdatedBy);

        return $book;
    }

    public function createService($admin, string $title, int $publishedYear, string $status): Book
    {
        $isbn = IsbnGenerator::generate();
        $book = Book::make($title, $isbn, $publishedYear, $status, $admin->id);

        return DB::transaction(function () use ($book) {
            $this->bookRepository->save($book);
            return $book;
        });
    }

    public function updateService($admin, string $bookId, string $title, string $publishedYear, string $status): Book
    {
        $book = $this->bookRepository->findById($bookId);

        if ($title !== null && $book->title !== $title) {
            $book->title = $title;
        }
        if ($publishedYear !== null && $book->published_year !== $publishedYear) {
            $book->published_year = $publishedYear;
        }
        if ($status !== null && $book->status !== $status) {
            $book->status = $status;
        }

        if ($book->updated_by !== $admin->getKey()) {
            $book->updated_by = $admin->getKey();
        }

        return DB::transaction(function () use ($book) {
            if ($book->isDirty()) {
                $this->bookRepository->save($book);
                return $book;
            }
        });
    }

    public function deleteService($admin, string $bookId): void
    {
        $book = $this->bookRepository->findById($bookId);
        if (!$book) {
            throw new NotFoundHttpException("Book not exists");
        }

        DB::transaction(function () use ($book) {
            $this->bookRepository->delete($book);
        });
    }
}
