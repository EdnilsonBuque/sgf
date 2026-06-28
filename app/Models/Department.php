<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['code', 'name', 'description', 'manager_id'];

    public function employees() { return $this->hasMany(Employee::class); }
    public function manager()   { return $this->belongsTo(Employee::class, 'manager_id'); }
}
