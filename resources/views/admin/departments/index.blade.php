@extends('layouts.admin')
@section('title','Departamentos')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4>Departamentos</h4>
    <a class="btn btn-primary" href="{{ route('admin.departments.create') }}"><i class="ti ti-plus me-1"></i>Novo</a></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Codigo</th><th>Nome</th><th>Descricao</th><th>Funcionarios</th><th></th></tr></thead><tbody>
@forelse($departments as $d)
<tr><td class="text-primary fw-semibold">{{ $d->code }}</td><td>{{ $d->name }}</td><td>{{ $d->description }}</td>
<td><span class="badge badge-soft-info">{{ $d->employees_count }}</span></td>
<td class="text-end">
<a class="btn btn-sm btn-light" href="{{ route('admin.departments.edit',$d) }}"><i class="ti ti-edit"></i></a>
<form action="{{ route('admin.departments.destroy',$d) }}" method="POST" class="d-inline" onsubmit="return confirm('Remover?')">
@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="ti ti-trash"></i></button></form>
</td></tr>
@empty<tr><td colspan="5" class="text-center text-muted py-3">Sem departamentos.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $departments->links() }}</div>
@endsection
