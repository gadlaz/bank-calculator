@extends('layouts.admin')

@section('title', 'Дашборд — Админка')

@section('admin_content')
    <h1 class="h4 fw-bold mb-4">Панель управления</h1>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-tile">
                <div class="num">{{ $stats['calculators'] }}</div>
                <div class="lbl"><i class="bi bi-calculator me-1"></i> Калькуляторов</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-tile">
                <div class="num">{{ $stats['calculations'] }}</div>
                <div class="lbl"><i class="bi bi-table me-1"></i> Всего расчётов</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-tile">
                <div class="num">{{ $stats['users'] }}</div>
                <div class="lbl"><i class="bi bi-people me-1"></i> Пользователей</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-tile">
                <div class="num">{{ $stats['sent'] }}</div>
                <div class="lbl"><i class="bi bi-envelope-check me-1"></i> Отправлено писем</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="calc-panel p-4">
                <h6 class="fw-bold mb-3">Расчёты по калькуляторам</h6>
                <canvas id="byCalcChart" height="200"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="calc-panel p-4">
                <h6 class="fw-bold mb-3">Последние расчёты</h6>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Калькулятор</th><th>Email</th><th class="text-end">Платёж</th><th>Дата</th></tr></thead>
                        <tbody>
                            @forelse ($recent as $c)
                                <tr>
                                    <td>{{ $c->calculator?->name ?? '—' }}</td>
                                    <td class="small">{{ $c->email }}</td>
                                    <td class="text-end">{{ number_format($c->monthly_payment, 0, ',', ' ') }} ₽</td>
                                    <td class="small text-muted">{{ $c->created_at->format('d.m H:i') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Пока нет расчётов</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('byCalcChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: @js($byCalculator->pluck('name')),
                datasets: [{
                    data: @js($byCalculator->pluck('count')),
                    backgroundColor: ['#0d2440', '#e8a317', '#1d4377', '#1f9d6b', '#c98a0c'],
                }]
            },
            options: { plugins: { legend: { position: 'bottom' } } }
        });
    }
</script>
@endpush
