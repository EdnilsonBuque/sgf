@extends('layouts.admin') @section('title','Editar funcao')
@section('content')
<h4 class="mb-3">Editar Funcao</h4>
<form method="POST" action="{{ route('admin.functions.update',$function) }}" class="card p-4">@csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nome *</label><input name="name" required class="form-control" value="{{ old('name',$function->name) }}"></div>
        <div class="col-12"><label class="form-label">Descricao</label><textarea name="description" class="form-control" rows="3">{{ old('description',$function->description) }}</textarea></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">Atualizar</button></div>
</form>@endsection
