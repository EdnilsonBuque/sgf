<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Functions;
use App\Services\AuditService;
use Illuminate\Http\Request;

class FunctionController extends Controller
{
    public function index()
    {
        $functions = Functions::withCount('contracts')->orderBy('name')->paginate(20);
        return view('admin.functions.index', compact('functions'));
    }

    public function create() { return view('admin.functions.create'); }

    public function store(Request $request)
    {
        $data = $this->rules($request);
        $function = Functions::create($data);
        AuditService::log('funcao:criada', $function);
        return redirect()->route('admin.functions.index')->with('success', 'Funcao criada.');
    }

    public function edit(Functions $function) { return view('admin.functions.edit', compact('function')); }

    public function update(Request $request, Functions $function)
    {
        $function->update($this->rules($request, $function->id));
        AuditService::log('funcao:atualizada', $function);
        return redirect()->route('admin.functions.index')->with('success', 'Atualizada.');
    }

    public function destroy(Functions $function)
    {
        $function->delete();
        AuditService::log('funcao:removida', $function);
        return back()->with('success', 'Removida.');
    }

    private function rules(Request $r, ?int $id = null): array
    {
        return $r->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
    }
}
