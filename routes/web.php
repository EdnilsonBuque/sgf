<?php

use App\Http\Controllers\Admin\ContractController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\FunctionController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SalaryController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SimulationController;
use App\Http\Controllers\Admin\TerminationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\EmployeePortalController;
use App\Http\Controllers\TerminatedNoticeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

// Password reset (public)
Route::get('/recuperar-senha', [AuthController::class, 'showForgotPassword'])->name('password.forgot');
Route::post('/recuperar-senha', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/redefinir-senha/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/redefinir-senha', [AuthController::class, 'resetPassword'])->name('password.update');

// AUTH (publico, com rate-limit)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Pagina "Termino de vinculo laboral" (publica, exibe info especifica de demitido)
Route::get('/termino-vinculo/{employee}', [TerminatedNoticeController::class, 'show'])
    ->withTrashed()->name('terminated.show');
Route::get('/termino-vinculo/{employee}/pdf', [TerminatedNoticeController::class, 'pdf'])
    ->withTrashed()->name('terminated.pdf');

// Area autenticada
Route::middleware(['auth', 'block.terminated', 'log.activity'])->group(function () {
    Route::get('/alterar-senha', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('/alterar-senha', [AuthController::class, 'changePassword']);

    // Portal funcionario
    Route::middleware('role:funcionario')->prefix('me')->name('employee.')->group(function () {
        Route::get('/', [EmployeePortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/perfil', [EmployeePortalController::class, 'profile'])->name('profile');
        Route::post('/perfil', [EmployeePortalController::class, 'updateProfile'])->name('profile.update');
        Route::get('/contratos', [EmployeePortalController::class, 'contracts'])->name('contracts');
        Route::get('/salarios/{salary}/recibo', [EmployeePortalController::class, 'salaryPdf'])->name('salary.pdf');
    });

    // Painel admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('employees', EmployeeController::class);
        Route::get('employees/{employee}/demitir', [TerminationController::class, 'create'])->name('employees.terminate.create');
        Route::post('employees/{employee}/demitir', [TerminationController::class, 'store'])->name('employees.terminate.store');
        Route::get('employees/{employee}/demissao-pdf', [TerminationController::class, 'pdf'])->name('employees.terminate.pdf');

        Route::resource('departments', DepartmentController::class)->except('show');
        Route::resource('positions', PositionController::class)->except('show');
        Route::resource('contracts', ContractController::class);
        Route::resource('functions', FunctionController::class)->except('show');
        // Salary custom routes MUST be before resource to avoid {salary} catching keywords
        Route::get('salaries/importar', [SalaryController::class, 'importForm'])->name('salaries.import.form');
        Route::post('salaries/importar', [SalaryController::class, 'import'])->name('salaries.import');
        Route::get('salaries/modelo', [SalaryController::class, 'template'])->name('salaries.template');
        Route::get('salaries/{salary}/pagar', [SalaryController::class, 'payForm'])->name('salaries.pay');
        Route::post('salaries/{salary}/pagar', [SalaryController::class, 'pay'])->name('salaries.pay.store');
        Route::resource('salaries', SalaryController::class);

        Route::get('logs', [LogController::class, 'index'])->name('logs.index');

        Route::get('simulations', [SimulationController::class, 'index'])->name('simulations.index');
        Route::post('simulations/salary', [SimulationController::class, 'salary'])->name('simulations.salary');
        Route::post('simulations/contract', [SimulationController::class, 'contract'])->name('simulations.contract');

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/employees/pdf', [ReportController::class, 'employeesPdf'])->name('reports.employees.pdf');
        Route::get('reports/employees/excel', [ReportController::class, 'employeesExcel'])->name('reports.employees.excel');
        Route::get('reports/salaries/pdf', [ReportController::class, 'salariesPdf'])->name('reports.salaries.pdf');
        Route::get('reports/terminations/pdf', [ReportController::class, 'terminationsPdf'])->name('reports.terminations.pdf');

        Route::get('logs/{log}', [LogController::class, 'show'])->name('logs.show');
        Route::get('logs/export/csv', [LogController::class, 'exportCsv'])->name('logs.export.csv');

        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::resource('users', UserController::class);
    });
});
