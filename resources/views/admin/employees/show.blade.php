@extends('layouts.admin')
@section('title',$employee->full_name)
@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card p-4 text-center">
            @if($employee->photo)
                <img src="{{ asset('storage/'.$employee->photo) }}" class="rounded-circle mx-auto mb-3" style="width:120px;height:120px;object-fit:cover;">
            @else
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center bg-primary text-white fs-1" style="width:120px;height:120px;">
                    {{ strtoupper(substr($employee->full_name,0,1)) }}
                </div>
            @endif
            <h5 class="mb-1">{{ $employee->full_name }}</h5>
            <div class="text-muted small">{{ $employee->employee_code }}</div>
            @php $map=['ativo'=>'success','demitido'=>'danger','suspenso'=>'warning','licenca'=>'info']; @endphp
            <span class="badge badge-soft-{{ $map[$employee->status] ?? 'secondary' }} mt-2">{{ ucfirst($employee->status) }}</span>
            <hr>
            <div class="text-start small">
                <p class="mb-1"><i class="ti ti-mail me-2 text-muted"></i>{{ $employee->email }}</p>
                <p class="mb-1"><i class="ti ti-phone me-2 text-muted"></i>{{ $employee->phone ?: '-' }}</p>
                <p class="mb-1"><i class="ti ti-building me-2 text-muted"></i>{{ $employee->department?->name ?? '-' }}</p>
                <p class="mb-1"><i class="ti ti-briefcase me-2 text-muted"></i>{{ $employee->position?->name ?? '-' }}</p>
                <p class="mb-0"><i class="ti ti-calendar me-2 text-muted"></i>Admissao: {{ $employee->admission_date?->format('d/m/Y') }}</p>
            </div>
            <div class="mt-3 d-grid gap-2">
                <a class="btn btn-light" href="{{ route('admin.employees.edit',$employee) }}"><i class="ti ti-edit me-1"></i>Editar</a>
                @if(!$employee->isTerminated())
                    <a class="btn btn-outline-danger" href="{{ route('admin.employees.terminate.create',$employee) }}"><i class="ti ti-user-off me-1"></i>Demitir</a>
                @else
                    <a class="btn btn-outline-secondary" href="{{ route('admin.employees.terminate.pdf',$employee) }}"><i class="ti ti-file-download me-1"></i>PDF Demissao</a>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-4 mb-3">
            <h6 class="mb-3"><i class="ti ti-cash me-1"></i>Informacoes Salariais</h6>
            <div class="row text-center g-3">
                <div class="col"><div class="text-muted small">Salario base</div><div class="fs-5 fw-bold">MT {{ number_format($employee->salary,2,',','.') }}</div></div>
                <div class="col"><div class="text-muted small">Departamento</div><div class="fs-5 fw-bold">{{ $employee->department?->name ?? '-' }}</div></div>
                <div class="col"><div class="text-muted small">Cargo</div><div class="fs-5 fw-bold">{{ $employee->position?->name ?? '-' }}</div></div>
            </div>
        </div>
        <div class="card p-4 mb-3">
            <h6 class="mb-3"><i class="ti ti-history me-1"></i>Historico Salarial</h6>
            <table class="table table-sm"><thead><tr><th>Anterior</th><th>Novo</th><th>Quando</th><th>Motivo</th></tr></thead><tbody>
                @forelse($employee->salaryHistories as $h)
                    <tr><td>MT {{ number_format($h->old_salary,2,',','.') }}</td>
                        <td>MT {{ number_format($h->new_salary,2,',','.') }}</td>
                        <td>{{ $h->changed_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $h->reason }}</td></tr>
                @empty<tr><td colspan="4" class="text-center text-muted py-3">Sem alteracoes registradas.</td></tr>@endforelse
            </tbody></table>
        </div>
        <div class="card p-4 mb-3">
            <h6 class="mb-3"><i class="ti ti-file-text me-1"></i>Contratos</h6>
            <table class="table table-sm"><thead><tr><th>Tipo</th><th>Periodo</th><th>Salario</th><th>Status</th><th></th></tr></thead><tbody>
                @forelse($employee->contracts as $c)
                    <tr>
                        <td><span class="badge badge-soft-info">{{ str_replace('_',' ',ucfirst($c->type)) }}</span></td>
                        <td><small>{{ $c->start_date->format('d/m/Y') }}</small>@if($c->end_date) <small>ate {{ $c->end_date->format('d/m/Y') }}</small>@endif</td>
                        <td>MT {{ number_format($c->salary,2,',','.') }}</td>
                        <td>@php $map=['activo'=>'success','expirado'=>'secondary','rescindido'=>'danger']; @endphp
                            <span class="badge badge-soft-{{ $map[$c->status] ?? 'secondary' }}">{{ ucfirst($c->status) }}</span></td>
                        <td><a class="btn btn-sm btn-light" href="{{ route('admin.contracts.show',$c) }}"><i class="ti ti-eye"></i></a></td>
                    </tr>
                @empty<tr><td colspan="5" class="text-center text-muted py-3">Sem contratos registrados.</td></tr>@endforelse
            </tbody></table>
            <a href="{{ route('admin.contracts.create') }}?employee_id={{ $employee->id }}" class="btn btn-sm btn-outline-primary"><i class="ti ti-plus me-1"></i>Novo contrato</a>
        </div>
        @if($employee->termination)
        <div class="card p-4 border-danger border-2">
            <h6 class="mb-2 text-danger"><i class="ti ti-user-off me-1"></i>Demissao</h6>
            <p class="mb-1"><strong>Data:</strong> {{ $employee->termination->termination_date->format('d/m/Y') }}</p>
            <p class="mb-1"><strong>Motivo:</strong> {{ $employee->termination->reason }}</p>
            <p class="mb-0"><strong>Observacoes:</strong> {{ $employee->termination->observations ?? '-' }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
