<?php

namespace Database\Factories;

use App\Models\Sale;
use App\Models\User;
use App\Models\Shift;
use App\Models\CashRegister;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class SaleFactory extends Factory
{
    protected $model = Sale::class;

    public function definition(): array
    {
        $subtotal = fake()->numberBetween(5000, 500000);
        $tax = (int) ($subtotal * 0.11);
        $total = $subtotal + $tax;
        $cashRegister = CashRegister::factory()->create();
        $shift = Shift::factory()->create([
            'cash_register_id' => $cashRegister->id,
        ]);
        return [
            'code' => 'INV-' . Carbon::now()->format('Ymd') . '-' . str_pad(fake()->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'user_id' => User::factory(),
            'cash_register_id' => $cashRegister->id,
            'shift_id' => $shift->id,
            'subtotal' => $subtotal,
            'discount_amount' => 0,
            'tax_amount' => $tax,
            'total' => $total,
            'amount_paid' => $total,
            'change_amount' => 0,
            'payment_method' => fake()->randomElement(['cash', 'debit', 'transfer', 'e-wallet']),
            'status' => 'completed',
            'sale_date' => Carbon::today(),
        ];
    }
}
