<?php

declare(strict_types=1);

namespace App\Http\Requests\Tag;

class UpdateTagRequest extends StoreTagRequest
{
    protected function shouldGenerateSlug(): bool
    {
        return $this->has('slug') && ! $this->filled('slug');
    }

    public function rules(): array
    {
        return array_map(
            fn (array $rules): array => ['sometimes', ...$rules],
            parent::rules()
        );
    }
}
