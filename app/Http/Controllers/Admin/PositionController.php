<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        $positions = Position::withCount('employees')->orderBy('name')->paginate(20);
        return view('admin.positions.index', compact('positions'));
    }

    public function create() { return view('admin.positions.create'); }

    public function store(Request $request)
    {
        Position::create($this->rules($request));
        return redirect()->route('admin.positions.index')->with('success', 'Cargo criado.');
    }

    public function edit(Position $position) { return view('admin.positions.edit', compact('position')); }

    public function update(Request $request, Position $position)
    {
        $position->update($this->rules($request, $position->id));
        return redirect()->route('admin.positions.index')->with('success', 'Atualizado.');
    }

    public function destroy(Position $position)
    {
        $position->delete();
        return back()->with('success', 'Removido.');
    }

    private function rules(Request $r, ?int $id = null): array
    {
        return $r->validate([
            'code'        => 'required|string|max:30|unique:positions,code,' . ($id ?? 'NULL'),
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_salary' => 'required|numeric|min:0',
        ]);
    }
}
