<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contract_function', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained('contracts')->cascadeOnDelete();
            $table->foreignId('function_id')->constrained('functions')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['contract_id', 'function_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contract_function');
    }
};
