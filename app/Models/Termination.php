<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Termination extends Model
{
    protected $fillable = ['employee_id', 'termination_date', 'reason', 'observations', 'responsible_id'];
    protected $casts = ['termination_date' => 'date'];

    public function employee()    { return $this->belongsTo(Employee::class); }
    public function responsible() { return $this->belongsTo(User::class, 'responsible_id'); }
}
