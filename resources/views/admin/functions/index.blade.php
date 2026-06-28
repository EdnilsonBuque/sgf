@extends('layouts.admin') @section('title','Funcoes')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4>Funcoes</h4>
    <a class="btn btn-primary" href="{{ route('admin.functions.create') }}"><i class="ti ti-plus me-1"></i>Nova</a></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Nome</th><th>Descricao</th><th>Contratos</th><th></th></tr></thead><tbody>
@forelse($functions as $f)
<tr><td class="fw-semibold">{{ $f->name }}</td><td>{{ $f->description ?? '-' }}</td>
<td><span class="badge badge-soft-info">{{ $f->contracts_count }}</span></td>
<td class="text-end">
<a class="btn btn-sm btn-light" href="{{ route('admin.functions.edit',$f) }}"><i class="ti ti-edit"></i></a>
<form action="{{ route('admin.functions.destroy',$f) }}" method="POST" class="d-inline" onsubmit="return confirm('Remover?')">
@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="ti ti-trash"></i></button></form>
</td></tr>
@empty<tr><td colspan="4" class="text-center text-muted py-3">Sem funcoes.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $functions->links() }}</div>
@endsection
