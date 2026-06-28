<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class SimulationController extends Controller
{
    public function index()
    {
        return view('admin.simulations.index', [
            'employees' => Employee::where('status', 'ativo')->orderBy('full_name')->get(),
            'positions' => Position::orderBy('name')->get(),
        ]);
    }

    public function salary(Request $request)
    {
        $data = $request->validate([
            'base_salary' => 'required|numeric|min:0',
            'allowances'  => 'nullable|numeric|min:0',
            'bonuses'     => 'nullable|numeric|min:0',
            'deductions'  => 'nullable|numeric|min:0',
        ]);

        $base = (float) $data['base_salary'];
        $allowances = (float) ($data['allowances'] ?? 0);
        $bonuses = (float) ($data['bonuses'] ?? 0);
        $deductions = (float) ($data['deductions'] ?? 0);

        $gross = $base + $allowances + $bonuses;
        $net = $gross - $deductions;
        $annualGross = $gross * 12;
        $annualNet = $net * 12;
        $monthlyCost = $gross * 1.08; // 8% encargos simulado
        $annualCost = $monthlyCost * 12;

        $result = compact(
            'base', 'allowances', 'bonuses', 'deductions',
            'gross', 'net', 'annualGross', 'annualNet',
            'monthlyCost', 'annualCost'
        );

        if ($request->ajax()) {
            return response()->json($result);
        }

        return back()->with('simulation', $result)->withInput();
    }

    public function contract(Request $request)
    {
        $data = $request->validate([
            'employee_id'  => 'nullable|exists:employees,id',
            'salary'       => 'required|numeric|min:0',
            'months'       => 'required|integer|min:1|max:120',
            'position_id'  => 'nullable|exists:positions,id',
        ]);

        $salary = (float) $data['salary'];
        $months = (int) $data['months'];

        $totalSalary = $salary * $months;
        $burdenRate = 0.08;
        $totalBurden = $totalSalary * $burdenRate;
        $totalCost = $totalSalary + $totalBurden;
        $monthlyCost = $salary * (1 + $burdenRate);

        $result = compact(
            'salary', 'months', 'totalSalary',
            'burdenRate', 'totalBurden', 'totalCost', 'monthlyCost'
        );

        if ($request->ajax()) {
            return response()->json($result);
        }

        return back()->with('contract_simulation', $result)->withInput();
    }
}
