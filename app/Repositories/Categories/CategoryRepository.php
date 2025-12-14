<?php

namespace App\Repositories\Categories;

use App\Contracts\Repository\Categories\ICategoryRepository;
use App\Models\Category;

class CategoryRepository implements ICategoryRepository
{

    public function save(Category $category): Category
    {
        $category->save();
        return $category;
    }

    public function findById(string $id): ?Category
    {
        return Category::query()->find($id);
    }

    public function delete(Category $category):bool
    {
        return $category->delete();
    }
}
