@extends('layouts.admin') @section('title','Novo utilizador')
@section('content')
<h4 class="mb-3">Novo Utilizador</h4>
<form method="POST" action="{{ route('admin.users.store') }}" class="card p-4">@csrf
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nome *</label><input name="name" required class="form-control" value="{{ old('name') }}"></div>
        <div class="col-md-3"><label class="form-label">Username *</label><input name="username" required class="form-control" value="{{ old('username') }}"></div>
        <div class="col-md-3"><label class="form-label">Email *</label><input type="email" name="email" required class="form-control" value="{{ old('email') }}"></div>
        <div class="col-md-3"><label class="form-label">Senha *</label><input type="password" name="password" required class="form-control"></div>
        <div class="col-md-3"><label class="form-label">Role *</label>
            <select name="role" class="form-select">
                <option value="funcionario">Funcionario</option>
                <option value="admin">Admin</option>
            </select></div>
        <div class="col-md-3"><label class="form-label">Ativo</label>
            <select name="is_active" class="form-select">
                <option value="1">Sim</option>
                <option value="0">Nao</option>
            </select></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">Salvar</button></div>
</form>@endsection
