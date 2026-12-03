<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Place',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 31),
        new OA\Property(property: 'name', type: 'string', example: 'Ратуша'),
        new OA\Property(property: 'address', type: 'string', example: 'пл. Ринок, 1, Івано-Франківськ'),
        new OA\Property(
            property: 'coordinates',
            type: 'object',
            properties: [
                new OA\Property(property: 'lat', type: 'number', format: 'float', example: 48.9226),
                new OA\Property(property: 'lng', type: 'number', format: 'float', example: 24.7111),
            ]
        ),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'is_verified', type: 'boolean', example: true),
        new OA\Property(property: 'owner_id', type: 'integer', example: 2, nullable: true),
        new OA\Property(
            property: 'category',
            type: 'object',
            nullable: true,
            properties: [
                new OA\Property(property: 'id', type: 'integer', example: 1),
                new OA\Property(property: 'name', type: 'string', example: 'Культура'),
            ]
        ),
        new OA\Property(property: 'tags', type: 'array', items: new OA\Items(ref: '#/components/schemas/Tag')),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ]
)]
class PlaceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'coordinates' => [
                'lat' => $this->latitude,
                'lng' => $this->longitude,
            ],
            'description' => $this->description,
            'is_verified' => $this->is_verified,
            'owner_id' => $this->user_id,
            'category' => $this->whenLoaded('category', fn () => $this->category ? [
                'id' => $this->category->id,
                'name' => $this->category->name,
            ] : null),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
