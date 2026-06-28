<!DOCTYPE html><html><head><meta charset="utf-8"><title>Relatorio de Funcionarios</title>
<style>body{font-family:DejaVu Sans;font-size:11px;color:#222}h1{font-size:16px;color:#4f46e5;margin:0 0 4px}
table{width:100%;border-collapse:collapse;margin-top:10px}td,th{padding:6px 8px;border-bottom:1px solid #eee;text-align:left}
th{background:#f1f5f9}</style></head><body>
<h1>{{ config('app.name') }}</h1>
<div>Relatorio de Funcionarios {{ $status ? '· '.ucfirst($status) : '' }}</div>
<small>Gerado em {{ now()->format('d/m/Y H:i') }} · Total: {{ count($employees) }}</small>
<table><thead><tr><th>Codigo</th><th>Nome</th><th>Email</th><th>Departamento</th><th>Cargo</th><th>Salario</th><th>Status</th></tr></thead>
<tbody>@foreach($employees as $e)
<tr><td>{{ $e->employee_code }}</td><td>{{ $e->full_name }}</td><td>{{ $e->email }}</td>
<td>{{ $e->department?->name ?? '-' }}</td><td>{{ $e->position?->name ?? '-' }}</td>
<td>MT {{ number_format($e->salary,2,',','.') }}</td><td>{{ ucfirst($e->status) }}</td></tr>
@endforeach</tbody></table>
</body></html>
