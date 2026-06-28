@extends('layouts.admin') @section('title','Editar cargo')
@section('content')
<h4 class="mb-3">Editar Cargo</h4>
<form method="POST" action="{{ route('admin.positions.update',$position) }}" class="card p-4">@csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-3"><label class="form-label">Codigo *</label><input name="code" required class="form-control" value="{{ old('code',$position->code) }}"></div>
        <div class="col-md-6"><label class="form-label">Nome *</label><input name="name" required class="form-control" value="{{ old('name',$position->name) }}"></div>
        <div class="col-md-3"><label class="form-label">Salario base *</label><input type="number" step="0.01" name="base_salary" required class="form-control" value="{{ old('base_salary',$position->base_salary) }}"></div>
        <div class="col-12"><label class="form-label">Descricao</label><textarea name="description" class="form-control" rows="3">{{ old('description',$position->description) }}</textarea></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">Atualizar</button></div>
</form>@endsection
