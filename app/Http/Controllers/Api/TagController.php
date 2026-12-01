<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index(): JsonResponse
    {
        $tags = Tag::query()
            ->withCount('places')
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $tags,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:tags,name'],
            'slug' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:tags,slug'],
        ]);

        $tag = Tag::create($validated);

        return response()->json([
            'status' => 'created',
            'data' => $tag,
        ], 201);
    }
}
