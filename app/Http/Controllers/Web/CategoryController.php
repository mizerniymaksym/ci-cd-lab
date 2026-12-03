<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $categoryService
    ) {}

    public function index(): View
    {
        return view('categories.index', [
            'categories' => $this->categoryService->listWithPlacesCount(),
        ]);
    }

    public function show(Category $category): View
    {
        return view('categories.show', [
            'category' => $category,
            'places' => $this->categoryService->paginatePlaces($category),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Category::class);

        return view('categories.create', [
            'category' => new Category(['is_active' => true, 'color' => '#0d6efd']),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $this->authorize('create', Category::class);

        $category = $this->categoryService->create($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', "Категорію «{$category->name}» створено.");
    }

    public function edit(Category $category): View
    {
        $this->authorize('update', $category);

        return view('categories.edit', ['category' => $category]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $this->authorize('update', $category);

        $category = $this->categoryService->update($category, $request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', "Категорію «{$category->name}» оновлено.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);

        $name = $category->name;
        $this->categoryService->delete($category);

        return redirect()
            ->route('categories.index')
            ->with('success', "Категорію «{$name}» видалено. Її місця залишились без категорії.");
    }
}
