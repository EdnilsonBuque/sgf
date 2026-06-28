<?php

namespace App\Services;

use App\Mail\EmployeeTerminationMail;
use App\Models\Employee;
use App\Models\Termination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/**
 * TerminationService - cuida do processo de demissao:
 * - Registra Termination
 * - Atualiza status do Employee para 'demitido' (TRIGGER MySQL bloqueia o user)
 * - Envia email
 */
class TerminationService
{
    public function terminate(Employee $employee, array $data): Termination
    {
        return DB::transaction(function () use ($employee, $data) {
            $termination = Termination::create([
                'employee_id'      => $employee->id,
                'termination_date' => $data['termination_date'],
                'reason'           => $data['reason'],
                'observations'     => $data['observations'] ?? null,
                'responsible_id'   => Auth::id(),
            ]);

            // O trigger MySQL fara o resto (log + desativar user)
            $employee->update(['status' => 'demitido']);

            try {
                if ($employee->email) {
                    Mail::to($employee->email)->send(new EmployeeTerminationMail($employee->fresh(), $termination));
                }
            } catch (\Throwable $e) {
                logger()->warning('Falha ao enviar email de demissao', ['err' => $e->getMessage()]);
            }

            return $termination;
        });
    }
}
