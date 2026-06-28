<!DOCTYPE html>
<html><head><meta charset="utf-8"><style>
body{font-family: sans-serif; font-size: 12px;}
table{width:100%; border-collapse: collapse; margin-top:10px;}
th,td{border:1px solid #ccc; padding:4px 6px; text-align:left;}
th{background:#eee;}
</style></head><body>
<h4>Relatorio de Rescisoes</h4>
<p>Gerado em: {{ now()->format('d/m/Y H:i') }}</p>
<table><thead><tr>
    <th>Funcionario</th><th>Data Rescisao</th><th>Motivo</th><th>Tipo</th>
</tr></thead><tbody>
@forelse($terminations as $t)
<tr>
    <td>{{ $t->employee->full_name ?? 'N/A' }}</td>
    <td>{{ $t->termination_date?->format('d/m/Y') }}</td>
    <td>{{ $t->reason }}</td>
    <td>{{ $t->type ?? '-' }}</td>
</tr>
@empty<tr><td colspan="4">Sem registos.</td></tr>@endforelse
</tbody></table>
<p>Total: {{ $terminations->count() }} rescissao(oes)</p>
</body></html>
