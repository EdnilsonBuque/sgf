<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Departamentos do RH */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique()->comment('Codigo curto, ex: TI, RH');
            $table->string('name');
            $table->text('description')->nullable();
            // Responsavel (employee_id) - FK adicionada depois para evitar dependencia circular
            $table->unsignedBigInteger('manager_id')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
