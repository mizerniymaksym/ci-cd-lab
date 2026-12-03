<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tag\StoreTagRequest;
use App\Http\Requests\Tag\UpdateTagRequest;
use App\Models\Tag;
use App\Services\TagService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TagController extends Controller
{
    public function __construct(
        private readonly TagService $tagService
    ) {}

    public function index(): View
    {
        return view('tags.index', [
            'tags' => $this->tagService->listWithPlacesCount(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Tag::class);

        return view('tags.create', ['tag' => new Tag]);
    }

    public function store(StoreTagRequest $request): RedirectResponse
    {
        $this->authorize('create', Tag::class);

        $tag = $this->tagService->create($request->validated());

        return redirect()
            ->route('tags.index')
            ->with('success', "Тег «{$tag->name}» створено.");
    }

    public function edit(Tag $tag): View
    {
        $this->authorize('update', $tag);

        return view('tags.edit', ['tag' => $tag]);
    }

    public function update(UpdateTagRequest $request, Tag $tag): RedirectResponse
    {
        $this->authorize('update', $tag);

        $tag = $this->tagService->update($tag, $request->validated());

        return redirect()
            ->route('tags.index')
            ->with('success', "Тег «{$tag->name}» оновлено.");
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $this->authorize('delete', $tag);

        $name = $tag->name;
        $this->tagService->delete($tag);

        return redirect()
            ->route('tags.index')
            ->with('success', "Тег «{$name}» видалено.");
    }
}
