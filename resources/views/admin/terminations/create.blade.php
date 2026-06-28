@extends('layouts.admin') @section('title','Demitir funcionario')
@section('content')
<h4 class="mb-3 text-danger"><i class="ti ti-user-off me-1"></i>Demitir {{ $employee->full_name }}</h4>
<div class="alert alert-warning"><strong>Atencao:</strong> esta acao bloqueia o acesso do funcionario imediatamente.</div>
<form method="POST" action="{{ route('admin.employees.terminate.store',$employee) }}" class="card p-4">@csrf
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Data da demissao *</label>
            <input type="date" required name="termination_date" class="form-control" value="{{ now()->toDateString() }}"></div>
        <div class="col-md-8"><label class="form-label">Motivo *</label>
            <input name="reason" required class="form-control" placeholder="Ex: Termino de contrato"></div>
        <div class="col-12"><label class="form-label">Observacoes</label>
            <textarea name="observations" rows="3" class="form-control"></textarea></div>
    </div>
    <div class="mt-3 d-flex gap-2">
        <button class="btn btn-danger"><i class="ti ti-user-off me-1"></i>Confirmar demissao</button>
        <a href="{{ route('admin.employees.show',$employee) }}" class="btn btn-light">Cancelar</a>
    </div>
</form>
@endsection
