<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyClosing extends Model
{
    use HasFactory;

    protected $fillable = [
        'closing_date',
        'total_sales',
        'total_expenses',
        'total_cogs',
        'gross_profit',
        'net_profit',
        'sale_count',
        'expense_count',
        'payment_breakdown',
        'expense_breakdown',
        'status',
        'closed_by',
        'closed_at',
        'reopened_at',
        'reopened_by',
        'reopen_reason',
        'notes',
    ];

    protected $casts = [
        'closing_date' => 'date',
        'total_sales' => 'decimal:2',
        'total_expenses' => 'decimal:2',
        'total_cogs' => 'decimal:2',
        'gross_profit' => 'decimal:2',
        'net_profit' => 'decimal:2',
        'sale_count' => 'integer',
        'expense_count' => 'integer',
        'payment_breakdown' => 'json',
        'expense_breakdown' => 'json',
        'closed_at' => 'datetime',
        'reopened_at' => 'datetime',
    ];

    public function closer()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function reopenedBy()
    {
        return $this->belongsTo(User::class, 'reopened_by');
    }

    public function isClosed(): bool
    {
        return $this->status === 'closed';
    }

    public function isReopened(): bool
    {
        return $this->status === 'reopened';
    }

    public static function isDateClosed(string $date): bool
    {
        return static::whereDate('closing_date', $date)
            ->where('status', 'closed')
            ->exists();
    }
}
