@extends('layouts.admin') @section('title','Registar pagamento')
@section('content')
<h4 class="mb-3">Registar Pagamento</h4>
<div class="card p-4">
    <div class="mb-4">
        <h5>{{ $salary->employee->full_name }} ({{ $salary->employee->employee_code }})</h5>
        <table class="table table-sm">
            <tr><td>Mes referencia</td><td>{{ $salary->reference_month->format('m/Y') }}</td></tr>
            <tr><td>Salario base</td><td>MT {{ number_format($salary->base_salary,2,',','.') }}</td></tr>
            <tr><td>Subsidios</td><td>MT {{ number_format($salary->allowances,2,',','.') }}</td></tr>
            <tr><td>Bonus</td><td>MT {{ number_format($salary->bonuses,2,',','.') }}</td></tr>
            <tr><td>Descontos</td><td>MT {{ number_format($salary->deductions,2,',','.') }}</td></tr>
            <tr><td class="fw-bold">Valor Liquido</td><td class="fw-bold text-success fs-5">MT {{ number_format($salary->net_salary,2,',','.') }}</td></tr>
        </table>
    </div>

    <form method="POST" action="{{ route('admin.salaries.pay.store', $salary) }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Metodo de pagamento *</label>
                <select name="payment_method" required class="form-select">
                    <option value="">--</option>
                    <option value="transferencia" @selected(old('payment_method')=='transferencia')>Transferencia bancaria</option>
                    <option value="multicaixa" @selected(old('payment_method')=='multicaixa')>Multicaixa</option>
                    <option value="numerario" @selected(old('payment_method')=='numerario')>Numerario</option>
                    <option value="mpesa" @selected(old('payment_method')=='mpesa')>M-Pesa</option>
                    <option value="emola" @selected(old('payment_method')=='emola')>E-Mola</option>
                    <option value="outro" @selected(old('payment_method')=='outro')>Outro</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Referencia</label>
                <input name="payment_reference" class="form-control" value="{{ old('payment_reference') }}" placeholder="NIB, ref. transaccao..." maxlength="100">
            </div>
            <div class="col-md-4">
                <label class="form-label">Data de pagamento *</label>
                <input type="date" name="paid_at" required class="form-control" value="{{ old('paid_at', now()->toDateString()) }}">
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-success"><i class="ti ti-cash me-1"></i>Confirmar Pagamento</button>
            <a class="btn btn-light" href="{{ route('admin.salaries.index') }}">Cancelar</a>
        </div>
    </form>
</div>
@endsection
