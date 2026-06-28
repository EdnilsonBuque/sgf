@extends('layouts.admin')
@section('title','Novo funcionario')
@section('content')
<h4 class="mb-3"><i class="ti ti-user-plus me-1"></i>Novo Funcionario</h4>
<form method="POST" action="{{ route('admin.employees.store') }}" enctype="multipart/form-data" class="card p-4">@csrf
    @include('admin.employees._form')
    <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i>Salvar e enviar email</button>
        <a href="{{ route('admin.employees.index') }}" class="btn btn-light">Cancelar</a>
    </div>
</form>
@endsection
