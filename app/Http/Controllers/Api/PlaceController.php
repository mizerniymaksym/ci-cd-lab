<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ValidationMessages;
use App\Http\Controllers\Controller;
use App\Http\Resources\PlaceResource;
use App\Models\Place;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use OpenApi\Attributes as OA;

class PlaceController extends Controller
{
    use ValidationMessages;

    #[OA\Get(
        path: '/places',
        summary: 'Список місць із пагінацією',
        tags: ['Places'],
        parameters: [
            new OA\Parameter(name: 'category_id', in: 'query', required: false, description: 'Фільтр за категорією', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Сторінка списку місць',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Place')),
                ])
            ),
        ]
    )]
    public function index(Request $request): AnonymousResourceCollection
    {
        $places = Place::query()
            ->with(['category', 'tags'])
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return PlaceResource::collection($places);
    }

    #[OA\Get(
        path: '/places/{id}',
        summary: 'Отримати місце за ідентифікатором',
        tags: ['Places'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Дані місця', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'data', ref: '#/components/schemas/Place'),
            ])),
            new OA\Response(response: 404, description: 'Місце не знайдено'),
        ]
    )]
    public function show(Place $place): PlaceResource
    {
        return new PlaceResource($place->load(['category', 'tags']));
    }

    #[OA\Post(
        path: '/places',
        summary: 'Створити нове місце (власником стає поточний користувач)',
        security: [['bearerAuth' => []]],
        tags: ['Places'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'address', 'latitude', 'longitude'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Ратуша'),
                    new OA\Property(property: 'address', type: 'string', example: 'пл. Ринок, 1, Івано-Франківськ'),
                    new OA\Property(property: 'latitude', type: 'number', format: 'float', example: 48.9226),
                    new OA\Property(property: 'longitude', type: 'number', format: 'float', example: 24.7111),
                    new OA\Property(property: 'category_id', type: 'integer', example: 1, nullable: true),
                    new OA\Property(property: 'description', type: 'string', example: 'Історична будівля в центрі міста'),
                    new OA\Property(property: 'is_verified', type: 'boolean', example: false),
                    new OA\Property(property: 'tags', type: 'array', items: new OA\Items(type: 'integer'), example: [1, 2]),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Місце успішно створено', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'data', ref: '#/components/schemas/Place'),
            ])),
            new OA\Response(response: 401, description: 'Неавторизований доступ (відсутній токен)'),
            new OA\Response(response: 422, description: 'Помилка валідації вхідних даних'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Place::class);

        $validated = $request->validate($this->rules(), $this->messages());

        $place = Place::create([
            ...Arr::except($validated, ['tags']),
            'user_id' => $request->user()->id,
        ]);
        $place->tags()->sync($validated['tags'] ?? []);

        return (new PlaceResource($place->load(['category', 'tags'])))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Put(
        path: '/places/{id}',
        summary: 'Оновити місце (лише автор або адміністратор)',
        security: [['bearerAuth' => []]],
        tags: ['Places'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                description: 'Можна передати лише ті поля, які потрібно змінити',
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Ратуша (оновлено)'),
                    new OA\Property(property: 'is_verified', type: 'boolean', example: true),
                    new OA\Property(property: 'tags', type: 'array', items: new OA\Items(type: 'integer'), example: [3]),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Місце оновлено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Заборонено: місце належить іншому користувачу'),
            new OA\Response(response: 404, description: 'Місце не знайдено'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function update(Request $request, Place $place): PlaceResource
    {
        $this->authorize('update', $place);

        $validated = $request->validate($this->rules(isUpdate: true), $this->messages());

        $place->update(Arr::except($validated, ['tags']));

        if (array_key_exists('tags', $validated)) {
            $place->tags()->sync($validated['tags'] ?? []);
        }

        return new PlaceResource($place->load(['category', 'tags']));
    }

    #[OA\Delete(
        path: '/places/{id}',
        summary: 'Видалити місце (лише автор або адміністратор)',
        security: [['bearerAuth' => []]],
        tags: ['Places'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 204, description: 'Місце видалено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Заборонено: місце належить іншому користувачу'),
            new OA\Response(response: 404, description: 'Місце не знайдено'),
        ]
    )]
    public function destroy(Place $place): Response
    {
        $this->authorize('delete', $place);

        $place->delete();

        return response()->noContent();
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
