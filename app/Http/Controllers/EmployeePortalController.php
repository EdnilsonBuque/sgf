<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Employee;
use App\Models\Salary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class EmployeePortalController extends Controller
{
    public function dashboard(Request $request)
    {
        $employee = $request->user()->employee->load([
            'department', 'position', 'termination',
            'salaries' => fn($q) => $q->latest('reference_month'),
            'salaryHistories' => fn($q) => $q->latest('changed_at'),
        ]);

        $salaryStats = [
            'total_salaries'    => $employee->salaries->count(),
            'total_allowances'  => $employee->salaries->sum('allowances'),
            'total_bonuses'     => $employee->salaries->sum('bonuses'),
            'total_deductions'  => $employee->salaries->sum('deductions'),
            'total_net'         => $employee->salaries->sum('net_salary'),
            'last_salary'       => $employee->salaries->first(),
        ];

        $chartData = [
            'months'   => $employee->salaries->sortBy('reference_month')->pluck('reference_month')->map(fn($d) => $d->format('m/Y')),
            'net'      => $employee->salaries->sortBy('reference_month')->pluck('net_salary'),
            'base'     => $employee->salaries->sortBy('reference_month')->pluck('base_salary'),
        ];

        return view('employee.dashboard', compact('employee', 'salaryStats', 'chartData'));
    }

    public function profile(Request $request)
    {
        $employee = $request->user()->employee;
        return view('employee.profile', compact('employee'));
    }

    public function contracts(Request $request)
    {
        $employee = $request->user()->employee;
        $contracts = $employee->contracts()->with('position', 'functions')->latest()->get();
        return view('employee.contracts', compact('employee', 'contracts'));
    }

    public function salaryPdf(Salary $salary, Request $request)
    {
        if ($salary->employee_id !== $request->user()->employee->id) {
            abort(403);
        }
        $salary->load('employee');
        $pdf = Pdf::loadView('employee.salary-pdf', compact('salary'));
        return $pdf->download("recibo-salario-{$salary->reference_month->format('Y-m')}.pdf");
    }

    public function updateProfile(Request $request)
    {
        $employee = $request->user()->employee;
        $data = $request->validate([
            'phone'   => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'photo'   => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('avatars', 'public');
        }
        $employee->update($data);
        return back()->with('success', 'Perfil atualizado.');
    }
}
