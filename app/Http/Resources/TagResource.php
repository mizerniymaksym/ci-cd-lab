<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Tag',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 3),
        new OA\Property(property: 'name', type: 'string', example: 'Wi-Fi'),
        new OA\Property(property: 'slug', type: 'string', example: 'wi-fi'),
        new OA\Property(property: 'places_count', type: 'integer', example: 7, nullable: true),
    ]
)]
class TagResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'places_count' => $this->whenCounted('places'),
        ];
    }
}
