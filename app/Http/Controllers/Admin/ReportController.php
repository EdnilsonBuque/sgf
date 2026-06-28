<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Salary;
use App\Models\Termination;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index() { return view('admin.reports.index'); }

    public function employeesPdf(Request $request)
    {
        $status = $request->get('status');
        $q = Employee::with(['department','position']);
        if ($status) $q->where('status', $status);
        $employees = $q->orderBy('full_name')->get();
        $pdf = Pdf::loadView('admin.reports.employees-pdf', compact('employees', 'status'));
        return $pdf->download('relatorio-funcionarios.pdf');
    }

    public function employeesExcel(Request $request)
    {
        $rows = $this->employeeRows($request);
        $csv = "Codigo,Nome,Email,Departamento,Cargo,Salario,Status,Admissao\n";
        foreach ($rows as $r) $csv .= implode(',', $r) . "\n";
        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="funcionarios.csv"',
        ]);
    }

    public function salariesPdf()
    {
        $salaries = Salary::with('employee.department')->latest('reference_month')->get();
        $pdf = Pdf::loadView('admin.reports.salaries-pdf', compact('salaries'));
        return $pdf->download('relatorio-salarios.pdf');
    }

    public function terminationsPdf(Request $request)
    {
        $q = Termination::with('employee');
        if ($motivo = $request->get('reason')) $q->where('reason', 'like', "%$motivo%");
        $terminations = $q->latest('termination_date')->get();
        $pdf = Pdf::loadView('admin.reports.terminations-pdf', compact('terminations'));
        return $pdf->download('relatorio-rescisoes.pdf');
    }

    private function employeeRows(Request $request): array
    {
        $status = $request->get('status');
        $q = Employee::with(['department','position']);
        if ($status) $q->where('status', $status);
        return $q->get()->map(fn($e) => [
            $e->employee_code, $e->full_name, $e->email,
            $e->department?->name, $e->position?->name,
            number_format($e->salary, 2, ',', '.'),
            $e->status, optional($e->admission_date)->format('d/m/Y'),
        ])->toArray();
    }
}
