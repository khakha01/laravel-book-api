<?php

namespace App\Contracts\Repository\Book;

use App\Models\Book;

interface IBookRepository
{
    public function save(Book $book) :Book;

    public function findById(string $id) :?Book;

    public function delete(Book $book): bool;
}
