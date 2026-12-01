@extends('layouts.app')

@section('title', 'Редагування категорії')

@section('content')
    <div class="card shadow-sm mx-auto" style="max-width: 640px;">
        <div class="card-header bg-white">
            <h1 class="h3 mb-0">Редагування категорії #{{ $category->id }}</h1>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">Виправте помилки у формі нижче.</div>
            @endif

            <form action="{{ route('categories.update', $category) }}" method="POST" novalidate>
                @csrf
                @method('PUT')
                @include('categories._form')

                <button type="submit" class="btn btn-primary">Оновити</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Скасувати</a>
            </form>
        </div>
    </div>
@endsection