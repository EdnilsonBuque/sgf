<!DOCTYPE html><html><head><meta charset="utf-8"><title>Demissao - {{ $employee->employee_code }}</title>
<style>
  body{ font-family: DejaVu Sans, sans-serif; color:#222; font-size:12px; }
  h1{ font-size:18px; margin:0 0 4px; color:#4f46e5; }
  .header{ border-bottom:3px solid #4f46e5; padding-bottom:12px; margin-bottom:18px; }
  table{ width:100%; border-collapse:collapse; margin-top:12px; }
  td,th{ padding:8px 10px; border-bottom:1px solid #eee; text-align:left; }
  th{ background:#f8fafc; }
  .badge{ background:#fee2e2; color:#991b1b; padding:3px 8px; border-radius:6px; font-weight:bold; }
  .footer{ margin-top:40px; font-size:10px; color:#666; text-align:center; }
</style></head><body>
<div class="header"><h1>{{ config('app.name') }}</h1>
<div>Termo de Encerramento de Vinculo Laboral</div></div>

<p><strong>Empregado:</strong> {{ $employee->full_name }}<br>
<strong>Codigo:</strong> {{ $employee->employee_code }}<br>
<strong>Departamento:</strong> {{ $employee->department?->name }}<br>
<strong>Cargo:</strong> {{ $employee->position?->name }}<br>
<strong>Admissao:</strong> {{ $employee->admission_date?->format('d/m/Y') }}</p>

<table>
    <tr><th>Data da demissao</th><td>{{ $employee->termination->termination_date->format('d/m/Y') }}</td></tr>
    <tr><th>Motivo</th><td>{{ $employee->termination->reason }}</td></tr>
    <tr><th>Responsavel</th><td>{{ $employee->termination->responsible?->name ?? 'Sistema' }}</td></tr>
    <tr><th>Status</th><td><span class="badge">DEMITIDO</span></td></tr>
    <tr><th>Observacoes</th><td>{{ $employee->termination->observations ?? '-' }}</td></tr>
</table>

<p style="margin-top:30px;">Declaramos para os devidos fins que o(a) colaborador(a) acima identificado(a) teve seu vinculo
laboral com a organizacao encerrado na data informada, com o consequente bloqueio dos acessos aos sistemas internos.</p>

<div class="footer">Documento gerado eletronicamente em {{ now()->format('d/m/Y H:i') }} por {{ config('app.name') }}.</div>
</body></html>
