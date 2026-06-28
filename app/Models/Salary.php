<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    protected $fillable = [
        'employee_id', 'reference_month', 'base_salary',
        'allowances', 'bonuses', 'deductions', 'net_salary', 'notes',
        'payment_status', 'payment_method', 'payment_reference', 'paid_at',
    ];

    protected $casts = [
        'reference_month' => 'date',
        'base_salary' => 'decimal:2',
        'allowances' => 'decimal:2',
        'bonuses' => 'decimal:2',
        'deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'paid_at' => 'date',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $salary) {
            $salary->net_salary = ($salary->base_salary ?? 0)
                + ($salary->allowances ?? 0)
                + ($salary->bonuses ?? 0)
                - ($salary->deductions ?? 0);
        });
    }

    public function employee() { return $this->belongsTo(Employee::class); }
    public function isPaid(): bool { return $this->payment_status === 'paid'; }
    public function isPending(): bool { return $this->payment_status === 'pending'; }
}
