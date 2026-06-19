@extends('layouts.admin')

@section('title', 'Калькуляторы — Админка')

@section('admin_content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold mb-0">Калькуляторы</h1>
        <a href="{{ route('admin.calculators.create') }}" class="btn btn-gold">
            <i class="bi bi-plus-lg me-1"></i> Добавить
        </a>
    </div>

    <div class="calc-panel p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Тип</th>
                        <th>Ставка</th>
                        <th class="text-center">Расчётов</th>
                        <th class="text-center">Статус</th>
                        <th class="text-end">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($calculators as $calculator)
                        <tr>
                            <td>
                                <i class="bi bi-{{ $calculator->icon ?? 'calculator' }} me-2 text-warning"></i>
                                <span class="fw-semibold">{{ $calculator->name }}</span>
                                <div class="small text-muted">/{{ $calculator->slug }}</div>
                            </td>
                            <td>
                                @if ($calculator->type === 'savings')
                                    <span class="badge badge-soft-green">Накопления</span>
                                @else
                                    <span class="badge badge-soft-grey">Кредит</span>
                                @endif
                            </td>
                            <td>{{ rtrim(rtrim(number_format((float)$calculator->param('annual_rate', 0), 2, '.', ''), '0'), '.') }}%</td>
                            <td class="text-center">{{ $calculator->calculations_count }}</td>
                            <td class="text-center">
                                @if ($calculator->is_active)
                                    <span class="badge badge-soft-green">Активен</span>
                                @else
                                    <span class="badge badge-soft-grey">Скрыт</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.calculators.edit', $calculator) }}" class="btn btn-sm btn-outline-navy">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.calculators.destroy', $calculator) }}" class="d-inline"
                                      onsubmit="return confirm('Удалить калькулятор «{{ $calculator->name }}»? Связанные расчёты сохранятся.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
