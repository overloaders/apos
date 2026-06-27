<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseFactory extends Factory
{
    protected $model = Expense::class;

    public function definition(): array
    {
        return [
            'code' => 'EXP-' . Carbon::today()->format('Ymd') . '-' . str_pad(fake()->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'expense_category_id' => ExpenseCategory::factory(),
            'amount' => fake()->numberBetween(10000, 500000),
            'expense_date' => Carbon::today(),
            'description' => fake()->sentence(),
            'status' => 'pending',
            'user_id' => User::factory(),
        ];
    }
}
