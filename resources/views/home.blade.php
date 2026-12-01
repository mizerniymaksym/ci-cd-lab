@extends('layouts.app')

@section('title', 'Головна')

@section('content')
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
        <h1 class="display-5 fw-bold">RouteWise</h1>
        <p class="col-md-8 fs-5 text-muted">
            Система GPS-навігації: база місць, категорії та мітки.
            Інтерфейс побудовано на шаблонізаторі Blade (Server-Side Rendering).
        </p>
        <a href="{{ route('places.index') }}" class="btn btn-primary btn-lg">Перейти до місць</a>
    </div>

    <div class="row g-3">
        @foreach ([
            ['Місць у базі', $placesCount],
            ['Перевірених місць', $verifiedCount],
            ['Категорій', $categoriesCount],
            ['Тегів', $tagsCount],
        ] as [$label, $value])
            <div class="col-sm-6 col-lg-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ $label }}</div>
                        <div class="fs-2 fw-bold">{{ $value }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection