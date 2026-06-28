<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\SalaryImport;
use App\Models\Employee;
use App\Models\Salary;
use App\Services\AuditService;
use App\Services\ExcelReader;
use App\Services\ExcelWriter;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index()
    {
        $salaries = Salary::with('employee')->latest('reference_month')->paginate(20);
        return view('admin.salaries.index', compact('salaries'));
    }

    public function create() {
        return view('admin.salaries.create', [
            'employees' => Employee::where('status','ativo')->orderBy('full_name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id'     => 'required|exists:employees,id',
            'reference_month' => 'required|date',
            'base_salary'     => 'required|numeric|min:0',
            'allowances'      => 'nullable|numeric|min:0',
            'bonuses'         => 'nullable|numeric|min:0',
            'deductions'      => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string',
        ]);
        $data['net_salary'] = $data['base_salary'] + ($data['allowances'] ?? 0)
                            + ($data['bonuses'] ?? 0) - ($data['deductions'] ?? 0);
        Salary::create($data);
        return redirect()->route('admin.salaries.index')->with('success', 'Folha registrada.');
    }

    public function show(Salary $salary)
    {
        $salary->load('employee.department', 'employee.position');
        return view('admin.salaries.show', compact('salary'));
    }

    public function edit(Salary $salary)
    {
        $employees = Employee::where('status', 'ativo')->orderBy('full_name')->get();
        return view('admin.salaries.edit', compact('salary', 'employees'));
    }

    public function update(Request $request, Salary $salary)
    {
        $data = $request->validate([
            'employee_id'     => 'required|exists:employees,id',
            'reference_month' => 'required|date',
            'base_salary'     => 'required|numeric|min:0',
            'allowances'      => 'nullable|numeric|min:0',
            'bonuses'         => 'nullable|numeric|min:0',
            'deductions'      => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string',
        ]);
        $data['net_salary'] = $data['base_salary'] + ($data['allowances'] ?? 0)
                            + ($data['bonuses'] ?? 0) - ($data['deductions'] ?? 0);
        $salary->update($data);
        return redirect()->route('admin.salaries.index')->with('success', 'Folha atualizada.');
    }

    public function importForm()
    {
        return view('admin.salaries.import', [
            'employees' => Employee::where('status','ativo')->orderBy('full_name')->get(),
        ]);
    }

    public function import(Request $request)
    {
        $data = $request->validate([
            'file'             => 'required|file|mimes:xlsx,xls,csv,txt',
            'reference_month'  => 'required|date_format:Y-m',
        ]);

        $import = new SalaryImport($data['reference_month']);
        $import->import(
            $request->file('file')->getPathname(),
            $request->file('file')->getClientOriginalName()
        );

        AuditService::log('salarios:importados', null, [
            'imported' => $import->imported,
            'skipped'  => $import->skipped,
            'month'    => $data['reference_month'],
        ]);

        $msg = sprintf('Importacao concluida: %d registos importados', $import->imported);
        if ($import->skipped > 0) {
            $msg .= sprintf(', %d ignorados (funcionario nao encontrado)', $import->skipped);
        }

        return redirect()->route('admin.salaries.index')->with('success', $msg);
    }

    public function template()
    {
        $employees = Employee::where('status', 'ativo')
            ->orderBy('employee_code')
            ->take(10)
            ->get(['employee_code', 'salary']);

        $writer = new ExcelWriter;
        $writer->setSheetTitle('Folha Salarial');

        $columns = [
            ['label' => 'codigo_funcionario'],
            ['label' => 'salario_base'],
            ['label' => 'subsidios'],
            ['label' => 'bonus'],
            ['label' => 'descontos'],
            ['label' => 'valor_liquido (calculado)'],
            ['label' => 'observacoes'],
        ];
        $writer->setColumns($columns);

        $dataRows = $employees->map(fn($e) => [
            $e->employee_code,
            (float) $e->salary,
            0,
            0,
            0,
            '',
            '',
        ])->toArray();

        if (empty($dataRows)) {
            $dataRows = [
                ['FUNC-00001', 45000.00, 5000.00, 2000.00, 3500.00, '', 'Salario normal'],
                ['FUNC-00002', 35000.00, 4000.00, 1000.00, 2500.00, '', ''],
            ];
        }

        // Add formulas for net salary (col F = B + C + D - E)
        foreach ($dataRows as $i => &$row) {
            $rowNum = $i + 2;
            $writer->addFormula($rowNum, 5, "B{$rowNum}+C{$rowNum}+D{$rowNum}-E{$rowNum}");
        }
        unset($row);

        $writer->addRows($dataRows);

        $tempPath = tempnam(sys_get_temp_dir(), 'sgf_template_') . '.xlsx';
        $writer->build($tempPath);

        return response()
            ->download($tempPath, 'modelo-folha-salarios.xlsx')
            ->deleteFileAfterSend(true);
    }

    public function payForm(Salary $salary)
    {
        return view('admin.salaries.pay', compact('salary'));
    }

    public function pay(Request $request, Salary $salary)
    {
        $data = $request->validate([
            'payment_method'    => 'required|in:transferencia,multicaixa,numerario,mpesa,emola,outro',
            'payment_reference' => 'nullable|string|max:100',
            'paid_at'           => 'required|date',
        ]);

        $salary->update([
            'payment_status'    => 'paid',
            'payment_method'    => $data['payment_method'],
            'payment_reference' => $data['payment_reference'],
            'paid_at'           => $data['paid_at'],
        ]);

        AuditService::log('salario:pago', $salary, [
            'employee_id' => $salary->employee_id,
            'method' => $data['payment_method'],
        ]);

        return redirect()->route('admin.salaries.index')
            ->with('success', 'Pagamento registado para ' . $salary->employee->full_name);
    }

    public function destroy(Salary $salary)
    {
        $salary->delete();
        return back()->with('success', 'Removido.');
    }
}
