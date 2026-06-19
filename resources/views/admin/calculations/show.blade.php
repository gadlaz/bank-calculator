@extends('layouts.admin')

@section('title', 'Расчёт #' . $calculation->id . ' — Админка')

@php
    $labels = [
        'cost' => 'Стоимость', 'down_payment' => 'Первоначальный взнос', 'loan_amount' => 'Сумма кредита',
        'term_years' => 'Срок, лет', 'initial_amount' => 'Начальная сумма',
        'monthly_contribution' => 'Ежемесячный взнос',
        'monthly_payment' => 'Ежемесячный платёж', 'overpayment' => 'Переплата',
        'total_paid' => 'Всего выплат', 'required_income' => 'Необходимый доход',
        'annual_rate' => 'Ставка, %', 'future_value' => 'Накопленная сумма',
        'contributions' => 'Сумма взносов', 'interest' => 'Начисленный доход',
    ];
@endphp

@section('admin_content')
    <div class="d-flex align-items-center gap-2 mb-4">
        <a href="{{ route('admin.calculations.index') }}" class="btn btn-outline-navy btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h1 class="h4 fw-bold mb-0">Расчёт #{{ $calculation->id }}</h1>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="calc-panel p-4">
                <h6 class="fw-bold mb-3">Информация</h6>
                <table class="table table-sm mb-0">
                    <tr><td class="text-muted">Калькулятор</td><td class="text-end fw-semibold">{{ $calculation->calculator?->name ?? '—' }}</td></tr>
                    <tr><td class="text-muted">Email</td><td class="text-end">{{ $calculation->email }}</td></tr>
                    <tr><td class="text-muted">Пользователь</td><td class="text-end">{{ $calculation->user?->name ?? 'Гость' }}</td></tr>
                    <tr><td class="text-muted">Дата</td><td class="text-end">{{ $calculation->created_at->format('d.m.Y H:i') }}</td></tr>
                    <tr><td class="text-muted">Письмо</td><td class="text-end">{{ $calculation->sent_to_email ? 'отправлено' : 'не отправлялось' }}</td></tr>
                </table>
            </div>
        </div>

        <div class="col-md-6">
            <div class="calc-panel p-4">
                <h6 class="fw-bold mb-3">Введённые данные</h6>
                <table class="table table-sm mb-0">
                    @foreach ($calculation->input as $key => $value)
                        <tr>
                            <td class="text-muted">{{ $labels[$key] ?? $key }}</td>
                            <td class="text-end">{{ is_numeric($value) ? number_format((float)$value, 0, ',', ' ') : $value }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>

        <div class="col-12">
            <div class="calc-panel p-4">
                <h6 class="fw-bold mb-3">Результат расчёта</h6>
                <div class="row">
                    @foreach ($calculation->result as $key => $value)
                        @if (!is_array($value) && $value !== null && isset($labels[$key]))
                            <div class="col-md-4 mb-3">
                                <div class="text-muted small">{{ $labels[$key] ?? $key }}</div>
                                <div class="fw-bold">{{ is_numeric($value) ? number_format((float)$value, 2, ',', ' ') : $value }}</div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
