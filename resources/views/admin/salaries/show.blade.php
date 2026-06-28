@extends('layouts.admin') @section('title','Detalhe salario')
@section('content')
<h4 class="mb-3">Detalhe da Folha Salarial</h4>
<div class="card p-4">
    <table class="table table-sm">
        <tr><td>Funcionario</td><td class="fw-bold">{{ $salary->employee->full_name }} ({{ $salary->employee->employee_code }})</td></tr>
        <tr><td>Departamento</td><td>{{ $salary->employee->department?->name ?? '-' }}</td></tr>
        <tr><td>Cargo</td><td>{{ $salary->employee->position?->name ?? '-' }}</td></tr>
        <tr><td>Mes referencia</td><td>{{ $salary->reference_month->format('m/Y') }}</td></tr>
        <tr><td>Salario Base</td><td>MT {{ number_format($salary->base_salary,2,',','.') }}</td></tr>
        <tr><td>Subsidios</td><td>MT {{ number_format($salary->allowances,2,',','.') }}</td></tr>
        <tr><td>Bonus</td><td>MT {{ number_format($salary->bonuses,2,',','.') }}</td></tr>
        <tr><td>Descontos</td><td>MT {{ number_format($salary->deductions,2,',','.') }}</td></tr>
        <tr><td class="fw-bold fs-5">Valor Liquido</td><td class="fw-bold text-success fs-5">MT {{ number_format($salary->net_salary,2,',','.') }}</td></tr>
        <tr><td>Status Pagamento</td><td>
            @php $m=['pending'=>'warning','paid'=>'success','cancelled'=>'secondary']; @endphp
            <span class="badge badge-soft-{{ $m[$salary->payment_status] ?? 'secondary' }}">{{ ucfirst($salary->payment_status) }}</span>
        </td></tr>
        @if($salary->isPaid())
        <tr><td>Metodo</td><td>{{ $salary->payment_method }}</td></tr>
        <tr><td>Referencia</td><td>{{ $salary->payment_reference ?? '-' }}</td></tr>
        <tr><td>Pago em</td><td>{{ $salary->paid_at?->format('d/m/Y') }}</td></tr>
        @endif
        @if($salary->notes)<tr><td>Observacoes</td><td>{{ $salary->notes }}</td></tr>@endif
    </table>
    <div class="d-flex gap-2 mt-3">
        <a class="btn btn-primary" href="{{ route('admin.salaries.edit', $salary) }}"><i class="ti ti-edit me-1"></i>Editar</a>
        <a class="btn btn-light" href="{{ route('admin.salaries.index') }}">Voltar</a>
    </div>
</div>
@endsection
