<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ValidationMessages;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

class CategoryController extends Controller
{
    use ValidationMessages;

    #[OA\Get(
        path: '/categories',
        summary: 'Список категорій з кількістю місць',
        tags: ['Categories'],
        responses: [
            new OA\Response(response: 200, description: 'Список категорій', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Category')),
            ])),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        return CategoryResource::collection(
            Category::query()->withCount('places')->orderBy('name')->get()
        );
    }

    #[OA\Get(
        path: '/categories/{id}',
        summary: 'Категорія разом з її місцями (звʼязок 1:M)',
        tags: ['Categories'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Дані категорії'),
            new OA\Response(response: 404, description: 'Категорію не знайдено'),
        ]
    )]
    public function show(Category $category): CategoryResource
    {
        return new CategoryResource($category->load('places.tags')->loadCount('places'));
    }

    #[OA\Post(
        path: '/categories',
        summary: 'Створити категорію (лише адміністратор)',
        security: [['bearerAuth' => []]],
        tags: ['Categories'],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['name', 'slug'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Заправки'),
                new OA\Property(property: 'slug', type: 'string', example: 'zapravky'),
                new OA\Property(property: 'icon', type: 'string', example: 'fuel'),
                new OA\Property(property: 'color', type: 'string', example: '#FF7043'),
                new OA\Property(property: 'is_active', type: 'boolean', example: true),
            ]
        )),
        responses: [
            new OA\Response(response: 201, description: 'Категорію створено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Заборонено: потрібні права адміністратора'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Category::class);

        $category = Category::create($request->validate($this->rules(), $this->messages()));

        return (new CategoryResource($category))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/categories/{id}',
        summary: 'Оновити категорію (лише адміністратор)',
        security: [['bearerAuth' => []]],
        tags: ['Categories'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/Category')),
        responses: [
            new OA\Response(response: 200, description: 'Категорію оновлено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Заборонено: потрібні права адміністратора'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function update(Request $request, Category $category): CategoryResource
    {
        $this->authorize('update', $category);

        $category->update($request->validate($this->rules($category), $this->messages()));

        return new CategoryResource($category);
    }

    #[OA\Delete(
        path: '/categories/{id}',
        summary: 'Видалити категорію (лише адміністратор)',
        security: [['bearerAuth' => []]],
        tags: ['Categories'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 204, description: 'Категорію видалено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Заборонено: потрібні права адміністратора'),
        ]
    )]
    public function destroy(Category $category): Response
    {
        $this->authorize('delete', $category);

        $category->delete();

        return response()->noContent();
    }

    private function rules(?Category $category = null): array
    {
        $required = $category ? 'sometimes' : 'required';

        return [
            'name' => [$required, 'string', 'min:2', 'max:100'],
            'slug' => [$required, 'string', 'max:100', 'alpha_dash', Rule::unique('categories', 'slug')->ignore($category?->id)],
            'icon' => ['nullable', 'string', 'max:50'],
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
