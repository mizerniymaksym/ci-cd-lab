@extends('layouts.app')

@section('title', 'Теги')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h2 mb-0">Теги</h1>
        <a href="{{ route('tags.create') }}" class="btn btn-primary">Додати тег</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Назва</th>
                    <th>Slug</th>
                    <th>Позначено місць</th>
                    <th class="text-end">Дії</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tags as $tag)
                    <tr>
                        <td>{{ $tag->id }}</td>
                        <td><span class="badge text-bg-secondary fs-6">{{ $tag->name }}</span></td>
                        <td><code>{{ $tag->slug }}</code></td>
                        <td>{{ $tag->places_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('tags.edit', $tag) }}" class="btn btn-sm btn-outline-warning">Редаг.</a>
                            <form action="{{ route('tags.destroy', $tag) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Видалити тег? Його буде знято з усіх місць.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Видалити</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Тегів ще немає.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection