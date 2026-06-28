@extends('layouts.employee') @section('title','Meu perfil')
@section('content')
<h4 class="mb-3">Meu Perfil</h4>
<form method="POST" action="{{ route('employee.profile.update') }}" enctype="multipart/form-data" class="card p-4">@csrf
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Telefone</label>
            <input name="phone" class="form-control" value="{{ old('phone',$employee->phone) }}"></div>
        <div class="col-md-6"><label class="form-label">Foto</label>
            <input type="file" name="photo" accept="image/*" class="form-control"></div>
        <div class="col-12"><label class="form-label">Endereco</label>
            <input name="address" class="form-control" value="{{ old('address',$employee->address) }}"></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">Salvar</button></div>
</form>
@endsection
