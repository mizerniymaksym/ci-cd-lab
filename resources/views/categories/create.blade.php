@extends('layouts.app')

@section('title', 'Нова категорія')

@section('content')
    <div class="card shadow-sm mx-auto" style="max-width: 640px;">
        <div class="card-header bg-white">
            <h1 class="h3 mb-0">Нова категорія</h1>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">Виправте помилки у формі нижче.</div>
            @endif

            <form action="{{ route('categories.store') }}" method="POST" novalidate>
                @csrf
                @include('categories._form')

                <button type="submit" class="btn btn-success">Зберегти</button>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Скасувати</a>
            </form>
        </div>
    </div>
@endsection