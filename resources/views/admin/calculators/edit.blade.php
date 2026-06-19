@extends('layouts.admin')

@section('title', 'Редактирование калькулятора — Админка')

@section('admin_content')
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('admin.calculators.index') }}" class="btn btn-outline-navy btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h1 class="h4 fw-bold mb-0">Редактирование: {{ $calculator->name }}</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.calculators.update', $calculator) }}">
        @csrf @method('PUT')
        @include('admin.calculators._form')
    </form>
@endsection
