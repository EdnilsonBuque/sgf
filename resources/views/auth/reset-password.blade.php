<!DOCTYPE html>
<html lang="pt-br"><head>
<meta charset="UTF-8"><title>Redefinir senha · {{ config('app.name') }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.7.0/dist/tabler-icons.min.css" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('css/sgf.css') }}" />
</head><body>
<div class="sgf-auth-wrap">
    <div class="sgf-auth-card">
        <div class="text-center mb-4">
            <div class="sgf-logo mx-auto mb-2" style="width:56px;height:56px;font-size:26px;"><i class="ti ti-lock"></i></div>
            <h4 class="mb-1 brand">Redefinir Senha</h4>
            <p class="text-muted small mb-0">Escolha uma nova senha</p>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger small"><i class="ti ti-alert-circle me-1"></i>{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('password.update') }}">@csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="input-group mb-3">
                <span class="input-group-text bg-white"><i class="ti ti-mail"></i></span>
                <input type="email" name="email" readonly class="form-control" value="{{ $email }}">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text bg-white"><i class="ti ti-lock"></i></span>
                <input type="password" name="password" required class="form-control" placeholder="Nova senha (min. 8 caracteres)" minlength="8">
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text bg-white"><i class="ti ti-lock-check"></i></span>
                <input type="password" name="password_confirmation" required class="form-control" placeholder="Confirmar senha">
            </div>
            <button class="btn btn-primary w-100 py-2 fw-semibold">Redefinir senha</button>
        </form>
    </div>
</div>
</body></html>
