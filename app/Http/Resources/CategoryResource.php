<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Category',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Заправки'),
        new OA\Property(property: 'slug', type: 'string', example: 'zapravky'),
        new OA\Property(property: 'icon', type: 'string', example: 'fuel', nullable: true),
        new OA\Property(property: 'color', type: 'string', example: '#FF7043', nullable: true),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'places_count', type: 'integer', example: 6, nullable: true),
    ]
)]
class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'icon' => $this->icon,
            'color' => $this->color,
            'is_active' => $this->is_active,
            'places_count' => $this->whenCounted('places'),
            'places' => PlaceResource::collection($this->whenLoaded('places')),
        ];
    }
}
