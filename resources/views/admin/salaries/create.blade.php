@extends('layouts.admin') @section('title','Lancar folha')
@section('content')
<h4 class="mb-3">Lancar Folha Salarial</h4>
<form method="POST" action="{{ route('admin.salaries.store') }}" class="card p-4">@csrf
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Funcionario *</label>
        <select name="employee_id" required class="form-select">
            <option value="">--</option>
            @foreach($employees as $e)<option value="{{ $e->id }}">{{ $e->employee_code }} · {{ $e->full_name }}</option>@endforeach
        </select></div>
    <div class="col-md-3"><label class="form-label">Mes ref. *</label><input type="month" name="reference_month" required class="form-control" value="{{ now()->format('Y-m') }}"></div>
    <div class="col-md-3"><label class="form-label">Base *</label><input type="number" step="0.01" name="base_salary" required class="form-control" value="0"></div>
    <div class="col-md-3"><label class="form-label">Subsidios</label><input type="number" step="0.01" name="allowances" class="form-control" value="0"></div>
    <div class="col-md-3"><label class="form-label">Bonus</label><input type="number" step="0.01" name="bonuses" class="form-control" value="0"></div>
    <div class="col-md-3"><label class="form-label">Descontos</label><input type="number" step="0.01" name="deductions" class="form-control" value="0"></div>
    <div class="col-12"><label class="form-label">Observacoes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
</div>
<div class="mt-3 d-flex gap-2 align-items-center">
    <button class="btn btn-primary">Salvar</button>
    <a class="btn btn-outline-primary" href="{{ route('admin.salaries.import.form') }}"><i class="ti ti-upload me-1"></i>Importar Excel</a>
    <small class="text-muted ms-2">Ou importe varias folhas via <a href="{{ route('admin.salaries.import.form') }}">Excel</a>.</small>
</div>
</form>@endsection
