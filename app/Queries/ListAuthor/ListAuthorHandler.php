<?php

namespace App\Queries\ListAuthor;

use App\Contracts\Repository\Auth\IUserRepository;
use App\Contracts\Repository\Author\IAuthorRepository;
use App\Http\Resources\AuthorResource;
use App\Models\Author;
use App\Queries\ListAuthor\ListAuthorQuery;
use Illuminate\Contracts\Pagination\Paginator;

class ListAuthorHandler
{
    public function __construct(
        protected IAuthorRepository $authorRepository,
        protected IUserRepository $userRepository
    ) {}

    public function execute(ListAuthorQuery $listAuthorQuery): Paginator
    {
        $query = Author::query();

        if ($listAuthorQuery->search) {
            $query->where('name', 'like', '%' . $listAuthorQuery->search . '%');
        }

        $query->orderByDesc('id');

        return $query->paginate($listAuthorQuery->perPage, ['*'], 'page', $listAuthorQuery->page)->through(function (Author $author) {
            $author = $this->authorRepository->findById($author->getKey());

            $userCreatedBy = $this->userRepository->findById($author->created_by);
            $userUpdatedBy = $this->userRepository->findById($author->updated_by);

            $author->setCreatedBy($userCreatedBy);
            $author->setUpdatedBy($userUpdatedBy);
            return new AuthorResource($author);
        });
    }
}
