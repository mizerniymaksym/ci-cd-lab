<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class PlaceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $places = Place::query()
            ->with(['category:id,name,slug', 'tags'])
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->when($request->boolean('verified'), fn ($query) => $query->where('is_verified', true))
            ->latest()
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $places,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());

        $place = Place::create(Arr::except($validated, ['tags']));
        $place->tags()->sync($validated['tags'] ?? []);
        $place->load(['category:id,name,slug', 'tags']);

        return response()->json([
            'status' => 'created',
            'data' => $place,
        ], 201);
    }

    public function show(Place $place): JsonResponse
    {
        $place->load(['category', 'tags']);

        return response()->json([
            'status' => 'success',
            'data' => $place,
        ]);
    }

    public function update(Request $request, Place $place): JsonResponse
    {
        $validated = $request->validate($this->rules(isUpdate: true));

        $place->update(Arr::except($validated, ['tags']));

        if (array_key_exists('tags', $validated)) {
            $place->tags()->sync($validated['tags'] ?? []);
        }

        $place->load(['category:id,name,slug', 'tags']);

        return response()->json([
            'status' => 'updated',
            'data' => $place,
        ]);
    }

    public function destroy(Place $place): JsonResponse
    {
        $place->delete();

        return response()->json([
            'status' => 'deleted',
        ]);
    }

    private function rules(bool $isUpdate = false): array
    {
        $required = $isUpdate ? 'sometimes' : 'required';

        return [
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'name' => [$required, 'string', 'min:2', 'max:255'],
            'address' => [$required, 'string', 'max:255'],
            'latitude' => [$required, 'numeric', 'between:-90,90'],
            'longitude' => [$required, 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_verified' => ['sometimes', 'boolean'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'distinct', 'exists:tags,id'],
        ];
    }
}
