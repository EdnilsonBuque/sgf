<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/** Login / Logout simples (sem Breeze para manter o projeto autocontido) */
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        // Aceita login por email OU username
        $field = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (! Auth::attempt([$field => $data['login'], 'password' => $data['password'], 'is_active' => 1], $request->boolean('remember'))) {
            throw ValidationException::withMessages(['login' => 'Credenciais invalidas ou conta inativa.']);
        }

        $request->session()->regenerate();
        AuditService::log('auth.login');

        $user = $request->user();
        if ($user->must_change_password) {
            return redirect()->route('password.change');
        }

        return redirect()->intended($user->isAdmin() ? route('admin.dashboard') : route('employee.dashboard'));
    }

    public function logout(Request $request)
    {
        AuditService::log('auth.logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // ---------- Password Reset ----------
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|exists:users,email']);

        // Gera token simples e salva no user
        $user = User::where('email', $data['email'])->first();
        $token = Str::random(60);
        \DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $data['email']],
            ['email' => $data['email'], 'token' => bcrypt($token), 'created_at' => now()]
        );

        // Em producao enviaria email. Aqui retorna o link diretamente.
        $link = route('password.reset', ['token' => $token, 'email' => $data['email']]);

        AuditService::log('auth:password_forgot', $user);

        return back()->with('success', "Link para redefinir senha (ambiente dev): $link");
    }

    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => request('email')]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token'    => 'required',
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $record = \DB::table('password_reset_tokens')->where('email', $data['email'])->first();

        if (!$record || !password_verify($data['token'], $record->token)) {
            return back()->withErrors(['email' => 'Token invalido ou expirado.']);
        }

        $user = User::where('email', $data['email'])->first();
        $user->password = $data['password'];
        $user->must_change_password = false;
        $user->save();

        \DB::table('password_reset_tokens')->where('email', $data['email'])->delete();

        AuditService::log('auth:password_reset', $user);

        return redirect()->route('login')->with('success', 'Senha redefinida. Faca login.');
    }

    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);
        $user = $request->user();
        $user->password = $data['password'];
        $user->must_change_password = false;
        $user->save();
        AuditService::log('auth.password_changed');
        return redirect($user->isAdmin() ? route('admin.dashboard') : route('employee.dashboard'))
            ->with('success', 'Senha alterada com sucesso.');
    }
}
