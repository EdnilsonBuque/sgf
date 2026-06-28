<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Services\EmployeeService;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct(protected EmployeeService $service) {}

    public function index(Request $request)
    {
        $q = Employee::with(['department', 'position'])->latest('id');
        if ($s = $request->get('search')) {
            $q->where(fn($w) => $w->where('full_name', 'like', "%$s%")
                ->orWhere('employee_code', 'like', "%$s%")
                ->orWhere('email', 'like', "%$s%"));
        }
        if ($st = $request->get('status')) $q->where('status', $st);
        $employees = $q->paginate(15)->withQueryString();
        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.employees.create', [
            'departments' => Department::orderBy('name')->get(),
            'positions'   => Position::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('avatars', 'public');
        }
        $employee = $this->service->create($data);
        return redirect()->route('admin.employees.show', $employee)
            ->with('success', 'Funcionario cadastrado. Email de boas-vindas enviado.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['department', 'position', 'user', 'salaryHistories', 'termination', 'contracts']);
        return view('admin.employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        return view('admin.employees.edit', [
            'employee'    => $employee,
            'departments' => Department::orderBy('name')->get(),
            'positions'   => Position::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $this->validateData($request, $employee->id);
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('avatars', 'public');
        }
        $this->service->update($employee, $data);
        return redirect()->route('admin.employees.show', $employee)->with('success', 'Atualizado.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete(); // soft delete
        return redirect()->route('admin.employees.index')->with('success', 'Funcionario removido (soft delete).');
    }

    protected function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'full_name'      => 'required|string|max:255',
            'email'          => 'required|email|unique:employees,email,' . ($id ?? 'NULL'),
            'phone'          => 'nullable|string|max:30',
            'document'       => 'nullable|string|max:50',
            'birth_date'     => 'nullable|date',
            'gender'         => 'nullable|in:M,F,O',
            'address'        => 'nullable|string|max:255',
            'admission_date' => 'required|date',
            'department_id'  => 'nullable|exists:departments,id',
            'position_id'    => 'nullable|exists:positions,id',
            'salary'         => 'required|numeric|min:0',
            'status'         => 'nullable|in:ativo,demitido,suspenso,licenca',
            'notes'          => 'nullable|string',
            'photo'          => 'nullable|image|max:2048',
        ]);
    }
}
