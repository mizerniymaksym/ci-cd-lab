<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePlaceRequest;
use App\Models\Category;
use App\Models\Place;
use Illuminate\Http\JsonResponse;

class CategoryPlaceController extends Controller
{
    public function index(Category $category): JsonResponse
    {
        return response()->json([
            'data' => $category->places()->get(),
        ]);
    }

    public function store(StorePlaceRequest $request, Category $category): JsonResponse
    {
        $place = $category->places()->create($request->validated());

        return response()->json(['data' => $place], 201);
    }

    public function show(Category $category, Place $place): JsonResponse
    {
        return response()->json(['data' => $place]);
    }
}
