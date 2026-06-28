@extends('layouts.admin')
@section('title','Funcionarios')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-1">Funcionarios</h4><p class="text-muted small mb-0">Total: {{ $employees->total() }}</p></div>
    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i>Novo</a>
</div>
<form class="card p-3 mb-3" method="GET">
    <div class="row g-2">
        <div class="col-md-6"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Buscar por nome, codigo, email..."></div>
        <div class="col-md-3"><select class="form-select" name="status">
            <option value="">Todos status</option>
            @foreach(['ativo','demitido','suspenso','licenca'] as $s)
                <option value="{{ $s }}" @selected(request('status')==$s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select></div>
        <div class="col-md-3"><button class="btn btn-outline-primary w-100"><i class="ti ti-search me-1"></i>Filtrar</button></div>
    </div>
</form>
<div class="card">
    <div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Codigo</th><th>Nome</th><th>Departamento</th><th>Cargo</th><th>Salario</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($employees as $e)
        <tr>
            <td><span class="fw-semibold text-primary">{{ $e->employee_code }}</span></td>
            <td>
                <div class="fw-semibold">{{ $e->full_name }}</div>
                <small class="text-muted">{{ $e->email }}</small>
            </td>
            <td>{{ $e->department?->name ?? '-' }}</td>
            <td>{{ $e->position?->name ?? '-' }}</td>
            <td>MT {{ number_format($e->salary,2,',','.') }}</td>
            <td>
                @php $map=['ativo'=>'success','demitido'=>'danger','suspenso'=>'warning','licenca'=>'info']; @endphp
                <span class="badge badge-soft-{{ $map[$e->status] ?? 'secondary' }}">{{ ucfirst($e->status) }}</span>
            </td>
            <td class="text-end">
                <a class="btn btn-sm btn-light" href="{{ route('admin.employees.show',$e) }}"><i class="ti ti-eye"></i></a>
                <a class="btn btn-sm btn-light" href="{{ route('admin.employees.edit',$e) }}"><i class="ti ti-edit"></i></a>
                @if(!$e->isTerminated())
                    <a class="btn btn-sm btn-outline-danger" href="{{ route('admin.employees.terminate.create',$e) }}"><i class="ti ti-user-off"></i></a>
                @endif
            </td>
        </tr>
        @empty<tr><td colspan="7" class="text-center text-muted py-4">Nenhum funcionario.</td></tr>@endforelse
        </tbody></table></div>
</div>
<div class="mt-3">{{ $employees->links() }}</div>
@endsection
