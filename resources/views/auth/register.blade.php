@extends('layouts.app')

@section('title', 'Регистрация — Меридиан Банк')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="calc-panel p-4 p-md-5">
                <h1 class="h4 fw-bold mb-1">Регистрация</h1>
                <p class="text-muted small mb-4">Создайте аккаунт за минуту.</p>

                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Имя</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Пароль</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Повторите пароль</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-gold w-100 mb-3">Зарегистрироваться</button>
                </form>

                <p class="text-center small text-muted mb-0">
                    Уже есть аккаунт? <a href="{{ route('login') }}" class="fw-semibold">Войти</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
