<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabela principal: employees (funcionarios).
 * employee_code (FUNC-00001) é gerado por TRIGGER MySQL (ver database/triggers).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            // Codigo interno (FUNC-00001) gerado por TRIGGER
            $table->string('employee_code', 20)->unique()->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('position_id')->nullable()->constrained('positions')->nullOnDelete();

            $table->string('full_name');
            $table->string('photo')->nullable();
            $table->string('email')->unique();
            $table->string('phone', 30)->nullable();
            $table->string('document', 50)->nullable()->comment('BI / Documento');
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['M', 'F', 'O'])->nullable();
            $table->string('address')->nullable();
            $table->date('admission_date');
            $table->decimal('salary', 12, 2)->default(0);
            // ativo | demitido | suspenso | licenca
            $table->enum('status', ['ativo', 'demitido', 'suspenso', 'licenca'])->default('ativo');
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('admission_date');
        });

        // FK de manager_id em departments -> employees (agora que employees existe)
        Schema::table('departments', function (Blueprint $table) {
            $table->foreign('manager_id')->references('id')->on('employees')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->dropForeign(['manager_id']);
        });
        Schema::dropIfExists('employees');
    }
};
