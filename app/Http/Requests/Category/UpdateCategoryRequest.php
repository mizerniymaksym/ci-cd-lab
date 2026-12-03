<?php

declare(strict_types=1);

namespace App\Http\Requests\Category;

class UpdateCategoryRequest extends StoreCategoryRequest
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
