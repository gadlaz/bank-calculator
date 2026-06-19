<?php

use App\Http\Controllers\Admin\CalculationController as AdminCalculationController;
use App\Http\Controllers\Admin\CalculatorController as AdminCalculatorController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);

Route::get('/calculator/{calculator}', [CalculatorController::class, 'show'])->name('calculators.show');
Route::post('/calculator/{calculator}/calculate', [CalculatorController::class, 'calculate'])->name('calculators.calculate');
Route::post('/calculator/{calculator}/send', [CalculatorController::class, 'send'])->name('calculators.send');

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/my/calculations', function () {
        $calculations = \App\Models\Calculation::with('calculator')
            ->where('user_id', auth()->id())
            ->latest()->paginate(15);

        return view('calculators.history', compact('calculations'));
    })->name('my.calculations');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('statistics', [DashboardController::class, 'statistics'])->name('statistics');

        Route::resource('calculators', AdminCalculatorController::class)
            ->except(['show']);

        Route::get('calculations', [AdminCalculationController::class, 'index'])->name('calculations.index');
        Route::get('calculations/export', [AdminCalculationController::class, 'export'])->name('calculations.export');
        Route::get('calculations/{calculation}', [AdminCalculationController::class, 'show'])->name('calculations.show');
    });
