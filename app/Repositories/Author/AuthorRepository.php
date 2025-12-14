<?php

namespace App\Repositories\Author;

use App\Contracts\Repository\Author\IAuthorRepository;
use App\Models\Author;

class AuthorRepository implements IAuthorRepository
{

    public function save(Author $author): Author
    {
        $author->save();
        return $author;
    }

    public function findById(string $id): ?Author
    {
        return Author::query()->find($id);
    }

    public function delete(Author $author):bool
    {
        return $author->delete();
    }
}
