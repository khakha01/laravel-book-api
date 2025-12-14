<?php

namespace App\Contracts\Repository\Categories;

use App\Models\Category;

interface ICategoryRepository
{
    public function save(Category $category) :Category;

    public function findById(string $id) :?Category;

    public function delete(Category $category): bool;
}
