@extends('layouts.admin')
@section('title','Contratos')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-1">Contratos</h4><p class="text-muted small mb-0">Total: {{ $contracts->total() }}</p></div>
    <a href="{{ route('admin.contracts.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i>Novo</a>
</div>
<form class="card p-3 mb-3" method="GET">
    <div class="row g-2">
        <div class="col-md-4"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Buscar por funcionario..."></div>
        <div class="col-md-3"><select class="form-select" name="status">
            <option value="">Todos status</option>
            @foreach(['activo','expirado','rescindido'] as $s)
                <option value="{{ $s }}" @selected(request('status')==$s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select></div>
        <div class="col-md-3"><select class="form-select" name="type">
            <option value="">Todos tipos</option>
            @foreach(['efectivo','prazo_determinado','estagio','prestacao_servicos'] as $t)
                <option value="{{ $t }}" @selected(request('type')==$t)>{{ str_replace('_',' ',ucfirst($t)) }}</option>
            @endforeach
        </select></div>
        <div class="col-md-2"><button class="btn btn-outline-primary w-100"><i class="ti ti-search me-1"></i>Filtrar</button></div>
    </div>
</form>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Funcionario</th><th>Tipo</th><th>Periodo</th><th>Salario</th><th>Status</th><th></th></tr></thead>
<tbody>
@forelse($contracts as $c)
<tr>
    <td>
        <div class="fw-semibold">{{ $c->employee?->full_name ?? '-' }}</div>
        <small class="text-muted">{{ $c->employee?->employee_code ?? '' }}</small>
    </td>
    <td><span class="badge badge-soft-info">{{ str_replace('_',' ',ucfirst($c->type)) }}</span></td>
    <td>
        <small>{{ $c->start_date->format('d/m/Y') }}</small>
        @if($c->end_date)
            <small> ate {{ $c->end_date->format('d/m/Y') }}</small>
        @else
            <small class="text-muted"> (indeterminado)</small>
        @endif
    </td>
    <td>MT {{ number_format($c->salary,2,',','.') }}</td>
    <td>
        @php $map=['activo'=>'success','expirado'=>'secondary','rescindido'=>'danger']; @endphp
        <span class="badge badge-soft-{{ $map[$c->status] ?? 'secondary' }}">{{ ucfirst($c->status) }}</span>
    </td>
    <td class="text-end">
        <a class="btn btn-sm btn-light" href="{{ route('admin.contracts.show',$c) }}"><i class="ti ti-eye"></i></a>
        <a class="btn btn-sm btn-light" href="{{ route('admin.contracts.edit',$c) }}"><i class="ti ti-edit"></i></a>
        <form action="{{ route('admin.contracts.destroy',$c) }}" method="POST" class="d-inline" onsubmit="return confirm('Remover contrato?')">
        @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="ti ti-trash"></i></button></form>
    </td>
</tr>
@empty<tr><td colspan="6" class="text-center text-muted py-4">Nenhum contrato.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $contracts->links() }}</div>
@endsection
