<?php

declare(strict_types=1);

namespace App\Http\Requests\Place;

class UpdatePlaceRequest extends StorePlaceRequest
{
    public function rules(): array
    {
        return array_map(
            fn (array $rules): array => ['sometimes', ...$rules],
            parent::rules()
        );
    }
}
