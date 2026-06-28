<?php

namespace App\Services;

use App\Mail\EmployeeWelcomeMail;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * EmployeeService - centraliza regra de negocio:
 * - Criar funcionario + user + username sequencial (fun-NN)
 * - Gerar senha temporaria
 * - Enviar email de boas-vindas
 */
class EmployeeService
{
    public function create(array $data): Employee
    {
        return DB::transaction(function () use ($data) {
            // 1) Username sequencial: fun-01, fun-02...
            $nextUserNumber = (User::where('username', 'like', 'fun-%')->count()) + 1;
            $username = 'fun-' . str_pad((string) $nextUserNumber, 2, '0', STR_PAD_LEFT);

            $tempPassword = Str::random(10);

            $user = User::create([
                'name'                 => $data['full_name'],
                'username'             => $username,
                'email'                => $data['email'],
                'password'             => $tempPassword, // hashed cast
                'role'                 => 'funcionario',
                'must_change_password' => true,
                'is_active'            => true,
            ]);

            // 2) employee_code gerado em PHP (fallback para SQLite sem trigger)
            $nextCode = (Employee::withoutTrashed()->count()) + 1;
            $employee = Employee::create(array_merge($data, [
                'user_id'       => $user->id,
                'employee_code' => $data['employee_code'] ?? 'FUNC-' . str_pad((string) $nextCode, 5, '0'),
                'status'        => $data['status'] ?? 'ativo',
            ]));

            // 3) Email de boas-vindas via Mailpit
            try {
                Mail::to($user->email)->send(new EmployeeWelcomeMail($employee, $username, $tempPassword));
            } catch (\Throwable $e) {
                // nao quebra a transacao caso o SMTP esteja offline
                logger()->warning('Falha ao enviar email de boas-vindas', ['err' => $e->getMessage()]);
            }

            return $employee->fresh(['user', 'department', 'position']);
        });
    }

    public function update(Employee $employee, array $data): Employee
    {
        $employee->update($data);
        return $employee->refresh();
    }
}
