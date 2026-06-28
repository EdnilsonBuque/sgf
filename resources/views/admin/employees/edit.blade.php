@extends('layouts.admin')
@section('title','Editar funcionario')
@section('content')
<h4 class="mb-3">Editar {{ $employee->full_name }}</h4>
<form method="POST" action="{{ route('admin.employees.update',$employee) }}" enctype="multipart/form-data" class="card p-4">
    @csrf @method('PUT')
    @include('admin.employees._form')
    <div class="mt-3"><button class="btn btn-primary">Atualizar</button></div>
</form>
@endsection
