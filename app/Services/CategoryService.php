<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    /**
     * @return Collection<int, Category>
     */
    public function listWithPlacesCount(): Collection
    {
        return Category::query()
            ->withCount('places')
            ->orderBy('name')
            ->get();
    }

    public function paginatePlaces(Category $category, int $perPage = 10): LengthAwarePaginator
    {
        return $category->places()
            ->with('tags')
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function create(array $data): Category
    {
        return Category::create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);

        return $category;
    }

    public function delete(Category $category): void
    {
        $category->delete();
    }
}
