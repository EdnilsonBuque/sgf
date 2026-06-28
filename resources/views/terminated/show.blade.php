<!DOCTYPE html><html lang="pt-br"><head><meta charset="UTF-8">
<title>Termino de vinculo laboral · {{ config('app.name') }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.7.0/dist/tabler-icons.min.css" rel="stylesheet" />
<link rel="stylesheet" href="{{ asset('css/sgf.css') }}" />
</head><body>
<div class="sgf-terminated">
    <div class="card p-5 shadow-lg">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-danger text-white rounded-circle mb-3" style="width:72px;height:72px;font-size:34px;">
                <i class="ti ti-user-off"></i>
            </div>
            <h3 class="mb-1">Termino de vinculo laboral</h3>
            <p class="text-muted mb-0">Seu acesso ao sistema foi encerrado.</p>
        </div>

        <table class="table table-borderless small">
            <tr><th class="text-muted" style="width:35%">Nome</th><td>{{ $employee->full_name }}</td></tr>
            <tr><th class="text-muted">Codigo</th><td>{{ $employee->employee_code }}</td></tr>
            <tr><th class="text-muted">Departamento</th><td>{{ $employee->department?->name }}</td></tr>
            <tr><th class="text-muted">Cargo</th><td>{{ $employee->position?->name }}</td></tr>
            <tr><th class="text-muted">Data da demissao</th><td>{{ $employee->termination?->termination_date?->format('d/m/Y') }}</td></tr>
            <tr><th class="text-muted">Motivo</th><td>{{ $employee->termination?->reason }}</td></tr>
        </table>

        <div class="alert alert-light border small mt-2">
            Seu acesso ao sistema foi encerrado em virtude do termino do vinculo laboral com a organizacao.
            Caso tenha duvidas, entre em contato com o departamento de Recursos Humanos.
        </div>

        <div class="d-flex gap-2 justify-content-center">
            <a href="{{ route('terminated.pdf',$employee) }}" class="btn btn-primary"><i class="ti ti-file-download me-1"></i>Baixar relatorio (PDF)</a>
            <a href="{{ route('login') }}" class="btn btn-light">Voltar</a>
        </div>
    </div>
</div>
</body></html>
