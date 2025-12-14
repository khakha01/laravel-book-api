<?php

namespace App\Repositories\Book;

use App\Contracts\Repository\Book\IBookRepository;
use App\Models\Book;
use Illuminate\Cache\Repository;
use Illuminate\Support\Facades\Cache;

class BookCacheRepository implements IBookRepository
{
    protected Repository $cache;

    public function __construct(protected BookRepository $bookRepository)
    {
        $this->cache = Cache::driver('redis');
    }

    public function save(Book $book): Book
    {
        $this->bookRepository->save($book);
        $this->cache->forget($this->getKeyCache($book->id));
        return $book;
    }

    public function findById(string $id): ?Book
    {
        return $this->cache->remember($this->getKeyCache($id), 60 * 15, function () use ($id) {
            return $this->bookRepository->findById($id);
        });
    }

    public function delete(Book $book): bool
    {
        $result =  $this->bookRepository->delete($book);
        $this->cache->forget($this->getKeyCache($book->getKey()));
        return $result;
    }

    public function getKeyCache(string $id): string
    {
        $key = config('cache_keys.book.find_by_book_id');
        return str_replace('{id}', $id, $key);
    }
}

/**
 * str_replace(à phần cần tìm, là phần thay thế, là nội dung gốc);
 */
