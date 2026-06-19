@extends('layouts.app')

@section('title', 'Меридиан Банк — финансовые калькуляторы')
@section('meta_description', 'Рассчитайте ипотеку, автокредит, потребительский кредит и пенсионные накопления онлайн. Меридиан Банк: ежемесячный платёж, переплата, необходимый доход и отправка результата на почту.')

@section('content')
    <section class="mb-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge badge-soft-gold mb-3 px-3 py-2">Онлайн-сервис расчётов</span>
                    <h1 class="mb-3">Рассчитайте кредит и накопления за пару секунд</h1>
                    <p class="lead mb-4">
                        Ипотека, автокредит, потребительский кредит и пенсионные накопления.
                        Введите параметры — получите ежемесячный платёж, переплату и необходимый доход.
                        Результат можно отправить себе на почту.
                    </p>
                    <a href="#calculators" class="btn btn-gold px-4 py-2">
                        <i class="bi bi-calculator me-1"></i> Выбрать калькулятор
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="container" style="margin-top: -3rem;" id="calculators">
        <div class="row g-4">
            @forelse ($calculators as $calculator)
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('calculators.show', $calculator) }}" class="text-decoration-none text-reset">
                        <div class="mb-card p-4">
                            <div class="mb-card-icon mb-3">
                                <i class="bi bi-{{ $calculator->icon ?? 'calculator' }}"></i>
                            </div>
                            <h5 class="fw-bold mb-2">{{ $calculator->name }}</h5>
                            <p class="text-muted small mb-3">{{ $calculator->description }}</p>
                            <span class="text-warning fw-semibold small">
                                Рассчитать <i class="bi bi-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Калькуляторы пока не добавлены.</div>
                </div>
            @endforelse
        </div>

        <div class="row mt-5 g-4">
            <div class="col-md-4 text-center">
                <i class="bi bi-lightning-charge-fill fs-2 text-warning"></i>
                <h6 class="fw-bold mt-2">Мгновенный расчёт</h6>
                <p class="text-muted small">Результат пересчитывается прямо во время ввода данных.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="bi bi-phone-fill fs-2 text-warning"></i>
                <h6 class="fw-bold mt-2">Любые устройства</h6>
                <p class="text-muted small">Адаптивный интерфейс для компьютера, планшета и смартфона.</p>
            </div>
            <div class="col-md-4 text-center">
                <i class="bi bi-envelope-paper-fill fs-2 text-warning"></i>
                <h6 class="fw-bold mt-2">Результат на почту</h6>
                <p class="text-muted small">Отправьте расчёт себе на email и вернитесь к нему позже.</p>
            </div>
        </div>
    </div>
@endsection
