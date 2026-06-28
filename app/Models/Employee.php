<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Funcionario - tabela central do RH.
 */
class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_code', 'user_id', 'department_id', 'position_id',
        'full_name', 'photo', 'email', 'phone', 'document',
        'birth_date', 'gender', 'address', 'admission_date',
        'salary', 'status', 'notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'admission_date' => 'date',
        'salary' => 'decimal:2',
    ];

    public function user()             { return $this->belongsTo(User::class); }
    public function department()       { return $this->belongsTo(Department::class); }
    public function position()         { return $this->belongsTo(Position::class); }
    public function salaries()         { return $this->hasMany(Salary::class); }
    public function salaryHistories()  { return $this->hasMany(SalaryHistory::class); }
    public function termination()      { return $this->hasOne(Termination::class); }
    public function contracts()        { return $this->hasMany(Contract::class); }

    public function isTerminated(): bool
    {
        return $this->status === 'demitido';
    }
}
