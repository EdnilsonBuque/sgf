<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>@yield('title', 'Painel') · {{ config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    {{-- Bootstrap 5 + Tabler Icons (CDN) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.7.0/dist/tabler-icons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/sgf.css') }}" />
</head>
<body class="bg-body-tertiary">

<nav class="navbar bg-white border-bottom fixed-top px-3 sgf-topbar">
    <button class="btn btn-light btn-sm d-lg-none" id="mobileBtn"><i class="ti ti-menu-2"></i></button>
    <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2">
        <span class="sgf-logo"><i class="ti ti-building-skyscraper"></i></span> SGF
    </a>
    <div class="dropdown ms-auto">
        <button class="btn btn-light btn-sm rounded-pill d-flex align-items-center gap-2" data-bs-toggle="dropdown">
            <span class="avatar avatar-sm rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;">
                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
            </span>
            <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
            <i class="ti ti-chevron-down"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->email }}</span></li>
            <li><hr class="dropdown-divider" /></li>
            <li><a class="dropdown-item" href="{{ route('password.change') }}"><i class="ti ti-key me-2"></i>Alterar senha</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="dropdown-item text-danger"><i class="ti ti-logout me-2"></i>Sair</button>
                </form>
            </li>
        </ul>
    </div>
</nav>

<aside class="sgf-sidebar bg-white border-end">
    <div class="p-3">
        <small class="text-uppercase text-muted fw-semibold">Menu</small>
    </div>
    <ul class="nav flex-column gap-1 px-2">
        @php $r = request()->route()?->getName(); @endphp
        <li><a class="nav-link sgf-link {{ str_starts_with($r,'admin.dashboard') ? 'active':'' }}" href="{{ route('admin.dashboard') }}"><i class="ti ti-layout-dashboard"></i> Dashboard</a></li>
        <li><a class="nav-link sgf-link {{ str_starts_with($r,'admin.employees') ? 'active':'' }}" href="{{ route('admin.employees.index') }}"><i class="ti ti-users"></i> Funcionarios</a></li>
        <li><a class="nav-link sgf-link {{ str_starts_with($r,'admin.departments') ? 'active':'' }}" href="{{ route('admin.departments.index') }}"><i class="ti ti-building"></i> Departamentos</a></li>
        <li><a class="nav-link sgf-link {{ str_starts_with($r,'admin.positions') ? 'active':'' }}" href="{{ route('admin.positions.index') }}"><i class="ti ti-briefcase"></i> Cargos</a></li>
        <li><a class="nav-link sgf-link {{ str_starts_with($r,'admin.contracts') ? 'active':'' }}" href="{{ route('admin.contracts.index') }}"><i class="ti ti-file-text"></i> Contratos</a></li>
        <li><a class="nav-link sgf-link {{ str_starts_with($r,'admin.functions') ? 'active':'' }}" href="{{ route('admin.functions.index') }}"><i class="ti ti-list-check"></i> Funcoes</a></li>
        <li><a class="nav-link sgf-link {{ str_starts_with($r,'admin.salaries') ? 'active':'' }}" href="{{ route('admin.salaries.index') }}"><i class="ti ti-cash"></i> Salarios</a></li>
        <li><a class="nav-link sgf-link {{ str_starts_with($r,'admin.simulations') ? 'active':'' }}" href="{{ route('admin.simulations.index') }}"><i class="ti ti-calculator"></i> Simulacoes</a></li>
        <li><a class="nav-link sgf-link {{ str_starts_with($r,'admin.reports') ? 'active':'' }}" href="{{ route('admin.reports.index') }}"><i class="ti ti-file-analytics"></i> Relatorios</a></li>
        <li><a class="nav-link sgf-link {{ str_starts_with($r,'admin.logs') ? 'active':'' }}" href="{{ route('admin.logs.index') }}"><i class="ti ti-history"></i> Auditoria</a></li>
        <li><a class="nav-link sgf-link {{ str_starts_with($r,'admin.settings') ? 'active':'' }}" href="{{ route('admin.settings.index') }}"><i class="ti ti-settings"></i> Configuracoes</a></li>
        <li><a class="nav-link sgf-link {{ str_starts_with($r,'admin.users') ? 'active':'' }}" href="{{ route('admin.users.index') }}"><i class="ti ti-shield"></i> Utilizadores</a></li>
    </ul>
</aside>

<main class="sgf-main">
    <div class="container-fluid py-4 px-4">
        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm"><i class="ti ti-circle-check me-2"></i>{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm">
                <i class="ti ti-alert-circle me-2"></i>{{ $errors->first() }}
            </div>
        @endif
        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
