<!DOCTYPE html><html><head><meta charset="utf-8"><title>Bem-vindo</title></head>
<body style="font-family:Arial,sans-serif;background:#f5f6fa;padding:30px;">
<div style="max-width:560px;margin:auto;background:#fff;border-radius:14px;padding:28px;box-shadow:0 4px 24px rgba(0,0,0,.06);">
    <h2 style="color:#4f46e5;margin:0 0 8px;">Bem-vindo(a) ao {{ config('app.name') }}</h2>
    <p>Ola <strong>{{ $employee->full_name }}</strong>,</p>
    <p>Seu cadastro no sistema foi efetuado com sucesso. Use as credenciais abaixo para acessar o portal:</p>
    <div style="background:#eef2ff;border-radius:10px;padding:14px;margin:14px 0;">
        <p style="margin:4px 0;"><strong>Codigo:</strong> {{ $employee->employee_code }}</p>
        <p style="margin:4px 0;"><strong>Usuario:</strong> {{ $username }}</p>
        <p style="margin:4px 0;"><strong>Senha temporaria:</strong> <code>{{ $tempPassword }}</code></p>
    </div>
    <p>Por seguranca, voce sera solicitado a alterar a senha no primeiro acesso.</p>
    <p><a href="{{ $loginUrl }}" style="background:#4f46e5;color:#fff;text-decoration:none;padding:10px 18px;border-radius:8px;display:inline-block;">Acessar o sistema</a></p>
    <hr><p style="font-size:12px;color:#777;">{{ config('app.name') }} · Esta e uma mensagem automatica.</p>
</div></body></html>
