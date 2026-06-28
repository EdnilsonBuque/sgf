<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryHistory extends Model
{
    public $timestamps = false;
    protected $fillable = ['employee_id', 'old_salary', 'new_salary', 'changed_by', 'reason', 'changed_at'];
    protected $casts = ['changed_at' => 'datetime'];

    public function employee() { return $this->belongsTo(Employee::class); }
}
