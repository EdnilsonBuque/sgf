<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_id', 'type', 'start_date', 'end_date',
        'position_id', 'salary', 'file_path', 'status', 'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'salary' => 'decimal:2',
    ];

    public function employee() { return $this->belongsTo(Employee::class); }
    public function position() { return $this->belongsTo(Position::class); }
    public function functions() { return $this->belongsToMany(Functions::class, 'contract_function', 'contract_id', 'function_id'); }
}
