@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row g-0">
        <aside class="col-lg-3 col-xl-2 admin-sidebar p-3">
            <h6 class="text-uppercase small fw-bold text-white-50 px-2 mb-3">Управление</h6>
            <nav class="d-flex flex-column gap-1">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Дашборд
                </a>
                <a href="{{ route('admin.statistics') }}" class="{{ request()->routeIs('admin.statistics') ? 'active' : '' }}">
                    <i class="bi bi-graph-up"></i> Статистика
                </a>
                <a href="{{ route('admin.calculators.index') }}" class="{{ request()->routeIs('admin.calculators.*') ? 'active' : '' }}">
                    <i class="bi bi-calculator"></i> Калькуляторы
                </a>
                <a href="{{ route('admin.calculations.index') }}" class="{{ request()->routeIs('admin.calculations.*') ? 'active' : '' }}">
                    <i class="bi bi-table"></i> Расчёты пользователей
                </a>
                <a href="{{ route('home') }}">
                    <i class="bi bi-house"></i> На сайт
                </a>
            </nav>
        </aside>

        <div class="col-lg-9 col-xl-10 p-4">
            @yield('admin_content')
        </div>
    </div>
</div>
@endsection
