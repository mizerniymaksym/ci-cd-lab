<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Place;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function index(Request $request): View
    {
        $places = Place::query()
            ->with(['category', 'tags'])
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->integer('category_id')))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        return view('places.index', compact('places', 'categories'));
    }

    public function show(Place $place): View
    {
        $place->load(['category', 'tags']);

        return view('places.show', compact('place'));
    }

    public function create(): View
    {
        return view('places.create', [
            'place' => new Place(['is_verified' => false]),
            'categories' => Category::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(), $this->messages(), $this->attributes());

        $place = Place::create(Arr::except($validated, ['tags']));
        $place->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('places.index')
            ->with('success', "Місце «{$place->name}» успішно створено.");
    }

    public function edit(Place $place): View
    {
        $place->load('tags');

        return view('places.edit', [
            'place' => $place,
            'categories' => Category::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Place $place): RedirectResponse
    {
        $validated = $request->validate($this->rules(), $this->messages(), $this->attributes());

        $place->update(Arr::except($validated, ['tags']));

        // Якщо зняти всі чекбокси, браузер не надсилає поле tags зовсім,
        // тому ?? [] відв'язує всі теги — саме те, що хотів користувач.
        $place->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('places.index')
            ->with('success', "Місце «{$place->name}» успішно оновлено.");
    }

    public function destroy(Place $place): RedirectResponse
    {
        $name = $place->name;
        $place->delete();

        return redirect()
            ->route('places.index')
            ->with('success', "Місце «{$name}» видалено.");
    }

    private function rules(): array
    {
        return [
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_verified' => ['boolean'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» є обовʼязковим.',
            'min' => 'Поле «:attribute» має містити щонайменше :min символи.',
            'max' => 'Поле «:attribute» не може бути довшим за :max символів.',
            'numeric' => 'Поле «:attribute» має бути числом.',
            'between' => 'Поле «:attribute» має бути в межах від :min до :max.',
            'exists' => 'Обране значення поля «:attribute» не існує.',
        ];
    }

    private function attributes(): array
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
