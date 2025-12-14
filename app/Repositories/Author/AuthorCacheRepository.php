<?php

namespace App\Repositories\Author;

use App\Contracts\Repository\Author\IAuthorRepository;
use App\Models\Author;
use Illuminate\Cache\Repository;
use Illuminate\Support\Facades\Cache;

class AuthorCacheRepository implements IAuthorRepository
{
    protected Repository $cache;

    public function __construct(protected AuthorRepository $authorRepository)
    {
        $this->cache = Cache::driver('redis');
    }

    public function save(Author $author): Author
    {
        $this->authorRepository->save($author);
        $this->cache->forget($this->getKeyCache($author->id));
        return $author;
    }

    public function findById(string $id): ?Author
    {
        return $this->cache->remember($this->getKeyCache($id), 60 * 15, function () use ($id) {
            return $this->authorRepository->findById($id);
        });
    }

    public function delete(Author $author): bool
    {
        $result =  $this->authorRepository->delete($author);
        $this->cache->forget($this->getKeyCache($author->getKey()));
        return $result;
    }

    public function getKeyCache(string $id): string
    {
        $key = config('cache_keys.author.find_by_author_id');
        return str_replace('{id}', $id, $key);
    }
}

/**
 * str_replace(à phần cần tìm, là phần thay thế, là nội dung gốc);
 */
