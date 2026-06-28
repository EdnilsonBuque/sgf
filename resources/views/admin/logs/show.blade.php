@extends('layouts.admin') @section('title','Detalhe log')
@section('content')
<h4 class="mb-3">Detalhe do Log</h4>
<div class="card p-4">
    <table class="table table-sm">
        <tr><td>Data</td><td>{{ $log->created_at?->format('d/m/Y H:i:s') }}</td></tr>
        <tr><td>Usuario</td><td>{{ $log->user?->name ?? 'Sistema' }}</td></tr>
        <tr><td>Acao</td><td><span class="badge badge-soft-info">{{ $log->action }}</span></td></tr>
        <tr><td>Subject</td><td>{{ class_basename($log->subject_type) }} #{{ $log->subject_id }}</td></tr>
        <tr><td>IP</td><td><code>{{ $log->ip_address ?? '-' }}</code></td></tr>
        <tr><td>Navegador</td><td><small>{{ $log->user_agent ?? '-' }}</small></td></tr>
        @if($log->properties)
        <tr><td>Propriedades</td><td><pre class="mb-0 small bg-light p-2 rounded">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></td></tr>
        @endif
    </table>
    <a class="btn btn-light" href="{{ route('admin.logs.index') }}">Voltar</a>
</div>
@endsection
