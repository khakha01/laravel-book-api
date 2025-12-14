<?php

namespace App\Queries\ListCategory;

use App\Contracts\Repository\Auth\IUserRepository;
use App\Contracts\Repository\Categories\ICategoryRepository;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Contracts\Pagination\Paginator;

class ListCategoryHandler
{
    public function __construct(
        protected ICategoryRepository $categoryRepository,
        protected IUserRepository $userRepository
    ) {}

    public function execute(ListCategoryQuery $listCategoryQuery): Paginator
    {
        $query = Category::query();

        if ($listCategoryQuery->search) {
            $query->where('name', 'like', '%' . $listCategoryQuery->search . '%');
        }

        $query->orderByDesc('id');

        return $query->paginate($listCategoryQuery->perPage, ['*'], 'page', $listCategoryQuery->page)->through(function (Category $category) {
            $category = $this->categoryRepository->findById($category->getKey());

            $userCreatedBy = $this->userRepository->findById($category->created_by);
            $userUpdatedBy = $this->userRepository->findById($category->updated_by);

            $category->setCreatedBy($userCreatedBy);
            $category->setUpdatedBy($userUpdatedBy);
            return new CategoryResource($category);
        });
    }
}
