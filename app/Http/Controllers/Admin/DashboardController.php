<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Contract;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Salary;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'       => Employee::count(),
            'ativos'      => Employee::where('status', 'ativo')->count(),
            'demitidos'   => Employee::where('status', 'demitido')->count(),
            'departments' => Department::count(),
            'positions'   => Position::count(),
            'payroll'     => Employee::where('status', 'ativo')->sum('salary'),
        ];

        $byDepartment = Department::withCount(['employees' => fn ($q) => $q->where('status', 'ativo')])
            ->orderByDesc('employees_count')->get();

        $byPosition = Position::withCount(['employees' => fn ($q) => $q->where('status', 'ativo')])
            ->orderByDesc('employees_count')->get();

        $recentLogs = ActivityLog::with('user')->latest('created_at')->limit(8)->get();
        $recentTerminations = Employee::where('status', 'demitido')->with('termination')->latest('updated_at')->limit(5)->get();

        // Alertas
        $expiringContracts = Contract::with('employee')
            ->where('status', 'activo')
            ->whereNotNull('end_date')
            ->whereBetween('end_date', [now(), now()->addDays(30)])
            ->orderBy('end_date')
            ->get();

        $pendingPayments = Salary::with('employee')
            ->where('payment_status', 'pending')
            ->count();

        $birthdays = Employee::where('status', 'ativo')
            ->whereMonth('birth_date', now()->month)
            ->get()
            ->sortBy(fn($e) => $e->birth_date?->day);

        return view('admin.dashboard.index', compact(
            'stats', 'byDepartment', 'byPosition', 'recentLogs', 'recentTerminations',
            'expiringContracts', 'pendingPayments', 'birthdays'
        ));
    }
}
