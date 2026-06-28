<!DOCTYPE html>
<html lang="pt-br"><head>
<meta charset="UTF-8"><title>Recuperar senha · {{ config('app.name') }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.7.0/dist/tabler-icons.min.css" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('css/sgf.css') }}" />
</head><body>
<div class="sgf-auth-wrap">
    <div class="sgf-auth-card">
        <div class="text-center mb-4">
            <div class="sgf-logo mx-auto mb-2" style="width:56px;height:56px;font-size:26px;"><i class="ti ti-key"></i></div>
            <h4 class="mb-1 brand">Recuperar Senha</h4>
            <p class="text-muted small mb-0">Digite seu email para receber o link</p>
        </div>
        @if (session('success'))
            <div class="alert alert-success small">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger small"><i class="ti ti-alert-circle me-1"></i>{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('password.email') }}">@csrf
            <div class="input-group mb-3">
                <span class="input-group-text bg-white"><i class="ti ti-mail"></i></span>
                <input type="email" name="email" required class="form-control" placeholder="seu@email.com" value="{{ old('email') }}">
            </div>
            <button class="btn btn-primary w-100 py-2 fw-semibold">Enviar link</button>
        </form>
        <p class="text-center mt-3 mb-0 small"><a href="{{ route('login') }}">Voltar ao login</a></p>
    </div>
</div>
</body></html>
