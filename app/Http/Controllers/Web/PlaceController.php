<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Place\StorePlaceRequest;
use App\Http\Requests\Place\UpdatePlaceRequest;
use App\Models\Category;
use App\Models\Place;
use App\Models\Tag;
use App\Services\PlaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function __construct(
        private readonly PlaceService $placeService
    ) {}

    public function index(Request $request): View
    {
        return view('places.index', [
            'places' => $this->placeService->getPaginatedList($request->only('category_id')),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function show(Place $place): View
    {
        return view('places.show', [
            'place' => $place->load(['category', 'tags', 'user']),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Place::class);

        return view('places.create', $this->formData(new Place(['is_verified' => false])));
    }

    public function store(StorePlaceRequest $request): RedirectResponse
    {
        $this->authorize('create', Place::class);

        $place = $this->placeService->create($request->validated(), $request->user());

        return redirect()
            ->route('places.index')
            ->with('success', "Місце «{$place->name}» успішно створено.");
    }

    public function edit(Place $place): View
    {
        $this->authorize('update', $place);

        return view('places.edit', $this->formData($place->load('tags')));
    }

    public function update(UpdatePlaceRequest $request, Place $place): RedirectResponse
    {
        $this->authorize('update', $place);

        $place = $this->placeService->update($place, $request->validated());

        return redirect()
            ->route('places.index')
            ->with('success', "Місце «{$place->name}» успішно оновлено.");
    }

    public function destroy(Place $place): RedirectResponse
    {
        $this->authorize('delete', $place);

        $name = $place->name;
        $this->placeService->delete($place);

        return redirect()
            ->route('places.index')
            ->with('success', "Місце «{$name}» видалено.");
    }

    private function formData(Place $place): array
    {
        return [
            'place' => $place,
            'categories' => Category::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
        ];
    }
}
