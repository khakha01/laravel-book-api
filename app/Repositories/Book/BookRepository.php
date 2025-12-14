<?php

namespace App\Repositories\Book;

use App\Contracts\Repository\Book\IBookRepository;
use App\Models\Book;

class BookRepository implements IBookRepository
{

    public function save(Book $book): Book
    {
        $book->save();
        return $book;
    }

    public function findById(string $id): ?Book
    {
        return Book::query()->find($id);
    }

    public function delete(Book $book):bool
    {
        return $book->delete();
    }
}
