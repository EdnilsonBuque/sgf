<!DOCTYPE html>
<html><head><meta charset="utf-8"><style>
body{font-family: sans-serif; font-size:13px; padding:30px;}
.header{text-align:center; margin-bottom:30px;}
.header h2{margin:0; font-size:20px;}
.header p{margin:2px 0; color:#555;}
table{width:100%; border-collapse: collapse; margin:15px 0;}
th,td{border:1px solid #ddd; padding:8px 10px; text-align:left;}
th{background:#f5f5f5;}
.total-row td{font-weight:bold; font-size:15px;}
.status{text-align:center; padding:5px 15px; border-radius:20px; display:inline-block;}
.status-paid{background:#d4edda; color:#155724;}
.status-pending{background:#fff3cd; color:#856404;}
.footer{text-align:center; margin-top:40px; color:#999; font-size:11px;}
</style></head><body>
<div class="header">
    <h2>RECIBO DE SALARIO</h2>
    <p>{{ config('app.name') }}</p>
</div>

<table>
    <tr><td style="width:50%"><strong>Funcionario:</strong> {{ $salary->employee->full_name }}</td>
        <td><strong>Codigo:</strong> {{ $salary->employee->employee_code }}</td></tr>
    <tr><td><strong>Departamento:</strong> {{ $salary->employee->department?->name ?? '-' }}</td>
        <td><strong>Periodo:</strong> {{ $salary->reference_month->format('m/Y') }}</td></tr>
</table>

<table>
    <tr><th>Rubrica</th><th class="text-end">Valor (MT)</th></tr>
    <tr><td>Salario Base</td><td class="text-end">{{ number_format($salary->base_salary,2,',','.') }}</td></tr>
    <tr><td>Subsidios</td><td class="text-end text-success">{{ number_format($salary->allowances,2,',','.') }}</td></tr>
    <tr><td>Bonus</td><td class="text-end text-success">{{ number_format($salary->bonuses,2,',','.') }}</td></tr>
    <tr><td>Descontos</td><td class="text-end text-danger">{{ number_format($salary->deductions,2,',','.') }}</td></tr>
    <tr class="total-row"><td>Salario Liquido</td><td class="text-end">MT {{ number_format($salary->net_salary,2,',','.') }}</td></tr>
</table>

@if($salary->isPaid())
<div style="text-align:center; margin:20px 0;">
    <div class="status status-paid"><i class="ti ti-circle-check"></i> Pago em {{ $salary->paid_at->format('d/m/Y') }} via {{ $salary->payment_method }}</div>
</div>
@else
<div style="text-align:center;margin:20px 0;"><span class="status status-pending">Pendente</span></div>
@endif

@if($salary->notes)
<p><strong>Observacoes:</strong> {{ $salary->notes }}</p>
@endif

<div class="footer">
    <p>Documento gerado em {{ now()->format('d/m/Y H:i:s') }} · Sistema de Gestao de Funcionarios</p>
</div>
</body></html>
