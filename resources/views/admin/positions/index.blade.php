@extends('layouts.admin') @section('title','Cargos')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4>Cargos</h4>
    <a class="btn btn-primary" href="{{ route('admin.positions.create') }}"><i class="ti ti-plus me-1"></i>Novo</a></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Codigo</th><th>Nome</th><th>Salario base</th><th>Funcionarios</th><th></th></tr></thead><tbody>
@forelse($positions as $p)
<tr><td class="text-primary fw-semibold">{{ $p->code }}</td><td>{{ $p->name }}</td>
<td>MT {{ number_format($p->base_salary,2,',','.') }}</td>
<td><span class="badge badge-soft-info">{{ $p->employees_count }}</span></td>
<td class="text-end"><a class="btn btn-sm btn-light" href="{{ route('admin.positions.edit',$p) }}"><i class="ti ti-edit"></i></a>
<form action="{{ route('admin.positions.destroy',$p) }}" method="POST" class="d-inline" onsubmit="return confirm('Remover?')">
@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="ti ti-trash"></i></button></form></td></tr>
@empty<tr><td colspan="5" class="text-center text-muted py-3">Sem cargos.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $positions->links() }}</div>
@endsection
