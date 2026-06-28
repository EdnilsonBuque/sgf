@extends('layouts.employee')
@section('title', 'Meu painel')
@section('content')

<div class="row g-4">

    {{-- PROFILE HEADER --}}
    <div class="col-12">
        <div class="card border-0 overflow-hidden" style="border-radius:20px;">
            <div class="sgf-profile-cover position-relative">
                <div class="sgf-profile-bg"></div>
                <div class="sgf-profile-info d-flex align-items-end gap-4 p-4">
                    <div class="sgf-avatar-wrapper">
                        @if($employee->photo)
                            <img src="{{ asset('storage/'.$employee->photo) }}" class="sgf-avatar">
                        @else
                            <div class="sgf-avatar sgf-avatar-initials">
                                {{ strtoupper(substr($employee->full_name,0,2)) }}
                            </div>
                        @endif
                        <span class="sgf-status-dot {{ $employee->status }}"></span>
                    </div>
                    <div class="text-white pb-2">
                        <h3 class="mb-1 fw-bold">{{ $employee->full_name }}</h3>
                        <div class="d-flex flex-wrap gap-3 align-items-center">
                            <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1">
                                <i class="ti ti-barcode me-1"></i>{{ $employee->employee_code }}
                            </span>
                            <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1">
                                <i class="ti ti-briefcase me-1"></i>{{ $employee->position?->name }}
                            </span>
                            <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1">
                                <i class="ti ti-building me-1"></i>{{ $employee->department?->name }}
                            </span>
                            <span class="badge @if($employee->status === 'ativo') bg-success @elseif($employee->status === 'demitido') bg-danger @else bg-warning @endif rounded-pill px-3 py-1">
                                {{ ucfirst($employee->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SALARY STATS CARDS --}}
    <div class="col-md-3">
        <div class="card sgf-stat p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <span class="icon"><i class="ti ti-cash"></i></span>
                <div>
                    <div class="text-muted small">Salario atual</div>
                    <div class="fw-bold fs-5">MT {{ number_format($employee->salary,2,',','.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card sgf-stat ok p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <span class="icon"><i class="ti ti-coin"></i></span>
                <div>
                    <div class="text-muted small">Total recebido</div>
                    <div class="fw-bold fs-5">MT {{ number_format($salaryStats['total_net'],2,',','.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card sgf-stat warn p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <span class="icon"><i class="ti ti-arrow-down-circle"></i></span>
                <div>
                    <div class="text-muted small">Total deducoes</div>
                    <div class="fw-bold fs-5">MT {{ number_format($salaryStats['total_deductions'],2,',','.') }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card sgf-stat muted p-3 h-100">
            <div class="d-flex align-items-center gap-3">
                <span class="icon"><i class="ti ti-calendar-check"></i></span>
                <div>
                    <div class="text-muted small">Salarios lancados</div>
                    <div class="fw-bold fs-5">{{ $salaryStats['total_salaries'] }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- PERSONAL INFO + QUICK INFO --}}
    <div class="col-lg-4">
        <div class="card p-4 h-100">
            <h6 class="mb-3 d-flex align-items-center gap-2">
                <span class="badge bg-primary bg-opacity-10 text-primary p-2 rounded-3"><i class="ti ti-user"></i></span>
                Informacoes pessoais
            </h6>
            <div class="d-flex flex-column gap-3">
                <div class="d-flex justify-content-between border-bottom pb-2">
                    <span class="text-muted">Email</span>
                    <span class="fw-medium">{{ $employee->email }}</span>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-2">
                    <span class="text-muted">Telefone</span>
                    <span class="fw-medium">{{ $employee->phone ?? '—' }}</span>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-2">
                    <span class="text-muted">Documento</span>
                    <span class="fw-medium">{{ $employee->document ?? '—' }}</span>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-2">
                    <span class="text-muted">Genero</span>
                    <span class="fw-medium">@if($employee->gender === 'M') Masculino @elseif($employee->gender === 'F') Feminino @else Outro @endif</span>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-2">
                    <span class="text-muted">Nascimento</span>
                    <span class="fw-medium">{{ $employee->birth_date?->format('d/m/Y') ?? '—' }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Admissao</span>
                    <span class="fw-medium">{{ $employee->admission_date?->format('d/m/Y') }}</span>
                </div>
                @if($employee->address)
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Endereco</span>
                    <span class="fw-medium text-end" style="max-width:200px;">{{ $employee->address }}</span>
                </div>
                @endif
            </div>
            <a href="{{ route('employee.profile') }}" class="btn btn-outline-primary btn-sm mt-3 w-100">
                <i class="ti ti-edit me-1"></i>Atualizar meus dados
            </a>
        </div>
    </div>

    {{-- SALARY CHART --}}
    <div class="col-lg-8">
        <div class="card p-4 h-100">
            <h6 class="mb-3 d-flex align-items-center gap-2">
                <span class="badge bg-success bg-opacity-10 text-success p-2 rounded-3"><i class="ti ti-chart-line"></i></span>
                Evolucao salarial
            </h6>
            @if($chartData['months']->count() > 0)
                <canvas id="salaryChart" height="100"></canvas>
            @else
                <div class="text-center text-muted py-5">
                    <i class="ti ti-chart-bar-off fs-1 d-block mb-2"></i>
                    Nenhum salario registado ainda
                </div>
            @endif
        </div>
    </div>

    {{-- SALARY HISTORY TABLE --}}
    <div class="col-12">
        <div class="card p-4">
            <h6 class="mb-3 d-flex align-items-center gap-2">
                <span class="badge bg-info bg-opacity-10 text-info p-2 rounded-3"><i class="ti ti-receipt"></i></span>
                Historico de salarios
            </h6>
            @if($employee->salaries->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0 sgf-table">
                        <thead>
                            <tr>
                                <th>Mes referencia</th>
                                <th class="text-end">Base</th>
                                <th class="text-end">Subsidios</th>
                                <th class="text-end">Bonus</th>
                                <th class="text-end">Deducoes</th>
                                <th class="text-end">Salario liquido</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employee->salaries as $sal)
                            <tr>
                                <td><span class="fw-medium">{{ $sal->reference_month->format('m/Y') }}</span></td>
                                <td class="text-end">MT {{ number_format($sal->base_salary,2,',','.') }}</td>
                                <td class="text-end text-success">MT {{ number_format($sal->allowances,2,',','.') }}</td>
                                <td class="text-end text-success">MT {{ number_format($sal->bonuses,2,',','.') }}</td>
                                <td class="text-end text-danger">MT {{ number_format($sal->deductions,2,',','.') }}</td>
                                <td class="text-end fw-bold">MT {{ number_format($sal->net_salary,2,',','.') }}</td>
                                <td><a href="{{ route('employee.salary.pdf', $sal) }}" class="btn btn-sm btn-outline-primary"><i class="ti ti-download"></i></a></td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light fw-semibold">
                            <tr>
                                <td>Total</td>
                                <td class="text-end">MT {{ number_format($employee->salaries->sum('base_salary'),2,',','.') }}</td>
                                <td class="text-end text-success">MT {{ number_format($salaryStats['total_allowances'],2,',','.') }}</td>
                                <td class="text-end text-success">MT {{ number_format($salaryStats['total_bonuses'],2,',','.') }}</td>
                                <td class="text-end text-danger">MT {{ number_format($salaryStats['total_deductions'],2,',','.') }}</td>
                                <td class="text-end">MT {{ number_format($salaryStats['total_net'],2,',','.') }}</td>
                                <td></td>
                        </tfoot>
                    </table>
                </div>
            @else
                <div class="text-center text-muted py-4">
                    <i class="ti ti-receipt-off fs-1 d-block mb-2"></i>
                    Nenhum salario foi lancado para si ainda
                </div>
            @endif
        </div>
    </div>

    {{-- SALARY CHANGES HISTORY --}}
    @if($employee->salaryHistories->count() > 0)
    <div class="col-12">
        <div class="card p-4">
            <h6 class="mb-3 d-flex align-items-center gap-2">
                <span class="badge bg-warning bg-opacity-10 text-warning p-2 rounded-3"><i class="ti ti-history"></i></span>
                Alteracoes salariais
            </h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 sgf-table">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th class="text-end">Salario anterior</th>
                            <th class="text-end">Novo salario</th>
                            <th class="text-end">Diferenca</th>
                            <th>Motivo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employee->salaryHistories as $hist)
                        @php $diff = $hist->new_salary - $hist->old_salary; @endphp
                        <tr>
                            <td>{{ $hist->changed_at->format('d/m/Y H:i') }}</td>
                            <td class="text-end">MT {{ number_format($hist->old_salary,2,',','.') }}</td>
                            <td class="text-end">MT {{ number_format($hist->new_salary,2,',','.') }}</td>
                            <td class="text-end {{ $diff >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $diff >= 0 ? '+' : '' }}MT {{ number_format($diff,2,',','.') }}
                            </td>
                            <td>{{ $hist->reason ?? '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- TERMINATION INFO --}}
    @if($employee->termination)
    <div class="col-12">
        <div class="card p-4 border-danger border-1">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-3">
                    <i class="ti ti-user-off fs-3"></i>
                </div>
                <div>
                    <h6 class="mb-1">Vinculo laboral terminado</h6>
                    <p class="mb-0 text-muted small">
                        Data: {{ $employee->termination->termination_date?->format('d/m/Y') ?? '—' }} ·
                        Motivo: {{ $employee->termination->reason ?? '—' }}
                    </p>
                    @if($employee->termination->observations)
                        <p class="mb-0 text-muted small mt-1">{{ $employee->termination->observations }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

</div>

@push('scripts')
@if($chartData['months']->count() > 0)
<script>
new Chart(document.getElementById('salaryChart'), {
    type: 'line',
    data: {
        labels: @json($chartData['months']),
        datasets: [
            {
                label: 'Salario base',
                data: @json($chartData['base']),
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79,70,229,0.08)',
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: '#4f46e5',
                tension: 0.3,
                fill: true,
            },
            {
                label: 'Salario liquido',
                data: @json($chartData['net']),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16,185,129,0.08)',
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: '#10b981',
                tension: 0.3,
                fill: true,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
                labels: { usePointStyle: true, padding: 20 }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: v => 'MT ' + v.toLocaleString('pt-PT', {minimumFractionDigits:0})
                }
            }
        }
    }
});
</script>
@endif
@endpush

@endsection
