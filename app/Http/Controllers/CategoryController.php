<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidationMessages;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use ValidationMessages;

    public function index(): View
    {
        $categories = Category::query()
            ->withCount('places')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function show(Category $category): View
    {
        $places = $category->places()
            ->with('tags')
            ->orderBy('name')
            ->paginate(10);

        return view('categories.show', compact('category', 'places'));
    }

    public function create(): View
    {
        $this->authorize('create', Category::class);

        return view('categories.create', [
            'category' => new Category(['is_active' => true, 'color' => '#0d6efd']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Category::class);
        $category = Category::create($this->validateCategory($request));

        return redirect()
            ->route('categories.index')
            ->with('success', "Категорію «{$category->name}» створено.");
    }

    public function edit(Category $category): View
    {
        $this->authorize('update', $category);

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $this->authorize('update', $category);
        $category->update($this->validateCategory($request, $category));

        return redirect()
            ->route('categories.index')
            ->with('success', "Категорію «{$category->name}» оновлено.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorize('delete', $category);
        $name = $category->name;
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', "Категорію «{$name}» видалено. Її місця залишились без категорії.");
    }

    private function validateCategory(Request $request, ?Category $category = null): array
    {
        $request->merge([
            'slug' => $request->input('slug') ?: Str::slug((string) $request->input('name')),
        ]);

        return $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'slug' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('categories', 'slug')->ignore($category?->id)],
            'icon' => ['nullable', 'string', 'max:50'],
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_active' => ['boolean'],
        ], $this->messages(), [
            'name' => 'Назва',
            'slug' => 'Slug',
            'icon' => 'Іконка',
            'color' => 'Колір',
        ]);
    }
}
