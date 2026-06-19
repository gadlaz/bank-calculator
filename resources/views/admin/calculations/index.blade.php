@extends('layouts.admin')

@section('title', 'Расчёты пользователей — Админка')

@section('admin_content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 class="h4 fw-bold mb-0">Расчёты пользователей</h1>
        <a href="{{ route('admin.calculations.export', request()->query()) }}" class="btn btn-gold">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Экспорт в CSV
        </a>
    </div>

    <div class="calc-panel p-3 mb-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Калькулятор</label>
                <select name="calculator" class="form-select">
                    <option value="">Все</option>
                    @foreach ($calculators as $c)
                        <option value="{{ $c->id }}" {{ request('calculator') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Email пользователя</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="поиск по email">
            </div>
            <div class="col-md-4">
                <button class="btn btn-navy"><i class="bi bi-funnel me-1"></i> Фильтр</button>
                <a href="{{ route('admin.calculations.index') }}" class="btn btn-outline-navy">Сброс</a>
            </div>
        </form>
    </div>

    <div class="calc-panel p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Калькулятор</th><th>Email</th>
                        <th class="text-end">Платёж / Итог</th><th>Дата</th><th>Письмо</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($calculations as $c)
                        <tr>
                            <td class="text-muted">{{ $c->id }}</td>
                            <td>{{ $c->calculator?->name ?? '—' }}</td>
                            <td class="small">{{ $c->email }}</td>
                            <td class="text-end fw-semibold">{{ number_format($c->monthly_payment, 0, ',', ' ') }} ₽</td>
                            <td class="small text-muted">{{ $c->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                @if ($c->sent_to_email)
                                    <span class="badge badge-soft-green">отправлено</span>
                                @else
                                    <span class="badge badge-soft-grey">нет</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.calculations.show', $c) }}" class="btn btn-sm btn-outline-navy">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Расчётов не найдено</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $calculations->links() }}
    </div>
@endsection
