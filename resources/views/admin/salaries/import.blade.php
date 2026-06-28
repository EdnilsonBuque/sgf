@extends('layouts.admin') @section('title','Importar folha salarial')
@section('content')
<h4 class="mb-3">Importar Folha Salarial</h4>

<div class="card p-4">
    <div class="alert alert-info">
        <strong>Formato esperado:</strong> Ficheiro <code>.xlsx</code>, <code>.xls</code> ou <code>.csv</code> com as colunas:
        <code>codigo_funcionario</code>, <code>salario_base</code>, <code>subsidios</code>, <code>bonus</code>, <code>descontos</code>, <code>observacoes</code>.
        A coluna <code>valor_liquido</code> e calculada automaticamente pelo sistema.
        <br><a href="{{ route('admin.salaries.template') }}" class="alert-link">Baixar modelo Excel</a>
    </div>

    <form method="POST" action="{{ route('admin.salaries.import') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Mes referencia *</label>
                <input type="month" name="reference_month" required class="form-control" value="{{ old('reference_month', now()->format('Y-m')) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Ficheiro *</label>
                <input type="file" name="file" required accept=".xlsx,.xls,.csv" class="form-control">
            </div>
        </div>
        <div class="mt-3">
            <button class="btn btn-primary"><i class="ti ti-upload me-1"></i>Importar</button>
            <a class="btn btn-light" href="{{ route('admin.salaries.index') }}">Cancelar</a>
        </div>
    </form>
</div>
@endsection
