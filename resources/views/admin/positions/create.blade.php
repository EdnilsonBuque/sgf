@extends('layouts.admin') @section('title','Novo cargo')
@section('content')
<h4 class="mb-3">Novo Cargo</h4>
<form method="POST" action="{{ route('admin.positions.store') }}" class="card p-4">@csrf
    <div class="row g-3">
        <div class="col-md-3"><label class="form-label">Codigo *</label><input name="code" required class="form-control" value="{{ old('code') }}"></div>
        <div class="col-md-6"><label class="form-label">Nome *</label><input name="name" required class="form-control" value="{{ old('name') }}"></div>
        <div class="col-md-3"><label class="form-label">Salario base *</label><input type="number" step="0.01" name="base_salary" required class="form-control" value="{{ old('base_salary',0) }}"></div>
        <div class="col-12"><label class="form-label">Descricao</label><textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">Salvar</button></div>
</form>@endsection
