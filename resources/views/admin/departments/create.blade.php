@extends('layouts.admin') @section('title','Novo departamento')
@section('content')
<h4 class="mb-3">Novo Departamento</h4>
<form method="POST" action="{{ route('admin.departments.store') }}" class="card p-4">@csrf
    <div class="row g-3">
        <div class="col-md-3"><label class="form-label">Codigo *</label><input name="code" required class="form-control" value="{{ old('code') }}"></div>
        <div class="col-md-9"><label class="form-label">Nome *</label><input name="name" required class="form-control" value="{{ old('name') }}"></div>
        <div class="col-md-4"><label class="form-label">Gestor</label>
            <select name="manager_id" class="form-select">
                <option value="">--</option>
                @foreach($managers as $e)<option value="{{ $e->id }}">{{ $e->full_name }}</option>@endforeach
            </select></div>
        <div class="col-12"><label class="form-label">Descricao</label><textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">Salvar</button></div>
</form>@endsection
