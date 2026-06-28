<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Salary;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('pt_BR');

        $departmentIds = Department::pluck('id', 'code')->toArray();
        $positionIds = Position::pluck('id', 'code')->toArray();

        if (empty($departmentIds) || empty($positionIds)) {
            $this->command->warn('Execute primeiro o DatabaseSeeder (departamentos e cargos).');
            return;
        }

        $employeesData = [
            // TI
            ['Ana Silva',      'ana.silva@sgf.local',     'TI',  'PROG', 320000, 'F', '1990-03-15'],
            ['Carlos Pereira', 'carlos.pereira@sgf.local','TI',  'PROG', 280000, 'M', '1992-07-22'],
            ['Marta Lopes',    'marta.lopes@sgf.local',   'TI',  'TEC',  200000, 'F', '1995-11-02'],
            ['Joao Costa',     'joao.costa@sgf.local',    'TI',  'TEC',  190000, 'M', '1998-01-10'],
            // RH
            ['Sofia Mendes',   'sofia.mendes@sgf.local',  'RH',  'RH',   220000, 'F', '1991-05-30'],
            ['Pedro Santos',   'pedro.santos@sgf.local',  'RH',  'RH',   210000, 'M', '1993-09-18'],
            // Financeiro
            ['Lucia Ferreira', 'lucia.ferreira@sgf.local','FIN', 'CONT', 250000, 'F', '1988-12-05'],
            ['Rui Almeida',    'rui.almeida@sgf.local',   'FIN', 'CONT', 230000, 'M', '1994-04-14'],
            ['Tania Gomes',    'tania.gomes@sgf.local',   'FIN', 'CONT', 220000, 'F', '1996-08-25'],
            // Marketing
            ['Bruno Martins',  'bruno.martins@sgf.local', 'MKT', 'TEC',  180000, 'M', '1997-06-12'],
            // Administracao
            ['Helena Dias',    'helena.dias@sgf.local',   'ADM', 'DIR',  550000, 'F', '1985-02-20'],
            ['Jorge Andrade',  'jorge.andrade@sgf.local', 'ADM', 'DIR',  520000, 'M', '1987-10-08'],
        ];

        $count = User::where('username', 'like', 'fun-%')->count();
        $userNumber = $count + 1;
        $employeeCount = Employee::withoutTrashed()->count();

        DB::beginTransaction();
        try {
            foreach ($employeesData as [$name, $email, $deptCode, $posCode, $salary, $gender, $birthDate]) {
                if (User::where('email', $email)->exists()) {
                    continue;
                }

                $username = 'fun-' . str_pad((string) $userNumber, 2, '0', STR_PAD_LEFT);
                $userNumber++;

                $user = User::create([
                    'name'                 => $name,
                    'username'             => $username,
                    'email'                => $email,
                    'password'             => '12345678',
                    'role'                 => 'funcionario',
                    'must_change_password' => true,
                    'is_active'            => true,
                ]);

                $employeeCount++;
                $code = 'FUNC-' . str_pad((string) $employeeCount, 5, '0');

                Employee::create([
                    'user_id'        => $user->id,
                    'department_id'  => $departmentIds[$deptCode],
                    'position_id'    => $positionIds[$posCode],
                    'employee_code'  => $code,
                    'full_name'      => $name,
                    'email'          => $email,
                    'phone'          => '+244 900 000 000',
                    'document'       => (string) $faker->unique()->numerify('###########LA###'),
                    'birth_date'     => $birthDate,
                    'gender'         => $gender,
                    'address'        => $faker->address,
                    'admission_date' => $faker->dateTimeBetween('-5 years', '-1 month')->format('Y-m-d'),
                    'salary'         => $salary,
                    'status'         => 'ativo',
                    'notes'          => null,
                ]);
            }

            $this->createSalaries();
            $this->createContracts();

            DB::commit();
            $this->command->info('Funcionarios criados com sucesso!');
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    private function createSalaries(): void
    {
        $employees = Employee::where('status', 'ativo')->get();
        $start = now()->subMonths(6);

        for ($i = 0; $i < 6; $i++) {
            $month = $start->copy()->addMonths($i);
            foreach ($employees as $employee) {
                $allowances = round($employee->salary * 0.1, 2);
                $deductions = round($employee->salary * 0.05, 2);

                Salary::create([
                    'employee_id'     => $employee->id,
                    'reference_month' => $month->format('Y-m') . '-01',
                    'base_salary'     => $employee->salary,
                    'allowances'      => $allowances,
                    'bonuses'         => 0,
                    'deductions'      => $deductions,
                    'net_salary'      => $employee->salary + $allowances - $deductions,
                    'payment_status'  => $i < 5 ? 'paid' : 'pending',
                    'payment_method'  => $i < 5 ? 'transferencia' : null,
                    'payment_reference' => $i < 5 ? 'REF-' . str_pad((string) $employee->id, 5, '0') . '-' . $month->format('Ym') : null,
                    'paid_at'         => $i < 5 ? $month->copy()->addDays(5) : null,
                    'notes'           => null,
                ]);
            }
        }
    }

    private function createContracts(): void
    {
        $employees = Employee::where('status', 'ativo')->get();
        $positionIds = Position::pluck('id', 'code')->toArray();

        foreach ($employees as $employee) {
            $startDate = $employee->admission_date ?? now()->subYear();

            Contract::create([
                'employee_id' => $employee->id,
                'type'        => 'efectivo',
                'start_date'  => $startDate,
                'end_date'    => null,
                'position_id' => $employee->position_id,
                'salary'      => $employee->salary,
                'status'      => 'activo',
                'notes'       => 'Contrato efectivo',
            ]);
        }
    }
}
