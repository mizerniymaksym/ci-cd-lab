<?php

declare(strict_types=1);

namespace App\Http\Requests\Place;

use App\Http\Controllers\Concerns\ValidationMessages;
use Illuminate\Foundation\Http\FormRequest;

class StorePlaceRequest extends FormRequest
{
    use ValidationMessages;

    /**
     * Авторизація делегується політиці PlacePolicy у контролері,
     * тут лише валідація даних.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_verified' => ['sometimes', 'boolean'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'distinct', 'exists:tags,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'Категорія',
            'name' => 'Назва',
            'address' => 'Адреса',
            'latitude' => 'Широта',
            'longitude' => 'Довгота',
            'description' => 'Опис',
            'tags.*' => 'Тег',
        ];
    }
}
