<!DOCTYPE html>
<html><head><meta charset="utf-8"><style>
body{font-family: sans-serif; font-size: 12px;}
table{width:100%; border-collapse: collapse; margin-top:10px;}
th,td{border:1px solid #ccc; padding:4px 6px; text-align:left;}
th{background:#eee;}
h4{margin:0 0 5px 0;}
.total{font-weight:bold; text-align:right; margin-top:10px;}
</style></head><body>
<h4>Relatorio Salarial</h4>
<p>Gerado em: {{ now()->format('d/m/Y H:i') }}</p>
<table><thead><tr>
    <th>Funcionario</th><th>Departamento</th><th>Mes</th><th>Base</th><th>Subsidios</th><th>Bonus</th><th>Descontos</th><th>Liquido</th><th>Status</th>
</tr></thead><tbody>
@forelse($salaries as $s)
<tr>
    <td>{{ $s->employee->full_name }}</td>
    <td>{{ $s->employee->department?->name ?? '-' }}</td>
    <td>{{ $s->reference_month->format('m/Y') }}</td>
    <td>{{ number_format($s->base_salary,2,',','.') }}</td>
    <td>{{ number_format($s->allowances,2,',','.') }}</td>
    <td>{{ number_format($s->bonuses,2,',','.') }}</td>
    <td>{{ number_format($s->deductions,2,',','.') }}</td>
    <td><strong>{{ number_format($s->net_salary,2,',','.') }}</strong></td>
    <td>{{ $s->payment_status }}</td>
</tr>
@empty<tr><td colspan="9">Sem registos.</td></tr>@endforelse
</tbody></table>
<div class="total">Total: MT {{ number_format($salaries->sum('net_salary'),2,',','.') }}</div>
</body></html>
