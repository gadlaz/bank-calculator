<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Calculator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CalculatorController extends Controller
{
    public function index()
    {
        $calculators = Calculator::withCount('calculations')->ordered()->get();

        return view('admin.calculators.index', compact('calculators'));
    }

    public function create()
    {
        return view('admin.calculators.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $calculator = Calculator::create([
            'name'             => $data['name'],
            'slug'             => $data['slug'] ?: Str::slug($data['name']),
            'description'      => $data['description'] ?? null,
            'type'             => $data['type'],
            'has_down_payment' => $request->boolean('has_down_payment'),
            'icon'             => $data['icon'] ?? null,
            'is_active'        => $request->boolean('is_active'),
            'sort_order'       => $data['sort_order'] ?? 0,
        ]);

        $this->syncParameters($calculator, $request);

        return redirect()->route('admin.calculators.index')
            ->with('status', 'Калькулятор создан.');
    }

    public function edit(Calculator $calculator)
    {
        $calculator->load('parameters');

        return view('admin.calculators.edit', compact('calculator'));
    }

    public function update(Request $request, Calculator $calculator)
    {
        $data = $this->validateData($request, $calculator);

        $calculator->update([
            'name'             => $data['name'],
            'slug'             => $data['slug'] ?: Str::slug($data['name']),
            'description'      => $data['description'] ?? null,
            'type'             => $data['type'],
            'has_down_payment' => $request->boolean('has_down_payment'),
            'icon'             => $data['icon'] ?? null,
            'is_active'        => $request->boolean('is_active'),
            'sort_order'       => $data['sort_order'] ?? 0,
        ]);

        $this->syncParameters($calculator, $request);

        return redirect()->route('admin.calculators.index')
            ->with('status', 'Калькулятор обновлён.');
    }

    public function destroy(Calculator $calculator)
    {
        $calculator->delete();

        return redirect()->route('admin.calculators.index')
            ->with('status', 'Калькулятор удалён.');
    }

    protected function validateData(Request $request, ?Calculator $calculator = null): array
    {
        $slugRule = 'nullable|alpha_dash|max:255|unique:calculators,slug';
        if ($calculator) {
            $slugRule .= ',' . $calculator->id;
        }

        return $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'slug'        => explode('|', $slugRule),
            'description' => ['nullable', 'string'],
            'type'        => ['required', 'in:loan,savings'],
            'icon'        => ['nullable', 'string', 'max:50'],
            'sort_order'  => ['nullable', 'integer', 'min:0'],

            'param_key'   => ['nullable', 'array'],
            'param_label' => ['nullable', 'array'],
            'param_value' => ['nullable', 'array'],
            'param_unit'  => ['nullable', 'array'],
        ]);
    }

    protected function syncParameters(Calculator $calculator, Request $request): void
    {
        $keys   = $request->input('param_key', []);
        $labels = $request->input('param_label', []);
        $values = $request->input('param_value', []);
        $units  = $request->input('param_unit', []);

        $calculator->parameters()->delete();

        foreach ($keys as $i => $key) {
            $key = trim((string) $key);
            if ($key === '') {
                continue;
            }

            $calculator->parameters()->create([
                'key'   => $key,
                'label' => $labels[$i] ?? $key,
                'value' => (float) ($values[$i] ?? 0),
                'unit'  => $units[$i] ?? null,
            ]);
        }
    }
}
