@extends('layouts.admin') @section('title','Editar utilizador')
@section('content')
<h4 class="mb-3">Editar Utilizador</h4>
<form method="POST" action="{{ route('admin.users.update', $user) }}" class="card p-4">@csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nome *</label><input name="name" required class="form-control" value="{{ old('name', $user->name) }}"></div>
        <div class="col-md-3"><label class="form-label">Username *</label><input name="username" required class="form-control" value="{{ old('username', $user->username) }}"></div>
        <div class="col-md-3"><label class="form-label">Email *</label><input type="email" name="email" required class="form-control" value="{{ old('email', $user->email) }}"></div>
        <div class="col-md-3"><label class="form-label">Nova senha (opcional)</label><input type="password" name="password" class="form-control" placeholder="Deixe vazio para manter"></div>
        <div class="col-md-3"><label class="form-label">Role *</label>
            <select name="role" class="form-select">
                <option value="funcionario" @selected($user->role==='funcionario')>Funcionario</option>
                <option value="admin" @selected($user->role==='admin')>Admin</option>
            </select></div>
        <div class="col-md-3"><label class="form-label">Ativo</label>
            <select name="is_active" class="form-select">
                <option value="1" @selected($user->is_active)>Sim</option>
                <option value="0" @selected(!$user->is_active)>Nao</option>
            </select></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">Atualizar</button></div>
</form>@endsection
