<?php

namespace App\Imports;

use App\Models\Employee;
use App\Models\Salary;
use App\Services\ExcelReader;

class SalaryImport
{
    public string $referenceMonth;
    public int $imported = 0;
    public int $skipped = 0;

    protected array $employeeCache = [];

    public function __construct(?string $referenceMonth = null)
    {
        $this->referenceMonth = $referenceMonth ?? now()->format('Y-m');
    }

    public function import(string $filePath, ?string $originalName = null): void
    {
        $rows = ExcelReader::parse($filePath, $originalName);

        foreach ($rows as $row) {
            $code = trim($row['codigo_funcionario'] ?? $row['employee_code'] ?? '');
            if ($code === '') {
                $this->skipped++;
                continue;
            }

            if (!isset($this->employeeCache[$code])) {
                $this->employeeCache[$code] = Employee::where('employee_code', $code)->first();
            }

            $employee = $this->employeeCache[$code];
            if (!$employee) {
                $this->skipped++;
                continue;
            }

            $data = [
                'employee_id'     => $employee->id,
                'reference_month' => $this->referenceMonth . '-01',
                'base_salary'     => self::parseNumber($row['salario_base'] ?? $row['base_salary'] ?? 0),
                'allowances'      => self::parseNumber($row['subsidios'] ?? $row['allowances'] ?? 0),
                'bonuses'         => self::parseNumber($row['bonus'] ?? $row['bonuses'] ?? 0),
                'deductions'      => self::parseNumber($row['descontos'] ?? $row['deductions'] ?? 0),
                'notes'           => $row['observacoes'] ?? $row['notes'] ?? null,
            ];

            $salary = new Salary($data);
            $salary->save();
            $this->imported++;
        }
    }

    protected static function parseNumber($value): float
    {
        if (is_numeric($value)) return (float) $value;
        return (float) str_replace(['.', ','], ['', '.'], (string) $value);
    }
}
