<?php

namespace App\Contracts\Repository\Author;

use App\Models\Author;

interface IAuthorRepository
{
    public function save(Author $author): Author;

    public function findById(string $id): ?Author;

        public function delete(Author $author): bool;

}
