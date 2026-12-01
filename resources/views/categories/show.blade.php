@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <div class="card shadow-sm mb-4">
        <div class="card-body d-flex align-items-center gap-3">
            <span class="d-inline-block rounded border" style="width: 40px; height: 40px; background: {{ $category->color ?? '#dee2e6' }};"></span>
            <div class="flex-grow-1">
                <h1 class="h3 mb-1">{{ $category->name }}</h1>
                <div class="text-muted small">
                    slug: <code>{{ $category->slug }}</code>
                    · іконка: {{ $category->icon ?? '—' }}
                    · {{ $category->is_active ? 'активна' : 'вимкнена' }}
                </div>
            </div>
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">Редагувати</a>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">До списку</a>
        </div>
    </div>

    <h2 class="h4 mb-3">Місця в категорії ({{ $places->total() }})</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Назва</th>
                    <th>Теги</th>
                    <th>Адреса</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($places as $place)
                    <tr>
                        <td>{{ $place->id }}</td>
                        <td><a href="{{ route('places.show', $place) }}">{{ $place->name }}</a></td>
                        <td>
                            @forelse ($place->tags as $tag)
                                <span class="badge text-bg-secondary">{{ $tag->name }}</span>
                            @empty
                                <span class="text-muted small">—</span>
                            @endforelse
                        </td>
                        <td class="small">{{ $place->address }}</td>
                        <td>
                            @if ($place->is_verified)
                                <span class="badge text-bg-success">Перевірено</span>
                            @else
                                <span class="badge text-bg-warning">На перевірці</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">У цій категорії ще немає місць.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $places->links('pagination::bootstrap-5') }}
@endsection