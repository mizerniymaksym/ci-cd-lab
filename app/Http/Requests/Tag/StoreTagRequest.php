<?php

declare(strict_types=1);

namespace App\Http\Requests\Tag;

use App\Http\Controllers\Concerns\ValidationMessages;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreTagRequest extends FormRequest
{
    use ValidationMessages;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->shouldGenerateSlug()) {
            $this->merge(['slug' => Str::slug((string) $this->input('name'))]);
        }
    }

    protected function shouldGenerateSlug(): bool
    {
        return ! $this->filled('slug');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('tags', 'name')->ignore($this->route('tag'))],
            'slug' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('tags', 'slug')->ignore($this->route('tag'))],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Назва',
            'slug' => 'Slug',
        ];
    }
}
