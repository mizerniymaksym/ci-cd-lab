<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidationMessages;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TagController extends Controller
{
    use ValidationMessages;

    public function index(): View
    {
        $tags = Tag::query()
            ->withCount('places')
            ->orderBy('name')
            ->get();

        return view('tags.index', compact('tags'));
    }

    public function create(): View
    {
        $this->authorize('create', Tag::class);

        return view('tags.create', ['tag' => new Tag]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Tag::class);
        $tag = Tag::create($this->validateTag($request));

        return redirect()
            ->route('tags.index')
            ->with('success', "Тег «{$tag->name}» створено.");
    }

    public function edit(Tag $tag): View
    {
        $this->authorize('update', $tag);

        return view('tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $this->authorize('update', $tag);
        $tag->update($this->validateTag($request, $tag));

        return redirect()
            ->route('tags.index')
            ->with('success', "Тег «{$tag->name}» оновлено.");
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $this->authorize('delete', $tag);
        $name = $tag->name;
        $tag->delete();

        return redirect()
            ->route('tags.index')
            ->with('success', "Тег «{$name}» видалено.");
    }

    private function validateTag(Request $request, ?Tag $tag = null): array
    {
        $request->merge([
            'slug' => $request->input('slug') ?: Str::slug((string) $request->input('name')),
        ]);

        return $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('tags', 'name')->ignore($tag?->id)],
            'slug' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('tags', 'slug')->ignore($tag?->id)],
        ], $this->messages(), [
            'name' => 'Назва',
            'slug' => 'Slug',
        ]);
    }
}
