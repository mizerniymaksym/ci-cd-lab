@extends('layouts.app')

@section('title', 'Редагування тегу')

@section('content')
    <div class="card shadow-sm mx-auto" style="max-width: 560px;">
        <div class="card-header bg-white">
            <h1 class="h3 mb-0">Редагування тегу #{{ $tag->id }}</h1>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">Виправте помилки у формі нижче.</div>
            @endif

            <form action="{{ route('tags.update', $tag) }}" method="POST" novalidate>
                @csrf
                @method('PUT')
                @include('tags._form')

                <button type="submit" class="btn btn-primary">Оновити</button>
                <a href="{{ route('tags.index') }}" class="btn btn-secondary">Скасувати</a>
            </form>
        </div>
    </div>
@endsection