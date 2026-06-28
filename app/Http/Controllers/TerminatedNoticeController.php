<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;

/** Pagina exibida ao tentar logar apos demissao */
class TerminatedNoticeController extends Controller
{
    public function show(Employee $employee)
    {
        abort_unless($employee && $employee->isTerminated(), 404);
        $employee->load(['department','position','termination']);
        return view('terminated.show', compact('employee'));
    }

    public function pdf(Employee $employee)
    {
        abort_unless($employee && $employee->isTerminated(), 404);
        $employee->load(['department','position','termination.responsible']);
        $pdf = Pdf::loadView('admin.terminations.pdf', compact('employee'));
        return $pdf->download("termino-vinculo-{$employee->employee_code}.pdf");
    }
}
