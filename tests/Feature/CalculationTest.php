<?php

namespace Tests\Feature;

use App\Models\Calculator;
use App\Services\LoanCalculatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculationTest extends TestCase
{
    use RefreshDatabase;

    public function test_mortgage_example_from_spec(): void
    {
        $calculator = Calculator::create([
            'name'             => 'Тестовая ипотека',
            'slug'             => 'test-mortgage',
            'type'             => Calculator::TYPE_LOAN,
            'has_down_payment' => true,
        ]);
        $calculator->parameters()->create(['key' => 'annual_rate', 'label' => 'Ставка', 'value' => 9.6]);
        $calculator->parameters()->create(['key' => 'income_multiplier', 'label' => 'Доход', 'value' => 2.5]);
        $calculator->load('parameters');

        $service = new LoanCalculatorService();
        $result = $service->calculate($calculator, [
            'cost'         => 2000000,
            'down_payment' => 500000,
            'term_years'   => 20,
        ]);

        $this->assertSame(1500000.0, $result['loan_amount']);

        $this->assertEqualsWithDelta(14080, $result['monthly_payment'], 5);
        $this->assertEqualsWithDelta(14080 * 2.5, $result['required_income'], 15);
    }

    public function test_consumer_loan_without_down_payment(): void
    {
        $calculator = Calculator::create([
            'name'             => 'Тест потреб',
            'slug'             => 'test-consumer',
            'type'             => Calculator::TYPE_LOAN,
            'has_down_payment' => false,
        ]);
        $calculator->parameters()->create(['key' => 'annual_rate', 'label' => 'Ставка', 'value' => 14.5]);
        $calculator->load('parameters');

        $service = new LoanCalculatorService();
        $result = $service->calculate($calculator, [
            'loan_amount' => 500000,
            'term_years'  => 3,
        ]);

        $this->assertSame(500000.0, $result['loan_amount']);
        $this->assertGreaterThan(500000, $result['total_paid']);
        $this->assertGreaterThan(0, $result['monthly_payment']);
    }

    public function test_savings_future_value(): void
    {
        $calculator = Calculator::create([
            'name' => 'Тест накопления',
            'slug' => 'test-savings',
            'type' => Calculator::TYPE_SAVINGS,
        ]);
        $calculator->parameters()->create(['key' => 'annual_rate', 'label' => 'Доходность', 'value' => 7.0]);
        $calculator->load('parameters');

        $service = new LoanCalculatorService();
        $result = $service->calculate($calculator, [
            'initial_amount'       => 100000,
            'monthly_contribution' => 5000,
            'term_years'           => 10,
        ]);

        $this->assertGreaterThan($result['contributions'], $result['future_value']);
        $this->assertGreaterThan(0, $result['interest']);
    }
}
