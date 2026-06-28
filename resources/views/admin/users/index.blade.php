@extends('layouts.admin') @section('title','Utilizadores')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4>Utilizadores</h4>
    <a class="btn btn-primary" href="{{ route('admin.users.create') }}"><i class="ti ti-plus me-1"></i>Novo</a></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
<thead><tr><th>Nome</th><th>Username</th><th>Email</th><th>Role</th><th>Funcionario</th><th>Status</th><th></th></tr></thead>
<tbody>
@forelse($users as $u)
<tr>
    <td>{{ $u->name }}</td>
    <td><code>{{ $u->username }}</code></td>
    <td>{{ $u->email }}</td>
    <td><span class="badge badge-soft-{{ $u->role === 'admin' ? 'danger' : 'info' }}">{{ $u->role }}</span></td>
    <td>{{ $u->employee?->full_name ?? '-' }}</td>
    <td><span class="badge badge-soft-{{ $u->is_active ? 'success' : 'secondary' }}">{{ $u->is_active ? 'Ativo' : 'Inativo' }}</span></td>
    <td class="text-end">
        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.edit', $u) }}"><i class="ti ti-edit"></i></a>
        @if($u->id !== auth()->id())
        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Remover?')">
            @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="ti ti-trash"></i></button></form>
        @endif
    </td>
</tr>
@empty<tr><td colspan="7" class="text-center text-muted py-3">Sem utilizadores.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
