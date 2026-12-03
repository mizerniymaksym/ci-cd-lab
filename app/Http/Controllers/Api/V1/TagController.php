<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tag\StoreTagRequest;
use App\Http\Requests\Tag\UpdateTagRequest;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use App\Services\TagService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class TagController extends Controller
{
    public function __construct(
        private readonly TagService $tagService
    ) {}

    #[OA\Get(
        path: '/tags',
        summary: 'Список тегів з кількістю позначених місць',
        tags: ['Tags'],
        responses: [
            new OA\Response(response: 200, description: 'Список тегів', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Tag')),
            ])),
        ]
    )]
    public function index(): AnonymousResourceCollection
    {
        return TagResource::collection($this->tagService->listWithPlacesCount());
    }

    #[OA\Post(
        path: '/tags',
        summary: 'Створити тег (лише адміністратор)',
        security: [['bearerAuth' => []]],
        tags: ['Tags'],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(
            required: ['name', 'slug'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Wi-Fi'),
                new OA\Property(property: 'slug', type: 'string', example: 'wi-fi'),
            ]
        )),
        responses: [
            new OA\Response(response: 201, description: 'Тег створено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Заборонено: потрібні права адміністратора'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function store(StoreTagRequest $request): JsonResponse
    {
        $this->authorize('create', Tag::class);

        $tag = $this->tagService->create($request->validated());

        return (new TagResource($tag))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/tags/{id}',
        summary: 'Оновити тег (лише адміністратор)',
        security: [['bearerAuth' => []]],
        tags: ['Tags'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/Tag')),
        responses: [
            new OA\Response(response: 200, description: 'Тег оновлено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Заборонено: потрібні права адміністратора'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function update(UpdateTagRequest $request, Tag $tag): TagResource
    {
        $this->authorize('update', $tag);

        return new TagResource($this->tagService->update($tag, $request->validated()));
    }

    #[OA\Delete(
        path: '/tags/{id}',
        summary: 'Видалити тег (лише адміністратор)',
        security: [['bearerAuth' => []]],
        tags: ['Tags'],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 204, description: 'Тег видалено'),
            new OA\Response(response: 401, description: 'Неавторизований доступ'),
            new OA\Response(response: 403, description: 'Заборонено: потрібні права адміністратора'),
        ]
    )]
    public function destroy(Tag $tag): Response
    {
        $this->authorize('delete', $tag);

        $this->tagService->delete($tag);

        return response()->noContent();
    }
}
