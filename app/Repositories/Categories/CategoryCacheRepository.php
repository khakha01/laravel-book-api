<?php

namespace App\Repositories\Categories;

use App\Contracts\Repository\Categories\ICategoryRepository;
use App\Models\Category;
use App\Repositories\Categories\CategoryRepository;
use Illuminate\Cache\Repository;
use Illuminate\Support\Facades\Cache;

class CategoryCacheRepository implements ICategoryRepository
{
    protected Repository $cache;

    public function __construct(protected CategoryRepository $categoryRepository)
    {
        $this->cache = Cache::driver('redis');
    }

    public function save(Category $category): Category
    {
        $this->categoryRepository->save($category);
        $this->cache->forget($this->getKeyCache($category->id));
        return $category;
    }

    public function findById(string $id): ?Category
    {
        return $this->cache->remember($this->getKeyCache($id), 60 * 15, function () use ($id) {
            return $this->categoryRepository->findById($id);
        });
    }

    public function delete(Category $category): bool
    {
        $result =  $this->categoryRepository->delete($category);
        $this->cache->forget($this->getKeyCache($category->getKey()));
        return $result;
    }

    public function getKeyCache(string $id): string
    {
        $key = config('cache_keys.categories.find_by_category_id');
        return str_replace('{id}', $id, $key);
    }
}

/**
 * str_replace(à phần cần tìm, là phần thay thế, là nội dung gốc);
 */
