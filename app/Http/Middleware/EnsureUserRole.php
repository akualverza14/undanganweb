<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $userRole = strtolower(trim((string) ($user->role ?? '')));
        $targetRole = strtolower(trim($role));

        if ($userRole === $targetRole) {
            return $next($request);
        }

        if ($userRole === 'admin') {
            if (! $request->routeIs('admin.dashboard')) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Akun admin diarahkan ke panel admin.');
            }
            abort(403, 'Akses ditolak.');
        }

        if ($userRole === 'customer') {
            if (! $request->routeIs('customer.dashboard')) {
                return redirect()->route('customer.dashboard')
                    ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }
            abort(403, 'Akses ditolak.');
        }

        abort(403, 'Role akun tidak dikenali.');
    }
}