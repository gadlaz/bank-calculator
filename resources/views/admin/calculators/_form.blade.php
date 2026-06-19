@php
    $calculator = $calculator ?? null;

    if (old('param_key')) {
        $keys   = old('param_key', []);
        $labels = old('param_label', []);
        $values = old('param_value', []);
        $units  = old('param_unit', []);
        $formParams = [];
        foreach ($keys as $i => $k) {
            $formParams[] = [
                'key'   => $k,
                'label' => $labels[$i] ?? '',
                'value' => $values[$i] ?? '',
                'unit'  => $units[$i] ?? '',
            ];
        }
    } elseif ($calculator) {
        $formParams = $calculator->parameters->map(fn($p) => [
            'key' => $p->key, 'label' => $p->label, 'value' => $p->value, 'unit' => $p->unit,
        ])->values()->toArray();
    } else {
        $formParams = [
            ['key' => 'annual_rate', 'label' => 'Годовая ставка', 'value' => 9.6, 'unit' => '%'],
            ['key' => 'income_multiplier', 'label' => 'Коэффициент дохода', 'value' => 2.5, 'unit' => '×'],
            ['key' => 'min_term', 'label' => 'Мин. срок', 'value' => 1, 'unit' => 'лет'],
            ['key' => 'max_term', 'label' => 'Макс. срок', 'value' => 30, 'unit' => 'лет'],
        ];
    }
@endphp

<div class="row g-4" x-data="{ params: @js($formParams) }">

    <div class="col-lg-7">
        <div class="calc-panel p-4">
            <h6 class="fw-bold mb-3">Основные данные</h6>

            <div class="mb-3">
                <label class="form-label">Название</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $calculator->name ?? '') }}" required>
            </div>

            <div class="row g-3">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Slug (URL)</label>
                    <input type="text" name="slug" class="form-control" placeholder="например mortgage"
                           value="{{ old('slug', $calculator->slug ?? '') }}">
                    <div class="form-text">Оставьте пустым — сгенерируется автоматически.</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Иконка (Bootstrap Icons)</label>
                    <input type="text" name="icon" class="form-control" placeholder="house-door"
                           value="{{ old('icon', $calculator->icon ?? '') }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Описание</label>
                <textarea name="description" class="form-control" rows="2">{{ old('description', $calculator->description ?? '') }}</textarea>
            </div>

            <div class="row g-3">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Тип расчёта</label>
                    <select name="type" class="form-select">
                        <option value="loan" {{ old('type', $calculator->type ?? 'loan') === 'loan' ? 'selected' : '' }}>Кредит (аннуитет)</option>
                        <option value="savings" {{ old('type', $calculator->type ?? '') === 'savings' ? 'selected' : '' }}>Накопления</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Порядок</label>
                    <input type="number" name="sort_order" class="form-control" min="0"
                           value="{{ old('sort_order', $calculator->sort_order ?? 0) }}">
                </div>
            </div>

            <div class="form-check mb-2">
                <input type="hidden" name="has_down_payment" value="0">
                <input class="form-check-input" type="checkbox" name="has_down_payment" value="1" id="hdp"
                       {{ old('has_down_payment', $calculator->has_down_payment ?? false) ? 'checked' : '' }}>
                <label class="form-check-label" for="hdp">Есть первоначальный взнос (ипотека/авто)</label>
            </div>
            <div class="form-check">
                <input type="hidden" name="is_active" value="0">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active"
                       {{ old('is_active', $calculator->is_active ?? true) ? 'checked' : '' }}>
                <label class="form-check-label" for="active">Активен (виден пользователям)</label>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="calc-panel p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Параметры</h6>
                <button type="button" class="btn btn-sm btn-outline-navy"
                        @click="params.push({key:'',label:'',value:0,unit:''})">
                    <i class="bi bi-plus"></i> Параметр
                </button>
            </div>
            <p class="text-muted small">Ключ <code>annual_rate</code> — годовая ставка, <code>income_multiplier</code> — коэффициент дохода.</p>

            <template x-for="(p, idx) in params" :key="idx">
                <div class="border rounded p-2 mb-2">
                    <div class="row g-1">
                        <div class="col-6">
                            <input type="text" class="form-control form-control-sm" placeholder="ключ"
                                   :name="'param_key['+idx+']'" x-model="p.key">
                        </div>
                        <div class="col-6">
                            <input type="text" class="form-control form-control-sm" placeholder="название"
                                   :name="'param_label['+idx+']'" x-model="p.label">
                        </div>
                        <div class="col-6">
                            <input type="number" step="any" class="form-control form-control-sm" placeholder="значение"
                                   :name="'param_value['+idx+']'" x-model="p.value">
                        </div>
                        <div class="col-4">
                            <input type="text" class="form-control form-control-sm" placeholder="ед."
                                   :name="'param_unit['+idx+']'" x-model="p.unit">
                        </div>
                        <div class="col-2 d-grid">
                            <button type="button" class="btn btn-sm btn-outline-danger" @click="params.splice(idx,1)">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-gold px-4">
            <i class="bi bi-check-lg me-1"></i> Сохранить
        </button>
        <a href="{{ route('admin.calculators.index') }}" class="btn btn-outline-navy">Отмена</a>
    </div>
</div>
