@extends('layouts.admin') @section('title','Editar folha')
@section('content')
<h4 class="mb-3">Editar Folha Salarial</h4>
<form method="POST" action="{{ route('admin.salaries.update', $salary) }}" class="card p-4">@csrf @method('PUT')
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Funcionario *</label>
        <select name="employee_id" required class="form-select">
            <option value="">--</option>
            @foreach($employees as $e)<option value="{{ $e->id }}" @selected(old('employee_id',$salary->employee_id)==$e->id)>{{ $e->employee_code }} · {{ $e->full_name }}</option>@endforeach
        </select></div>
    <div class="col-md-3"><label class="form-label">Mes ref. *</label><input type="month" name="reference_month" required class="form-control" value="{{ old('reference_month', $salary->reference_month->format('Y-m')) }}"></div>
    <div class="col-md-3"><label class="form-label">Base *</label><input type="number" step="0.01" name="base_salary" required class="form-control" value="{{ old('base_salary', $salary->base_salary) }}"></div>
    <div class="col-md-3"><label class="form-label">Subsidios</label><input type="number" step="0.01" name="allowances" class="form-control" value="{{ old('allowances', $salary->allowances) }}"></div>
    <div class="col-md-3"><label class="form-label">Bonus</label><input type="number" step="0.01" name="bonuses" class="form-control" value="{{ old('bonuses', $salary->bonuses) }}"></div>
    <div class="col-md-3"><label class="form-label">Descontos</label><input type="number" step="0.01" name="deductions" class="form-control" value="{{ old('deductions', $salary->deductions) }}"></div>
    <div class="col-12"><label class="form-label">Observacoes</label><textarea name="notes" class="form-control" rows="2">{{ old('notes', $salary->notes) }}</textarea></div>
</div>
<div class="mt-3">
    <button class="btn btn-primary">Atualizar</button>
    <a class="btn btn-light" href="{{ route('admin.salaries.index') }}">Cancelar</a>
</div>
</form>@endsection
