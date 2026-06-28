<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Se o user esta inativo OU vinculado a employee demitido,
 * faz logout e redireciona para a tela "Termino de vinculo laboral".
 */
class BlockTerminatedUser
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        $employee = $user->employee;
        if (! $user->is_active || ($employee && $employee->isTerminated())) {
            $employeeId = $employee?->id;
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('terminated.show', ['employee' => $employeeId]);
        }

        return $next($request);
    }
}
