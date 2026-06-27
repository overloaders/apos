<?php

namespace Database\Factories;

use App\Models\Shift;
use App\Models\User;
use App\Models\CashRegister;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShiftFactory extends Factory
{
    protected $model = Shift::class;

    public function definition(): array
    {
        return [
            'code' => 'SFT-' . Carbon::now()->format('Ymd') . '-' . str_pad(fake()->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'user_id' => User::factory(),
            'cash_register_id' => CashRegister::factory(),
            'status' => 'open',
            'opened_at' => Carbon::now(),
        ];
    }
}
