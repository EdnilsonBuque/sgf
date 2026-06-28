<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('type'); // efectivo, prazo_determinado, estagio, prestacao_servicos
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->foreignId('position_id')->nullable()->constrained('positions')->nullOnDelete();
            $table->decimal('salary', 12, 2)->default(0);
            $table->string('file_path')->nullable()->comment('PDF do contrato assinado');
            $table->enum('status', ['activo', 'expirado', 'rescindido'])->default('activo');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('start_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
