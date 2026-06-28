@extends('layouts.admin') @section('title','Salarios')
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.pay-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const url = this.dataset.url;
            if (url) window.location.href = url;
        });
    });
});
</script>
@endpush
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4>Folha Salarial</h4>
    <div class="d-flex gap-2">
        <a class="btn btn-primary" href="{{ route('admin.salaries.create') }}"><i class="ti ti-plus me-1"></i>Lancar folha</a>
        <a class="btn btn-outline-primary" href="{{ route('admin.salaries.import.form') }}"><i class="ti ti-upload me-1"></i>Importar Excel</a>
    </div></div>

@php $statusMap=['pending'=>'warning','paid'=>'success','cancelled'=>'secondary']; @endphp

<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Funcionario</th><th>Mes</th><th>Base</th><th>Liquido</th><th>Pagamento</th><th></th></tr></thead>
<tbody>
@forelse($salaries as $s)
<tr>
    <td><a href="{{ route('admin.salaries.show', $s) }}" class="text-decoration-none fw-semibold">{{ $s->employee->full_name }}</a><br><small class="text-muted">{{ $s->employee->employee_code }}</small></td>
    <td>{{ $s->reference_month->format('m/Y') }}</td>
    <td>MT {{ number_format($s->base_salary,2,',','.') }}</td>
    <td class="fw-bold text-success">MT {{ number_format($s->net_salary,2,',','.') }}</td>
    <td>
        <span class="badge badge-soft-{{ $statusMap[$s->payment_status] ?? 'secondary' }}">{{ ucfirst($s->payment_status) }}</span>
        @if($s->payment_method)<br><small class="text-muted">{{ $s->payment_method }} @if($s->payment_reference) / {{ $s->payment_reference }} @endif</small>@endif
        @if($s->paid_at)<br><small class="text-muted">{{ $s->paid_at->format('d/m/Y') }}</small>@endif
    </td>
    <td class="text-end">
        @if($s->isPending())
            <a class="btn btn-sm btn-success pay-btn" href="{{ route('admin.salaries.pay', $s) }}"><i class="ti ti-cash me-1"></i>Pagar</a>
        @endif
        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.salaries.edit', $s) }}"><i class="ti ti-edit"></i></a>
        <form method="POST" action="{{ route('admin.salaries.destroy',$s) }}" class="d-inline" onsubmit="return confirm('Remover?')">
            @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="ti ti-trash"></i></button></form>
    </td>
</tr>
@empty<tr><td colspan="6" class="text-center text-muted py-3">Sem lancamentos.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $salaries->links() }}</div>
@endsection
