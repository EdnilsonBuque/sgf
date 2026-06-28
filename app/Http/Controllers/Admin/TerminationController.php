<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Services\TerminationService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class TerminationController extends Controller
{
    public function __construct(protected TerminationService $service) {}

    public function create(Employee $employee)
    {
        abort_if($employee->isTerminated(), 422, 'Funcionario ja demitido.');
        return view('admin.terminations.create', compact('employee'));
    }

    public function store(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'termination_date' => 'required|date',
            'reason'           => 'required|string|max:255',
            'observations'     => 'nullable|string',
        ]);
        $this->service->terminate($employee, $data);
        return redirect()->route('admin.employees.show', $employee)
            ->with('success', 'Funcionario demitido. Acesso bloqueado.');
    }

    /** PDF da demissao (acessivel por admin ou pelo proprio demitido) */
    public function pdf(Employee $employee)
    {
        abort_unless($employee->isTerminated(), 404);
        $employee->load(['department', 'position', 'termination.responsible']);
        $pdf = Pdf::loadView('admin.terminations.pdf', compact('employee'));
        return $pdf->download("demissao-{$employee->employee_code}.pdf");
    }
}
