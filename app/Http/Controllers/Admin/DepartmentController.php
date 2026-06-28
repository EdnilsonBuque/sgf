<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('employees')->orderBy('name')->paginate(20);
        return view('admin.departments.index', compact('departments'));
    }

    public function create() {
        return view('admin.departments.create', [
            'managers' => Employee::where('status','ativo')->orderBy('full_name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Department::create($this->rules($request));
        return redirect()->route('admin.departments.index')->with('success', 'Departamento criado.');
    }

    public function edit(Department $department) {
        return view('admin.departments.edit', [
            'department' => $department,
            'managers'   => Employee::where('status','ativo')->orderBy('full_name')->get(),
        ]);
    }

    public function update(Request $request, Department $department)
    {
        $department->update($this->rules($request, $department->id));
        return redirect()->route('admin.departments.index')->with('success', 'Atualizado.');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return back()->with('success', 'Removido.');
    }

    private function rules(Request $r, ?int $id = null): array
    {
        return $r->validate([
            'code'        => 'required|string|max:30|unique:departments,code,' . ($id ?? 'NULL'),
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'manager_id'  => 'nullable|exists:employees,id',
        ]);
    }
}
