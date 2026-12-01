@extends('layouts.app')

@section('title', 'Редагування місця')

@section('content')
    <div class="card shadow-sm mx-auto" style="max-width: 760px;">
        <div class="card-header bg-white">
            <h1 class="h3 mb-0">Редагування місця #{{ $place->id }}</h1>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">Виправте помилки у формі нижче.</div>
            @endif

            <form action="{{ route('places.update', $place) }}" method="POST" novalidate>
                @csrf
                @method('PUT')
                @include('places._form')

                <button type="submit" class="btn btn-primary">Оновити</button>
                <a href="{{ route('places.show', $place) }}" class="btn btn-secondary">Скасувати</a>
            </form>
        </div>
    </div>
@endsection