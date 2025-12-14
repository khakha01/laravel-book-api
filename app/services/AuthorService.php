<?php

namespace App\services;

use App\Contracts\Repository\Auth\IUserRepository;
use App\Contracts\Repository\Author\IAuthorRepository;
use App\Models\Author;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AuthorService
{
    public function __construct(protected IAuthorRepository $authorRepository, protected IUserRepository $userRepository) {}

    public function findById(string $id): Author
    {
        $author = $this->authorRepository->findById($id);

        $userCreatedBy = $this->userRepository->findById($author->created_by);
        $userUpdatedBy = $this->userRepository->findById($author->updated_by);

        $author->setCreatedBy($userCreatedBy);
        $author->setUpdatedBy($userUpdatedBy);

        return $author;
    }

    public function createService($admin, string $name, string $bio): Author
    {
        $author = Author::make($name, $bio, $admin->id);

        return DB::transaction(function () use ($author) {
            $this->authorRepository->save($author);
            return $author;
        });
    }

    public function updateService($admin, string $authorId, string $name, string $bio): Author
    {
        $author = $this->authorRepository->findById($authorId);

        if ($name !== null && $author->name !== $name) {
            $author->name = $name;
        }

        if ($bio !== null && $author->bio !== $bio) {
            $author->bio = $bio;
        }

        if ($author->updated_by !== $admin->getKey()) {
            $author->updated_by = $admin->getKey();
        }

        return DB::transaction(function () use ($author) {
            if ($author->isDirty()) {
                $this->authorRepository->save($author);
                return $author;
            }
        });
    }

    public function deleteService($admin, string $authorId): void
    {
        $author = $this->authorRepository->findById($authorId);
        if (!$author) {
            throw new NotFoundHttpException("Author not exists");
        }

        DB::transaction(function () use ($author) {
            $this->authorRepository->delete($author);
        });
    }
}
