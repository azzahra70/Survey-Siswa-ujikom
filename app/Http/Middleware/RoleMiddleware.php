<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
  public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Cek apakah user sudah login atau rolenya sesuai
        if (!Auth::check() || Auth::user()->role !== $role) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // 2. KHUSUS SISWA: Cek apakah status siswanya aktif atau tidak
        $user = Auth::user();
        if ($user->role === 'siswa' && $user->siswa) {
            if ($user->siswa->status !== 'aktif') {
                // Logout otomatis jika statusnya non-aktif
                Auth::logout();
                
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                // Redirect kembali ke halaman login dengan pesan error
                return redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda sudah non-aktif. Silakan hubungi administrator.',
                ]);
            }
        }

        return $next($request);
    }
}