<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $categoryService
    ) {}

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
        return CategoryResource::collection($this->categoryService->listWithPlacesCount());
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
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $this->authorize('create', Category::class);

        $category = $this->categoryService->create($request->validated());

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
    public function update(UpdateCategoryRequest $request, Category $category): CategoryResource
    {
        $this->authorize('update', $category);

        return new CategoryResource($this->categoryService->update($category, $request->validated()));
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

        $this->categoryService->delete($category);

        return response()->noContent();
    }
}
