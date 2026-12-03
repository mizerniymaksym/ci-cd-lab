@extends('layouts.app')

@section('title', 'Доступ заборонено')

@section('content')
    <div class="text-center py-5">
        <div class="display-1 fw-bold text-danger">403</div>
        <h1 class="h3 mb-3">Доступ заборонено</h1>
        <p class="text-muted mb-4">
            У вас немає прав на цю дію. Редагувати та видаляти місце може лише його автор або адміністратор.
        </p>
        <a href="{{ route('places.index') }}" class="btn btn-primary">До списку місць</a>
    </div>
@endsection