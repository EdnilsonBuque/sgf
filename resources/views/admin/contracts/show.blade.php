@extends('layouts.admin')
@section('title','Contrato - '.$contract->employee?->full_name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Contrato de {{ $contract->employee?->full_name ?? '-' }}</h4>
    <div>
        <a class="btn btn-light" href="{{ route('admin.contracts.edit',$contract) }}"><i class="ti ti-edit me-1"></i>Editar</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.contracts.index') }}"><i class="ti ti-arrow-left me-1"></i>Voltar</a>
    </div>
</div>
<div class="row g-3">
    <div class="col-md-6">
        <div class="card p-4">
            <h6 class="mb-3"><i class="ti ti-file-text me-1"></i>Dados do Contrato</h6>
            <table class="table table-sm">
                <tr><td class="text-muted">Funcionario</td><td class="fw-semibold">{{ $contract->employee?->full_name ?? '-' }}</td></tr>
                <tr><td class="text-muted">Tipo</td><td><span class="badge badge-soft-info">{{ str_replace('_',' ',ucfirst($contract->type)) }}</span></td></tr>
                <tr><td class="text-muted">Status</td>
                    <td>@php $map=['activo'=>'success','expirado'=>'secondary','rescindido'=>'danger']; @endphp
                        <span class="badge badge-soft-{{ $map[$contract->status] ?? 'secondary' }}">{{ ucfirst($contract->status) }}</span></td></tr>
                <tr><td class="text-muted">Inicio</td><td>{{ $contract->start_date->format('d/m/Y') }}</td></tr>
                <tr><td class="text-muted">Termino</td><td>{{ $contract->end_date?->format('d/m/Y') ?? 'Indeterminado' }}</td></tr>
                <tr><td class="text-muted">Cargo</td><td>{{ $contract->position?->name ?? '-' }}</td></tr>
                <tr><td class="text-muted">Salario</td><td class="fw-bold">MT {{ number_format($contract->salary,2,',','.') }}</td></tr>
                @if($contract->file_path)
                <tr><td class="text-muted">Ficheiro</td><td><a href="{{ asset('storage/'.$contract->file_path) }}" target="_blank" class="btn btn-sm btn-light"><i class="ti ti-file-download me-1"></i>PDF</a></td></tr>
                @endif
                @if($contract->notes)
                <tr><td class="text-muted">Observacoes</td><td>{{ $contract->notes }}</td></tr>
                @endif
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4">
            <h6 class="mb-3"><i class="ti ti-list-check me-1"></i>Funcoes Associadas</h6>
            @if($contract->functions->count())
                <ul class="list-group list-group-flush">
                @foreach($contract->functions as $f)
                    <li class="list-group-item d-flex align-items-center gap-2 px-0">
                        <i class="ti ti-check text-primary"></i> {{ $f->name }}
                        @if($f->description)<br><small class="text-muted">{{ $f->description }}</small>@endif
                    </li>
                @endforeach
                </ul>
            @else
                <p class="text-muted small mb-0">Nenhuma funcao associada a este contrato.</p>
            @endif
        </div>
    </div>
</div>
@endsection
