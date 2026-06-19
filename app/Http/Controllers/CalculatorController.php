<?php

namespace App\Http\Controllers;

use App\Mail\CalculationResultMail;
use App\Models\Calculation;
use App\Models\Calculator;
use App\Services\LoanCalculatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CalculatorController extends Controller
{
    public function __construct(protected LoanCalculatorService $service)
    {
    }

    public function show(Calculator $calculator)
    {
        abort_unless($calculator->is_active, 404);

        $calculator->load('parameters');

        return view('calculators.show', [
            'calculator' => $calculator,
            'params'     => $calculator->paramsArray(),
        ]);
    }

    public function calculate(Request $request, Calculator $calculator)
    {
        abort_unless($calculator->is_active, 404);

        $input  = $this->validateInput($request, $calculator);
        $result = $this->service->calculate($calculator, $input);

        return response()->json([
            'result' => $result,
            'input'  => $input,
        ]);
    }

    public function send(Request $request, Calculator $calculator)
    {
        abort_unless($calculator->is_active, 404);

        $input = $this->validateInput($request, $calculator);

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $result = $this->service->calculate($calculator, $input);

        $calculation = Calculation::create([
            'calculator_id'   => $calculator->id,
            'user_id'         => $request->user()?->id,
            'email'           => $validated['email'],
            'input'           => $input,
            'result'          => $result,
            'monthly_payment' => $result['monthly_payment'] ?? ($result['future_value'] ?? 0),
            'sent_to_email'   => false,
        ]);

        try {
            Mail::to($validated['email'])->send(
                new CalculationResultMail($calculator, $result)
            );
            $calculation->update(['sent_to_email' => true]);
            $message = 'Результат расчёта отправлен на ' . $validated['email'];
        } catch (\Throwable $e) {
            report($e);
            $message = 'Расчёт сохранён, но письмо отправить не удалось. Проверьте настройки почты.';
        }

        return back()->with('status', $message);
    }

    protected function validateInput(Request $request, Calculator $calculator): array
    {
        if ($calculator->type === Calculator::TYPE_SAVINGS) {
            return $request->validate([
                'initial_amount'       => ['required', 'numeric', 'min:0', 'max:1000000000'],
                'monthly_contribution' => ['required', 'numeric', 'min:0', 'max:10000000'],
                'term_years'           => ['required', 'numeric', 'min:0.1', 'max:60'],
            ]);
        }

        if ($calculator->has_down_payment) {
            return $request->validate([
                'cost'         => ['required', 'numeric', 'min:1', 'max:1000000000'],
                'down_payment' => ['required', 'numeric', 'min:0', 'lt:cost'],
                'term_years'   => ['required', 'numeric', 'min:0.1', 'max:50'],
            ]);
        }

        return $request->validate([
            'loan_amount' => ['required', 'numeric', 'min:1', 'max:1000000000'],
            'term_years'  => ['required', 'numeric', 'min:0.1', 'max:50'],
        ]);
    }
}
