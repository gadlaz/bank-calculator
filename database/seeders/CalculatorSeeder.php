<?php

namespace Database\Seeders;

use App\Models\Calculator;
use Illuminate\Database\Seeder;

class CalculatorSeeder extends Seeder
{
    public function run(): void
    {
        $calculators = [
            [
                'name'             => 'Ипотечный калькулятор',
                'slug'             => 'mortgage',
                'description'      => 'Рассчитайте ежемесячный платёж по ипотеке, общую сумму выплат и необходимый доход.',
                'type'             => Calculator::TYPE_LOAN,
                'has_down_payment' => true,
                'icon'             => 'house-door',
                'sort_order'       => 1,
                'parameters'       => [
                    ['key' => 'annual_rate',       'label' => 'Годовая ставка', 'value' => 9.6, 'unit' => '%'],
                    ['key' => 'income_multiplier', 'label' => 'Коэффициент дохода', 'value' => 2.5, 'unit' => '×'],
                    ['key' => 'min_term',          'label' => 'Мин. срок', 'value' => 1,  'unit' => 'лет'],
                    ['key' => 'max_term',          'label' => 'Макс. срок', 'value' => 30, 'unit' => 'лет'],
                ],
            ],
            [
                'name'             => 'Автокредит',
                'slug'             => 'auto',
                'description'      => 'Рассчитайте платёж по автокредиту с учётом первоначального взноса.',
                'type'             => Calculator::TYPE_LOAN,
                'has_down_payment' => true,
                'icon'             => 'car-front',
                'sort_order'       => 2,
                'parameters'       => [
                    ['key' => 'annual_rate',       'label' => 'Годовая ставка', 'value' => 3.5, 'unit' => '%'],
                    ['key' => 'income_multiplier', 'label' => 'Коэффициент дохода', 'value' => 2.5, 'unit' => '×'],
                    ['key' => 'min_term',          'label' => 'Мин. срок', 'value' => 1, 'unit' => 'лет'],
                    ['key' => 'max_term',          'label' => 'Макс. срок', 'value' => 7, 'unit' => 'лет'],
                ],
            ],
            [
                'name'             => 'Потребительский кредит',
                'slug'             => 'consumer',
                'description'      => 'Рассчитайте платёж по потребительскому кредиту без первоначального взноса.',
                'type'             => Calculator::TYPE_LOAN,
                'has_down_payment' => false,
                'icon'             => 'cash-coin',
                'sort_order'       => 3,
                'parameters'       => [
                    ['key' => 'annual_rate',       'label' => 'Годовая ставка', 'value' => 14.5, 'unit' => '%'],
                    ['key' => 'income_multiplier', 'label' => 'Коэффициент дохода', 'value' => 2.5, 'unit' => '×'],
                    ['key' => 'min_term',          'label' => 'Мин. срок', 'value' => 1, 'unit' => 'лет'],
                    ['key' => 'max_term',          'label' => 'Макс. срок', 'value' => 5, 'unit' => 'лет'],
                ],
            ],
            [
                'name'             => 'Пенсионные накопления',
                'slug'             => 'pension',
                'description'      => 'Рассчитайте будущую сумму накоплений с учётом ежемесячных взносов и доходности.',
                'type'             => Calculator::TYPE_SAVINGS,
                'has_down_payment' => false,
                'icon'             => 'piggy-bank',
                'sort_order'       => 4,
                'parameters'       => [
                    ['key' => 'annual_rate', 'label' => 'Доходность годовых', 'value' => 7.0, 'unit' => '%'],
                    ['key' => 'min_term',    'label' => 'Мин. срок', 'value' => 1,  'unit' => 'лет'],
                    ['key' => 'max_term',    'label' => 'Макс. срок', 'value' => 40, 'unit' => 'лет'],
                ],
            ],
        ];

        foreach ($calculators as $data) {
            $parameters = $data['parameters'];
            unset($data['parameters']);

            $calculator = Calculator::updateOrCreate(['slug' => $data['slug']], $data);

            foreach ($parameters as $param) {
                $calculator->parameters()->updateOrCreate(
                    ['key' => $param['key']],
                    $param
                );
            }
        }
    }
}
