<?php

namespace App\Providers;

use App\Contracts\Repository\Auth\IUserRepository;
use App\Contracts\Repository\Author\IAuthorRepository;
use App\Contracts\Repository\Book\IBookRepository;
use App\Contracts\Repository\Member\IMemberRepository;
use App\Repositories\Auth\UserCacheRepository;
use App\Repositories\Author\AuthorCacheRepository;
use App\Repositories\Book\BookCacheRepository;
use App\Repositories\Member\MemberCacheRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        # users
        $this->app->bind(IUserRepository::class, UserCacheRepository::class);
        # members
        $this->app->bind(IMemberRepository::class, MemberCacheRepository::class);
        # books
        $this->app->bind(IBookRepository::class, BookCacheRepository::class);
        # categories
        $this->app->bind(IBookRepository::class, BookCacheRepository::class);
        # authors
        $this->app->bind(IAuthorRepository::class, AuthorCacheRepository::class);
    }


    public function boot(): void
    {
        //
    }
}
