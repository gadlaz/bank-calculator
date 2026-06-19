@extends('layouts.app')

@section('title', $calculator->name . ' — Меридиан Банк')
@section('meta_description', $calculator->name . ': ' . $calculator->description)

@php

    $config = [
        'type'             => $calculator->type,
        'hasDownPayment'   => (bool) $calculator->has_down_payment,
        'annualRate'       => (float) $calculator->param('annual_rate', 0),
        'incomeMultiplier' => (float) $calculator->param('income_multiplier', 2.5),
        'minTerm'          => (float) $calculator->param('min_term', 1),
        'maxTerm'          => (float) $calculator->param('max_term', 30),
    ];

    $defaults = match (true) {
        $calculator->type === 'savings'      => ['initial_amount' => 100000, 'monthly_contribution' => 5000, 'term_years' => 20],
        $calculator->has_down_payment        => ['cost' => 2000000, 'down_payment' => 500000, 'term_years' => 20],
        default                              => ['loan_amount' => 500000, 'term_years' => 3],
    };
@endphp

@section('content')
<div class="container py-5"
     x-data="calculatorApp(@js($config), @js($defaults), '{{ auth()->user()?->email }}')"
     x-init="init()">

    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('home') }}" class="btn btn-outline-navy btn-sm"><i class="bi bi-arrow-left"></i></a>
        <div class="mb-card-icon"><i class="bi bi-{{ $calculator->icon ?? 'calculator' }}"></i></div>
        <div>
            <h1 class="h3 fw-bold mb-0">{{ $calculator->name }}</h1>
            <p class="text-muted mb-0 small">{{ $calculator->description }}</p>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-6">
            <div class="calc-panel p-4 p-md-4">
                <h5 class="fw-bold mb-4">Параметры расчёта</h5>

                @if ($calculator->type === 'savings')

                    <x-amount-input field="initial_amount" label="Начальная сумма" :min="0" :max="10000000" :step="10000" />
                    <x-amount-input field="monthly_contribution" label="Ежемесячный взнос" :min="0" :max="500000" :step="1000" />
                    <x-term-input :min="$config['minTerm']" :max="$config['maxTerm']" />
                @elseif ($calculator->has_down_payment)

                    <x-amount-input field="cost" label="Стоимость" :min="100000" :max="50000000" :step="50000" />
                    <x-amount-input field="down_payment" label="Первоначальный взнос" :min="0" :max="50000000" :step="50000" />
                    <div class="alert alert-light border d-flex justify-content-between py-2 px-3 mb-3">
                        <span class="text-muted small">Сумма кредита:</span>
                        <span class="fw-bold" x-text="fmt(loanAmount) + ' ₽'"></span>
                    </div>
                    <x-term-input :min="$config['minTerm']" :max="$config['maxTerm']" />
                @else

                    <x-amount-input field="loan_amount" label="Сумма кредита" :min="10000" :max="10000000" :step="10000" />
                    <x-term-input :min="$config['minTerm']" :max="$config['maxTerm']" />
                @endif

                <div class="alert alert-light border d-flex justify-content-between py-2 px-3 mb-0">
                    <span class="text-muted small">
                        {{ $calculator->type === 'savings' ? 'Доходность:' : 'Процентная ставка:' }}
                    </span>
                    <span class="fw-bold text-warning">{{ rtrim(rtrim(number_format($config['annualRate'], 2, '.', ''), '0'), '.') }}% годовых</span>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            @if ($calculator->type === 'savings')
                <div class="calc-result-card p-4 mb-4">
                    <div class="stat-label">Накопленная сумма</div>
                    <div class="calc-result-main mb-3" x-text="fmt(result.future_value) + ' ₽'"></div>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-label">Ваши взносы</div>
                            <div class="stat-value" x-text="fmt(result.contributions) + ' ₽'"></div>
                        </div>
                        <div class="col-6">
                            <div class="stat-label">Начисленный доход</div>
                            <div class="stat-value text-warning" x-text="fmt(result.interest) + ' ₽'"></div>
                        </div>
                    </div>
                </div>
            @else
                <div class="calc-result-card p-4 mb-4">
                    <div class="stat-label">Ежемесячный платёж</div>
                    <div class="calc-result-main mb-3" x-text="fmt(result.monthly_payment) + ' ₽'"></div>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-label">Сумма кредита</div>
                            <div class="stat-value" x-text="fmt(result.loan_amount) + ' ₽'"></div>
                        </div>
                        <div class="col-6">
                            <div class="stat-label">Переплата</div>
                            <div class="stat-value text-warning" x-text="fmt(result.overpayment) + ' ₽'"></div>
                        </div>
                        <div class="col-12"><div class="divider"></div></div>
                        <div class="col-6">
                            <div class="stat-label">Всего выплат</div>
                            <div class="stat-value" x-text="fmt(result.total_paid) + ' ₽'"></div>
                        </div>
                        <div class="col-6">
                            <div class="stat-label">Необходимый доход</div>
                            <div class="stat-value" x-text="fmt(result.required_income) + ' ₽'"></div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="calc-panel p-3 mb-4">
                <canvas id="scheduleChart" height="150"></canvas>
            </div>
        </div>
    </div>

    <div class="calc-panel p-4 mt-2">
        <h5 class="fw-bold mb-3"><i class="bi bi-envelope me-1 text-warning"></i> Отправить результат на почту</h5>

        @if ($errors->any())
            <div class="alert alert-danger py-2">
                @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('calculators.send', $calculator) }}" class="row g-2 align-items-end">
            @csrf

            @if ($calculator->type === 'savings')
                <input type="hidden" name="initial_amount" :value="initial_amount">
                <input type="hidden" name="monthly_contribution" :value="monthly_contribution">
            @elseif ($calculator->has_down_payment)
                <input type="hidden" name="cost" :value="cost">
                <input type="hidden" name="down_payment" :value="down_payment">
            @else
                <input type="hidden" name="loan_amount" :value="loan_amount">
            @endif
            <input type="hidden" name="term_years" :value="term_years">

            <div class="col-md-8">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com"
                       value="{{ old('email', auth()->user()?->email) }}" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-gold w-100">
                    <i class="bi bi-send me-1"></i> Отправить расчёт
                </button>
            </div>
        </form>
        <p class="text-muted small mt-2 mb-0">
            Расчёт сохраняется и пересчитывается на сервере перед отправкой. Письмо приходит на указанный адрес.
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
function calculatorApp(cfg, defaults, userEmail) {

    let chartInstance = null;

    return {
        cfg,

        cost: defaults.cost ?? 0,
        down_payment: defaults.down_payment ?? 0,
        loan_amount: defaults.loan_amount ?? 0,
        initial_amount: defaults.initial_amount ?? 0,
        monthly_contribution: defaults.monthly_contribution ?? 0,
        term_years: defaults.term_years ?? 1,
        result: {},

        init() {
            this.recalc();

            ['cost','down_payment','loan_amount','initial_amount','monthly_contribution','term_years']
                .forEach(f => this.$watch(f, () => this.recalc()));
        },

        get loanAmount() {
            if (this.cfg.hasDownPayment) {
                return Math.max(0, (this.cost || 0) - (this.down_payment || 0));
            }
            return Math.max(0, this.loan_amount || 0);
        },

        recalc() {
            const i = this.cfg.annualRate / 12 / 100;
            const months = Math.round((this.term_years || 0) * 12);

            if (this.cfg.type === 'savings') {
                this.result = this.calcSavings(i, months);
            } else {
                this.result = this.calcLoan(i, months);
            }
            this.updateChart();
        },

        calcLoan(i, months) {
            const loan = this.loanAmount;
            if (loan <= 0 || months <= 0) {
                return { monthly_payment: 0, loan_amount: loan, overpayment: 0, total_paid: 0, required_income: 0, schedule: [] };
            }
            let payment;
            if (i === 0) {
                payment = loan / months;
            } else {
                const S = Math.pow(1 + i, months);
                payment = loan * i * S / (S - 1);
            }
            const total = payment * months;
            const schedule = this.loanSchedule(loan, i, months, payment);
            return {
                monthly_payment: payment,
                loan_amount: loan,
                overpayment: total - loan,
                total_paid: total,
                required_income: payment * this.cfg.incomeMultiplier,
                schedule,
            };
        },

        calcSavings(i, months) {
            const initial = this.initial_amount || 0;
            const monthly = this.monthly_contribution || 0;
            let fv;
            if (months <= 0) {
                fv = initial;
            } else if (i === 0) {
                fv = initial + monthly * months;
            } else {
                const g = Math.pow(1 + i, months);
                fv = initial * g + monthly * ((g - 1) / i);
            }
            const contributions = initial + monthly * Math.max(0, months);
            const schedule = this.savingsSchedule(initial, monthly, i, months);
            return {
                future_value: fv,
                contributions,
                interest: fv - contributions,
                schedule,
            };
        },

        loanSchedule(loan, i, months, payment) {
            const out = [];
            let balance = loan;
            for (let m = 1; m <= months; m++) {
                const interest = balance * i;
                balance = Math.max(0, balance - (payment - interest));
                if (m % 12 === 0 || m === months) out.push({ year: Math.ceil(m / 12), value: balance });
            }
            return out;
        },

        savingsSchedule(initial, monthly, i, months) {
            const out = [];
            let balance = initial;
            for (let m = 1; m <= months; m++) {
                balance = balance * (1 + i) + monthly;
                if (m % 12 === 0 || m === months) out.push({ year: Math.ceil(m / 12), value: balance });
            }
            return out;
        },

        updateChart() {
            const data = this.result.schedule || [];
            const labels = data.map(p => p.year + ' г.');
            const values = data.map(p => Math.round(p.value));
            const isSavings = this.cfg.type === 'savings';

            if (!chartInstance) {
                const ctx = document.getElementById('scheduleChart');
                if (!ctx) return;
                chartInstance = new Chart(ctx, {
                    type: isSavings ? 'bar' : 'line',
                    data: {
                        labels,
                        datasets: [{
                            label: isSavings ? 'Накопления, ₽' : 'Остаток долга, ₽',
                            data: values,
                            borderColor: '#e8a317',
                            backgroundColor: isSavings ? 'rgba(232,163,23,.6)' : 'rgba(232,163,23,.12)',
                            fill: !isSavings,
                            tension: .3,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: true } },
                        scales: { y: { ticks: { callback: v => new Intl.NumberFormat('ru-RU', {notation:'compact'}).format(v) } } }
                    }
                });
            } else {
                chartInstance.data.labels = labels;
                chartInstance.data.datasets[0].data = values;
                chartInstance.update();
            }
        },

        fmt(n) {
            if (n === undefined || n === null || isNaN(n)) return '0';
            return new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 0 }).format(Math.round(n));
        },
    };
}
</script>
@endpush
