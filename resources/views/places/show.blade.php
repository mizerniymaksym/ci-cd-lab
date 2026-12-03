@extends('layouts.app')

@section('title', $place->name)

@section('content')
    <div class="card shadow-sm mx-auto" style="max-width: 860px;">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">{{ $place->name }}</h1>
            @if ($place->is_verified)
                <span class="badge text-bg-success">Перевірено</span>
            @else
                <span class="badge text-bg-warning">На перевірці</span>
            @endif
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Категорія</dt>
                <dd class="col-sm-9">{{ $place->category?->name ?? 'Без категорії' }}</dd>

                <dt class="col-sm-3">Власник</dt>
                <dd class="col-sm-9">
                    {{ $place->user?->name ?? '—' }}
                    @if (auth()->id() !== null && auth()->id() === $place->user_id)
                        <span class="badge text-bg-info">ви</span>
                    @endif
                </dd>

                <dt class="col-sm-3">Адреса</dt>
                <dd class="col-sm-9">{{ $place->address }}</dd>

                <dt class="col-sm-3">Координати</dt>
                <dd class="col-sm-9">
                    {{ $place->latitude }}, {{ $place->longitude }}
                    <a href="https://www.openstreetmap.org/?mlat={{ $place->latitude }}&mlon={{ $place->longitude }}#map=17/{{ $place->latitude }}/{{ $place->longitude }}"
                       target="_blank" rel="noopener" class="ms-2 small">Відкрити на карті</a>
                </dd>

                <dt class="col-sm-3">Опис</dt>
                <dd class="col-sm-9">{{ $place->description ?: '—' }}</dd>

                <dt class="col-sm-3">Теги</dt>
                <dd class="col-sm-9">
                    @forelse ($place->tags as $tag)
                        <span class="badge text-bg-secondary">{{ $tag->name }}</span>
                    @empty
                        —
                    @endforelse
                </dd>

                <dt class="col-sm-3">Створено</dt>
                <dd class="col-sm-9">{{ $place->created_at?->format('d.m.Y H:i') }}</dd>

                <dt class="col-sm-3">Оновлено</dt>
                <dd class="col-sm-9">{{ $place->updated_at?->format('d.m.Y H:i') }}</dd>
            </dl>
        </div>
        <div class="card-footer bg-white d-flex gap-2">
            @can('update', $place)
                <a href="{{ route('places.edit', $place) }}" class="btn btn-warning">Редагувати</a>
            @endcan
            @can('delete', $place)
                <form action="{{ route('places.destroy', $place) }}" method="POST"
                      onsubmit="return confirm('Дійсно видалити це місце?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Видалити</button>
                </form>
            @endcan
            <a href="{{ route('places.index') }}" class="btn btn-secondary ms-auto">До списку</a>
        </div>
    </div>
@endsection