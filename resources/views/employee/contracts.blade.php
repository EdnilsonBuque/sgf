@extends('layouts.employee') @section('title','Meus contratos')
@section('content')
<h4 class="mb-3">Meus Contratos</h4>
@forelse($contracts as $c)
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <div>
                <h6 class="mb-1">{{ $c->type }}</h6>
                <small class="text-muted">{{ $c->position?->name }}</small>
            </div>
            <span class="badge badge-soft-{{ $c->status === 'activo' ? 'success' : 'secondary' }}">{{ $c->status }}</span>
        </div>
        <hr>
        <div class="row small">
            <div class="col-md-3">Inicio: {{ $c->start_date?->format('d/m/Y') }}</div>
            <div class="col-md-3">Fim: {{ $c->end_date?->format('d/m/Y') ?? 'Indeterminado' }}</div>
            <div class="col-md-3">Salario: MT {{ number_format($c->salary,2,',','.') }}</div>
            <div class="col-md-3">Funcoes: {{ $c->functions->pluck('name')->implode(', ') ?: '-' }}</div>
        </div>
        @if($c->notes)
        <div class="mt-2 small text-muted">{{ $c->notes }}</div>
        @endif
    </div>
</div>
@empty
<div class="card p-5 text-center text-muted">
    <i class="ti ti-file-off fs-1 d-block mb-2"></i>
    Nenhum contrato registado.
</div>
@endforelse
@endsection
