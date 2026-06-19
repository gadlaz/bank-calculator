@extends('layouts.admin')

@section('title', 'Статистика и эффективность — Админка')

@section('admin_content')
    <h1 class="h4 fw-bold mb-4">Статистика и анализ эффективности</h1>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-tile">
                <div class="num">{{ $summary['total'] }}</div>
                <div class="lbl">Всего расчётов</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-tile">
                <div class="num">{{ $summary['sent'] }}</div>
                <div class="lbl">Отправлено на почту</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-tile">
                <div class="num">{{ $summary['conversion'] }}%</div>
                <div class="lbl">Конверсия в отправку</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-tile">
                <div class="num">{{ number_format($summary['avg'], 0, ',', ' ') }} ₽</div>
                <div class="lbl">Средний платёж / итог</div>
            </div>
        </div>
    </div>

    <div class="calc-panel p-4 mb-4">
        <h6 class="fw-bold mb-3">Расчёты за последние 14 дней</h6>
        <canvas id="byDayChart" height="90"></canvas>
    </div>

    <div class="calc-panel p-0 overflow-hidden">
        <div class="p-3"><h6 class="fw-bold mb-0">Эффективность по калькуляторам</h6></div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Калькулятор</th>
                        <th class="text-center">Расчётов</th>
                        <th class="text-end">Средний платёж</th>
                        <th class="text-center">Отправлено</th>
                        <th class="text-center">Конверсия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($perCalculator as $row)
                        <tr>
                            <td class="fw-semibold">{{ $row['name'] }}</td>
                            <td class="text-center">{{ $row['count'] }}</td>
                            <td class="text-end">{{ number_format($row['avg'], 0, ',', ' ') }} ₽</td>
                            <td class="text-center">{{ $row['sent'] }}</td>
                            <td class="text-center">
                                <span class="badge {{ $row['conversion'] >= 50 ? 'badge-soft-green' : 'badge-soft-grey' }}">
                                    {{ $row['conversion'] }}%
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <p class="text-muted small mt-3">
        Данные собираются на основе сохранённых расчётов пользователей. Конверсия показывает долю
        расчётов, отправленных на почту, и косвенно отражает заинтересованность пользователей.
        Полную выгрузку можно получить в разделе «Расчёты пользователей» (экспорт в CSV).
    </p>
@endsection

@push('scripts')
<script>
    const ctxDay = document.getElementById('byDayChart');
    if (ctxDay) {
        new Chart(ctxDay, {
            type: 'line',
            data: {
                labels: @js(collect($byDay)->pluck('date')),
                datasets: [{
                    label: 'Расчётов в день',
                    data: @js(collect($byDay)->pluck('count')),
                    borderColor: '#e8a317',
                    backgroundColor: 'rgba(232,163,23,.12)',
                    fill: true,
                    tension: .3,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }
</script>
@endpush
