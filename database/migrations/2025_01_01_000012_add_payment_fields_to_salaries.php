<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salaries', function (Blueprint $table) {
            $table->enum('payment_status', ['pending', 'paid', 'cancelled'])->default('pending')->after('net_salary');
            $table->string('payment_method', 50)->nullable()->after('payment_status');
            $table->string('payment_reference', 100)->nullable()->after('payment_method');
            $table->date('paid_at')->nullable()->after('payment_reference');
        });
    }

    public function down(): void
    {
        Schema::table('salaries', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'payment_method', 'payment_reference', 'paid_at']);
        });
    }
};
