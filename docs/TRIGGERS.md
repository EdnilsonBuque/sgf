# Guia dos Triggers MySQL

Os triggers ficam na migration `2025_01_01_000008_create_mysql_triggers.php`.

## 1. trg_employees_before_insert
Gera `employee_code` automaticamente: `FUNC-00001`, `FUNC-00002`...
Baseado em `MAX(SUBSTRING(employee_code,6))+1`.

## 2. trg_employees_after_insert
Loga em `activity_logs` a criacao do funcionario.

## 3. trg_employees_before_update
Detecta mudanca de `salary` e grava em `salary_histories`
(`old_salary`, `new_salary`, `changed_at`).

## 4. trg_employees_after_update
- Se `status` virou `demitido`: grava log e desativa o `users.is_active`.
- Se `deleted_at` virou not null: grava log de soft delete.

## 5. trg_salaries_before_insert / before_update
Calcula automaticamente `net_salary = base + allowances + bonuses - deductions`.

## Inspecionar
```sql
SHOW TRIGGERS;
SELECT * FROM activity_logs ORDER BY id DESC LIMIT 20;
SELECT * FROM salary_histories WHERE employee_id = 1;
```

## Recriar
`php artisan migrate:refresh` re-executa todos os triggers (drop + create).
