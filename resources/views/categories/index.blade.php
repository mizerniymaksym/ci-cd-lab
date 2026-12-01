@extends('layouts.app')

@section('title', 'Категорії')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h2 mb-0">Категорії</h1>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">Додати категорію</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Колір</th>
                    <th>Назва</th>
                    <th>Slug</th>
                    <th>Іконка</th>
                    <th>Місць</th>
                    <th>Статус</th>
                    <th class="text-end">Дії</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>
                            <span class="d-inline-block rounded border" style="width: 24px; height: 24px; background: {{ $category->color ?? '#dee2e6' }};"></span>
                        </td>
                        <td><a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a></td>
                        <td><code>{{ $category->slug }}</code></td>
                        <td>{{ $category->icon ?? '—' }}</td>
                        <td>{{ $category->places_count }}</td>
                        <td>
                            @if ($category->is_active)
                                <span class="badge text-bg-success">Активна</span>
                            @else
                                <span class="badge text-bg-secondary">Вимкнена</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-outline-info">Перегляд</a>
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-warning">Редаг.</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Видалити категорію? Її місця залишаться без категорії.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Видалити</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Категорій ще немає.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection