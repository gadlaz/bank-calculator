@props([
    'field',
    'label',
    'min' => 0,
    'max' => 10000000,
    'step' => 10000,
])

<div class="mb-3">
    <label class="form-label d-flex justify-content-between">
        <span>{{ $label }}</span>
        <span class="text-muted fw-normal" x-text="fmt({{ $field }}) + ' ₽'"></span>
    </label>
    <div class="input-group mb-2">
        <input type="number" class="form-control" x-model.number="{{ $field }}"
               min="{{ $min }}" max="{{ $max }}" step="{{ $step }}">
        <span class="input-group-text input-suffix">₽</span>
    </div>
    <input type="range" class="form-range" x-model.number="{{ $field }}"
           min="{{ $min }}" max="{{ $max }}" step="{{ $step }}">
</div>
