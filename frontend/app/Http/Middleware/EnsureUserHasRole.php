<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Memeriksa apakah pengguna memiliki role yang sesuai.
     */
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {

        // Tentukan guard berdasarkan role.
        $guard = match ($role) {
            'Owner' => 'owner',
            'Kasir' => 'kasir',
            default => null,
        };

        // Jika role tidak dikenali.
        if (!$guard) {
            abort(403, 'Role pengguna tidak dikenali.');
        }

        // Ambil pengguna dari guard yang sesuai.
        $user = Auth::guard($guard)->user();

        // Jika belum login, arahkan ke halaman login.
        if (!$user) {
            return redirect()->route('login');
        }

        // Periksa kecocokan role.
        if ($user->role !== $role) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
