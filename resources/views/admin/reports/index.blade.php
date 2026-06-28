@extends('layouts.admin') @section('title','Relatorios')
@section('content')
<h4 class="mb-3">Relatorios</h4>
<div class="row g-3">
    <div class="col-md-4"><div class="card p-4">
        <h6 class="mb-2"><i class="ti ti-users me-1"></i>Funcionarios (PDF)</h6>
        <p class="text-muted small">Lista completa com filtros por status.</p>
        <form method="GET" action="{{ route('admin.reports.employees.pdf') }}">
            <select name="status" class="form-select mb-2">
                <option value="">Todos</option><option value="ativo">Ativos</option><option value="demitido">Demitidos</option>
            </select>
            <button class="btn btn-primary w-100"><i class="ti ti-file-download me-1"></i>Baixar PDF</button>
        </form>
    </div></div>
    <div class="col-md-4"><div class="card p-4">
        <h6 class="mb-2"><i class="ti ti-table me-1"></i>Funcionarios (CSV)</h6>
        <p class="text-muted small">Lista em formato CSV.</p>
        <form method="GET" action="{{ route('admin.reports.employees.excel') }}">
            <select name="status" class="form-select mb-2">
                <option value="">Todos</option><option value="ativo">Ativos</option><option value="demitido">Demitidos</option>
            </select>
            <button class="btn btn-success w-100"><i class="ti ti-file-spreadsheet me-1"></i>Baixar CSV</button>
        </form>
    </div></div>
    <div class="col-md-4"><div class="card p-4">
        <h6 class="mb-2"><i class="ti ti-cash me-1"></i>Salarios (PDF)</h6>
        <p class="text-muted small">Resumo salarial completo.</p>
        <a class="btn btn-primary w-100" href="{{ route('admin.reports.salaries.pdf') }}"><i class="ti ti-file-download me-1"></i>Baixar PDF</a>
    </div></div>
    <div class="col-md-4"><div class="card p-4">
        <h6 class="mb-2"><i class="ti ti-user-off me-1"></i>Rescisoes (PDF)</h6>
        <p class="text-muted small">Lista de rescisoes.</p>
        <form method="GET" action="{{ route('admin.reports.terminations.pdf') }}">
            <input name="reason" class="form-control mb-2" placeholder="Filtrar por motivo" value="{{ request('reason') }}">
            <button class="btn btn-outline-danger w-100"><i class="ti ti-file-download me-1"></i>Baixar PDF</button>
        </form>
    </div></div>
    <div class="col-md-4"><div class="card p-4">
        <h6 class="mb-2"><i class="ti ti-history me-1"></i>Auditoria</h6>
        <p class="text-muted small">Consulte a tela de logs para auditoria completa.</p>
        <a class="btn btn-outline-primary w-100" href="{{ route('admin.logs.index') }}"><i class="ti ti-arrow-right me-1"></i>Abrir auditoria</a>
    </div></div>
</div>
@endsection
