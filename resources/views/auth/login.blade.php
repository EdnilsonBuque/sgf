<!DOCTYPE html>
<html lang="pt-br"><head>
<meta charset="UTF-8"><title>Entrar · {{ config('app.name') }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.7.0/dist/tabler-icons.min.css" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('css/sgf.css') }}" />
</head><body>
<div class="sgf-auth-wrap">
    <div class="sgf-auth-card">
        <div class="text-center mb-4">
            <div class="sgf-logo mx-auto mb-2" style="width:56px;height:56px;font-size:26px;"><i class="ti ti-building-skyscraper"></i></div>
            <h4 class="mb-1 brand">SGF</h4>
            <p class="text-muted small mb-0">Sistema de Gestao de Funcionarios</p>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger small"><i class="ti ti-alert-circle me-1"></i>{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">@csrf
            <label class="form-label small fw-semibold">Email ou usuario</label>
            <div class="input-group mb-3">
                <span class="input-group-text bg-white"><i class="ti ti-user"></i></span>
                <input name="login" value="{{ old('login') }}" required class="form-control" placeholder="admin@sgf.local ou fun-01">
            </div>
            <label class="form-label small fw-semibold">Senha</label>
            <div class="input-group mb-3">
                <span class="input-group-text bg-white"><i class="ti ti-lock"></i></span>
                <input type="password" name="password" required class="form-control" placeholder="********">
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="rem">
                <label class="form-check-label small" for="rem">Manter-me conectado</label>
            </div>
            <button class="btn btn-primary w-100 py-2 fw-semibold">Entrar <i class="ti ti-arrow-right ms-1"></i></button>
            <div class="text-center mt-2"><a class="small text-muted" href="{{ route('password.forgot') }}">Esqueceu a senha?</a></div>
        </form>
        <p class="text-center text-muted small mt-4 mb-0">© {{ date('Y') }} {{ config('app.name') }}</p>
    </div>
</div>
</body></html>
