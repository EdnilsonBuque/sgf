@extends('layouts.admin') @section('title','Auditoria')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4>Logs de Auditoria</h4>
    <a class="btn btn-outline-primary" href="{{ route('admin.logs.export.csv') }}"><i class="ti ti-download me-1"></i>Exportar CSV</a></div>
<form method="GET" class="card p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-4"><input class="form-control" name="action" value="{{ request('action') }}" placeholder="Filtrar por acao (ex: auth.login)"></div>
        <div class="col-md-4">
            <select name="subject_type" class="form-select">
                <option value="">Todos os tipos</option>
                @foreach(['App\Models\Employee','App\Models\Department','App\Models\Salary','App\Models\Contract','App\Models\User'] as $t)
                    <option value="{{ $t }}" @selected(request('subject_type')==$t)>{{ class_basename($t) }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><button class="btn btn-outline-primary w-100">Filtrar</button></div>
    </div>
</form>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Data</th><th>Usuario</th><th>Acao</th><th>Subject</th><th>IP</th><th></th></tr></thead><tbody>
@forelse($logs as $l)
<tr><td><small>{{ $l->created_at?->format('d/m/Y H:i:s') }}</small></td>
<td>{{ $l->user?->name ?? 'Sistema' }}</td>
<td><span class="badge badge-soft-info">{{ $l->action }}</span></td>
<td><small>{{ class_basename($l->subject_type) }} #{{ $l->subject_id }}</small></td>
<td><small>{{ $l->ip_address }}</small></td>
<td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.logs.show', $l) }}"><i class="ti ti-eye"></i></a></td></tr>
@empty<tr><td colspan="6" class="text-center text-muted py-3">Sem registros.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection
