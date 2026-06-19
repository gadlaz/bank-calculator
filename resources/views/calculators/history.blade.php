@extends('layouts.app')

@section('title', 'Мои расчёты — Меридиан Банк')

@section('content')
<div class="container py-5">
    <h1 class="h4 fw-bold mb-4">Мои расчёты</h1>

    <div class="calc-panel p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Калькулятор</th><th class="text-end">Платёж / Итог</th><th>Email</th><th>Дата</th></tr>
                </thead>
                <tbody>
                    @forelse ($calculations as $c)
                        <tr>
                            <td>
                                <i class="bi bi-{{ $c->calculator?->icon ?? 'calculator' }} me-2 text-warning"></i>
                                {{ $c->calculator?->name ?? '—' }}
                            </td>
                            <td class="text-end fw-semibold">{{ number_format($c->monthly_payment, 0, ',', ' ') }} ₽</td>
                            <td class="small">{{ $c->email }}</td>
                            <td class="small text-muted">{{ $c->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-5">
                            У вас пока нет расчётов. <a href="{{ route('home') }}">Перейти к калькуляторам</a>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $calculations->links() }}</div>
</div>
@endsection
