<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Functions extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'functions';

    protected $fillable = ['name', 'description'];

    public function contracts() { return $this->belongsToMany(Contract::class, 'contract_function', 'function_id', 'contract_id'); }
}
