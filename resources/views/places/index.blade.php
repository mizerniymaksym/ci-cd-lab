@extends('layouts.app')

@section('title', 'Місця')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h2 mb-0">Місця</h1>
        @can('create', App\Models\Place::class)
            <a href="{{ route('places.create') }}" class="btn btn-primary">Додати місце</a>
        @endcan
    </div>

    <form method="GET" action="{{ route('places.index') }}" class="row g-2 align-items-end mb-3">
        <div class="col-auto">
            <label for="filter_category" class="form-label small text-muted mb-1">Категорія</label>
            <select name="category_id" id="filter_category" class="form-select form-select-sm">
                <option value="">Усі категорії</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-outline-secondary">Фільтрувати</button>
            @if (request()->filled('category_id'))
                <a href="{{ route('places.index') }}" class="btn btn-sm btn-link">Скинути</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Назва</th>
                    <th>Категорія</th>
                    <th>Теги</th>
                    <th>Власник</th>
                    <th>Статус</th>
                    <th class="text-end">Дії</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($places as $place)
                    <tr>
                        <td>{{ $place->id }}</td>
                        <td><a href="{{ route('places.show', $place) }}">{{ $place->name }}</a></td>
                        <td>{{ $place->category?->name ?? '—' }}</td>
                        <td>
                            @forelse ($place->tags as $tag)
                                <span class="badge text-bg-secondary">{{ $tag->name }}</span>
                            @empty
                                <span class="text-muted small">—</span>
                            @endforelse
                        </td>
                        <td class="small">
                            {{ $place->user?->name ?? '—' }}
                            @if (auth()->id() !== null && auth()->id() === $place->user_id)
                                <span class="badge text-bg-info">ви</span>
                            @endif
                        </td>
                        <td>
                            @if ($place->is_verified)
                                <span class="badge text-bg-success">Перевірено</span>
                            @else
                                <span class="badge text-bg-warning">На перевірці</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('places.show', $place) }}" class="btn btn-sm btn-outline-info">Перегляд</a>
                            @can('update', $place)
                                <a href="{{ route('places.edit', $place) }}" class="btn btn-sm btn-outline-warning">Редаг.</a>
                            @endcan
                            @can('delete', $place)
                                <form action="{{ route('places.destroy', $place) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Дійсно видалити це місце?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Видалити</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Місць не знайдено.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $places->links('pagination::bootstrap-5') }}
@endsection