<x-form.input name="name" label="Назва" :value="$category->name" required />
<x-form.input name="slug" label="Slug" :value="$category->slug"
              hint="Латиницею, для URL. Залиште порожнім — згенерується з назви." />

<div class="row">
    <div class="col-md-8">
        <x-form.input name="icon" label="Іконка" :value="$category->icon" hint="Наприклад: cup, bus, fuel, hotel" />
    </div>
    <div class="col-md-4">
        <x-form.input name="color" label="Колір на карті" type="color" :value="$category->color ?? '#0d6efd'"
                      class="form-control-color w-100" />
    </div>
</div>

<div class="form-check mb-4">
    <input type="hidden" name="is_active" value="0">
    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
           @checked(old('is_active', $category->is_active))>
    <label class="form-check-label" for="is_active">Категорія активна</label>
</div>