@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.employee')
@section('title','Alterar senha')
@section('content')
<div class="row justify-content-center"><div class="col-md-6">
<div class="card p-4">
    <h5 class="mb-3"><i class="ti ti-key me-2"></i>Alterar Senha</h5>
    <p class="text-muted small">Por seguranca, defina uma nova senha pessoal.</p>
    <form method="POST">@csrf
        <div class="mb-3"><label class="form-label">Nova senha</label>
            <input type="password" name="password" class="form-control" required minlength="8"></div>
        <div class="mb-3"><label class="form-label">Confirmar senha</label>
            <input type="password" name="password_confirmation" class="form-control" required></div>
        <button class="btn btn-primary">Salvar nova senha</button>
    </form>
</div></div></div>
@endsection
