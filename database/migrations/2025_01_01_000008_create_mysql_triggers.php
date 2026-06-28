<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * TRIGGERS compatíveis com SQLite e MySQL.
 *
 * 1) trg_employees_before_insert:
 *    - Gera employee_code (FUNC-00001) sequencial baseado no maximo atual.
 *
 * 2) trg_employees_after_insert:
 *    - Registra log de criacao em activity_logs.
 *
 * 3) trg_employees_before_update:
 *    - Se salary mudou, grava em salary_histories.
 *    - Se status mudou para 'demitido', registra em activity_logs.
 *
 * 4) trg_employees_after_update:
 *    - Detecta deleted_at para soft delete.
 *
 * 5) trg_salaries_before_insert / before_update:
 *    - Calcula net_salary automaticamente: base + allowances + bonuses - deductions.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Detecta o driver do banco de dados
        $driver = DB::getDriverName();

        // Para SQLite, apenas calcula net_salary via trigger
        if ($driver === 'sqlite') {
            $this->createSQLiteTriggers();
        } else {
            // Para MySQL e outros, usa triggers mais completas
            $this->createMySQLTriggers();
        }
    }

    private function createSQLiteTriggers(): void
    {
        // Limpa triggers se existirem
        $names = [
            'trg_salaries_before_insert',
            'trg_salaries_before_update',
        ];
        foreach ($names as $n) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$n}");
        }

        // SQLite: Calculo automatico de net_salary no INSERT
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_salaries_before_insert
BEFORE INSERT ON salaries
FOR EACH ROW
BEGIN
    UPDATE salaries SET net_salary = 
        COALESCE(NEW.base_salary, 0) + COALESCE(NEW.allowances, 0) + COALESCE(NEW.bonuses, 0) - COALESCE(NEW.deductions, 0)
    WHERE id = NEW.id;
END
SQL);

        // SQLite: Calculo automatico de net_salary no UPDATE
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_salaries_before_update
BEFORE UPDATE ON salaries
FOR EACH ROW
BEGIN
    UPDATE salaries SET net_salary = 
        COALESCE(NEW.base_salary, 0) + COALESCE(NEW.allowances, 0) + COALESCE(NEW.bonuses, 0) - COALESCE(NEW.deductions, 0)
    WHERE id = NEW.id;
END
SQL);
    }

    private function createMySQLTriggers(): void
    {
        // Limpa triggers se existirem (re-run safe)
        $names = [
            'trg_employees_before_insert',
            'trg_employees_after_insert',
            'trg_employees_before_update',
            'trg_employees_after_update',
            'trg_salaries_before_insert',
            'trg_salaries_before_update',
        ];
        foreach ($names as $n) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$n}");
        }

        // 1) Gera codigo FUNC-XXXXX antes do INSERT
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_employees_before_insert
BEFORE INSERT ON employees
FOR EACH ROW
BEGIN
    DECLARE next_num INT;
    IF NEW.employee_code IS NULL OR NEW.employee_code = '' THEN
        SELECT IFNULL(MAX(CAST(SUBSTRING(employee_code, 6) AS UNSIGNED)), 0) + 1
          INTO next_num
          FROM employees;
        SET NEW.employee_code = CONCAT('FUNC-', LPAD(next_num, 5, '0'));
    END IF;
END
SQL);

        // 2) Log apos insert
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_employees_after_insert
AFTER INSERT ON employees
FOR EACH ROW
BEGIN
    INSERT INTO activity_logs (user_id, action, subject_type, subject_id, properties, created_at)
    VALUES (NULL, 'employee.created', 'App\\Models\\Employee', NEW.id,
            JSON_OBJECT('employee_code', NEW.employee_code, 'full_name', NEW.full_name),
            NOW());
END
SQL);

        // 3) Antes do update: detectar mudanca de salario
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_employees_before_update
BEFORE UPDATE ON employees
FOR EACH ROW
BEGIN
    IF NEW.salary <> OLD.salary THEN
        INSERT INTO salary_histories (employee_id, old_salary, new_salary, reason, changed_at)
        VALUES (OLD.id, OLD.salary, NEW.salary, 'Alteracao via sistema', NOW());
    END IF;
END
SQL);

        // 4) Apos update: detectar demissao (status -> demitido) e soft delete
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_employees_after_update
AFTER UPDATE ON employees
FOR EACH ROW
BEGIN
    IF NEW.status = 'demitido' AND OLD.status <> 'demitido' THEN
        INSERT INTO activity_logs (user_id, action, subject_type, subject_id, properties, created_at)
        VALUES (NULL, 'employee.terminated', 'App\\Models\\Employee', NEW.id,
                JSON_OBJECT('employee_code', NEW.employee_code), NOW());
        -- Bloqueia o usuario associado
        IF NEW.user_id IS NOT NULL THEN
            UPDATE users SET is_active = 0 WHERE id = NEW.user_id;
        END IF;
    END IF;
    IF NEW.deleted_at IS NOT NULL AND OLD.deleted_at IS NULL THEN
        INSERT INTO activity_logs (user_id, action, subject_type, subject_id, properties, created_at)
        VALUES (NULL, 'employee.soft_deleted', 'App\\Models\\Employee', NEW.id,
                JSON_OBJECT('employee_code', NEW.employee_code), NOW());
    END IF;
END
SQL);

        // 5) Calculo automatico de net_salary
        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_salaries_before_insert
BEFORE INSERT ON salaries
FOR EACH ROW
BEGIN
    SET NEW.net_salary = NEW.base_salary + NEW.allowances + NEW.bonuses - NEW.deductions;
END
SQL);

        DB::unprepared(<<<'SQL'
CREATE TRIGGER trg_salaries_before_update
BEFORE UPDATE ON salaries
FOR EACH ROW
BEGIN
    SET NEW.net_salary = NEW.base_salary + NEW.allowances + NEW.bonuses - NEW.deductions;
END
SQL);
    }


    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            $names = [
                'trg_salaries_before_insert',
                'trg_salaries_before_update',
            ];
        } else {
            $names = [
                'trg_employees_before_insert',
                'trg_employees_after_insert',
                'trg_employees_before_update',
                'trg_employees_after_update',
                'trg_salaries_before_insert',
                'trg_salaries_before_update',
            ];
        }

        foreach ($names as $n) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$n}");
        }
    }
};
