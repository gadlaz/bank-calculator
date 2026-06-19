@extends('layouts.app')

@section('title', 'Вход — Меридиан Банк')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="calc-panel p-4 p-md-5">
                <h1 class="h4 fw-bold mb-1">Вход в кабинет</h1>
                <p class="text-muted small mb-4">Войдите, чтобы сохранять историю расчётов.</p>

                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Пароль</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Запомнить меня</label>
                    </div>
                    <button type="submit" class="btn btn-navy w-100 mb-3">Войти</button>
                </form>

                <p class="text-center small text-muted mb-0">
                    Нет аккаунта? <a href="{{ route('register') }}" class="fw-semibold">Зарегистрироваться</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
