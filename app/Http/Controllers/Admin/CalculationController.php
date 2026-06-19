<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Calculation;
use App\Models\Calculator;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CalculationController extends Controller
{
    public function index(Request $request)
    {
        $query = Calculation::with(['calculator', 'user'])->latest();

        if ($request->filled('calculator')) {
            $query->where('calculator_id', $request->input('calculator'));
        }

        if ($request->filled('search')) {
            $query->where('email', 'like', '%' . $request->input('search') . '%');
        }

        $calculations = $query->paginate(20)->withQueryString();
        $calculators  = Calculator::ordered()->get();

        return view('admin.calculations.index', compact('calculations', 'calculators'));
    }

    public function show(Calculation $calculation)
    {
        $calculation->load(['calculator', 'user']);

        return view('admin.calculations.show', compact('calculation'));
    }

    public function export(Request $request): StreamedResponse
    {
        $query = Calculation::with('calculator')->latest();

        if ($request->filled('calculator')) {
            $query->where('calculator_id', $request->input('calculator'));
        }

        $filename = 'calculations_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($query) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID', 'Калькулятор', 'Email', 'Дата',
                'Введённые данные', 'Ежемес. платёж / Итог', 'Отправлено на почту',
            ], ';');

            $query->chunk(200, function ($rows) use ($handle) {
                foreach ($rows as $c) {
                    fputcsv($handle, [
                        $c->id,
                        $c->calculator?->name ?? '—',
                        $c->email,
                        $c->created_at->format('d.m.Y H:i'),
                        $this->stringifyInput($c->input),
                        number_format((float) $c->monthly_payment, 2, '.', ' '),
                        $c->sent_to_email ? 'да' : 'нет',
                    ], ';');
                }
            });

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    protected function stringifyInput(?array $input): string
    {
        if (! $input) {
            return '';
        }

        $parts = [];
        foreach ($input as $key => $value) {
            $parts[] = "{$key}={$value}";
        }

        return implode(', ', $parts);
    }
}
