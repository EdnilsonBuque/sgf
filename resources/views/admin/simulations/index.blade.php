@extends('layouts.admin')
@section('title','Simulacoes')
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const fmt = v => 'MT ' + Number(v).toLocaleString('pt-PT', {minimumFractionDigits:2, maximumFractionDigits:2});

    // Salary simulation
    const salForm = document.getElementById('salarySimForm');
    if (salForm) {
        salForm.addEventListener('submit', async e => {
            e.preventDefault();
            const res = await fetch('{{ route("admin.simulations.salary") }}', {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'},
                body: new FormData(salForm)
            });
            const d = await res.json();
            document.getElementById('salResult').classList.remove('d-none');
            document.getElementById('salGross').textContent = fmt(d.gross);
            document.getElementById('salNet').textContent = fmt(d.net);
            document.getElementById('salAnnualGross').textContent = fmt(d.annualGross);
            document.getElementById('salAnnualNet').textContent = fmt(d.annualNet);
            document.getElementById('salMonthlyCost').textContent = fmt(d.monthlyCost);
            document.getElementById('salAnnualCost').textContent = fmt(d.annualCost);
        });
    }

    // Contract simulation
    const conForm = document.getElementById('contractSimForm');
    if (conForm) {
        conForm.addEventListener('submit', async e => {
            e.preventDefault();
            const res = await fetch('{{ route("admin.simulations.contract") }}', {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'},
                body: new FormData(conForm)
            });
            const d = await res.json();
            document.getElementById('conResult').classList.remove('d-none');
            document.getElementById('conSalary').textContent = fmt(d.salary);
            document.getElementById('conMonths').textContent = d.months;
            document.getElementById('conTotalSalary').textContent = fmt(d.totalSalary);
            document.getElementById('conBurdenRate').textContent = (d.burdenRate * 100) + '%';
            document.getElementById('conTotalBurden').textContent = fmt(d.totalBurden);
            document.getElementById('conTotalCost').textContent = fmt(d.totalCost);
            document.getElementById('conMonthlyCost').textContent = fmt(d.monthlyCost);
        });
    }
});
</script>
@endpush
@section('content')
<h4 class="mb-3">Simulacoes</h4>
<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="mb-3"><i class="ti ti-calculator me-1"></i>Simulacao Salarial</h5>
            <form id="salarySimForm">
                @csrf
                <div class="row g-3">
                    <div class="col-6"><label class="form-label">Salario base</label><input type="number" step="0.01" name="base_salary" required class="form-control" value="{{ old('base_salary', old('simulation.base_salary')) }}" min="0"></div>
                    <div class="col-6"><label class="form-label">Subsidios</label><input type="number" step="0.01" name="allowances" class="form-control" value="{{ old('allowances', old('simulation.allowances')) }}" min="0"></div>
                    <div class="col-6"><label class="form-label">Bonus</label><input type="number" step="0.01" name="bonuses" class="form-control" value="{{ old('bonuses', old('simulation.bonuses')) }}" min="0"></div>
                    <div class="col-6"><label class="form-label">Descontos</label><input type="number" step="0.01" name="deductions" class="form-control" value="{{ old('deductions', old('simulation.deductions')) }}" min="0"></div>
                    <div class="col-12"><button class="btn btn-primary w-100"><i class="ti ti-calculator me-1"></i>Calcular</button></div>
                </div>
            </form>
            <div id="salResult" class="mt-4 d-none">
                <hr><h6>Resultado</h6>
                <table class="table table-sm">
                    <tr><td>Salario Bruto</td><td class="fw-bold" id="salGross"></td></tr>
                    <tr><td>Salario Liquido</td><td class="fw-bold text-success" id="salNet"></td></tr>
                    <tr><td>Bruto Anual</td><td id="salAnnualGross"></td></tr>
                    <tr><td>Liquido Anual</td><td id="salAnnualNet"></td></tr>
                    <tr><td>Custo Mensal (c/ encargos 8%)</td><td id="salMonthlyCost"></td></tr>
                    <tr><td>Custo Anual (c/ encargos 8%)</td><td id="salAnnualCost"></td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="mb-3"><i class="ti ti-file-analytics me-1"></i>Simulacao de Contrato</h5>
            <form id="contractSimForm">
                @csrf
                <div class="row g-3">
                    <div class="col-6"><label class="form-label">Salario mensal</label><input type="number" step="0.01" name="salary" required class="form-control" value="{{ old('salary', old('contract_simulation.salary')) }}" min="0"></div>
                    <div class="col-6"><label class="form-label">Duracao (meses)</label><input type="number" name="months" required class="form-control" value="{{ old('months', old('contract_simulation.months', 12)) }}" min="1" max="120"></div>
                    <div class="col-12"><button class="btn btn-primary w-100"><i class="ti ti-calculator me-1"></i>Calcular</button></div>
                </div>
            </form>
            <div id="conResult" class="mt-4 d-none">
                <hr><h6>Resultado</h6>
                <table class="table table-sm">
                    <tr><td>Salario Mensal</td><td class="fw-bold" id="conSalary"></td></tr>
                    <tr><td>Duracao</td><td id="conMonths"></td></tr>
                    <tr><td>Total Salarios</td><td id="conTotalSalary"></td></tr>
                    <tr><td>Encargos (8%)</td><td id="conBurdenRate"></td></tr>
                    <tr><td>Total Encargos</td><td id="conTotalBurden"></td></tr>
                    <tr><td><strong>Custo Total</strong></td><td class="fw-bold text-primary" id="conTotalCost"></td></tr>
                    <tr><td>Custo Mensal</td><td id="conMonthlyCost"></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
