@extends('layouts.admin') @section('title','Novo contrato')
@section('content')
<h4 class="mb-3">Novo Contrato</h4>
<form method="POST" action="{{ route('admin.contracts.store') }}" class="card p-4" enctype="multipart/form-data">@csrf
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Funcionario *</label>
            <select name="employee_id" required class="form-select">
                <option value="">--</option>
                @foreach($employees as $e)
                    <option value="{{ $e->id }}" @selected(old('employee_id', request('employee_id'))==$e->id)>{{ $e->full_name }} ({{ $e->employee_code }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4"><label class="form-label">Tipo *</label>
            <select name="type" required class="form-select">
                <option value="">--</option>
                @foreach(['efectivo'=>'Efectivo','prazo_determinado'=>'Prazo determinado','estagio'=>'Estagio','prestacao_servicos'=>'Prestacao de servicos'] as $k=>$v)
                    <option value="{{ $k }}" @selected(old('type')==$k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4"><label class="form-label">Status *</label>
            <select name="status" required class="form-select">
                <option value="">--</option>
                @foreach(['activo'=>'Activo','expirado'=>'Expirado','rescindido'=>'Rescindido'] as $k=>$v)
                    <option value="{{ $k }}" @selected(old('status')==$k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><label class="form-label">Inicio *</label><input type="date" name="start_date" required class="form-control" value="{{ old('start_date') }}"></div>
        <div class="col-md-3"><label class="form-label">Termino</label><input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}"></div>
        <div class="col-md-3"><label class="form-label">Cargo</label>
            <select name="position_id" class="form-select">
                <option value="">--</option>
                @foreach($positions as $p)
                    <option value="{{ $p->id }}" @selected(old('position_id')==$p->id)>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><label class="form-label">Salario (MT) *</label><input type="number" step="0.01" name="salary" required class="form-control" value="{{ old('salary',0) }}"></div>
        <div class="col-12"><label class="form-label">Funcoes</label>
            <div class="row g-2">
                @forelse($functions as $f)
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="function_ids[]" value="{{ $f->id }}" id="fn{{ $f->id }}"
                                @checked(old('function_ids') && in_array($f->id, old('function_ids')))>
                            <label class="form-check-label" for="fn{{ $f->id }}">{{ $f->name }}</label>
                        </div>
                    </div>
                @empty
                    <div class="col-12"><small class="text-muted">Nenhuma funcao cadastrada. <a href="{{ route('admin.functions.create') }}">Criar funcoes</a></small></div>
                @endforelse
            </div>
        </div>
        <div class="col-md-6"><label class="form-label">Ficheiro (PDF)</label><input type="file" name="file_path" accept=".pdf" class="form-control"></div>
        <div class="col-12"><label class="form-label">Observacoes</label><textarea name="notes" rows="3" class="form-control">{{ old('notes') }}</textarea></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">Salvar</button></div>
</form>@endsection
