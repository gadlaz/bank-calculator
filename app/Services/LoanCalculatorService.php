<?php

namespace App\Services;

use App\Models\Calculator;

class LoanCalculatorService
{

    public function calculate(Calculator $calculator, array $input): array
    {
        return $calculator->type === Calculator::TYPE_SAVINGS
            ? $this->calculateSavings($calculator, $input)
            : $this->calculateLoan($calculator, $input);
    }

    protected function calculateLoan(Calculator $calculator, array $input): array
    {
        $annualRate      = (float) $calculator->param('annual_rate', 0);
        $incomeMultiplier = (float) $calculator->param('income_multiplier', 2.5);
        $termYears       = max(0.0, (float) ($input['term_years'] ?? 0));

        if ($calculator->has_down_payment) {
            $cost        = max(0.0, (float) ($input['cost'] ?? 0));
            $downPayment = max(0.0, (float) ($input['down_payment'] ?? 0));
            $loanAmount  = max(0.0, $cost - $downPayment);
        } else {
            $cost        = null;
            $downPayment = null;
            $loanAmount  = max(0.0, (float) ($input['loan_amount'] ?? 0));
        }

        $months      = (int) round($termYears * 12);
        $monthlyRate = $annualRate / 12 / 100;

        if ($loanAmount <= 0 || $months <= 0) {
            return $this->emptyLoanResult($calculator, $annualRate, $loanAmount, $cost, $downPayment, $termYears);
        }

        if ($monthlyRate == 0.0) {
            $monthlyPayment = $loanAmount / $months;
        } else {

            $S = pow(1 + $monthlyRate, $months);

            $monthlyPayment = $loanAmount * $monthlyRate * $S / ($S - 1);
        }

        $totalPaid      = $monthlyPayment * $months;
        $overpayment    = $totalPaid - $loanAmount;
        $requiredIncome = $monthlyPayment * $incomeMultiplier;

        return [
            'type'            => 'loan',
            'calculator'      => $calculator->name,
            'annual_rate'     => $this->round2($annualRate),
            'monthly_rate'    => $monthlyRate,
            'property_cost'   => $cost !== null ? $this->round2($cost) : null,
            'down_payment'    => $downPayment !== null ? $this->round2($downPayment) : null,
            'loan_amount'     => $this->round2($loanAmount),
            'term_years'      => $termYears,
            'term_months'     => $months,
            'monthly_payment' => $this->round2($monthlyPayment),
            'total_paid'      => $this->round2($totalPaid),
            'overpayment'     => $this->round2($overpayment),
            'required_income' => $this->round2($requiredIncome),

            'schedule'        => $this->buildLoanSchedule($loanAmount, $monthlyRate, $months, $monthlyPayment),
        ];
    }

    protected function calculateSavings(Calculator $calculator, array $input): array
    {
        $annualRate = (float) $calculator->param('annual_rate', 0);
        $initial    = max(0.0, (float) ($input['initial_amount'] ?? 0));
        $monthly    = max(0.0, (float) ($input['monthly_contribution'] ?? 0));
        $termYears  = max(0.0, (float) ($input['term_years'] ?? 0));

        $months      = (int) round($termYears * 12);
        $monthlyRate = $annualRate / 12 / 100;

        if ($months <= 0) {
            return [
                'type'          => 'savings',
                'calculator'    => $calculator->name,
                'annual_rate'   => $this->round2($annualRate),
                'initial'       => $this->round2($initial),
                'monthly'       => $this->round2($monthly),
                'term_years'    => $termYears,
                'term_months'   => 0,
                'contributions' => $this->round2($initial),
                'interest'      => 0.0,
                'future_value'  => $this->round2($initial),
                'schedule'      => [],
            ];
        }

        if ($monthlyRate == 0.0) {
            $futureValue = $initial + $monthly * $months;
        } else {
            $growth      = pow(1 + $monthlyRate, $months);
            $futureValue = $initial * $growth + $monthly * (($growth - 1) / $monthlyRate);
        }

        $contributions = $initial + $monthly * $months;
        $interest      = $futureValue - $contributions;

        return [
            'type'          => 'savings',
            'calculator'    => $calculator->name,
            'annual_rate'   => $this->round2($annualRate),
            'initial'       => $this->round2($initial),
            'monthly'       => $this->round2($monthly),
            'term_years'    => $termYears,
            'term_months'   => $months,
            'contributions' => $this->round2($contributions),
            'interest'      => $this->round2($interest),
            'future_value'  => $this->round2($futureValue),
            'schedule'      => $this->buildSavingsSchedule($initial, $monthly, $monthlyRate, $months),
        ];
    }

    protected function buildLoanSchedule(float $loan, float $monthlyRate, int $months, float $payment): array
    {
        $schedule = [];
        $balance  = $loan;

        for ($m = 1; $m <= $months; $m++) {
            $interest  = $balance * $monthlyRate;
            $principal = $payment - $interest;
            $balance   = max(0.0, $balance - $principal);

            if ($m % 12 === 0 || $m === $months) {
                $schedule[] = [
                    'year'    => (int) ceil($m / 12),
                    'balance' => $this->round2($balance),
                ];
            }
        }

        return $schedule;
    }

    protected function buildSavingsSchedule(float $initial, float $monthly, float $monthlyRate, int $months): array
    {
        $schedule = [];
        $balance  = $initial;

        for ($m = 1; $m <= $months; $m++) {
            $balance = $balance * (1 + $monthlyRate) + $monthly;

            if ($m % 12 === 0 || $m === $months) {
                $schedule[] = [
                    'year'    => (int) ceil($m / 12),
                    'balance' => $this->round2($balance),
                ];
            }
        }

        return $schedule;
    }

    protected function emptyLoanResult(Calculator $calculator, float $annualRate, float $loan, ?float $cost, ?float $down, float $termYears): array
    {
        return [
            'type'            => 'loan',
            'calculator'      => $calculator->name,
            'annual_rate'     => $this->round2($annualRate),
            'monthly_rate'    => $annualRate / 12 / 100,
            'property_cost'   => $cost !== null ? $this->round2($cost) : null,
            'down_payment'    => $down !== null ? $this->round2($down) : null,
            'loan_amount'     => $this->round2($loan),
            'term_years'      => $termYears,
            'term_months'     => (int) round($termYears * 12),
            'monthly_payment' => 0.0,
            'total_paid'      => 0.0,
            'overpayment'     => 0.0,
            'required_income' => 0.0,
            'schedule'        => [],
        ];
    }

    protected function round2(float $value): float
    {
        return round($value, 2);
    }
}
