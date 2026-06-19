<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Calculation;
use App\Models\Calculator;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'calculators'  => Calculator::count(),
            'calculations' => Calculation::count(),
            'users'        => User::where('is_admin', false)->count(),
            'sent'         => Calculation::where('sent_to_email', true)->count(),
        ];

        $recent = Calculation::with('calculator')
            ->latest()
            ->take(10)
            ->get();

        $byCalculator = Calculator::withCount('calculations')
            ->ordered()
            ->get()
            ->map(fn ($c) => ['name' => $c->name, 'count' => $c->calculations_count]);

        return view('admin.dashboard', compact('stats', 'recent', 'byCalculator'));
    }

    public function statistics()
    {
        $total = Calculation::count();
        $sent  = Calculation::where('sent_to_email', true)->count();
        $conversion = $total > 0 ? round($sent / $total * 100, 1) : 0.0;

        $perCalculator = Calculator::ordered()->get()->map(function ($c) {
            $calculations = Calculation::where('calculator_id', $c->id);
            $count = (clone $calculations)->count();
            $sent  = (clone $calculations)->where('sent_to_email', true)->count();

            return [
                'name'       => $c->name,
                'count'      => $count,
                'avg'        => round((clone $calculations)->avg('monthly_payment') ?? 0, 2),
                'sent'       => $sent,
                'conversion' => $count > 0 ? round($sent / $count * 100, 1) : 0.0,
            ];
        });

        $byDay = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $byDay[] = [
                'date'  => now()->subDays($i)->format('d.m'),
                'count' => Calculation::whereDate('created_at', $date)->count(),
            ];
        }

        $summary = [
            'total'      => $total,
            'sent'       => $sent,
            'conversion' => $conversion,
            'avg'        => round(Calculation::avg('monthly_payment') ?? 0, 2),
        ];

        return view('admin.statistics', compact('summary', 'perCalculator', 'byDay'));
    }
}
