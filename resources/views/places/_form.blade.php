@php
    $selectedTags = old('tags', $place->exists ? $place->tags->pluck('id')->all() : []);
@endphp

<x-form.input name="name" label="Назва" :value="$place->name" required />
<x-form.input name="address" label="Адреса" :value="$place->address" required />

<div class="row">
    <div class="col-md-6">
        <x-form.input name="latitude" label="Широта" type="number" step="any" :value="$place->latitude" required />
    </div>
    <div class="col-md-6">
        <x-form.input name="longitude" label="Довгота" type="number" step="any" :value="$place->longitude" required />
    </div>
</div>

<div class="mb-3">
    <label for="category_id" class="form-label">Категорія</label>
    <select name="category_id" id="category_id" @class(['form-select', 'is-invalid' => $errors->has('category_id')])>
        <option value="">— Без категорії —</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $place->category_id) == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<x-form.textarea name="description" label="Опис" :value="$place->description" />

<div class="mb-3">
    <span class="form-label d-block">Теги</span>
    <input type="hidden" name="tags" value="">
    @forelse ($tags as $tag)
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="tags[]" id="tag_{{ $tag->id }}"
                   value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags))>
            <label class="form-check-label" for="tag_{{ $tag->id }}">{{ $tag->name }}</label>
        </div>
    @empty
        <div class="text-muted small">Тегів ще немає.</div>
    @endforelse
    @error('tags.*')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="form-check mb-4">
    <input type="hidden" name="is_verified" value="0">
    <input class="form-check-input" type="checkbox" name="is_verified" id="is_verified" value="1"
           @checked(old('is_verified', $place->is_verified))>
    <label class="form-check-label" for="is_verified">Місце перевірене адміністратором</label>
</div>