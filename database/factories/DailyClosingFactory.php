<?php

namespace Database\Factories;

use App\Models\DailyClosing;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class DailyClosingFactory extends Factory
{
    protected $model = DailyClosing::class;

    public function definition(): array
    {
        return [
            'closing_date' => Carbon::today(),
            'total_sales' => fake()->numberBetween(500000, 5000000),
            'total_expenses' => fake()->numberBetween(50000, 500000),
            'total_cogs' => fake()->numberBetween(300000, 3000000),
            'gross_profit' => fake()->numberBetween(100000, 2000000),
            'net_profit' => fake()->numberBetween(50000, 1500000),
            'sale_count' => fake()->numberBetween(5, 100),
            'expense_count' => fake()->numberBetween(1, 10),
            'payment_breakdown' => [],
            'expense_breakdown' => [],
            'status' => 'closed',
            'closed_by' => User::factory(),
            'closed_at' => Carbon::now(),
        ];
    }
}
