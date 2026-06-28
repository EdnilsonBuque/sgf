@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Painel administrativo</h4>
        <p class="text-muted mb-0 small">Visao geral do quadro de pessoal</p>
    </div>
    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary"><i class="ti ti-plus me-1"></i>Novo funcionario</a>
</div>

<div class="row g-3">
    @php
        $cards = [
            ['Total',     $stats['total'],     'ti-users',          ''],
            ['Ativos',    $stats['ativos'],    'ti-user-check',     'ok'],
            ['Demitidos', $stats['demitidos'], 'ti-user-off',       'warn'],
            ['Departamentos', $stats['departments'], 'ti-building','muted'],
            ['Cargos',    $stats['positions'], 'ti-briefcase',      'muted'],
            ['Massa Salarial', 'MT '.number_format($stats['payroll'],2,',','.'), 'ti-cash', 'ok'],
        ];
    @endphp
    @foreach($cards as [$l,$v,$i,$c])
    <div class="col-md-4 col-xl-2">
        <div class="card sgf-stat {{ $c }} p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <span class="icon"><i class="ti {{ $i }}"></i></span>
                <div>
                    <div class="text-muted small">{{ $l }}</div>
                    <div class="fw-bold fs-5">{{ $v }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-7">
        <div class="card p-3 h-100">
            <h6 class="mb-3"><i class="ti ti-chart-bar me-1"></i>Funcionarios por Departamento</h6>
            <canvas id="chartDept" height="120"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-3 h-100">
            <h6 class="mb-3"><i class="ti ti-chart-donut me-1"></i>Por Cargo</h6>
            <canvas id="chartPos" height="120"></canvas>
        </div>
    </div>
</div>

@if($expiringContracts->isNotEmpty() || $pendingPayments > 0 || $birthdays->isNotEmpty())
<div class="row g-3 mb-3 mt-1">
    @if($expiringContracts->isNotEmpty())
    <div class="col-md-4">
        <div class="card p-3 border-warning">
            <h6 class="mb-2 text-warning"><i class="ti ti-alert-triangle me-1"></i>Contratos a expirar</h6>
            <ul class="list-unstyled mb-0 small">
                @foreach($expiringContracts as $c)
                <li class="py-1 border-bottom">{{ $c->employee->full_name }} - {{ $c->end_date->format('d/m/Y') }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif
    @if($pendingPayments > 0)
    <div class="col-md-4">
        <div class="card p-3 border-info">
            <h6 class="mb-2 text-info"><i class="ti ti-cash-off me-1"></i>Pagamentos pendentes</h6>
            <p class="mb-0 small">{{ $pendingPayments }} salario(s) aguardam pagamento.</p>
            <a href="{{ route('admin.salaries.index') }}" class="btn btn-sm btn-outline-info mt-2">Ver salarios</a>
        </div>
    </div>
    @endif
    @if($birthdays->isNotEmpty())
    <div class="col-md-4">
        <div class="card p-3 border-success">
            <h6 class="mb-2 text-success"><i class="ti ti-cake me-1"></i>Aniversariantes do mes</h6>
            <ul class="list-unstyled mb-0 small">
                @foreach($birthdays as $e)
                <li class="py-1">{{ $e->full_name }} - {{ $e->birth_date->format('d/m') }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif
</div>
@endif

<div class="row g-3 mt-1">
    <div class="col-lg-7">
        <div class="card p-3"><h6 class="mb-3"><i class="ti ti-history me-1"></i>Ultimas atividades</h6>
            <div class="table-responsive"><table class="table table-sm align-middle mb-0">
                <thead><tr><th>Usuario</th><th>Acao</th><th class="text-end">Quando</th></tr></thead>
                <tbody>
                @forelse($recentLogs as $l)
                    <tr><td>{{ $l->user?->name ?? 'Sistema' }}</td><td><span class="badge badge-soft-info">{{ $l->action }}</span></td>
                        <td class="text-end text-muted small">{{ $l->created_at?->diffForHumans() }}</td></tr>
                @empty<tr><td colspan="3" class="text-center text-muted py-3">Sem registros</td></tr>@endforelse
                </tbody></table></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-3"><h6 class="mb-3"><i class="ti ti-user-off me-1"></i>Ultimas demissoes</h6>
            <ul class="list-unstyled mb-0">
                @forelse($recentTerminations as $e)
                    <li class="d-flex justify-content-between border-bottom py-2">
                        <div><div class="fw-semibold">{{ $e->full_name }}</div>
                            <small class="text-muted">{{ $e->employee_code }} · {{ $e->termination?->reason }}</small></div>
                        <small class="text-muted">{{ $e->termination?->termination_date?->format('d/m/Y') }}</small>
                    </li>
                @empty<li class="text-muted text-center py-3">Sem demissoes recentes</li>@endforelse
            </ul>
        </div>
    </div>
</div>

@push('scripts')<script>
const dept = @json($byDepartment->map(fn($d)=>['l'=>$d->name,'v'=>$d->employees_count]));
const pos  = @json($byPosition->map(fn($d)=>['l'=>$d->name,'v'=>$d->employees_count]));
new Chart(document.getElementById('chartDept'),{ type:'bar',
    data:{labels:dept.map(x=>x.l),datasets:[{label:'Funcionarios',data:dept.map(x=>x.v),backgroundColor:'#4f46e5',borderRadius:8}]},
    options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}});
new Chart(document.getElementById('chartPos'),{ type:'doughnut',
    data:{labels:pos.map(x=>x.l),datasets:[{data:pos.map(x=>x.v),backgroundColor:['#4f46e5','#7c3aed','#10b981','#f59e0b','#ef4444','#06b6d4','#64748b']}]}});
</script>@endpush
@endsection
