@extends('layouts.app')

@section('title', 'Реєстрація')

@section('content')
    <div class="card mx-auto shadow-sm" style="max-width: 450px;">
        <div class="card-header bg-white">
            <h1 class="h3 mb-0">Реєстрація водія</h1>
        </div>
        <div class="card-body">
            <form action="{{ route('register') }}" method="POST" novalidate>
                @csrf

                <x-form.input name="name" label="Імʼя" required autofocus />
                <x-form.input name="email" label="Електронна пошта" type="email" required />
                <x-form.input name="password" label="Пароль" type="password" required hint="Щонайменше 8 символів." />
                <x-form.input name="password_confirmation" label="Підтвердження пароля" type="password" required />

                <button type="submit" class="btn btn-success w-100">Зареєструватися</button>
            </form>
        </div>
        <div class="card-footer bg-white text-center small">
            Уже маєте обліковий запис? <a href="{{ route('login') }}">Увійти</a>
        </div>
    </div>
@endsection