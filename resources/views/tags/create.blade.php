@extends('layouts.app')

@section('title', 'Новий тег')

@section('content')
    <div class="card shadow-sm mx-auto" style="max-width: 560px;">
        <div class="card-header bg-white">
            <h1 class="h3 mb-0">Новий тег</h1>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">Виправте помилки у формі нижче.</div>
            @endif

            <form action="{{ route('tags.store') }}" method="POST" novalidate>
                @csrf
                @include('tags._form')

                <button type="submit" class="btn btn-success">Зберегти</button>
                <a href="{{ route('tags.index') }}" class="btn btn-secondary">Скасувати</a>
            </form>
        </div>
    </div>
@endsection