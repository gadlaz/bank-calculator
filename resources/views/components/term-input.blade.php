@props([
    'min' => 1,
    'max' => 30,
])

<div class="mb-3">
    <label class="form-label d-flex justify-content-between">
        <span>Срок</span>
        <span class="text-muted fw-normal" x-text="term_years + ' лет'"></span>
    </label>
    <div class="input-group mb-2">
        <input type="number" class="form-control" x-model.number="term_years"
               min="{{ $min }}" max="{{ $max }}" step="1">
        <span class="input-group-text input-suffix">лет</span>
    </div>
    <input type="range" class="form-range" x-model.number="term_years"
           min="{{ $min }}" max="{{ $max }}" step="1">
</div>
