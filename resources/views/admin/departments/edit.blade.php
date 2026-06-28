@extends('layouts.admin') @section('title','Editar departamento')
@section('content')
<h4 class="mb-3">Editar Departamento</h4>
<form method="POST" action="{{ route('admin.departments.update',$department) }}" class="card p-4">@csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-3"><label class="form-label">Codigo *</label><input name="code" required class="form-control" value="{{ old('code',$department->code) }}"></div>
        <div class="col-md-9"><label class="form-label">Nome *</label><input name="name" required class="form-control" value="{{ old('name',$department->name) }}"></div>
        <div class="col-md-4"><label class="form-label">Gestor</label>
            <select name="manager_id" class="form-select">
                <option value="">--</option>
                @foreach($managers as $e)<option value="{{ $e->id }}" @selected(old('manager_id',$department->manager_id)==$e->id)>{{ $e->full_name }}</option>@endforeach
            </select></div>
        <div class="col-12"><label class="form-label">Descricao</label><textarea name="description" class="form-control" rows="3">{{ old('description',$department->description) }}</textarea></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">Atualizar</button></div>
</form>@endsection
