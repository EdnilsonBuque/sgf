<!DOCTYPE html><html><head><meta charset="utf-8"><title>Encerramento de acesso</title></head>
<body style="font-family:Arial,sans-serif;background:#f5f6fa;padding:30px;">
<div style="max-width:560px;margin:auto;background:#fff;border-radius:14px;padding:28px;box-shadow:0 4px 24px rgba(0,0,0,.06);">
    <h2 style="color:#dc2626;margin:0 0 8px;">Encerramento de acesso</h2>
    <p>Ola <strong>{{ $employee->full_name }}</strong>,</p>
    <p>Comunicamos que seu vinculo com a organizacao foi encerrado em
        <strong>{{ $termination->termination_date->format('d/m/Y') }}</strong>.</p>
    <p><strong>Motivo:</strong> {{ $termination->reason }}</p>
    @if($termination->observations)<p><strong>Observacoes:</strong> {{ $termination->observations }}</p>@endif
    <p>Seus acessos ao sistema foram bloqueados a partir desta data.</p>
    <hr><p style="font-size:12px;color:#777;">{{ config('app.name') }} · RH</p>
</div></body></html>
