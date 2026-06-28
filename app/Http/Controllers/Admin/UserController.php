<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('employee')->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,funcionario',
            'is_active' => 'boolean',
        ]);

        $data['password'] = bcrypt($data['password']);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['must_change_password'] = true;

        User::create($data);

        AuditService::log('user:created', null, ['username' => $data['username'], 'role' => $data['role']]);

        return redirect()->route('admin.users.index')->with('success', 'Utilizador criado.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'email'    => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:admin,funcionario',
            'is_active' => 'boolean',
        ]);

        if (empty($data['password'])) unset($data['password']);
        else $data['password'] = bcrypt($data['password']);

        $data['is_active'] = $request->boolean('is_active', true);
        $user->update($data);

        AuditService::log('user:updated', $user, ['username' => $user->username]);

        return redirect()->route('admin.users.index')->with('success', 'Utilizador atualizado.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['Nao pode remover a si proprio.']);
        }
        $user->delete();

        AuditService::log('user:deleted', $user, ['username' => $user->username]);

        return back()->with('success', 'Utilizador removido.');
    }
}
