@extends('layouts.admin') @section('title','Configuracoes')
@section('content')
<h4 class="mb-3">Configuracoes do Sistema</h4>
<form method="POST" action="{{ route('admin.settings.update') }}" class="card p-4">@csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nome da Empresa</label>
            <input name="company_name" class="form-control" value="{{ old('company_name', $settings['company_name'] ?? config('app.name')) }}"></div>
        <div class="col-md-3"><label class="form-label">Moeda</label>
            <input name="currency" class="form-control" value="{{ old('currency', $settings['currency'] ?? 'MT') }}"></div>
        <div class="col-md-3"><label class="form-label">Taxa de Imposto (%)</label>
            <input type="number" step="0.01" name="tax_rate" class="form-control" value="{{ old('tax_rate', $settings['tax_rate'] ?? 0) }}"></div>
        <div class="col-md-3"><label class="form-label">Taxa INSS (%)</label>
            <input type="number" step="0.01" name="inss_rate" class="form-control" value="{{ old('inss_rate', $settings['inss_rate'] ?? 0) }}"></div>
    </div>
    <div class="mt-3"><button class="btn btn-primary">Salvar</button></div>
</form>
@endsection
