@extends('layouts.app')

@section('title', 'Нове місце')

@section('content')
    <div class="card shadow-sm mx-auto" style="max-width: 760px;">
        <div class="card-header bg-white">
            <h1 class="h3 mb-0">Нове місце</h1>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">Виправте помилки у формі нижче.</div>
            @endif

            <form action="{{ route('places.store') }}" method="POST" novalidate>
                @csrf
                @include('places._form')

                <button type="submit" class="btn btn-success">Зберегти</button>
                <a href="{{ route('places.index') }}" class="btn btn-secondary">Скасувати</a>
            </form>
        </div>
    </div>
@endsection