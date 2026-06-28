# Guia do Banco de Dados

## Engine / Charset
- InnoDB, utf8mb4_unicode_ci

## Tabelas

| Tabela            | Descricao                                           |
| ----------------- | --------------------------------------------------- |
| users             | Autenticacao Laravel + role + username gerado       |
| employees         | Funcionarios (FK user_id, department_id, position_id, soft delete) |
| departments       | Departamentos (soft delete)                         |
| positions         | Cargos (soft delete)                                |
| salaries          | Folha salarial mensal (net_salary via trigger)      |
| salary_histories  | Historico automatico de mudancas (trigger)          |
| terminations      | Demissoes                                           |
| activity_logs     | Auditoria geral                                     |
| sessions          | Sessoes do Laravel                                  |
| cache, jobs, etc. | Sistemas internos do Laravel                        |

## Relacionamentos chave
```
users 1 ─ 1 employees
employees N ─ 1 departments
employees N ─ 1 positions
employees 1 ─ N salaries
employees 1 ─ N salary_histories
employees 1 ─ 1 terminations
departments.manager_id ─ employees.id (opcional)
```

## Soft Delete
employees, departments, positions usam `deleted_at`. Para listar tudo: `Model::withTrashed()`.

## Reset
```bash
php artisan migrate:fresh --seed
```
