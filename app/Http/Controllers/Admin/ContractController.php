<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Employee;
use App\Models\Functions;
use App\Models\Position;
use App\Services\AuditService;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index(Request $request)
    {
        $q = Contract::with(['employee', 'position'])->latest('start_date');
        if ($s = $request->get('search')) {
            $q->whereHas('employee', fn($w) => $w->where('full_name', 'like', "%$s%")
                ->orWhere('employee_code', 'like', "%$s%"));
        }
        if ($st = $request->get('status')) $q->where('status', $st);
        if ($tp = $request->get('type')) $q->where('type', $tp);
        $contracts = $q->paginate(15)->withQueryString();
        return view('admin.contracts.index', compact('contracts'));
    }

    public function create()
    {
        return view('admin.contracts.create', [
            'employees' => Employee::where('status', 'ativo')->orderBy('full_name')->get(),
            'positions' => Position::orderBy('name')->get(),
            'functions' => Functions::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->rules($request);
        $contract = Contract::create($data);
        if ($request->has('function_ids')) {
            $contract->functions()->sync($request->function_ids);
        }
        if ($request->hasFile('file_path')) {
            $contract->file_path = $request->file('file_path')->store('contracts', 'public');
            $contract->save();
        }
        AuditService::log('contrato:criado', $contract, ['employee_id' => $contract->employee_id]);
        return redirect()->route('admin.contracts.index')->with('success', 'Contrato cadastrado.');
    }

    public function show(Contract $contract)
    {
        $contract->load(['employee', 'position', 'functions']);
        return view('admin.contracts.show', compact('contract'));
    }

    public function edit(Contract $contract)
    {
        $contract->load('functions');
        return view('admin.contracts.edit', [
            'contract'  => $contract,
            'employees' => Employee::where('status', 'ativo')->orderBy('full_name')->get(),
            'positions' => Position::orderBy('name')->get(),
            'functions' => Functions::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Contract $contract)
    {
        $data = $this->rules($request, $contract->id);
        $contract->update($data);
        if ($request->has('function_ids')) {
            $contract->functions()->sync($request->function_ids);
        }
        if ($request->hasFile('file_path')) {
            $contract->file_path = $request->file('file_path')->store('contracts', 'public');
            $contract->save();
        }
        AuditService::log('contrato:atualizado', $contract, ['employee_id' => $contract->employee_id]);
        return redirect()->route('admin.contracts.index')->with('success', 'Contrato atualizado.');
    }

    public function destroy(Contract $contract)
    {
        $contract->delete();
        AuditService::log('contrato:removido', $contract);
        return back()->with('success', 'Contrato removido.');
    }

    private function rules(Request $r, ?int $id = null): array
    {
        return $r->validate([
            'employee_id'  => 'required|exists:employees,id',
            'type'         => 'required|in:efectivo,prazo_determinado,estagio,prestacao_servicos',
            'start_date'   => 'required|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'position_id'  => 'nullable|exists:positions,id',
            'salary'       => 'required|numeric|min:0',
            'status'       => 'required|in:activo,expirado,rescindido',
            'notes'        => 'nullable|string',
            'function_ids' => 'nullable|array',
            'function_ids.*' => 'exists:functions,id',
            'file_path'    => 'nullable|file|mimes:pdf|max:5120',
        ]);
    }
}
